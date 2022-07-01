<?php

namespace App\Listeners;

use App\Events\BookingAdded;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class BookingAddedListener
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  \App\Events\BookingAdded  $event
     * @return void
     */
    public function handle(BookingAdded $event)
    {
        //
    }
}
