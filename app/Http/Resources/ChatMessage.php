<?php

namespace App\Http\Resources;

use App\Models\User;
use Illuminate\Http\Resources\Json\JsonResource;

class ChatMessage extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $user = User::where("id", $this->chat->created_by)->firstOrFail();
        return [
            'message' => $this->message,
            'message_id' => $this->message_id,
            'chat_date' => $this->updated_at,
            'chat_identity' => optional($this->chat)->identity,
            'chat_id' => optional($this->chat)->id,
            'sender_identity' => optional($this->user)->identity,
            'full_name' => optional($this->user)->full_name
        ];

    }
}
