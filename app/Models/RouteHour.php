<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class RouteHour
 * @package App\Models
 * @property int $id
 * @property string $hour
 * @property int $status
 * @property int $route_id
 * @property int $bus_type_id
 * @property int $quantity
 * @property float $price
 * @property boolean $is_holiday
 * @property string $recurrence_type
 * @property string $recurrence_value
 * @property int $origin_route_id
 * @property Route $route
 * @property BusType $busType
 */
class RouteHour extends Model
{
    use HasFactory;

    protected $fillable = ['route_id', 'hour', 'status', 'bus_type_id', 'quantity', 'price', 'is_holiday',
        'recurrence_type', 'recurrence_value'];

    protected $casts = [
        'recurrence_value' => 'array'
    ];

    public function route(): BelongsTo
    {
        return $this->belongsTo(Route::class, 'route_id');
    }

    public function busType(): BelongsTo
    {
        return $this->belongsTo(BusType::class);
    }

    public function listBusOrder(){
        return $this->hasMany(ListBusOrder::class);
    }

    public function getOriginRouteIdAttribute(): int
    {
        return !empty($this->route->parent) ? $this->route->parent : $this->route_id;
    }
}
