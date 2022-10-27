<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $agent_id
 * @property int $list_bus_order_id
 * @property int $bus_order_detail_id
 * @property int $route_id
 * @property string $seat_id
 * @property string $reason
 * @property string $action
 * @property string $payment_method
 * @property float $price
 * @property string $report_price
 * @property ListBusOrder $bus_order
 * @property BusOrderDetail $bus_order_detail
 * @property Route $route
 */
class AgentActionLog extends Model
{
    protected $fillable = [
        'agent_id', 'list_bus_order_id', 'bus_order_detail_id', 'route_id', 'seat_id', 'action', 'payment_method', 'price'
    ];

    public function agent(): BelongsTo
    {
        return $this->belongsTo(Agent::class);
    }

    public function route(): BelongsTo
    {
        return $this->belongsTo(Route::class, 'route_id');
    }

    public function bus_order(): BelongsTo
    {
        return $this->belongsTo(ListBusOrder::class, 'list_bus_order_id');
    }

    public function bus_order_detail(): BelongsTo
    {
        return $this->belongsTo(BusOrderDetail::class);
    }

    public function getReportPriceAttribute(): string
    {
        if ($this->price == 0 && empty($this->payment_method)) {
            return 'Free';
        }
        return match ($this->action) {
            'cancel' => number_format(-1 * $this->price),
            default => number_format($this->price),
        };
    }
}
