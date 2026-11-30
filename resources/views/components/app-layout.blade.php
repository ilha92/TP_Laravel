<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Cinéma') }}</title>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        {{-- Tailwind en CDN tant que Vite n'est pas compilé --}}
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4.1.11"></script>
    @endif
</head>
<body class="font-sans antialiased bg-gray-100 dark:bg-gray-900">
    <div class="min-h-screen">
        <nav class="bg-white dark:bg-gray-800 border-b border-gray-100 dark:border-gray-700">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center gap-8">
                <a href="{{ url('/') }}" class="font-bold text-gray-800 dark:text-gray-200">Cinéma</a>
                <a href="{{ route('films') }}" class="{{ request()->routeIs('film*') ? 'text-indigo-600 font-semibold' : 'text-gray-600 dark:text-gray-300' }}">Films</a>
                <a href="{{ route('genres') }}" class="{{ request()->routeIs('genre*') ? 'text-indigo-600 font-semibold' : 'text-gray-600 dark:text-gray-300' }}">Genres</a>
                <a href="{{ route('distributeurs') }}" class="{{ request()->routeIs('distributeur*') ? 'text-indigo-600 font-semibold' : 'text-gray-600 dark:text-gray-300' }}">Distributeurs</a>
                <a href="{{ route('seances') }}" class="{{ request()->routeIs('seance*') ? 'text-indigo-600 font-semibold' : 'text-gray-600 dark:text-gray-300' }}">Séances</a>
            </div>
        </nav>

        @isset($header)
            <header class="bg-white dark:bg-gray-800 shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endisset

        <main>
            {{ $slot }}
        </main>
    </div>
</body>
</html>
