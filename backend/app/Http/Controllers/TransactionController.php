<?php

namespace App\Http\Controllers;

use App\CategoryType;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    /**
     * Список транзакций
     */
    public function index(Request $request)
    {
        $userId = Auth::id();

        // Получаем все транзакции пользователя с связями
        $query = Transaction::where('user_id', $userId)
            ->with(['wallet', 'category'])
            ->orderBy('date', 'desc')
            ->orderBy('created_at', 'desc');

        // Фильтр по типу (доход/расход)
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Фильтр по кошельку
        if ($request->filled('wallet_id')) {
            $query->where('wallet_id', $request->wallet_id);
        }

        // Фильтр по дате
        if ($request->filled('date_from')) {
            $query->where('date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('date', '<=', $request->date_to);
        }

        $transactions = $query->paginate(20);

        // Кошельки для фильтра
        $wallets = Wallet::where('user_id', $userId)->get();

        // Суммы для статистики
        $totalIncome = (float) Transaction::where('user_id', $userId)
            ->where('type', 'income')
            ->sum('amount');

        $totalExpense = (float) Transaction::where('user_id', $userId)
            ->where('type', 'expense')
            ->sum('amount');

        return view('transactions.index', compact(
            'transactions',
            'wallets',
            'totalIncome',
            'totalExpense'
        ));
    }

    /**
     * Форма создания транзакции
     */
    public function create(Request $request)
    {
        $userId = Auth::id();

        $type = $request->query('type', 'expense');
        $wallets = Wallet::where('user_id', $userId)->get();
        $categories = Category::where('user_id', $userId)
            ->where('type', $type)
            ->get();

        return view('transactions.form', compact('type', 'wallets', 'categories'));
    }

    /**
     * Сохранить транзакцию
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => ['required', 'in:income,expense'],
            'wallet_id' => 'required|exists:wallets,id',
            'category_id' => 'nullable|exists:categories,id',
            'amount' => 'required|numeric|min:0.01',
            'description' => 'nullable|string|max:500',
            'date' => 'required|date',
        ]);

        // Проверка: кошелек принадлежит пользователю
        $wallet = Wallet::where('id', $validated['wallet_id'])
            ->where('user_id', Auth::id())
            ->first();

        if (! $wallet) {
            return back()->withErrors(['wallet_id' => 'Кошелек не найден']);
        }

        // Проверка: категория принадлежит пользователю и соответствует типу
        if (! empty($validated['category_id'])) {
            $category = Category::where('id', $validated['category_id'])
                ->where('user_id', Auth::id())
                ->where('type', $validated['type'])
                ->first();

            if (! $category) {
                return back()->withErrors(['category_id' => 'Категория не найдена или не соответствует типу']);
            }
        }

        // Создаем транзакцию в транзакции БД (чтобы обновить баланс кошелька)
        DB::transaction(function () use ($validated, $wallet) {
            // Создаем транзакцию
            $transaction = Transaction::create([
                'user_id' => Auth::id(),
                'wallet_id' => $wallet->id,
                'category_id' => $validated['category_id'] ?? null,
                'type' => $validated['type'],
                'amount' => $validated['amount'],
                'description' => $validated['description'] ?? null,
                'date' => $validated['date'],
            ]);

            // Обновляем баланс кошелька
            if ($transaction->type === CategoryType::INCOME) {
                $wallet->increment('balance', $transaction->amount);
            } else {
                $wallet->decrement('balance', $transaction->amount);
            }
        });

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Транзакция успешно добавлена!');
    }

    /**
     * Форма редактирования транзакции
     */
    public function edit(Transaction $transaction)
    {
        if ($transaction->user_id !== Auth::id()) {
            abort(403, 'Доступ запрещен');
        }

        $userId = Auth::id();
        $wallets = Wallet::where('user_id', $userId)->get();
        $categories = Category::where('user_id', $userId)
            ->where('type', $transaction->type)
            ->get();

        return view('transactions.form', compact(
            'transaction',
            'wallets',
            'categories'
        ));
    }

    /**
     * Обновить транзакцию
     */
    public function update(Request $request, Transaction $transaction)
    {
        if ($transaction->user_id !== Auth::id()) {
            abort(403, 'Доступ запрещен');
        }

        $validated = $request->validate([
            'type' => ['required', 'in:income,expense'],
            'wallet_id' => 'required|exists:wallets,id',
            'category_id' => 'nullable|exists:categories,id',
            'amount' => 'required|numeric|min:0.01',
            'description' => 'nullable|string|max:500',
            'date' => 'required|date',
        ]);

        // Проверка: кошелек принадлежит пользователю
        $wallet = Wallet::where('id', $validated['wallet_id'])
            ->where('user_id', Auth::id())
            ->first();

        if (! $wallet) {
            return back()->withErrors(['wallet_id' => 'Кошелек не найден']);
        }

        // Проверка: категория принадлежит пользователю
        if (! empty($validated['category_id'])) {
            $category = Category::where('id', $validated['category_id'])
                ->where('user_id', Auth::id())
                ->where('type', $validated['type'])
                ->first();

            if (! $category) {
                return back()->withErrors(['category_id' => 'Категория не найдена']);
            }
        }

        // Обновляем в транзакции БД
        DB::transaction(function () use ($validated, $wallet, $transaction) {
            // Возвращаем старый баланс кошелька
            if ($transaction->type === CategoryType::INCOME) {
                $transaction->wallet->decrement('balance', $transaction->amount);
            } else {
                $transaction->wallet->increment('balance', $transaction->amount);
            }

            // Обновляем транзакцию
            $transaction->update($validated);

            // Применяем новый баланс
            if ($transaction->type === CategoryType::INCOME) {
                $wallet->increment('balance', $transaction->amount);
            } else {
                $wallet->decrement('balance', $transaction->amount);
            }
        });

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Транзакция обновлена!');
    }

    /**
     * Удалить транзакцию
     */
    public function destroy(Transaction $transaction)
    {
        if ($transaction->user_id !== Auth::id()) {
            abort(403, 'Доступ запрещен');
        }

        // Возвращаем баланс кошелька
        DB::transaction(function () use ($transaction) {
            if ($transaction->type === CategoryType::INCOME) {
                $transaction->wallet->decrement('balance', $transaction->amount);
            } else {
                $transaction->wallet->increment('balance', $transaction->amount);
            }

            $transaction->delete();
        });

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Транзакция удалена!');
    }
}
