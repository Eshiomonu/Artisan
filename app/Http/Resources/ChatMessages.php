<?php

namespace App\Http\Resources;

use App\Models\User;
use Illuminate\Http\Resources\Json\JsonResource;

class ChatMessages extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $user = User::where("id", $this->user_id)->first();
        return [
            "message"       => $this->message,
            "user_id"       => $user->identity,
            "status"       => $this->status,
            "chat_time"     => $this->created_at?->format('Y-m-d h:i A'),
            'attachments' => $this->attachments->map(function ($a) {
                return [
                    'id' => $a->id,
                    'url' => \Storage::disk($a->disk)->url($a->path),
                    'mime' => $a->mime,
                    'size' => $a->size,
                    'meta' => $a->meta,
                ];
            }),
        ];
    }
}
