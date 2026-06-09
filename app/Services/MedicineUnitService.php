<?php

namespace App\Services;

use App\Models\Batch;
use App\Models\MedicineUnit;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class MedicineUnitService
{
    public function __construct(private readonly AuditHashService $auditHashService) {}

    /**
     * @return list<MedicineUnit>
     */
    public function generate(User $manufacturer, Batch $batch, int $count): array
    {
        if (! $manufacturer->hasRole('manufacturer') || $manufacturer->organization_id !== $batch->manufacturer_id) {
            throw new AuthorizationException('Only the owning manufacturer can generate medicine units for this batch.');
        }

        if ($count < 1) {
            throw ValidationException::withMessages(['count' => 'Generate at least one medicine unit.']);
        }

        $remaining = $batch->quantity - $batch->medicineUnits()->count();

        if ($count > $remaining) {
            throw ValidationException::withMessages([
                'count' => "This batch only has {$remaining} ungenerated unit(s) remaining.",
            ]);
        }

        return DB::transaction(function () use ($manufacturer, $batch, $count) {
            $units = [];

            for ($i = 0; $i < $count; $i++) {
                $uuid = (string) Str::uuid();

                $unit = new MedicineUnit([
                    'uuid' => $uuid,
                    'drug_type_id' => $batch->drug_type_id,
                    'batch_id' => $batch->id,
                    'manufacturer_id' => $batch->manufacturer_id,
                    'current_owner_id' => $batch->manufacturer_id,
                    'status' => 'created',
                ]);

                $unit->event_hash = $this->auditHashService->make('medicine_unit.generated', [
                    'uuid' => $uuid,
                    'batch_id' => $batch->id,
                    'manufacturer_id' => $batch->manufacturer_id,
                    'created_by' => $manufacturer->id,
                ]);
                $unit->save();

                $unit->qr_code_path = $this->storeQrCode($uuid);
                $unit->save();

                $this->auditHashService->log('medicine_unit.generated', $unit, $manufacturer, [
                    'event_hash' => $unit->event_hash,
                ]);

                $units[] = $unit;
            }

            return $units;
        });
    }

    private function storeQrCode(string $uuid): string
    {
        $path = "qr-codes/{$uuid}.svg";
        $svg = QrCode::format('svg')
            ->size(256)
            ->margin(1)
            ->generate(route('verify.show', ['uuid' => $uuid]));

        Storage::disk('public')->put($path, (string) $svg);

        return $path;
    }
}
