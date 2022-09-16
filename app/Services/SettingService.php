<?php


namespace App\Services;


use App\Models\Location;
use App\Models\Route;
use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class SettingService
{
    const ARRAY_KEYS = ['seat_color', 'floating_banner', 'only_book_from_locations', 'users_booking_from_location',
        'limit_domains', 'limit_ips'];

    public function getSetting(string $settingKey, $defaultValue = null)
    {
        $settings = $this->_getAllSettings();
        return $settings[$settingKey] ?? $defaultValue;
    }

    public function clearCache()
    {
        Cache::forget('settings');
        Cache::tags('from_locations')->flush();
    }

    private function _getAllSettings()
    {
        return Cache::remember('settings', 60 * 2, function () {
            $settings = Setting::all()->pluck('setting_value', 'setting_key');
            foreach (self::ARRAY_KEYS as $key) {
                if (!empty($settings[$key])) {
                    $settings[$key] = json_decode($settings[$key], true);
                }
            }
            return $settings;
        });
    }
}
