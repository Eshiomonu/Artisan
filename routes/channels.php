<?php

use Illuminate\Support\Facades\Broadcast;

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
|
| Here you may register all of the event broadcasting channels that your
| application supports. The given channel authorization callbacks are
| used to check if an authenticated user can listen to the channel.
|
*/


Broadcast::channel('chat.{identity}', function ($user, $identity) {

    $chat = \App\Models\Mobile\Chat::where('identity', $identity)->first();
    \Log::info("User {$user->id} is trying to join chat.$identity");
    if (! $chat) {
        return false;
    }
    return \App\Models\Mobile\ChatParticipants::where('chat_id', $chat->id)
        ->where('user_id', $user->id)
        ->exists();
});

//Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
//    return (int) $user->id === (int) $id;
//});
