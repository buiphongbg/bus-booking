<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property string $name
 * @property string $status
 * @property string $work_status
 * @property string $license_exp
 * @property Location $location
 * @property Location $current_location_obj
 */
class BusDriver extends Model
{
    use HasFactory;

    const STATUS_FREE = 'free';
    const STATUS_STAND_BY = 'stand_by';
    const STATUS_BUSY = 'busy';
    const STATUS_OUT = 'out';
    const STATUS_ASSIGNED = 'assigned';

    const STATUS = [
        self::STATUS_STAND_BY  => 'STAND BY',
        self::STATUS_BUSY      => 'BUSY',
        self::STATUS_ASSIGNED  => 'ASSIGNED',
        self::STATUS_FREE      => 'FREE',
        self::STATUS_OUT       => 'OUT'
    ];

    protected $fillable= [
        'name', 'dob', 'personal_id',
        'license', 'license_exp', 'phone',
        'phone_alt', 'address', 'last_location','work_status',
        'status', 'start_date', 'current_location'
    ];

    public function location(){
        return $this->belongsTo(Location::class, 'last_location');
    }

    public function current_location_obj(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'current_location');
    }
}
