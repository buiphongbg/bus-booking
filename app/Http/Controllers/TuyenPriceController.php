<?php

namespace App\Http\Controllers;

use App\Models\RoutePrice;
use App\Http\Requests\StoreTuyenPriceRequest;
use App\Http\Requests\UpdateTuyenPriceRequest;

class TuyenPriceController extends Controller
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
     * @param  \App\Http\Requests\StoreTuyenPriceRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreTuyenPriceRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\RoutePrice  $tuyenPrice
     * @return \Illuminate\Http\Response
     */
    public function show(RoutePrice $tuyenPrice)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\RoutePrice  $tuyenPrice
     * @return \Illuminate\Http\Response
     */
    public function edit(RoutePrice $tuyenPrice)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateTuyenPriceRequest  $request
     * @param  \App\Models\RoutePrice  $tuyenPrice
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateTuyenPriceRequest $request, RoutePrice $tuyenPrice)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\RoutePrice  $tuyenPrice
     * @return \Illuminate\Http\Response
     */
    public function destroy(RoutePrice $tuyenPrice)
    {
        //
    }
}
