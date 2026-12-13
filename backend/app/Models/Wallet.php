<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Wallet extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'balance',
        'currency',
        'icon',
        'color',
        'is_default',
    ];

    protected $casts = [
        'balance' => 'decimal:2',
        'is_default' => 'boolean',
    ];

    /**
     * Пользователь, которому принадлежит кошелек
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Транзакции кошелька
     */
//    public function transactions(): HasMany
//    {
//        return $this->hasMany(Transaction::class);
//    }

    /**
     * Форматированный баланс с валютой
     */
    public function getFormattedBalanceAttribute(): string
    {
        $symbols = [
            'RUB' => '₽',
            'USD' => '$',
            'EUR' => '€',
        ];

        $symbol = $symbols[$this->currency] ?? $this->currency;
        $balance = number_format($this->balance, 2, ',', ' ');

        return "{$balance} {$symbol}";
    }

    /**
     * При создании кошелька, если он первый — делаем его по умолчанию
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($wallet) {
            // Если это первый кошелек пользователя — делаем его основным
            if (!static::where('user_id', $wallet->user_id)->exists()) {
                $wallet->is_default = true;
            }

            // Если пользователь ставит этот кошелек основным — снимаем флаг с других
            if ($wallet->is_default) {
                static::where('user_id', $wallet->user_id)
                    ->where('id', '!=', $wallet->id)
                    ->update(['is_default' => false]);
            }
        });
    }
}
