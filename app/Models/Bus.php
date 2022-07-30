<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bus extends Model
{
    use HasFactory;

    const STATUS = [
        'maintainance'  => 'MAINTAINANCE',
        'busy'          => 'BUSY',
        'free'          => 'FREE'
    ];

    protected $fillable= [
        'plate_number', 'registration', 'exp', 
        'last_location', 'bus_type_id', 'work_status', 
        'status', 'created_by'
    ];

    public function location(){
        return $this->belongsTo(Location::class, 'last_location');
    }

    public function busType(){
        return $this->belongsTo(BusType::class, 'bus_type_id');
    }

    public function createBy(){
        return $this->belongsTo(User::class, 'created_by');
    }
}
