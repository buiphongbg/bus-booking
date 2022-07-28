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
        if (empty($event->last_status)) {
            $update_data = [];
            switch ($event->status) {
                case 'hold':
                    $update_data = ['booked_seats' => DB::raw('booked_seats + 1')];
                    break;
                case 'complete':
                case 'confirm':
                    $update_data = ['reserved_seats' => DB::raw('reserved_seats + 1')];
                    break;
            }
            if (!empty($update_data)) {
                ListBusOrder::where('id', $event->order_id)->update($update_data);
            }
        } else {
            if ($event->last_status == 'hold') {
                ListBusOrder::where('id', $event->order_id)->update([
                    'booked_seats' => DB::raw('booked_seats - 1'),
                    'reserved_seats' => DB::raw('reserved_seats + 1')
                ]);
            }
        }
    }
}
