<?php

namespace App\Services;

use App\Models\DrugType;
use App\Models\License;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LicenseService
{
    public function __construct(private readonly AuditHashService $auditHashService) {}

    /**
     * @param  array{license_number?: string, license_type?: string, expires_at: string}  $data
     */
    public function issue(User $issuer, Organization $organization, DrugType $drugType, array $data): License
    {
        $this->ensureRegulator($issuer);

        if (! in_array($organization->type, ['manufacturer', 'pharmacy'], true)) {
            throw ValidationException::withMessages([
                'organization_id' => 'Licenses can only be issued to manufacturers or pharmacies.',
            ]);
        }

        if (! $organization->isApproved()) {
            throw ValidationException::withMessages([
                'organization_id' => 'The organization must be approved before a license can be issued.',
            ]);
        }

        $license = new License([
            'organization_id' => $organization->id,
            'drug_type_id' => $drugType->id,
            'license_number' => $data['license_number'] ?? 'LIC-'.now()->format('Ymd').'-'.Str::upper(Str::random(6)),
            'license_type' => $data['license_type'] ?? ($organization->type === 'manufacturer' ? 'manufacturing' : 'dispensing'),
            'issued_at' => now(),
            'expires_at' => $data['expires_at'],
            'status' => 'active',
            'issued_by' => $issuer->id,
        ]);

        $license->event_hash = $this->auditHashService->make('license.issued', [
            'organization_id' => $organization->id,
            'drug_type_id' => $drugType->id,
            'issued_by' => $issuer->id,
            'expires_at' => $data['expires_at'],
        ]);
        $license->save();

        $this->auditHashService->log('license.issued', $license, $issuer, [
            'event_hash' => $license->event_hash,
        ]);

        return $license;
    }

    public function revoke(User $issuer, License $license): License
    {
        $this->ensureRegulator($issuer);

        $license->status = 'revoked';
        $license->event_hash = $this->auditHashService->make('license.revoked', [
            'license_id' => $license->id,
            'revoked_by' => $issuer->id,
        ], $license->event_hash);
        $license->save();

        $this->auditHashService->log('license.revoked', $license, $issuer, [
            'event_hash' => $license->event_hash,
        ]);

        return $license;
    }

    public function prolong(User $issuer, License $license, string $expiresAt): License
    {
        $this->ensureRegulator($issuer);

        if ($license->status !== 'active') {
            throw ValidationException::withMessages([
                'license' => 'Only active licenses can be prolonged.',
            ]);
        }

        $license->expires_at = $expiresAt;
        $license->event_hash = $this->auditHashService->make('license.prolonged', [
            'license_id' => $license->id,
            'expires_at' => $expiresAt,
            'prolonged_by' => $issuer->id,
        ], $license->event_hash);
        $license->save();

        $this->auditHashService->log('license.prolonged', $license, $issuer, [
            'event_hash' => $license->event_hash,
        ]);

        return $license;
    }

    private function ensureRegulator(User $user): void
    {
        if (! $user->hasAnyRole(['regulator', 'super-admin'])) {
            throw new AuthorizationException('Only regulators can manage licenses.');
        }
    }
}
