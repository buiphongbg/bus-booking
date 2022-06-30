<?php


namespace App\Services;


use App\Http\Requests\GetBookingOrderRequest;
use App\Models\BusType;
use App\Models\Holiday;
use App\Models\ListXeOrder;
use App\Models\RouteNumber;
use App\Models\Tuyen;
use App\Models\TuyenHour;
use App\Models\TuyenPrice;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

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
            $booking_code = $origin_tuyen->from_location->code . $origin_tuyen->to_location->code . $booking_time;

            $bus_orders = ListXeOrder::where('code', 'like', $booking_code . '%')->with('order_details')->get();
            if ($bus_orders->count() == 0) {
                $bus_order = new ListXeOrder([
                    'code' => $booking_code,
                    'tuyen_xe_id' => $price->id ?? 0,
                    'ngay_khoi_hanh' => $pickup_date,
                    'pos_midpoint' => 0,
                    'status' => 'pending',
                    'created_by' => Auth::id()
                ]);
                $bus_order->save();
                $bus_orders = collect([$bus_order]);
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

    public function checkHoliday(string $checkDate)
    {
        return Cache::remember('holiday_for_' . $checkDate, 60 * 10, function () use ($checkDate) {
            return Holiday::where('start_date', '>=', $checkDate)
                ->where('end_date', '<=', $checkDate)->first();
        });
    }

    public function getSeatsLayout(BusType $busType): array
    {
        switch ($busType->seat_quantity) {
            case 41:
                return [
                    'A' => [
                        'total' => 18,
                        'columns' => 3,
                        'disable' => []
                    ],
                    'B' => [
                        'total' => 23,
                        'columns' => 3,
                        'disable' => []
                    ]
                ];
            case 37:
                return [
                    'A' => [
                        'total' => 18,
                        'columns' => 3,
                        'disable' => [2]
                    ],
                    'B' => [
                        'total' => 18,
                        'columns' => 3,
                        'disable' => [2]
                    ]
                ];
        }
        return [];
    }
}
