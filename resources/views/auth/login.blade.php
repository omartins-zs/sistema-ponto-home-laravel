<x-guest-layout>
    <x-slot name="title">Entrar</x-slot>

    <h2 class="mb-6 text-xl font-semibold text-center text-gray-900 dark:text-white">Acesse sua conta</h2>

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <label for="email" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">E-mail</label>
            <input id="email" type="email" name="email" value="{{ old('email', 'colab@ponto.test') }}" required autofocus
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-800 dark:border-gray-600 dark:text-white"
                placeholder="seu@email.com">
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <label for="password" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Senha</label>
            <input id="password" type="password" name="password" required
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-800 dark:border-gray-600 dark:text-white"
                placeholder="••••••••">
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between">
            <label class="inline-flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400">
                <input type="checkbox" name="remember" class="rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                Lembrar-me
            </label>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-sm text-primary-600 hover:underline">Esqueceu a senha?</a>
            @endif
        </div>

        <x-ui.button type="submit" class="w-full">
            <x-lucide-log-in class="w-5 h-5" />
            Entrar
        </x-ui.button>
    </form>

    <div class="p-4 mt-6 text-xs rounded-lg bg-gray-50 dark:bg-gray-800 text-gray-600 dark:text-gray-400">
        <p class="font-semibold text-gray-800 dark:text-gray-200 mb-2">Usuários de teste (senha: password)</p>
        <ul class="space-y-1">
            <li><strong>colab@ponto.test</strong> — Colaborador</li>
            <li><strong>gestor@ponto.test</strong> — Gestor</li>
            <li><strong>rh@ponto.test</strong> — RH</li>
            <li><strong>admin@ponto.test</strong> — Admin</li>
        </ul>
    </div>
</x-guest-layout>
