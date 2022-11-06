<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


/**
 * Class Agent
 * @package App\Models
 * @property int $id
 * @property string $code
 * @property string $name
 * @property string $nickname
 * @property string $dob
 * @property string $identity_number
 * @property string $emergency_contact
 * @property string $address
 * @property string $start_date
 * @property int $location_id
 * @property int $status
 * @property string $status_text
 */
class Agent extends Model
{
    const STATUS_ACTIVE = 1;
    const STATUS_INACTIVE = 0;

    use HasFactory;

    protected $fillable = ['name', 'code', 'phone', 'dob', 'identity_number', 'emergency_contact', 'address',
        'start_date', 'location_id', 'status', 'nickname'];

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function getStatusTextAttribute(): string
    {
        switch ($this->status) {
            case self::STATUS_ACTIVE:
                return __('Active');
            case self::STATUS_INACTIVE:
                return __('Inactive');
        }
        return '';
    }
}
