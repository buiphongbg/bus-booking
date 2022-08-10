<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class CustomerStatistic
 * @package App\Models
 * @property int $id
 * @property int $customer_id
 * @property int $number_of_offers
 * @property int $total_booked_count
 * @property int $booking_count
 * @property string $last_order_time
 * @property int last_book_detail_id
 * @property string $last_act
 * @property CustomerBookDetail $last_book_detail
 */
class CustomerStatistic extends Model
{
    protected $fillable = [
        'customer_id', 'total_booked_count', 'number_of_offers', 'booking_count', 'last_order_time',
        'last_book_detail_id', 'last_act'
    ];

    public function last_book_detail(): BelongsTo
    {
        return $this->belongsTo(CustomerBookDetail::class, 'last_book_detail_id');
    }
}
