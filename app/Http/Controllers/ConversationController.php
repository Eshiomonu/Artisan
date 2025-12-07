<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ConversationController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $conversations = $user->conversations()->with(['users' => function($query) use ($user) {
            $query->where('users.id', '!=', $user->id);
        }])->get();

        return response()->json($conversations);
    }

    public function messages(Conversation $conversation)
    {
        $this->authorize('view', $conversation);

        $messages = $conversation->messages()->with('user')->latest()->paginate(20);

        return response()->json($messages);
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id'
        ]);

        $user = auth()->user();
        $otherUser = User::find($request->user_id);

        // Check if conversation already exists
        $conversation = $user->conversations()->whereHas('users', function($query) use ($otherUser) {
            $query->where('users.id', $otherUser->id);
        })->first();

        if (!$conversation) {
            $conversation = Conversation::create();
            $conversation->users()->attach([$user->id, $otherUser->id]);
        }

        return response()->json($conversation->load('users'));
    }
}
