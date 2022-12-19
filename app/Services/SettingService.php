<?php


namespace App\Services;


use App\Jobs\SendIPWatchlistLimitMail;
use App\Models\Location;
use App\Models\Route;
use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class SettingService
{
    const ARRAY_KEYS = ['seat_color', 'floating_banner', 'only_book_from_locations', 'users_booking_from_location',
        'limit_domains', 'limit_ips', 'ip_watchlist', 'allow_change_holiday_ticket_roles'];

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

    public function addWatchListIp($ip)
    {
        $watchList = $this->getSetting('ip_watchlist', []);
        $limit = $this->getSetting('ip_watchlist_limit', 100);
        Log::debug('[Watchlist] ' . count($watchList), $watchList);
        if (count($watchList) >= $limit) {
            if (!Cache::has('ip_watchlist_warning')) {
                $alertEmail = $this->getSetting('alert_email');
                if (!empty($alertEmail)) {
                    Cache::add('ip_watchlist_warning', 1);
                    dispatch(new SendIPWatchlistLimitMail($alertEmail));
                }
            }
        } else {
            array_unshift($watchList, $ip);
            Setting::updateOrCreate([
                'setting_key' => 'ip_watchlist'
            ], [
                'setting_value' => json_encode($watchList)
            ]);
            $this->clearCache();
        }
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
