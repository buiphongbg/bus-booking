<?php

namespace App\Listeners;

use App\Events\RouteUpdated;
use App\Services\BookingService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class RouteUpdatedListener
{
    protected $bookingService;

    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct(BookingService $bookingService)
    {
        $this->bookingService = $bookingService;
    }

    /**
     * Handle the event.
     *
     * @param  \App\Events\RouteUpdated  $event
     * @return void
     */
    public function handle(RouteUpdated $event)
    {
        $this->bookingService->clearLocationCaches();
    }
}
