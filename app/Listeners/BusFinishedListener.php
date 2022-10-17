<?php

namespace App\Listeners;

use App\Events\BusFinished;
use App\Services\BusAssignService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;

class BusFinishedListener implements ShouldQueue
{
    protected BusAssignService $busAssignService;

    public function __construct(BusAssignService $busAssignService)
    {
        $this->busAssignService = $busAssignService;
    }

    public function handle(BusFinished $event)
    {
        try {
            $this->busAssignService->handleBusFinished($event->busAssign->id);
        } catch (\Exception $exception) {
            Log::error('[BusFinished] ' . $exception->getMessage() . '. ' . $exception->getFile() . ':' . $exception->getLine());
        }
    }
}
