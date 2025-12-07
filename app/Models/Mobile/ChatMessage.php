<?php

namespace App\Models\Mobile;

use App\Models\ChatAttachments;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ChatMessage extends Model
{
    use HasFactory;

    protected $table = 'chat_messages';

    protected $fillable = ['chat_id', 'user_id', 'receiver_id', 'message', "message_id"];
    protected $touches = ['chat'];

    public function user(): BelongsTo
    {
        // return $this->belongsTo('Model', 'foreign_key', 'owner_key');
        return $this->belongsTo('App\Models\User', 'user_id', 'id');
    }

    public function chat(): BelongsTo
    {
        return $this->belongsTo(Chat::class, 'chat_id', 'id');
    }

    public function attachments(): HasMany {
        return $this->hasMany(ChatAttachments::class, "message_id", "id");
    }
}
