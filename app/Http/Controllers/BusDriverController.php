<?php

namespace App\Http\Controllers;

use App\Models\BusDriver;
use App\Models\Location;
use App\Http\Requests\StoreBusDriverRequest;
use App\Http\Requests\UpdateBusDriverRequest;
use Carbon\Exceptions\InvalidFormatException;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Illuminate\Http\Request;

class BusDriverController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $bus_drivers = BusDriver::with(['location', 'current_location_obj'])->paginate(15);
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
     * @param StoreBusDriverRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(StoreBusDriverRequest $request)
    {
        try {
            BusDriver::create([
                'name' => $request->name,
                'dob' => Carbon::createFromFormat('d-m-Y', $request->dob)->format('Y-m-d'),
                'personal_id' => $request->personal_id,
                'license' => $request->license,
                'license_exp' => Carbon::createFromFormat('d-m-Y', $request->license_exp)->format('Y-m-d'),
                'start_date' => !empty($request->start_date) ? Carbon::createFromFormat('d-m-Y', $request->start_date)->format('Y-m-d') : null,
                'phone' => $request->phone,
                'phone_alt' => $request->phone_alt,
                'address' => $request->address,
                'current_location' => $request->current_location,
                'work_status' => $request->work_status,
                'status' => $request->status
            ]);
        } catch (InvalidFormatException $exception) {
            return redirect()->back()->withInput()->withErrors(__('Invalid date format'));
        }

        return redirect()->route('bus-driver.index')->withSuccess(__('Create bus type successfully.'));
    }

    /**
     * Display the specified resource.
     *
     * @param \App\Models\BusDriver $busDriver
     * @return \Illuminate\Http\Response
     */
    public function show(BusDriver $busDriver)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param \App\Models\BusDriver $busDriver
     * @return \Illuminate\Http\Response
     */
    public function edit(BusDriver $busDriver)
    {
        $locations = Location::pluck('name', 'id')->toArray();
        $work_status = [
            'stand_by' => "Stand By",
            'busy' => "Busy",
            'free' => "Free",
            'out' => "Out",
            'assigned' => 'Assigned'
        ];
        return view('bus_driver.edit', compact(['busDriver', 'locations', 'work_status']));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \App\Http\Requests\UpdateBusDriverRequest $request
     * @param \App\Models\BusDriver $busDriver
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateBusDriverRequest $request, BusDriver $busDriver)
    {
        $rules = array(
            'name' => 'required',
            'dob' => 'required',
            'personal_id' => 'required',
            'license' => 'required',
            'license_exp' => 'required',
            'current_location' => 'required',
            'work_status' => 'required',
            'status' => 'required'
        );
        $validator = Validator::make($request->input(), $rules);

        // process the login
        if ($validator->fails()) {
            return redirect()->back()->withInput()->withErrors($validator);
        } else {
            try {
                $update_data = [
                    'name' => $request->name,
                    'dob' => Carbon::createFromFormat('d-m-Y', $request->dob)->format('Y-m-d'),
                    'personal_id' => $request->personal_id,
                    'license' => $request->license,
                    'license_exp' => Carbon::createFromFormat('d-m-Y', $request->license_exp)->format('Y-m-d'),
                    'phone' => $request->phone,
                    'phone_alt' => $request->phone_alt,
                    'address' => $request->address,
                    'current_location' => $request->current_location,
                    'work_status' => $request->work_status,
                    'start_date' => Carbon::createFromFormat('d-m-Y', $request->start_date)->format('Y-m-d'),
                    'status' => $request->status
                ];

                $busDriver->update($update_data);
                return redirect(route('bus-driver.index'));
            } catch (InvalidFormatException $exception) {
                return redirect()->back()->withInput()->withErrors(__('Invalid date format'));
            }
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param \App\Models\BusDriver $busDriver
     * @return \Illuminate\Http\Response
     */
    public function destroy(BusDriver $busDriver)
    {
        //
    }

    public function getDriver02(Request $request)
    {
        $driver01 = $request->driver1;
        $listDirver = BusDriver::whereWorkStatus('free')
            ->whereStatus(1)
            ->where('id', '<>', $driver01)
            ->pluck('name', 'id');
        return json_encode($listDirver);
    }
}
