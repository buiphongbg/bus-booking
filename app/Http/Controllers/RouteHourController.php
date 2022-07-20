<?php

namespace App\Http\Controllers;

use App\Models\BusType;
use App\Models\Location;
use App\Models\Route;
use App\Models\RouteHour;
use Carbon\Carbon;
use Illuminate\Http\Request;

class RouteHourController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $routes = Route::with(['from_location', 'to_location'])->paginate(15);
        $bus_types = BusType::all();
        return view('route_hour.index', compact('routes', 'bus_types'));
    }

    public function listRouteHours(Request $request): array
    {
        return [
            'success' => true,
            'route_hours' => RouteHour::where('route_id', $request->input('route_id'))->get()
        ];
    }

    public function store(Request $request)
    {
        $route_hour = RouteHour::create($request->only([
            'hour', 'quantity', 'bus_type_id'
        ]));

        return [
            'success' => true,
            'route_hour' => $route_hour
        ];
    }

    public function update(Request $request, RouteHour $route_hour)
    {
        $route_hour->update($request->only([
            'hour', 'quantity', 'bus_type_id'
        ]));

        return [
            'success' => true,
            'route_hour' => $route_hour
        ];
    }

    public function destroy(Request $request)
    {

    }

    public function ajaxGetAll(Request $request)
    {
        $pickup_date = Carbon::createFromFormat('d-m-Y', $request->input('pickup_date'))->toDateString();
        $route_hours = $this->_getRouteHours($request->input('from_id'), $request->input('to_id'), $request->input('bus_type_id'), $pickup_date);
        if (empty($route_hours) || $route_hours->count() == 0) {
            // Check for not main location
            $from_location = Location::find($request->input('from_id'));
            if (!empty($from_location) && $from_location->main == 0) {
                $from_location = Location::where('loc_id', $from_location->loc_id)->where('main', 1)->first();
                if (!empty($from_location)) {
                    return $this->_getRouteHours($from_location->id, $request->input('to_id'), $request->input('bus_type_id'), $pickup_date);
                }
            }
            return null;
        }
        return $route_hours;
    }

    private function _getRouteHours(int $from_id, int $to_id, int $bus_type_id, string $pickup_date)
    {
        $routes = Route::where([
            'from' => $from_id,
            'to' => $to_id
        ])->get();

        if (!empty($routes)) {
            $route_hours = RouteHour::whereIn('route_id', $routes->pluck('id')->toArray())
                ->where('bus_type_id', $bus_type_id)
                ->orderBy('hour')
                ->get()->groupBy('hour');
            return $route_hours->map(function ($hours) {
                return implode('|', $hours->pluck('id')->toArray());
            });
        }
        return null;
    }
}
