<x-layout title="Регистрация - FinanceApp">
    <div class="min-h-[80vh] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full space-y-8">
            
            <!-- Заголовок -->
            <div class="text-center">
                <div class="mx-auto w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                    </svg>
                </div>
                <h2 class="text-3xl font-bold text-gray-900">Создать аккаунт</h2>
                <p class="mt-2 text-sm text-gray-600">
                    Уже есть аккаунт? 
                    <a href="{{ route('login') }}" class="font-medium text-blue-600 hover:text-blue-500">Войти</a>
                </p>
            </div>

            <!-- Форма регистрации -->
            <form method="POST" action="{{ route('register') }}" class="bg-white p-8 rounded-2xl shadow-lg border border-gray-100 space-y-6">
                @csrf

                <!-- Имя -->
                <div>
                    <label for="full_name" class="block text-sm font-medium text-gray-700 mb-2">Имя</label>
                    <input id="full_name" 
                           name="full_name" 
                           type="text" 
                           value="{{ old('full_name') }}" 
                           required 
                           autofocus
                           autocomplete="full_name"
                           class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                           placeholder="Иван Иванов">
                    @error('full_name')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Логин -->
                <div>
                    <label for="username" class="block text-sm font-medium text-gray-700 mb-2">Логин</label>
                    <input id="username" 
                           name="username" 
                           type="text" 
                           value="{{ old('username') }}" 
                           required
                           autocomplete="username"
                           class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                           placeholder="ivan_ivanov">
                    @error('username')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                    <input id="email" 
                           name="email" 
                           type="email" 
                           value="{{ old('email') }}" 
                           required
                           autocomplete="email"
                           class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                           placeholder="ivan@example.com">
                    @error('email')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Дата рождения -->
                <div>
                    <label for="date_birthday" class="block text-sm font-medium text-gray-700 mb-2">Дата рождения</label>
                    <input id="date_birthday" 
                           name="date_birthday" 
                           type="date" 
                           value="{{ old('date_birthday') }}" 
                           required
                           class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                    @error('date_birthday')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Пароль -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Пароль</label>
                    <input id="password" 
                           name="password" 
                           type="password" 
                           required
                           autocomplete="new-password"
                           class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                           placeholder="Минимум 8 символов">
                    @error('password')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Подтверждение пароля -->
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">Подтвердите пароль</label>
                    <input id="password_confirmation" 
                           name="password_confirmation" 
                           type="password" 
                           required
                           autocomplete="new-password"
                           class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                           placeholder="Повторите пароль">
                </div>

                <!-- Кнопка регистрации -->
                <button type="submit" 
                        style="background: linear-gradient(to right, #3b82f6, #2563eb);"
                        class="w-full py-3 px-4 rounded-lg text-white font-medium hover:opacity-90 transition shadow-md">
                    Зарегистрироваться
                </button>
            </form>
        </div>
    </div>
</x-layout>