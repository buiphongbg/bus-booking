<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class BusType
 * @package App\Models
 * @property int $id
 * @property string $name
 * @property int $seat_quantity
 * @property int $status
 */
class BusType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'seat_quantity', 'status'
    ];

    public function getCode(){
        if($this->id == 1){
            return "STANDARD";
        }else{
            return "VIP";
        }
    }
}
