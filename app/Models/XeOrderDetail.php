<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

/**
 * Class XeOrderDetail
 * @package App\Models
 * @property int $id
 * @property int $xe_order_id
 * @property string $seat_id
 * @property string $seat_status
 */
class XeOrderDetail extends Model
{
    protected $fillable = [
        'xe_order_id', 'seat_id', 'midpoint_count', 'customer_id', 'gio_xuat_phat', 'seat_status', 'created_by'
    ];

    public function canCancel(): bool
    {
        return $this->seat_status != 'complete';
    }
}
