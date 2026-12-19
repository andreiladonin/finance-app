<x-layout title="Вход - FinanceApp">
    <div class="min-h-[80vh] flex items-center justify-center py-6 sm:py-12 sm:px-6 lg:px-8">
        <div class="max-w-md w-full space-y-8">
            
            <!-- Заголовок -->
            <div class="text-center">
                <div class="mx-auto w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                    </svg>
                </div>
                <h2 class="text-3xl font-bold text-gray-900">Вход в аккаунт</h2>
                <p class="mt-2 text-sm text-gray-600">
                    Нет аккаунта? 
                    <a href="{{ route('register') }}" class="font-medium text-blue-600 hover:text-blue-500">Зарегистрироваться</a>
                </p>
            </div>

            <!-- Статус сессии (успешный выход, подтверждение почты и т.д.) -->
            <x-auth-session-status class="rounded-xl bg-green-50 p-4" role="status" :status="session('status')" />

            <!-- Форма входа -->
            <form method="POST" action="{{ route('login') }}" class="bg-white p-5 sm:p-8 rounded-2xl shadow-lg border border-gray-100 space-y-6">
                @csrf

                <!-- Логин (username) -->
                <div>
                    <x-input-label for="username" :value="__('Логин')" />
                    <x-text-input 
                        id="username" 
                        class="block mt-1 w-full" 
                        type="text" 
                        name="username" 
                        :value="old('username')" 
                        required 
                        autofocus 
                        autocomplete="username"
                        placeholder="ivan_ivanov"
                    />
                    <x-input-error :messages="$errors->get('username')" class="mt-2" />
                </div>

                <!-- Пароль -->
                <div>
                    <x-input-label for="password" :value="__('Пароль')" />
                    <x-text-input 
                        id="password" 
                        class="block mt-1 w-full"
                        type="password"
                        name="password"
                        required 
                        autocomplete="current-password"
                        placeholder="Введите пароль"
                    />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <!-- Запомнить меня + Забыли пароль -->
                <div class="flex flex-wrap items-center justify-between gap-x-2">
                    <label for="remember_me" class="inline-flex items-center">
                        <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500" name="remember">
                        <span class="ms-2 text-sm text-gray-600">{{ __('Запомнить меня') }}</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a class="inline-flex min-h-11 items-center text-sm font-medium text-blue-600 hover:underline rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500" href="{{ route('password.request') }}">
                            {{ __('Забыли пароль?') }}
                        </a>
                    @endif
                </div>

                <!-- Кнопка входа -->
                <button type="submit" 
                        style="background: linear-gradient(to right, #3b82f6, #2563eb);"
                        class="w-full py-3 px-4 rounded-lg text-white font-medium hover:opacity-90 transition shadow-md">
                    {{ __('Войти') }}
                </button>
            </form>
        </div>
    </div>
</x-layout>
