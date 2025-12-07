<?php

namespace App\Http\Controllers\Mobile;

use App\Events\MarkedAsSeen;
use App\Events\MessageDelivered;
use App\Events\NewMessageSent;
use App\Helpers\CommonHelpers;
use App\Http\Controllers\Mobile\Controller;
use App\Http\Requests\ChatRequest;
use App\Http\Requests\GetMessageRequest;
use App\Http\Requests\StoreChatRequest;
use App\Http\Requests\StoreMessageRequest;
use App\Http\Resources\ChatMessages;
use App\Http\Resources\ChatParticipant;
use App\Models\ChatAttachments;
use App\Models\Mobile\Chat;
use App\Models\Mobile\ChatMessage;
use App\Models\Mobile\ChatParticipants;
use App\Models\Mobile\User;
use App\Notifications\MessageSent;
use App\Utils\Utils;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use function MongoDB\BSON\toJSON;

class ChatMessageController extends Controller
{


    /**
     * @OA\Get(
     *     path="/api/v1/chat/private/messages",
     *     summary="Get private chat messages",
     *     description="Retrieve messages for a specific private chat",
     *     operationId="getPrivateChatMessages",
     *     tags={"Chat"},
     *       security={{"sanctum": {}}},
     *
     *     @OA\Parameter(
     *         name="page",
     *         in="query",
     *         description="Page number for pagination",
     *         required=false,
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Parameter(
     *         name="chat_identity",
     *         in="query",
     *         description="Unique identifier of the chat",
     *         required=true,
     *         @OA\Schema(type="string", example="30621756305139701756305139343677")
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="List of messages retrieved successfully"
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Unauthorized"
     *     )
     * )
     */

    public function index(GetMessageRequest $request, Utils $utils)
    {
        $data = $request->validated();
        $chatId = $data['chat_identity'];
        $currentPage = $data['page'];
        $pageSize =  $data['page_ize'] ?? 20;
        $chat_id = Chat::where("identity", $chatId)->first()->id;
        $messages = ChatMessage::where('chat_id', $chat_id)
                    ->with(['user', 'attachments'])
                    ->latest('updated_at')
                    ->simplePaginate(
                        $pageSize,
                        ['*'],
                        'page',
                        $currentPage
                    );

        ChatMessages::collection($messages);
        return $utils->message("success", [
            'data' => ChatMessages::collection($messages),
            'pagination' => [
                'current_page' => $messages->currentPage(),
                'per_page'     => $messages->perPage(),
                'next_page'    => $messages->nextPageUrl(),
                'prev_page'    => $messages->previousPageUrl(),
            ]
        ], 200);
    }



    /**
     * @OA\Post(
     *     path="/api/v1/chat/delivered",
     *     summary="Message Delivered",
     *     tags={"Chat"},
     *      security={{"sanctum": {}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 type="object",
     *                 required={"message_id"},
     *                 @OA\Property(
     *                     property="message_id",
     *                     description="Message Identity",
     *                     type="string",
     *                     example="30621666369185341666369185613075"
     *                 ),
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response="201",
     *         description="Participant Created successfully",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response="422",
     *         description="Validation errors",
     *         @OA\JsonContent()
     *     )
     * )
     */
    public function messageDelivered(Request $request)
    {
        $message_id = $request->get("message_id");
        $chat_identity = $request->get("chat_identity");
        $chat = ChatMessage::where("message_id", $message_id)->first();
        $chat->status = "Delivered";
        $chat->update();
        $chatMessages = new \App\Http\Resources\ChatMessage($chat);
        broadcast(new MessageDelivered($chatMessages));
        $this->getChatAndUsersAfterBroadcast($chatMessages);
        return response()->json(['success' => true]);
    }


    /**
     * @OA\Post(
     *     path="/api/v1/chat/marked-as-seen",
     *     summary="Create Chat Message",
     *     tags={"Chat"},
     *      security={{"sanctum": {}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 type="object",
     *                 required={"message_id"},
     *                 @OA\Property(
     *                     property="message_id",
     *                     description="Message Identity",
     *                     type="string",
     *                     example="30621666369185341666369185613075"
     *                 ),
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response="201",
     *         description="Participant Created successfully",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response="422",
     *         description="Validation errors",
     *         @OA\JsonContent()
     *     )
     * )
     */
    public function markedAsSeen(Request $request)
    {
        $message_id = $request->get("message_id");
        $chat = ChatMessage::where("message_id", $message_id)->first();
        $chat->status = "Seen";
        $chat->update();
        $chatMessages = new \App\Http\Resources\ChatMessage($chat);
        broadcast(new MarkedAsSeen($chatMessages))->toOthers();
        $this->getChatAndUsersAfterBroadcast($chatMessages);
        return response()->json(['success' => true]);
    }

    /**
     * @OA\Post(
     *     path="/api/v1/chat/message/create",
     *     summary="Create Chat Message with optional images",
     *     tags={"Chat"},
     *     security={{"sanctum": {}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(
     *                 type="object",
     *                 required={"chat_id"},
     *                 @OA\Property(
     *                     property="chat_id",
     *                     description="Chat Identity",
     *                     type="string",
     *                     example="30621666369185341666369185613075"
     *                 ),
     *                 @OA\Property(
     *                     property="message",
     *                     description="Message text",
     *                     type="string",
     *                     example="Hi. My Name is Artisanoga"
     *                 ),
     *                 @OA\Property(
     *                     property="images[]",
     *                     description="Array of image files",
     *                     type="array",
     *                     @OA\Items(
     *                         type="string",
     *                         format="binary"
     *                     )
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Chat message created successfully",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="id", type="integer", example=1),
     *             @OA\Property(property="chat_id", type="string", example="30621666369185341666369185613075"),
     *             @OA\Property(property="message", type="string", example="Hi. My Name is Artisanoga"),
     *             @OA\Property(property="images", type="array", @OA\Items(type="string", example="https://example.com/uploads/image1.jpg"))
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation errors",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="errors", type="object")
     *         )
     *     )
     * )
     */

    public function store(StoreMessageRequest $request, Utils $utils)
    {

        $data = $request->validated();
        // Validate multiple files


        $userId =  auth("sanctum")->user()->id;
        $chatId = $data['chat_id'];
        $data["chat_identity"] = $chatId;
        $data['user_id'] = $userId;
        $data["message_id"] = CommonHelpers::generateCramp("post");
        $data["chat_id"] = Chat::where("identity", $data["chat_id"])->first()->id;
        $images = $request->file('images');
        $chatMessage =  ChatMessage::create($data);

        if ($request->hasFile('images')) {
            foreach ($images as $key => $chatImage) {
                $milliseconds = round(microtime(true) * 1000);
                $imageName = 'image_' . $milliseconds . '.' . $chatImage->extension();
                $chatImages =  $utils->UploadFile($imageName, $chatImage, "chat_images");

                ChatAttachments::create([
                   "message_id" => $chatMessage->id,
                   "disk" => "public",
                   "path" =>  $chatImages["filePath"],
                   "mime" =>  $chatImage->extension(),
                   "size" =>  $chatImage->getSize(),
                   "meta" => null,
                ]);
            }
        }


        $chatMessage->load('user');
        $chatMessages = new \App\Http\Resources\ChatMessage($chatMessage);
        $this->sendNewNotificationToOthers($chatMessages);
        return $utils->message("success", "Message has been sent successfully...", 200);
    }

    public function sendNewNotificationToOthers(\App\Http\Resources\ChatMessage $chatMessage)
    {
        broadcast(new NewMessageSent($chatMessage))->toOthers();
       return $this->getChatAndUsersAfterBroadcast($chatMessage);

    }

    public function getChatAndUsersAfterBroadcast(\App\Http\Resources\ChatMessage $chatMessage)
    {

        $chatMessageJson = json_decode($chatMessage->toJSON());
         $data = ChatParticipants::where("chat_id", $chatMessageJson->chat_id)->get();
         $otherUserId =  $data[0]->user_id;
            $otherUser = User::where('id',$otherUserId)->first();
//            $otherUser->sendNewMessageNotification([
//                'messageData'=>[
//                    'senderName'=>$user->username,
//                    'message'=>$chatMessage->message,
//                    'chatId'=>$chatMessage->chat_id
//                ]
//            ]);

        return $data;
    }
}
