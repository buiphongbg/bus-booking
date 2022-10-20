<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;


/**
 * Class ListBusOrder
 * @package App\Models
 *
 * @property int $id
 * @property string $code
 * @property int $route_id
 * @property int $route_hour_id
 * @property int $bus_type_id
 * @property string $date_to_start
 * @property string $booking_code
 * @property array $booking_seats_info
 * @property string $start_time
 * @property string $bus_index
 * @property int $booked_seats
 * @property int $reserved_seats
 * @property int $sold_seats
 * @property int $remaining_seats
 * @property int $departure_time
 * @property Route $route
 * @property BusType $bus_type
 * @property BusAssign $bus_assign
 * @property BusOrderDetail[] $order_details
 * @property BusOrderDetail[] $available_order_details
 */
class ListBusOrder extends Model
{
    const STATUS_FINISH = 'finish';

    use HasFactory;

    protected $fillable = [
        'code', 'route_id', 'route_hour_id', 'bus_type_id', 'date_to_start', 'pos_midpoint', 'quantity',
        'created_by', 'status', 'booked_seats', 'reserved_seats'
    ];

    protected $appends = [
        'bus_index'
    ];

    public function route(): BelongsTo
    {
        return $this->belongsTo(Route::class);
    }

    public function routeHour(){
        return $this->belongsTo(RouteHour::class);
    }

    public function busType(){
        return $this->belongsTo(BusType::class);
    }

    public function bus_type(): BelongsTo
    {
        return $this->belongsTo(BusType::class);
    }

    public function order_details(): HasMany
    {
        return $this->hasMany(BusOrderDetail::class, 'bus_order_id');
    }

    public function bus_assign(): HasOne
    {
        return $this->hasOne(BusAssign::class, 'bus_order_id');
    }

    public function available_order_details(): HasMany
    {
        return $this->order_details()->where('seat_status', '<>', 'cancelled');
    }

    public function getBookingSeatsInfoAttribute()
    {
        return $this->order_details->keyBy('seat_id')->toArray();
    }

    public function getBookingCodeAttribute(): string
    {
        return Str::substr($this->code, 0, -2);
    }

    public function getBusIndexAttribute(): string
    {
        return Str::substr($this->code, -2, 2);
    }

    public function getStartTimeAttribute(): string
    {
        $time = Str::substr($this->code, -15, 10);
        if (is_numeric($time)) {
            return $time;
        }
        return 0;
    }

    public function getDepartureTimeAttribute(): float|int|string
    {
        [$hour, $minute, $second] = explode(':', $this->route->timer);
        $endTime = Carbon::createFromTimestamp($this->start_time)->addSeconds(((int)$hour * 60 + (int)$minute) * 60 + (int)$second);
        return $endTime->timestamp;
    }

    public function getSoldSeatsAttribute()
    {
        return $this->booked_seats + $this->reserved_seats;
    }

    public function getRemainingSeatsAttribute(): int
    {
        return $this->bus_type->seat_quantity - ($this->booked_seats + $this->reserved_seats);
    }
}
