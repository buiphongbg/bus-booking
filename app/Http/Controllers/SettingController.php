<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Models\Setting;
use App\Models\User;
use App\Services\SettingService;
use Carbon\Carbon;
use Carbon\Exceptions\InvalidFormatException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;

class SettingController extends Controller
{
    protected SettingService $settingService;

    public function __construct(SettingService $settingService)
    {
        $this->settingService = $settingService;
    }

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
            'time_zone', 'hold_seat_timeout', 'free_booked_count', 'seat_color', 'floating_banner',
            'allow_booking_time_ext', 'alert_email', 'hotline',
            'cancellation_fee_normal', 'cancellation_normal_before',
            'cancellation_fee_holiday', 'cancellation_holiday_before'
        ];
        $date_keys = [
            'stop_earning_point_from'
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
        foreach ($date_keys as $key) {
            $setting_value = $request->input($key);
            if (!empty($setting_value)) {
                try {
                    $setting_value = Carbon::createFromFormat('d-m-Y', $request->input($key))->toDateString();
                } catch (InvalidFormatException $e) {
                    $setting_value = '';
                }
            }
            Setting::updateOrCreate([
                'setting_key' => $key
            ], [
                'setting_value' => $setting_value
            ]);
        }

        if ($request->hasFile('logo')) {
            $logo = $request->file('logo')->storeAs(
                'logo',
                'logo-' . date('YmdHis')  . '.'. $request->file('logo')->extension(),
                ['disk' => 'public']
            );
            Setting::updateOrCreate([
                'setting_key' => 'logo'
            ], [
                'setting_value' => Storage::url($logo)
            ]);
        }
        $this->settingService->clearCache();

        return redirect(route('settings.index'));
    }

    public function restrictions()
    {
        $settings = Setting::all()->pluck('setting_value', 'setting_key');
        if (!empty($settings['allow_booking_until'])) {
            $settings['allow_booking_until'] = Carbon::parse($settings['allow_booking_until'])->format('d-m-Y');
        }

        $locations = Location::select('id', 'name')->get();
        $users = User::select('id', 'name')->get();

        $bookFromLocations = [];
        $usersBookFromLocation = [];
        if (!empty($settings['only_book_from_locations'])) {
            $bookFromLocations = $locations->whereIn('id', json_decode($settings['only_book_from_locations'], true));
        }

        if (!empty($settings['users_booking_from_location'])) {
            $usersBookFromLocation = $users->whereIn('id', json_decode($settings['users_booking_from_location'], true));
        }

        $settings['allow_change_holiday_ticket_roles'] = !empty($settings['allow_change_holiday_ticket_roles']) ?
            json_decode($settings['allow_change_holiday_ticket_roles'], true) : [];

        $roles = Role::all();

        return view('setting.restriction', compact('settings', 'locations', 'users',
            'bookFromLocations', 'usersBookFromLocation', 'roles'));
    }

    public function updateRestriction(Request $request)
    {
        if (!empty($request->input('key'))) {
            $settingValue = $request->input('value');
            if ($request->input('key') == 'allow_booking_until' && !empty($settingValue)) {
                $settingValue = Carbon::createFromFormat('d-m-Y', $settingValue)->toDateString();
            }
            Setting::updateOrCreate([
                'setting_key' => $request->input('key')
            ], [
                'setting_value' => $settingValue
            ]);
            $this->settingService->clearCache();
            return [
                'success' => true
            ];
        }
        return [];
    }

    public function addRestrictionItem(Request $request)
    {
        switch ($request->input('key')) {
            case 'users_booking_from_location':
            case 'only_book_from_locations':
            case 'allow_change_holiday_ticket_roles':
                $setting = $this->settingService->getSetting($request->input('key'), []);
                $setting[] = $request->input('value');
                Setting::updateOrCreate([
                    'setting_key' => $request->input('key')
                ], [
                    'setting_value' => json_encode(array_unique(array_filter($setting)))
                ]);
                $this->settingService->clearCache();
                return [
                    'success' => true,
                    'message' => ''
                ];
            default:
                return [
                    'success' => false,
                    'message' => __('Invalid setting key')
                ];
        }
    }

    public function removeRestrictionItem(Request $request)
    {
        switch ($request->input('key')) {
            case 'users_booking_from_location':
            case 'only_book_from_locations':
            case 'allow_change_holiday_ticket_roles':
                $setting = $this->settingService->getSetting($request->input('key'), []);
                $index = array_search($request->input('value'), $setting);
                if ($index >= 0) {
                    unset($setting[$index]);
                    Setting::updateOrCreate([
                        'setting_key' => $request->input('key')
                    ], [
                        'setting_value' => json_encode(array_values($setting))
                    ]);
                    $this->settingService->clearCache();
                }

                return [
                    'success' => true,
                    'message' => ''
                ];
            default:
                return [
                    'success' => false,
                    'message' => __('Invalid setting key')
                ];
        }
    }

    public function accessLimit()
    {
        $settings = Setting::whereIn('setting_key', ['limit_domains', 'limit_ips', 'ip_watchlist', 'ip_watchlist_limit'])
            ->pluck('setting_value', 'setting_key');
        $settings = $settings->map(function ($value) {
            $value = json_decode($value, true) ?? $value;
            return is_array($value) ? array_values($value) : $value;
        })->toArray();
        return view('setting.access_limit', compact('settings'));
    }

    public function addLimitItem(Request $request)
    {
        switch ($request->input('key')) {
            case 'limit_ips':
            case 'limit_domains':
                $setting = $this->settingService->getSetting($request->input('key'), []);
                $setting[] = $request->input('value');
                Setting::updateOrCreate([
                    'setting_key' => $request->input('key')
                ], [
                    'setting_value' => json_encode(array_unique(array_values($setting)))
                ]);
                $this->settingService->clearCache();
                return [
                    'success' => true,
                    'message' => ''
                ];
            case 'ip_watchlist_limit':
                Setting::updateOrCreate([
                    'setting_key' => $request->input('key')
                ], [
                    'setting_value' => $request->input('value')
                ]);
                $this->settingService->clearCache();
                return [
                    'success' => true,
                    'message' => ''
                ];
            default:
                return [
                    'success' => false,
                    'message' => __('Invalid setting key')
                ];
        }
    }

    public function removeLimitItem(Request $request)
    {
        switch ($request->input('key')) {
            case 'limit_domains':
            case 'limit_ips':
                $setting = $this->settingService->getSetting($request->input('key'), []);
                $remove_value = $request->input('value');
                if ($remove_value !== 'all') {
                    if (!is_array($remove_value)) {
                        $remove_value = [$remove_value];
                    }
                    $setting = array_values(array_diff($setting, $remove_value));
                } else {
                    $setting = [];
                }

                Setting::updateOrCreate([
                    'setting_key' => $request->input('key')
                ], [
                    'setting_value' => json_encode($setting)
                ]);
                $this->settingService->clearCache();

                return [
                    'success' => true,
                    'message' => '',
                    'items' => $setting
                ];
            case 'ip_watchlist':
                $setting = $this->settingService->getSetting($request->input('key'), []);
                $remove_keys = $request->input('value');
                if ($remove_keys !== 'all') {
                    if (!is_array($remove_keys)) {
                        $remove_keys = [$remove_keys];
                    }
                    foreach ($remove_keys as $key) {
                        unset($setting[$key]);
                    }
                    $setting = array_values($setting);
                } else {
                    $setting = [];
                }
                Setting::updateOrCreate([
                    'setting_key' => $request->input('key')
                ], [
                    'setting_value' => json_encode($setting)
                ]);
                $this->settingService->clearCache();
                Cache::forget('ip_watchlist_warning');

                return [
                    'success' => true,
                    'message' => '',
                    'items' => $setting
                ];
            default:
                return [
                    'success' => false,
                    'message' => __('Invalid setting key')
                ];
        }
    }

    public function emailTemplateSetting()
    {
        $settings = Setting::whereIn('setting_key', ['email_company_name', 'book_email_template',
            'cancellation_email_template', 'change_email_template'])
            ->pluck('setting_value', 'setting_key');

        return view('setting.email_template', compact('settings'));
    }

    public function saveEmailTemplateSetting(Request $request)
    {
        $settingKeys = ['email_company_name', 'book_email_template', 'cancellation_email_template', 'change_email_template'];

        foreach ($settingKeys as $key) {
            if ($request->has($key)) {
                Setting::updateOrCreate([
                    'setting_key' => $key
                ], [
                    'setting_value' => $request->input($key)
                ]);
            }
        }
        $this->settingService->clearCache();
        return redirect(route('settings.email_template'));
    }

    public function invoiceTemplateSetting()
    {
        $settings = Setting::whereIn('setting_key', ['invoice_company_name', 'invoice_template'])
            ->pluck('setting_value', 'setting_key');

        return view('setting.invoice_template', compact('settings'));
    }

    public function saveInvoiceTemplateSetting(Request $request)
    {
        $settingKeys = ['invoice_company_name', 'invoice_template'];

        foreach ($settingKeys as $key) {
            if ($request->has($key)) {
                Setting::updateOrCreate([
                    'setting_key' => $key
                ], [
                    'setting_value' => $request->input($key)
                ]);
            }
        }
        $this->settingService->clearCache();
        return redirect(route('settings.invoice_template'));
    }
}
