<?php

namespace App\Listeners;

use App\Events\BookingCancelled;
use App\Models\ListBusOrder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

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
        $update_data = [];
        switch ($event->last_status) {
            case 'complete':
                $update_data = ['booked_seats' => DB::raw('booked_seats - 1')];
                break;
            case 'confirm':
                $update_data = ['reserved_seats' => DB::raw('reserved_seats - 1')];
                break;
        }
        Log::info('[BookingCancelled] last_status: ' . $event->last_status, $update_data);
        if (!empty($update_data)) {
            try {
                ListBusOrder::where('id', $event->order_id)->update($update_data);
            } catch (\Exception $exception) {
                Log::error('[BookingCancelled] Failed. ' . $exception->getMessage(), [
                    'file' => $exception->getFile() . ':' . $exception->getLine()
                ]);
            }
        }
    }
}
