<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\VerificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PublicVerificationController extends Controller
{
    public function show(string $uuid, Request $request, VerificationService $verificationService): JsonResponse
    {
        $result = $verificationService->verify($uuid, $request);

        return response()->json([
            'data' => [
                'uuid' => $uuid,
                'status' => $result['status'],
                'message' => $result['message'],
                'unit' => $result['unit'] ? $this->unitPayload($result['unit']) : null,
                'checked_at' => now()->toIso8601String(),
            ],
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function unitPayload($unit): array
    {
        $unit->loadMissing(['drugType', 'batch', 'manufacturer', 'currentOwner']);

        return [
            'uuid' => $unit->uuid,
            'status' => $unit->status,
            'drug' => [
                'name' => $unit->drugType?->name,
                'generic_name' => $unit->drugType?->generic_name,
                'dosage_form' => $unit->drugType?->dosage_form,
                'strength' => $unit->drugType?->strength,
            ],
            'batch' => [
                'batch_number' => $unit->batch?->batch_number,
                'manufacture_date' => $unit->batch?->manufacture_date?->toDateString(),
                'expiry_date' => $unit->batch?->expiry_date?->toDateString(),
            ],
            'manufacturer' => $unit->manufacturer?->only(['name', 'type', 'status']),
            'current_owner' => $unit->currentOwner?->only(['name', 'type', 'status']),
            'verification_url' => route('verify.show', $unit->uuid),
            'event_hash' => $unit->event_hash,
        ];
    }
}
