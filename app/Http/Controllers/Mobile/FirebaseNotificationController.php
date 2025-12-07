<?php

namespace App\Http\Controllers\Mobile;

use App\Http\Controllers\Mobile\Controller;
use Illuminate\Http\Request;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;
use Kreait\Firebase\Messaging;

class FirebaseNotificationController extends Controller
{

    protected $messaging;

    public function __construct(Messaging $messaging)
    {
        $this->messaging = $messaging;
    }

    public function sendPushNotification($deviceToken, $title, $message)
    {
        $message = CloudMessage::new()
            ->withTarget('token', $deviceToken)
            ->withNotification(Notification::create($title, $message));

        try {
            // Send the notification
            $this->messaging->send($message);

            return response()->json(['success' => true, 'message' => 'Notification sent!'], 200);
        } catch (\Exception $e) {
            // Handle error
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }
}
