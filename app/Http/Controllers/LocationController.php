<?php

namespace App\Http\Controllers;

use App\Events\LocationUpdated;
use App\Models\Location;
use Illuminate\Http\Request;
use App\Http\Requests\StoreLocationRequest;
use App\Http\Requests\UpdateLocationRequest;
use Illuminate\Support\Facades\DB;

class LocationController extends Controller
{
    public function index()
    {
        $locations = Location::orderBy('loc_id')->orderBy('main', 'desc')->orderBy('timer')->paginate(15);
        return view('location.listing', compact('locations'));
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
     * @param StoreLocationRequest $request
     * @return bool[]
     */
    public function store(StoreLocationRequest $request): array
    {
        if ($request->main == 1 && Location::where('loc_id', $request->loc_id)->count() > 0) {
            Location::where('loc_id', '>=', $request->loc_id)->update([
                'loc_id' => DB::raw('loc_id + 1')
            ]);
        }
        $location = Location::create($request->only(['loc_id', 'name', 'code', 'main', 'address', 'timer', 'phone', 'phone_2']));
        event(new LocationUpdated($location));
        return [
            'success' => true
        ];
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Location  $location
     * @return \Illuminate\Http\Response
     */
    public function show(Location $location)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Location  $location
     * @return \Illuminate\Http\Response
     */
    public function edit(Location $location)
    {
        //
    }

    /**
     * @param UpdateLocationRequest $request
     * @param Location $location
     * @return bool[]
     */
    public function update(UpdateLocationRequest $request, Location $location): array
    {
        if ($request->main == 1) {
            if (Location::where('loc_id', $request->loc_id)->count() > 0) {
                if ($location->loc_id != $request->loc_id) {
                    if ($location->main == 1) {
                        if ($request->loc_id > $location->loc_id) {
                            Location::where('loc_id', '>', $location->loc_id)
                                ->where('loc_id', '<=', $request->loc_id)
                                ->update([
                                    'loc_id' => DB::raw('loc_id - 1')
                                ]);
                        } else {
                            Location::where('loc_id', '>=', $request->loc_id)
                                ->where('loc_id', '<', $location->loc_id)
                                ->update([
                                    'loc_id' => DB::raw('loc_id + 1')
                                ]);
                        }
                    } else {
                        Location::where('loc_id', '>=', $request->loc_id)->update([
                            'loc_id' => DB::raw('loc_id + 1')
                        ]);
                    }
                }
            }
        }
        $location->update($request->only(['loc_id', 'name', 'code', 'main', 'address', 'timer', 'phone', 'phone_2']));
        event(new LocationUpdated($location));
        return [
            'success' => true
        ];
    }

    /**
     * @param Location $location
     * @return bool[]
     */
    public function destroy(Location $location): array
    {
        $location->delete();
        event(new LocationUpdated($location));
        return [
            'success' => true
        ];
    }

    public function ajaxGetAllTo(Request $request)
    {
        return Location::select(['id', 'name', 'loc_id', 'main', 'timer'])
            ->where('id', '<>', $request->from_id)
            ->where('main', 1)
            ->get();
    }
}
