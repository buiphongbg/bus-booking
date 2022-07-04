<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

/**
 * Class RouteNumber
 * @package App\Models
 * @property int $route_hour_id
 * @property int $holiday_id
 * @property int $quantity
 */
class RouteNumber extends Model
{
    protected $fillable = [
        'route_hour_id', 'holiday_id', 'quantity'
    ];
}
