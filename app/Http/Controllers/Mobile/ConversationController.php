<?php

namespace App\Http\Controllers\Mobile;

use App\Http\Controllers\Controller;
use App\Models\Mobile\Conversation;
use Illuminate\Http\Request;

class ConversationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    // List conversations for current user with last message and partner info
    public function index(Request $request)
    {
        $user = $request->user();

        // load conversations with lastMessage and users (only basic fields)
        $conversations = $user->conversations()
            ->with(['lastMessage.user', 'users' => function($q) {
                $q->select('users.id','users.name','users.email','users.avatar');
            }])
            ->latest('conversations.updated_at')
            ->get();

        // transform to chat partner view
        $list = $conversations->map(function($conv) use ($user) {
            $partner = $conv->users->firstWhere('id', '!=', $user->id) ?? $conv->users->first();
            return [
                'conversation_id' => $conv->id,
                'title' => $conv->title,
                'partner' => $partner,
                'last_message' => $conv->lastMessage ? [
                    'body' => $conv->lastMessage->body,
                    'type' => $conv->lastMessage->type,
                    'created_at' => $conv->lastMessage->created_at,
                ] : null,
                'unread_count' => $conv->unreadCountFor($user->id),
                'updated_at' => $conv->updated_at,
            ];
        });

        return response()->json(['data' => $list]);
    }

    // create a new conversation (one-to-one or group)
    public function store(Request $request)
    {
        $request->validate([
            'user_ids' => 'required|array|min:1', // array of participant user ids (excluding current)
            'title' => 'nullable|string',
        ]);

        $user = $request->user();
        $participantIds = collect($request->input('user_ids'))->push($user->id)->unique()->values();

        // optional: check if a one-to-one conversation already exists (prevent duplication)
        if ($participantIds->count() == 2) {
            $existing = Conversation::whereHas('users', function($q) use ($participantIds) {
                $q->where('user_id', $participantIds[0]);
            })->whereHas('users', function($q) use ($participantIds) {
                $q->where('user_id', $participantIds[1]);
            })->first();

            if ($existing) {
                return response()->json(['data' => $existing], 200);
            }
        }

        $conversation = Conversation::create([
            'title' => $request->input('title'),
        ]);
        $conversation->users()->attach($participantIds->toArray());

        return response()->json(['data' => $conversation], 201);
    }

    // show messages for a conversation (pagination)
    public function show(Request $request, Conversation $conversation)
    {
        $user = $request->user();

        // authorize
        if (! $conversation->users()->where('user_id', $user->id)->exists()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $messages = $conversation->messages()->with('user')->latest()->paginate(30);

        return response()->json($messages);
    }
}
