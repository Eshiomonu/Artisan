<?php

namespace App\Models\Mobile;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ChatParticipants extends Model
{
    use HasFactory;

    protected $fillable = ["user_id", "chat_id", "chat_identity", "identity", "other_user_id"];
    protected $table = "chat_participants";
    protected $guarded = ["id"];

    public function user(): BelongsTo
    {

        return $this->belongsTo('App\Models\User', 'user_id', 'id');
    }
}
