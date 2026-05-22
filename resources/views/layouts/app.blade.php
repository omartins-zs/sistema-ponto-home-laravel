<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? config('app.name') }} - Ponto Home</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-gray-50 font-sans antialiased dark:bg-gray-950">
    <div x-data="{ sidebarOpen: false }" class="min-h-full">
        @include('layouts.sidebar')

        <div class="lg:pl-64">
            @include('layouts.topbar')

            <main class="p-4 sm:p-6 lg:p-8">
                <x-ui.flash-messages />
                {{ $slot }}
            </main>
        </div>
    </div>
    @stack('scripts')
</body>
</html>
