<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat Participants</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: auto;
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }
        ul {
            list-style: none;
            padding: 0;
        }
        li {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
            transition: background 0.2s ease;
        }
        li:hover {
            background: #f9f9f9;
        }
        .info {
            display: flex;
            flex-direction: column;
        }
        .name {
            font-weight: bold;
            font-size: 15px;
            color: #222;
        }
        .role {
            font-size: 13px;
            color: #666;
        }
        .status {
            padding: 5px 10px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: bold;
        }
        .online {
            background: #dcfce7;
            color: #15803d;
        }
        .offline {
            background: #fee2e2;
            color: #b91c1c;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Chat Participants</h2>

    @if($user_participants->count() > 0)
        <ul>
            @foreach($user_participants as $chat)
                @foreach($chat->participants as $participant)
                    <li>

                        <a href="{{ url("chat/". $participant->chat_identity) }}" class="info">
                            <span class="name">{{ $participant->user->full_name }}</span>
                        </a>
                        {{-- <span class="status {{ $participant->user->status == 1 ? 'online' : 'offline' }}">
                             {{ $participant->user->status == 1 ? 'Online' : 'Offline' }}
                        </span> --}}
                    </li>
                @endforeach
            @endforeach
        </ul>
    @else
        <p style="text-align:center; color:#666;">No participants found.</p>
    @endif
</div>
</body>
</html>
