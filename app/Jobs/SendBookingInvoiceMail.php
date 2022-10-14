<?php

namespace App\Jobs;

use App\Mail\BookingInvoice;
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
    public function handle(SettingService $settingService)
    {
        $companyName = $settingService->getSetting('email_company_name');
        $mailContent = $settingService->getSetting('book_email_template');
        if (!empty($mailContent)) {
            $replaceKeys = [
                '[company_name]', '[from_location_name]', '[to_location_name]', '[from_location_address]',
                '[to_location_address]', '[from_location_phone]', '[to_location_phone]', '[invoice]', '[booked_seats]',
                '[bus_index]', '[customer_name]', '[customer_phone]', '[book_comment]', '[start_date]', '[start_time]'
            ];
            $replaceValues = [
                $companyName,
                $this->customerBook->route->from_location->name,
                $this->customerBook->route->to_location->name,
                $this->customerBook->route->from_location->address,
                $this->customerBook->route->to_location->address,
                $this->customerBook->route->from_location->contact_phones,
                $this->customerBook->route->to_location->contact_phones,
                $this->customerBook->code,
                !empty($this->customerBook->order_details) ? implode(', ', $this->customerBook->available_order_details->pluck('seat_id')->toArray()) : '',
                !empty($this->customerBook->order_details) ? implode(', ', array_unique($this->customerBook->available_order_details->pluck('bus_order.bus_index')->toArray())) : '',
                $this->customerBook->customer->name,
                $this->customerBook->customer->phone,
                $this->customerBook->note,
                Carbon::parse($this->customerBook->date_to_start)->format('l M d Y'),
                $this->customerBook->time_to_start
            ];
            $mailContent = str_replace($replaceKeys, $replaceValues, $mailContent);

            Mail::html($mailContent, function ($message) {
                $message->to($this->email)->subject('Booking invoice');
            });
        } else {
            Mail::to($this->email)->send(new BookingInvoice($this->customerBook));
        }
    }
}
