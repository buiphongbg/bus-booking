<?php

namespace App\Listeners;

use App\Events\BookingCancelled;
use App\Models\BusOrderDetail;
use App\Models\CustomerBookDetail;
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
        /** @var BusOrderDetail $orderDetail */
        $orderDetail = BusOrderDetail::find($event->book_detail_id);
        $booked = BusOrderDetail::where('customer_book_id', $event->customer_book_id)
            ->where('seat_status', 'complete')
            ->count();
        if (!empty($orderDetail->change_to_id)) {
            CustomerBookDetail::where('id', $event->customer_book_id)->update([
                'status' => CustomerBookDetail::STATUS_CHANGED
            ]);
        } elseif ($booked > 0) {
            CustomerBookDetail::where('id', $event->customer_book_id)->update([
                'status' => CustomerBookDetail::STATUS_PARTIALLY_CANCELLED
            ]);
        } else {
            CustomerBookDetail::where('id', $event->customer_book_id)
                ->whereIn('status', [CustomerBookDetail::STATUS_BOOKED, CustomerBookDetail::STATUS_PARTIALLY_CANCELLED])
                ->update([
                    'status' => CustomerBookDetail::STATUS_CANCELLED
                ]);
        }
    }
}
