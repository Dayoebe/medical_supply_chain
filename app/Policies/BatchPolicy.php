<?php

namespace App\Policies;

use App\Models\Batch;
use App\Models\User;

class BatchPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        return $user->hasRole('super-admin') ? true : null;
    }

    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['regulator', 'manufacturer']);
    }

    public function view(User $user, Batch $batch): bool
    {
        return $user->hasRole('regulator')
            || ($user->hasRole('manufacturer') && $user->organization_id === $batch->manufacturer_id);
    }

    public function create(User $user): bool
    {
        return $user->hasRole('manufacturer') && $user->organization?->type === 'manufacturer';
    }

    public function generateUnits(User $user, Batch $batch): bool
    {
        return $user->hasRole('manufacturer') && $user->organization_id === $batch->manufacturer_id;
    }
}
