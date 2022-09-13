<?php

namespace App\Mail;

use App\Models\CustomerBookDetail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class BookingInvoice extends Mailable
{
    use Queueable, SerializesModels;

    public CustomerBookDetail $customerBook;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(CustomerBookDetail $customerBook)
    {
        $this->customerBook = $customerBook;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.booking_invoice');
    }
}
