<?php

namespace App\Http\Controllers\Mobile;

use App\Helpers\CommonHelpers;
use App\Http\Controllers\Mobile\Controller;
use App\Http\Requests\ChatRequest;
use App\Http\Requests\StoreChatRequest;
use App\Http\Resources\ChatResource;
use App\Models\Mobile\Chat;
use App\Models\User;
use App\Utils\Utils;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use PhpParser\Node\Expr\Array_;

class ChatConroller extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/v1/chat",
     *     summary="Get list of users",
     *     description="Returns all users",
     *     tags={"Chat"},
     *      security={{"sanctum": {}}},
     *     @OA\Response(
     *         response=401,
     *         description="Unauthorized"
     *     )
     * )
     */

    public function index(ChatRequest $request, Utils $utils)
    {
        $data = $request->validated();

        if (!$request->user())
            return $utils->message("Error", "Unauthorized Access", 400);

        $auth_id =  auth('sanctum')->user()->id;

        $isPrivate = 1;
        if($request->has("is_private")){
            $isPrivate = (int) $data["is_private"];
        }

         $chats = Chat::where('is_private', $isPrivate)
                     ->with([
                         'lastMessage.user',
                         'participants.user'
                     ])
                     ->withCount([
                         'messages as unread_count' => function ($query) use ($auth_id) {
                             $query->where('user_id', "!=", $auth_id)
                                 ->where('status', '!=', 'Seen');
                         }
                     ])
                     ->latest('updated_at')
                     ->get();

        $chats = ChatResource::collection($chats);

        return $utils->message("Success", $chats, 200);

    }


    /**
     * @OA\Post(
     *     path="/api/v1/chat/create",
     *     summary="Create a new chat",
     *     tags={"Chat"},
     *     security={{"sanctum": {}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 type="object",
     *                 required={"receiver_identity"},
     *                 @OA\Property(
     *                     property="receiver_identity",
     *                     description="Participant's Identity",
     *                     type="string",
     *                     example="30621666369185341666369185613075"
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Participant created successfully",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation errors",
     *         @OA\JsonContent()
     *     )
     * )
     */
    public function store(StoreChatRequest $request, Utils $utils)
    {

        if (!$request->user())
            return $utils->message("Error", "Unauthorized Access", 400);

        $auth_id =  auth('sanctum')->user()->id;

         $data = $this->prepareStoreData($request->get("receiver_identity"), $auth_id);
        if ($auth_id === $data["otherUserId"]){
            return $utils->message("error", "You can not create a chat with your own", 400);
        }

       $previousChat = $this->getPreviousChat($data["otherUserId"], $request, $utils);


        if($previousChat === null){

            $previousChat = Chat::create($data['data']);
            $previousChat->participants()->createMany([
                [
                    'user_id' => $data["userId"],
                    'chat_identity' => $previousChat->identity,
                    'identity' => CommonHelpers::generateCramp("user"),
                    'other_user_id' => $data["otherUserId"],
                ],
                [
                    'user_id' => $data["otherUserId"],
                    'chat_identity' => $previousChat->identity,
                    'identity' => CommonHelpers::generateCramp("user"),
                    'other_user_id' => $data["otherUserId"],
                ],
            ]);
            $previousChat->refresh()->load('lastMessage.user', 'participants.user');
        }
        return $utils->message("success", $previousChat, 200);
    }


    private function getPreviousChat(int $otherUserId, $request, $utils): mixed
    {
        if (!$request->user())
            return $utils->message("Error", "Unauthorized Access", 400);

        $userId =  auth('sanctum')->user()->id;

        return Chat::where('is_private', true)
                ->whereHas('participants', function ($query) use ($userId, $otherUserId) {
                    $query->where('user_id', $userId);
                    $query->where('other_user_id', $otherUserId);
                })
                ->first();
    }

    private function  prepareStoreData($receiver_identity, $auth_id)
    {

        $otherUserId =  User::where("identity", $receiver_identity)->first()->id;
        $data["created_by"] = $auth_id;
        $data["user_id"] = $auth_id;
        $data["identity"] = CommonHelpers::generateCramp("user");
        $data["other_user_id"] =  $otherUserId;


        return $chatInfo = [
            'otherUserId' => $otherUserId,
            'userId' => $auth_id,
            'data' => $data
        ];
    }

    /**
     * Display the specified resource.
     */
    public function show($id, Utils $utils)
    {
        $chat = Chat::select('id', 'is_private')
            ->with(['lastMessage.user', 'participants.user'])
            ->findOrFail($id);
        $chat = new ChatResource($chat);
        return $utils->message("Chat retrieved successfully", $chat, 200);
    }


}


