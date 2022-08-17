<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BusAssign extends Model
{
    use HasFactory;

    protected $fillable = [
        'bus_order_id',
        'bus_id',
        'bus_driver_id_01',
        'bus_driver_id_02',
        'timer',
        'hour_start',
        'created_by',
        'status'
    ];

    public function busOrder(){
        return $this->belongsTo(ListBusOrder::class, 'bus_order_id');
    }

    public function bus(){
        return $this->belongsTo(Bus::class, 'bus_id');
    }

    public function busDriver01(){
        return $this->belongsTo(BusDriver::class, 'bus_driver_id_01');
    }

    public function busDriver02(){
        return $this->belongsTo(BusDriver::class, 'bus_driver_id_02');
    }

    public function createdBy(){
        return $this->belongsTo(User::class, 'created_by');
    }
}
