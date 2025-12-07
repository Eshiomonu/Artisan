<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat UI</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f1f1;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .chat-container {
            width: 400px;
            height: 600px;
            background: #fff;
            display: flex;
            flex-direction: column;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }

        .chat-header {
            background: #4f46e5;
            color: #fff;
            padding: 15px;
            text-align: center;
            font-size: 18px;
            font-weight: bold;
        }

        .chat-messages {
            flex: 1;
            padding: 15px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
        }

        .message {
            margin-bottom: 15px;
            max-width: 70%;
            padding: 10px 14px;
            border-radius: 18px;
            font-size: 14px;
            line-height: 1.4;
            position: relative;
        }

        .message.sent {
            background: #4f46e5;
            color: #fff;
            align-self: flex-end;
            border-bottom-right-radius: 5px;
        }

        .message.received {
            background: #e5e7eb;
            color: #111;
            align-self: flex-start;
            border-bottom-left-radius: 5px;
        }

        .timestamp {
            font-size: 11px;
            color: #888;
            margin-top: 5px;
            text-align: right;
        }

        .chat-input {
            display: flex;
            border-top: 1px solid #ddd;
            background: #fafafa;
        }

        .chat-input input {
            flex: 1;
            border: none;
            padding: 15px;
            font-size: 14px;
            outline: none;
        }

        .chat-input button {
            background: #4f46e5;
            border: none;
            color: #fff;
            padding: 0 20px;
            cursor: pointer;
            font-size: 16px;
        }

        .chat-input button:hover {
            background: #4338ca;
        }

    </style>
</head>
<body>
<div class="chat-container">
    <div class="chat-header">
        Chat Room
    </div>

    <div class="chat-messages" id="chatMessages">
        <div class="message received">
            Hello! How are you?
            <div class="timestamp">10:15 am</div>
        </div>
        <div class="message sent">
            I'm good, thanks! You?
            <div class="timestamp">10:16 am</div>
        </div>
    </div>

    <div class="chat-input">
        <input type="text" id="messageInput" placeholder="Type a message...">
        <button onclick="sendMessage()">Send</button>
    </div>
</div>
<script src="{{asset('assets/js/jquery.min.js')}}"></script>
<script src="{{ mix('js/app.js') }}"></script>

<script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
<script>
    const token = localStorage.getItem("auth_token");

    const chatIdentity = "{{ $chatIdentity }}"
    console.log("chat id is private-", chatIdentity)
    console.log("token ",  localStorage.getItem("auth_token"))
    // Listen for incoming messages
    console.log("echo is ", window.Echo)

    const channel = window.Echo.connector.pusher.channel(`private-chat.${chatIdentity}`);

    if (channel) {
        channel.bind_global((eventName, data) => {
            console.log("📡 Raw Pusher Event:", eventName, data);
        });
    } else {
        console.log("⚠️ Channel not found in pusher.channels");
    }
    console.log("Channtle", window.Echo.connector.channels);

    console.log("PUsher channels", window.Echo.connector.pusher.channels);


    Echo.private(`chat.${chatIdentity}`)
        .subscribed(() => {
            console.log("✅ Subscribed to chat channel:", `chat.${chatIdentity}`);
        })
        .listenToAll((event, name) => {
            console.log("event", event)
        })
        .listen(".message.sent", (e) => {
            console.log("📩 Dot Event:", e);
        })
        .error((error) => {
            console.error("❌ Subscription error:", error);
        });

    // window.Echo.private(`chat.${chatIdentity}`)
    //     .subscribed(() => {
    //         console.log("✅ Subscribed to chat channel:", `chat.${chatIdentity}`);
    //     })
    //     .listenToAll((event, name) => {
    //         console.log("event", event)
    //     })
    //     .listen(".message.sent", (e) => {
    //         console.log("📩 Dot Event:", e);
    //     })
    //     .error((error) => {
    //         console.error("❌ Subscription error:", error);
    //     });

    // Listen for incoming messages", e));
    window.Echo.private(`chat.${chatIdentity}`)
        .listenToAll((event, data) => {
            console.log("📡 Incoming Event:", event, data);
        });




    // Listen for incoming messages
    window.Echo.private(`chat.${chatIdentity}`)
        .listen('.message.delivered', (e) => {
            console.log("✅ New Message Delivered: ", e.message);
            markedAsSeen(chatIdentity, e.message.message_id)

        });

    // Listen for incoming messages
    window.Echo.private(`chat.${chatIdentity}`)
        .listen('.message.seen', (e) => {
            console.log("✅ Message Seen: ", e.message);
        });

    $.ajax({
        url: "/api/v1/chat/private/messages",
        method: "GET",
        data: {
            chat_identity: "{{ $chatIdentity }}",
            page: 1
        },
        beforeSend: function(xhr) {
            let token = localStorage.getItem("auth_token");
            console.log("Sending token:", token);
            if (token) {
                xhr.setRequestHeader("Authorization", "Bearer " + token);
            }
        },
        success: function(res) {
            console.log("Success:", res);
        },
        error: function(err) {
            console.log("Error:", err);
        }
    });

    function markedAsSeen(chatIdentity, message_id) {
        console.log("marked as seen called")
        $.ajax({
            url: `/api/v1/chat/marked-as-seen`, // Your Laravel API endpoint
            method: "POST",
            data: {
                chat_identity: "{{ $chatIdentity }}",
                message_id: message_id
            },
            headers: {
                "Authorization": `Bearer ${token}` // if using auth token
            },
            success: function(res) {
                $('#message').val(''); // Clear input
            },
            error: function(err) {
                alert("Failed to send message");
            }
        });
    }


    function messageDelivered(chatIdentity, message_id) {

        $.ajax({
            url: `/api/v1/chat/delivered`, // Your Laravel API endpoint
            method: "POST",
            data: {
                chat_identity: "{{ $chatIdentity }}",
                message_id: message_id
            },
            headers: {
                "Authorization": `Bearer ${token}` // if using auth token
            },
            success: function(res) {
                $('#message').val(''); // Clear input
            },
            error: function(err) {
                alert("Failed to send message");
            }
        });
    }


    function sendMessage() {
        let messageInput = document.getElementById('messageInput');
        let messageText = messageInput.value.trim();
        if (messageText === '') return;

        let chatMessages = document.getElementById('chatMessages');

        let message = document.createElement('div');
        message.classList.add('message', 'sent');
        message.innerHTML = `
                ${messageText}
                <div class="timestamp">${new Date().toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})}</div>
            `;

        chatMessages.appendChild(message);
        chatMessages.scrollTop = chatMessages.scrollHeight;

        messageInput.value = '';

        $.ajax({
            url: "/api/v1/chat/message/create", // Your Laravel API endpoint
            method: "POST",
            data: {
                chat_id: "{{ $chatIdentity }}",
                message: messageText.toString()
            },
            headers: {
                "Authorization": `Bearer ${token}` // if using auth token
            },
            success: function(res) {
                $('#message').val(''); // Clear input
            },
            error: function(err) {
                alert("Failed to send message");
            }
        });
    }


</script>
</body>
</html>
