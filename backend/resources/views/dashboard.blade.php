<x-layout title="Дашборд - FinanceApp">

    <!-- Приветствие -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">
            Добро пожаловать, {{ Auth::user()->full_name }}! 👋
        </h1>
        <p class="text-gray-600 mt-2">Вот сводка твоих финансов на {{ Carbon\Carbon::now()->format('d.m.Y') }}.</p>
    </div>

    <!-- Уведомление -->
    @if(session('success'))
        <div class="mb-6 p-4 rounded-xl" style="background: #f0fdf4; border-left: 4px solid #10b981;">
            <p style="color: #047857;">{{ session('success') }}</p>
        </div>
    @endif

    <!-- Карточки со сводной информацией -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

        <!-- Общий баланс -->
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl p-6 text-white shadow-lg">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-medium text-blue-100">Общий баланс</h3>
                <svg class="w-8 h-8 text-blue-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <p class="text-3xl font-bold">{{ number_format($totalBalance, 2, ',', ' ') }} ₽</p>
            <p class="text-sm text-blue-200 mt-2">По всем кошелькам</p>
        </div>

        <!-- Доходы за месяц -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-medium text-gray-500">Доходы за месяц</h3>
                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                </div>
            </div>
            <p class="text-3xl font-bold text-gray-900">+{{ number_format($monthlyIncome, 2, ',', ' ') }} ₽</p>
            <p class="text-sm {{ $incomeChange >= 0 ? 'text-green-600' : 'text-red-600' }} mt-2">
                {{ $incomeChange >= 0 ? '↑' : '↓' }} {{ abs($incomeChange) }}% к прошлому месяцу
            </p>
        </div>

        <!-- Расходы за месяц -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-medium text-gray-500">Расходы за месяц</h3>
                <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"></path>
                    </svg>
                </div>
            </div>
            <p class="text-3xl font-bold text-gray-900">-{{ number_format($monthlyExpense, 2, ',', ' ') }} ₽</p>
            <p class="text-sm {{ $expenseChange <= 0 ? 'text-green-600' : 'text-red-600' }} mt-2">
                {{ $expenseChange <= 0 ? '↓' : '↑' }} {{ abs($expenseChange) }}% к прошлому месяцу
            </p>
        </div>
    </div>

    <!-- Быстрые действия -->
    <div class="mb-8">
        <h2 class="text-xl font-bold text-gray-900 mb-4">Быстрые действия</h2>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

            <!-- Добавить доход -->
            <a href="{{ route('transactions.create', ['type' => 'income']) }}"
               class="flex items-center justify-center space-x-2 bg-white border-2 border-dashed border-gray-300 rounded-xl p-4 hover:border-green-500 hover:bg-green-50 transition">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                <span class="font-medium text-gray-700">Добавить доход</span>
            </a>

            <!-- Добавить расход -->
            <a href="{{ route('transactions.create', ['type' => 'expense']) }}"
               class="flex items-center justify-center space-x-2 bg-white border-2 border-dashed border-gray-300 rounded-xl p-4 hover:border-red-500 hover:bg-red-50 transition">
                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                </svg>
                <span class="font-medium text-gray-700">Добавить расход</span>
            </a>

            <!-- Перевод (пока заглушка) -->
            <button class="flex items-center justify-center space-x-2 bg-white border-2 border-dashed border-gray-300 rounded-xl p-4 hover:border-purple-500 hover:bg-purple-50 transition cursor-not-allowed opacity-50">
                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                </svg>
                <span class="font-medium text-gray-700">Перевод (скоро)</span>
            </button>
        </div>
    </div>

    <!-- Последние транзакции -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <h2 class="text-xl font-bold text-gray-900">Последние транзакции</h2>
            <a href="{{ route('transactions.index') }}" class="text-sm text-blue-600 hover:underline">Смотреть все →</a>
        </div>

        @if($recentTransactions->isEmpty())
            <div class="p-12 text-center">
                <div class="text-6xl mb-4">📊</div>
                <p class="text-gray-500 text-lg mb-4">Транзакций пока нет</p>
                <a href="{{ route('transactions.create') }}"
                   style="background: linear-gradient(to right, #3b82f6, #2563eb); color: white;"
                   class="inline-block px-6 py-3 rounded-xl hover:opacity-90 transition shadow-md">
                    Добавить первую транзакцию →
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Дата</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Описание</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Категория</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Сумма</th>
                    </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($recentTransactions as $transaction)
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
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-right font-medium"
                                style="color: {{ $transaction->type === 'income' ? '#10b981' : '#ef4444' }};">
                                {{ $transaction->formatted_amount }}
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

</x-layout>
