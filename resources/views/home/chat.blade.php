<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Laravel Chat</title>
    <style>
        .chat-container {
            display: flex;
            height: 100vh;
            font-family: Arial, sans-serif;
        }
        .conversation-list {
            width: 300px;
            border-right: 1px solid #ddd;
            overflow-y: auto;
        }
        .conversation-item {
            padding: 15px;
            border-bottom: 1px solid #eee;
            cursor: pointer;
        }
        .conversation-item:hover {
            background-color: #f5f5f5;
        }
        .conversation-item.active {
            background-color: #e0e0e0;
        }
        .chat-area {
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        .messages-container {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
        }
        .message {
            margin-bottom: 15px;
            padding: 10px 15px;
            border-radius: 18px;
            max-width: 70%;
        }
        .message.sent {
            background-color: #007bff;
            color: white;
            margin-left: auto;
            border-bottom-right-radius: 0;
        }
        .message.received {
            background-color: #e9ecef;
            margin-right: auto;
            border-bottom-left-radius: 0;
        }
        .message-input {
            padding: 15px;
            border-top: 1px solid #ddd;
            display: flex;
        }
        .message-input input {
            flex: 1;
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 20px;
            outline: none;
        }
        .message-input button {
            margin-left: 10px;
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 20px;
            cursor: pointer;
        }
        .typing-indicator {
            font-style: italic;
            color: #666;
            padding: 5px 15px;
        }
    </style>
</head>
<body>
<div class="chat-container">
    <div class="conversation-list" id="conversationList"></div>
    <div class="chat-area">
        <div class="messages-container" id="messagesContainer"></div>
        <div class="message-input">
            <input type="text" id="messageInput" placeholder="Type a message...">
            <button id="sendButton">Send</button>
        </div>
    </div>
</div>

<script src="https://js.pusher.com/7.0/pusher.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize variables
        let currentConversationId = null;
        const authToken = '{{ auth()->user()->createToken('chat-token')->plainTextToken }}';

        // Initialize Pusher
        const pusher = new Pusher('{{ env('PUSHER_APP_KEY') }}', {
            cluster: '{{ env('PUSHER_APP_CLUSTER') }}',
            authEndpoint: '/broadcasting/auth',
            auth: {
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Authorization': `Bearer ${authToken}`
                }
            }
        });

        // DOM Elements
        const conversationList = document.getElementById('conversationList');
        const messagesContainer = document.getElementById('messagesContainer');
        const messageInput = document.getElementById('messageInput');
        const sendButton = document.getElementById('sendButton');

        // Load conversations
        function loadConversations() {
            fetch('/api/conversations', {
                headers: {
                    'Authorization': `Bearer ${authToken}`,
                    'Accept': 'application/json'
                }
            })
                .then(response => response.json())
                .then(conversations => {
                    conversationList.innerHTML = '';
                    conversations.forEach(conversation => {
                        const conversationElement = document.createElement('div');
                        conversationElement.className = 'conversation-item';
                        conversationElement.textContent = getConversationTitle(conversation);
                        conversationElement.addEventListener('click', () => {
                            document.querySelectorAll('.conversation-item').forEach(item => {
                                item.classList.remove('active');
                            });
                            conversationElement.classList.add('active');
                            loadMessages(conversation.id);
                        });
                        conversationList.appendChild(conversationElement);
                    });
                });
        }

        // Get conversation title
        function getConversationTitle(conversation) {
            if (conversation.is_group && conversation.title) {
                return conversation.title;
            }
            return conversation.users.filter(user => user.id !== {{ auth()->id() }})
                .map(user => user.name)
                .join(', ');
        }

        // Load messages for a conversation
        function loadMessages(conversationId) {
            currentConversationId = conversationId;
            fetch(`/api/conversations/${conversationId}/messages`, {
                headers: {
                    'Authorization': `Bearer ${authToken}`,
                    'Accept': 'application/json'
                }
            })
                .then(response => response.json())
                .then(messages => {
                    messagesContainer.innerHTML = '';
                    messages.data.reverse().forEach(message => {
                        appendMessage(message);
                    });
                    messagesContainer.scrollTop = messagesContainer.scrollHeight;

                    // Subscribe to the conversation channel
                    subscribeToConversation(conversationId);
                });
        }

        // Append a message to the UI
        function appendMessage(message) {
            const messageElement = document.createElement('div');
            messageElement.className = `message ${message.user.id === {{ auth()->id() }} ? 'sent' : 'received'}`;
            messageElement.innerHTML = `
                    <strong>${message.user.name}</strong>
                    <p>${message.body}</p>
                    <small>${new Date(message.created_at).toLocaleTimeString()}</small>
                `;
            messagesContainer.appendChild(messageElement);
            messagesContainer.scrollTop = messagesContainer.scrollHeight;
        }

        // Subscribe to Pusher channel for a conversation
        function subscribeToConversation(conversationId) {
            // Unsubscribe from previous channel if exists
            if (window.currentChannel) {
                window.currentChannel.unbind('MessageSent');
            }

            // Subscribe to new channel
            window.currentChannel = pusher.subscribe(`private-conversation.${conversationId}`);

            // Listen for new messages
            window.currentChannel.bind('MessageSent', function(data) {
                appendMessage(data);
            });
        }

        // Send a message
        function sendMessage() {
            const message = messageInput.value.trim();
            if (message && currentConversationId) {
                fetch(`/api/conversations/${currentConversationId}/messages`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Authorization': `Bearer ${authToken}`,
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ message })
                })
                    .then(response => response.json())
                    .then(data => {
                        messageInput.value = '';
                    })
                    .catch(error => {
                        console.error('Error sending message:', error);
                    });
            }
        }

        // Event listeners
        sendButton.addEventListener('click', sendMessage);
        messageInput.addEventListener('keypress', function(e) {

                sendMessage();
        });

        // Initial load
        loadConversations();
    });
</script>
</body>
</html>
