<?php

namespace App\Policies;

use App\Models\DrugType;
use App\Models\User;

class DrugTypePolicy
{
    public function before(User $user, string $ability): ?bool
    {
        return $user->hasRole('super-admin') ? true : null;
    }

    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['regulator', 'manufacturer', 'pharmacy']);
    }

    public function view(User $user, DrugType $drugType): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $user->hasRole('regulator');
    }

    public function update(User $user, DrugType $drugType): bool
    {
        return $user->hasRole('regulator');
    }
}
