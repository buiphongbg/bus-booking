<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class Customer
 * @package App\Models
 * @property int $id
 * @property string $name
 * @property string $phone
 * @property string $vip_number
 * @property int $booked_count
 * @property int $last_reset_score
 * @property int $recent_seats
 * @property int $last_agent_id
 * @property int $recent_route_id
 * @property string $recent_order_at
 * @property string $recent_act
 * @property string $recent_act_title
 * @property CustomerStatistic $statistic
 * @property Agent $last_agent
 */
class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'phone', 'personal_id', 'vip_number', 'email', 'dob', 'alt_phone', 'booked_count', 'identity_number',
        'last_reset_score', 'last_agent_id', 'recent_seats', 'recent_route_id', 'recent_order_at', 'recent_act'
    ];

    public function statistic(): HasOne
    {
        return $this->hasOne(CustomerStatistic::class, 'customer_id');
    }

    public function recent_route(): BelongsTo
    {
        return $this->belongsTo(Route::class, 'recent_route_id');
    }

    public function last_agent(): BelongsTo
    {
        return $this->belongsTo(Agent::class, 'last_agent_id');
    }

    public function getRecentActTitleAttribute(): string
    {
        return match ($this->recent_act) {
            'booked' => __('Booked'),
            'reserved' => __('Reserved'),
            'cancelled' => __('Cancelled'),
            default => ''
        };
    }
}
