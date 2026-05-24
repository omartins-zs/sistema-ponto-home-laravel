<x-app-layout>
    <x-slot name="title">Marcação de Ponto</x-slot>

    <div class="grid gap-6 lg:grid-cols-3" @can('viewTeam', App\Models\PointRecord::class) x-data="teamOnline()" x-init="load()" @endcan>
        <div class="lg:col-span-2 space-y-6">
            <div class="p-6 bg-white border border-gray-200 rounded-2xl shadow-sm dark:bg-gray-900 dark:border-gray-800">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-xl font-semibold text-gray-900 dark:text-white">Olá, {{ auth()->user()->name }}</h1>
                        <p class="mt-1 text-sm text-gray-500">Registre sua jornada de trabalho home office.</p>
                    </div>
                    @can('viewTeam', App\Models\PointRecord::class)
                        <x-ui.button variant="secondary" x-data="" x-on:click.prevent="$dispatch('open-modal', 'funcionarios-online')">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                            Funcionários Online
                        </x-ui.button>
                    @endcan
                </div>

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
                            <x-lucide-square class="w-5 h-5" /> Encerrar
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
                <div class="p-6 bg-white border border-gray-200 rounded-2xl shadow-sm dark:bg-gray-900 dark:border-gray-800">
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

    @can('viewTeam', App\Models\PointRecord::class)
        <x-modal name="funcionarios-online" focusable>
            <div class="p-6">
                <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100 flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                    Funcionários Online — Hoje
                </h2>
                
                <div class="mt-6">
                    <div x-show="online.length === 0 && onPause.length === 0" class="text-center text-gray-500 py-4">
                        Nenhum funcionário online no momento.
                    </div>
                    
                    <table x-show="online.length > 0 || onPause.length > 0" class="w-full text-sm text-left text-gray-600 dark:text-gray-300 border border-gray-200 dark:border-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-800 text-gray-500 border-b border-gray-200 dark:border-gray-700">
                            <tr>
                                <th class="px-4 py-3 text-center text-green-600 font-semibold w-1/2 border-r border-gray-200 dark:border-gray-700">Online</th>
                                <th class="px-4 py-3 text-center text-amber-600 font-semibold w-1/2">Em pausa</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="i in Math.max(online.length, onPause.length)">
                                <tr class="border-b dark:border-gray-800 text-center">
                                    <td class="px-4 py-3 border-r border-gray-200 dark:border-gray-700" x-text="online[i - 1] || ''"></td>
                                    <td class="px-4 py-3" x-text="onPause[i - 1] || ''"></td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>

                <div class="mt-6 flex justify-end">
                    <x-ui.button variant="secondary" x-on:click="$dispatch('close')">
                        Fechar
                    </x-ui.button>
                </div>
            </div>
        </x-modal>
    @endcan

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
