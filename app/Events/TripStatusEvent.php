<?php

namespace App\Events;
use Illuminate\Broadcasting\Channel;

use App\Models\Transport;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TripStatusEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     */
    public $trip;

    public function __construct(Transport $trip)
    {
        $this->trip = $trip;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): Channel
    {
        return new Channel('trip.'.$this->trip->id);
    }

    public function broadcastAs()
    {
        return 'trip.status';
    }

    public function broadcastWith()
    {
        return [
            'id' => $this->trip->id,
            'status' => $this->trip->status,
            'driver' => $this->trip->pilote->only('id', 'full_name'),
        ];
    }
}
