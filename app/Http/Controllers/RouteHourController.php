<?php

namespace App\Http\Controllers;

use App\Models\BusType;
use App\Models\Location;
use App\Models\Route;
use App\Models\RouteHour;
use App\Services\BookingService;
use App\Services\RouteService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class RouteHourController extends Controller
{
    protected $routeService;
    protected $bookingService;

    public function __construct(RouteService $routeService, BookingService $bookingService)
    {
        $this->routeService = $routeService;
        $this->bookingService = $bookingService;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $routes = Route::where('parent', 0)
            ->with(['child_routes', 'child_routes.from_location', 'child_routes.to_location', 'from_location', 'to_location'])
            ->paginate(15);
        $bus_types = BusType::all();
        $weekdays = [
            0 => 'Sunday',
            1 => 'Monday',
            2 => 'Tuesday',
            3 => 'Wednesday',
            4 => 'Thursday',
            5 => 'Friday',
            6 => 'Saturday'
        ];

        return view('route_hour.index', compact('routes', 'bus_types', 'weekdays'));
    }

    public function listRouteHours(Request $request): array
    {
        return [
            'success' => true,
            'route_hours' => RouteHour::where('route_id', $request->input('route_id'))
                ->orderBy('hour')->get()
        ];
    }

    public function store(Request $request)
    {
        $data = $request->only([
            'hour', 'quantity', 'bus_type_id', 'route_id', 'price', 'is_holiday', 'recurrence_type', 'recurrence_value'
        ]);
        $data = $this->_formatUpdateData($data);

        $route_hour = RouteHour::create($data);

        return [
            'success' => true,
            'route_hour' => $route_hour
        ];
    }

    public function update(Request $request, RouteHour $route_hour)
    {
        $data = $request->only([
            'hour', 'quantity', 'bus_type_id', 'price', 'is_holiday', 'recurrence_type', 'recurrence_value'
        ]);
        $data = $this->_formatUpdateData($data);

        $route_hour->update($data);

        return [
            'success' => true,
            'route_hour' => $route_hour
        ];
    }

    public function destroy(Request $request, RouteHour $routeHour): array
    {
        $routeHour->delete();
        return [
            'success' => true,
            'route_id' => $routeHour->route_id
        ];
    }

    public function ajaxGetAll(Request $request): array
    {
        $pickup_date = Carbon::createFromFormat('d-m-Y', $request->input('pickup_date'))->toDateString();
        $holiday = $this->bookingService->checkHoliday($pickup_date);

        if (!empty($request->input('route_id'))) {
            $route_hours = $this->routeService->getRouteHoursByRoute(
                (int)$request->input('route_id'),
                (int)$request->input('bus_type_id', 0),
                $pickup_date
            );
        } else {
            $route_hours = $this->routeService->getRouteHours(
                (int)$request->input('from_id'),
                (int)$request->input('to_id'),
                (int)$request->input('bus_type_id', 0),
                $pickup_date
            );
        }

        return [
            'is_holiday' => !empty($holiday),
            'route_hours' => $route_hours
        ];
    }

    private function _formatUpdateData($data)
    {
        if (empty($data['is_holiday'])) {
            $data['is_holiday'] = 0;
        }
        $data['recurrence_value'] = array_filter($data['recurrence_value'], fn($value) => !is_null($value));
        if (empty($data['recurrence_value'])) {
            $data['recurrence_type'] = null;
            $data['recurrence_value'] = null;
        }
        return $data;
    }
}
