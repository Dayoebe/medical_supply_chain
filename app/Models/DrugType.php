<?php

namespace App\Models;

use App\Models\Concerns\LogsModelActivity;
use Database\Factories\DrugTypeFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DrugType extends Model
{
    /** @use HasFactory<DrugTypeFactory> */
    use HasFactory, LogsModelActivity;

    protected $fillable = [
        'name',
        'generic_name',
        'dosage_form',
        'strength',
        'description',
        'status',
        'created_by',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function licenses(): HasMany
    {
        return $this->hasMany(License::class);
    }

    public function batches(): HasMany
    {
        return $this->hasMany(Batch::class);
    }
}
