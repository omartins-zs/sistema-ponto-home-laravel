<x-app-layout>
    <x-slot name="title">Marcação de Ponto</x-slot>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2 space-y-6">
            <div class="p-6 bg-white border border-gray-200 rounded-2xl shadow-sm dark:bg-gray-900 dark:border-gray-800">
                <h1 class="text-xl font-semibold text-gray-900 dark:text-white">Olá, {{ auth()->user()->name }}</h1>
                <p class="mt-1 text-sm text-gray-500">Registre sua jornada de trabalho home office.</p>

                <div class="grid grid-cols-1 gap-3 mt-6 sm:grid-cols-3">
                    <form method="POST" action="{{ route('ponto.store') }}">
                        @csrf
                        <input type="hidden" name="action" value="iniciar">
                        <x-ui.button type="submit" variant="success" class="w-full" :disabled="!$summary->canStart">
                            <x-heroicon-o-play class="w-5 h-5" /> Iniciar
                        </x-ui.button>
                    </form>
                    <form method="POST" action="{{ route('ponto.store') }}">
                        @csrf
                        <input type="hidden" name="action" value="pausa">
                        <x-ui.button type="submit" variant="secondary" class="w-full" :disabled="!$summary->canPause">
                            <x-heroicon-o-pause-circle class="w-5 h-5" /> Pausa
                        </x-ui.button>
                    </form>
                    <form method="POST" action="{{ route('ponto.store') }}">
                        @csrf
                        <input type="hidden" name="action" value="finalizar">
                        <x-ui.button type="submit" variant="danger" class="w-full" :disabled="!$summary->canEnd">
                            <x-heroicon-o-stop class="w-5 h-5" /> Encerrar
                        </x-ui.button>
                    </form>
                </div>
            </div>

            <div class="p-6 bg-white border border-gray-200 rounded-2xl shadow-sm dark:bg-gray-900 dark:border-gray-800">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Histórico de hoje</h2>
                @if ($history->isEmpty())
                    <x-ui.empty-state message="Nenhuma marcação registrada hoje." />
                @else
                    <div class="mt-4 overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-600 dark:text-gray-300">
                            <thead class="text-xs uppercase bg-gray-50 dark:bg-gray-800 text-gray-500">
                                <tr>
                                    <th class="px-4 py-3">Horário</th>
                                    <th class="px-4 py-3">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($history as $record)
                                    <tr class="border-b dark:border-gray-800">
                                        <td class="px-4 py-3">{{ $record->recorded_at->format('H:i:s') }}</td>
                                        <td class="px-4 py-3">
                                            <span class="px-2 py-1 text-xs font-medium rounded-full bg-gray-100 dark:bg-gray-800">
                                                {{ $record->status->label() }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        <div class="space-y-6">
            <div class="p-6 bg-white border border-gray-200 rounded-2xl shadow-sm dark:bg-gray-900 dark:border-gray-800">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Resumo do dia</h2>
                <dl class="mt-4 space-y-3 text-sm">
                    <div class="flex justify-between"><dt>Início</dt><dd>{{ $summary->startAt ? \Carbon\Carbon::parse($summary->startAt)->format('H:i') : '—' }}</dd></div>
                    <div class="flex justify-between"><dt>Término</dt><dd>{{ $summary->endAt ? \Carbon\Carbon::parse($summary->endAt)->format('H:i') : '—' }}</dd></div>
                    <div class="flex justify-between font-semibold text-primary-700 dark:text-primary-400"><dt>Trabalhado</dt><dd>{{ $summary->workedTimeFormatted }}</dd></div>
                </dl>
            </div>

            @can('viewTeam', App\Models\PointRecord::class)
                <div class="p-6 bg-white border border-gray-200 rounded-2xl shadow-sm dark:bg-gray-900 dark:border-gray-800" x-data="teamOnline()" x-init="load()">
                    <div class="flex items-center justify-between">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Equipe online</h2>
                        <a href="{{ route('team.today') }}" class="text-sm text-primary-600 hover:underline">Ver relatório do dia</a>
                    </div>
                    <div class="mt-4 space-y-4">
                        <div>
                            <p class="text-xs font-semibold uppercase text-green-600">Online</p>
                            <ul class="mt-2 space-y-1 text-sm" x-show="online.length">
                                <template x-for="name in online" :key="name"><li x-text="name"></li></template>
                            </ul>
                            <p class="text-sm text-gray-500" x-show="!online.length">Ninguém online.</p>
                        </div>
                        <div>
                            <p class="text-xs font-semibold uppercase text-amber-600">Em pausa</p>
                            <ul class="mt-2 space-y-1 text-sm" x-show="onPause.length">
                                <template x-for="name in onPause" :key="name"><li x-text="name"></li></template>
                            </ul>
                            <p class="text-sm text-gray-500" x-show="!onPause.length">Ninguém em pausa.</p>
                        </div>
                    </div>
                </div>
            @endcan
        </div>
    </div>

    @push('scripts')
    <script>
        function teamOnline() {
            return {
                online: [],
                onPause: [],
                async load() {
                    const response = await fetch('{{ route('team.online') }}');
                    const data = await response.json();
                    this.online = data.online ?? [];
                    this.onPause = data.on_pause ?? [];
                }
            }
        }
    </script>
    @endpush
</x-app-layout>
