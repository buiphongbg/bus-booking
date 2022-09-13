<?php

namespace App\Jobs;

use App\Mail\BookingInvoice;
use App\Models\CustomerBookDetail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendBookingInvoiceMail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected string $email;
    protected CustomerBookDetail $customerBook;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(string $email, CustomerBookDetail $customerBook)
    {
        $this->email = $email;
        $this->customerBook = $customerBook;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        Mail::to($this->email)->send(new BookingInvoice($this->customerBook));
    }
}
