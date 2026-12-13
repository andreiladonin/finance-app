<x-layout title="Транзакции - FinanceApp">

    <!-- Заголовок и кнопка создания -->
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Транзакции</h1>
            <p class="text-gray-600 mt-2">История всех твоих доходов и расходов</p>
        </div>
        <div class="flex space-x-2">
            <a href="{{ route('transactions.create', ['type' => 'income']) }}"
               style="background: linear-gradient(to right, #10b981, #059669); color: white;"
               class="inline-flex items-center space-x-2 px-4 py-2 rounded-xl hover:opacity-90 transition shadow-md">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                <span class="font-medium">Доход</span>
            </a>
            <a href="{{ route('transactions.create', ['type' => 'expense']) }}"
               style="background: linear-gradient(to right, #ef4444, #dc2626); color: white;"
               class="inline-flex items-center space-x-2 px-4 py-2 rounded-xl hover:opacity-90 transition shadow-md">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                </svg>
                <span class="font-medium">Расход</span>
            </a>
        </div>
    </div>

    <!-- Статистика -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
        <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-2xl p-6 text-white shadow-lg">
            <p class="text-green-100 text-sm">Всего доходов</p>
            <p class="text-3xl font-bold mt-2">+{{ number_format($totalIncome, 2, ',', ' ') }} ₽</p>
        </div>
        <div class="bg-gradient-to-br from-red-500 to-red-600 rounded-2xl p-6 text-white shadow-lg">
            <p class="text-red-100 text-sm">Всего расходов</p>
            <p class="text-3xl font-bold mt-2">-{{ number_format($totalExpense, 2, ',', ' ') }} ₽</p>
        </div>
    </div>

    <!-- Фильтры -->
    <div class="bg-white border border-gray-100 rounded-2xl p-6 shadow-sm mb-6">

        <!-- Заголовок -->
        <div class="flex items-center gap-3 mb-5 pb-4 border-b border-gray-100">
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
        <form method="GET" action="{{ route('transactions.index') }}" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 items-end">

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
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Дата</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Описание</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Категория</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Кошелек</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Сумма</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Действия</th>
                    </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($transactions as $transaction)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $transaction->formatted_date }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900">
                                {{ $transaction->description ?? '—' }}
                            </td>
                            <td class="px-6 py-4 text-sm">
                                @if($transaction->category)
                                    <span class="px-2 py-1 text-xs font-medium rounded-full"
                                          style="background-color: {{ $transaction->category->color ?? '#E5E7EB' }}20; color: {{ $transaction->category->color ?? '#6B7280' }};">
                                            {{ $transaction->category->icon ?? '' }} {{ $transaction->category->name }}
                                        </span>
                                @else
                                    <span class="text-gray-400">—</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-700">
                                {{ $transaction->wallet->icon ?? '💳' }} {{ $transaction->wallet->name }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-right font-medium"
                                style="color: {{ $transaction->type === 'income' ? '#10b981' : '#ef4444' }};">
                                {{ $transaction->formatted_amount }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                                <div x-data="{ open: false }" class="relative inline-block">
                                    <button @click="open = !open" @click.away="open = false"
                                            class="text-gray-400 hover:text-gray-600 p-1 rounded-lg hover:bg-gray-100 transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path>
                                        </svg>
                                    </button>
                                    <div x-show="open" x-transition
                                         class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-gray-200 py-1 z-20">
                                        <a href="{{ route('transactions.edit', $transaction) }}"
                                           class="block px-4 py-3 text-sm text-gray-700 hover:bg-gray-50">
                                            ✏️ Редактировать
                                        </a>
                                        <form action="{{ route('transactions.destroy', $transaction) }}" method="POST"
                                              onsubmit="return confirm('Удалить транзакцию? Баланс кошелька будет восстановлен.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="block w-full text-left px-4 py-3 text-sm text-red-600 hover:bg-red-50">
                                                🗑️ Удалить
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Пагинация -->
        <div class="mt-6">
            {{ $transactions->links() }}
        </div>
    @endif

</x-layout>
