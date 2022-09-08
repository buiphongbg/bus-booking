<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Class Customer
 * @package App\Models
 * @property int $id
 * @property string $name
 * @property string $phone
 * @property string $vip_number
 * @property int $booked_count
 * @property int $last_reset_score
 * @property CustomerStatistic $statistic
 */
class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'phone', 'personal_id', 'vip_number', 'email', 'dob', 'alt_phone', 'booked_count', 'identity_number',
        'last_reset_score'
    ];

    public function statistic(): HasOne
    {
        return $this->hasOne(CustomerStatistic::class, 'customer_id');
    }
}
