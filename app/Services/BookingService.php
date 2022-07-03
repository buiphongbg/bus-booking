<?php


namespace App\Services;


use App\Events\BookingUpdated;
use App\Http\Requests\ConfirmBookingRequest;
use App\Http\Requests\GetBookingOrderRequest;
use App\Models\BusType;
use App\Models\Customer;
use App\Models\Holiday;
use App\Models\ListXeOrder;
use App\Models\RouteNumber;
use App\Models\Tuyen;
use App\Models\TuyenHour;
use App\Models\TuyenPrice;
use App\Models\XeOrderDetail;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class BookingService
{
    public function getOrder(GetBookingOrderRequest $request)
    {
        $pickup_date = Carbon::createFromFormat('d-m-Y', $request->pickup_date)->toDateString();
        /** @var TuyenHour $tuyen_hour */
        $tuyen_hour = TuyenHour::where('id', $request->tuyen_hour_id)->first();
        if (!empty($tuyen_hour)) {
            /** @var Tuyen $origin_tuyen */
            $origin_tuyen = Tuyen::where('id', $tuyen_hour->origin_tuyen_id)->first();
            // todo: check create code with number of bus
            $number_of_bus = $this->getRouteNumber($tuyen_hour->id, $request->pickup_date);
            $price = $this->getPriceForBooking($tuyen_hour->tuyen_id, $pickup_date, $request->bus_type_id);

            $booking_time = Carbon::parse($pickup_date . ' ' . $tuyen_hour->hour)->timestamp;
            $booking_code = $origin_tuyen->from_location->code . $origin_tuyen->to_location->code .
                $booking_time . Str::padLeft($request->bus_type_id, 3, '0');

            $bus_orders = ListXeOrder::where('code', 'like', $booking_code . '%')->with('order_details')->get();

            if ($bus_orders->count() == 0) {
                $bus_orders = [];
                for ($number = 1; $number <= $number_of_bus; $number++) {
                    $bus_orders[] = [
                        'code' => $booking_code . Str::padLeft($number, 2, '0'),
                        'tuyen_xe_id' => $price->id ?? 0,
                        'ngay_khoi_hanh' => $pickup_date,
                        'pos_midpoint' => 0,
                        'status' => 'pending',
                        'created_by' => Auth::id(),
                        'created_at' => Carbon::now()->toDateTimeString()
                    ];
                }
                ListXeOrder::insert($bus_orders);
                $bus_orders = ListXeOrder::where('code', 'like', $booking_code . '%')->with('order_details')->get();
            }
            return $bus_orders;
        }
        return null;
    }

    public function getBusByRoute(int $from_location_id, int $to_location_id)
    {
        return Tuyen::where('from', $$from_location_id)
            ->where('to', $to_location_id)
            ->first();
    }

    public function getRouteNumber(int $tuyen_hour_id, string $pickup_date): int
    {
        $holiday = $this->checkHoliday($pickup_date);
        if (!empty($holiday)) {
            /** @var RouteNumber $route_number */
            $route_number = RouteNumber::where('tuyen_hour_id', $tuyen_hour_id)
                ->where('holiday_id', $holiday->id)->first();
            if (!empty($route_number)) {
                return $route_number->quantity;
            }
        }
        return 1;
    }

    public function getPriceForBooking(int $tuyen_id, string $pickup_date, int $bus_type_id)
    {
        $holiday = $this->checkHoliday($pickup_date);

        $query = TuyenPrice::where('tuyen_id', $tuyen_id)
            ->where('bus_type_id', $bus_type_id);

        if (!empty($holiday)) {
            $query->where('holiday_id', $holiday->id);
        }
        return $query->first();
    }

    public function checkHoliday(string $check_date)
    {
        return Cache::remember('holiday_for_' . $check_date, 60 * 10, function () use ($check_date) {
            return Holiday::where('start_date', '>=', $check_date)
                ->where('end_date', '<=', $check_date)->first();
        });
    }

    public function bookSeat(string $seat_id, int $order_id, int $tuyen_hour_id): array
    {
        try {
            /** @var TuyenHour $tuyen_hour */
            $tuyen_hour = TuyenHour::where('id', $tuyen_hour_id)->first();
            $order_detail = new XeOrderDetail([
                'xe_order_id' => $order_id,
                'seat_id' => $seat_id,
                'gio_xuat_phat' => $tuyen_hour->hour,
                'seat_status' => 'incomplete',
                'created_by' => Auth::id()
            ]);
            $order_detail->save();
            event(new BookingUpdated($order_detail));
            return [
                'success' => true,
                'id' => $order_detail->id
            ];
        } catch (\Exception $exception) {
            return [
                'success' => false,
                'message' => __('The reservation could not be made, please try again')
            ];
        }
    }

    public function cancelBooking(int $id): array
    {
        try {
            /** @var XeOrderDetail $order_detail */
            $order_detail = XeOrderDetail::where('id', $id)->first();
            if (!empty($order_detail) && $order_detail->canCancel()) {
                $order_detail->delete();
                event(new BookingUpdated($order_detail));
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
        $order_details = XeOrderDetail::whereIn('id', $request->book_detail_ids)->get();
        if ($order_details->where('created_by', '<>', Auth::id())->count() > 0) {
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

        XeOrderDetail::whereIn('id', $request->book_detail_ids)->update([
            'customer_id' => $customer->id,
            'seat_status' => 'complete'
        ]);

        $order_details = XeOrderDetail::whereIn('id', $request->book_detail_ids)->get();
        foreach ($order_details as $order_detail) {
            event(new BookingUpdated($order_detail));
        }

        return [
            'success' => true
        ];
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
