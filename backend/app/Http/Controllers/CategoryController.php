<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\CategoryType;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Список категорий
     */
    /**
     * Список категорий
     */
    public function index()
    {
        $userId = auth()->id();

        // Получаем все категории пользователя
        $categories = Category::where('user_id', $userId)->get();

        // Группируем по типу
        $incomeCategories = $categories->where('type', CategoryType::INCOME);
        $expenseCategories = $categories->where('type', CategoryType::EXPENSE);

        return view('categories.index', compact('categories', 'incomeCategories', 'expenseCategories'));
    }
    /**
     * Показать форму создания категории
     */
    public function create()
    {
        $parentCategories = Category::where('user_id', auth()->id())
            ->whereNull('parent_id')
            ->get();

        return view('categories.form', compact('parentCategories'));
    }

    /**
     * Сохранить новую категорию
     */
    public function store(Request $request)
    {
        // 1. Валидация
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => ['required', 'in:income,expense'],
            'icon' => 'nullable|string|max:50',
            'color' => ['nullable', 'string', 'max:7', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'parent_id' => 'nullable|exists:categories,id',
        ]);

        // 2. Проверка: родительская категория должна принадлежать текущему пользователю
        if (!empty($validated['parent_id'])) {
            $parent = Category::where('id', $validated['parent_id'])
                ->where('user_id', auth()->id())
                ->first();

            if (!$parent) {
                return back()->withErrors(['parent_id' => 'Родительская категория не найдена']);
            }
        }

        // 3. Создание
        Category::create([
            'user_id' => auth()->id(),
            'name' => $validated['name'],
            'type' => CategoryType::from($validated['type']),
            'icon' => $validated['icon'] ?? null,
            'color' => $validated['color'] ?? null,
            'parent_id' => $validated['parent_id'] ?? null,
        ]);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Категория успешно создана!');
    }

    /**
     * Показать форму редактирования категории
     */
    public function edit(Category $category)
    {
        // Проверка: категория принадлежит текущему пользователю
        if ($category->user_id !== auth()->id()) {
            abort(403, 'Доступ запрещен');
        }

        $parentCategories = Category::where('user_id', auth()->id())
            ->whereNull('parent_id')
            ->where('id', '!=', $category->id) // Исключаем саму категорию
            ->get();

        return view('categories.form', compact('category', 'parentCategories'));
    }

    /**
     * Обновить категорию
     */
    public function update(Request $request, Category $category)
    {
        // 1. Проверка: категория принадлежит текущему пользователю
        if ($category->user_id !== auth()->id()) {
            abort(403, 'Доступ запрещен');
        }

        // 2. Валидация
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => ['required', 'in:income,expense'],
            'icon' => 'nullable|string|max:50',
            'color' => ['nullable', 'string', 'max:7', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'parent_id' => 'nullable|exists:categories,id',
        ]);

        // 3. Проверка: родительская категория должна принадлежать текущему пользователю
        if (!empty($validated['parent_id'])) {
            // Нельзя сделать категорию родителем самой себя
            if ($validated['parent_id'] == $category->id) {
                return back()->withErrors(['parent_id' => 'Категория не может быть родителем самой себя']);
            }

            $parent = Category::where('id', $validated['parent_id'])
                ->where('user_id', auth()->id())
                ->first();

            if (!$parent) {
                return back()->withErrors(['parent_id' => 'Родительская категория не найдена']);
            }
        }

        // 4. Обновление
        $category->update([
            'name' => $validated['name'],
            'type' => CategoryType::from($validated['type']),
            'icon' => $validated['icon'] ?? null,
            'color' => $validated['color'] ?? null,
            'parent_id' => $validated['parent_id'] ?? null,
        ]);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Категория успешно обновлена!');
    }

    /**
     * Удалить категорию
     */
    public function destroy(Category $category)
    {
        // Проверка: категория принадлежит текущему пользователю
        if ($category->user_id !== auth()->id()) {
            abort(403, 'Доступ запрещен');
        }

        $category->delete();

        return redirect()
            ->route('categories.index')
            ->with('success', 'Категория удалена!');
    }
}
