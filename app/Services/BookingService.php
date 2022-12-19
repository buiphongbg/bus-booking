<?php


namespace App\Services;


use App\Dtos\BusOrderItemData;
use App\Events\BookingCancelled;
use App\Events\BookingUpdated;
use App\Exceptions\DataInvalidException;
use App\Http\Requests\BookingChangeDateRequest;
use App\Http\Requests\BookSeatRequest;
use App\Http\Requests\BusAssignRequest;
use App\Http\Requests\CancelConfirmedBookingRequest;
use App\Http\Requests\ConfirmBookingRequest;
use App\Http\Requests\ConfirmPaymentBookingRequest;
use App\Http\Requests\GetBookingOrderRequest;
use App\Models\Agent;
use App\Models\AgentActionLog;
use App\Models\Bus;
use App\Models\BusAssign;
use App\Models\BusDriver;
use App\Models\BusType;
use App\Models\Customer;
use App\Models\CustomerBookDetail;
use App\Models\CustomerLog;
use App\Models\Holiday;
use App\Models\ListBusOrder;
use App\Models\Location;
use App\Models\LockBusOrder;
use App\Models\Route;
use App\Models\RouteHour;
use App\Models\BusOrderDetail;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Support\Collection;
use JetBrains\PhpStorm\ArrayShape;

class BookingService
{
    protected RouteService $routeService;
    protected SettingService $settingService;
    protected CustomerService $customerService;

    public function __construct(RouteService $routeService, SettingService $settingService, CustomerService $customerService)
    {
        $this->routeService = $routeService;
        $this->settingService = $settingService;
        $this->customerService = $customerService;
    }

    public function getOrder(GetBookingOrderRequest $request, int $agent_id, $exclude_locked = false): array
    {
        $pickup_date = Carbon::createFromFormat('d-m-Y', $request->pickup_date)->toDateString();
        $route_hour_ids = explode('|', $request->route_hour_id);
        /** @var RouteHour $route_hour */
        if (!empty($request->bus_type_id)) {
            $route_hours = RouteHour::whereIn('id', $route_hour_ids)->where('bus_type_id', $request->bus_type_id)->get();
        } else {
            $route_hours = RouteHour::whereIn('id', $route_hour_ids)->get();
        }
        if (!empty($route_hours)) {
            $list_bus = collect([]);
            foreach ($route_hours as $route_hour) {
                $list_bus = $list_bus->merge($this->getListBusForRoute($route_hour, $pickup_date));
            }
            $bus_orders = [];
            $order_route_hours = [];
            /** @var BusOrderItemData $bus_order */
            foreach ($list_bus as $bus_order) {
                try {
                    $bus_orders[] = ListBusOrder::updateOrCreate([
                        'code' => $bus_order->booking_code,
                        'bus_type_id' => $bus_order->bus_type->id,
                        'date_to_start' => $pickup_date,
                    ], [
                        'route_id' => $bus_order->route->id,
                        'route_hour_id' => $bus_order->route_hour_id,
                        'date_to_start' => $pickup_date,
                        'pos_midpoint' => 0,
                        'status' => 'pending',
                        'created_by' => $agent_id,
                    ]);
                    $order_route_hours[$bus_order->booking_code] = !empty($bus_order->pick_up_route_hour_id) ?
                        $bus_order->pick_up_route_hour_id : $bus_order->route_hour_id;
                } catch (\Exception $exception) {
                    Log::error('[BookingGetOrder] Failed: ' . $exception->getMessage(), $exception->getTrace());
                    return [
                        null,
                        null,
                        'error' => $exception->getMessage()
                    ];
                }
            }

            if ($exclude_locked) {
                $locked_codes = $list_bus->where('locked', true)->pluck('booking_code')->toArray();
                if (!empty($locked_codes)) {
                    $list_bus_orders = ListBusOrder::whereIn('id', collect($bus_orders)->pluck('id')->toArray())
                        ->whereNotIn('code', $locked_codes)
                        ->with('route', 'route.from_location', 'route.to_location', 'bus_type')
                        ->orderBy('route_id')->get();
                }
            }

            if (empty($list_bus_orders) || $list_bus_orders->count() == 0) {
                $list_bus_orders = ListBusOrder::whereIn('id', collect($bus_orders)->pluck('id')->toArray())
                    ->with('route', 'route.from_location', 'route.to_location', 'bus_type')
                    ->orderBy('route_id')->get();
            }

            return [
                $order_route_hours,
                $list_bus_orders,
                null
            ];
        }
        return [
            null,
            null,
            null
        ];
    }

    public function getBusByRoute(int $from_location_id, int $to_location_id)
    {
        return Route::where('from', $$from_location_id)
            ->where('to', $to_location_id)
            ->first();
    }

    public function checkHoliday(string $check_date)
    {
        return Cache::tags('check_holiday')->remember('holiday_for_' . $check_date, 60 * 10, function () use ($check_date) {
            return Holiday::where('start_date', '<=', $check_date)
                ->where('end_date', '>=', $check_date)->first();
        });
    }

    public function bookSeat(BookSeatRequest $request): array
    {
        try {
            /** @var ListBusOrder $bus_order */
            $bus_order = ListBusOrder::where('code', $request->order_code)->first();
            /** @var RouteHour $route_hour */
            $route_hour = RouteHour::find($request->route_hour_id);
            if ($lock_type = $this->routeLocked($bus_order, $route_hour)) {
                switch ($lock_type) {
                    case 'parent_locked':
                        return [
                            'success' => false,
                            'message' => __('Chuyến xe chính đang tạm khóa. Liên hệ quản lý.')
                        ];
                    case 'route_locked':
                        return [
                            'success' => false,
                            'message' => __('Xe đang bị khoá. Liên hệ quản lý.')
                        ];
                }
            }

            $price = $route_hour->price;

            $time_to_end = $this->getEndTimeForRoute($route_hour->route, $route_hour->hour);

            $condition = [
                ['seat_status', '<>', 'cancelled'],
                ['bus_order_id', $bus_order->id],
                ['seat_id', $request->seat_id],
                [function ($query) use ($route_hour) {
                    $query->where('time_to_end', '>', $route_hour->hour)
                        ->orWhere('time_to_end', null);
                }]
            ];
            if (!empty($time_to_end)) {
                $condition[] = ['time_to_start', '<', $time_to_end];
            }
            $booked_seats = BusOrderDetail::where($condition)->count();

            if ($booked_seats > 0) {
                Log::debug('[BookSeat] Seat booked', [
                    'request' => $request->input(),
                    'filter_condition' => $condition
                ]);
                return [
                    'success' => false,
                    'message' => __('Seat have been booked')
                ];
            }

            $order_detail = new BusOrderDetail([
                'bus_order_id' => $bus_order->id,
                'route_id' => $route_hour->route_id,
                'start_location_id' => $request->start_location_id,
                'midpoint_count' => $route_hour->route->midpoint_count,
                'price' => $price,
                'original_price' => $price,
                'seat_id' => $request->seat_id,
                'time_to_start' => $request->pickup_time,
                'route_start_time' => $route_hour->hour,
                'time_to_end' => $time_to_end,
                'seat_status' => 'hold',
                'created_by' => session('booking_agent_id')
            ]);
            $order_detail->save();
            event(new BookingUpdated($order_detail));
            return [
                'success' => true,
                'id' => $order_detail->id
            ];
        } catch (\Exception $exception) {
            Log::error('[BookSeat] ' . $exception->getMessage(), [
                'file' => $exception->getFile() . ':' . $exception->getLine()
            ]);
            return [
                'success' => false,
                'message' => __('The reservation could not be made, please try again')
            ];
        }
    }

    public function cancelBooking(int $id, CancelConfirmedBookingRequest $request = null): array
    {
        if (!empty($request->agent_code)) {
            /** @var Agent $agent */
            $agent = Agent::where('code', $request->agent_code)->first();
            if (empty($agent)) {
                return [
                    'success' => false,
                    'message' => __('Mã nhân viên không đúng, vui lòng kiểm tra lại.')
                ];
            } elseif ($agent->status != Agent::STATUS_ACTIVE) {
                return [
                    'success' => false,
                    'message' => __('Mã nhân viên tạm ngừng hoạt động. Liên hệ quản lý.')
                ];
            }
        } else {
            return [
                'success' => false,
                'message' => __('Mã nhân viên không đúng, vui lòng kiểm tra lại.')
            ];
        }
        Log::debug('[CancelBooking]', $request->input());
        DB::beginTransaction();
        try {
            /** @var BusOrderDetail $order_detail */
            $order_detail = BusOrderDetail::lockForUpdate()->find($id);
            if ($request->validate_owner == true) {
                if (!$this->canChangeBookingDetail($order_detail) || !$order_detail->canCancel()) {
                    Log::error('[CancelBooking] Permission check failed.', [
                        'seat_status' => $order_detail->seat_status,
                        'is_owner' => $order_detail->is_owner,
                        'agent_code' => $request->agent_code
                    ]);
                    DB::rollBack();
                    return [
                        'success' => false,
                        'message' => __('Không thể hủy ghế, vui lòng kiểm tra lại')
                    ];
                }
            }

            if (!empty($order_detail)) {
                $last_status = $order_detail->seat_status;
                if (!$request) {
                    if ($order_detail->canCancel()) {
                        $order_detail->delete();
                        event(new BookingCancelled($order_detail, $last_status));
                    } else {
                        DB::rollBack();
                        return [
                            'success' => false,
                            'message' => __('Cannot cancel booking')
                        ];
                    }
                } else {
                    $rollback_price = $order_detail->price;
                    if (!empty($request->input('refund_option'))) {
                        switch ($request->input('refund_option')) {
                            case 'no_refund':
                                $rollback_price = 0;
                                break;
                            case 'charge':
                                [$cancel_fee] = $this->getCancelFee($order_detail);
                                $rollback_price -= $cancel_fee;
                                break;
                        }
                    }
                    $order_detail->seat_status = 'cancelled';
                    $order_detail->cancelled_by = $agent->id;
                    $order_detail->cancelled_at = Carbon::now()->toDateTimeString();
                    $order_detail->rollback_price = $rollback_price;
                    $order_detail->save();

                    if (!empty($order_detail->customer_book->customer)) {
                        if ($last_status == 'complete') {
                            $this->customerService->updateStatisticForSeatCancelled($order_detail->customer_book->customer_id);
                            [$has_free_ticket, $price_diff, $free_ticket_id] = $this->cancelFreeTicketForScoreChange($order_detail, $agent);
                            if (!empty($free_ticket_id)) {
                                $order_detail->update([
                                    'change_price_to_id' => $free_ticket_id,
                                    'rollback_price' => -1 * $price_diff
                                ]);
                            }
                        }

                        $this->customerService->updateBookingActivity(collect([$order_detail]), $agent);
                        CustomerLog::create([
                            'customer_id' => $order_detail->customer_book->customer_id,
                            'action' => 'cancel',
                            'reason' => $request->reason,
                            'created_by' => $agent->id ?? 0
                        ]);
                    }

                    event(new BookingCancelled($order_detail, $last_status));

                    if ($last_status == 'complete') {
                        AgentActionLog::create([
                            'agent_id' => $agent->id,
                            'list_bus_order_id' => $order_detail->bus_order_id,
                            'bus_order_detail_id' => $order_detail->id,
                            'route_id' => $order_detail->route_id,
                            'seat_id' => $order_detail->seat_id,
                            'price' => !empty($has_free_ticket) ? 0 : $rollback_price,
                            'action' => 'cancel',
                            'payment_method' => 'cash'
                        ]);
                    }
                }
                $this->updateBusOrderStatistic($order_detail->bus_order_id);
                DB::commit();
                return [
                    'success' => true,
                    'invoice_code' => $last_status == 'complete' ? ($order_detail->customer_book->code ?? '') : '',
                    'has_free_ticket' => $has_free_ticket ?? false,
                    'price_diff' => $price_diff ?? 0
                ];
            } else {
                DB::rollBack();
                return [
                    'success' => true,
                    'message' => __('Seat already cancelled')
                ];
            }
        } catch (\Exception $exception) {
            DB::rollBack();
            Log::error('[CancelBooking] failed. ' . $exception->getMessage(), ['file' => $exception->getFile() . ':' . $exception->getLine()]);
            return [
                'success' => false,
                'message' => __('The reservation could not be made, please try again')
            ];
        }
    }

    public function confirmBooking(ConfirmBookingRequest $request): array
    {
        Log::debug('[ConfirmBooking]', [
            'request' => $request->input()
        ]);
        /** @var Agent $agent */
        $agent = Agent::find(session('booking_agent_id'));
        $order_details = BusOrderDetail::whereIn('id', $request->book_detail_ids)->get();
        if ($order_details->where('created_by', '<>', $agent->id)->count() > 0) {
            return [
                'success' => false,
                'message' => __('Invalid booking info')
            ];
        }
        if ($order_details->where('seat_status', 'complete')->count() > 0) {
            return [
                'success' => false,
                'message' => __('Booking already completed')
            ];
        }

        if (!empty($request->customer_info)) {
            $customer = Customer::where('phone', $request->customer_info['phone'])->first();
            if (empty($customer)) {
                $customer = new Customer($request->customer_info);
                $customer->vip_number = null;
                $customer->save();
                $this->customerService->updateCustomerVipNumber($customer);
            } else {
                $customer->update([
                    'email' => $request->customer_info['email'] ?? '',
                    'alt_phone' => $request->customer_info['alt_phone'] ?? '',
                ]);
            }
        } elseif (!empty($request->booking_id)) {
            /** @var CustomerBookDetail $customer_book */
            $customer_book = CustomerBookDetail::where('code', $request->booking_id);
            if (!empty($customer_book) && $customer_book->is_owner) {
                $customer = $customer_book->customer;
            }
        }
        if (empty($customer)) {
            Log::error('[ConfirmBooking] Failed. booking info invalid', [
                'request' => $request->input(),
                'customer_book' => $customer_book ?? '',
            ]);
            return [
                'success' => false,
                'message' => __('Thông tin đặt chỗ không chính xác. Vui lòng kiểm tra lại thông tin người đặt chỗ.')
            ];
        }
        DB::beginTransaction();
        try {
            /** @var BusOrderDetail $order_detail */
            $order_detail = $order_details->first();
            /** @var CustomerBookDetail $customer_book */
            $customer_book = CustomerBookDetail::firstOrCreate([
                'code' => $request->booking_id,
                'customer_id' => $customer->id,
                'list_bus_order_id' => $order_detail->bus_order_id,
                'bus_route_id' => $order_detail->bus_order->route_id,
                'date_to_start' => $order_detail->bus_order->date_to_start,
                'route_id' => $order_detail->route_id,
                'time_to_start' => $order_detail->time_to_start
            ]);

            $seat_status = 'confirm';

            $order_details = BusOrderDetail::whereIn('id', $request->book_detail_ids)->get();
            $last_statuses = $order_details->pluck('seat_status', 'id')->toArray();
            $missing_price_orders = $order_details->where('price', 0)->count();

            if (!empty($request->payment_method) && $missing_price_orders == 0) {
                $seat_status = 'complete';
                $customer_book->code = $this->_getCodeCustomerBook(
                    $order_detail->route,
                    $order_detail->bus_order->date_to_start
                );
                $customer_book->payment_method = $request->payment_method;
                $customer_book->status = CustomerBookDetail::STATUS_BOOKED;
            }
            $customer_book->note = $request->note;
            $customer_book->created_by = $agent->id;
            $customer_book->save();

            BusOrderDetail::whereIn('id', $request->book_detail_ids)->update([
                'customer_book_id' => $customer_book->id,
                'seat_status' => $seat_status,
                'last_booked_at' => $seat_status == 'complete' ? Carbon::now()->toDateTimeString() : null
            ]);

            $order_details = BusOrderDetail::whereIn('id', $request->book_detail_ids)->get();
            foreach ($order_details as $order_detail) {
                $last_status = $last_statuses[$order_detail->id] ?? '';
                event(new BookingUpdated($order_detail, $last_status));
            }

            if ($seat_status == 'complete') {
                $free_book_detail_ids = $this->customerService->checkForFreeTicket($request->book_detail_ids, $customer);
                if (!empty($free_book_detail_ids)) {
                    Log::debug('[CheckForFreeTicket]', [
                        'free_book_detail_ids' => $free_book_detail_ids
                    ]);
                    BusOrderDetail::whereIn('id', $free_book_detail_ids)->update([
                        'price' => 0
                    ]);
                }
                $this->customerService->updateStatisticForBookingComplete($customer_book, $request->book_detail_ids);

                $agentLogs = [];
                foreach ($order_details as $order_detail) {
                    $isFree = !empty($free_book_detail_ids) && in_array($order_detail->id, $free_book_detail_ids);
                    $agentLogs[] = [
                        'agent_id' => $agent->id,
                        'list_bus_order_id' => $order_detail->bus_order_id,
                        'bus_order_detail_id' => $order_detail->id,
                        'route_id' => $order_detail->route_id,
                        'seat_id' => $order_detail->seat_id,
                        'action' => 'book',
                        'price' => $isFree ? 0 : $order_detail->price,
                        'payment_method' => $isFree ? null : $customer_book->payment_method,
                        'created_at' => Carbon::now()->toDateTimeString(),
                        'updated_at' => Carbon::now()->toDateTimeString()
                    ];
                }
                AgentActionLog::insert($agentLogs);
            }
            $this->customerService->updateBookingActivity($order_details, $agent);

            $customer = $customer_book->customer;
            $customer->refresh();
            $customer_book->score = $customer->booked_count;
            $customer_book->save();

            $this->updateBusOrderStatistic($order_details->first()->bus_order_id);
            DB::commit();
        } catch (\Exception $exception) {
            DB::rollBack();
            Log::error('[ConfirmBooking] ' . $exception->getMessage(), [
                'file' => $exception->getFile() . ':'  .$exception->getLine()
            ]);
            return [
                'success' => false,
                'message' => __('Đã có lỗi xảy ra, vui lòng thử lại.')
            ];
        }

        try {
            $booking_codes = session('booking_codes');
            Log::debug('[ConfirmBooking] list booking codes:', [
                'booking_codes' => $booking_codes
            ]);
            unset($booking_codes[$customer_book->bus_order->code]);
            session(['booking_codes' => $booking_codes]);
        } catch (\Exception $exception) {
            Log::error('[ConfirmBooking] Clear booking codes in session failed.', [
                'message' => $exception->getMessage()
            ]);
        }

        return [
            'success' => true,
            'order_id' => $order_details->first()->bus_order_id,
            'customer_id' => $customer->id,
            'status' => $seat_status,
            'booking_code' => $customer_book->code
        ];
    }

    public function confirmPaymentBooking(ConfirmPaymentBookingRequest $request, Agent $agent): array
    {
        DB::beginTransaction();
        try {
            /** @var BusOrderDetail $order_detail */
            $order_details = BusOrderDetail::lockForUpdate()
                ->whereIn('id', $request->order_detail_ids)
                ->with('bus_order')
                ->get();
            $invalidItems = $order_details->filter(function ($order_detail) {
                return !$order_detail->canConfirmPayment();
            })->count();
            if ($invalidItems > 0) {
                DB::rollBack();
                return [
                    'success' => false,
                    'message' => __('Không thể thực hiện thao tác. Vui lòng kiểm tra lại trạng thái đặt chỗ.')
                ];
            }
            /** @var Customer $customer */
            $customer = $order_details->first()->customer_book->customer;

            // Group by bus
            $group_orders = $order_details->groupBy(function ($order_detail) {
                return $order_detail->bus_order->booking_code;
            });

            $new_customer_book_codes = [];
            foreach ($group_orders as $order_items) {
                /** @var ListBusOrder $list_bus_order */
                $list_bus_order = $order_items->first()->bus_order;
                $group_by_routes = $order_items->groupBy('route_id');
                foreach ($group_by_routes as $route_order_items) {
                    // Create new invoice for paid booking
                    /** @var CustomerBookDetail $new_customer_book */
                    $new_customer_book = CustomerBookDetail::create([
                        'code' => $this->_getCodeCustomerBook($route_order_items->first()->route, $list_bus_order->date_to_start),
                        'customer_id' => $customer->id,
                        'list_bus_order_id' => 0,
                        'bus_route_id' => $list_bus_order->route_id,
                        'date_to_start' => $list_bus_order->date_to_start,
                        'route_id' => $route_order_items->first()->route_id,
                        'time_to_start' => $route_order_items->first()->time_to_start,
                        'status' => CustomerBookDetail::STATUS_BOOKED,
                        'payment_method' => $request->payment_method,
                        'note' => $request->note,
                        'created_by' => $agent->id
                    ]);
                    foreach ($route_order_items as $order_detail) {
                        $last_status = $order_detail->seat_status;
                        $order_detail->update([
                            'seat_status' => 'complete',
                            'customer_book_id' => $new_customer_book->id,
                            'created_by' => $agent->id,
                            'last_booked_at' => Carbon::now()->toDateTimeString()
                        ]);

                        event(new BookingUpdated($order_detail, $last_status));

                        AgentActionLog::create([
                            'agent_id' => $agent->id,
                            'list_bus_order_id' => $order_detail->bus_order_id,
                            'bus_order_detail_id' => $order_detail->id,
                            'route_id' => $order_detail->route_id,
                            'seat_id' => $order_detail->seat_id,
                            'action' => 'confirm_payment',
                            'price' => $order_detail->price,
                            'payment_method' => $request->payment_method
                        ]);
                    }
                    $new_customer_book_codes[] = $new_customer_book->code;
                }
            }

            $bus_order_ids = array_unique($order_details->pluck('bus_order_id')->toArray());
            foreach ($bus_order_ids as $bus_order_id) {
                $this->updateBusOrderStatistic($bus_order_id);
            }

            $free_book_detail_ids = $this->customerService->checkForFreeTicket(
                $order_details->pluck('id')->toArray(),
                $customer
            );
            if (!empty($free_book_detail_ids)) {
                BusOrderDetail::whereIn('id', $free_book_detail_ids)->update([
                    'price' => 0
                ]);
            }
            $this->customerService->updateStatisticForBookingComplete(
                $order_detail->customer_book,
                $order_details->pluck('id')->toArray()
            );
            $this->customerService->updateBookingActivity($order_details, $agent);

            $customer->refresh();
            CustomerBookDetail::whereIn('code', $new_customer_book_codes)->update(['score' => $customer->booked_count]);

            DB::commit();
            return [
                'success' => true,
                'message' => '',
                'booking_code' => $new_customer_book_codes[0] ?? '',
                'booking_codes' => $new_customer_book_codes
            ];
        } catch (\Exception $exception) {
            DB::rollBack();
            Log::error('[ConfirmPaymentBooking] Failed: ' . $exception->getMessage(), $exception->getTrace());
            return [
                'success' => false,
                'message' => __('Đã có lỗi xảy ra, vui lòng thử lại sau')
            ];
        }
    }

    public function changeDate(BookingChangeDateRequest $request): array
    {
        /** @var BusOrderDetail $current_order_detail */
        $current_order_detail = BusOrderDetail::find($request->current_order_detail_id);
        /** @var RouteHour $route_hour */
        $route_hour = RouteHour::find($request->route_hour_id);

        /** @var Agent $agent */
        $agent = Agent::where('code', $request->agent_code)->first();

        $old_bus_order_id = $current_order_detail->bus_order_id;
        $last_status = $current_order_detail->seat_status;

        Log::debug('[BookingChangeDate]', [
            'request' => $request->input()
        ]);

        if (!$this->canChangeBookingDetail($current_order_detail)) {
            return [
                'success' => false,
                'message' => __('Đã quá thời gian khởi hành của chuyến xe, không thể thực hiện đổi ngày.')
            ];
        }

        DB::beginTransaction();
        try {
            /** @var ListBusOrder $bus_order */
            $bus_order = ListBusOrder::where('code', $request->bus_order_code)->lockForUpdate()->first();
            /** @var ListBusOrder $old_bus_order */
            $old_bus_order = ListBusOrder::where('id', $old_bus_order_id)->lockForUpdate()->first();

            $old_status = $current_order_detail->seat_status;
            $current_order_detail->seat_status = 'cancelled';

            $customer_book_id = $current_order_detail->customer_book_id;
            $booking_code = $current_order_detail->customer_book->code;

            if ($bus_order->id != $old_bus_order_id || $route_hour->route_id != $current_order_detail->route_id || $route_hour->hour != $current_order_detail->route_start_time) {
                /** @var CustomerBookDetail $new_customer_book_detail */
                $new_customer_book_detail = CustomerBookDetail::create([
                    'code' => $this->_getCodeCustomerBook($route_hour->route, $bus_order->date_to_start),
                    'list_bus_order_id' => $bus_order->id,
                    'customer_id' => $current_order_detail->customer_book->customer_id,
                    'payment_method' => $current_order_detail->customer_book->payment_method,
                    'note' => $current_order_detail->customer_book->note,
                    'created_by' => $agent->id,
                    'score' => $current_order_detail->customer_book->customer->booked_count,
                    'bus_route_id' => $bus_order->route_id,
                    'date_to_start' => $bus_order->date_to_start,
                    'route_id' => $route_hour->route_id,
                    'time_to_start' => $route_hour->hour,
                    'status' => $old_status == 'complete' ? CustomerBookDetail::STATUS_BOOKED : 0
                ]);
                $customer_book_id = $new_customer_book_detail->id;
                $booking_code = $new_customer_book_detail->code;
            }
            /** @var BusOrderDetail $new_order_detail */
            $new_order_detail = BusOrderDetail::create([
                'customer_book_id' => $customer_book_id,
                'bus_order_id' => $bus_order->id,
                'route_id' => $route_hour->route_id,
                'seat_id' => $request->seat_id,
                'time_to_start' => $route_hour->hour,
                'original_price' => $current_order_detail->original_price,
                'price' => $current_order_detail->price > 0 ? $route_hour->price : 0,
                'start_location_id' => $current_order_detail->start_location_id,
                'midpoint_count' => $current_order_detail->midpoint_count,
                'seat_status' => $old_status,
                'created_by' => $agent->id,
                'note' => $current_order_detail->note
            ]);

            $current_order_detail->update([
                'seat_status' => 'cancelled',
                'rollback_price' => $current_order_detail->price - $new_order_detail->price,
                'change_to_id' => $new_order_detail->id,
                'cancelled_by' => $agent->id,
                'cancelled_at' => Carbon::now()->toDateTimeString()
            ]);

            event(new BookingUpdated($new_order_detail));
            event(new BookingCancelled($current_order_detail, $old_status));

            switch ($last_status) {
                case 'confirm':
                    if ($old_bus_order->reserved_seats > 0) {
                        $old_bus_order->decrement('reserved_seats');
                    } else {
                        Log::error('[BookingChangeDate] old reserved_seats is zero');
                    }
                    $bus_order->increment('reserved_seats');
                    break;
                case 'complete':
                    if ($old_bus_order->booked_seats > 0) {
                        $old_bus_order->decrement('booked_seats');
                    } else {
                        Log::error('[BookingChangeDate] old booked_seats is zero');
                    }
                    $bus_order->increment('booked_seats');
                    break;
            }

            CustomerLog::create([
                'customer_id' => $current_order_detail->customer_book->customer_id,
                'action' => 'chang_date',
                'reason' => '',
                'created_by' => $agent->id
            ]);

            if ($agent) {
                AgentActionLog::create([
                    'agent_id' => $agent->id,
                    'list_bus_order_id' => $new_order_detail->bus_order_id,
                    'bus_order_detail_id' => $new_order_detail->id,
                    'route_id' => $new_order_detail->route_id,
                    'seat_id' => $request->seat_id,
                    'action' => 'change_date',
                    'price' => $current_order_detail->price > 0 ? ($route_hour->price - $current_order_detail->price) : 0,
                    'payment_method' => 'cash'
                ]);
            }

            DB::commit();
            return [
                'success' => true,
                'status' => $last_status,
                'booking_code' => $booking_code
            ];
        } catch (\Exception $exception) {
            Log::error('[ChangeDate] failed: ' . $exception->getMessage(), [
                'file' => $exception->getFile() . ':' . $exception->getLine()
            ]);
            return [
                'success' => false,
                'message' => __('Đã có lỗi xảy ra, vui lòng thử lại sau')
            ];
        }
    }

    public function getBookingInfo(string $booking_code): array
    {
        /** @var CustomerBookDetail $customer_book_detail */
        $customer_book_detail = CustomerBookDetail::where('code', $booking_code)
            ->with('bus_order', 'bus_order.route', 'order_details.route', 'order_details.change_from',
                'order_details.change_price_to', 'order_details.change_price_from', 'order_details.create_agent',
                'order_details.canceled_agent', 'order_details.bus_order', 'order_details.bus_order.bus_type',
                'bus_route')
            ->first();
        return [
            $customer_book_detail->bus_route,
            $customer_book_detail->order_details,
            $customer_book_detail->customer,
            $customer_book_detail
        ];
    }

    public function getEndTimeForRoute(Route $route, $start_time)
    {
        if (!empty($route->parent)) {
            $route_for_to_location = Route::where([
                'parent' => $route->parent,
                'from' => $route->to
            ])->first();
            if (!empty($route_for_to_location)) {
                $route_hour = RouteHour::where([
                    ['route_id', $route_for_to_location->id],
                    ['status', 1],
                    ['hour', '>', $start_time]
                ])->orderBy('hour')->first();
                if (!empty($route_hour)) {
                    return $route_hour->hour;
                }
            }
        }
        return null;
    }

    public function getBookedSeatsForOrder(ListBusOrder $bus_order, int $route_hour_id)
    {
        /** @var RouteHour $route_hour */
        $route_hour = RouteHour::find($route_hour_id);
        $time_to_end = $this->getEndTimeForRoute($route_hour->route, $route_hour->hour);
        $query = BusOrderDetail::with(['customer_book', 'customer_book.customer'])
            ->where([
                ['seat_status', '<>', 'cancelled'],
                ['bus_order_id', $bus_order->id],
                [function ($query) use ($route_hour) {
                    $query->where('time_to_end', '>', $route_hour->hour)
                        ->orWhere('time_to_end', null);
                }]
            ]);
        if (!empty($time_to_end)) {
            $query->where('time_to_start', '<', $time_to_end);
        }
        return $query->get();
    }

    public function getParentRouteHour(RouteHour $route_hour, $check_bus_type = true)
    {
        if (!empty($route_hour->origin_route_id) && $route_hour->origin_route_id != $route_hour->route_id) {
            /** @var Route $parent_route */
            $parent_route = Route::find($route_hour->origin_route_id);
            if ($route_hour->route->from != $parent_route->from) {
                /** @var Route $check_route */
                $check_route = Route::where([
                    'parent' => $parent_route->id,
                    'from' => $parent_route->from,
                    'to' => $route_hour->route->from
                ])->first();
                $parent_route_id = $parent_route->id;
                if (!empty($check_route)) {
                    $seconds = Carbon::parse($check_route->timer)->secondsSinceMidnight();
                } else {
                    $routes = Route::where([
                        'parent' => $parent_route->id,
                    ])->get();
                    [$seconds, $parent_route_id] = $this->_getTimerFromStart($route_hour->route->from, $routes, $parent_route);
                }
                $parent_hour = Carbon::parse($route_hour->hour)
                    ->subSeconds($seconds)->toTimeString();

                if (!empty($parent_hour)) {
                    $conditions = [
                        'route_id' => $parent_route_id,
                        'hour' => $parent_hour
                    ];
                }
            } else {
                $conditions = [
                    'route_id' => $parent_route->id,
                    'hour' => $route_hour->hour
                ];
            }
            if (!empty($conditions)) {
                if ($check_bus_type) {
                    $conditions['bus_type_id'] = $route_hour->bus_type_id;
                }
                return RouteHour::where($conditions)->with('busType')->get();
            }
        } else {
            return collect([$route_hour]);
        }
        return null;
    }

    public function getParentRouteHourByIds(array $route_hour_ids): Collection
    {
        $route_hours = RouteHour::whereIn('id', $route_hour_ids)->get();
        $parent_hours = collect([]);
        foreach ($route_hours as $route_hour) {
            $parent_hours = $parent_hours->merge($this->getParentRouteHour($route_hour, false));
        }
        return $parent_hours;
    }

    public function getListBusForRoute(RouteHour $route_hour, string $pickup_date, $check_bus_type = true): Collection
    {
        /** @var RouteHour[] $parent_route_hours */
        $parent_route_hours = $this->getParentRouteHour($route_hour, $check_bus_type);
        $list_bus = collect([]);
        if (!empty($parent_route_hours) && $parent_route_hours->count() > 0) {
            foreach ($parent_route_hours as $parent_route_hour) {
                if ($parent_route_hour->quantity > 0) {
                    $remaining = $parent_route_hour->quantity;
                    while ($remaining > 0) {
                        $list_bus = $list_bus->merge([$parent_route_hour]);
                        $remaining--;
                    }
                }
            }
        }
        // $parent_route_hours can include $route_hour
        if ($parent_route_hours->where('id', $route_hour->id)->count() == 0 && $route_hour->quantity > 0) {
            // Add bus of sub-route
            $remaining = $route_hour->quantity;
            while ($remaining > 0) {
                $list_bus = $list_bus->merge([$route_hour]);
                $remaining--;
            }
        }

        $locked_buses = LockBusOrder::where('route_hour_id', $route_hour->id)
            ->where('date_to_start', $pickup_date)->get();

        $bus_index = [];
        return $list_bus->map(function ($item) use ($locked_buses, $pickup_date, &$bus_index, $route_hour) {
            if (!isset($bus_index[$item->bus_type_id][$item->route->id])) {
                $bus_index[$item->bus_type_id][$item->route->id] = 1;
            } else {
                $bus_index[$item->bus_type_id][$item->route->id] += 1;
            }

            /** @var RouteHour $item */
            $locked = $locked_buses->where('route_hour_id', $route_hour->id)
                ->where('bus_route_id', $item->route_id)
                ->where('bus_type_id', $item->bus_type_id)
                ->where('bus_index', $bus_index[$item->bus_type_id][$item->route->id])
                ->count();

            return BusOrderItemData::from([
                'booking_code' => $item->route->from_location->code . $item->route->to_location->code .
                    Carbon::parse($pickup_date . ' ' . $item->hour)->timestamp .
                    Str::padLeft($item->bus_type_id, 3, '0') .
                    Str::padLeft($bus_index[$item->bus_type_id][$item->route->id], 2, '0'),
                'locked' => $locked > 0,
                'index' => $bus_index[$item->bus_type_id][$item->route->id],
                'is_holiday' => $item->is_holiday,
                'pick_up_route_hour_id' => $route_hour->id,
                'hour' => $item->hour,
                'route_hour_id' => $item->id,
                'route' => $item->route->append('name'),
                'bus_type' => $item->busType
            ]);
        });
    }

    #[ArrayShape([
        'reserved_seats' => "int",
        'booked_seats' => "int",
        'booked_routes' => "mixed"
    ])]
    public function getStatisticData($booked_seats): array
    {
        $statistic_data = $booked_seats->groupBy('seat_status');
        $completed_seat_ids = !empty($statistic_data['complete']) ? array_unique($statistic_data['complete']->pluck('seat_id')->toArray()) : [];
        $reserved_seat_ids = [];
        if (!empty($statistic_data['confirm'])) {
            if (!empty($completed_seat_ids)) {
                $reserved_seat_ids = array_unique($statistic_data['confirm']->whereNotIn('seat_id', $completed_seat_ids)->pluck('seat_id')->toArray());
            } else {
                $reserved_seat_ids = array_unique($statistic_data['confirm']->pluck('seat_id')->toArray());
            }
        }
        $booked_seats = $booked_seats->groupBy('seat_id');
        $booked_routes = $booked_seats->map(function ($list_order_detail) {
            $data = $list_order_detail->groupBy('seat_status')->map(function ($list_order_detail) {
                return $list_order_detail->map(function ($order_detail) {
                    return [
                        'from_location' => $order_detail->start_location_id,
                        'from_name' => $order_detail->start_location->name,
                        'to_location' => $order_detail->route->to,
                        'to_name' => $order_detail->route->to_location->name,
                    ];
                });
            });
            $data->put('midpoint_count', $list_order_detail->sum('midpoint_count'));
            return $data;
        });
        return [
            'reserved_seats' => count($reserved_seat_ids),
            'booked_seats' => count($completed_seat_ids),
            'booked_routes' => $booked_routes
        ];
    }

    public function updateBusOrderStatistic(int $bus_order_id): bool
    {
        $statistic_data = BusOrderDetail::select('seat_status', 'seat_id', DB::raw('count(*) as total'))
            ->where('bus_order_id', $bus_order_id)->whereIn('seat_status', ['complete', 'confirm'])
            ->groupBy('seat_status')->groupBy('seat_id')->get()->groupBy('seat_status');

        $completed_seat_ids = !empty($statistic_data['complete']) ? $statistic_data['complete']->pluck('seat_id')->toArray() : [];
        $reserved_seats = 0;
        if (!empty($statistic_data['confirm'])) {
            if (!empty($completed_seats)) {
                $reserved_seats = $statistic_data['confirm']->whereNotIn('seat_id', $completed_seat_ids)->count();
            } else {
                $reserved_seats = $statistic_data['confirm']->count();
            }
        }

        ListBusOrder::where('id', $bus_order_id)->update([
            'reserved_seats' => $reserved_seats,
            'booked_seats' => !empty($statistic_data['complete']) ? $statistic_data['complete']->count() : 0
        ]);

        return true;
    }

    public function routeLocked(ListBusOrder $bus_order, RouteHour $route_hour): bool|string
    {
        $locked_buses = $this->getLockedBuses($bus_order->date_to_start);
        $parent_locked = $locked_buses->where('route_hour_id', $bus_order->route_hour_id)
            ->where('bus_route_id', $bus_order->route_id)
            ->where('bus_type_id', $bus_order->bus_type_id)
            ->where('bus_index', $bus_order->bus_index)
            ->count();
        if ($parent_locked) {
            return 'parent_locked';
        } else {
            $route_locked = $locked_buses->where('route_hour_id', $route_hour->id)
                ->where('bus_route_id', $bus_order->route_id)
                ->where('bus_type_id', $bus_order->bus_type_id)
                ->where('bus_index', $bus_order->bus_index)
                ->count();
            if ($route_locked) {
                return 'route_locked';
            }
        }
        return false;
    }

    public function getLockedBuses(string $start_date)
    {
        return Cache::tags('locked_buses')->remember('locked_bus_' . Carbon::parse($start_date)->format('YmdHis'), 60 * 10,
            function () use ($start_date) {
                return LockBusOrder::where('date_to_start', $start_date)->get();
            });
    }

    public function getFromLocations()
    {
        return Cache::tags('from_locations')->remember('from_locations_' . Auth::id(), 60 * 60, function () {
            $limit_from_location = $this->getLimitFromLocation();
            if (!empty($limit_from_location)) {
                $from_location_ids = $limit_from_location;
            } else {
                $from_location_ids = array_unique(Route::pluck('from')->toArray());
            }
            if (!empty($from_location_ids)) {
                $locations = Location::select('id', 'name', 'code', 'loc_id', 'main')
                                        ->whereIn('id', $from_location_ids)
                                        ->with('sub_locations', function ($query) {
                                            $query->where('main', 0);
                                        })->get();
                $from_locations = [];
                /** @var Location $location */
                foreach ($locations as $location) {
                    $from_locations[] = $location;
                    if ($location->main == 1 && !empty($location->sub_locations) && count($location->sub_locations) > 0) {
                        foreach ($location->sub_locations as $sub_location) {
                            if (!in_array($sub_location->id, $from_location_ids)) {
                                $from_locations[] = $sub_location;
                            }
                        }
                    }
                }
                return collect($from_locations);
            }
            return collect([]);
        });
    }

    public function getToLocations(int $from_location_id = 0)
    {
        $all_to_locations = Cache::rememberForever('to_locations', function () {
            $to_location_ids = array_unique(Route::pluck('to')->toArray());
            if (!empty($to_location_ids)) {
                $locations = Location::select('id', 'name', 'code', 'loc_id', 'main')
                    ->whereIn('id', $to_location_ids)->get();
                $to_locations = [];
                /** @var Location $location */
                foreach ($locations as $location) {
                    $to_locations[] = $location;
                }
                return collect($to_locations);
            }
            return collect([]);
        });

        $to_location_ids = Route::where('from', $from_location_id)->pluck('to')->toArray();
        if (empty($to_location_ids)) {
            // Check for not main location
            $location = Location::find($from_location_id);
            if (!empty($location) && empty($location->main)) {
                $location = Location::where([
                    'main' => 1,
                    'loc_id' => $location->loc_id
                ])->first();
                $to_location_ids = Route::where('from', $location->id)->pluck('to')->toArray();
            }
        }
        return $all_to_locations->whereIn('id', $to_location_ids)->all();
    }

    public function fromLocationIsValid($from_location_id): bool
    {
        $from_locations = $this->getFromLocations();
        if ($from_locations->where('id', $from_location_id)->count() ==0) {
            return false;
        }
        return true;
    }

    public function getLimitFromLocation(): array
    {
        $only_book_from_locations = $this->settingService->getSetting('only_book_from_locations', []);
        $users_booking_from_location = $this->settingService->getSetting('users_booking_from_location', []);
        if (!empty($users_booking_from_location) && in_array(Auth::id(), $users_booking_from_location)) {
            $from_location_ids = [Auth::user()->location_id];
        } elseif (!empty($only_book_from_locations)) {
            if (in_array(Auth::user()->location_id, $only_book_from_locations)) {
                $from_location_ids = [Auth::user()->location_id];
            } else {
                if (!empty(Auth::user()->location) && Auth::user()->location->main == 0) {
                    $userLocation = Location::where('main', 1)->where('loc_id', Auth::user()->location->loc_id)->first();
                    if (in_array($userLocation->id, $only_book_from_locations)) {
                        $from_location_ids = [$userLocation->id];
                    }
                }
            }
        }
        return $from_location_ids ?? [];
    }

    public function getLimitBookingDate(): ?string
    {
        $allow_booking_days = $this->settingService->getSetting('allow_booking_days_ahead', 0);
        $allow_booking_until = $this->settingService->getSetting('allow_booking_until', '');
        if (!empty($allow_booking_days)) {
            $limit_date = Carbon::now()->addDays($allow_booking_days)->toDateString();
        }
        if (!empty($allow_booking_until)) {
            $until_date = Carbon::parse($allow_booking_until)->toDateString();
            if (empty($limit_date)) {
                $limit_date = $until_date;
            } elseif ($limit_date > $until_date) {
                $limit_date = $until_date;
            }
        }
        return $limit_date ?? null;
    }

    public function validateStartDate(string $request_start_date): bool
    {
        $limit_booking_date = $this->getLimitBookingDate();
        if (!empty($limit_booking_date)) {
            $request_start_date = Carbon::createFromFormat('d-m-Y', $request_start_date)->toDateString();
            if ($request_start_date > $limit_booking_date) {
                return false;
            }
        }
        return true;
    }

    public function getSeatsLayout(BusType $bus_type): array
    {
        switch ($bus_type->seat_quantity) {
            case 41:
                return [
                    'B' => [
                        'floor_index' => 'up',
                        'total' => 23,
                        'columns' => [
                            [5, 1],
                            [3, 6]
                        ],
                        'disable' => []
                    ],
                    'A' => [
                        'floor_index' => 'down',
                        'total' => 18,
                        'columns' => [
                            [3, 6]
                        ],
                        'disable' => []
                    ]
                ];
            case 34:
                return [
                    'B' => [
                        'floor_index' => 'up',
                        'total' => 18,
                        'columns' => [
                            [3, 6]
                        ],
                        'disable' => [2]
                    ],
                    'A' => [
                        'floor_index' => 'down',
                        'total' => 18,
                        'columns' => [
                            [3, 6]
                        ],
                        'disable' => [2]
                    ]
                ];
        }
        return [];
    }

    public function getListSeatId(BusType $bus_type): array
    {
        $seats_layout = $this->getSeatsLayout($bus_type);
        $seat_ids = [];
        foreach ($seats_layout as $floor_id => $floor_info) {
            for ($i = 1; $i <= $floor_info['total']; $i++) {
                if (empty($floor_info['disable']) || !in_array($i, $floor_info['disable'])) {
                    $seat_ids[] = $floor_id . $i;
                }
            }
        }
        return $seat_ids;
    }

    public function cancelFreeTicketForScoreChange(BusOrderDetail $cancelledOrderDetail, Agent $agent): bool|array
    {
        $customer = $cancelledOrderDetail->customer_book->customer;
        $customer->refresh();
        $cancelledOrderDetail->customer_book->update(['score' => $customer->booked_count]);

        Log::debug('[CancelFreeTicket] bus_order_detail #' . $cancelledOrderDetail->id, [
            'customer_booked_count' => $customer->booked_count,
            'last_reset_score' => $customer->last_reset_score
        ]);

        if ($customer->booked_count == $customer->last_reset_score) {
            if ($cancelledOrderDetail->price == 0) {
                return [false, 0, 0];
            }
            // Cancel free ticket
            $customer_books = CustomerBookDetail::where('customer_id', $customer->id)
                ->limit(20)
                ->orderBy('created_at', 'DESC')
                ->pluck('id')
                ->toArray();
            /** @var BusOrderDetail $latest_free_ticket */
            $latest_free_ticket = BusOrderDetail::where('price', 0)
                ->where('seat_status', BusOrderDetail::SEAT_STATUS_COMPLETE)
                ->whereIn('customer_book_id', $customer_books)
                ->orderBy('created_at', 'DESC')
                ->first();
            if (!empty($latest_free_ticket)) {
                $latest_free_ticket->price = $latest_free_ticket->original_price;
                $latest_free_ticket->last_booked_by = $latest_free_ticket->created_by;
                $latest_free_ticket->created_by = $cancelledOrderDetail->created_by;
                $latest_free_ticket->last_booked_at = Carbon::now()->toDateTimeString();
                $latest_free_ticket->save();
                return [true, floatval($latest_free_ticket->price - $cancelledOrderDetail->price), $latest_free_ticket->id];
            }
        }
        return [false, 0, 0];
    }

    public function getLimitBookingTime(): string
    {
        $time_extension = (int)$this->settingService->getSetting('allow_booking_time_ext', 0);
        return Carbon::now()->subMinutes($time_extension)->toDateTimeString();
    }

    public function canChangeBookingDetail(BusOrderDetail $busOrderDetail): bool
    {
        if ($busOrderDetail->bus_order->date_to_start . ' ' . $busOrderDetail->time_to_start <= $this->getLimitBookingTime()) {
            return false;
        }
        return true;
    }

    public function clearLocationCaches(): bool
    {
        Cache::tags('from_locations')->flush();
        Cache::forget('to_locations');
        return true;
    }

    public function getAllBusTypes()
    {
        return Cache::remember('bus_types', 10, function () {
            return BusType::all();
        });
    }

    public function getBusLevel()
    {
        $levels = BusType::LEVELS;
        return array_map(function ($title) {
            return __($title);
        }, $levels);
    }

    public function getHolidayDates(): array
    {
        $holidays = Holiday::where('start_date', '>=', Carbon::now()->toDateString())->get();
        $dates = [];
        /** @var Holiday $holiday */
        foreach ($holidays as $holiday) {
            $date = Carbon::parse($holiday->start_date);
            while ($date->toDateString() <= $holiday->end_date) {
                if (!in_array($date->toDateString(), $dates)) {
                    $dates[] = $date->toDateString();
                }
                $date->addDay();
            }
        }
        return $dates;
    }

    public function getListBusesByDate(string $pickupDate)
    {
        $holiday = $this->checkHoliday($pickupDate);

        return RouteHour::select('id', 'route_id', 'hour', 'bus_type_id', 'quantity')
            ->with(['route', 'busType'])
            ->whereHas('route', function ($query) {
                $query->where('parent', 0);
            })
            ->where('is_holiday', empty($holiday) ? 0 : 1)
            ->get();
    }

    public function assignBus(BusAssignRequest $request): bool
    {
        DB::beginTransaction();
        try {
            /** @var BusDriver $driver */
            $driver = BusDriver::lockForUpdate()->find($request->bus_driver_1);
            if (empty($driver) && $driver->status != BusDriver::STATUS_FREE) {
                DB::rollBack();
                throw  new DataInvalidException(__('Thông tin lái xe chưa chính xác'), 400);
            }
            /** @var Bus $bus */
            $bus = Bus::lockForUpdate()->find($request->bus_id);
            if (empty($bus) && $bus->status != Bus::STATUS_FREE) {
                DB::rollBack();
                throw  new DataInvalidException(__('Thông tin xe chưa chính xác'), 400);
            }
            /** @var ListBusOrder $busOrder */
            $busOrder = ListBusOrder::lockForUpdate()->find($request->bus_order_id);

            BusAssign::create([
                'bus_order_id'      => $request->bus_order_id,
                'bus_id'            => $request->bus_id,
                'bus_driver_id_01'  => $request->bus_driver_1,
                'bus_driver_id_02'  => $request->bus_driver_id_2 ?? 0,
                'timer'             => $busOrder->route->timer,
                'hour_start'        => date('Y-m-d H:i:s', $busOrder->start_time),
                'created_by'        => Auth::id()
            ]);

            $driver->update([
                'status' => BusDriver::STATUS_BUSY
            ]);
            $bus->update([
                'status' => Bus::STATUS_BUSY
            ]);
            $busOrder->update([
                'status' => 'finish'
            ]);

            DB::commit();
            return true;
        } catch (\Exception $exception) {
            DB::rollBack();
            Log::error('[AssignBus] Error: ' . $exception->getMessage());
            throw new DataInvalidException(__('Đã có lỗi xảy ra khi, vui lòng thử lại sau.'));
        }
    }

    public function generateListBusOrder(array $route_hour_ids, $pickup_date): array
    {
        $cache_key = 'generated_list_bus_order_' . $pickup_date . '_' . sha1(implode('|', $route_hour_ids));
        if (Cache::has($cache_key)) {
            return [
                'success' => true
            ];
        }
        $route_hours = RouteHour::whereIn('id', $route_hour_ids)
            ->with(['route', 'busType', 'route.from_location', 'route.to_location'])->get();
        $list_bus = collect([]);
        foreach ($route_hours as $route_hour) {
            $list_bus = $list_bus->merge($this->getListBusForRoute($route_hour, $pickup_date, false));
        }
        /** @var BusOrderItemData $bus_order */
        foreach ($list_bus as $bus_order) {
            try {
                ListBusOrder::updateOrCreate([
                    'code' => $bus_order->booking_code,
                    'bus_type_id' => $bus_order->bus_type->id,
                    'date_to_start' => $pickup_date,
                ], [
                    'route_id' => $bus_order->route->id,
                    'route_hour_id' => $bus_order->route_hour_id,
                    'date_to_start' => $pickup_date,
                    'pos_midpoint' => 0,
                    'status' => 'pending',
                    'created_by' => 0,
                ]);
            } catch (\Exception $exception) {
                Log::error('[BookingGetOrder] Failed: ' . $exception->getMessage(), $exception->getTrace());
                return [
                    'success' => false,
                    'error' => $exception->getMessage()
                ];
            }
        }
        Cache::add($cache_key, true);
        return [
            'success' => true
        ];
    }

    public function getCancelFee(BusOrderDetail $busOrderDetail): array
    {
        if ($this->checkHoliday($busOrderDetail->bus_order->date_to_start)) {
            $settingCancelFee = $this->settingService->getSetting('cancellation_fee_holiday', '');
            $settingCancelBefore = $this->settingService->getSetting('cancellation_holiday_before', '');
        } else {
            $settingCancelFee = $this->settingService->getSetting('cancellation_fee_normal', '');
            $settingCancelBefore = $this->settingService->getSetting('cancellation_normal_before', '');
        }

        $cancelFee = 0;
        $refundType = 'full';
        if (!empty($settingCancelFee) || !empty($settingCancelBefore)) {
            $diffDays = Carbon::now()->startOfDay()->diffInDays(Carbon::parse($busOrderDetail->bus_order->date_to_start)->startOfDay());
            Log::debug('[GetCancelFee]', [
                'bus_order' => $busOrderDetail->toArray(),
                'cancel_fee' => $settingCancelFee,
                'cancel_before' => $settingCancelBefore,
                'diff_days' => $diffDays
            ]);
            if ($diffDays < $settingCancelBefore) {
                $refundType = 'no_refund';
            } else {
                $refundType = 'charge';
            }
            if (Str::contains($settingCancelFee, '%')) {
                $percent = abs((float)str_replace('%', '', $settingCancelFee));
                $cancelFee = $busOrderDetail->price * ($percent / 100);
            } else {
                $cancelFee = abs((float)$settingCancelFee);
            }
        } else {
            Log::debug('[GetCancelFee]', [
                'bus_order' => $busOrderDetail->toArray(),
                'cancel_fee' => $settingCancelFee,
                'cancel_before' => $settingCancelBefore
            ]);
        }
        return [$cancelFee, $refundType];
    }

    public function isHolidayBookingDetail(BusOrderDetail $busOrderDetail): bool
    {
        return !empty($this->checkHoliday($busOrderDetail->bus_order->date_to_start));
    }

    public function canChangeDate(BusOrderDetail $busOrderDetail, User $user = null): bool
    {
        if ($this->isHolidayBookingDetail($busOrderDetail)) {
            $allowRoles = $this->settingService->getSetting('allow_change_holiday_ticket_roles', ['Managers', 'Supervisors']);
            if (empty($user) || !$user->hasRole($allowRoles)) {
                return false;
            }
        }
        return true;
    }

    private function _getTimerFromStart(int $checkLocationId, $availableRoutes, Route $parentRoute = null): array
    {
        /** @var Route $prevRoute */
        $prevRoute = $availableRoutes->where('parent', $parentRoute->id)
            ->where('to', $checkLocationId)->first();
        $timer = 0;
        $from_route_id = 0;
        if (!empty($prevRoute)) {
            $timer = Carbon::parse($prevRoute->timer)->secondsSinceMidnight();
            $from_route_id = $prevRoute->id;
            if ($prevRoute->from != $parentRoute->from) {
                [$sub_timer, $sub_from_route_id] = $this->_getTimerFromStart($prevRoute->from, $availableRoutes, $parentRoute);
                $timer += $sub_timer;
                if (!empty($sub_from_route_id)) {
                    $from_route_id = $sub_from_route_id;
                }
            }
        }
        return [$timer, $from_route_id];
    }

    private function _getCodeCustomerBook(Route $bookedRoute, string $startDate): string
    {
        $code = $bookedRoute->from_location->loc_id . $bookedRoute->to_location->loc_id .
            Carbon::parse($startDate)->format('dmY');
        $countKey = 'booked_count_' . $code;
        Cache::remember($countKey, 60*60*24*15, function () use ($code) {
            return CustomerBookDetail::where('code', 'LIKE', $code . '%')->count();
        });
        $code .= str_pad(Cache::increment($countKey), 4, 0, STR_PAD_LEFT);
        return $code;
    }
}
