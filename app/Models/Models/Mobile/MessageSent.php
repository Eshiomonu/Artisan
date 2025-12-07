<?php

namespace App\Models\Models\Mobile;

use App\Models\Mobile\Messages;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MessageSent extends Model
{
    use HasFactory;


    public $message; // the message model or array

    public function __construct(Messages $message)
    {
        $this->message = $message->load('user'); // load sender
    }

    public function broadcastOn()
    {
        return new PrivateChannel('conversations.' . $this->message->conversation_id);
    }

    public function broadcastWith()
    {
        return [
            'id' => $this->message->id,
            'conversation_id' => $this->message->conversation_id,
            'user' => [
                'id' => $this->message->user->id,
                'name' => $this->message->user->name,
                'avatar' => $this->message->user->avatar ?? null,
            ],
            'body' => $this->message->body,
            'attachment' => $this->message->attachment ? asset('storage/' . $this->message->attachment) : null,
            'type' => $this->message->type,
            'created_at' => $this->message->created_at->toDateTimeString(),
        ];
    }

}
