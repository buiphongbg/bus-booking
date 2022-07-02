<?php

namespace App\Events;

use App\Models\XeOrderDetail;
use Carbon\Carbon;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class BookingAdded implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $book_detail_id;
    public $seat_id;
    public $status;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(XeOrderDetail $xe_order_detail)
    {
        $this->book_detail_id = $xe_order_detail->id;
        $this->seat_id = $xe_order_detail->seat_id;
        $this->status = $xe_order_detail->seat_status;
    }

    public function broadcastAs(): string
    {
        return 'booking.added';
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return \Illuminate\Broadcasting\Channel|array
     */
    public function broadcastOn()
    {
        return new PrivateChannel('booking');
    }
}
