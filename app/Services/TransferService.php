<?php

namespace App\Services;

use App\Models\MedicineUnit;
use App\Models\Organization;
use App\Models\SuspiciousReport;
use App\Models\Transfer;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransferService
{
    public function __construct(private readonly AuditHashService $auditHashService) {}

    public function initiateToPharmacy(User $initiator, MedicineUnit $unit, Organization $pharmacy): Transfer
    {
        if (! $initiator->hasRole('manufacturer') || ! $initiator->organization) {
            throw new AuthorizationException('Only manufacturers can initiate pharmacy transfers.');
        }

        if ($unit->current_owner_id !== $initiator->organization_id) {
            throw new AuthorizationException('Only the current owner can transfer this medicine unit.');
        }

        if ($pharmacy->type !== 'pharmacy' || ! $pharmacy->isApproved()) {
            throw ValidationException::withMessages(['to_organization_id' => 'Select an approved pharmacy.']);
        }

        $this->ensureTransferable($unit);

        return DB::transaction(function () use ($initiator, $unit, $pharmacy) {
            $transfer = new Transfer([
                'medicine_unit_id' => $unit->id,
                'from_organization_id' => $initiator->organization_id,
                'to_organization_id' => $pharmacy->id,
                'initiated_by' => $initiator->id,
                'status' => 'pending',
            ]);

            $transfer->event_hash = $this->auditHashService->make('transfer.initiated', [
                'medicine_unit_id' => $unit->id,
                'from_organization_id' => $initiator->organization_id,
                'to_organization_id' => $pharmacy->id,
                'initiated_by' => $initiator->id,
            ], $unit->event_hash);
            $transfer->save();

            $unit->status = 'in_transit';
            $unit->event_hash = $transfer->event_hash;
            $unit->save();

            $this->auditHashService->log('transfer.initiated', $transfer, $initiator, [
                'event_hash' => $transfer->event_hash,
            ]);

            return $transfer;
        });
    }

    public function accept(User $pharmacyUser, Transfer $transfer): Transfer
    {
        $this->ensurePharmacyTransferActor($pharmacyUser, $transfer);

        if ($transfer->status !== 'pending') {
            throw ValidationException::withMessages(['transfer' => 'Only pending transfers can be accepted.']);
        }

        return DB::transaction(function () use ($pharmacyUser, $transfer) {
            $transfer->status = 'accepted';
            $transfer->accepted_by = $pharmacyUser->id;
            $transfer->accepted_at = now();
            $transfer->event_hash = $this->auditHashService->make('transfer.accepted', [
                'transfer_id' => $transfer->id,
                'accepted_by' => $pharmacyUser->id,
            ], $transfer->event_hash);
            $transfer->save();

            $unit = $transfer->medicineUnit;
            $unit->current_owner_id = $transfer->to_organization_id;
            $unit->status = 'received';
            $unit->event_hash = $transfer->event_hash;
            $unit->save();

            $this->auditHashService->log('transfer.accepted', $transfer, $pharmacyUser, [
                'event_hash' => $transfer->event_hash,
            ]);

            return $transfer;
        });
    }

    public function reject(User $pharmacyUser, Transfer $transfer): Transfer
    {
        $this->ensurePharmacyTransferActor($pharmacyUser, $transfer);

        if ($transfer->status !== 'pending') {
            throw ValidationException::withMessages(['transfer' => 'Only pending transfers can be rejected.']);
        }

        return DB::transaction(function () use ($pharmacyUser, $transfer) {
            $transfer->status = 'rejected';
            $transfer->accepted_by = $pharmacyUser->id;
            $transfer->accepted_at = now();
            $transfer->event_hash = $this->auditHashService->make('transfer.rejected', [
                'transfer_id' => $transfer->id,
                'rejected_by' => $pharmacyUser->id,
            ], $transfer->event_hash);
            $transfer->save();

            $unit = $transfer->medicineUnit;
            $unit->status = $transfer->fromOrganization->type === 'manufacturer' ? 'created' : 'received';
            $unit->event_hash = $transfer->event_hash;
            $unit->save();

            $this->auditHashService->log('transfer.rejected', $transfer, $pharmacyUser, [
                'event_hash' => $transfer->event_hash,
            ]);

            return $transfer;
        });
    }

    public function markSold(User $pharmacyUser, MedicineUnit $unit, ?string $recipientName = null): Transfer
    {
        if (! $pharmacyUser->hasRole('pharmacy') || ! $pharmacyUser->organization) {
            throw new AuthorizationException('Only pharmacies can dispense medicine units.');
        }

        if ($unit->current_owner_id !== $pharmacyUser->organization_id) {
            throw new AuthorizationException('Only the current pharmacy owner can dispense this medicine unit.');
        }

        $this->ensureTransferable($unit, allowReceivedOnly: false);

        return DB::transaction(function () use ($pharmacyUser, $unit, $recipientName) {
            $transfer = new Transfer([
                'medicine_unit_id' => $unit->id,
                'from_organization_id' => $pharmacyUser->organization_id,
                'to_organization_id' => null,
                'recipient_name' => $recipientName ?: 'Anonymous public sale',
                'initiated_by' => $pharmacyUser->id,
                'accepted_by' => $pharmacyUser->id,
                'accepted_at' => now(),
                'status' => 'accepted',
            ]);

            $transfer->event_hash = $this->auditHashService->make('medicine_unit.sold', [
                'medicine_unit_id' => $unit->id,
                'from_organization_id' => $pharmacyUser->organization_id,
                'recipient_name' => $transfer->recipient_name,
                'sold_by' => $pharmacyUser->id,
            ], $unit->event_hash);
            $transfer->save();

            $unit->status = 'sold';
            $unit->sold_to_name = $transfer->recipient_name;
            $unit->sold_at = now();
            $unit->event_hash = $transfer->event_hash;
            $unit->save();

            $this->auditHashService->log('medicine_unit.sold', $transfer, $pharmacyUser, [
                'event_hash' => $transfer->event_hash,
            ]);

            return $transfer;
        });
    }

    public function reportSuspicious(User $reporter, MedicineUnit $unit, string $reason): SuspiciousReport
    {
        if (! $reporter->organization) {
            throw new AuthorizationException('Only organization users can report suspicious medicine.');
        }

        return DB::transaction(function () use ($reporter, $unit, $reason) {
            $report = new SuspiciousReport([
                'medicine_unit_id' => $unit->id,
                'reported_by' => $reporter->id,
                'organization_id' => $reporter->organization_id,
                'uuid_searched' => $unit->uuid,
                'reason' => $reason,
                'status' => 'open',
            ]);
            $report->event_hash = $this->auditHashService->make('medicine_unit.suspicious_reported', [
                'medicine_unit_id' => $unit->id,
                'reported_by' => $reporter->id,
                'reason' => $reason,
            ], $unit->event_hash);
            $report->save();

            $unit->status = 'suspicious';
            $unit->event_hash = $report->event_hash;
            $unit->save();

            $this->auditHashService->log('medicine_unit.suspicious_reported', $report, $reporter, [
                'event_hash' => $report->event_hash,
            ]);

            return $report;
        });
    }

    private function ensurePharmacyTransferActor(User $pharmacyUser, Transfer $transfer): void
    {
        if (! $pharmacyUser->hasRole('pharmacy') || ! $pharmacyUser->organization) {
            throw new AuthorizationException('Only pharmacies can respond to transfers.');
        }

        if ($transfer->to_organization_id !== $pharmacyUser->organization_id) {
            throw new AuthorizationException('This transfer was not sent to your pharmacy.');
        }
    }

    private function ensureTransferable(MedicineUnit $unit, bool $allowReceivedOnly = true): void
    {
        $unit->loadMissing('batch');

        if ($unit->batch->expiry_date->isPast()) {
            throw ValidationException::withMessages(['medicine_unit' => 'Expired medicine units cannot be transferred.']);
        }

        if (in_array($unit->status, ['in_transit', 'sold', 'recalled', 'expired', 'suspicious'], true)) {
            throw ValidationException::withMessages(['medicine_unit' => 'This medicine unit is not transferable.']);
        }

        if (! $allowReceivedOnly && ! in_array($unit->status, ['created', 'received'], true)) {
            throw ValidationException::withMessages(['medicine_unit' => 'This medicine unit cannot be dispensed.']);
        }
    }
}
