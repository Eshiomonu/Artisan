<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChatAttachments extends Model
{
    use HasFactory;

    protected $table = 'chat_attachment';
    protected $fillable = ['message_id','disk','path','mime','size','meta'];

    protected $casts = [
        'meta' => 'array',
    ];

    public function chatMessages(): BelongsTo {
        return $this->belongsTo(Message::class);
    }

    public function url(): string {
        return \Storage::disk($this->disk)->url($this->path);
    }
}
