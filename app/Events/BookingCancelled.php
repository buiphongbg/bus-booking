<?php

namespace App\Events;

use App\Models\BusOrderDetail;
use Carbon\Carbon;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class BookingCancelled implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $book_detail_id;
    public $seat_id;
    public $status;
    protected $booking_code;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(BusOrderDetail $bus_order_detail)
    {
        $this->book_detail_id = $bus_order_detail->id;
        $this->seat_id = $bus_order_detail->seat_id;
        $this->status = $bus_order_detail->seat_status;
        $this->booking_code = $bus_order_detail->bus_order->booking_code;
    }

    public function broadcastAs(): string
    {
        return 'booking.cancelled';
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return \Illuminate\Broadcasting\Channel|array
     */
    public function broadcastOn()
    {
        return new PrivateChannel('booking.' . $this->booking_code);
    }
}
