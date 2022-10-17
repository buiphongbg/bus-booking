<?php

namespace App\Jobs;

use App\Events\BusFinished;
use App\Mail\BookingInvoice;
use App\Models\BusAssign;
use App\Models\CustomerBookDetail;
use App\Services\SettingService;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class CheckBusFinished implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected BusAssign $busAssign;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(BusAssign $busAssign)
    {
        $this->busAssign = $busAssign;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        [$hour, $minute, $second] = explode(':', $this->busAssign->timer);
        $endTime = Carbon::parse($this->busAssign->hour_start)->addSeconds(((int)$hour * 60 + (int)$minute) * 60 + (int)$second);
        if ($endTime->toDateTimeString() <= Carbon::now()->toDateTimeString()) {
            event(new BusFinished($this->busAssign));
        } else {
            CheckBusFinished::dispatch($this->busAssign)->delay($endTime);
        }
    }
}
