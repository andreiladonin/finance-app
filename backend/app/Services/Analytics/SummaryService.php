<?php

namespace App\Services\Analytics;

use App\Models\Transaction;
use App\Models\Wallet;
use Carbon\Carbon;

class SummaryService
{
    /**
     * Собирает сводку для дашборда.
     */
    public function build(int $userId): array
    {
        $now = Carbon::now();
        $lastMonth = $now->copy()->subMonth();

        $monthlyIncome  = $this->sum($userId, 'income', $now->month, $now->year);
        $monthlyExpense = $this->sum($userId, 'expense', $now->month, $now->year);

        $lastIncome  = $this->sum($userId, 'income', $lastMonth->month, $lastMonth->year);
        $lastExpense = $this->sum($userId, 'expense', $lastMonth->month, $lastMonth->year);

        return [
            'totalBalance'     => (float) $this->totalBalance($userId),
            'monthlyIncome'    => $monthlyIncome,
            'monthlyExpense'   => $monthlyExpense,
            'incomeChange'     => $this->changePercent($monthlyIncome, $lastIncome),
            'expenseChange'    => $this->changePercent($monthlyExpense, $lastExpense),
            'recentTransactions' => $this->recentTransactions($userId),
        ];
    }

    private function totalBalance(int $userId): float
    {
        return (float) Wallet::where('user_id', $userId)
            ->where('currency', 'RUB')
            ->sum('balance');
    }

    private function sum(int $userId, string $type, int $month, int $year): float
    {
        return (float) Transaction::where('user_id', $userId)
            ->where('type', $type)
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->sum('amount');
    }

    private function changePercent(float $current, float $previous): float
    {
        return $previous > 0
            ? round((($current - $previous) / $previous) * 100, 1)
            : 0.0;
    }

    private function recentTransactions(int $userId)
    {
        return Transaction::where('user_id', $userId)
            ->with(['category', 'wallet'])
            ->orderBy('date', 'desc')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
    }
}
