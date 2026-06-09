<?php

namespace App\Models;

use App\Models\Concerns\LogsModelActivity;
use Database\Factories\BatchFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Batch extends Model
{
    /** @use HasFactory<BatchFactory> */
    use HasFactory, LogsModelActivity;

    protected $fillable = [
        'drug_type_id',
        'manufacturer_id',
        'batch_number',
        'manufacture_date',
        'expiry_date',
        'quantity',
        'status',
        'event_hash',
    ];

    protected function casts(): array
    {
        return [
            'manufacture_date' => 'date',
            'expiry_date' => 'date',
        ];
    }

    public function drugType(): BelongsTo
    {
        return $this->belongsTo(DrugType::class);
    }

    public function manufacturer(): BelongsTo
    {
        return $this->belongsTo(Organization::class, 'manufacturer_id');
    }

    public function medicineUnits(): HasMany
    {
        return $this->hasMany(MedicineUnit::class);
    }
}
