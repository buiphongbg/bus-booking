<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ListXeOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'code', 'tuyen_xe_id', 'ngay_khoi_hanh', 'pos_midpoint', 'quantity','created_by','status'
    ];
}
