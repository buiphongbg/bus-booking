<?php

namespace App\Models;


use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Class BusOrderDetail
 * @package App\Models
 * @property int $id
 * @property int $bus_order_id
 * @property int $route_id
 * @property string $seat_id
 * @property string $seat_status
 * @property int $customer_book_id
 * @property float $price
 * @property float $original_price
 * @property float $rollback_price
 * @property int $created_by
 * @property bool $is_owner
 * @property string $time_to_start
 * @property string $time_to_end
 * @property string $route_start_time
 * @property int $start_location_id
 * @property string $note
 * @property int $last_updated_by
 * @property int $midpoint_count
 * @property int $change_to_id
 * @property int $last_booked_by
 * @property int $cancelled_by
 * @property string $last_booked_at
 * @property string $cancelled_at
 * @property int $change_price_to_id
 * @property string $status_text
 * @property bool $can_change
 * @property string $sold_by
 * @property string $short_status_text
 * @property string $last_action_time
 * @property string $report_price
 * @property Route $route
 * @property CustomerBookDetail $customer_book
 * @property ListBusOrder $bus_order
 * @property Location $start_location
 * @property Agent $create_agent
 * @property Agent $last_booked_agent
 * @property Agent $canceled_agent
 * @property Agent $collect_by_agent
 * @property BusOrderDetail $change_from
 * @property BusOrderDetail $change_price_to
 * @property BusOrderDetail $change_price_from
 */
class BusOrderDetail extends Model
{
    use HasFactory;

    const SEAT_STATUS_COMPLETE = 'complete';

    protected $fillable = [
        'bus_order_id', 'route_id', 'seat_id', 'midpoint_count', 'customer_book_id', 'time_to_start', 'time_to_end',
        'price', 'seat_status', 'created_by', 'start_location_id', 'change_to_id', 'original_price', 'note',
        'last_updated_by', 'last_booked_at', 'cancelled_at', 'cancelled_by', 'route_start_time', 'change_price_to_id',
        'rollback_price'
    ];

    protected $casts = [
        'price' => 'float',
        'rollback_price' => 'float',
        'original_price' => 'float'
    ];

    public function bus_order(): BelongsTo
    {
        return $this->belongsTo(ListBusOrder::class, 'bus_order_id');
    }

    public function customer_book(): BelongsTo
    {
        return $this->belongsTo(CustomerBookDetail::class, 'customer_book_id');
    }

    public function route(): BelongsTo
    {
        return $this->belongsTo(Route::class);
    }

    public function start_location(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'start_location_id');
    }

    public function change_from(): HasOne
    {
        return $this->hasOne(BusOrderDetail::class, 'change_to_id');
    }

    public function change_price_to(): BelongsTo
    {
        return $this->belongsTo(BusOrderDetail::class, 'change_price_to_id');
    }

    public function change_price_from(): BelongsTo
    {
        return $this->belongsTo(BusOrderDetail::class, 'id', 'change_price_to_id');
    }

    public function create_agent(): BelongsTo
    {
        return $this->belongsTo(Agent::class, 'created_by');
    }

    public function last_booked_agent(): BelongsTo
    {
        return $this->belongsTo(Agent::class, 'last_booked_by');
    }

    public function canceled_agent(): BelongsTo
    {
        return $this->belongsTo(Agent::class, 'cancelled_by');
    }

    public function canConfirm(): bool
    {
        return $this->seat_status == 'hold' && $this->is_owner;
    }

    public function canCancel(): bool
    {
        return $this->seat_status != 'complete' && $this->is_owner;
    }

    public function canConfirmPayment(): bool
    {
        return $this->seat_status != 'complete';
    }

    public function getIsOwnerAttribute(): bool
    {
        return $this->created_by == session('booking_agent_id');
    }

    public function getStatusTextAttribute(): string
    {
        return match ($this->seat_status) {
            'complete' => __('Booked'),
            'confirm' => __('Reserved'),
            default => $this->seat_status,
        };
    }

    public function getCanChangeAttribute(): bool
    {
        if (Carbon::now()->toDateTimeString() >= $this->bus_order->date_to_start . ' ' . $this->time_to_start) {
            return false;
        }
        return true;
    }

    public function getSoldByAttribute(): string
    {
        if (empty($this->last_booked_by)) {
            return $this->create_agent->name;
        } else {
            return $this->last_booked_agent->name . ' -> ' . $this->create_agent->name;
        }
    }

    public function getShortStatusTextAttribute(): string
    {
        switch ($this->seat_status) {
            case 'complete':
                return 'B';
            case 'confirm':
                return 'R';
        }
        return '';
    }

    public function getByAgentAttribute(): Agent
    {
        return match ($this->seat_status) {
            'cancelled' => $this->canceled_agent,
            default => $this->create_agent,
        };
    }

    public function getCollectByAgentAttribute(): ?Agent
    {
        switch ($this->seat_status) {
            case 'cancelled':
                if (!empty($this->change_price_to_id)) {
                    return $this->create_agent;
                } else {
                    return $this->canceled_agent;
                }
            default:
                if (!empty($this->change_price_from)) {
                    return null;
                }
                return $this->create_agent;
        }
    }

    public function getLastActionTimeAttribute(): string
    {
        return match ($this->seat_status) {
            'cancelled' => $this->cancelled_at ?? $this->update_at,
            default => $this->last_booked_at ?? $this->created_at,
        };
    }

    public function getReportPriceAttribute(): string
    {
        if ($this->price == 0) {
            return 'Free';
        }
        switch ($this->seat_status) {
            case 'cancelled':
                return '-' . number_format($this->price);
            default:
                if (!empty($this->change_from)) {
                    return number_format($this->price - $this->change_from->price);
                }
                return number_format($this->price);
        }
    }
}
