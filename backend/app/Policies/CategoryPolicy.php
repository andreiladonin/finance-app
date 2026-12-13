<?php

namespace App\Policies;

use App\Models\Category;
use App\Models\User;

class CategoryPolicy
{
    // Кто может просматривать?
    public function view(User $user, Category $category): bool
    {
        return $category->user_id === $user->id;
    }

    // Кто может редактировать?
    public function update(User $user, Category $category): bool
    {
        return $category->user_id === $user->id;
    }

    // Кто может удалять?
    public function delete(User $user, Category $category): bool
    {
        return $category->user_id === $user->id;
    }
}
