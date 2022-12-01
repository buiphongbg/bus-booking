<?php

namespace App\Http\Controllers;

use App\Http\Requests\BusAssignRequest;
use App\Http\Requests\ListAssignBusRequest;
use App\Models\ListBusOrder;
use App\Services\BookingService;
use App\Services\BusAssignService;
use App\Services\RouteService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class BusAssignmentController extends Controller
{
    protected RouteService $routeService;
    protected BookingService $bookingService;
    protected BusAssignService $busAssignService;

    public function __construct(RouteService $routeService,
                                BookingService $bookingService,
                                BusAssignService $busAssignService)
    {
        $this->routeService = $routeService;
        $this->bookingService = $bookingService;
        $this->busAssignService = $busAssignService;
    }

    public function assignBus(ListAssignBusRequest $request)
    {
        $timeZone = config('app.timezone');
        $fromLocations = $this->bookingService->getFromLocations();

        $startDate = Carbon::now()->toDateString();

        $busOrders = [];
        $listBuses = [];
        $listDriver = [];
        if (!empty($request->to_id) && !empty($request->from_id)) {
            $listDriver = $this->busAssignService->listDrivers($request->from_id);
            $listBuses = $this->busAssignService->listBuses($request->from_id);

            $routes = $this->routeService->getRoutesByLocation($request->from_id, $request->to_id, $fromLocations->pluck('id')->toArray());
            $routeHourIds = $this->routeService->getRouteHoursByRoutes($routes->pluck('id')->toArray());
            $routeHourIds = explode('|', implode('|', array_values($routeHourIds->toArray())));

            if (!empty($routeHourIds)) {
                // Generate ListBusOrder
                $this->bookingService->generateListBusOrder($routeHourIds, $startDate);
            }

            $busOrders = ListBusOrder::with(['bus_type', 'route', 'bus_assign', 'bus_assign.busDriver01:id,name',
                'bus_assign.busDriver02:id,name', 'bus_assign.bus:id,plate_number'])
                ->whereIn('route_id', $routes->pluck('id')->toArray())
                ->where('date_to_start', $startDate)->get();

            $busOrders = $busOrders->map(function ($busOrder) {
                $busOrder->title = $busOrder->bus_type->name . ' - ' . $busOrder->bus_index .
                    ' (' . $this->routeService->getRouteName($busOrder->route) .
                    ' | Elapsed time: ' . substr($busOrder->route->timer, 0, -3) . ' hrs | Departure time: ' . date('g:i A', $busOrder->start_time) . ')';
                return $busOrder;
            });
        }

        return view('bus_assignment.assign', compact('fromLocations', 'listBuses', 'listDriver',
            'busOrders', 'timeZone'));
    }

    public function assignBusConfirm(BusAssignRequest $request): array
    {
        try {
            $busAssign = $this->busAssignService->assignBus($request);
            return [
                'code'  => 200,
                'bus_assign' => $busAssign,
                'msg'   => __("Assign Bus Successful")
            ];
        } catch (\Exception $e) {
            Log::error('[AssignBusConfirm] Assign failed: ' . $e->getMessage() . '. ' .
                $e->getFile() . ':' . $e->getLine());
            return [
                'code'  => 400,
                'msg'   => $e->getMessage()
            ];
        }
    }

    public function assignBusCancel(Request $request): array
    {
        try {
            $this->busAssignService->unassignedBus($request->input('bus_assign_id'));
            return [
                'code'  => 200,
                'msg'   => __("Cancel Assign Bus Successful")
            ];
        } catch (\Exception $e) {
            return [
                'code'  => 400,
                'msg'   => $e->getMessage()
            ];
        }
    }

    public function assignBusStart(Request $request): array
    {
        try {
            $busAssign = $this->busAssignService->startBus($request->input('bus_assign_id'));
            return [
                'code'  => 200,
                'bus_assign' => $busAssign,
                'msg'   => "Bus Start Successful"
            ];
        } catch (\Exception $e) {
            return [
                'code'  => 400,
                'msg'   => $e->getMessage()
            ];
        }
    }

    public function resetStartedBus(Request $request): array
    {
        try {
            if ($this->busAssignService->resetStartedBus($request->input('bus_assign_id'))) {
                return [
                    'code'  => 200,
                    'msg'   => "Bus restarted"
                ];
            } else {
                return [
                    'code'  => 400,
                    'msg'   => __('Không thể reset chuyến xe, vui lòng kiểm tra lại.')
                ];
            }
        } catch (\Exception $e) {
            return [
                'code'  => 400,
                'msg'   => $e->getMessage()
            ];
        }
    }
}
