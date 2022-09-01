<?php


namespace App\Services;


use App\Http\Requests\ReportFilterRequest;
use App\Models\BusOrderDetail;
use App\Models\RouteHour;
use Carbon\Carbon;

class ReportService
{
    protected BookingService $bookingService;

    public function __construct(BookingService $bookingService)
    {
        $this->bookingService = $bookingService;
    }

    public function getListOrderDetail(ReportFilterRequest $request)
    {
        $query = BusOrderDetail::whereIn('seat_status', ['complete', 'confirm'])
            ->with(['bus_order', 'bus_order.route', 'bus_order.bus_type', 'create_agent', 'route']);
        if (!empty($request->agent_id)) {
            $query->where('created_by', $request->agent_id);
        }
        if (!empty($request->start_date) || !empty($request->bus_type_id)) {
            $query->whereHas('bus_order', function ($q) use ($request) {
                if (!empty($request->start_date)) {
                    $filterDate = Carbon::createFromFormat('d-m-Y', $request->start_date)->toDateString();
                    $q->where('date_to_start', $filterDate);
                }
                if (!empty($request->bus_type_id)) {
                    $q->where('bus_type_id', $request->bus_type_id);
                }
            });
        }
        if (!empty($request->bus_order_id)) {
            $query->where('bus_order_id', $request->bus_order_id);
        } elseif (!empty($request->route_hour_id)) {
            $routeHourIds = explode('|', $request->route_hour_id);
            if (!empty($routeHourIds)) {
                $routeHours = RouteHour::whereIn('id', $routeHourIds)->with('route')->get();
                if (!empty($request->bus_type_id)) {
                    $routeHours = $routeHours->where('bus_type_id', $request->bus_type_id);
                }

                $query->where(function ($q) use ($routeHours) {
                    /** @var RouteHour $routeHour */
                    foreach ($routeHours as $routeHour) {
                        $timeToEnd = $this->bookingService->getEndTimeForRoute($routeHour->route, $routeHour->hour);
                        $q->orWhere(function ($q) use ($routeHour, $timeToEnd) {
                            $q->where(function ($q) use ($routeHour)  {
                                $q->where('time_to_end', '>', $routeHour->hour)
                                    ->orWhere('time_to_end', null);
                            });
                            if (!empty($timeToEnd)) {
                                $q->where('time_to_start', '<', $timeToEnd);
                            }
                        });
                    }
                });
            }
        } elseif (!empty($request->route_id)) {
            $query->where('route_id', $request->route_id);
        }
        return $query->get();
    }
}
