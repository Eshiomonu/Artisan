<?php

namespace App\Models;

use App\Models\Mobile\Chat;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChatMessages extends Model
{
    use HasFactory;
    protected $table = 'chat_messages';
    protected $fillable = ['id'];

    protected $touches = ['chat'];
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'chat_id');
    }

    public function chat(): BelongsTo
    {
        return $this->belongsTo(Chat::class, 'chat_id');
    }
}
