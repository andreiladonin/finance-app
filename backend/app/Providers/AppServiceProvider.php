<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\Wallet;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Срабатывает перед отрисовкой любого шаблона
        View::composer('*', function ($view) {

            if (auth()->check()) {
                $user = auth()->user();

                // 1. Баланс (проверяем, есть ли таблица Wallet)
                $totalBalance = 0.0;
                try {
                    $totalBalance = (float) Wallet::where('user_id', $user->id)
                        ->where('currency', 'RUB')
                        ->sum('balance');
                } catch (\Exception $e) {
                    // Если таблицы wallets еще нет, просто оставляем 0
                }

                // Передаем переменные во все шаблоны
                $view->with('totalBalance', $totalBalance);

            } else {
                // Для гостей передаем нули
                $view->with('totalBalance', 0);
            }
        });
    }
}
