<?php

namespace App\Listeners;

use App\Events\BookingUpdated;
use App\Models\ListBusOrder;
use Illuminate\Support\Facades\DB;

class BookingUpdatedListener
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
     * @param BookingUpdated $event
     */
    public function handle(BookingUpdated $event)
    {

    }
}
