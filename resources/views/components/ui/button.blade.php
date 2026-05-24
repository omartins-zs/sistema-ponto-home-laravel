@props([
    'variant' => 'primary',
    'size' => 'md',
    'type' => 'button',
    'disabled' => false,
])

@php
    $classes = match ($variant) {
        'primary' => 'text-white bg-primary-700 hover:bg-primary-800 focus:ring-primary-300 dark:bg-primary-600 dark:hover:bg-primary-700',
        'secondary' => 'text-gray-900 bg-white border border-gray-200 hover:bg-gray-100 dark:bg-gray-800 dark:text-white dark:border-gray-600 dark:hover:bg-gray-700',
        'danger' => 'text-white bg-red-700 hover:bg-red-800',
        'success' => 'text-white bg-green-700 hover:bg-green-800',
        'ghost' => 'text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-800',
        default => 'text-white bg-primary-700 hover:bg-primary-800',
    };

    $sizes = match ($size) {
        'sm' => 'px-3 py-1.5 text-sm',
        'lg' => 'px-5 py-3 text-base',
        default => 'px-4 py-2 text-sm',
    };
@endphp

<button
    type="{{ $type }}"
    @disabled($disabled)
    {{ $attributes->merge(['class' => "inline-flex items-center justify-center gap-2 font-medium rounded-lg focus:ring-4 focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed disabled:pointer-events-none {$classes} {$sizes}"]) }}
>
    {{ $slot }}
</button>
