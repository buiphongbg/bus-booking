<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tuyen extends Model
{
    use HasFactory;

    protected $fillable = ['from', 'to', 'parent'];

    public function getLocation($location){
        $loc = Location::where('id', $location)->first();
        return $loc->getLocation();
    }
}
