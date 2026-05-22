<x-app-layout>
    <x-slot name="title">Equipe - Hoje</x-slot>

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Relatório do dia</h1>
        <p class="text-sm text-gray-500">Colaboradores por status de marcação.</p>
    </div>

    <div class="grid gap-6 md:grid-cols-3">
        <div class="p-4 bg-white border rounded-2xl dark:bg-gray-900 dark:border-gray-800">
            <h2 class="mb-3 text-sm font-semibold uppercase text-green-600">Início</h2>
            <ul class="space-y-2 text-sm">
                @forelse ($starts as $record)
                    <li class="p-2 rounded-lg bg-green-50 dark:bg-green-900/20">
                        {{ $record->employee_name }} <span class="text-gray-500">{{ $record->recorded_at->format('H:i') }}</span>
                    </li>
                @empty
                    <x-ui.empty-state message="Sem registros de início." />
                @endforelse
            </ul>
        </div>
        <div class="p-4 bg-white border rounded-2xl dark:bg-gray-900 dark:border-gray-800">
            <h2 class="mb-3 text-sm font-semibold uppercase text-blue-600">Pausas</h2>
            <ul class="space-y-2 text-sm">
                @forelse ($pauses as $record)
                    <li class="p-2 rounded-lg bg-blue-50 dark:bg-blue-900/20">
                        {{ $record->employee_name }} <span class="text-gray-500">{{ $record->recorded_at->format('H:i') }}</span>
                    </li>
                @empty
                    <x-ui.empty-state message="Sem pausas registradas." />
                @endforelse
            </ul>
        </div>
        <div class="p-4 bg-white border rounded-2xl dark:bg-gray-900 dark:border-gray-800">
            <h2 class="mb-3 text-sm font-semibold uppercase text-red-600">Término</h2>
            <ul class="space-y-2 text-sm">
                @forelse ($ends as $record)
                    <li class="p-2 rounded-lg bg-red-50 dark:bg-red-900/20">
                        {{ $record->employee_name }} <span class="text-gray-500">{{ $record->recorded_at->format('H:i') }}</span>
                    </li>
                @empty
                    <x-ui.empty-state message="Sem encerramentos." />
                @endforelse
            </ul>
        </div>
    </div>
</x-app-layout>
