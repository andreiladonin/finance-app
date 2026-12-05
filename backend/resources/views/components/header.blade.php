<header class="bg-white border-b border-gray-200 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            
            <!-- Логотип и название (видны всем) -->
            <a href="{{ url('/') }}" class="flex items-center space-x-3">
                <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <span class="text-xl font-bold text-gray-900">FinanceApp</span>
            </a>

            <!-- Навигация (только для авторизованных) -->
            @auth
                <nav class="hidden md:flex items-center space-x-1">
                    <a href="/dashboard" class="px-4 py-2 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-100 transition">
                        Дашборд
                    </a>
                    <a href="/transactions" class="px-4 py-2 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-100 transition">
                        Транзакции
                    </a>
                    <a href="/analytics" class="px-4 py-2 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-100 transition">
                        Аналитика
                    </a>
                    <a href="/wallets" class="px-4 py-2 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-100 transition">
                        Кошельки
                    </a>
                </nav>
            @endauth

            <!-- Правая часть -->
            <div class="flex items-center space-x-4">
                
                {{-- ============================================ --}}
                {{-- БЛОК ДЛЯ ГОСТЕЙ: кнопки "Войти" и "Регистрация" --}}
                {{-- ============================================ --}}
                @guest
                    <a href="{{ route('login') }}" 
                       class="px-4 py-2 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-100 transition">
                        Войти
                    </a>
                    <a href="{{ route('register') }}" 
                       class="px-4 py-2 rounded-lg text-sm font-medium text-white bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 transition shadow-sm">
                        Регистрация
                    </a>
                @endguest

                {{-- ============================================ --}}
                {{-- БЛОК ДЛЯ АВТОРИЗОВАННЫХ: баланс, уведомления, профиль --}}
                {{-- ============================================ --}}
                @auth
                    <!-- Баланс -->
                    <div class="hidden sm:flex items-center space-x-2 bg-gradient-to-r from-green-50 to-emerald-50 px-4 py-2 rounded-lg border border-green-200">
                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                        </svg>
                        <div>
                            <div class="text-xs text-gray-600">Баланс</div>
                            <div class="text-sm font-bold text-gray-900">{{ number_format($balance ?? 0, 2, ',', ' ') }} ₽</div>
                        </div>
                    </div>

                    <!-- Уведомления -->
                    <button class="relative p-2 text-gray-600 hover:bg-gray-100 rounded-lg transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                        </svg>
                        @if(($notificationsCount ?? 0) > 0)
                            <span class="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full"></span>
                        @endif
                    </button>

                    <!-- Профиль пользователя -->
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" class="flex items-center space-x-2 p-2 rounded-lg hover:bg-gray-100 transition">
                            <div class="w-8 h-8 bg-gradient-to-br from-purple-500 to-pink-500 rounded-full flex items-center justify-center text-white font-semibold text-sm">
                                {{ substr(Auth::user()->name ?? 'U', 0, 1) }}
                            </div>
                            <span class="hidden sm:block text-sm font-medium text-gray-700">
                                {{ Auth::user()->name ?? 'Пользователь' }}
                            </span>
                            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>

                        <!-- Выпадающее меню -->
                        <div x-show="open" @click.away="open = false" 
                             x-transition
                             class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 py-1">
                            <a href="/profile" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                Профиль
                            </a>
                            <a href="/settings" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                Настройки
                            </a>
                            <hr class="my-1 border-gray-200">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="flex items-center w-full px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                    </svg>
                                    Выйти
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Мобильное меню (бургер) для авторизованных -->
                    <button x-data="{ mobileMenu: false }" @click="mobileMenu = !mobileMenu" class="md:hidden p-2 text-gray-600 hover:bg-gray-100 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                @endauth
            </div>
        </div>
    </div>

    {{-- ============================================ --}}
    {{-- Мобильное меню (только для авторизованных) --}}
    {{-- ============================================ --}}
    @auth
        <div x-data="{ mobileMenu: false }" x-show="mobileMenu" class="md:hidden border-t border-gray-200">
            <nav class="px-4 py-3 space-y-1">
                <a href="/dashboard" class="block px-4 py-2 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-100">
                    Дашборд
                </a>
                <a href="/transactions" class="block px-4 py-2 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-100">
                    Транзакции
                </a>
                <a href="/analytics" class="block px-4 py-2 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-100">
                    Аналитика
                </a>
                <a href="/wallets" class="block px-4 py-2 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-100">
                    Кошельки
                </a>
                <!-- Мобильный баланс -->
                <div class="flex items-center space-x-2 bg-gradient-to-r from-green-50 to-emerald-50 px-4 py-3 rounded-lg border border-green-200 mt-2">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                    <div>
                        <div class="text-xs text-gray-600">Баланс</div>
                        <div class="text-sm font-bold text-gray-900">{{ number_format($balance ?? 0, 2, ',', ' ') }} ₽</div>
                    </div>
                </div>
            </nav>
        </div>
    @endauth
</header>