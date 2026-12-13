<?php

namespace App\Models;

use App\CategoryType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'type',
        'icon',
        'color',
        'parent_id',
    ];

    protected $casts = [
        'type' => CategoryType::class, // Автоматически преобразует строку в Enum
    ];

    // === СВЯЗИ ===

    // Категория принадлежит пользователю
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Родительская категория (если это подкатегория)
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    // Дочерние категории (если это родительская)
    public function children(): HasMany
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

//    // Транзакции этой категории
//    public function transactions(): HasMany
//    {
//        return $this->hasMany(Transaction::class);
//    }

    // === ХЕЛПЕРЫ (упрощают жизнь на фронтенде) ===

    // Проверка: это категория доходов?
    public function isIncome(): bool
    {
        return $this->type === CategoryType::INCOME;
    }

    // Проверка: это категория расходов?
    public function isExpense(): bool
    {
        return $this->type === CategoryType::EXPENSE;
    }

    // Проверка: это подкатегория?
    public function isSubcategory(): bool
    {
        return $this->parent_id !== null;
    }
}
