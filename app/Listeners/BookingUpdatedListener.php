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
        if (empty($event->last_status) || $event->last_status != $event->status) {
            $update_data = [];
            switch ($event->status) {
                case 'complete':
                    $update_data['booked_seats'] = DB::raw('booked_seats + 1');
                    break;
                case 'confirm':
                    $update_data['reserved_seats'] = DB::raw('reserved_seats + 1');
                    break;
            }
            if (!empty($event->last_status)) {
                if ($event->last_status == 'confirm' && $event->status == 'complete') {
                    $update_data['reserved_seats'] = DB::raw('reserved_seats - 1');
                }
            }
            if (!empty($update_data)) {
                ListBusOrder::where('id', $event->order_id)->update($update_data);
            }
        }
    }
}
