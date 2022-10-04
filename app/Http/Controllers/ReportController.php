<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReportFilterRequest;
use App\Models\Agent;
use App\Models\Booking;
use App\Models\BusType;
use App\Models\ListBusOrder;
use App\Models\Route;
use App\Models\RouteHour;
use App\Services\BookingService;
use App\Services\ReportService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    protected ReportService $reportService;
    protected BookingService $bookingService;

    public function __construct(ReportService $reportService, BookingService $bookingService)
    {
        $this->reportService = $reportService;
        $this->bookingService = $bookingService;
    }

    public function index(ReportFilterRequest $request)
    {
        $busTypes = BusType::pluck('name', 'id');
        $agents = Agent::pluck('name', 'id');

        $reportData = [];
        if (!empty($request->start_date)) {
            $orderDetails = $this->reportService->getListOrderDetail($request);
            $reportData = $orderDetails->groupBy('bus_order.route_id');
            $reportData = $reportData->map(function($orderDetails) {
                return $orderDetails->groupBy('bus_order.start_time')->map(function ($orderDetails) {
                    return $orderDetails->groupBy('bus_order_id');
                });
            });
        }

        $currentRoute = '';
        if (!empty($request->route_id)) {
            $route = Route::find($request->route_id);
            $currentRoute = $route->name;
        }

        return view('report.index', compact('reportData', 'busTypes', 'agents', 'currentRoute'));
    }

    public function getListBusOrder(ReportFilterRequest $request): array
    {
        if (!empty($request->start_date) && !empty($request->route_hour_id) && !empty($request->bus_type_id)) {
            $pickupDate = Carbon::createFromFormat('d-m-Y', $request->start_date)->toDateString();
            $routeHours = RouteHour::whereIn('id', explode('|', $request->route_hour_id))
                ->where('bus_type_id', $request->bus_type_id)->get();
            $listBus = collect([]);
            foreach ($routeHours as $routeHour) {
                $listBus = $listBus->merge($this->bookingService->getListBusForRoute($routeHour, $pickupDate));
            }
            $busOrderCodes = $listBus->pluck('booking_code')->toArray();
            if (!empty($busOrderCodes)) {
                $listBusOrders = ListBusOrder::select('id', 'code')->whereIn('code', $busOrderCodes)->get();
                return $listBusOrders->map(function ($item) {
                    $item->append('bus_index');
                    return $item;
                })->toArray();
            }
        }
        return [];
    }

    public function reportByAgent(Request $request)
    {
        $agents = Agent::pluck('name', 'id');

        $orderDetails = $this->reportService->getListOrderDetail(new ReportFilterRequest([
            'agent_id' => $request->input('agent_id', 0),
            'start_date' => $request->input('start_date'),
            'statuses' => ['complete', 'cancelled']
        ]));
        $reportData = $orderDetails->groupBy('bus_order.route_id');
        $reportData = $reportData->map(function($orderDetails) {
            return $orderDetails->groupBy('bus_order.start_time')->map(function ($orderDetails) {
                return $orderDetails->groupBy('bus_order_id');
            });
        });

        return view('report.by_agent', compact('agents', 'reportData'));
    }
}
