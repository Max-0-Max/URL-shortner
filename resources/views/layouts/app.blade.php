<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }} — URL Shortener</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-50 min-h-screen">
 
    {{-- Navigation --}}
    <nav class="bg-white border-b border-gray-200">
        <div class="max-w-5xl mx-auto px-4 py-3 flex items-center justify-between">
            <a href="/" class="text-blue-600 font-bold text-xl">⚡ ShortLink</a>
            <div class="flex gap-4 items-center">
                @auth
                    <a href="{{ route('dashboard') }}"
                       class="text-gray-600 hover:text-blue-600 text-sm">
                        Dashboard
                    </a>
                    <form method="POST" action="/logout" class="inline">
                        @csrf
                        <button class="text-gray-500 text-sm hover:text-red-500">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="/login"
                       class="text-gray-600 hover:text-blue-600 text-sm">Login</a>
                    <a href="/register"
                       class="bg-blue-600 text-white px-4 py-1.5 rounded-lg text-sm
                              hover:bg-blue-700">
                        Sign up
                    </a>
                @endauth
            </div>
        </div>
    </nav>
 
    <main class="max-w-5xl mx-auto px-4 py-8">
        @yield('content')
    </main>
 
</body>
</html>