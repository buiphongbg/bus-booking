<?php

namespace App\Http\Controllers;

use App\Models\BusDriver;
use App\Models\Location;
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
        $bus_drivers = BusDriver::paginate(15);
        return view('bus_driver.listing', compact('bus_drivers'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $locations = Location::pluck('name', 'id')->toArray();
        return view('bus_driver.create', compact('locations'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreBusDriverRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreBusDriverRequest $request)
    {

        BusDriver::create([
            'name'          => $request->name, 
            'dob'           => $request->dob, 
            'personal_id'   => $request->personal_id, 
            'license'       => $request->license, 
            'license_exp'   => $request->license_exp,
            'phone'         => $request->phone, 
            'phone_alt'     => $request->phone_alt, 
            'address'       => $request->address, 
            'last_location' => $request->last_location,
            'work_status'   => $request->work_status, 
            'status'        => $request->status
        ]);
        return redirect()->route('bus-driver.index')->withSuccess(__('Create bus type successfully.'));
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
