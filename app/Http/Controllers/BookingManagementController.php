<?php

namespace App\Http\Controllers;


use App\Http\Requests\BookingChangeDateRequest;
use App\Http\Requests\BookingManagementRequest;
use App\Http\Requests\CancelConfirmedBookingRequest;
use App\Http\Requests\ConfirmPaymentBookingRequest;
use App\Http\Requests\GetAvailableSeatsRequest;
use App\Http\Requests\GetBookingOrderRequest;
use App\Models\Agent;
use App\Models\BusOrderDetail;
use App\Models\ListBusOrder;
use App\Models\Location;
use App\Models\Route;
use App\Services\BookingService;
use App\Services\RouteService;
use Carbon\Carbon;
use Carbon\Exceptions\InvalidFormatException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\View;
use JetBrains\PhpStorm\ArrayShape;

class BookingManagementController extends Controller
{
    protected RouteService $routeService;
    protected BookingService $bookingService;

    public function __construct(RouteService $routeService, BookingService $bookingService)
    {
        $this->routeService = $routeService;
        $this->bookingService = $bookingService;
    }

    public function index(BookingManagementRequest $request)
    {
        $page_size = 15;
        $current_route = '';
        $limit_date = $this->bookingService->getLimitBookingDate();
        $holidays = $this->bookingService->getHolidayDates();
        $from_locations = $this->bookingService->getFromLocations();
        $from_location_ids = $from_locations->pluck('id')->toArray();
        if (!empty($from_location_ids)) {
            $availableRoutes = $this->routeService->listByFromLocations($from_location_ids);
        }

        $query = BusOrderDetail::whereIn('seat_status', ['confirm', 'complete']);
        try {
            $query->whereHas('bus_order', function ($query) use ($request) {
                if (!empty($request->start_date)) {
                    $query->where('date_to_start', Carbon::createFromFormat('d-m-Y', $request->start_date)->toDateString());
                } else {
                    $query->where('date_to_start', '>=', Carbon::now()->toDateString());
                }
            });
        } catch (InvalidFormatException $exception) {
            return redirect()->back()->withErrors('Invalid date format');
        }
        if (!empty($request->from_id) && !empty($request->to_id)) {
            $availableRoutes = $this->routeService->getRoutesByLocation($request->from_id, $request->to_id, $from_location_ids);
            $query->where('start_location_id', $request->from_id);
        }

        if (!empty($request->route_id)) {
            $query->where('route_id', $request->route_id);
            $current_route = Route::find($request->route_id)->name;
        } elseif (!empty($availableRoutes)) {
            $query->whereIn('route_id', $availableRoutes->pluck('id')->toArray());
        }
        if (!empty($request->customer_phone) || !empty($request->customer_name)) {
            $query->whereHas('customer_book.customer', function ($query) use ($request) {
                if (!empty($request->customer_phone)) {
                    $query->where('phone', 'like', '%' . $request->customer_phone . '%');
                }
                if (!empty($request->customer_name)) {
                    $query->where('name', 'like', '%' . $request->customer_name . '%');
                }
            });
        }

        $order_details = $query->with(['bus_order', 'bus_order.bus_type', 'route', 'customer_book.customer'])
            ->orderBy('created_at', 'DESC')
            ->paginate($page_size);
        return view('booking_management.index', compact('order_details', 'page_size',
            'current_route', 'limit_date', 'from_locations', 'holidays'));
    }

    #[ArrayShape(['success' => "bool", 'order_details' => "array", 'order_detail' => "array", 'message' => "string"])]
    public function getOrderDetailInfo(Request $request, $id = null): array
    {
        $bookingIds = $request->input('booking_ids');
        if (!empty($bookingIds) && is_array($bookingIds)) {
            $order_details = BusOrderDetail::whereIn('id', $bookingIds)
                ->with(['route', 'route.from_location', 'route.to_location'])
                ->get();

            return [
                'success' => true,
                'message' => '',
                'order_details' => $order_details->map(function ($order_detail) {
                    $order_detail_info = $order_detail->only(['id', 'seat_id', 'price', 'time_to_start']);
                    $order_detail_info['route_name'] = $order_detail->route->name;
                    $order_detail_info['from_id'] = $order_detail->route->from;
                    $order_detail_info['to_id'] = $order_detail->route->to;
                    $order_detail_info['start_date'] = $order_detail->bus_order->date_to_start;
                    $order_detail_info['cancel_fee'] = $this->bookingService->getCancelFee($order_detail);
                    $order_detail_info['is_holiday'] = $this->bookingService->isHolidayBookingDetail($order_detail);
                    return $order_detail_info;
                })
            ];
        } elseif (!empty($id)) {
            $order_detail = BusOrderDetail::find($id);
            if (!empty($order_detail)) {
                $order_detail_info = $order_detail->only(['id', 'seat_id', 'price', 'time_to_start']);
                $order_detail_info['route_name'] = $order_detail->route->name;
                $order_detail_info['from_id'] = $order_detail->route->from;
                $order_detail_info['to_id'] = $order_detail->route->to;
                $order_detail_info['start_date'] = $order_detail->bus_order->date_to_start;
                $order_detail_info['cancel_fee'] = $this->bookingService->getCancelFee($order_detail);
                $order_detail_info['is_holiday'] = $this->bookingService->isHolidayBookingDetail($order_detail);
                $order_detail_info['can_change'] = $this->bookingService->canChangeDate($order_detail, Auth::user());
                return [
                    'success' => true,
                    'message' => '',
                    'order_detail' => $order_detail_info
                ];
            }
        }

        return [
            'success' => false,
            'message' => ''
        ];
    }

    public function cancelBooking(CancelConfirmedBookingRequest $request, BusOrderDetail $order_detail): array
    {
        $result = $this->bookingService->cancelBooking($order_detail->id, $request);
        if ($result['success']) {
            $message = '';
            if ($result['has_free_ticket']) {
                if (!empty($result['price_diff'])) {
                    if ($result['price_diff'] > 0) {
                        $message = __('01 Vé Miễn Phí sẽ được thu hồi. Phụ thu +' . number_format($result['price_diff']) . ' khi hủy vé này!');
                    } else {
                        $message = __('01 Vé Miễn Phí sẽ được thu hồi. Hoàn phí ' . number_format($result['price_diff']) . ' khi hủy vé này!');
                    }
                } else {
                    $message = __('01 Vé miễn phí sẽ được thu hồi. Không hoàn tiền khi huỷ vé này!');
                }
            }
            return [
                'success' => true,
                'invoice_url' => !empty($result['invoice_code']) ? route('booking.summary', ['booking_code' => $result['invoice_code']]) : '',
                'message' => $message
            ];
        }
        return [
            'success' => false,
            'message' => $result['message']
        ];
    }

    public function confirmPayment(ConfirmPaymentBookingRequest $request): array
    {
        $agent = Agent::where('code', $request->agent_code)->first();
        if ($agent->status != Agent::STATUS_ACTIVE) {
            return [
                'success' => false,
                'message' => __('Mã nhân viên tạm ngừng hoạt động. Liên hệ quản lý.')
            ];
        }

        $result = $this->bookingService->confirmPaymentBooking($request, $agent);
        if ($result['success']) {
            return [
                'success' => true,
                'summary_url' => route('booking.summary', ['booking_code' => $result['booking_code']])
            ];
        } else {
            return [
                'success' => false,
                'message' => $result['message']
            ];
        }
    }

    public function getDataForChangeDate(Request $request): array
    {
        try {
            $pickup_date = Carbon::createFromFormat('d-m-Y', $request->input('pickup_date'))->toDateString();
            if ($pickup_date < Carbon::now()->toDateString()) {
                return [
                    'success' => false,
                    'message' => __('Không thể chọn ngày trong quá khứ')
                ];
            }
            if (!$this->bookingService->validateStartDate($request->input('pickup_date'))) {
                return [
                    'success' => false,
                    'message' => __('Ngày đón không phù hợp, không thể đặt xe muộn hơn ngày ' .
                        Carbon::parse($this->bookingService->getLimitBookingDate())->format('d-m-Y'))
                ];
            }
        } catch (InvalidFormatException $exception) {
            return [
                'success' => false,
                'message' => __('Thời gian không đúng định dạng')
            ];
        }
        $agent = Agent::where('code', $request->input('agent_code'))->first();
        if (empty($agent)) {
            return [
                'success' => false,
                'message' => __('Thiếu thông tin nhân viên')
            ];
        } elseif ($agent->status != Agent::STATUS_ACTIVE) {
            return [
                'success' => false,
                'message' => __('Mã nhân viên tạm ngừng hoạt động. Liên hệ quản lý.')
            ];
        } else {
            $booking_order_request = new GetBookingOrderRequest([
                'from_id' => $request->input('from_id', 0),
                'to_id' => $request->input('to_id', 0),
                'bus_type_id' => $request->input('bus_type_id', 0),
                'pickup_date' => $request->input('pickup_date', ''),
                'route_hour_id' => $request->input('route_hour_id', 0)
            ]);
            [$order_route_hours, $bus_orders, $error] = $this->bookingService->getOrder($booking_order_request, $agent->id, true);

            $bus_orders = $bus_orders->map(function ($bus_order) use ($order_route_hours) {
                /** @var ListBusOrder $bus_order */
                $bus_order->append('bus_index');
                $bus_order->route_hour_id = $order_route_hours[$bus_order->code] ?? 0;
                return $bus_order;
            });
            return [
                'success' => true,
                'bus_orders' => $bus_orders,
                'route_hours' => $order_route_hours
            ];
        }
    }

    public function getAvailableSeats(GetAvailableSeatsRequest $request): array
    {
        /** @var ListBusOrder $bus_order */
        $bus_order = ListBusOrder::where('code', $request->bus_order_code)->first();
        if (!empty($bus_order)) {
            $list_seats = $this->bookingService->getListSeatId($bus_order->bus_type);
            $booked_seats = $this->bookingService->getBookedSeatsForOrder($bus_order, $request->route_hour_id);
            $booked_seat_ids = !empty($booked_seats) ? $booked_seats->pluck('seat_id')->toArray() : [];
            if (!empty($booked_seat_ids)) {
                $list_seats = array_diff($list_seats, $booked_seat_ids);
            }
            return [
                'success' => true,
                'seats' => $list_seats
            ];
        } else {
            return [
                'success' => false,
                'message' => __('Thiếu thông tin chuyến xe')
            ];
        }
    }

    public function changeDate(BookingChangeDateRequest $request): array
    {
        $bus_order_detail = BusOrderDetail::find($request->current_order_detail_id);
        if (!$this->bookingService->canChangeDate($bus_order_detail, Auth::user())) {
            return [
                'success' => false,
                'message' => __('Không thể đổi ngày cho vé, vui lòng liên hệ quản lý.')
            ];
        }
        $result = $this->bookingService->changeDate($request);
        Log::debug('[ChangeDate]', [
            'request' => $request->input(),
            'result' => $result
        ]);
        if ($result['success']) {
            return [
                'success' => true,
                'message' => '',
                'summary_url' => $result['status'] == 'complete' ?
                    route('booking.summary', ['booking_code' => $result['booking_code'], 'type' => 'change']) : ''
            ];
        } else {
            return [
                'success' => false,
                'message' => $result['message']
            ];
        }
    }

    public function verifyAgentCode(Request $request): array
    {
        if (!empty($request->input('code'))) {
            /** @var Agent $agent */
            $agent = Agent::where('code', $request->code)->first();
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
            return [
                'success' => true,
                'agent_id' => $agent->id
            ];
        } else {
            return [
                'success' => false,
                'message' => __('Thiếu tham số, vui lòng kiểm tra lại')
            ];
        }
    }

    #[ArrayShape(['items' => "array"])]
    public function getRoutes(Request $request): array
    {
        $fromLocations = $this->bookingService->getLimitFromLocation();
        $routes = $this->routeService->getListRouteForSelect(
            $request->input('q'),
            $fromLocations
        );
        return [
            'items' => $routes
        ];
    }
}
