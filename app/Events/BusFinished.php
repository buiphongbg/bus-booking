<?php

namespace App\Events;

use App\Models\BusAssign;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class BusFinished
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $busAssign;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(BusAssign $busAssign)
    {
        $this->busAssign = $busAssign;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return \Illuminate\Broadcasting\Channel|array
     */
    public function broadcastOn()
    {
        return new PrivateChannel('channel-name');
    }
}
