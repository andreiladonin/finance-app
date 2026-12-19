@props(['transactions', 'withActions' => false])

<div class="md:overflow-x-auto">
    <table class="transaction-table w-full divide-y divide-gray-200">
        <thead class="bg-gray-50 max-md:sr-only">
            <tr class="text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                <th class="px-6 py-3 font-medium">Дата</th>
                <th class="px-6 py-3 font-medium">Описание</th>
                <th class="px-6 py-3 font-medium">Категория</th>
                @if($withActions)
                    <th class="px-6 py-3 font-medium">Кошелёк</th>
                @endif
                <th class="px-6 py-3 text-right font-medium">Сумма</th>
                @if($withActions)
                    <th class="px-6 py-3 text-right font-medium">Действия</th>
                @endif
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 text-sm text-gray-900 md:divide-gray-200 md:bg-white">
            @foreach($transactions as $transaction)
                @php($income = $transaction->type === \App\CategoryType::INCOME)
                <tr @class(['transition hover:bg-gray-50', 'operation-with-actions' => $withActions])>
                    <td class="operation-date whitespace-nowrap md:px-6 md:py-4">
                        <time datetime="{{ $transaction->date->toDateString() }}">{{ $transaction->formatted_date }}</time>
                    </td>
                    <td class="operation-name md:px-6 md:py-4">
                        {{ $transaction->description ?: ($income ? 'Доход' : 'Расход') }}
                    </td>
                    <td class="operation-category md:px-6 md:py-4">
                        <span class="operation-icon md:hidden {{ $income ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-500' }}" aria-hidden="true">
                            @if($transaction->category?->icon)
                                {{ $transaction->category->icon }}
                            @else
                                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="{{ $income ? 'M19 5 5 19M5 7v12h12' : 'M5 19 19 5M7 5h12v12' }}"/>
                                </svg>
                            @endif
                        </span>
                        <span class="md:hidden">{{ $transaction->category?->name ?? 'Без категории' }}</span>
                        @if($transaction->category)
                            <span class="hidden rounded-full px-2 py-1 text-xs font-medium md:inline"
                                  style="background-color: {{ $transaction->category->color ?? '#E5E7EB' }}20; color: {{ $transaction->category->color ?? '#6B7280' }};">
                                {{ $transaction->category->icon ?? '' }} {{ $transaction->category->name }}
                            </span>
                        @else
                            <span class="hidden text-gray-400 md:inline">—</span>
                        @endif
                    </td>
                    @if($withActions)
                        <td class="operation-wallet md:px-6 md:py-4">
                            <span class="hidden md:inline">{{ $transaction->wallet->icon ?? '💳' }}</span>
                            {{ $transaction->wallet->name }}
                        </td>
                    @endif
                    <td class="operation-amount text-right font-semibold md:whitespace-nowrap md:px-6 md:py-4 md:font-medium {{ $income ? 'text-emerald-600' : 'text-rose-600' }}">
                        {{ $transaction->formatted_amount }}
                    </td>
                    @if($withActions)
                        <td class="operation-actions text-right text-sm md:px-6 md:py-4">
                            <div x-data="{ open: false }" @click.outside="open = false" @keydown.escape="open = false" class="relative inline-block">
                                <button type="button" @click="open = !open" :aria-expanded="open" aria-label="Действия с операцией"
                                        class="max-md:min-h-11 max-md:min-w-10 text-gray-400 hover:text-gray-600 p-1 rounded-lg hover:bg-gray-100 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path>
                                    </svg>
                                </button>
                                <div x-show="open" x-cloak x-transition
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
                    @endif
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
