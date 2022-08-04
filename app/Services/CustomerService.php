<?php


namespace App\Services;


use App\Models\Customer;
use App\Models\CustomerBookDetail;
use App\Models\CustomerStatistic;
use App\Models\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CustomerService
{
    public function updateStatisticForBookingComplete(CustomerBookDetail $customerBookDetail)
    {
        $statistic = CustomerStatistic::where('customer_id', $customerBookDetail->customer_id)->first();
        $totalSeats = $customerBookDetail->order_details->count();

        $customer = $customerBookDetail->customer;
        if (!empty($customer)) {
            $customer->increment('booked_count', $totalSeats);
        }

        if (!empty($statistic)) {
            $statistic->update([
                'total_booked_count' => DB::raw('total_booked_count + ' . $totalSeats),
                'booking_count' => DB::raw('booking_count + 1'),
                'last_order_time' => $customerBookDetail->created_at,
                'last_book_detail_id' => $customerBookDetail->id,
                'last_act' => 'booked'
            ]);
        } else {
            CustomerStatistic::create([
                'customer_id' => $customerBookDetail->customer_id,
                'total_booked_count' => $totalSeats,
                'booking_count' => 1,
                'last_order_time' => $customerBookDetail->created_at,
                'last_book_detail_id' => $customerBookDetail->id,
                'last_act' => 'booked'
            ]);
        }
    }

    public function updateStatisticForSeatCancelled($customerId)
    {
        $statistic = CustomerStatistic::where('customer_id', $customerId)->first();

        $customer = Customer::find($customerId);
        if (!empty($customer)) {
            $customer->decrement('booked_count');
        }

        if (!empty($statistic)) {
            $statistic->update([
                'total_booked_count' => DB::raw('total_booked_count - 1'),
                'booking_count' => DB::raw('booking_count + 1'),
                'last_act' => 'cancel_booking'
            ]);
        } else {
            CustomerStatistic::create([
                'customer_id' => $customerId,
                'total_booked_count' => 0,
                'booking_count' => 0,
                'last_act' => 'cancel_booking'
            ]);
        }
    }

    public function updateCustomerVipNumber(Customer $customer)
    {
        if (empty($customer->vip_number)) {
            $customerId = strlen($customer->id) < 4 ? str_pad($customer->id, 4, '0', STR_PAD_LEFT) : $customer->id;
            $customer->vip_number = (Auth::user()->location->code ?? '') . date('dmY') . $customerId;
            $customer->save();
        }
    }
}
