<?php

namespace App\Http\Controllers;

use App\Services\Analytics\ChartService;
use App\Services\Analytics\SummaryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __construct(
        private SummaryService $summary,
        private ChartService $charts,
    ) {}

    /**
     * Страница дашборда.
     */
    public function index()
    {
        $userId = Auth::id();

        $summary = $this->summary->build($userId);
        $initialChartData = $this->charts->build($userId, 'month');

        return view('dashboard', array_merge($summary, [
            'initialChartData' => $initialChartData,
        ]));
    }

    /**
     * JSON API для обновления графиков без перезагрузки.
     */
    public function charts(Request $request)
    {
        $validated = $request->validate([
            'period' => 'nullable|in:week,month,year',
        ]);

        $period = $validated['period'] ?? 'month';

        return response()->json(
            $this->charts->build(Auth::id(), $period)
        );
    }
}
