<x-layout title="Редактировать категорию - FinanceApp" :balance="125000" :notificationsCount="3">

    <div class="max-w-2xl mx-auto">
        <!-- Заголовок -->
        <div class="mb-8">
            <a href="{{ route('categories.index') }}" class="text-blue-600 hover:underline text-sm mb-2 inline-block">
                ← Назад к категориям
            </a>
            <h1 class="text-3xl font-bold text-gray-900">Редактировать категорию</h1>
            <p class="text-gray-600 mt-2">Измени параметры категории "{{ $category->name }}"</p>
        </div>

        <!-- Ошибки -->
        @if($errors->any())
            <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-r-xl">
                <div class="flex items-center mb-2">
                    <svg class="w-5 h-5 text-red-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <p class="text-red-700 font-medium">Исправь ошибки:</p>
                </div>
                <ul class="list-disc list-inside text-sm text-red-600 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Форма -->
        <form action="{{ route('categories.update', $category) }}" method="POST" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
            @csrf
            @method('PUT')

            <!-- Название -->
            <div class="mb-6">
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                    Название категории <span class="text-red-500">*</span>
                </label>
                <input type="text"
                       id="name"
                       name="name"
                       value="{{ old('name', $category->name) }}"
                       required
                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                       placeholder="Например: Продукты">
            </div>

            <!-- Тип -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Тип категории <span class="text-red-500">*</span>
                </label>
                <div class="grid grid-cols-2 gap-4">
                    <label class="relative cursor-pointer">
                        <input type="radio" name="type" value="income" {{ old('type', $category->type->value) === 'income' ? 'checked' : '' }} required
                               class="peer sr-only">
                        <div class="p-4 border-2 border-gray-200 rounded-xl peer-checked:border-green-500 peer-checked:bg-green-50 transition">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">Доход</p>
                                    <p class="text-xs text-gray-500">Зарплата, подарки</p>
                                </div>
                            </div>
                        </div>
                    </label>

                    <label class="relative cursor-pointer">
                        <input type="radio" name="type" value="expense" {{ old('type', $category->type->value) === 'expense' ? 'checked' : '' }} required
                               class="peer sr-only">
                        <div class="p-4 border-2 border-gray-200 rounded-xl peer-checked:border-red-500 peer-checked:bg-red-50 transition">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">Расход</p>
                                    <p class="text-xs text-gray-500">Еда, транспорт</p>
                                </div>
                            </div>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Иконка -->
            <div class="mb-6">
                <label for="icon" class="block text-sm font-medium text-gray-700 mb-2">
                    Иконка (эмодзи)
                </label>
                <input type="text"
                       id="icon"
                       name="icon"
                       value="{{ old('icon', $category->icon) }}"
                       maxlength="2"
                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition text-2xl text-center"
                       placeholder="🛒">
                <p class="text-xs text-gray-500 mt-1">Вставь любой эмодзи</p>
            </div>

            <!-- Цвет -->
            <div class="mb-6">
                <label for="color" class="block text-sm font-medium text-gray-700 mb-2">
                    Цвет (для графиков)
                </label>
                <div class="flex items-center space-x-3">
                    <input type="color"
                           id="color"
                           name="color"
                           value="{{ old('color', $category->color ?? '#3B82F6') }}"
                           class="w-16 h-12 border border-gray-300 rounded-xl cursor-pointer">
                    <input type="text"
                           id="color_text"
                           value="{{ old('color', $category->color ?? '#3B82F6') }}"
                           readonly
                           class="flex-1 px-4 py-3 border border-gray-300 rounded-xl bg-gray-50 text-gray-600">
                </div>
            </div>

            <!-- Родительская категория -->
            <div class="mb-8">
                <label for="parent_id" class="block text-sm font-medium text-gray-700 mb-2">
                    Родительская категория
                </label>
                <select id="parent_id"
                        name="parent_id"
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                    <option value="">— Без родителя (верхний уровень) —</option>
                    @foreach($parentCategories as $parent)
                        <option value="{{ $parent->id }}" {{ old('parent_id', $category->parent_id) == $parent->id ? 'selected' : '' }}>
                            {{ $parent->name }}
                        </option>
                    @endforeach
                </select>
                <p class="text-xs text-gray-500 mt-1">Выбери, если это подкатегория</p>
            </div>

            <!-- Кнопки -->
            <div class="flex items-center space-x-4">
                <button type="submit"
                        class="flex-1 bg-blue-600 text-white px-6 py-3 rounded-xl hover:bg-blue-700 transition font-medium shadow-lg">
                    Сохранить изменения
                </button>
                <a href="{{ route('categories.index') }}"
                   class="px-6 py-3 border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 transition font-medium">
                    Отмена
                </a>
            </div>
        </form>
    </div>

    <script>
        // Синхронизация color picker и text input
        document.getElementById('color').addEventListener('input', function(e) {
            document.getElementById('color_text').value = e.target.value.toUpperCase();
        });
    </script>

</x-layout>
