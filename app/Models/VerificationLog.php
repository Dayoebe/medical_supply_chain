<?php

namespace App\Models;

use Database\Factories\VerificationLogFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VerificationLog extends Model
{
    /** @use HasFactory<VerificationLogFactory> */
    use HasFactory;

    protected $fillable = [
        'medicine_unit_id',
        'uuid_searched',
        'ip_address',
        'user_agent',
        'result_status',
    ];

    public function medicineUnit(): BelongsTo
    {
        return $this->belongsTo(MedicineUnit::class);
    }
}
