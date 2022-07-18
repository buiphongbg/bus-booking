<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Location
 * @package App\Models
 * @property int $id
 * @property int $loc_id
 * @property string $code
 * @property string $name
 * @property int $main
 * @property Location[] $sub_locations
 */
class Location extends Model
{
    use HasFactory;

    protected $fillable = [
        'code', 'name', 'loc_id', 'main', 'address', 'city', 'phone'
    ];

    public function getLocation(){
        return $this->name;
    }

    public function sub_locations()
    {
        return $this->hasMany(Location::class, 'loc_id', 'loc_id');
    }
}
