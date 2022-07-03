<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;


/**
 * Class ListXeOrder
 * @package App\Models
 *
 * @property string $code
 * @property string $booking_code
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
        return $this->order_details->keyBy('seat_id')->toArray();
    }

    public function getBookingCodeAttribute()
    {
        return Str::substr($this->code, 0, -2);
    }
}
