<?php

namespace App\Listeners;

use App\Events\HolidayDeleted;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Cache;

class HolidayDeletedListener
{
    protected $routeService;

    /**
     * @param HolidayDeleted $event
     */
    public function handle(HolidayDeleted $event)
    {
        Cache::tags('check_holiday')->flush();
    }
}
