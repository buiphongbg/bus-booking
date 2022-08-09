<?php

namespace App\Listeners;

use App\Events\HolidayUpdated;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Cache;

class HolidayUpdatedListener
{
    protected $routeService;

    /**
     * @param HolidayUpdated $event
     */
    public function handle(HolidayUpdated $event)
    {
        Cache::tags('check_holiday')->flush();
    }
}
