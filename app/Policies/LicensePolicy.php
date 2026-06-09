<?php

namespace App\Policies;

use App\Models\License;
use App\Models\User;

class LicensePolicy
{
    public function before(User $user, string $ability): ?bool
    {
        return $user->hasRole('super-admin') ? true : null;
    }

    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['regulator', 'manufacturer', 'pharmacy']);
    }

    public function view(User $user, License $license): bool
    {
        return $user->hasRole('regulator') || $user->organization_id === $license->organization_id;
    }

    public function create(User $user): bool
    {
        return $user->hasRole('regulator');
    }

    public function revoke(User $user, License $license): bool
    {
        return $user->hasRole('regulator');
    }

    public function prolong(User $user, License $license): bool
    {
        return $user->hasRole('regulator');
    }
}
