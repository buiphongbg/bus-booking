<?php


namespace App\Services;


use App\Events\BookingCancelled;
use App\Events\BookingUpdated;
use App\Http\Requests\BookSeatRequest;
use App\Http\Requests\ConfirmBookingRequest;
use App\Http\Requests\GetBookingOrderRequest;
use App\Models\BusType;
use App\Models\Customer;
use App\Models\Holiday;
use App\Models\ListBusOrder;
use App\Models\RouteNumber;
use App\Models\Route;
use App\Models\RouteHour;
use App\Models\RoutePrice;
use App\Models\BusOrderDetail;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class BookingService
{
    public function getOrder(GetBookingOrderRequest $request)
    {
        $pickup_date = Carbon::createFromFormat('d-m-Y', $request->pickup_date)->toDateString();
        /** @var RouteHour $route_hour */
        $route_hour = RouteHour::where('id', $request->route_hour_id)->first();
        if (!empty($route_hour)) {
            /** @var Route $origin_route */
            $origin_route = Route::where('id', $route_hour->origin_route_id)->first();

            $number_of_bus = $this->getRouteNumber($route_hour->id, $pickup_date);
            /** @var RouteHour $origin_route_hour */
            $origin_route_hour = $this->getParentRouteStartTime($route_hour, $origin_route);

            $booking_time = Carbon::parse($pickup_date . (!empty($origin_route_hour) ? ' ' . $origin_route_hour : ''))
                ->timestamp;

            $booking_code = $origin_route->from_location->code . $origin_route->to_location->code .
                $booking_time . Str::padLeft($request->bus_type_id, 3, '0');

            $bus_orders = ListBusOrder::where('code', 'like', $booking_code . '%')->with('order_details')->get();

            if ($bus_orders->count() < $number_of_bus) {
                $start_index = $bus_orders->count() + 1;
                $bus_orders = [];
                for ($number = $start_index; $number <= $number_of_bus; $number++) {
                    $bus_orders[] = [
                        'code' => $booking_code . Str::padLeft($number, 2, '0'),
                        'route_id' => $origin_route->id ?? 0,
                        'bus_type_id' => $request->bus_type_id,
                        'date_to_start' => $pickup_date,
                        'time_to_start' => ($number > 1) ? $route_hour->hour : $origin_route_hour->hour,
                        'pos_midpoint' => 0,
                        'status' => 'pending',
                        'created_by' => session('booking_agent_id'),
                        'created_at' => Carbon::now()->toDateTimeString()
                    ];
                }
                ListBusOrder::insert($bus_orders);
                $bus_orders = ListBusOrder::where('code', 'like', $booking_code . '%')->with('order_details')->get();
            }
            return $bus_orders;
        }
        return null;
    }

    public function getBusByRoute(int $from_location_id, int $to_location_id)
    {
        return Route::where('from', $$from_location_id)
            ->where('to', $to_location_id)
            ->first();
    }

    public function getRouteNumber(int $route_hour_id, string $pickup_date): int
    {
        $holiday = $this->checkHoliday($pickup_date);
        if (!empty($holiday)) {
            /** @var RouteNumber $route_number */
            $route_number = RouteNumber::where('route_hour_id', $route_hour_id)
                ->where('holiday_id', $holiday->id)->first();
            if (!empty($route_number)) {
                return $route_number->quantity;
            }
        }
        return 1;
    }

    public function getPriceForBookingByRouteHour(int $route_hour_id, string $pickup_date, int $bus_type_id)
    {
        $route_hour = RouteHour::where('id', $route_hour_id)->first();
        return $this->getPriceForBooking($route_hour->route_id, $pickup_date, $bus_type_id);
    }

    public function getPriceForBooking(int $route_id, string $pickup_date, int $bus_type_id)
    {
        $holiday = $this->checkHoliday($pickup_date);

        $query = RoutePrice::where('route_id', $route_id)
            ->where('bus_type_id', $bus_type_id);

        if (!empty($holiday)) {
            $query->where(function ($query) use ($holiday) {
                $query->where('holiday_id', $holiday->id)
                    ->orWhere('holiday_id', null);
            });
        }
        return $query->orderBy('holiday_id', 'desc')->first();
    }

    public function checkHoliday(string $check_date)
    {
        return Cache::remember('holiday_for_' . $check_date, 60 * 10, function () use ($check_date) {
            return Holiday::where('start_date', '>=', $check_date)
                ->where('end_date', '<=', $check_date)->first();
        });
    }

    public function bookSeat(BookSeatRequest $request): array
    {
        try {
            /** @var ListBusOrder $bus_order */
            $bus_order = ListBusOrder::where('id', $request->order_id)->first();
            /** @var RouteHour $route_hour */
            $route_hour = RouteHour::where('id', $request->route_hour_id)->first();
            /** @var RoutePrice $price */
            $price = $this->getPriceForBooking($route_hour->route_id, $bus_order->date_to_start, $bus_order->bus_type_id);

            $time_to_end = $this->getEndTimeForRoute($route_hour->route, $route_hour->hour);

            $condition = [
                ['bus_order_id', $request->order_id],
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
                return [
                    'success' => false,
                    'message' => __('Seat have been booked')
                ];
            }

            $order_detail = new BusOrderDetail([
                'bus_order_id' => $request->order_id,
                'route_id' => $route_hour->route_id,
                'price' => !empty($price->special_price) ? $price->special_price : $price->reg_price,
                'seat_id' => $request->seat_id,
                'time_to_start' => $route_hour->hour,
                'time_to_end' => $time_to_end,
                'seat_status' => 'incomplete',
                'created_by' => session('booking_agent_id')
            ]);
            $order_detail->save();
            event(new BookingUpdated($order_detail));
            return [
                'success' => true,
                'id' => $order_detail->id
            ];
        } catch (\Exception $exception) {
            Log::error('[BookSeat] ' . $exception->getMessage());
            return [
                'success' => false,
                'message' => __('The reservation could not be made, please try again')
            ];
        }
    }

    public function cancelBooking(int $id): array
    {
        try {
            /** @var BusOrderDetail $order_detail */
            $order_detail = BusOrderDetail::where('id', $id)->first();
            if (!empty($order_detail) && $order_detail->canCancel()) {
                $order_detail->delete();
                event(new BookingCancelled($order_detail));
                return [
                    'success' => true
                ];
            } else {
                return [
                    'success' => false,
                    'message' => __('Cannot cancel booking')
                ];
            }
        } catch (\Exception $exception) {
            return [
                'success' => false,
                'message' => __('The reservation could not be made, please try again')
            ];
        }
    }

    public function confirmBooking(ConfirmBookingRequest $request): array
    {
        $order_details = BusOrderDetail::whereIn('id', $request->book_detail_ids)->get();
        if ($order_details->where('created_by', '<>', session('booking_agent_id'))->count() > 0) {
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

        $customer = Customer::where('phone', $request->customer_info['phone'])
            ->orWhere('email', $request->customer_info['email'])->first();
        if (empty($customer)) {
            $customer = new Customer($request->customer_info);
            $customer->save();
        }

        BusOrderDetail::whereIn('id', $request->book_detail_ids)->update([
            'customer_id' => $customer->id,
            'seat_status' => 'complete'
        ]);

        $order_details = BusOrderDetail::whereIn('id', $request->book_detail_ids)->get();
        foreach ($order_details as $order_detail) {
            event(new BookingUpdated($order_detail));
        }

        return [
            'success' => true,
            'order_id' => $order_details->first()->bus_order_id,
            'customer_id' => $customer->id
        ];
    }

    public function getBookingInfo(int $order_id, int $customer_id): array
    {
        return [
            ListBusOrder::where('id', $order_id)->first(),
            BusOrderDetail::where('bus_order_id', $order_id)->where('customer_id', $customer_id)
                ->with('customer')
                ->get()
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

    public function getBookedSeatsForOrder(ListBusOrder $busOrder, int $route_hour_id)
    {
        /** @var RouteHour $route_hour */
        $route_hour = RouteHour::where('id', $route_hour_id)->first();
        $time_to_end = $this->getEndTimeForRoute($route_hour->route, $route_hour->hour);
        $query = BusOrderDetail::where([
            ['bus_order_id', $busOrder->id],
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

    public function getParentRouteStartTime(RouteHour $route_hour, Route $parent_route = null)
    {
        $list_hours = RouteHour::where('route_id', $route_hour->route_id)->orderBy('hour')->pluck('hour')->toArray();
        if (!empty($parent_route)) {
            $parent_route = Route::where('id', $route_hour->origin_route_id)->first();
            $parent_route_hours = RouteHour::where('route_id', $parent_route->id)->orderBy('hour')
                ->pluck('hour')->toArray();
            $hour_index = array_search($route_hour->hour, $list_hours, true);
            if (!empty($hour_index)) {
                return $parent_route_hours[$hour_index];
            }
        }
        return null;
    }

    public function getListBusForRoute(RouteHour $routeHour, string $pick_up_date)
    {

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
            case 37:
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
}
