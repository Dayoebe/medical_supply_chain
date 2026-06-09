<?php

namespace App\Models;

use App\Models\Concerns\LogsModelActivity;
use Database\Factories\MedicineUnitFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MedicineUnit extends Model
{
    /** @use HasFactory<MedicineUnitFactory> */
    use HasFactory, LogsModelActivity;

    protected $fillable = [
        'uuid',
        'drug_type_id',
        'batch_id',
        'manufacturer_id',
        'current_owner_id',
        'status',
        'qr_code_path',
        'sold_to_name',
        'sold_at',
        'event_hash',
    ];

    protected function casts(): array
    {
        return [
            'sold_at' => 'datetime',
        ];
    }

    public function drugType(): BelongsTo
    {
        return $this->belongsTo(DrugType::class);
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(Batch::class);
    }

    public function manufacturer(): BelongsTo
    {
        return $this->belongsTo(Organization::class, 'manufacturer_id');
    }

    public function currentOwner(): BelongsTo
    {
        return $this->belongsTo(Organization::class, 'current_owner_id');
    }

    public function transfers(): HasMany
    {
        return $this->hasMany(Transfer::class);
    }

    public function verificationLogs(): HasMany
    {
        return $this->hasMany(VerificationLog::class);
    }

    public function isExpired(): bool
    {
        return $this->batch->expiry_date->isPast();
    }
}
