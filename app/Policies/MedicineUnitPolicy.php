<?php

namespace App\Policies;

use App\Models\MedicineUnit;
use App\Models\User;

class MedicineUnitPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        return $user->hasRole('super-admin') ? true : null;
    }

    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['regulator', 'manufacturer', 'pharmacy']);
    }

    public function view(User $user, MedicineUnit $medicineUnit): bool
    {
        return $user->hasRole('regulator')
            || ($user->hasRole('manufacturer') && $user->organization_id === $medicineUnit->manufacturer_id)
            || ($user->hasRole('pharmacy') && $user->organization_id === $medicineUnit->current_owner_id);
    }

    public function transfer(User $user, MedicineUnit $medicineUnit): bool
    {
        return $user->hasRole('manufacturer')
            && $user->organization_id === $medicineUnit->current_owner_id
            && in_array($medicineUnit->status, ['created', 'received'], true);
    }

    public function dispense(User $user, MedicineUnit $medicineUnit): bool
    {
        return $user->hasRole('pharmacy')
            && $user->organization_id === $medicineUnit->current_owner_id
            && $medicineUnit->status === 'received';
    }

    public function recall(User $user, MedicineUnit $medicineUnit): bool
    {
        return $user->hasRole('regulator');
    }

    public function reportSuspicious(User $user, MedicineUnit $medicineUnit): bool
    {
        return $user->hasAnyRole(['manufacturer', 'pharmacy'])
            && $user->organization_id !== null;
    }
}
