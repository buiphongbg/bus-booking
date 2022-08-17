<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class LockBusOrder
 * @package App\Models
 * @property int $id
 * @property int $route_hour_id
 * @property int $bus_route_id
 * @property string $date_to_start
 * @property int $bus_type_id
 * @property int $bus_index
 */
class LockBusOrder extends Model
{
    use SoftDeletes;
    use HasFactory;

    protected $fillable = [
        'route_hour_id', 'bus_route_id', 'date_to_start', 'bus_type_id', 'bus_index'
    ];
}
