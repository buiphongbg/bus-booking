<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class Location
 * @package App\Models
 * @property int $id
 * @property int $loc_id
 * @property string $code
 * @property string $name
 * @property int $main
 * @property string $timer
 * @property string $phone
 * @property string $phone_2
 * @property string $address
 * @property string $contact_phones
 * @property Location[] $sub_locations
 */
class Location extends Model
{
    use HasFactory;

    protected $fillable = [
        'code', 'name', 'loc_id', 'main', 'timer', 'address', 'city', 'phone', 'phone_2'
    ];

    public function getLocation(): string
    {
        return $this->name;
    }

    public function sub_locations(): HasMany
    {
        return $this->hasMany(Location::class, 'loc_id', 'loc_id');
    }

    public function getContactPhonesAttributes(): string
    {
        return $this->phone . (!empty($this->phone_2) ? ' - ' . $this->phone_2 : '');
    }
}
