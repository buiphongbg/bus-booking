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
        $route = Route::where('from', $request->from_id)
                        ->where('to', $request->to_id)
                        ->first();
        if (!empty($route)) {
            $route_id = $route->parent == 0 ? $route->id : $route->parent;

            if ($route_id != 0) {
                return RouteHour::where('route_id', $route_id)
                                ->orderBy('hour')
                                ->get();
            }
            return null;
        }else{
            return null;
        }
    }
}
