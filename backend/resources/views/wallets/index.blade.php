<x-layout title="Кошельки - FinanceApp">

    <!-- Заголовок и кнопка создания -->
    <div class="section-heading mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Кошельки</h1>
            <p class="text-gray-600 mt-2">Управляй своими счетами и картами</p>
        </div>
        <a href="{{ route('wallets.create') }}"
           style="background: linear-gradient(to right, #3b82f6, #2563eb); color: white;"
           class="inline-flex items-center space-x-2 px-6 py-3 rounded-xl hover:opacity-90 transition shadow-lg">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            <span class="font-medium">Добавить кошелек</span>
        </a>
    </div>

    <!-- Уведомление об успехе -->
    @if(session('success'))
        <div class="mb-6 p-4 rounded-xl" style="background: #f0fdf4; border-left: 4px solid #10b981;">
            <div class="flex items-center">
                <svg class="w-5 h-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                <p style="color: #047857;">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    <!-- Ошибки -->
    @if($errors->any())
        <div class="mb-6 p-4 rounded-xl" style="background: #fef2f2; border-left: 4px solid #ef4444;">
            @foreach($errors->all() as $error)
                <p style="color: #b91c1c;">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <!-- Общий баланс -->
    <div class="mb-8 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl p-6 text-white shadow-lg max-md:mb-5 max-md:p-5">
        <p class="text-blue-100 text-sm">Общий баланс (RUB)</p>
        <p class="text-4xl font-bold mt-2 max-md:text-3xl max-md:tracking-tight">{{ number_format($totalBalance, 2, ',', ' ') }} ₽</p>
        <p class="text-blue-200 text-sm mt-2">
            {{ $wallets->count() }} {{ $wallets->count() === 1 ? 'кошелек' : ($wallets->count() < 5 ? 'кошелька' : 'кошельков') }}
        </p>
    </div>

    <!-- Список кошельков -->
    @if($wallets->isEmpty())
        <div class="bg-white rounded-2xl p-12 text-center border border-gray-100 max-md:p-5">
            <div class="text-6xl mb-4">💳</div>
            <p class="text-gray-500 text-lg mb-4">У тебя пока нет кошельков</p>
            <a href="{{ route('wallets.create') }}"
               style="background: linear-gradient(to right, #3b82f6, #2563eb); color: white;"
               class="inline-block px-6 py-3 rounded-xl hover:opacity-90 transition shadow-md">
                Создать первый кошелек →
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($wallets as $wallet)
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition relative max-md:p-4">

                    <!-- Бейдж "Основной" -->
                    @if($wallet->is_default)
                        <span class="absolute top-4 right-4 text-xs bg-blue-100 text-blue-700 px-2 py-1 rounded-full font-medium max-md:static max-md:float-right max-md:ml-2">
                            ⭐ Основной
                        </span>
                    @endif

                    <!-- Иконка и название -->
                    <div class="flex items-center space-x-4 mb-4 max-md:space-x-3 max-md:mb-3">
                        <div class="w-14 h-14 rounded-xl flex items-center justify-center text-3xl max-md:size-11 max-md:shrink-0 max-md:text-2xl max-md:overflow-hidden"
                             style="background-color: {{ $wallet->color ?? '#3B82F6' }}20;">
                            {{ $wallet->icon ?? '💳' }}
                        </div>
                        <div class="max-md:min-w-0 max-md:break-words">
                            <h3 class="font-bold text-gray-900 text-lg max-md:text-base">{{ $wallet->name }}</h3>
                            <p class="text-sm text-gray-500">{{ $wallet->currency }}</p>
                        </div>
                    </div>

                    <!-- Баланс -->
                    <div class="mb-4 max-md:mb-0 max-md:pr-12">
                        <p class="text-xs text-gray-500">Баланс</p>
                        <p class="text-2xl font-bold text-gray-900 max-md:text-xl">{{ $wallet->formatted_balance }}</p>
                    </div>

                    <!-- Меню действий (Alpine.js) -->
                    <div x-data="{ open: false }" class="relative max-md:absolute max-md:bottom-4 max-md:right-3">
                        <button @click="open = !open" @click.away="open = false"
                                class="text-gray-400 hover:text-gray-600 p-1 rounded-lg hover:bg-gray-100 transition max-md:p-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path>
                            </svg>
                        </button>

                        <div x-show="open"
                             x-transition
                             class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-gray-200 py-1 z-20 max-md:bottom-full max-md:mb-2">
                            <a href="{{ route('wallets.edit', $wallet) }}"
                               class="block px-4 py-3 text-sm text-gray-700 hover:bg-gray-50">
                                ✏️ Редактировать
                            </a>
                            @if($wallets->count() > 1)
                                <form action="{{ route('wallets.destroy', $wallet) }}" method="POST"
                                      onsubmit="return confirm('Удалить кошелек \'{{ $wallet->name }}\'? Это действие нельзя отменить.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="block w-full text-left px-4 py-3 text-sm text-red-600 hover:bg-red-50">
                                        🗑️ Удалить
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

</x-layout>
