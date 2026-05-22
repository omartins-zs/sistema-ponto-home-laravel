<aside id="sidebar" class="fixed top-0 left-0 z-40 w-64 h-screen transition-transform -translate-x-full lg:translate-x-0 bg-white border-r border-gray-200 dark:bg-gray-900 dark:border-gray-800">
    <div class="flex items-center justify-between px-4 h-16 border-b border-gray-200 dark:border-gray-800">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-2 font-semibold text-gray-900 dark:text-white">
            <x-heroicon-o-clock class="w-6 h-6 text-primary-600" />
            <span>Ponto Home</span>
        </a>
    </div>
    <nav class="p-4 space-y-1">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-primary-50 text-primary-700 dark:bg-gray-800 dark:text-primary-400' : 'text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-800' }}">
            <x-heroicon-o-home class="w-5 h-5" />
            Marcação
        </a>
        @can('report.viewAny')
            <a href="{{ route('reports.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('reports.*') ? 'bg-primary-50 text-primary-700 dark:bg-gray-800 dark:text-primary-400' : 'text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-800' }}">
                <x-lucide-file-bar-chart class="w-5 h-5" />
                Relatórios
            </a>
        @endcan
        @can('viewTeam', App\Models\PointRecord::class)
            <a href="{{ route('team.today') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('team.*') ? 'bg-primary-50 text-primary-700 dark:bg-gray-800 dark:text-primary-400' : 'text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-800' }}">
                <x-lucide-users class="w-5 h-5" />
                Equipe hoje
            </a>
        @endcan
        <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('profile.*') ? 'bg-primary-50 text-primary-700 dark:bg-gray-800 dark:text-primary-400' : 'text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-800' }}">
            <x-lucide-user class="w-5 h-5" />
            Meu Perfil
        </a>
    </nav>
</aside>
