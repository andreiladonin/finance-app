<?php

namespace App\Http\Controllers;

use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class WalletController extends Controller
{
    /**
     * Список кошельков
     */
    public function index()
    {
        $wallets = Wallet::where('user_id', Auth::id())->get();


        return view('wallets.index', compact('wallets'));
    }
    /**
     * Форма создания кошелька
     */
    public function create()
    {
        return view('wallets.form');
    }

    /**
     * Сохранить кошелек
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'balance' => 'nullable|numeric|min:0',
            'currency' => 'required|string|in:RUB,USD,EUR',
            'icon' => 'nullable|string|max:50',
            'color' => ['nullable', 'string', 'max:7', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'is_default' => 'nullable|boolean',
        ]);

        Wallet::create([
            'user_id' => Auth::id(),
            'name' => $validated['name'],
            'balance' => $validated['balance'] ?? 0,
            'currency' => $validated['currency'],
            'icon' => $validated['icon'] ?? null,
            'color' => $validated['color'] ?? null,
            'is_default' => $validated['is_default'] ?? false,
        ]);

        return redirect()
            ->route('wallets.index')
            ->with('success', 'Кошелек успешно создан!');
    }

    /**
     * Форма редактирования кошелька
     */
    public function edit(Wallet $wallet)
    {
        if ($wallet->user_id !== Auth::id()) {
            abort(403, 'Доступ запрещен');
        }

        return view('wallets.form', compact('wallet'));
    }

    /**
     * Обновить кошелек
     */
    public function update(Request $request, Wallet $wallet)
    {
        if ($wallet->user_id !== Auth::id()) {
            abort(403, 'Доступ запрещен');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'balance' => 'nullable|numeric|min:0',
            'currency' => 'required|string|in:RUB,USD,EUR',
            'icon' => 'nullable|string|max:50',
            'color' => ['nullable', 'string', 'max:7', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'is_default' => 'nullable|boolean',
        ]);

        $wallet->update($validated);

        return redirect()
            ->route('wallets.index')
            ->with('success', 'Кошелек обновлен!');
    }

    /**
     * Удалить кошелек
     */
    public function destroy(Wallet $wallet)
    {
        if ($wallet->user_id !== Auth::id()) {
            abort(403, 'Доступ запрещен');
        }

        // Нельзя удалить последний кошелек
        $walletsCount = Wallet::where('user_id', Auth::id())->count();
        if ($walletsCount <= 1) {
            return back()->withErrors(['wallet' => 'Нельзя удалить последний кошелек']);
        }

        // Нельзя удалить кошелек с транзакциями (пока заглушка)
        // if ($wallet->transactions()->count() > 0) {
        //     return back()->withErrors(['wallet' => 'Нельзя удалить кошелек с транзакциями']);
        // }

        $wallet->delete();

        return redirect()
            ->route('wallets.index')
            ->with('success', 'Кошелек удален!');
    }
}
