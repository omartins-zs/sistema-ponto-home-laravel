<x-app-layout>
    <x-slot name="title">Relatórios</x-slot>

    <div class="p-6 mb-6 bg-white border border-gray-200 rounded-2xl shadow-sm dark:bg-gray-900 dark:border-gray-800">
        <h1 class="text-xl font-semibold text-gray-900 dark:text-white">Relatório de marcações</h1>

        <form method="POST" action="{{ route('reports.index') }}" class="grid gap-4 mt-6 md:grid-cols-2 lg:grid-cols-4">
            @csrf
            <div>
                <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Data inicial</label>
                <input type="date" name="start_date" value="{{ $filters['start_date'] ?? now()->subDays(7)->toDateString() }}" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-800 dark:border-gray-600 dark:text-white">
            </div>
            <div>
                <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Data final</label>
                <input type="date" name="end_date" value="{{ $filters['end_date'] ?? now()->toDateString() }}" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-800 dark:border-gray-600 dark:text-white">
            </div>

            @if ($canFilter)
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Colaborador</label>
                    <select name="user_id" x-data x-init="$(function() { $($el).select2({width: '100%'}); })" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                        <option value="">Todos</option>
                        @foreach ($collaborators as $collaborator)
                            <option value="{{ $collaborator['id'] }}" @selected(($filters['user_id'] ?? null) == $collaborator['id'])>
                                ({{ $collaborator['employee_code'] }}) {{ $collaborator['name'] }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Departamentos</label>
                    <select name="department_ids[]" multiple x-data x-init="$(function() { $($el).select2({width: '100%'}); })" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                        @foreach ($departments as $department)
                            <option value="{{ $department['id'] }}" @selected(in_array($department['id'], $filters['department_ids'] ?? []))>
                                {{ $department['name'] }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @else
                <div class="md:col-span-2 flex items-end">
                    <p class="text-sm text-gray-500">Exibindo apenas suas marcações.</p>
                </div>
            @endif

            <div class="flex items-end">
                <x-ui.button type="submit" class="w-full">
                    <x-lucide-search class="w-4 h-4" /> Pesquisar
                </x-ui.button>
            </div>
        </form>
    </div>

    <div class="p-6 bg-white border border-gray-200 rounded-2xl shadow-sm dark:bg-gray-900 dark:border-gray-800">
        @if (empty($report))
            <x-ui.empty-state message="Nenhuma marcação encontrada para o período." />
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs uppercase bg-gray-50 dark:bg-gray-800 text-gray-500">
                        <tr>
                            <th class="px-4 py-3">Data</th>
                            <th class="px-4 py-3">Colaborador</th>
                            <th class="px-4 py-3">Início</th>
                            <th class="px-4 py-3">Pausas</th>
                            <th class="px-4 py-3">Finalizado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($report as $date => $collaborators)
                            @foreach ($collaborators as $name => $data)
                                <tr class="border-b dark:border-gray-800">
                                    <td class="px-4 py-3">{{ \Carbon\Carbon::parse($date)->format('d/m/Y') }}</td>
                                    <td class="px-4 py-3">{{ $name }}</td>
                                    <td class="px-4 py-3">{{ isset($data['start']) ? $data['start']->recorded_at->format('H:i:s') : '—' }}</td>
                                    <td class="px-4 py-3">
                                        @if (! empty($data['pauses']))
                                            @foreach ($data['pauses'] as $pause)
                                                <span class="inline-block px-2 py-1 mb-1 text-xs rounded bg-amber-100 dark:bg-amber-900/30">{{ $pause->recorded_at->format('H:i:s') }}</span>
                                            @endforeach
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">{{ isset($data['end']) ? $data['end']->recorded_at->format('H:i:s') : '—' }}</td>
                                </tr>
                            @endforeach
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-app-layout>
