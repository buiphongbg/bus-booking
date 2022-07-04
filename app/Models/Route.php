<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class Route
 * @package App\Models
 *
 * @property int $id
 * @property int $parent_id
 * @property int $from
 * @property int $to
 * @property Location $from_location
 * @property Location $to_location
 */
class Route extends Model
{
    use HasFactory;

    protected $fillable = ['from', 'to', 'parent'];

    public function from_location(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'from');
    }

    public function to_location(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'to');
    }

    public function getLocation($location){
        $loc = Location::where('id', $location)->first();
        return $loc->getLocation();
    }
}
