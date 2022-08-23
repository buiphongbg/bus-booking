<?php

namespace App\Providers;

use App\Models\Setting;
use App\Services\SettingService;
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
        $time_zone = $settingService->getSetting('time_zone');
        if (!empty($time_zone)) {
            config(['app.timezone' => $time_zone]);
        }
    }
}
