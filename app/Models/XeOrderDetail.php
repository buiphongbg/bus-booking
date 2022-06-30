<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class XeOrderDetail extends Model
{
    protected $fillable = [
        'xe_order_id', 'seat_id', 'midpoint_count', 'customer_id', 'gio_xuat_phat', 'seat_status', 'created_by'
    ];
}
