<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $timezones = timezone_identifiers_list();
        $settings = Setting::all()->pluck('setting_value', 'setting_key');
        if (!empty($settings['seat_color'])) {
            $settings['seat_color'] = json_decode($settings['seat_color'], true);
        }
        if (!empty($settings['floating_banner'])) {
            $settings['floating_banner'] = json_decode($settings['floating_banner'], true);
        }
        return view('setting.index', compact('settings', 'timezones'));
    }

    public function update(Request $request)
    {
        $setting_keys = [
            'time_zone', 'hold_seat_timeout', 'free_booked_count', 'seat_color', 'floating_banner'
        ];
        foreach ($setting_keys as $key) {
            if (is_array($request->input($key))) {
                $setting_value = json_encode($request->input($key));
            } else {
                $setting_value = $request->input($key);
            }
            Setting::updateOrCreate([
                'setting_key' => $key
            ], [
                'setting_value' => $setting_value
            ]);
        }

        return redirect(route('settings.index'));
    }
}
