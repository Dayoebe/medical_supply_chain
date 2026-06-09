<?php

namespace App\Models;

use App\Models\Concerns\LogsModelActivity;
use Database\Factories\LicenseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class License extends Model
{
    /** @use HasFactory<LicenseFactory> */
    use HasFactory, LogsModelActivity;

    protected $fillable = [
        'organization_id',
        'drug_type_id',
        'license_number',
        'license_type',
        'issued_at',
        'expires_at',
        'status',
        'issued_by',
        'event_hash',
    ];

    protected function casts(): array
    {
        return [
            'issued_at' => 'datetime',
            'expires_at' => 'date',
        ];
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function drugType(): BelongsTo
    {
        return $this->belongsTo(DrugType::class);
    }

    public function issuer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by');
    }

    public function isActive(): bool
    {
        return $this->status === 'active' && ! $this->expires_at->isPast();
    }
}
