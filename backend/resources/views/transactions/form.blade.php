<x-layout title="{{ isset($transaction) ? 'Редактировать транзакцию' : 'Добавить транзакцию' }} - FinanceApp">

    @php
        $transaction = $transaction ?? null;
    @endphp

    <div class="max-w-2xl mx-auto">
        <div class="mb-5 md:mb-8">
            <a href="{{ route('transactions.index') }}" class="text-blue-600 hover:underline text-sm mb-2 inline-block">
                ← Назад к транзакциям
            </a>
            <h1 class="text-2xl font-bold text-gray-900 md:text-3xl">
                {{ $transaction ? 'Редактировать транзакцию' : 'Добавить транзакцию' }}
            </h1>
        </div>

        @if($errors->any())
            <div class="mb-6 p-4 rounded-xl" style="background: #fef2f2; border-left: 4px solid #ef4444;">
                @foreach($errors->all() as $error)
                    <p style="color: #b91c1c;">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ $transaction ? route('transactions.update', $transaction) : route('transactions.store') }}"
              method="POST"
              class="rounded-2xl border border-gray-100 bg-white p-4 sm:p-8">
            @csrf
            @if($transaction)
                @method('PUT')
            @endif

            <!-- Тип -->
            @if(!$transaction)
                <input type="hidden" name="type" value="{{ $type }}">
                <div class="mb-6 p-4 rounded-xl" style="background: {{ $type === 'income' ? '#f0fdf4' : '#fef2f2' }}; border: 2px solid {{ $type === 'income' ? '#10b981' : '#ef4444' }};">
                    <p style="color: {{ $type === 'income' ? '#047857' : '#b91c1c' }}; font-weight: 600; font-size: 1.125rem;">
                        {{ $type === 'income' ? '💰 Добавление дохода' : '💸 Добавление расхода' }}
                    </p>
                </div>
            @else
                <input type="hidden" name="type" value="{{ $transaction->type }}">
            @endif

            <!-- Сумма -->
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; font-size: 0.875rem; font-weight: 500; color: #374151; margin-bottom: 0.5rem;">
                    Сумма <span style="color: #ef4444;">*</span>
                </label>
                <input type="number" name="amount" step="0.01" min="0.01"
                       value="{{ old('amount', $transaction?->amount ?? '') }}"
                       required
                       style="width: 100%; padding: 0.75rem 1rem; border: 1px solid #d1d5db; border-radius: 0.75rem; font-size: 1.25rem;"
                       placeholder="0.00">
            </div>

            <!-- Описание -->
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; font-size: 0.875rem; font-weight: 500; color: #374151; margin-bottom: 0.5rem;">
                    Описание
                </label>
                <input type="text" name="description"
                       value="{{ old('description', $transaction?->description ?? '') }}"
                       style="width: 100%; padding: 0.75rem 1rem; border: 1px solid #d1d5db; border-radius: 0.75rem;"
                       placeholder="Например: Зарплата, Покупка продуктов">
            </div>

            <!-- Кошелек -->
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; font-size: 0.875rem; font-weight: 500; color: #374151; margin-bottom: 0.5rem;">
                    Кошелек <span style="color: #ef4444;">*</span>
                </label>
                <select name="wallet_id" required
                        style="width: 100%; padding: 0.75rem 1rem; border: 1px solid #d1d5db; border-radius: 0.75rem; background: white;">
                    <option value="">Выбери кошелек</option>
                    @foreach($wallets as $wallet)
                        <option value="{{ $wallet->id }}"
                            {{ old('wallet_id', $transaction?->wallet_id ?? '') == $wallet->id ? 'selected' : '' }}>
                            {{ $wallet->icon ?? '💳' }} {{ $wallet->name }} ({{ number_format($wallet->balance, 2, ',', ' ') }} ₽)
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Категория -->
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; font-size: 0.875rem; font-weight: 500; color: #374151; margin-bottom: 0.5rem;">
                    Категория
                </label>
                <select name="category_id"
                        style="width: 100%; padding: 0.75rem 1rem; border: 1px solid #d1d5db; border-radius: 0.75rem; background: white;">
                    <option value="">Без категории</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ old('category_id', $transaction?->category_id ?? '') == $category->id ? 'selected' : '' }}>
                            {{ $category->icon ?? '' }} {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Дата -->
            <div style="margin-bottom: 2rem;">
                <label style="display: block; font-size: 0.875rem; font-weight: 500; color: #374151; margin-bottom: 0.5rem;">
                    Дата <span style="color: #ef4444;">*</span>
                </label>
                <input type="date" name="date"
                       value="{{ old('date', $transaction?->date?->format('Y-m-d') ?? date('Y-m-d')) }}"
                       required
                       style="width: 100%; padding: 0.75rem 1rem; border: 1px solid #d1d5db; border-radius: 0.75rem;">
            </div>

            <!-- Кнопки -->
            <div class="flex flex-col gap-3 text-center min-[420px]:flex-row sm:gap-4">
                <button type="submit"
                        style="flex: 1; background: linear-gradient(to right, #3b82f6, #2563eb); color: white; padding: 0.75rem 1.5rem; border-radius: 0.75rem; font-weight: 500; border: none; cursor: pointer;">
                    {{ $transaction ? 'Обновить' : 'Добавить' }}
                </button>
                <a href="{{ route('transactions.index') }}"
                   style="padding: 0.75rem 1.5rem; border: 1px solid #d1d5db; color: #374151; border-radius: 0.75rem; text-decoration: none; background: white;">
                    Отмена
                </a>
            </div>
        </form>
    </div>

</x-layout>
