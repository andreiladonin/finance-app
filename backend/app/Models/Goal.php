<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Goal extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'wallet_id',
        'name',
        'target_amount',
        'current_amount',
        'icon',
        'color',
        'deadline',
        'description',
        'is_completed',
    ];

    protected $casts = [
        'target_amount' => 'decimal:2',
        'current_amount' => 'decimal:2',
        'deadline' => 'date',
        'is_completed' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function wallet(): BelongsTo
    {
        return $this->belongsTo(Wallet::class);
    }

    /**
     * Процент выполнения цели
     */
    public function getProgressAttribute(): float
    {
        if ($this->target_amount <= 0) {
            return 0;
        }
        return min(100, round(($this->current_amount / $this->target_amount) * 100, 1));
    }

    /**
     * Сколько осталось накопить
     */
    public function getRemainingAttribute(): float
    {
        return max(0, (float) $this->target_amount - (float) $this->current_amount);
    }

    /**
     * Отформатированный прогресс
     */
    public function getFormattedProgressAttribute(): string
    {
        return "{$this->progress}%";
    }

    /**
     * Дней осталось до дедлайна
     */
    public function getDaysLeftAttribute(): ?int
    {
        if (!$this->deadline) {
            return null;
        }
        return max(0, now()->diffInDays($this->deadline, false));
    }
}