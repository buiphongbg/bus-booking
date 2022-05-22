<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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
