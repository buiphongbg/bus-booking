<?php

namespace App\Http\Controllers;

use App\Models\BusType;
use App\Services\BookingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BusTypeController extends Controller
{
    protected $bookingService;

    public function __construct(BookingService $bookingService)
    {
        $this->bookingService = $bookingService;
    }

    public function index()
    {
        $bus_types = BusType::paginate(15);
        return view('bus_type.listing', compact('bus_types'));
    }

    public function create()
    {
        return view('bus_type.create');
    }

    public function store(Request $request)
    {
        $rules = array(
            'name' => 'required',
            'seat_quantity' => 'required'
        );
        $validator = Validator::make($request->input(), $rules);

        // process the login
        if ($validator->fails()) {
            return redirect()->back()->withInput()->withErrors($validator);
        } else {
            $bus_type_data = $request->only(['name', 'seat_quantity', 'status']);
            $bus_type = new BusType($bus_type_data);
            $bus_type->save();
            return redirect()->route('bus-types.index')->withSuccess(__('Create bus type successfully.'));
        }
    }

    public function edit(BusType $bus_type)
    {
        return view('bus_type.edit', compact('bus_type'));
    }

    public function update(Request $request, BusType $bus_type)
    {
        $rules = array(
            'name' => 'required',
            'seat_quantity' => 'required',
        );
        $validator = Validator::make($request->input(), $rules);

        // process the login
        if ($validator->fails()) {
            return redirect()->back()->withInput()->withErrors($validator);
        } else {
            $update_data = $request->only(['name', 'seat_quantity', 'status']);
            $bus_type->update($update_data);
            return redirect(route('bus-types.index'));
        }
    }

    public function destroy(BusType $bus_type)
    {
        $bus_type->delete();
        return redirect()->route('bus-types.index')->withSuccess(__('Bus type delete successfully.'));
    }

    public function draw(int $bus_type_id)
    {
        $bus_type = BusType::find($bus_type_id);
        $bus_levels = $this->bookingService->getBusLevel();
        return view('bus_type.draw', compact('bus_type', 'bus_levels'));
    }

    public function updateLayout(Request $request, int $bus_type_id): array
    {
        $bus_type = BusType::find($bus_type_id);
        $bus_type->update([
            'layout_config' => $request->only(['levels', 'upper_rows', 'lower_rows', 'columns', 'back_seats',
                'seat_ids', 'cells_type'])
        ]);
        return [
            'success' => true
        ];
    }
}
