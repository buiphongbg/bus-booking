<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class RouteNumber
 * @package App\Models
 * @property int $route_hour_id
 * @property int $holiday_id
 * @property int $quantity
 * @property RouteHour $route_hour
 */
class RouteNumber extends Model
{
    protected $fillable = [
        'route_hour_id', 'holiday_id', 'quantity'
    ];

    public function route_hour(): BelongsTo
    {
        return $this->belongsTo(RouteHour::class);
    }
}
