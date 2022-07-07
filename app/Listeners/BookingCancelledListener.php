<?php

namespace App\Listeners;

use App\Events\BookingCancelled;

class BookingCancelledListener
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
     * @param BookingCancelled $event
     */
    public function handle(BookingCancelled $event)
    {
        //
    }
}
