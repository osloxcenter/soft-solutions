<?php

namespace App\Policies;

use App\Models\Formation;
use App\Models\User;

class FormationPolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->canCreateContent(); // admin ou manager
    }

    public function update(User $user, Formation $formation): bool
    {
        return $user->isAdmin() || ($user->isManager() && $formation->user_id === $user->id);
    }

    public function delete(User $user, Formation $formation): bool
    {
        // Seul l'admin peut supprimer les données des autres utilisateurs
        return $user->isAdmin() || ($user->isManager() && $formation->user_id === $user->id);
    }
}