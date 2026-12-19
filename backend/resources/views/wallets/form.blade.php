<x-layout title="{{ isset($wallet) ? 'Редактировать кошелек' : 'Создать кошелек' }} - FinanceApp">

    <div class="max-w-2xl mx-auto">
        <div class="mb-5 md:mb-8">
            <a href="{{ route('wallets.index') }}" class="text-blue-600 hover:underline text-sm mb-2 inline-block">
                ← Назад к кошелькам
            </a>
            <h1 class="text-2xl font-bold text-gray-900 md:text-3xl">
                {{ isset($wallet) ? 'Редактировать кошелек' : 'Создать кошелек' }}
            </h1>
        </div>

        @if($errors->any())
            <div class="mb-6 p-4 rounded-xl" style="background: #fef2f2; border-left: 4px solid #ef4444;">
                @foreach($errors->all() as $error)
                    <p style="color: #b91c1c;">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ isset($wallet) ? route('wallets.update', $wallet) : route('wallets.store') }}"
              method="POST"
              class="rounded-2xl border border-gray-100 bg-white p-4 sm:p-8">
            @csrf
            @if(isset($wallet))
                @method('PUT')
            @endif

            <!-- Название -->
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; font-size: 0.875rem; font-weight: 500; color: #374151; margin-bottom: 0.5rem;">
                    Название <span style="color: #ef4444;">*</span>
                </label>
                <input type="text" name="name"
                       value="{{ old('name', $wallet->name ?? '') }}"
                       required
                       style="width: 100%; padding: 0.75rem 1rem; border: 1px solid #d1d5db; border-radius: 0.75rem;"
                       placeholder="Например: Сбербанк, Наличные">
            </div>

            <!-- Валюта -->
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; font-size: 0.875rem; font-weight: 500; color: #374151; margin-bottom: 0.5rem;">
                    Валюта <span style="color: #ef4444;">*</span>
                </label>
                <select name="currency" required
                        style="width: 100%; padding: 0.75rem 1rem; border: 1px solid #d1d5db; border-radius: 0.75rem; background: white;">
                    <option value="RUB" {{ old('currency', $wallet->currency ?? 'RUB') === 'RUB' ? 'selected' : '' }}>🇷🇺 Российский рубль (RUB)</option>
                    <option value="USD" {{ old('currency', $wallet->currency ?? '') === 'USD' ? 'selected' : '' }}>🇺🇸 Доллар США (USD)</option>
                    <option value="EUR" {{ old('currency', $wallet->currency ?? '') === 'EUR' ? 'selected' : '' }}>🇪🇺 Евро (EUR)</option>
                </select>
            </div>

            <!-- Начальный баланс -->
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; font-size: 0.875rem; font-weight: 500; color: #374151; margin-bottom: 0.5rem;">
                    Начальный баланс
                </label>
                <input type="number" name="balance" step="0.01" min="0"
                       value="{{ old('balance', $wallet->balance ?? '0') }}"
                       style="width: 100%; padding: 0.75rem 1rem; border: 1px solid #d1d5db; border-radius: 0.75rem;"
                       placeholder="0.00">
            </div>

            <!-- Иконка и цвет -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem;">
                <div>
                    <label style="display: block; font-size: 0.875rem; font-weight: 500; color: #374151; margin-bottom: 0.5rem;">
                        Иконка (эмодзи)
                    </label>
                    <input type="text" name="icon" maxlength="2"
                           value="{{ old('icon', $wallet->icon ?? '') }}"
                           style="width: 100%; padding: 0.75rem 1rem; border: 1px solid #d1d5db; border-radius: 0.75rem; font-size: 1.5rem; text-align: center;"
                           placeholder="💳">
                </div>
                <div>
                    <label style="display: block; font-size: 0.875rem; font-weight: 500; color: #374151; margin-bottom: 0.5rem;">
                        Цвет
                    </label>
                    <input type="color" name="color"
                           value="{{ old('color', $wallet->color ?? '#3B82F6') }}"
                           style="width: 100%; height: 48px; border: 1px solid #d1d5db; border-radius: 0.75rem; cursor: pointer;">
                </div>
            </div>

            <!-- Основной кошелек -->
            <div style="margin-bottom: 2rem;">
                <label style="display: flex; align-items: center; cursor: pointer;">
                    <input type="checkbox" name="is_default" value="1"
                           {{ old('is_default', $wallet->is_default ?? false) ? 'checked' : '' }}
                           style="width: 1.25rem; height: 1.25rem; margin-right: 0.75rem;">
                    <span style="font-size: 0.875rem; color: #374151;">
                        Сделать основным кошельком
                    </span>
                </label>
            </div>

            <!-- Кнопки -->
            <div class="flex flex-col gap-3 text-center min-[420px]:flex-row sm:gap-4">
                <button type="submit"
                        style="flex: 1; background: linear-gradient(to right, #3b82f6, #2563eb); color: white; padding: 0.75rem 1.5rem; border-radius: 0.75rem; font-weight: 500; border: none; cursor: pointer;">
                    {{ isset($wallet) ? 'Обновить' : 'Создать' }}
                </button>
                <a href="{{ route('wallets.index') }}"
                   style="padding: 0.75rem 1.5rem; border: 1px solid #d1d5db; color: #374151; border-radius: 0.75rem; text-decoration: none; background: white;">
                    Отмена
                </a>
            </div>
        </form>
    </div>

</x-layout>
