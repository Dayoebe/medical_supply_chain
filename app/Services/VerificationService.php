<?php

namespace App\Services;

use App\Models\MedicineUnit;
use App\Models\VerificationLog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class VerificationService
{
    /**
     * @return array{status: string, unit: ?MedicineUnit, message: string}
     */
    public function verify(string $uuid, ?Request $request = null): array
    {
        $normalizedUuid = trim($uuid);
        $unit = Str::isUuid($normalizedUuid)
            ? MedicineUnit::query()
                ->with(['drugType', 'batch', 'manufacturer', 'currentOwner', 'transfers.fromOrganization', 'transfers.toOrganization'])
                ->where('uuid', $normalizedUuid)
                ->first()
            : null;

        $status = $this->resultStatus($unit);

        VerificationLog::create([
            'medicine_unit_id' => $unit?->id,
            'uuid_searched' => $normalizedUuid !== '' ? $normalizedUuid : null,
            'ip_address' => $request?->ip(),
            'user_agent' => $request?->userAgent(),
            'result_status' => $status,
        ]);

        return [
            'status' => $status,
            'unit' => $unit,
            'message' => $this->messageForStatus($status),
        ];
    }

    private function resultStatus(?MedicineUnit $unit): string
    {
        if (! $unit) {
            return 'not_found';
        }

        $unit->loadMissing('batch');

        if ($unit->status === 'recalled') {
            return 'recalled';
        }

        if ($unit->status === 'suspicious') {
            return 'suspicious';
        }

        if ($unit->status === 'sold') {
            return 'sold';
        }

        if ($unit->status === 'expired' || $unit->batch->expiry_date->isPast()) {
            return 'expired';
        }

        return 'genuine';
    }

    private function messageForStatus(string $status): string
    {
        return match ($status) {
            'genuine' => 'Genuine medicine unit found.',
            'expired' => 'This medicine unit is expired.',
            'recalled' => 'This medicine unit has been recalled.',
            'sold' => 'This medicine unit has already been sold or dispensed.',
            'suspicious' => 'This medicine unit has been flagged as suspicious.',
            default => 'No medicine unit was found for this code.',
        };
    }
}
