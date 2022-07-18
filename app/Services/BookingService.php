<?php


namespace App\Services;


use App\Events\BookingCancelled;
use App\Events\BookingUpdated;
use App\Http\Requests\BookSeatRequest;
use App\Http\Requests\ConfirmBookingRequest;
use App\Http\Requests\ConfirmPaymentRequest;
use App\Http\Requests\GetBookingOrderRequest;
use App\Models\BusType;
use App\Models\Customer;
use App\Models\Holiday;
use App\Models\ListBusOrder;
use App\Models\Location;
use App\Models\RouteNumber;
use App\Models\Route;
use App\Models\RouteHour;
use App\Models\RoutePrice;
use App\Models\BusOrderDetail;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Support\Collection;

class BookingService
{
    public function getOrder(GetBookingOrderRequest $request)
    {
        $pickup_date = Carbon::createFromFormat('d-m-Y', $request->pickup_date)->toDateString();
        $route_hour_ids = explode('|', $request->route_hour_id);
        /** @var RouteHour $route_hour */
        $route_hours = RouteHour::whereIn('id', $route_hour_ids)->get();
        if (!empty($route_hours)) {
            $list_bus = collect([]);
            foreach ($route_hours as $route_hour) {
                $list_bus = $list_bus->merge($this->getListBusForRoute($route_hour, $pickup_date));
            }
            $bus_orders = [];
            $order_route_hours = [];
            /** @var RouteHour $bus_route_hour */
            foreach ($list_bus as $index => $bus_route_hour) {
                try {
                    $booking_code = $bus_route_hour->route->from_location->code . $bus_route_hour->route->to_location->code .
                        Carbon::parse($pickup_date . ' ' . $bus_route_hour->hour)->timestamp .
                        Str::padLeft($request->bus_type_id, 3, '0') .
                        Str::padLeft($index + 1, 2, '0');
                    $bus_orders[] = ListBusOrder::updateOrCreate([
                        'code' => $booking_code,
                        'bus_type_id' => $request->bus_type_id,
                        'date_to_start' => $pickup_date,
                    ], [
                        'route_id' => $bus_route_hour->route_id,
                        'date_to_start' => $pickup_date,
                        'pos_midpoint' => 0,
                        'status' => 'pending',
                        'created_by' => session('booking_agent_id'),
                    ]);
                    $order_route_hours[$booking_code] = $bus_route_hour->id;
                } catch (\Exception $exception) {
                    Log::error('[BookingGetOrder] Failed: ' . $exception->getMessage(), $exception->getTrace());
                    return [
                        null,
                        null,
                        'error' => $exception->getMessage()
                    ];
                }
            }

            return [
                $order_route_hours,
                ListBusOrder::whereIn('id', collect($bus_orders)->pluck('id')->toArray())
                ->with('route', 'route.from_location', 'route.to_location', 'bus_type')->get(),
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
        $route_hour = RouteHour::find($route_hour_id);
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
            $bus_order = ListBusOrder::where('code', $request->order_code)->first();
            /** @var RouteHour $route_hour */
            $route_hour = RouteHour::find($request->route_hour_id);
            /** @var RoutePrice $price */
            $price = $this->getPriceForBooking($route_hour->route_id, $bus_order->date_to_start, $bus_order->bus_type_id);

            $time_to_end = $this->getEndTimeForRoute($route_hour->route, $route_hour->hour);

            $condition = [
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
                'price' => !empty($price->special_price) ? $price->special_price : $price->reg_price,
                'seat_id' => $request->seat_id,
                'time_to_start' => $route_hour->hour,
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
            $order_detail = BusOrderDetail::find($id);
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
        if ($order_details->where('seat_status', 'confirm')->count() > 0) {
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
            'seat_status' => 'confirm'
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

    public function confirmPayment(ConfirmPaymentRequest $request): array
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

        BusOrderDetail::whereIn('id', $request->book_detail_ids)->update([
            'seat_status' => 'complete'
        ]);

        $order_details = BusOrderDetail::whereIn('id', $request->book_detail_ids)->get();
        foreach ($order_details as $order_detail) {
            event(new BookingUpdated($order_detail));
        }

        try {
            $customer = $order_details->first()->customer;
            if (!empty($customer)) {
                $customer->increment('booked_count', 1);
            }
        } catch (\Exception $exception) {
            Log::error('[Booking] Confirm payment: ' . $exception->getMessage());
        }

        return [
            'success' => true,
            'order_code' => $order_details->first()->bus_order->code ?? '',
            'customer_id' => $customer->id ?? 0
        ];
    }

    public function getBookingInfo(string $order_code, int $customer_id): array
    {
        $bus_order = ListBusOrder::where('code', $order_code)->first();
        return [
            $bus_order,
            BusOrderDetail::where('bus_order_id', $bus_order->id)->where('customer_id', $customer_id)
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

    public function getBookedSeatsForOrder(ListBusOrder $bus_order, int $route_hour_id, string $start_time)
    {
        /** @var RouteHour $route_hour */
        $route_hour = RouteHour::find($route_hour_id);
        $time_to_end = $this->getEndTimeForRoute($route_hour->route, $start_time);
        $query = BusOrderDetail::where([
            ['bus_order_id', $bus_order->id],
            [function ($query) use ($start_time) {
                $query->where('time_to_end', '>', $start_time)
                    ->orWhere('time_to_end', null);
            }]
        ]);
        if (!empty($time_to_end)) {
            $query->where('time_to_start', '<', $time_to_end);
        }
        return $query->get();
    }

    public function getParentRouteHour(RouteHour $route_hour, Route $parent_route = null)
    {
        $list_hours = RouteHour::where('route_id', $route_hour->route_id)->orderBy('hour')->pluck('hour')->toArray();

        if (empty($parent_route) && !empty($route_hour->origin_route_id)) {
            $parent_route = Route::find($route_hour->origin_route_id);
        }

        if (!empty($parent_route)) {
            $parent_route_hours = RouteHour::where('route_id', $parent_route->id)
                ->with('route', 'route.from_location', 'route.to_location')
                ->orderBy('hour')->get();
            $hour_index = array_search($route_hour->hour, $list_hours, true);
            if ($hour_index >= 0) {
                return $parent_route_hours[$hour_index];
            }
        }
        return null;
    }

    public function getListBusForRoute(RouteHour $route_hour, string $pickup_date): Collection
    {
        $list_routes = Route::where('parent', $route_hour->origin_route_id)->get();
        $mid_point_hours = RouteHour::where(function ($query) use ($route_hour, $list_routes) {
                $query->whereIn('route_id', $list_routes->pluck('id')->toArray())
                    ->orWhere('route_id', $route_hour->origin_route_id);
            })
            ->orderBy('route_id')->orderBy('hour')->get()->groupBy('route_id');

        $parent_route_hour = $this->getParentRouteHour($route_hour);

        $check_route_end_time = $this->getEndTimeForRoute($route_hour->route, $route_hour->hour);

        $current_hour_index = array_search($route_hour->hour, $mid_point_hours[$route_hour->route_id]->pluck('hour')->toArray(), true);

        $routes = [];
        $route_hour_ids = [];
        foreach ($mid_point_hours as $route_id => $route_hours) {
            $hour = $route_hours->pluck('hour')->toArray()[$current_hour_index] ?? '';
            if (!empty($hour) && $hour <= $route_hour->hour) {
                $routes[$route_id] = [
                    'id' => $route_id,
                    'hour' => $hour
                ];
                $route_hour_ids[] = $route_hours->where('hour', $hour)->first()->id ?? 0;
            }
        }
        $holiday = $this->checkHoliday($pickup_date);
        $list_bus = [$parent_route_hour];
        if (!empty($holiday)) {
            $available_bus_numbers = RouteNumber::where('holiday_id', $holiday->id)
                ->with('route_hour', 'route_hour.route', 'route_hour.route.from_location', 'route_hour.route.to_location')
                ->where('quantity', '>', 1)
                ->whereIn('route_hour_id', $route_hour_ids)->get();
            if ($available_bus_numbers->count() > 0) {
                /** @var RouteNumber $available_bus_number */
                foreach ($available_bus_numbers as $available_bus_number) {
                    $route = $available_bus_number->route_hour->route;
                    $end_time = $this->getEndTimeForRoute($route, $routes[$route->id]['hour']);
                    if (empty($end_time) || ($end_time >= $check_route_end_time && !empty($check_route_end_time))) {
                        $list_bus[] = $available_bus_number->route_hour;
                    }
                }
            }
        }
        return collect($list_bus);
    }

    public function checkSeatInfo(ListBusOrder $bus_order, array $seat_ids)
    {
        $start_time = date('H:i:s', $bus_order->start_time);
        $route_hours = RouteHour::where('route_id', $bus_order->route_id)->get();
        $time_index = array_search($start_time, $route_hours->pluck('hour')->toArray());
        // get list break time route
        $list_routes = Route::where('parent', $bus_order->route_id)->get();
        if (!empty($list_routes)) {
            $mid_point_hours = RouteHour::whereIn('route_id', $list_routes->pluck('id')->toArray())
                ->with('route', 'route.from_location', 'route.to_location')
                ->orderBy('route_id')->orderBy('hour')->get()->groupBy('route_id');
            $locations = [];
            foreach ($mid_point_hours as $route_id => $hours) {
                $hour = $hours->pluck('hour')->toArray()[$time_index] ?? '';
                /** @var RouteHour $route_hour */
                $route_hour = $hours->where('hour', $hour)->first();
                $locations[$route_hour->route->from] = [
                    'location_id' => $route_hour->route->from,
                    'location_name' => $route_hour->route->from_location->name,
                    'hour' => $hour
                ];
            }
            // Add last location
            $locations[$bus_order->route->to] = [
                'location_id' => $bus_order->route->to,
                'location_name' => $bus_order->route->to_location->name,
                'hour' => null
            ];
        }

        $booked_seats = BusOrderDetail::where('bus_order_id', $bus_order->id)
            ->whereIn('seat_id', $seat_ids)
            ->with('route', 'route.from_location', 'route.to_location')->get()->groupBy('seat_id');

        $available_routes = [];
        foreach ($booked_seats as $seat_id => $booked_list) {
            $sub_locations = $locations;
            foreach ($locations as $index => $location) {
                unset($sub_locations[$index]);
                $available_routes[$seat_id] = [];
                $booked_count = $booked_list->filter(function ($item) use ($location) {
                    return $item->time_to_start <= $location['hour'] && ($item->time_to_end > $location['hour'] || empty($item->time_to_end));
                })->count();

                if (!empty($location['hour']) && $booked_count == 0) {
                    $from_location_id = $location['location_id'];
                    $from_location_name = $location['location_name'];
                    foreach ($sub_locations as $sub_location) {
                        if (empty($sub_location['hour'])) {
                            if ($booked_list->where('time_to_end', null)->count() == 0) {
                                $available_routes[$seat_id][] = [
                                    'from_location' => $from_location_id,
                                    'from_name' => $from_location_name,
                                    'to_location' => $sub_location['location_id'],
                                    'to_name' => $sub_location['location_name']
                                ];
                            }
                        } elseif (!empty($sub_location['hour']) && $booked_list->where('time_to_start', '<', $sub_location['hour'])->count() == 0) {
                            $available_routes[$seat_id][] = [
                                'from_location' => $from_location_id,
                                'from_name' => $from_location_name,
                                'to_location' => $sub_location['location_id'],
                                'to_name' => $sub_location['location_name']
                            ];
                        }
                    }
                }
            }
        }

        return [
            'booked_route' => $booked_seats->map(function ($list_order_detail) {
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
            }),
            'available_routes' => $available_routes
        ];
    }

    public function getFromLocations()
    {
        return Cache::rememberForever('from_locations', function () {
            $from_location_ids = array_unique(Route::pluck('from')->toArray());
            if (!empty($from_location_ids)) {
                $locations = Location::select('id', 'name', 'code', 'loc_id', 'main')
                    ->whereIn('id', $from_location_ids)->with('sub_locations', function ($query) {
                        $query->where('main', 0);
                    })->get();
                $from_locations = [];
                /** @var Location $location */
                foreach ($locations as $location) {
                    $from_locations[] = $location;
                    if (!empty($location->sub_locations)) {
                        foreach ($location->sub_locations as $sub_location) {
                            $from_locations[] = $sub_location;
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

    public function clearLocationCaches()
    {
        Cache::forget('from_locations');
        Cache::forget('to_locations');
        return true;
    }
}
