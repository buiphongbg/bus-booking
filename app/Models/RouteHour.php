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
 * @property int $origin_route_id
 * @property Route $route
 */
class RouteHour extends Model
{
    use HasFactory;

    protected $fillable = ['route_id', 'hour', 'status'];

    public function route(): BelongsTo
    {
        return $this->belongsTo(Route::class);
    }

    public function getOriginRouteIdAttribute(): int
    {
        return !empty($this->route->parent_id) ? $this->route->parent_id : $this->route->id;
    }
}
