<?php

namespace App\Events;

use Carbon\Carbon;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;
    private  $message;
    private  $timestamp;
    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($message, $timestamp)
    {
        $this->message = $message;
        $this->timestamp = Carbon::parse($timestamp)->format("d M, Y h:m:s");
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return \Illuminate\Broadcasting\Channel|array
     */
    public function broadcastOn()
    {
        return new PrivateChannel('broadcast-message');
    }

    public function broadcastAs(): string
    {
        return 'chat-message';
    }

    public function broadcastWith(): array
    {
        return ['chat' => $this->message, 'timestamp' => $this->timestamp];
    }
}
