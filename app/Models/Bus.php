<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $status
 * @property string $exp
 * @property string $work_status
 */
class Bus extends Model
{
    use HasFactory;

    const STATUS_FREE = 'free';
    const STATUS_BUSY = 'busy';
    const STATUS_MAINTENANCE = 'maintainance';
    const STATUS_ASSIGNED = 'assigned';
    const STATUS = [
        self::STATUS_MAINTENANCE   => 'MAINTAINANCE',
        self::STATUS_BUSY          => 'BUSY',
        self::STATUS_ASSIGNED      => 'ASSIGNED',
        self::STATUS_FREE          => 'FREE'
    ];

    protected $fillable= [
        'plate_number', 'registration', 'exp',
        'last_location', 'bus_type_id', 'work_status',
        'status', 'created_by', 'current_location'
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
