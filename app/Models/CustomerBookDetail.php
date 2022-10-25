<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class CustomerBookDetail
 * @package App\Models
 * @property int $id
 * @property string $code
 * @property int $customer_id
 * @property int $list_bus_order_id
 * @property int $bus_route_id
 * @property int $route_id
 * @property string $payment_method
 * @property int $created_by
 * @property string $date_to_start
 * @property string $time_to_start
 * @property int $score
 * @property string $note
 * @property int $status
 * @property bool $is_owner
 * @property string $created_at
 * @property string $status_text
 * @property string $start_time
 * @property array $canceled_agents
 * @property array $canceled_seats
 * @property array $changed_seats
 * @property array $changed_agents
 * @property float $total_price
 * @property float $return_price
 * @property float $surcharge_price
 * @property ListBusOrder $bus_order
 * @property Customer $customer
 * @property BusOrderDetail[] $order_details
 * @property BusOrderDetail[] $available_order_details
 * @property Route $route
 * @property Route $bus_route
 * @property Agent $create_agent
 */
class CustomerBookDetail extends Model
{
    const STATUS_BOOKED = 1;
    const STATUS_CANCELLED = 2;
    const STATUS_PARTIALLY_CANCELLED = 3;
    const STATUS_CHANGED = 4;

    use HasFactory;

    protected $fillable = ['code', 'list_bus_order_id', 'route_id', 'customer_id', 'payment_method', 'time_to_start',
        'created_by', 'score', 'note', 'status', 'bus_route_id', 'date_to_start'];

    public function bus_order(): BelongsTo
    {
        return $this->belongsTo(ListBusOrder::class, 'list_bus_order_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function order_details(): HasMany
    {
        return $this->hasMany(BusOrderDetail::class, 'customer_book_id');
    }

    public function route(): BelongsTo
    {
        return $this->belongsTo(Route::class);
    }

    public function bus_route(): BelongsTo
    {
        return $this->belongsTo(Route::class, 'bus_route_id');
    }

    public function create_agent(): BelongsTo
    {
        return $this->belongsTo(Agent::class, 'created_by');
    }

    public function available_order_details(): HasMany
    {
        return $this->order_details()->where('seat_status', '<>', 'cancelled');
    }

    public function getIsOwnerAttribute(): bool
    {
        return $this->created_by == session('booking_agent_id');
    }

    public function getStatusTextAttribute(): string
    {
        switch ($this->status) {
            case self::STATUS_BOOKED:
                return 'Booked';
            case self::STATUS_CANCELLED:
                return 'Cancelled';
            case self::STATUS_PARTIALLY_CANCELLED:
                return 'Partially cancelled';
            case self::STATUS_CHANGED:
                return 'Changed';
        }
        return '';
    }

    public function getStartTimeAttribute(): string
    {
        return $this->date_to_start . ' ' . $this->time_to_start;
    }

    public function getBookingAgentsAttribute(): array
    {
        if (!empty($this->order_details)) {
            return array_unique($this->order_details->pluck('create_agent.name')->toArray());
        }
        return [];
    }

    public function getCanceledAgentsAttribute(): array
    {
        $canceledSeats = $this->order_details->where('seat_status', 'cancelled')->where('change_to_id', 0);
        if (!empty($canceledSeats) && $canceledSeats->count() > 0) {
            return array_unique($canceledSeats->pluck('canceled_agent.name')->toArray());
        }
        return [];
    }

    public function getCanceledSeatsAttribute(): array
    {
        $canceledSeats = $this->order_details->where('seat_status', 'cancelled')->where('change_to_id', 0);
        if (!empty($canceledSeats) && $canceledSeats->count() > 0) {
            return array_filter($canceledSeats->pluck('seat_id')->toArray());
        }
        return [];
    }

    public function getChangedSeatsAttribute(): array
    {
        $changedSeats = $this->order_details->where('seat_status', 'cancelled')->where('change_to_id', '>', 0);
        if (!empty($changedSeats) && $changedSeats->count() > 0) {
            return array_filter($changedSeats->pluck('seat_id')->toArray());
        }
        return [];
    }

    public function getChangedAgentsAttribute(): array
    {
        $changedSeats = $this->order_details->where('seat_status', 'cancelled')->where('change_to_id', '>', 0);
        if (!empty($changedSeats) && $changedSeats->count() > 0) {
            return array_unique($changedSeats->pluck('canceled_agent.name')->toArray());
        }
        return [];
    }

    public function getTotalPriceAttribute()
    {
        return $this->order_details->sum(function ($order_detail) {
            return match ($order_detail->seat_status) {
                'complete' => empty($order_detail->change_price_from) ? $order_detail->price : 0,
                'cancelled' =>
                    empty($order_detail->change_to_id) ? $order_detail->price - $order_detail->rollback_price : 0,
                default => 0,
            };
        });
    }

    public function getReturnPriceAttribute(): float
    {
        return $this->order_details->sum(
            fn($order_detail) => $order_detail->seat_status === 'cancelled' && empty($order_detail->change_to_id)
                ? (max($order_detail->rollback_price, 0)) : 0
        );
    }

    public function getSurchargePriceAttribute(): float|int
    {
        return -1 * $this->order_details->sum(
            fn($order_detail) => $order_detail->seat_status === 'cancelled' && empty($order_detail->change_to_id)
                ? (min($order_detail->rollback_price, 0)) : 0
        );
    }
}
