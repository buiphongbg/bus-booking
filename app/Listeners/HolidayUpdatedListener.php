<?php

namespace App\Listeners;

use App\Events\HolidayUpdated;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class HolidayUpdatedListener
{
    protected $routeService;

    /**
     * @param HolidayUpdated $event
     */
    public function handle(HolidayUpdated $event)
    {

    }
}
