<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class RoutePrice
 * @package App\Models
 * @property int $route_id
 * @property int $bus_type_id
 * @property float $reg_price
 * @property float $special_price
 * @property float $apply_price
 */
class RoutePrice extends Model
{
    use HasFactory;

    protected $fillable = ['route_id', 'bus_type_id', 'reg_price', 'special_price'];

    public function busType(){
        $this->belongsTo(BusType::class, 'bus_type_id', 'id');
    }

    public function getApplyPriceAttribute(): float
    {
        return !empty($this->special_price) ? $this->special_price : $this->reg_price;
    }
}
