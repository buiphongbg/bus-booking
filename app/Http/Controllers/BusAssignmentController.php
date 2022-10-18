<?php

namespace App\Http\Controllers;

use App\Http\Requests\BusAssignRequest;
use App\Http\Requests\ListAssignBusRequest;
use App\Models\Bus;
use App\Models\BusAssign;
use App\Models\BusDriver;
use App\Models\ListBusOrder;
use App\Services\BookingService;
use App\Services\BusAssignService;
use Carbon\Carbon;
use Carbon\Exceptions\InvalidFormatException;
use Illuminate\Http\Request;

class BusAssignmentController extends Controller
{
    protected BookingService $bookingService;
    protected BusAssignService $busAssignService;

    public function __construct(BookingService $bookingService,
                                BusAssignService $busAssignService)
    {
        $this->bookingService = $bookingService;
        $this->busAssignService = $busAssignService;
    }

    public function ajaxLoadAssignBus(Request $request){
        $from = $request->from_location_id;
        $to = $request->to_location_id;
        $hour = $request->hour;
        $busOrders = ListBusOrder::with(['route', 'busType', 'routeHour'])
            ->whereDate('date_to_start', Carbon::now()->format('Y-m-d'))
            ->whereHas('route', function($q) use ($from, $to){
                $q->whereFrom($from)
                    ->whereTo($to);
            })
            ->whereHas('routeHour', function($q) use ($hour){
                $q->whereHour($hour);
            })
            ->whereStatus('pending')
            ->get();
        return json_encode($busOrders);
    }

    public function assignBus(ListAssignBusRequest $request)
    {
        $fromLocations = $this->bookingService->getFromLocations();

        $listDriver = $this->busAssignService->listDrivers();
        $listBuses = $this->busAssignService->listBuses();

        $startDate = Carbon::now()->toDateString();

        $busOrders = ListBusOrder::with(['bus_type', 'route', 'bus_assign'])
            ->where('date_to_start', $startDate)->get();

        return view('bus_assignment.assign', compact('fromLocations', 'listBuses', 'listDriver', 'busOrders'));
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
}
