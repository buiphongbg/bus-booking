<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $agent_id
 * @property int $route_id
 * @property string $seat_id
 * @property string $reason
 */
class AgentActionLog extends Model
{
    protected $fillable = [
        'agent_id', 'route_id', 'seat_id', 'action'
    ];
}
