@props(['title' => 'Login'])
<!DOCTYPE html>
<html lang="pt-BR" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Login' }} — Ponto Home</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full font-sans antialiased bg-gradient-to-br from-primary-50 via-white to-blue-50 dark:from-gray-950 dark:via-gray-900 dark:to-gray-950">
    <div class="flex flex-col items-center justify-center min-h-screen px-4 py-10">
        <div class="mb-8 text-center">
            <x-brand-logo href="{{ route('login') }}" size="lg" :stacked="true" />
            <p class="mt-3 text-sm text-gray-600 dark:text-gray-400">Sistema de marcação — Home Office</p>
        </div>

        <div class="w-full max-w-md p-8 bg-white border border-gray-200 shadow-xl rounded-2xl dark:bg-gray-900 dark:border-gray-800">
            <x-ui.flash-messages />
            {{ $slot }}
        </div>

        <p class="mt-6 text-xs text-gray-500">© {{ date('Y') }} Ponto Home — Casa São André Luiz</p>
    </div>
</body>
</html>
