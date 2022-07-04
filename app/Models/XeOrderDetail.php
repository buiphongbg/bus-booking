<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class XeOrderDetail
 * @package App\Models
 * @property int $id
 * @property int $xe_order_id
 * @property int $tuyen_id
 * @property string $seat_id
 * @property string $seat_status
 * @property float $price
 * @property int $created_by
 * @property bool $is_owner
 * @property ListXeOrder $xe_order
 */
class XeOrderDetail extends Model
{
    protected $fillable = [
        'xe_order_id', 'tuyen_id', 'seat_id', 'midpoint_count', 'customer_id', 'gio_xuat_phat',
        'price', 'seat_status', 'created_by'
    ];

    public function xe_order(): BelongsTo
    {
        return $this->belongsTo(ListXeOrder::class, 'xe_order_id');
    }

    public function canCancel(): bool
    {
        return $this->seat_status != 'complete' && $this->created_by == Auth::id();
    }

    public function getIsOwnerAttribute(): bool
    {
        return $this->created_by == Auth::id();
    }
}
