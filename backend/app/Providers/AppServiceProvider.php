<?php

namespace App\Providers;

use App\Models\User;
use App\Models\Wallet;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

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
        ResetPassword::createUrlUsing(static function (User $user, string $token): string {
            return rtrim(config('app.url'), '/').route('password.reset', [
                'token' => $token,
                'email' => $user->getEmailForPasswordReset(),
            ], absolute: false);
        });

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
