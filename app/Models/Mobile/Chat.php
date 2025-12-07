<?php

namespace App\Models\Mobile;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Log;

class Chat extends Model
{
    use HasFactory;

    protected $fillable = ["created_by", "name", "is_private", "message_id", "identity"];

    public function participants(): HasMany
    {
        return $this->hasMany(ChatParticipants::class, 'chat_id');
    }

    public function chats(): BelongsTo
    {
        // return $this->belongsTo('Model', 'foreign_key', 'owner_key');
        return $this->belongsTo('App\Models\User', 'user_id');
    }


    public function messages(): HasMany
    {
        return $this->hasMany(ChatMessage::class, 'chat_id');
    }
    public function lastMessage(): HasOne
    {
        return $this->hasOne(ChatMessage::class, 'chat_id')->latest('updated_at');
    }

    public function scopeHasParticipant($query, int $UserId)
    {
        return $query->whereHas('participants', function ($query) use ($UserId) {
            $query->where('user_id', $UserId);
        });
    }
}
