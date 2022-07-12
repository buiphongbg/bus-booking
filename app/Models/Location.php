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
 * @property int $name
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
}
