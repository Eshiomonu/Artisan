<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ChatResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $otherParticipant = $this->participants
            ->where('user_id', '!=', auth()->id())
            ->first();

        return [
            "user_id"      => $this->lastMessage?->user?->identity,
            "created_by"   => $this->created_by,
            "chat_identity"   => $this->identity,
            "chat_date"    => $this->lastMessage?->created_at,
            "message"      => $this->lastMessage?->message,
            "message_id"   => $this->lastMessage?->message_id,
            "participants" => $this->participants->map(fn($p) => [
                'id'   => $p->other_user_id,
                'name' => $p->user?->full_name,
            ]),
            // get the other participant (excluding the logged in user)
            "user_identity" => $this->participants
                                ->where('id', '!=', auth()->id())
                                ->pluck('user.id')
                                ->first(),

            "name" => $this->participants
                        ->where('id', '!=', auth()->id())
                        ->pluck('user.full_name')
                        ->first(),
            ];

    }
}
