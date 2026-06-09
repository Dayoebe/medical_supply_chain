<?php

namespace App\Policies;

use App\Models\Transfer;
use App\Models\User;

class TransferPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        return $user->hasRole('super-admin') ? true : null;
    }

    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['regulator', 'manufacturer', 'pharmacy']);
    }

    public function view(User $user, Transfer $transfer): bool
    {
        return $user->hasRole('regulator')
            || $user->organization_id === $transfer->from_organization_id
            || $user->organization_id === $transfer->to_organization_id;
    }

    public function accept(User $user, Transfer $transfer): bool
    {
        return $user->hasRole('pharmacy')
            && $user->organization_id === $transfer->to_organization_id
            && $transfer->status === 'pending';
    }

    public function reject(User $user, Transfer $transfer): bool
    {
        return $this->accept($user, $transfer);
    }
}
