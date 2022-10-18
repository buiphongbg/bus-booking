<?php

namespace App\Listeners;

use App\Events\BusStarted;
use App\Jobs\CheckBusFinished;
use Carbon\Carbon;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;

class BusStartedListener implements ShouldQueue
{
    public function handle(BusStarted $event)
    {
        [$hour, $minute, $second] = explode(':', $event->busAssign->timer);
        $endTime = Carbon::parse($event->busAssign->hour_start)->addSeconds(((int)$hour * 60 + (int)$minute) * 60 + (int)$second);
        Log::debug('[BusStarted] check in ' . $hour . ' hours ' . $minute . ' minutes ' . $second . ' seconds. End-time: ' . $endTime->toDateTimeString());
        CheckBusFinished::dispatch($event->busAssign)->delay($endTime);
    }
}
