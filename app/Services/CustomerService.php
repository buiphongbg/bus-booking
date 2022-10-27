<?php


namespace App\Services;


use App\Models\Agent;
use App\Models\Customer;
use App\Models\CustomerBookDetail;
use App\Models\CustomerStatistic;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CustomerService
{
    protected SettingService $settingService;

    public function __construct(SettingService $settingService)
    {
        $this->settingService = $settingService;
    }

    public function updateStatisticForBookingComplete(CustomerBookDetail $customerBookDetail, array $complete_order_detail_ids = [])
    {
        $statistic = CustomerStatistic::where('customer_id', $customerBookDetail->customer_id)->first();
        $totalSeats = count($complete_order_detail_ids);

        $customer = $customerBookDetail->customer;

        $freeOffer = 0;
        $bookedCount = 0;
        if ($this->earningPointEnable()) {
            $bookedCount = $totalSeats;
            $settingDiscount = (int)$this->settingService->getSetting('free_booked_count', config('system.free_booked_count'));
            $freeBookedCount = $settingDiscount + 1;
            if (!empty($customer)) {
                $customer->increment('booked_count', $totalSeats);
            }

            if ($customer->booked_count >= $freeBookedCount) {
                $currentBookedCount = $customer->booked_count;
                $usedBookedCount = 0;
                while ($currentBookedCount >= $freeBookedCount) {
                    $freeOffer++;
                    $usedBookedCount += $freeBookedCount;
                    $currentBookedCount -= $freeBookedCount;

                }
                Log::debug('[UpdateStatisticForBookingComplete] Has free ticket', [
                    'free_booked_count' => $freeBookedCount,
                    'used_booked_count' => $usedBookedCount,
                    'free_offer' => $freeOffer,
                    'customer_booked_count' => $customer->booked_count
                ]);
                $customer->update([
                    'booked_count' => DB::raw('booked_count - ' . $usedBookedCount),
                    'last_reset_score' => $settingDiscount
                ]);
            }
        }

        if (!empty($statistic)) {
            $statistic->update([
                'total_booked_count' => DB::raw('total_booked_count + ' . $bookedCount),
                'number_of_offers' => DB::raw('number_of_offers + ' . $freeOffer),
                'booking_count' => DB::raw('booking_count + 1'),
                'last_order_time' => $customerBookDetail->created_at,
                'last_book_detail_id' => $customerBookDetail->id,
                'last_act' => 'booked'
            ]);
        } else {
            CustomerStatistic::create([
                'customer_id' => $customerBookDetail->customer_id,
                'total_booked_count' => $bookedCount,
                'number_of_offers' => $freeOffer,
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

        $subtract_number_of_offers = 0;
        /** @var Customer $customer */
        $customer = Customer::lockForUpdate()->find($customerId);
        if (!empty($customer)) {
            if ($customer->booked_count > 0) {
                $customer->decrement('booked_count');
            } else {
                $customer->update(['booked_count' => $customer->last_reset_score]);
                $subtract_number_of_offers = 1;
            }
        }

        if (!empty($statistic)) {
            $statistic->update([
                'total_booked_count' => DB::raw('total_booked_count - 1'),
                'booking_count' => DB::raw('booking_count + 1'),
                'number_of_offers' => DB::raw('number_of_offers - ' . $subtract_number_of_offers),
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

    public function updateStatisticForCreated(Customer $customer)
    {
        CustomerStatistic::create([
            'customer_id' => $customer->id,
            'total_booked_count' => $customer->booked_count,
            'booking_count' => 0
        ]);
    }

    public function checkForFreeTicket(array $order_detail_ids, Customer $customer): bool|array
    {
        if ($this->earningPointEnable()) {
            $freeBookedCount = (int)$this->settingService->getSetting('free_booked_count', config('system.free_booked_count')) + 1;
            $availableBookedCount = $customer->booked_count + count($order_detail_ids);
            if ($availableBookedCount >= $freeBookedCount) {
                $checkValue = $freeBookedCount;
                $freeIds = [];
                while ($checkValue <= $availableBookedCount) {
                    $freeIds[] = $order_detail_ids[$checkValue - $freeBookedCount];
                    $checkValue += $freeBookedCount;
                }
                Log::debug('[CheckForFreeTicket]', [
                    'order_detail_ids' => $order_detail_ids,
                    'free_booked_count' => $freeBookedCount,
                    'customer_booked_count' => $customer->booked_count,
                    'available_booked_count' => $availableBookedCount,
                    'free_ids' => $freeIds
                ]);
                return $freeIds;
            }
        }

        return false;
    }

    public function updateBookingActivity($bookDetails, Agent $agent)
    {
        /** @var CustomerBookDetail $customerBook */
        $customerBook = $bookDetails->first()->customer_book;
        if (!empty($customerBook)) {
            $recentAct = match ($bookDetails->first()->seat_status) {
                'complete' => 'booked',
                'confirm' => 'reserved',
                'cancelled' => 'cancelled',
                default => '',
            };
            $customer = $customerBook->customer;
            $customer->recent_seats = $bookDetails->count();
            $customer->recent_order_at = Carbon::now()->toDateTimeString();
            $customer->recent_route_id = $bookDetails->first()->route_id;
            $customer->last_agent_id = $agent->id;
            $customer->recent_act = $recentAct;
            $customer->save();
        }
    }

    public function earningPointEnable(): bool
    {
        $stopFromDate = $this->settingService->getSetting('stop_earning_point_from');
        if (!empty($stopFromDate) && Carbon::now()->toDateString() >= $stopFromDate) {
            return false;
        }
        return true;
    }
}
