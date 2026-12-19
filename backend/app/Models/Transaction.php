<?php

namespace App\Models;

use App\CategoryType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'wallet_id',
        'category_id',
        'type',
        'amount',
        'description',
        'date',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'type' => CategoryType::class,
        'date' => 'date',
    ];

    /**
     * Пользователь
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Кошелек
     */
    public function wallet(): BelongsTo
    {
        return $this->belongsTo(Wallet::class);
    }

    /**
     * Категория
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Форматированная сумма с знаком
     */
    public function getFormattedAmountAttribute(): string
    {
        $sign = $this->type === CategoryType::INCOME ? '+' : '-';
        $amount = number_format($this->amount, 2, ',', ' ');

        return "{$sign}{$amount} ₽";
    }

    /**
     * Форматированная дата
     */
    public function getFormattedDateAttribute(): string
    {
        return $this->date->format('d.m.Y');
    }
}
