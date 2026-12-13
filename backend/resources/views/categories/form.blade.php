<x-layout title="{{ isset($category) ? 'Редактировать категорию' : 'Создать категорию' }} - FinanceApp">

    <div class="max-w-2xl mx-auto">
        <!-- Заголовок -->
        <div class="mb-8">
            <a href="{{ route('categories.index') }}" class="text-blue-600 hover:underline text-sm mb-2 inline-block">
                ← Назад к категориям
            </a>
            <h1 class="text-3xl font-bold text-gray-900">
                {{ isset($category) ? 'Редактировать категорию' : 'Создать категорию' }}
            </h1>
            <p class="text-gray-600 mt-2">
                {{ isset($category) ? 'Измени параметры категории' : 'Добавь новую категорию для учета финансов' }}
            </p>
        </div>

        <!-- Ошибки валидации -->
        @if($errors->any())
            <div class="mb-6 p-4 rounded-xl" style="background: #fef2f2; border-left: 4px solid #ef4444;">
                <div style="display: flex; align-items: center; margin-bottom: 0.5rem;">
                    <svg style="width: 1.25rem; height: 1.25rem; color: #ef4444; margin-right: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <p style="color: #b91c1c; font-weight: 500;">Исправь ошибки:</p>
                </div>
                <ul style="list-style: disc; padding-left: 1.5rem; font-size: 0.875rem; color: #dc2626;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Форма -->
        <form action="{{ isset($category) ? route('categories.update', $category) : route('categories.store') }}"
              method="POST"
              style="background: white; border-radius: 1rem; border: 1px solid #f3f4f6; padding: 2rem; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
            @csrf

            @if(isset($category))
                @method('PUT')
            @endif

            <!-- Название -->
            <div style="margin-bottom: 1.5rem;">
                <label for="name" style="display: block; font-size: 0.875rem; font-weight: 500; color: #374151; margin-bottom: 0.5rem;">
                    Название категории <span style="color: #ef4444;">*</span>
                </label>
                <input type="text"
                       id="name"
                       name="name"
                       value="{{ old('name', $category->name ?? '') }}"
                       required
                       style="width: 100%; padding: 0.75rem 1rem; border: 1px solid #d1d5db; border-radius: 0.75rem; font-size: 1rem; transition: all 0.2s;"
                       onfocus="this.style.borderColor='#3b82f6'; this.style.boxShadow='0 0 0 3px rgba(59,130,246,0.2)'"
                       onblur="this.style.borderColor='#d1d5db'; this.style.boxShadow='none'"
                       placeholder="Например: Продукты">
            </div>

            <!-- Тип -->
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; font-size: 0.875rem; font-weight: 500; color: #374151; margin-bottom: 0.5rem;">
                    Тип категории <span style="color: #ef4444;">*</span>
                </label>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <!-- Доход -->
                    <label style="cursor: pointer;" onclick="selectType('income')">
                        <input type="radio" name="type" value="income" id="type_income"
                               {{ old('type', $category->type?->value ?? 'income') === 'income' ? 'checked' : '' }}
                               required
                               style="display: none;">
                        <div id="card_income" style="padding: 1rem; border: 2px solid #e5e7eb; background: white; border-radius: 0.75rem; transition: all 0.2s;">
                            <div style="display: flex; align-items: center; gap: 0.75rem;">
                                <div style="width: 2.5rem; height: 2.5rem; background: #dcfce7; border-radius: 0.5rem; display: flex; align-items: center; justify-content: center;">
                                    <svg style="width: 1.5rem; height: 1.5rem; color: #16a34a;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p style="font-weight: 600; color: #111827;">Доход</p>
                                    <p style="font-size: 0.75rem; color: #6b7280;">Зарплата, подарки</p>
                                </div>
                            </div>
                        </div>
                    </label>

                    <!-- Расход -->
                    <label style="cursor: pointer;" onclick="selectType('expense')">
                        <input type="radio" name="type" value="expense" id="type_expense"
                               {{ old('type', $category->type?->value ?? '') === 'expense' ? 'checked' : '' }}
                               required
                               style="display: none;">
                        <div id="card_expense" style="padding: 1rem; border: 2px solid #e5e7eb; background: white; border-radius: 0.75rem; transition: all 0.2s;">
                            <div style="display: flex; align-items: center; gap: 0.75rem;">
                                <div style="width: 2.5rem; height: 2.5rem; background: #fee2e2; border-radius: 0.5rem; display: flex; align-items: center; justify-content: center;">
                                    <svg style="width: 1.5rem; height: 1.5rem; color: #dc2626;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p style="font-weight: 600; color: #111827;">Расход</p>
                                    <p style="font-size: 0.75rem; color: #6b7280;">Еда, транспорт</p>
                                </div>
                            </div>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Иконка -->
            <div style="margin-bottom: 1.5rem;">
                <label for="icon" style="display: block; font-size: 0.875rem; font-weight: 500; color: #374151; margin-bottom: 0.5rem;">
                    Иконка (эмодзи)
                </label>
                <input type="text"
                       id="icon"
                       name="icon"
                       value="{{ old('icon', $category->icon ?? '') }}"
                       maxlength="2"
                       style="width: 100%; padding: 0.75rem 1rem; border: 1px solid #d1d5db; border-radius: 0.75rem; font-size: 1.5rem; text-align: center; transition: all 0.2s;"
                       onfocus="this.style.borderColor='#3b82f6'; this.style.boxShadow='0 0 0 3px rgba(59,130,246,0.2)'"
                       onblur="this.style.borderColor='#d1d5db'; this.style.boxShadow='none'"
                       placeholder="🛒">
                <p style="font-size: 0.75rem; color: #6b7280; margin-top: 0.25rem;">Вставь любой эмодзи</p>
            </div>

            <!-- Цвет -->
            <div style="margin-bottom: 1.5rem;">
                <label for="color" style="display: block; font-size: 0.875rem; font-weight: 500; color: #374151; margin-bottom: 0.5rem;">
                    Цвет (для графиков)
                </label>
                <div style="display: flex; align-items: center; gap: 0.75rem;">
                    <input type="color"
                           id="color"
                           name="color"
                           value="{{ old('color', $category->color ?? '#3B82F6') }}"
                           style="width: 4rem; height: 3rem; border: 1px solid #d1d5db; border-radius: 0.75rem; cursor: pointer;">
                    <input type="text"
                           id="color_text"
                           value="{{ old('color', $category->color ?? '#3B82F6') }}"
                           readonly
                           style="flex: 1; padding: 0.75rem 1rem; border: 1px solid #d1d5db; border-radius: 0.75rem; background: #f9fafb; color: #4b5563;">
                </div>
            </div>

            <!-- Родительская категория -->
            <div style="margin-bottom: 2rem;">
                <label for="parent_id" style="display: block; font-size: 0.875rem; font-weight: 500; color: #374151; margin-bottom: 0.5rem;">
                    Родительская категория
                </label>
                <select id="parent_id"
                        name="parent_id"
                        style="width: 100%; padding: 0.75rem 1rem; border: 1px solid #d1d5db; border-radius: 0.75rem; font-size: 1rem; background: white; transition: all 0.2s;"
                        onfocus="this.style.borderColor='#3b82f6'; this.style.boxShadow='0 0 0 3px rgba(59,130,246,0.2)'"
                        onblur="this.style.borderColor='#d1d5db'; this.style.boxShadow='none'">
                    <option value="">— Без родителя (верхний уровень) —</option>
                    @foreach($parentCategories as $parent)
                        {{-- Исключаем текущую категорию из списка родителей --}}
                        @if(!isset($category) || $category->id !== $parent->id)
                            <option value="{{ $parent->id }}" {{ old('parent_id', $category->parent_id ?? '') == $parent->id ? 'selected' : '' }}>
                                {{ $parent->name }}
                            </option>
                        @endif
                    @endforeach
                </select>
                <p style="font-size: 0.75rem; color: #6b7280; margin-top: 0.25rem;">Выбери, если это подкатегория</p>
            </div>

            <!-- Кнопки -->
            <div style="display: flex; align-items: center; gap: 1rem;">
                <button type="submit"
                        style="flex: 1; background: linear-gradient(to right, #3b82f6, #2563eb); color: white; padding: 0.75rem 1.5rem; border-radius: 0.75rem; font-weight: 500; border: none; cursor: pointer; transition: opacity 0.2s; box-shadow: 0 4px 6px rgba(59,130,246,0.2);"
                        onmouseover="this.style.opacity='0.9'"
                        onmouseout="this.style.opacity='1'">
                    {{ isset($category) ? 'Обновить категорию' : 'Создать категорию' }}
                </button>
                <a href="{{ route('categories.index') }}"
                   style="padding: 0.75rem 1.5rem; border: 1px solid #d1d5db; color: #374151; border-radius: 0.75rem; font-weight: 500; text-decoration: none; background: white; transition: background 0.2s;"
                   onmouseover="this.style.background='#f9fafb'"
                   onmouseout="this.style.background='white'">
                    Отмена
                </a>
            </div>
        </form>
    </div>

    <script>
        // Переключение типа категории
        function selectType(type) {
            const cardIncome = document.getElementById('card_income');
            const cardExpense = document.getElementById('card_expense');
            const radioIncome = document.getElementById('type_income');
            const radioExpense = document.getElementById('type_expense');

            // Сброс стилей
            cardIncome.style.border = '2px solid #e5e7eb';
            cardIncome.style.background = 'white';
            cardExpense.style.border = '2px solid #e5e7eb';
            cardExpense.style.background = 'white';

            radioIncome.checked = false;
            radioExpense.checked = false;

            // Применение стилей к выбранной карточке
            if (type === 'income') {
                cardIncome.style.border = '2px solid #10b981';
                cardIncome.style.background = '#f0fdf4';
                radioIncome.checked = true;
            } else {
                cardExpense.style.border = '2px solid #ef4444';
                cardExpense.style.background = '#fef2f2';
                radioExpense.checked = true;
            }
        }

        // Синхронизация color picker и текстового поля
        document.getElementById('color').addEventListener('input', function(e) {
            document.getElementById('color_text').value = e.target.value.toUpperCase();
        });

        // Инициализация при загрузке
        document.addEventListener('DOMContentLoaded', function() {
            const selectedType = document.querySelector('input[name="type"]:checked');
            if (selectedType) {
                selectType(selectedType.value);
            }
        });
    </script>

</x-layout>
