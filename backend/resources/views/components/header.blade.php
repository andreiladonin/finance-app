<header class="sticky top-0 z-50 bg-[#f5f6fb]/95 backdrop-blur-lg lg:border-b lg:border-gray-200 lg:bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">

            <!-- Логотип и название (видны всем) -->
            <a href="{{ route('index') }}" aria-label="FinanceApp" class="flex items-center gap-2 lg:gap-3">
                <div class="flex size-8 items-center justify-center rounded-[11px] bg-gradient-to-br from-indigo-500 to-blue-600 lg:rounded-lg lg:from-blue-500 lg:to-blue-600">
                    <svg class="size-5 text-white lg:hidden" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="3" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M5 18v-5m7 5V8m7 10V4"/>
                    </svg>
                    <svg class="hidden size-5 text-white lg:block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <span class="text-xl font-bold text-gray-900 max-lg:tracking-tight @guest max-[380px]:sr-only @endguest">Finance<span class="max-lg:text-indigo-600">App</span></span>
            </a>

            <!-- Навигация (только для авторизованных) -->
            @auth
                <nav class="hidden lg:flex items-center space-x-1">
                    <a href="{{ route('dashboard') }}" class="px-4 py-2 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-100 transition">
                        Дашборд
                    </a>
                    <a href="{{ route('categories.index') }}" class="px-4 py-2 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-100 transition">
                        Категории
                    </a>
                    <a href="{{ route('wallets.index') }}" class="px-4 py-2 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-100 transition">
                        Кошельки
                    </a>
                    <a href="{{ route('goals.index') }}" class="px-4 py-2 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-100 transition">
                        Цели накоплений
                    </a>
                </nav>
            @endauth

            <!-- Правая часть -->
            <div class="flex items-center gap-1 lg:gap-4">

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
                    <div class="hidden lg:flex items-center space-x-2 bg-gradient-to-r from-green-50 to-emerald-50 px-4 py-2 rounded-lg border border-green-200">
                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                        </svg>
                        <div>
                            <div class="text-xs text-gray-600">Баланс</div>
                            <div class="text-sm font-bold text-gray-900">{{ number_format($balance ?? 0, 2, ',', ' ') }} ₽</div>
                        </div>
                    </div>

                    <!-- Уведомления -->
                    <button type="button" aria-label="Уведомления" class="hidden lg:block relative p-2 text-gray-600 hover:bg-gray-100 rounded-lg transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                        </svg>
                        @if(($notificationsCount ?? 0) > 0)
                            <span class="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full"></span>
                        @endif
                    </button>

                    <!-- Профиль пользователя -->
                    @php($displayName = Auth::user()->full_name ?: Auth::user()->username)
                    <div x-data="{ open: false }" @click.outside="open = false"
                         @keydown.escape="open = false; $refs.profile.focus()" class="relative">
                        <button type="button" x-ref="profile" @click="open = !open" :aria-expanded="open"
                                aria-label="Меню пользователя" aria-controls="user-menu"
                                class="flex min-h-11 items-center gap-2 rounded-lg lg:p-2 hover:bg-gray-100 transition">
                            <span class="flex size-8 items-center justify-center rounded-full bg-indigo-100 text-indigo-700 lg:bg-gradient-to-br lg:from-purple-500 lg:to-pink-500 lg:text-white font-semibold text-sm">
                                {{ mb_strtoupper(mb_substr($displayName, 0, 1)) }}
                            </span>
                            <span class="max-w-[22vw] truncate text-sm font-semibold text-gray-800 lg:max-w-28 lg:font-medium">
                                {{ Str::before($displayName, ' ') }}
                            </span>
                            <svg class="size-4 text-gray-500 transition-transform" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>

                        <!-- Выпадающее меню -->
                        <div id="user-menu" x-show="open" x-cloak @click="open = false"
                             x-transition
                             class="absolute right-0 mt-2 w-48 bg-white rounded-2xl shadow-lg border border-gray-200 py-1 max-lg:[&_:is(a,button)]:min-h-11 lg:rounded-lg">
                            <a href="{{ route('dashboard') }}#analytics" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 lg:hidden">
                                <svg class="size-4 mr-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M4 19v-7m8 7V5m8 14V9M1 21h22"/>
                                </svg>
                                Аналитика
                            </a>
                            <a href="{{ route('profile.edit') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                Профиль
                            </a>
                            <a href="/settings" class="hidden lg:flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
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
                @endauth
            </div>
        </div>
    </div>
</header>
