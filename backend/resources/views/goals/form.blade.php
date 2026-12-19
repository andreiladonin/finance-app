@php
    $goal = $goal ?? null;
@endphp

<x-layout title="{{ $goal ? 'Редактировать цель' : 'Новая цель' }} - FinanceApp">

    <div class="max-w-2xl mx-auto">
        <div class="mb-5 md:mb-8">
            <a href="{{ route('goals.index') }}" class="text-blue-600 hover:underline text-sm mb-2 inline-block">
                ← Назад к целям
            </a>
            <h1 class="text-2xl font-bold text-gray-900 md:text-3xl">
                {{ $goal ? 'Редактировать цель' : 'Новая цель накоплений' }}
            </h1>
        </div>

        @if($errors->any())
            <div class="mb-6 p-4 rounded-xl" style="background: #fef2f2; border-left: 4px solid #ef4444;">
                @foreach($errors->all() as $error)
                    <p style="color: #b91c1c;">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ $goal ? route('goals.update', $goal) : route('goals.store') }}"
              method="POST"
              class="rounded-2xl border border-gray-100 bg-white p-4 sm:p-8">
            @csrf
            @if($goal)
                @method('PUT')
            @endif

            <!-- Название -->
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; font-size: 0.875rem; font-weight: 500; color: #374151; margin-bottom: 0.5rem;">
                    Название цели <span style="color: #ef4444;">*</span>
                </label>
                <input type="text" name="name"
                       value="{{ old('name', $goal?->name ?? '') }}"
                       required
                       style="width: 100%; padding: 0.75rem 1rem; border: 1px solid #d1d5db; border-radius: 0.75rem;"
                       placeholder="Например: Отпуск в Турции">
            </div>

            <!-- Целевая сумма -->
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; font-size: 0.875rem; font-weight: 500; color: #374151; margin-bottom: 0.5rem;">
                    Целевая сумма <span style="color: #ef4444;">*</span>
                </label>
                <input type="number" name="target_amount" step="0.01" min="1"
                       value="{{ old('target_amount', $goal?->target_amount ?? '') }}"
                       required
                       style="width: 100%; padding: 0.75rem 1rem; border: 1px solid #d1d5db; border-radius: 0.75rem; font-size: 1.25rem;"
                       placeholder="100000">
            </div>

            <!-- Текущая сумма -->
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; font-size: 0.875rem; font-weight: 500; color: #374151; margin-bottom: 0.5rem;">
                    Уже накоплено
                </label>
                <input type="number" name="current_amount" step="0.01" min="0"
                       value="{{ old('current_amount', $goal?->current_amount ?? '0') }}"
                       style="width: 100%; padding: 0.75rem 1rem; border: 1px solid #d1d5db; border-radius: 0.75rem;"
                       placeholder="0">
            </div>

            <!-- Кошелёк -->
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; font-size: 0.875rem; font-weight: 500; color: #374151; margin-bottom: 0.5rem;">
                    Привязать кошелёк (опционально)
                </label>
                <select name="wallet_id"
                        style="width: 100%; padding: 0.75rem 1rem; border: 1px solid #d1d5db; border-radius: 0.75rem; background: white;">
                    <option value="">Без кошелька</option>
                    @foreach($wallets as $wallet)
                        <option value="{{ $wallet->id }}"
                            {{ old('wallet_id', $goal?->wallet_id ?? '') == $wallet->id ? 'selected' : '' }}>
                            {{ $wallet->icon ?? '💳' }} {{ $wallet->name }}
                        </option>
                    @endforeach
                </select>
                <p style="font-size: 0.75rem; color: #6b7280; margin-top: 0.25rem;">
                    При пополнении цели деньги будут списываться с этого кошелька
                </p>
            </div>

            <!-- Иконка и цвет -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem;">
                <div>
                    <label style="display: block; font-size: 0.875rem; font-weight: 500; color: #374151; margin-bottom: 0.5rem;">
                        Иконка
                    </label>
                    <input type="text" name="icon" maxlength="2"
                           value="{{ old('icon', $goal?->icon ?? '') }}"
                           style="width: 100%; padding: 0.75rem 1rem; border: 1px solid #d1d5db; border-radius: 0.75rem; font-size: 1.5rem; text-align: center;"
                           placeholder="✈️">
                </div>
                <div>
                    <label style="display: block; font-size: 0.875rem; font-weight: 500; color: #374151; margin-bottom: 0.5rem;">
                        Цвет
                    </label>
                    <input type="color" name="color"
                           value="{{ old('color', $goal?->color ?? '#8B5CF6') }}"
                           style="width: 100%; height: 48px; border: 1px solid #d1d5db; border-radius: 0.75rem; cursor: pointer;">
                </div>
            </div>

            <!-- Дедлайн -->
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; font-size: 0.875rem; font-weight: 500; color: #374151; margin-bottom: 0.5rem;">
                    Дедлайн (опционально)
                </label>
                <input type="date" name="deadline"
                       value="{{ old('deadline', $goal?->deadline?->format('Y-m-d') ?? '') }}"
                       style="width: 100%; padding: 0.75rem 1rem; border: 1px solid #d1d5db; border-radius: 0.75rem;">
            </div>

            <!-- Описание -->
            <div style="margin-bottom: 2rem;">
                <label style="display: block; font-size: 0.875rem; font-weight: 500; color: #374151; margin-bottom: 0.5rem;">
                    Описание / мотивация
                </label>
                <textarea name="description" rows="3"
                          style="width: 100%; padding: 0.75rem 1rem; border: 1px solid #d1d5db; border-radius: 0.75rem; resize: vertical;"
                          placeholder="Например: Мечтаю о море и вкусной еде">{{ old('description', $goal?->description ?? '') }}</textarea>
            </div>

            <!-- Кнопки -->
            <div class="flex flex-col gap-3 text-center min-[420px]:flex-row sm:gap-4">
                <button type="submit"
                        style="flex: 1; background: linear-gradient(to right, #8b5cf6, #7c3aed); color: white; padding: 0.75rem 1.5rem; border-radius: 0.75rem; font-weight: 500; border: none; cursor: pointer;">
                    {{ $goal ? 'Обновить' : 'Создать цель' }}
                </button>
                <a href="{{ route('goals.index') }}"
                   style="padding: 0.75rem 1.5rem; border: 1px solid #d1d5db; color: #374151; border-radius: 0.75rem; text-decoration: none; background: white;">
                    Отмена
                </a>
            </div>
        </form>
    </div>

</x-layout>
