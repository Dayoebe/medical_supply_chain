<?php

namespace App\Services;

use App\Models\Batch;
use App\Models\DrugType;
use App\Models\License;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Validation\ValidationException;

class BatchService
{
    public function __construct(private readonly AuditHashService $auditHashService) {}

    /**
     * @param  array{batch_number: string, manufacture_date: string, expiry_date: string, quantity: int}  $data
     */
    public function create(User $manufacturer, DrugType $drugType, array $data): Batch
    {
        if (! $manufacturer->hasRole('manufacturer') || ! $manufacturer->organization) {
            throw new AuthorizationException('Only manufacturers can create batches.');
        }

        if ($manufacturer->organization->type !== 'manufacturer' || ! $manufacturer->organization->isApproved()) {
            throw ValidationException::withMessages([
                'organization' => 'The manufacturer organization must be approved.',
            ]);
        }

        $hasLicense = License::query()
            ->where('organization_id', $manufacturer->organization_id)
            ->where('drug_type_id', $drugType->id)
            ->where('status', 'active')
            ->whereDate('expires_at', '>=', now()->toDateString())
            ->exists();

        if (! $hasLicense) {
            throw ValidationException::withMessages([
                'drug_type_id' => 'A valid manufacturing license is required for this drug type.',
            ]);
        }

        $batch = new Batch([
            'drug_type_id' => $drugType->id,
            'manufacturer_id' => $manufacturer->organization_id,
            'batch_number' => $data['batch_number'],
            'manufacture_date' => $data['manufacture_date'],
            'expiry_date' => $data['expiry_date'],
            'quantity' => $data['quantity'],
            'status' => 'created',
        ]);

        $batch->event_hash = $this->auditHashService->make('batch.created', [
            'drug_type_id' => $drugType->id,
            'manufacturer_id' => $manufacturer->organization_id,
            'batch_number' => $data['batch_number'],
            'quantity' => $data['quantity'],
        ]);
        $batch->save();

        $this->auditHashService->log('batch.created', $batch, $manufacturer, [
            'event_hash' => $batch->event_hash,
        ]);

        return $batch;
    }
}
