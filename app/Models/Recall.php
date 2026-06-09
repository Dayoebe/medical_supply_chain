<?php

namespace App\Models;

use App\Models\Concerns\LogsModelActivity;
use Database\Factories\RecallFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Recall extends Model
{
    /** @use HasFactory<RecallFactory> */
    use HasFactory, LogsModelActivity;

    protected $fillable = [
        'medicine_unit_id',
        'batch_id',
        'recalled_by',
        'reason',
        'status',
        'event_hash',
    ];

    public function medicineUnit(): BelongsTo
    {
        return $this->belongsTo(MedicineUnit::class);
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(Batch::class);
    }

    public function recalledBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recalled_by');
    }
}
