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

class BookingUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $book_detail_id;
    public $seat_id;
    public $status;
    public $order_id;
    public $order_code;
    public $last_status;
    public $created_by;
    public $start_time;
    public $end_time;
    public $seat_info;
    protected $booking_code;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(BusOrderDetail $bus_order_detail, $last_status = null)
    {
        $this->book_detail_id = $bus_order_detail->id;
        $this->seat_id = $bus_order_detail->seat_id;
        $this->status = $bus_order_detail->seat_status;
        $this->order_id = $bus_order_detail->bus_order_id;
        $this->order_code = $bus_order_detail->bus_order->code;
        $this->last_status = $last_status;
        $this->start_time = $bus_order_detail->time_to_start;
        $this->end_time = $bus_order_detail->time_to_end;
        $this->booking_code = $bus_order_detail->bus_order->booking_code;
        $this->created_by = $bus_order_detail->created_by;
        if (!empty($bus_order_detail->customer_book)) {
            $this->seat_info = [
                'customer_name' => $bus_order_detail->customer_book->customer->name,
                'customer_phone' => $bus_order_detail->customer_book->customer->phone,
                'note' => $bus_order_detail->note
            ];
        }
    }

    public function broadcastAs(): string
    {
        return 'booking.updated';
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
