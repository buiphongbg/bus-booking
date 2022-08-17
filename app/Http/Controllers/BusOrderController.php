<?php

namespace App\Http\Controllers;

use App\Http\Requests\ListBusForLockRequest;
use App\Http\Requests\LockBusOrderRequest;
use App\Models\BusType;
use App\Models\LockBusOrder;
use App\Models\RouteHour;
use App\Services\BookingService;
use Carbon\Carbon;
use Carbon\Exceptions\InvalidFormatException;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;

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

    public function lockBusOrder(LockBusOrderRequest $request)
    {
        try {
            switch ($request->lock) {
                case 1:
                    LockBusOrder::firstOrCreate([
                        'route_hour_id' => $request->route_hour_id,
                        'bus_route_id' => $request->bus_route_id,
                        'date_to_start' => Carbon::createFromFormat('d-m-Y', $request->date_to_start)->toDateString(),
                        'bus_type_id' => $request->bus_type_id,
                        'bus_index' => $request->bus_index
                    ]);
                    break;
                default:
                    LockBusOrder::where([
                        'route_hour_id' => $request->route_hour_id,
                        'bus_route_id' => $request->bus_route_id,
                        'date_to_start' => Carbon::createFromFormat('d-m-Y', $request->date_to_start)->toDateString(),
                        'bus_type_id' => $request->bus_type_id,
                        'bus_index' => $request->bus_index
                    ])->delete();
                    break;
            }
            Cache::tags('locked_buses')->flush();
            return [
                'success' => true,
                'message' => ''
            ];
        } catch (\Exception $exception) {
            return [
                'success' => false,
                'message' => $exception->getMessage()
            ];
        }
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
                $list_bus = $list_bus->merge($this->bookingService->getListBusForRoute($route_hour, $pickup_date, false));
            }

            return [
                'list_bus' => $list_bus
            ];
        }
        return null;
    }
}
