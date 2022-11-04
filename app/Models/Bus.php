<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property string $status
 * @property string $exp
 * @property string $work_status
 * @property Location $location
 * @property Location $current_location_obj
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

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'last_location');
    }

    public function current_location_obj(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'current_location');
    }

    public function busType(): BelongsTo
    {
        return $this->belongsTo(BusType::class, 'bus_type_id');
    }

    public function createBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
