<?php

namespace App\Models;

use App\Models\Concerns\LogsModelActivity;
use Database\Factories\SuspiciousReportFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SuspiciousReport extends Model
{
    /** @use HasFactory<SuspiciousReportFactory> */
    use HasFactory, LogsModelActivity;

    protected $fillable = [
        'medicine_unit_id',
        'reported_by',
        'organization_id',
        'uuid_searched',
        'reason',
        'status',
        'event_hash',
    ];

    public function medicineUnit(): BelongsTo
    {
        return $this->belongsTo(MedicineUnit::class);
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reported_by');
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }
}
