<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Laravel Bot Dashboard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(to right, #f0f4f8, #d9e2ec);
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 3rem auto;
            padding: 2rem;
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            text-align: center;
        }
        .pulse {
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(59,130,246, 0.4); }
            70% { box-shadow: 0 0 0 10px rgba(59,130,246, 0); }
            100% { box-shadow: 0 0 0 0 rgba(59,130,246, 0); }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Welcome to Laravel Bot Dashboard</h1>

        @auth
            <div class="pulse p-4 mt-4 bg-blue-100 rounded">
                <p>Hello, <strong>{{ auth()->user()->name }}</strong>! You're logged in.</p>
                <a href="{{ route('dashboard') }}" class="text-blue-600 underline">Go to Dashboard</a>
            </div>
        @else
            <p class="mt-4">Please <a href="{{ route('login') }}" class="text-blue-600 underline">log in</a> or <a href="{{ route('register') }}" class="text-blue-600 underline">register</a>.</p>
        @endauth
    </div>

    <script src="https://cdn.jsdelivr.net/npm/botman-web-widget@0/build/js/widget.js"></script>
   <script>
    var botmanWidget = {
        chatServer: '/botman',
        title: '🧠 Laravel Bot',
        introMessage: "✋ Hello, I'm your ambient dashboard companion.",
        placeholderText: "Type a message...",
        bubbleBackground: '#3B82F6',
        mainColor: '#1E40AF',
        aboutText: 'Made with Laravel + BotMan',
        desktopHeight: 400,
        desktopWidth: 350,
        mobileHeight: 300,
        mobileWidth: 280,
    };
</script>

</body>
</html>