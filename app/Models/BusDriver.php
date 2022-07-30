<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BusDriver extends Model
{
    use HasFactory;

    const STATUS = [
        'stand_by'  => 'STAND BY',
        'busy'      => 'BUSY',
        'free'      => 'FREE',
        'out'       => 'OUT'
    ];

    protected $fillable= [
        'name', 'dob', 'personal_id', 
        'license', 'license_exp', 'phone', 
        'phone_alt', 'address', 'last_location','work_status', 
        'status', 'start_date'
    ];

    public function location(){
        return $this->belongsTo(Location::class, 'last_location');
    }
}
