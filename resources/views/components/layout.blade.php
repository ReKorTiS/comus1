<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <script src="{{ asset('public/tailwindcss.js') }}"></script>
</head>
<body class="flex flex-col h-screen">
    <header class="bg-gray-900 text-gray-50 py-2">
        <div class="container mx-auto flex justify-between items-center">
            <a href="{{ route('home') }}" class="flex font-bold">
                <span class="text-orange-400">Comus</span>
                <span class="text-yellow-400">Blog</span>
            </a>
            <nav>
                <a href="{{ route('register') }}">Register</a>
                <a href="{{ route('login') }}">Login</a>
            </nav>
        </div>
    </header>
    <main class="flex-grow">
        {{ $slot }}
    </main>
    <footer class="bg-gray-900 text-gray-50 py-2 text-center">
        <div class="container mx-auto text-orange-400">
            &copy 
        @php
            echo date('Y')
        @endphp
        </div>
    </footer>
</body>
</html>
