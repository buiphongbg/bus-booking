<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Models\Route;
use App\Models\RouteHour;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Http\Requests\StoreTuyenHourRequest;
use App\Http\Requests\UpdateTuyenHourRequest;
use Spatie\Permission\Models\Permission;

class RouteHourController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreTuyenHourRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreTuyenHourRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\RouteHour  $tuyenHour
     * @return \Illuminate\Http\Response
     */
    public function show(RouteHour $tuyenHour)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\RouteHour  $tuyenHour
     * @return \Illuminate\Http\Response
     */
    public function edit(RouteHour $tuyenHour)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateTuyenHourRequest  $request
     * @param  \App\Models\RouteHour  $tuyenHour
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateTuyenHourRequest $request, RouteHour $tuyenHour)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\RouteHour  $tuyenHour
     * @return \Illuminate\Http\Response
     */
    public function destroy(RouteHour $tuyenHour)
    {
        //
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
