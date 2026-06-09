<?php

namespace App\Models;

use App\Models\Concerns\LogsModelActivity;
use Database\Factories\OrganizationFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Organization extends Model
{
    /** @use HasFactory<OrganizationFactory> */
    use HasFactory, LogsModelActivity;

    protected $fillable = [
        'name',
        'type',
        'address',
        'phone',
        'email',
        'status',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function licenses(): HasMany
    {
        return $this->hasMany(License::class);
    }

    public function batches(): HasMany
    {
        return $this->hasMany(Batch::class, 'manufacturer_id');
    }

    public function ownedMedicineUnits(): HasMany
    {
        return $this->hasMany(MedicineUnit::class, 'current_owner_id');
    }

    public function manufacturedMedicineUnits(): HasMany
    {
        return $this->hasMany(MedicineUnit::class, 'manufacturer_id');
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }
}
