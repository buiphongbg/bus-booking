<?php

namespace App\Listeners;

use App\Events\HolidayDeleted;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class HolidayDeletedListener
{
    protected $routeService;

    /**
     * @param HolidayDeleted $event
     */
    public function handle(HolidayDeleted $event)
    {

    }
}
