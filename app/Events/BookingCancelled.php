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

    public int $book_detail_id;
    public string $seat_id;
    public string $status;
    public int $order_id;
    public $last_status;
    public ?string $reason;
    public int $created_by;
    public int $customer_book_id;
    protected string $booking_code;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(BusOrderDetail $bus_order_detail, $last_status, string $reason = null)
    {
        $this->book_detail_id = $bus_order_detail->id;
        $this->seat_id = $bus_order_detail->seat_id;
        $this->status = $bus_order_detail->seat_status;
        $this->order_id = $bus_order_detail->bus_order_id;
        $this->last_status = $last_status;
        $this->reason = $reason;
        $this->created_by = $bus_order_detail->created_by;
        $this->booking_code = $bus_order_detail->bus_order->booking_code;
        $this->customer_book_id = $bus_order_detail->customer_book_id;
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
        return new Channel('booking.' . $this->booking_code);
    }
}
