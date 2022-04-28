<?php

namespace App\Http\Controllers;

use App\Models\BusDriver;
use App\Http\Requests\StoreBusDriverRequest;
use App\Http\Requests\UpdateBusDriverRequest;

class BusDriverController extends Controller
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
     * @param  \App\Http\Requests\StoreBusDriverRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreBusDriverRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\BusDriver  $busDriver
     * @return \Illuminate\Http\Response
     */
    public function show(BusDriver $busDriver)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\BusDriver  $busDriver
     * @return \Illuminate\Http\Response
     */
    public function edit(BusDriver $busDriver)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateBusDriverRequest  $request
     * @param  \App\Models\BusDriver  $busDriver
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateBusDriverRequest $request, BusDriver $busDriver)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\BusDriver  $busDriver
     * @return \Illuminate\Http\Response
     */
    public function destroy(BusDriver $busDriver)
    {
        //
    }
}
