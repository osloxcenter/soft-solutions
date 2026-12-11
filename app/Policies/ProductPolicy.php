<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;

class ProductPolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->canCreateContent(); // admin ou manager
    }

    public function update(User $user, Product $product): bool
    {
        return $user->isAdmin() || ($user->isManager() && $product->user_id === $user->id);
    }

    public function delete(User $user, Product $product): bool
    {
        // Seul l'admin peut supprimer les données des autres utilisateurs
        return $user->isAdmin() || ($user->isManager() && $product->user_id === $user->id);
    }
}