<?php

namespace App\Services;

use App\Models\Batch;
use App\Models\MedicineUnit;
use App\Models\Recall;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;

class RecallService
{
    public function __construct(private readonly AuditHashService $auditHashService) {}

    public function recallUnit(User $regulator, MedicineUnit $unit, string $reason): Recall
    {
        $this->ensureRegulator($regulator);

        return DB::transaction(function () use ($regulator, $unit, $reason) {
            $recall = new Recall([
                'medicine_unit_id' => $unit->id,
                'batch_id' => null,
                'recalled_by' => $regulator->id,
                'reason' => $reason,
                'status' => 'active',
            ]);
            $recall->event_hash = $this->auditHashService->make('medicine_unit.recalled', [
                'medicine_unit_id' => $unit->id,
                'reason' => $reason,
                'recalled_by' => $regulator->id,
            ], $unit->event_hash);
            $recall->save();

            $unit->status = 'recalled';
            $unit->event_hash = $recall->event_hash;
            $unit->save();

            $this->auditHashService->log('medicine_unit.recalled', $recall, $regulator, [
                'event_hash' => $recall->event_hash,
            ]);

            return $recall;
        });
    }

    public function recallBatch(User $regulator, Batch $batch, string $reason): Recall
    {
        $this->ensureRegulator($regulator);

        return DB::transaction(function () use ($regulator, $batch, $reason) {
            $recall = new Recall([
                'medicine_unit_id' => null,
                'batch_id' => $batch->id,
                'recalled_by' => $regulator->id,
                'reason' => $reason,
                'status' => 'active',
            ]);
            $recall->event_hash = $this->auditHashService->make('batch.recalled', [
                'batch_id' => $batch->id,
                'reason' => $reason,
                'recalled_by' => $regulator->id,
            ], $batch->event_hash);
            $recall->save();

            $batch->status = 'recalled';
            $batch->event_hash = $recall->event_hash;
            $batch->save();

            $batch->medicineUnits()->update([
                'status' => 'recalled',
                'event_hash' => $recall->event_hash,
                'updated_at' => now(),
            ]);

            $this->auditHashService->log('batch.recalled', $recall, $regulator, [
                'event_hash' => $recall->event_hash,
            ]);

            return $recall;
        });
    }

    private function ensureRegulator(User $user): void
    {
        if (! $user->hasRole('regulator')) {
            throw new AuthorizationException('Only regulators can recall medicine units or batches.');
        }
    }
}
