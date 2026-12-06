<x-layout title="Дашборд - FinanceApp" :balance="125000" :notificationsCount="3">
    
    <!-- Приветствие -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">
            Добро пожаловать, {{ Auth::user()->name }}! 👋
        </h1>
        <p class="text-gray-600 mt-2">Вот сводка твоих финансов на сегодня.</p>
    </div>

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
            <p class="text-3xl font-bold">125 000 ₽</p>
            <p class="text-sm text-blue-200 mt-2">+2.5% за месяц</p>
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
            <p class="text-3xl font-bold text-gray-900">+45 000 ₽</p>
            <p class="text-sm text-green-600 mt-2">↑ 12% к прошлому месяцу</p>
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
            <p class="text-3xl font-bold text-gray-900">-18 500 ₽</p>
            <p class="text-sm text-red-600 mt-2">↓ 5% к прошлому месяцу</p>
        </div>
    </div>

    <!-- Быстрые действия -->
    <div class="mb-8">
        <h2 class="text-xl font-bold text-gray-900 mb-4">Быстрые действия</h2>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <button class="flex items-center justify-center space-x-2 bg-white border-2 border-dashed border-gray-300 rounded-xl p-4 hover:border-blue-500 hover:bg-blue-50 transition">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                <span class="font-medium text-gray-700">Добавить доход</span>
            </button>

            <button class="flex items-center justify-center space-x-2 bg-white border-2 border-dashed border-gray-300 rounded-xl p-4 hover:border-red-500 hover:bg-red-50 transition">
                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                </svg>
                <span class="font-medium text-gray-700">Добавить расход</span>
            </button>

            <button class="flex items-center justify-center space-x-2 bg-white border-2 border-dashed border-gray-300 rounded-xl p-4 hover:border-purple-500 hover:bg-purple-50 transition">
                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                </svg>
                <span class="font-medium text-gray-700">Перевод</span>
            </button>
        </div>
    </div>

    <!-- Последние транзакции -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <h2 class="text-xl font-bold text-gray-900">Последние транзакции</h2>
            <a href="#" class="text-sm text-blue-600 hover:underline">Смотреть все →</a>
        </div>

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
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">05.12.2026</td>
                        <td class="px-6 py-4 text-sm text-gray-900">Покупка в супермаркете</td>
                        <td class="px-6 py-4 text-sm">
                            <span class="px-2 py-1 text-xs font-medium bg-orange-100 text-orange-800 rounded-full">Еда</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right font-medium text-red-600">-1 250 ₽</td>
                    </tr>
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">04.12.2026</td>
                        <td class="px-6 py-4 text-sm text-gray-900">Зарплата</td>
                        <td class="px-6 py-4 text-sm">
                            <span class="px-2 py-1 text-xs font-medium bg-green-100 text-green-800 rounded-full">Доход</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right font-medium text-green-600">+45 000 ₽</td>
                    </tr>
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">03.12.2026</td>
                        <td class="px-6 py-4 text-sm text-gray-900">Бензин</td>
                        <td class="px-6 py-4 text-sm">
                            <span class="px-2 py-1 text-xs font-medium bg-blue-100 text-blue-800 rounded-full">Транспорт</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right font-medium text-red-600">-3 200 ₽</td>
                    </tr>
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">02.12.2026</td>
                        <td class="px-6 py-4 text-sm text-gray-900">Кафе</td>
                        <td class="px-6 py-4 text-sm">
                            <span class="px-2 py-1 text-xs font-medium bg-orange-100 text-orange-800 rounded-full">Еда</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right font-medium text-red-600">-850 ₽</td>
                    </tr>
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">01.12.2026</td>
                        <td class="px-6 py-4 text-sm text-gray-900">Фриланс проект</td>
                        <td class="px-6 py-4 text-sm">
                            <span class="px-2 py-1 text-xs font-medium bg-green-100 text-green-800 rounded-full">Доход</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right font-medium text-green-600">+15 000 ₽</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

</x-layout>