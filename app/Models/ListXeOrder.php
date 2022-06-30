<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;


/**
 * Class ListXeOrder
 * @package App\Models
 *
 * @property array $booking_seats_info
 * @property XeOrderDetail[] $order_details
 */
class ListXeOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'code', 'tuyen_xe_id', 'ngay_khoi_hanh', 'pos_midpoint', 'quantity','created_by','status'
    ];

    public function order_details(): HasMany
    {
        return $this->hasMany(XeOrderDetail::class, 'xe_order_id');
    }

    public function getBookingSeatsInfoAttribute()
    {
        return $this->order_details->pluck('seat_status', 'seat_id')->toArray();
    }
}
