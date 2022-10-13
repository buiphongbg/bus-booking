<?php

namespace App\Http\Controllers;

use App\Events\HolidayDeleted;
use App\Events\HolidayUpdated;
use App\Models\Holiday;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class HolidayController extends Controller
{
    public function __construct()
    {
        $this->middleware(['role_or_permission:Administrators|holidays.index'])->only('index');
        $this->middleware(['role_or_permission:Administrators|holidays.create'])->except('index');
    }

    public function index()
    {
        $holidays = Holiday::paginate(15);
        return view('holiday.listing', compact('holidays'));
    }

    public function create()
    {
        return view('holiday.create');
    }

    public function store(Request $request)
    {
        $rules = array(
            'start_date' => 'required',
            'end_date' => 'required',
        );
        $validator = Validator::make($request->input(), $rules);

        // process the login
        if ($validator->fails()) {
            return redirect()->back()->withInput()->withErrors($validator);
        } else {
            $holiday_data = $request->only(['start_date', 'end_date', 'description']);
            $holiday_data['start_date'] = Carbon::createFromFormat('d-m-Y', $holiday_data['start_date'])->toDateString();
            $holiday_data['end_date'] = Carbon::createFromFormat('d-m-Y', $holiday_data['end_date'])->toDateString();
            $holiday_data['lock_status'] = 1;
            $holiday = new Holiday($holiday_data);
            $holiday->save();
            event(new HolidayUpdated($holiday));
            return redirect()->route('holidays.index')->withSuccess(__('Create holiday successfully.'));
        }
    }

    public function edit(Holiday $holiday)
    {
        return view('holiday.edit', compact('holiday'));
    }

    public function update(Request $request, Holiday $holiday)
    {
        $rules = array(
            'start_date' => 'required',
            'end_date' => 'required'
        );
        $validator = Validator::make($request->input(), $rules);

        // process the login
        if ($validator->fails()) {
            return redirect()->back()->withInput()->withErrors($validator);
        } else {
            $update_data = $request->only(['start_date', 'end_date', 'description']);
            $update_data['start_date'] = Carbon::createFromFormat('d-m-Y', $update_data['start_date'])->toDateString();
            $update_data['end_date'] = Carbon::createFromFormat('d-m-Y', $update_data['end_date'])->toDateString();
            $holiday->update($update_data);
            event(new HolidayUpdated($holiday));
            return redirect(route('holidays.index'));
        }
    }

    public function destroy(Holiday $holiday)
    {
        $holiday->delete();
        event(new HolidayDeleted($holiday));
        return redirect()->route('holidays.index')->withSuccess(__('Bus type delete successfully.'));
    }
}
