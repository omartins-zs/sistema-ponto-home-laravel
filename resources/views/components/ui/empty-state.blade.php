@props(['message' => 'Nenhum registro encontrado.'])

<div class="flex flex-col items-center justify-center py-10 text-center text-gray-500 dark:text-gray-400">
    <x-lucide-inbox class="w-10 h-10 mb-3 opacity-60" />
    <p class="text-sm">{{ $message }}</p>
</div>
