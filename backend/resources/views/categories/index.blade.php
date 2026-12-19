<x-layout title="Категории - FinanceApp" >

    <!-- Заголовок и кнопка создания -->
    <div class="section-heading mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Категории</h1>
            <p class="text-gray-600 mt-2">Управляй категориями доходов и расходов</p>
        </div>
        <a href="{{ route('categories.create') }}"
           class="inline-flex items-center space-x-2 bg-blue-600 text-white px-6 py-3 rounded-xl hover:bg-blue-700 transition shadow-lg">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            <span class="font-medium">Создать категорию</span>
        </a>
    </div>

    <!-- Уведомление об успехе -->
    @if(session('success'))
        <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-r-xl">
            <div class="flex items-center">
                <svg class="w-5 h-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                <p class="text-green-700">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    <!-- Категории доходов -->
    <div class="mb-8">
        <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center max-md:mb-3 max-md:text-lg">
            <span class="w-3 h-3 bg-green-500 rounded-full mr-2"></span>
            Доходы
        </h2>

        @if($incomeCategories->isEmpty())
            <div class="bg-white rounded-2xl p-8 text-center border border-gray-100">
                <p class="text-gray-500">Нет категорий доходов</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 max-md:gap-3">
                @foreach($incomeCategories as $category)
                    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition max-md:p-3 max-md:[overflow-wrap:anywhere]">
                        <div class="flex items-start justify-between mb-4 max-md:items-center max-md:mb-0 max-md:gap-2">
                            <div class="flex items-center space-x-3">
                                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center max-md:size-11 max-md:shrink-0 max-md:overflow-hidden">
                                    <span class="text-2xl">{{ $category->icon ?? '💰' }}</span>
                                </div>
                                <div>
                                    <h3 class="font-bold text-gray-900">{{ $category->name }}</h3>
                                    @if($category->isSubcategory())
                                        <p class="text-xs text-gray-500">Подкатегория: {{ $category->parent->name }}</p>
                                    @endif
                                </div>
                            </div>

                            <!-- Меню действий (Alpine.js) -->
                            <div x-data="{ open: false }" class="relative">
                                <button @click="open = !open" @click.away="open = false"
                                        class="text-gray-400 hover:text-gray-600 p-1 rounded-lg hover:bg-gray-100 transition max-md:p-3">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path>
                                    </svg>
                                </button>

                                <div x-show="open"
                                     x-transition
                                     class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-gray-200 py-1 z-20">
                                    <a href="{{ route('categories.edit', $category) }}"
                                       class="block px-4 py-3 text-sm text-gray-700 hover:bg-gray-50">
                                        ✏️ Редактировать
                                    </a>
                                    <form action="{{ route('categories.destroy', $category) }}" method="POST"
                                          onsubmit="return confirm('Удалить категорию \'{{ $category->name }}\'?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="block w-full text-left px-4 py-3 text-sm text-red-600 hover:bg-red-50">
                                            🗑️ Удалить
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Подкатегории -->
                        @if($category->children->isNotEmpty())
                            <div class="mt-4 pt-4 border-t border-gray-100 max-md:mt-3 max-md:pt-3">
                                <p class="text-xs text-gray-500 mb-2">Подкатегории:</p>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($category->children as $child)
                                        <span class="text-xs bg-gray-100 text-gray-700 px-2 py-1 rounded-lg">
                                            {{ $child->name }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Категории расходов -->
    <div>
        <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center max-md:mb-3 max-md:text-lg">
            <span class="w-3 h-3 bg-red-500 rounded-full mr-2"></span>
            Расходы
        </h2>

        @if($expenseCategories->isEmpty())
            <div class="bg-white rounded-2xl p-8 text-center border border-gray-100">
                <p class="text-gray-500">Нет категорий расходов</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 max-md:gap-3">
                @foreach($expenseCategories as $category)
                    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition max-md:p-3 max-md:[overflow-wrap:anywhere]">
                        <div class="flex items-start justify-between mb-4 max-md:items-center max-md:mb-0 max-md:gap-2">
                            <div class="flex items-center space-x-3">
                                <div class="w-12 h-12 rounded-xl flex items-center justify-center max-md:size-11 max-md:shrink-0 max-md:overflow-hidden"
                                     style="background-color: {{ $category->color ?? '#FEE2E2' }}20">
                                    <span class="text-2xl">{{ $category->icon ?? '💸' }}</span>
                                </div>
                                <div>
                                    <h3 class="font-bold text-gray-900">{{ $category->name }}</h3>
                                    @if($category->isSubcategory())
                                        <p class="text-xs text-gray-500">Подкатегория: {{ $category->parent->name }}</p>
                                    @endif
                                </div>
                            </div>

                            <!-- Меню действий (Alpine.js) -->
                            <div x-data="{ open: false }" class="relative">
                                <button @click="open = !open" @click.away="open = false"
                                        class="text-gray-400 hover:text-gray-600 p-1 rounded-lg hover:bg-gray-100 transition max-md:p-3">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path>
                                    </svg>
                                </button>

                                <div x-show="open"
                                     x-transition
                                     class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-gray-200 py-1 z-20">
                                    <a href="{{ route('categories.edit', $category) }}"
                                       class="block px-4 py-3 text-sm text-gray-700 hover:bg-gray-50">
                                        ✏️ Редактировать
                                    </a>
                                    <form action="{{ route('categories.destroy', $category) }}" method="POST"
                                          onsubmit="return confirm('Удалить категорию \'{{ $category->name }}\'?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="block w-full text-left px-4 py-3 text-sm text-red-600 hover:bg-red-50">
                                            🗑️ Удалить
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Подкатегории -->
                        @if($category->children->isNotEmpty())
                            <div class="mt-4 pt-4 border-t border-gray-100 max-md:mt-3 max-md:pt-3">
                                <p class="text-xs text-gray-500 mb-2">Подкатегории:</p>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($category->children as $child)
                                        <span class="text-xs bg-gray-100 text-gray-700 px-2 py-1 rounded-lg">
                                            {{ $child->name }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>

</x-layout>
