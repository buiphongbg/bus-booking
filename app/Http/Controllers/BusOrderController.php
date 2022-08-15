<?php

namespace App\Http\Controllers;

use App\Http\Requests\ListBusForLockRequest;
use App\Models\BusType;
use App\Models\RouteHour;
use App\Services\BookingService;
use Carbon\Carbon;
use Carbon\Exceptions\InvalidFormatException;
use Illuminate\Database\Eloquent\Collection;

class BusOrderController extends Controller
{
    protected $bookingService;

    public function __construct(BookingService $bookingService)
    {
        $this->bookingService = $bookingService;
    }

    public function lockManagement()
    {
        $busTypes = BusType::all();
        $from_locations = $this->bookingService->getFromLocations();

        return view('bus_order.lock_management', compact('busTypes', 'from_locations'));
    }

    public function getListBusForLock(ListBusForLockRequest $request)
    {
        try {
            $pickup_date = Carbon::createFromFormat('d-m-Y', $request->start_date)->toDateString();
            if ($pickup_date < Carbon::now()->toDateString()) {
                return [
                    'success' => false,
                    'message' => __('Ngày đón không đúng, không thể chọn ngày quá khứ.')
                ];
            }
        } catch (InvalidFormatException $exception) {
            return [
                'success' => false,
                'message' => __('Ngày khởi hành không đúng định dạng (d-m-Y), vui lòng kiểm tra lại.')
            ];
        }

        $route_hour_ids = explode('|', $request->route_hour_id);
        $route_hours = RouteHour::whereIn('id', $route_hour_ids)->with('busType')->get();
        if (!empty($route_hours)) {
            $list_bus = collect([]);
            /** @var RouteHour $route_hour */
            foreach ($route_hours as $route_hour) {
                $list_bus = $list_bus->merge($this->bookingService->getListBusForRoute($route_hour, $pickup_date));
            }

            return [
                'list_bus' => $list_bus
            ];
        }
        return null;
    }
}
