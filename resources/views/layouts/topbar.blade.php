<header class="sticky top-0 z-30 bg-white/80 backdrop-blur border-b border-gray-200 dark:bg-gray-900/80 dark:border-gray-800">
    <div class="flex items-center justify-between gap-4 px-4 h-16 sm:px-6">
        <div class="flex items-center gap-3 min-w-0">
            <button data-drawer-target="sidebar" data-drawer-toggle="sidebar" class="lg:hidden shrink-0 p-2 text-gray-600 rounded-lg hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-800">
                <x-heroicon-o-bars-3 class="w-6 h-6" />
            </button>
            <div class="min-w-0 hidden sm:block">
                <h1 class="text-lg font-bold text-gray-900 truncate dark:text-white">Ponto Home Office</h1>
                <p class="text-xs text-gray-500 truncate">Marcação de jornada — Home Office</p>
            </div>
        </div>

        <div class="flex items-center gap-3 ms-auto shrink-0">
            @isset($daySummary)
                @php
                    $isTicking = $daySummary->startAt !== null
                        && $daySummary->endAt === null
                        && (empty($daySummary->pauses) || isset(end($daySummary->pauses)['end']));
                @endphp
                <span
                    x-data="{
                        time: '{{ $daySummary->workedTimeFormatted }}',
                        ticking: {{ $isTicking ? 'true' : 'false' }},
                        init() {
                            if (this.ticking) {
                                setInterval(() => {
                                    let parts = this.time.split(':');
                                    let h = parseInt(parts[0], 10);
                                    let m = parseInt(parts[1], 10);
                                    m++;
                                    if (m >= 60) { h++; m = 0; }
                                    this.time = h.toString().padStart(2, '0') + ':' + m.toString().padStart(2, '0');
                                }, 60000);
                            }
                        }
                    }"
                    class="hidden sm:inline-flex items-center gap-2 px-3 py-1 text-sm font-medium text-amber-800 bg-amber-100 rounded-full dark:bg-amber-900/40 dark:text-amber-200"
                >
                    <x-heroicon-o-clock class="w-4 h-4" x-bind:class="ticking ? 'animate-pulse' : ''" />
                    <span x-text="time">{{ $daySummary->workedTimeFormatted }}</span>
                </span>
            @endisset

            <button id="theme-toggle" type="button" class="p-2 text-gray-500 rounded-lg hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-800">
                <x-heroicon-o-moon class="w-5 h-5 hidden dark:block" />
                <x-heroicon-o-sun class="w-5 h-5 block dark:hidden" />
            </button>

            <div class="text-end hidden md:block">
                <p class="text-sm font-medium text-gray-900 dark:text-white">{{ auth()->user()->name }}</p>
                <p class="text-xs text-gray-500">{{ auth()->user()->getRoleNames()->join(', ') }}</p>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <x-ui.button type="submit" variant="ghost" size="sm">
                    <x-lucide-log-out class="w-4 h-4" />
                </x-ui.button>
            </form>
        </div>
    </div>
</header>

<script>
    document.getElementById('theme-toggle')?.addEventListener('click', () => {
        document.documentElement.classList.toggle('dark');
        localStorage.setItem('theme', document.documentElement.classList.contains('dark') ? 'dark' : 'light');
    });
    if (localStorage.getItem('theme') === 'dark' || (!localStorage.getItem('theme') && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        document.documentElement.classList.add('dark');
    }
</script>
