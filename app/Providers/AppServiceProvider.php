<?php

namespace App\Providers;


use App\Services\SettingService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot(SettingService $settingService)
    {
        try {
            $time_zone = $settingService->getSetting('time_zone');
            if (!empty($time_zone)) {
                config(['app.timezone' => $time_zone]);
                date_default_timezone_set($time_zone);
            }
        } catch (\Exception $exception) {
            Log::error('AppServiceProvider@boot: ' . $exception->getMessage());
        }
    }
}
