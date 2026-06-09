<?php

namespace App\Policies;

use App\Models\Recall;
use App\Models\User;

class RecallPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        return $user->hasRole('super-admin') ? true : null;
    }

    public function viewAny(User $user): bool
    {
        return $user->hasRole('regulator');
    }

    public function view(User $user, Recall $recall): bool
    {
        return $user->hasRole('regulator');
    }

    public function create(User $user): bool
    {
        return $user->hasRole('regulator');
    }
}
