<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ChatParticipant extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            "created_by" => $this->created_by,
            "chat_identity" => $this->identity,
            "date_created" => $this->created_at,
            "unread_count" => $this->unread_count,
            "last_message" => $this->lastMessage?->message,
            "name" => $this->participants
                ->where('other_user_id', '!=', auth()->id())
                ->pluck('user.full_name')
                ->first(),
            "receiver_identity" => $this->participants
                ->where('other_user_id', '!=', auth()->id())
                ->pluck('user.identity')
                ->first(),
        ];
    }
}
