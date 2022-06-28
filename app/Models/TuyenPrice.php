<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TuyenPrice extends Model
{
    use HasFactory;

    protected $fillable = ['tuyen_id', 'bus_type_id', 'reg_price', 'special_price'];

    public function busType(){
        $this->belongsTo(BusType::class, 'bus_type_id', 'id');
    }
}
