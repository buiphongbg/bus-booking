<?php

namespace App\Http\Controllers;

use App\Models\Route;
use App\Models\RouteHour;
use Illuminate\Http\Request;
use App\Http\Requests\StoreTuyenHourRequest;
use App\Http\Requests\UpdateTuyenHourRequest;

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

    public function ajaxGetAll( Request $request )
    {
        $routes = Route::where([
            'from' => $request->from_id,
            'to' => $request->to_id
        ])->get();

        if (!empty($routes)) {
            $route_hours = RouteHour::whereIn('route_id', $routes->pluck('id')->toArray())
                            ->orderBy('hour')
                            ->get()->groupBy('hour');
            return $route_hours->map(function ($hours) {
                return implode('|', $hours->pluck('id')->toArray());
            });
        } else {
            return null;
        }
    }
}
