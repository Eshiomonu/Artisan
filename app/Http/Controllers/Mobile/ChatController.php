<?php

namespace App\Http\Controllers\Mobile;

use App\Http\Controllers\Mobile\Controller;
use App\Http\Requests\ChatRequest;
use App\Http\Requests\StoreChatRequest;
use App\Models\Mobile\Chat;
use App\Utils\Utils;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use PhpParser\Node\Expr\Array_;

class ChatController extends Controller
{


    public function index(ChatRequest $request, Utils $utils)
    {
        $data = $request->validated();
        if (!$request->user())
            return $utils->message("Error", "Unauthorized Access", 400);

        $isPrivate = 1;
        if ($request->has("is_private")) {
            $isPrivate = (int)$data["is_private"];
        }

        $chats = Chat::where('is_private', $isPrivate)
            ->hasParticipant(auth("sanctum")->user()->id)
            ->with('lastMessage.user', 'participants.user')
            ->latest('updated_at')
            ->get();

        return $utils->message("success", $chats, 200);

    }



    public function store(StoreChatRequest $request, Utils $utils)
    {

        $data = $this->prepareStoreData($request);
        if ($data['userId'] === $data["receiver_identity"]) {
            return $utils->message("error", "You can not create a chat with your own", 400);
        }

        $previousChat = $this->getPreviousChat($data["otherUserId"]);

        if ($previousChat === null) {
            $previousChat = Chat::create($data['data']);
            $previousChat->participant()->createMany([
                [
                    'user_id' => $data["userId"]
                ],
                [
                    'user_id' => $data["otherUserId"]
                ]
            ]);
            $previousChat->refresh()->load('lastMessage.user', 'participant.user');
        }

        return $utils->message("success", $previousChat, 200);
    }

    private function getPreviousChat(int $otherUserId): mixed
    {
        $userId = auth()->user()->id;

        return Chat::where('is_private', true)
            ->whereHas('participant', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->whereHas('participant', function ($query) use ($otherUserId) {
                $query->where('user_id', $otherUserId);
            })
            ->first(); // Execute the query and get the first result
    }

    private function prepareStoreData(StoreChatRequest $request, $data): array
    {
        $otherUserId = (int)$data["user_id"];
        unset($data['user_id']);
        $data["created_by"] = auth()->user()->id;

        return $chatInfo = [
            'otherUserId' => $otherUserId,
            'userId' => auth()->user()->id,
            'data' => $data
        ];
    }
}
