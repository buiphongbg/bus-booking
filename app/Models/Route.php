<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class Route
 * @package App\Models
 *
 * @property int $id
 * @property int $parent
 * @property int $from
 * @property int $to
 * @property string $timer
 * @property string $name
 * @property int $midpoint_count
 * @property Route $parent_route
 * @property Location $from_location
 * @property Location $to_location
 * @property Route[] $child_routes
 */
class Route extends Model
{
    use HasFactory;

    protected $fillable = ['from', 'to', 'parent', 'name', 'timer'];

    public function parent_route(): BelongsTo
    {
        return $this->belongsTo(Route::class, 'parent');
    }

    public function child_routes(): HasMany
    {
        return $this->hasMany(Route::class, 'parent');
    }

    public function from_location(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'from');
    }

    public function to_location(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'to');
    }

    public function wrap_routes(): array
    {
        $parent_id = $this->parent;
        $checkRoute = $this;
        $route_ids = [];
        while (!empty($parent_id)) {
            $route_ids[] = $parent_id;
            $checkRoute = $checkRoute->parent_route;
            if (!empty($checkRoute)) {
                $parent_id = $checkRoute->parent;
            }
        }
        return $route_ids;
    }

    public function getLocation($location)
    {
        $loc = Location::where('id', $location)->first();
        return $loc->getLocation();
    }

    public function getNameAttribute(): string
    {
        return $this->from_location->name . ' - ' . $this->to_location->name;
    }

    public function getCodeAttribute(){
        return $this->from_location->code.'-'.$this->to_location->code;
    }

    public function getMidpointCountAttribute()
    {
        return abs($this->from_location->loc_id - $this->to_location->loc_id);
    }
}
