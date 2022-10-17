<?php

namespace App\Listeners;

use App\Events\BusStarted;
use App\Jobs\CheckBusFinished;
use Carbon\Carbon;

class BusStartedListener
{
    public function handle(BusStarted $event)
    {
        [$hour, $minute, $second] = explode(':', $event->busAssign->timer);
        $endTime = Carbon::parse($event->busAssign->hour_start)->addSeconds(((int)$hour * 60 + (int)$minute) * 60 + (int)$second);
        CheckBusFinished::dispatch($event->busAssign)->delay($endTime);
    }
}
