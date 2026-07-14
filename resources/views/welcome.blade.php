<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-900 text-gray-100 min-h-screen flex flex-col">
    <div class="flex-1 flex flex-col">
        <header class="border-b border-gray-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
                <a href="/" class="text-lg font-semibold text-white">Учёт заявок</a>
                <nav class="flex items-center gap-4">
                    @auth
                        <a href="{{ auth()->user()->role === 'ROLE_ADMIN' ? route('requests.index') : route('client.index') }}"
                            class="px-4 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 text-sm font-medium transition">
                            В панель
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                            class="px-4 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 text-sm font-medium transition">
                            Войти
                        </a>
                    @endauth
                </nav>
            </div>
        </header>

        <main class="flex-1 flex items-center justify-center px-4">
            @auth
                <div class="text-center">
                    <a href="{{ auth()->user()->role === 'ROLE_ADMIN' ? route('requests.index') : route('client.index') }}"
                        class="inline-block px-8 py-4 bg-orange-600 text-white rounded-lg hover:bg-orange-700 text-lg font-medium transition">
                        В панель
                    </a>
                </div>
            @else
                <div class="text-center">
                    <h1 class="text-7xl font-bold text-white mb-8 tracking-widest">ELZVS</h1>
                    <a href="{{ route('login') }}"
                        class="inline-block px-8 py-4 bg-orange-600 text-white rounded-lg hover:bg-orange-700 text-lg font-medium transition shadow-lg shadow-orange-600/25">
                        Войти
                    </a>
                </div>
            @endauth
        </main>
    </div>

    <footer class="border-t border-gray-800 py-4 text-center text-sm text-gray-500">
        {{ config('app.name', 'Laravel') }} &mdash; v{{ app()->version() }}
    </footer>
</body>
</html>