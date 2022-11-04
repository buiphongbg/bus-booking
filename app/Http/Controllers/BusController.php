<?php

namespace App\Http\Controllers;

use App\Models\Bus;
use App\Models\Location;
use App\Models\BusType;
use App\Http\Requests\StoreBusRequest;
use App\Http\Requests\UpdateBusRequest;
use \Carbon\Carbon;

class BusController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $buses = Bus::with(['location', 'current_location_obj'])->paginate(15);
        return view('buses.listing', compact('buses'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $locations = Location::pluck('name', 'id')->toArray();
        $busTypes = BusType::pluck('name', 'id')->toArray();
        return view('buses.create', compact(['locations', 'busTypes']));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreBusRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreBusRequest $request)
    {
        $validator = $request->validate([
            'plate_number'  => 'required',
            'registration'  => 'required',
            'exp'           => 'required',
            'last_location' => 'required',
            'bus_type_id'   => 'required',
        ]);

        Bus::create([
            'plate_number'  => $request->plate_number,
            'registration'  => Carbon::createFromFormat('d-m-Y', $request->registration)->format('Y-m-d'),
            'exp'           => Carbon::createFromFormat('d-m-Y', $request->exp)->format('Y-m-d'),
            'bus_type_id'   => $request->bus_type_id,
            'last_location' => $request->last_location,
            'work_status'   => $request->work_status,
            'status'        => $request->status,
            'created_by'    => $request->created_by
        ]);
        return redirect()->route('bus.index')->withSuccess(__('Create bus successfully.'));

    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Bus  $bus
     * @return \Illuminate\Http\Response
     */
    public function show(Bus $bus)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Bus  $bus
     * @return \Illuminate\Http\Response
     */
    public function edit(Bus $bu)
    {
        $locations  = Location::pluck('name', 'id')->toArray();
        $busTypes   = BusType::pluck('name', 'id')->toArray();
        $workStatus = Bus::STATUS;
        $status     = ['Not Available', 'Available'];
        return view('buses.edit', compact(['locations', 'busTypes', 'status', 'workStatus', 'bu']));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateBusRequest  $request
     * @param  \App\Models\Bus  $bus
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateBusRequest $request, Bus $bu)
    {
        $request->validate([
            'plate_number'  => 'required',
            'registration'  => 'required',
            'exp'           => 'required',
            'last_location' => 'required',
            'bus_type_id'   => 'required',
        ]);

        $update_data = [
                        'plate_number'  => $request->plate_number,
                        'registration'  => Carbon::createFromFormat('d-m-Y', $request->registration)->format('Y-m-d'),
                        'exp'           => Carbon::createFromFormat('d-m-Y', $request->exp)->format('Y-m-d'),
                        'bus_type_id'   => $request->bus_type_id,
                        'last_location' => $request->last_location,
                        'work_status'   => $request->work_status,
                        'status'        => $request->status,
                        'created_by'    => $request->created_by
                    ];

        $bu->update($update_data);
        return redirect(route('bus.index'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Bus  $bus
     * @return \Illuminate\Http\Response
     */
    public function destroy(Bus $bus)
    {
        //
    }
}
