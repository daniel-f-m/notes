<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-100 text-gray-900 antialiased">
    <nav class="bg-white border-b border-gray-200">
        <div class="max-w-4xl mx-auto px-4 py-3 flex items-center justify-between">
            <a href="{{ route('players.index') }}" class="font-semibold text-indigo-600">
                {{ config('app.name') }}
            </a>

            @auth
                <div class="flex items-center gap-4 text-sm">
                    <span class="text-gray-600">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-gray-500 hover:text-gray-800">
                            Cerrar sesión
                        </button>
                    </form>
                </div>
            @endauth
        </div>
    </nav>

    <main class="max-w-4xl mx-auto px-4 py-8">
        {{ $slot }}
    </main>
</body>
</html>
