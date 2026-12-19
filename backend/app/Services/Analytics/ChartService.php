<?php

namespace App\Services\Analytics;

use App\Models\Transaction;
use Carbon\CarbonImmutable;

class ChartService
{
    /**
     * @param  'week'|'month'|'year'  $period
     * @return array{
     *     expenseCategories: array{labels: list<string>, data: list<float>, colors: list<string>},
     *     monthlyStats: array{labels: list<string>, income: list<float>, expense: list<float>}
     * }
     */
    public function build(int $userId, string $period = 'month'): array
    {
        $today = CarbonImmutable::today();
        $start = match ($period) {
            'week' => $today->startOfWeek(CarbonImmutable::MONDAY),
            'year' => $today->startOfYear(),
            default => $today->startOfMonth(),
        };
        $endExclusive = match ($period) {
            'week' => $start->addWeek(),
            'year' => $start->addYear(),
            default => $start->addMonth(),
        };

        return [
            'expenseCategories' => $this->expenseByCategory($userId, $start, $endExclusive),
            'monthlyStats' => $this->statsSeries($userId, $period, $start, $endExclusive),
        ];
    }

    private function expenseByCategory(int $userId, CarbonImmutable $start, CarbonImmutable $endExclusive): array
    {
        $rows = Transaction::where('transactions.user_id', $userId)
            ->where('transactions.type', 'expense')
            ->where('transactions.date', '>=', $start->toDateString())
            ->where('transactions.date', '<', $endExclusive->toDateString())
            ->leftJoin('categories', 'transactions.category_id', '=', 'categories.id')
            ->select('categories.name', 'categories.color')
            ->selectRaw('SUM(transactions.amount) as total')
            ->groupBy('categories.id', 'categories.name', 'categories.color')
            ->orderByDesc('total')
            ->orderBy('categories.id')
            ->toBase()
            ->get();

        $labels = $data = $colors = [];
        foreach ($rows as $row) {
            $labels[] = $row->name ?? 'Без категории';
            $data[] = round((float) $row->total, 2);
            $colors[] = $row->color ?? '#9CA3AF';
        }

        return compact('labels', 'data', 'colors');
    }

    private function statsSeries(int $userId, string $period, CarbonImmutable $start, CarbonImmutable $endExclusive): array
    {
        if ($period === 'month') {
            $start = $start->subMonths(5);
        }

        $daily = $period === 'week';
        $totals = Transaction::where('user_id', $userId)
            ->where('date', '>=', $start->toDateString())
            ->where('date', '<', $endExclusive->toDateString())
            ->selectRaw('SUBSTR(date, 1, ?) as bucket', [$daily ? 10 : 7])
            ->selectRaw("SUM(CASE WHEN type = 'income' THEN amount ELSE 0 END) as income")
            ->selectRaw("SUM(CASE WHEN type = 'expense' THEN amount ELSE 0 END) as expense")
            ->groupBy('bucket')
            ->toBase()
            ->get()
            ->keyBy('bucket');

        $weekdays = ['Пн', 'Вт', 'Ср', 'Чт', 'Пт', 'Сб', 'Вс'];
        $labels = $income = $expense = [];
        for ($date = $start; $date < $endExclusive; $date = $daily ? $date->addDay() : $date->addMonth()) {
            $key = $date->format($daily ? 'Y-m-d' : 'Y-m');
            $labels[] = match ($period) {
                'week' => $weekdays[$date->dayOfWeekIso - 1],
                'year' => $date->format('M'),
                default => $date->format('M Y'),
            };
            $income[] = round((float) ($totals[$key]->income ?? 0), 2);
            $expense[] = round((float) ($totals[$key]->expense ?? 0), 2);
        }

        return compact('labels', 'income', 'expense');
    }
}
