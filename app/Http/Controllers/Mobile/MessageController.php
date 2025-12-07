<?php

namespace App\Http\Controllers\Mobile;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\MessageSent;
use App\Models\Mobile\Conversation;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    // Send message (text or image/file)
    public function store(Request $request, Conversation $conversation)
    {
        $user = $request->user();

        // verify membership
        if (! $conversation->users()->where('user_id', $user->id)->exists()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'body' => 'nullable|string',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,gif,webp,pdf,docx|max:10240',
        ]);

        $attachmentPath = null;
        $type = 'text';
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $attachmentPath = $file->store('messages', 'public'); // storage/app/public/messages/...
            $type = $this->determineTypeFromMime($file->getMimeType());
        }

        $message = Message::create([
            'conversation_id' => $conversation->id,
            'user_id' => $user->id,
            'body' => $request->input('body'),
            'attachment' => $attachmentPath,
            'type' => $type,
        ]);

        // update conversation updated_at (so listing sorts by recent)
        $conversation->touch();

        // broadcast event
//        broadcast(new MessageSent($message))->toOthers(); // toOthers avoids sending to the sender via broadcast driver

        return response()->json(['data' => $message->load('user')], 201);
    }

    protected function determineTypeFromMime($mime)
    {
        if (str_starts_with($mime, 'image/')) return 'image';
        if (str_starts_with($mime, 'application/pdf') || str_contains($mime, 'msword') || str_contains($mime, 'officedocument')) return 'file';
        return 'file';
    }

    // Mark all messages in conversation as read for this user (simplified)
    public function markRead(Request $request, Conversation $conversation)
    {
        $user = $request->user();

        if (! $conversation->users()->where('user_id', $user->id)->exists()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // This simple approach sets read_at for messages not sent by you
        $conversation->messages()
            ->where('user_id', '!=', $user->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return response()->json(['message' => 'Marked as read']);
    }
}
