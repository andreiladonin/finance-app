<?php

namespace App\Http\Controllers;

use App\Models\Goal;
use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class GoalController extends Controller
{
    /**
     * Список целей
     */
    public function index()
    {
        $goals = Goal::where('user_id', Auth::id())
            ->orderBy('is_completed')
            ->orderBy('created_at', 'desc')
            ->get();

        $totalSaved = (float) $goals->sum('current_amount');
        $totalTarget = (float) $goals->sum('target_amount');
        $completedGoals = $goals->where('is_completed', true)->count();

        return view('goals.index', compact('goals', 'totalSaved', 'totalTarget', 'completedGoals'));
    }

    /**
     * Форма создания
     */
    public function create()
    {
        $wallets = Wallet::where('user_id', Auth::id())->get();
        return view('goals.form', compact('wallets'));
    }

    /**
     * Сохранить цель
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'target_amount' => 'required|numeric|min:1',
            'current_amount' => 'nullable|numeric|min:0',
            'wallet_id' => 'nullable|exists:wallets,id',
            'icon' => 'nullable|string|max:50',
            'color' => ['nullable', 'string', 'max:7', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'deadline' => 'nullable|date|after:today',
            'description' => 'nullable|string|max:1000',
        ]);

        // Если привязан кошелёк — проверяем принадлежность
        if (!empty($validated['wallet_id'])) {
            $wallet = Wallet::where('id', $validated['wallet_id'])
                ->where('user_id', Auth::id())
                ->first();
            if (!$wallet) {
                return back()->withErrors(['wallet_id' => 'Кошелёк не найден']);
            }
        }

        Goal::create([
            'user_id' => Auth::id(),
            'name' => $validated['name'],
            'target_amount' => $validated['target_amount'],
            'current_amount' => $validated['current_amount'] ?? 0,
            'wallet_id' => $validated['wallet_id'] ?? null,
            'icon' => $validated['icon'] ?? null,
            'color' => $validated['color'] ?? null,
            'deadline' => $validated['deadline'] ?? null,
            'description' => $validated['description'] ?? null,
            'is_completed' => false,
        ]);

        return redirect()->route('goals.index')
            ->with('success', 'Цель создана! Начни копить 🎯');
    }

    /**
     * Форма редактирования
     */
    public function edit(Goal $goal)
    {
        if ($goal->user_id !== Auth::id()) {
            abort(403);
        }

        $wallets = Wallet::where('user_id', Auth::id())->get();
        return view('goals.form', compact('goal', 'wallets'));
    }

    /**
     * Обновить цель
     */
    public function update(Request $request, Goal $goal)
    {
        if ($goal->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'target_amount' => 'required|numeric|min:1',
            'current_amount' => 'nullable|numeric|min:0',
            'wallet_id' => 'nullable|exists:wallets,id',
            'icon' => 'nullable|string|max:50',
            'color' => ['nullable', 'string', 'max:7', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'deadline' => 'nullable|date',
            'description' => 'nullable|string|max:1000',
        ]);

        $validated['is_completed'] = ($validated['current_amount'] ?? 0) >= $validated['target_amount'];

        $goal->update($validated);

        return redirect()->route('goals.index')
            ->with('success', 'Цель обновлена!');
    }

    /**
     * Пополнить цель (быстрое действие)
     */
    public function contribute(Request $request, Goal $goal)
    {
        if ($goal->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01',
        ]);

        $newAmount = (float) $goal->current_amount + (float) $validated['amount'];

        DB::transaction(function () use ($goal, $validated, $newAmount) {
            $goal->update([
                'current_amount' => $newAmount,
                'is_completed' => $newAmount >= $goal->target_amount,
            ]);

            // Если привязан кошелёк — списываем с него
            if ($goal->wallet_id) {
                $goal->wallet->decrement('balance', $validated['amount']);
            }
        });

        return back()->with('success', "Пополнено на " . number_format($validated['amount'], 2, ',', ' ') . " ₽");
    }

    /**
     * Удалить цель
     */
    public function destroy(Goal $goal)
    {
        if ($goal->user_id !== Auth::id()) {
            abort(403);
        }

        $goal->delete();

        return back()->with('success', 'Цель удалена');
    }
}
