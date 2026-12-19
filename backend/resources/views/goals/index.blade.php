<x-layout title="Цели накоплений - FinanceApp">

    <!-- Заголовок -->
    <div class="section-heading mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">🎯 Цели накоплений</h1>
            <p class="text-gray-600 mt-2">Копи на мечту и отслеживай прогресс</p>
        </div>
        <a href="{{ route('goals.create') }}"
           style="background: linear-gradient(to right, #8b5cf6, #7c3aed); color: white;"
           class="inline-flex items-center space-x-2 px-6 py-3 rounded-xl hover:opacity-90 transition shadow-lg">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            <span class="font-medium">Новая цель</span>
        </a>
    </div>

    <!-- Сводка -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8 max-md:grid-cols-2 max-md:gap-3 max-md:mb-5">
        <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl p-6 text-white shadow-lg max-md:col-span-2 max-md:p-5">
            <p class="text-purple-100 text-sm">Всего накоплено</p>
            <p class="text-3xl font-bold mt-2">{{ number_format($totalSaved, 2, ',', ' ') }} ₽</p>
        </div>
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 max-md:p-3">
            <p class="text-sm text-gray-500">Общая цель</p>
            <p class="text-3xl font-bold text-gray-900 mt-2 max-md:text-lg max-md:tracking-tight">{{ number_format($totalTarget, 2, ',', ' ') }} ₽</p>
        </div>
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 max-md:p-3">
            <p class="text-sm text-gray-500">Достигнуто целей</p>
            <p class="text-3xl font-bold text-gray-900 mt-2 max-md:text-lg">{{ $completedGoals }} / {{ $goals->count() }}</p>
        </div>
    </div>

    <!-- Уведомление -->
    @if(session('success'))
        <div class="mb-6 p-4 rounded-xl" style="background: #f0fdf4; border-left: 4px solid #10b981;">
            <p style="color: #047857;">{{ session('success') }}</p>
        </div>
    @endif

    <!-- Список целей -->
    @if($goals->isEmpty())
        <div class="bg-white rounded-2xl p-12 text-center border border-gray-100 max-md:p-5">
            <div class="text-6xl mb-4">🎯</div>
            <p class="text-gray-500 text-lg mb-4">У тебя пока нет целей накоплений</p>
            <a href="{{ route('goals.create') }}"
               style="background: linear-gradient(to right, #8b5cf6, #7c3aed); color: white;"
               class="inline-block px-6 py-3 rounded-xl hover:opacity-90 transition shadow-md">
                Создать первую цель →
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-md:gap-4">
            @foreach($goals as $goal)
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition relative max-md:p-4 max-md:break-words {{ $goal->is_completed ? 'ring-2 ring-green-400' : '' }}">

                    <!-- Бейдж "Достигнуто" -->
                    @if($goal->is_completed)
                        <span class="absolute top-4 right-4 text-xs bg-green-100 text-green-700 px-3 py-1 rounded-full font-semibold max-md:static max-md:inline-block max-md:mb-3">
                            ✅ Достигнуто!
                        </span>
                    @endif

                    <!-- Иконка и название -->
                    <div class="flex items-center space-x-4 mb-4 max-md:space-x-3">
                        <div class="w-14 h-14 rounded-xl flex items-center justify-center text-3xl max-md:size-11 max-md:shrink-0 max-md:text-2xl max-md:overflow-hidden"
                             style="background-color: {{ $goal->color ?? '#8B5CF6' }}20;">
                            {{ $goal->icon ?? '🎯' }}
                        </div>
                        <div class="flex-1 max-md:min-w-0">
                            <h3 class="font-bold text-gray-900 text-lg max-md:text-base">{{ $goal->name }}</h3>
                            @if($goal->deadline)
                                <p class="text-xs text-gray-500">
                                    📅 {{ $goal->deadline->format('d.m.Y') }}
                                    @if($goal->days_left !== null)
                                        @if($goal->days_left > 0)
                                            <span class="ml-1 {{ $goal->days_left < 30 ? 'text-orange-600 font-semibold' : '' }}">
                                                (осталось {{ $goal->days_left }} дн.)
                                            </span>
                                        @else
                                            <span class="ml-1 text-red-600 font-semibold">(просрочено)</span>
                                        @endif
                                    @endif
                                </p>
                            @endif
                        </div>
                    </div>

                    <!-- Прогресс-бар -->
                    <div class="mb-4">
                        <div class="flex justify-between text-sm mb-2 max-md:items-center max-md:gap-2 max-md:text-xs">
                            <span class="text-gray-600">
                                {{ number_format($goal->current_amount, 2, ',', ' ') }} ₽
                            </span>
                            <span class="font-semibold" style="color: {{ $goal->color ?? '#8B5CF6' }};">
                                {{ $goal->formatted_progress }}
                            </span>
                            <span class="text-gray-500 max-md:text-right">
                                {{ number_format($goal->target_amount, 2, ',', ' ') }} ₽
                            </span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-3 overflow-hidden">
                            <div class="h-full rounded-full transition-all duration-500"
                                 style="width: {{ $goal->progress }}%; background: linear-gradient(to right, {{ $goal->color ?? '#8B5CF6' }}, {{ $goal->color ?? '#8B5CF6' }}dd);">
                            </div>
                        </div>
                        @if(!$goal->is_completed)
                            <p class="text-xs text-gray-500 mt-2">
                                Осталось накопить: <strong>{{ number_format($goal->remaining, 2, ',', ' ') }} ₽</strong>
                            </p>
                        @endif
                    </div>

                    <!-- Описание -->
                    @if($goal->description)
                        <p class="text-sm text-gray-600 mb-4 italic">"{{ $goal->description }}"</p>
                    @endif

                    <!-- Действия -->
                    <div class="flex gap-2 max-md:flex-wrap">
                        @if(!$goal->is_completed)
                            <form action="{{ route('goals.contribute', $goal) }}" method="POST" class="flex-1" onsubmit="return promptAndSubmit(event)">
                                @csrf
                                <button type="submit"
                                        style="background: linear-gradient(to right, #10b981, #059669);"
                                        class="w-full py-2 px-3 rounded-lg text-white text-sm font-medium hover:opacity-90 transition max-md:py-3">
                                    💰 Пополнить
                                </button>
                            </form>
                        @endif
                        <a href="{{ route('goals.edit', $goal) }}"
                           class="px-4 py-2 border border-gray-200 text-gray-700 rounded-lg text-sm hover:bg-gray-50 transition max-md:p-3">
                            ✏️
                        </a>
                        <form action="{{ route('goals.destroy', $goal) }}" method="POST"
                              onsubmit="return confirm('Удалить цель \'{{ $goal->name }}\'?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="px-4 py-2 border border-red-200 text-red-600 rounded-lg text-sm hover:bg-red-50 transition max-md:p-3">
                                🗑️
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <script>
        function promptAndSubmit(event) {
            event.preventDefault();
            const amount = prompt('Сколько хочешь пополнить (в рублях)?');
            if (amount && !isNaN(amount) && amount > 0) {
                const form = event.target;
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'amount';
                input.value = amount;
                form.appendChild(input);
                form.submit();
            }
            return false;
        }
    </script>

</x-layout>
