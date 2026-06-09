<?php

namespace App\Policies;

use App\Models\Organization;
use App\Models\User;

class OrganizationPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        return $user->hasRole('super-admin') ? true : null;
    }

    public function viewAny(User $user): bool
    {
        return $user->hasRole('regulator');
    }

    public function view(User $user, Organization $organization): bool
    {
        return $user->hasRole('regulator') || $user->organization_id === $organization->id;
    }

    public function create(User $user): bool
    {
        return $user->hasRole('regulator');
    }

    public function update(User $user, Organization $organization): bool
    {
        return $user->hasRole('regulator');
    }
}
