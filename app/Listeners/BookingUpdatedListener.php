<?php

namespace App\Listeners;

use App\Events\BookingUpdated;
use App\Jobs\VerifySeatBookingStatus;
use App\Models\BusOrderDetail;
use App\Models\ListBusOrder;
use App\Services\SettingService;
use Illuminate\Support\Facades\DB;

class BookingUpdatedListener
{
    protected $settingService;

    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct(SettingService $settingService)
    {
        $this->settingService = $settingService;
    }

    /**
     * @param BookingUpdated $event
     */
    public function handle(BookingUpdated $event)
    {
        if ($event->status == 'hold') {
            $cancel_hold_time = (int)$this->settingService->getSetting('hold_seat_timeout', config('system.hold_seat_timeout')); //Seconds
            $bus_order_detail = BusOrderDetail::find($event->book_detail_id);
            VerifySeatBookingStatus::dispatch($bus_order_detail)->delay(now()->addSeconds($cancel_hold_time));
        }
    }
}
