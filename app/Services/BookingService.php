<?php


namespace App\Services;


use App\Http\Requests\GetBookingOrderRequest;
use App\Models\Holiday;
use App\Models\RouteNumber;
use App\Models\Tuyen;
use App\Models\TuyenHour;
use Carbon\Carbon;

class BookingService
{
    public function getOrder(GetBookingOrderRequest $request)
    {
        $pickup_date = Carbon::createFromFormat('d-m-Y', $request->pickup_date)->toDateString();
        /** @var TuyenHour $tuyen_hour */
        $tuyen_hour = TuyenHour::where('id', $request->tuyen_hour_id)->first();
        if (!empty($tuyen_hour)) {
            $number_of_bus = $this->getRouteNumber($tuyen_hour->id, $request->pickup_date);

        }
    }

    public function getBusByRoute(int $from_location_id, int $to_location_id)
    {
        return Tuyen::where('from', $$from_location_id)
            ->where('to', $to_location_id)
            ->first();
    }

    public function getRouteNumber(int $tuyen_hour_id, string $pickup_date): int
    {
        $holiday = Holiday::where('start_date', '>=', $pickup_date)
            ->where('end_date', '<=', $pickup_date)->first();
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
}
