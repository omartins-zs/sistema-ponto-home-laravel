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
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <style>
        .select2-container .select2-selection--single {
            height: 42px !important;
            padding: 5px 10px !important;
            border-radius: 0.5rem !important;
            border-color: #d1d5db !important;
            background-color: #f9fafb !important;
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 30px !important;
            font-size: 0.875rem !important;
            color: #111827 !important;
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 40px !important;
        }
        .select2-container .select2-selection--multiple {
            min-height: 42px !important;
            padding: 2px 5px !important;
            border-radius: 0.5rem !important;
            border-color: #d1d5db !important;
            background-color: #f9fafb !important;
        }
        .select2-container--default .select2-selection--multiple .select2-selection__choice {
            background-color: #e5e7eb !important;
            border: none !important;
            border-radius: 4px !important;
            padding: 2px 6px !important;
            color: #374151 !important;
            font-size: 0.875rem !important;
            margin-top: 6px !important;
        }
        /* Dark mode */
        .dark .select2-container .select2-selection--single,
        .dark .select2-container .select2-selection--multiple {
            background-color: #1f2937 !important;
            border-color: #4b5563 !important;
        }
        .dark .select2-container--default .select2-selection--single .select2-selection__rendered {
            color: #ffffff !important;
        }
        .dark .select2-container--default .select2-selection--multiple .select2-selection__choice {
            background-color: #4b5563 !important;
            color: #f3f4f6 !important;
        }
        .dark .select2-dropdown {
            background-color: #1f2937 !important;
            border-color: #4b5563 !important;
            color: #ffffff !important;
        }
        .dark .select2-container--default .select2-results__option[aria-selected=true] {
            background-color: #374151 !important;
        }
        .dark .select2-container--default .select2-results__option--highlighted[aria-selected] {
            background-color: #4f46e5 !important;
        }
        .dark .select2-search input {
            background-color: #374151 !important;
            color: #ffffff !important;
            border-color: #4b5563 !important;
        }
    </style>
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
