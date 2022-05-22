<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TuyenPrice extends Model
{
    use HasFactory;

    protected $fillable = ['from', 'to', 'bus_type_id', 'special_date', 'price_code', 'price'];

    public function fromLocation(){
        $this->belongsTo(Location::class, 'from', 'id');
    }

    public function toLocation(){
        $this->belongsTo(Location::class, 'to', 'id');
    }

    public function busType(){
        $this->belongsTo(BusType::class, 'bus_type_id', 'id');
    }
}
