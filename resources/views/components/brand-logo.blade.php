@props(['size' => 'md', 'showText' => true, 'stacked' => false])

@php
    $sizes = match ($size) {
        'sm' => ['img' => 'h-8 w-8', 'text' => 'text-base'],
        'lg' => ['img' => 'h-14 w-14', 'text' => 'text-xl'],
        default => ['img' => 'h-10 w-10', 'text' => 'text-lg'],
    };
@endphp

<a {{ $attributes->merge(['class' => 'inline-flex items-center gap-3 group' . ($stacked ? ' flex-col text-center' : '')]) }}>
    <img
        src="{{ asset('images/logo-ponto-home.svg') }}"
        alt="Ponto Home"
        class="{{ $sizes['img'] }} shrink-0 drop-shadow-sm"
    />
    @if ($showText)
        <span class="font-bold {{ $sizes['text'] }} text-gray-900 dark:text-white group-hover:text-primary-600 dark:group-hover:text-primary-400 transition-colors">
            Ponto Home
        </span>
    @endif
</a>
