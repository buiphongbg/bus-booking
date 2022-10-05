<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $agent_id
 * @property int $list_bus_order_id
 * @property int $route_id
 * @property string $seat_id
 * @property string $reason
 * @property string $action
 * @property string $payment_method
 * @property float $price
 */
class AgentActionLog extends Model
{
    protected $fillable = [
        'agent_id', 'list_bus_order_id', 'route_id', 'seat_id', 'action', 'payment_method', 'price'
    ];
}
