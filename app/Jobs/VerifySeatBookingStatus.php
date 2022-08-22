<?php

namespace App\Jobs;

use App\Events\BookingCancelled;
use App\Models\BusOrderDetail;
use App\Services\SettingService;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class VerifySeatBookingStatus implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $bus_order_detail;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(BusOrderDetail $bus_order_detail)
    {
        $this->bus_order_detail = $bus_order_detail;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle(SettingService $settingService)
    {
        $cancel_hold_time = (int)$settingService->getSetting('hold_seat_timeout', config('system.hold_seat_timeout')); //Seconds
        switch ($this->bus_order_detail->seat_status) {
            case 'hold':
                if (Carbon::now()->diffInSeconds(Carbon::parse($this->bus_order_detail->created_at)) >= $cancel_hold_time) {
                    Log::info('[BusOrderDetail] Auto cancel for hold seat after ' . $cancel_hold_time . '. Order detail id: ' . $this->bus_order_detail->id);
                    $this->bus_order_detail->delete();
                    event(new BookingCancelled($this->bus_order_detail, $this->bus_order_detail->seat_status, 'hold_timeout'));
                } else {
                    Log::debug('[VerifySeatBookingStatus]', [
                        'cancel_hold_time' => $cancel_hold_time
                    ]);
                }
                break;
        }
    }
}
