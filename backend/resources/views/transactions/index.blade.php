<x-layout title="Транзакции - FinanceApp">

    <!-- Заголовок и кнопка создания -->
    <div class="section-heading mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900"><span class="md:hidden">Операции</span><span class="hidden md:inline">Транзакции</span></h1>
            <p class="text-gray-600 mt-2 max-md:hidden">История всех твоих доходов и расходов</p>
        </div>
        <div class="flex space-x-2">
            <a href="{{ route('transactions.create', ['type' => 'income']) }}"
               style="background: linear-gradient(to right, #10b981, #059669); color: white;"
               aria-label="Добавить доход" class="inline-flex items-center space-x-2 px-4 py-2 rounded-xl hover:opacity-90 transition shadow-md max-md:size-11 max-md:justify-center max-md:p-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                <span class="font-medium max-md:hidden">Доход</span>
            </a>
            <a href="{{ route('transactions.create', ['type' => 'expense']) }}"
               style="background: linear-gradient(to right, #ef4444, #dc2626); color: white;"
               aria-label="Добавить расход" class="inline-flex items-center space-x-2 px-4 py-2 rounded-xl hover:opacity-90 transition shadow-md max-md:size-11 max-md:justify-center max-md:p-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                </svg>
                <span class="font-medium max-md:hidden">Расход</span>
            </a>
        </div>
    </div>

    <!-- Статистика -->
    <div class="grid grid-cols-2 gap-2 mb-4 md:mb-8 md:gap-4">
        <div class="bg-white rounded-2xl p-3 shadow-sm text-emerald-600 md:bg-gradient-to-br md:from-green-500 md:to-green-600 md:p-6 md:text-white md:shadow-lg">
            <p class="text-slate-500 text-xs md:text-sm md:text-green-100">Всего доходов</p>
            <p class="mt-1 text-[clamp(13px,4vw,20px)] font-bold tracking-tight md:mt-2 md:text-3xl md:tracking-normal">+{{ number_format($totalIncome, 2, ',', ' ') }} ₽</p>
        </div>
        <div class="bg-white rounded-2xl p-3 shadow-sm text-rose-600 md:bg-gradient-to-br md:from-red-500 md:to-red-600 md:p-6 md:text-white md:shadow-lg">
            <p class="text-slate-500 text-xs md:text-sm md:text-red-100">Всего расходов</p>
            <p class="mt-1 text-[clamp(13px,4vw,20px)] font-bold tracking-tight md:mt-2 md:text-3xl md:tracking-normal">-{{ number_format($totalExpense, 2, ',', ' ') }} ₽</p>
        </div>
    </div>

    <!-- Фильтры -->
    @php($filtered = request()->anyFilled(['type', 'wallet_id', 'date_from', 'date_to']))
    <div x-data="{ filtersOpen: @js($filtered) }" class="bg-white border border-gray-100 rounded-2xl px-4 shadow-sm mb-4 md:mb-6 md:p-6">
        <button type="button" class="flex min-h-[50px] w-full items-center gap-2 text-sm font-semibold text-slate-700 md:hidden"
                @click="filtersOpen = !filtersOpen" :aria-expanded="filtersOpen" aria-controls="operation-filters">
            <svg class="size-5 text-indigo-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                <path d="M3 7h3m6 0h9M3 17h9m6 0h3"/><circle cx="9" cy="7" r="3"/><circle cx="15" cy="17" r="3"/>
            </svg>
            {{ $filtered ? 'Фильтры применены' : 'Фильтры' }}
            <svg class="ml-auto size-4 transition-transform" :class="{ 'rotate-180': filtersOpen }" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="m6 9 6 6 6-6"/>
            </svg>
        </button>

        <!-- Заголовок -->
        <div class="hidden md:flex items-center gap-3 mb-5 pb-4 border-b border-gray-100">
            <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shrink-0">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                </svg>
            </div>
            <div>
                <h3 class="text-lg font-bold text-gray-900">Фильтры</h3>
                <p class="text-xs text-gray-500">Сузь поиск по транзакциям</p>
            </div>
        </div>

        <!-- Сетка фильтров -->
        <form id="operation-filters" method="GET" action="{{ route('transactions.index') }}"
              :class="{ 'max-md:hidden': !filtersOpen }" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 items-end max-md:pb-4">

            <!-- Тип -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Тип</label>
                <div class="relative">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16l4-4m0 0l4 4m-4-4v8"></path>
                    </svg>
                </span>
                    <select name="type"
                            class="w-full pl-10 pr-8 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-900 appearance-none cursor-pointer focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent focus:bg-white transition">
                        <option value="">Все операции</option>
                        <option value="income" {{ request('type') === 'income' ? 'selected' : '' }}>💰 Доходы</option>
                        <option value="expense" {{ request('type') === 'expense' ? 'selected' : '' }}>💸 Расходы</option>
                    </select>
                    <span class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </span>
                </div>
            </div>

            <!-- Кошелек -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Кошелек</label>
                <div class="relative">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                    </svg>
                </span>
                    <select name="wallet_id"
                            class="w-full pl-10 pr-8 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-900 appearance-none cursor-pointer focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent focus:bg-white transition">
                        <option value="">Все кошельки</option>
                        @foreach($wallets as $wallet)
                            <option value="{{ $wallet->id }}" {{ request('wallet_id') == $wallet->id ? 'selected' : '' }}>
                                {{ $wallet->icon ?? '💳' }} {{ $wallet->name }}
                            </option>
                        @endforeach
                    </select>
                    <span class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </span>
                </div>
            </div>

            <!-- С даты -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">С даты</label>
                <div class="relative">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </span>
                    <input type="date" name="date_from" value="{{ request('date_from') }}"
                           class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent focus:bg-white transition">
                </div>
            </div>

            <!-- По дату -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">По дату</label>
                <div class="relative">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </span>
                    <input type="date" name="date_to" value="{{ request('date_to') }}"
                           class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent focus:bg-white transition">
                </div>
            </div>

            <!-- Кнопки -->
            <div class="md:col-span-2 lg:col-span-4 flex flex-col sm:flex-row justify-end gap-2 mt-2">
                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-gradient-to-r from-blue-500 to-blue-600 text-white text-sm font-semibold rounded-xl hover:from-blue-600 hover:to-blue-700 transition shadow-md shadow-blue-500/20 hover:shadow-lg hover:shadow-blue-500/30 hover:-translate-y-0.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    Применить
                </button>
                <a href="{{ route('transactions.index') }}"
                   class="inline-flex items-center justify-center px-5 py-2.5 bg-white border border-gray-200 text-gray-700 text-sm font-semibold rounded-xl hover:bg-gray-50 hover:border-gray-300 transition">
                    Сбросить
                </a>
            </div>
        </form>
    </div>

    <!-- Уведомление -->
    @if(session('success'))
        <div class="mb-6 p-4 rounded-xl" style="background: #f0fdf4; border-left: 4px solid #10b981;">
            <p style="color: #047857;">{{ session('success') }}</p>
        </div>
    @endif

    <!-- Список транзакций -->
    @if($transactions->isEmpty())
        <div class="bg-white rounded-2xl p-12 text-center border border-gray-100">
            <div class="text-6xl mb-4">📊</div>
            <p class="text-gray-500 text-lg mb-4">Транзакций пока нет</p>
            <a href="{{ route('transactions.create') }}"
               style="background: linear-gradient(to right, #3b82f6, #2563eb); color: white;"
               class="inline-block px-6 py-3 rounded-xl hover:opacity-90 transition shadow-md">
                Добавить первую транзакцию →
            </a>
        </div>
    @else
        <div class="rounded-2xl border border-gray-100 bg-white shadow-sm md:overflow-hidden">
            <x-transaction-table :transactions="$transactions" :with-actions="true" />
        </div>

        <!-- Пагинация -->
        <div class="mt-6">
            {{ $transactions->links() }}
        </div>
    @endif

</x-layout>
