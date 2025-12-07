<?php

namespace App\Models\Mobile;

use App\Models\Message;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Conversation extends Model
{
    use HasFactory;

    public function users()
    {
        return $this->belongsToMany(User::class);
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    // latest message relation for listing
    public function lastMessage()
    {
        return $this->hasOne(Message::class)->latestOfMany();
    }

    // unread messages count for a given user (messages not by $userId and read_at null)
    public function unreadCountFor($userId)
    {
        return $this->messages()
            ->where('user_id', '!=', $userId)
            ->whereNull('read_at')
            ->count();
    }
}
