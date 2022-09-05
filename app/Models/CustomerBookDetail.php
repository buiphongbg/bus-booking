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
 * @property int $route_id
 * @property string $payment_method
 * @property int $created_by
 * @property string $time_to_start
 * @property int $score
 * @property string $note
 * @property bool $is_owner
 * @property string $created_at
 * @property ListBusOrder $bus_order
 * @property Customer $customer
 * @property BusOrderDetail[] $order_details
 * @property BusOrderDetail[] $available_order_details
 */
class CustomerBookDetail extends Model
{
    use HasFactory;

    protected $fillable = ['code', 'list_bus_order_id', 'route_id', 'customer_id', 'payment_method', 'time_to_start',
        'created_by', 'score', 'note'];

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

    public function available_order_details()
    {
        return $this->order_details()->where('seat_status', '<>', 'cancelled');
    }

    public function getIsOwnerAttribute(): bool
    {
        return $this->created_by == session('booking_agent_id');
    }
}
