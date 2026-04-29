<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <script src="{{ asset('public/tailwindcss.js') }}"></script>
</head>
<body class="flex flex-col h-screen bg-gray-50">
    @if(session()->has('error'))
        <div class="bg-red-500 text-gray-50 py-2 text-center">
            {{ session('error') }}
        </div>
    @endif
    @if(session()->has('ok'))
        <div class="bg-green-500 text-gray-50 py-2 text-center">
            {{ session('ok') }}
        </div>
    @endif

    <header class="bg-gray-900 text-gray-50 py-2">
        <div class="container mx-auto flex justify-between items-center">
            <a href="{{ route('home') }}" class="flex font-bold">
                <span class="text-orange-400">Comus</span>
                <span class="text-yellow-400">Blog</span>
            </a>
            <nav class="flex gap-x-4 items-center">
                @auth
                    @if(auth()->user()->is_admin)
                        <a href="{{ route('admin.dashboard.categories') }}" class="hover:text-orange-400">Dashboard</a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="hover:text-orange-400 cursor-pointer">Logout ({{ auth()->user()->name }})</button>
                    </form>
                @endauth
                @guest
                    <a href="{{ route('register') }}" class="hover:text-orange-400">Register</a>
                    <a href="{{ route('login') }}" class="hover:text-orange-400">Login</a>
                @endguest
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