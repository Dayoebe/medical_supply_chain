<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\DrugType;
use App\Models\License;
use App\Models\MedicineUnit;
use App\Models\Organization;
use App\Models\Transfer;
use App\Services\BatchService;
use App\Services\LicenseService;
use App\Services\MedicineUnitService;
use App\Services\TransferService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Spatie\Activitylog\Models\Activity;

class IntegrationController extends Controller
{
    use AuthorizesRequests;

    public function organizations(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Organization::class);

        return response()->json($this->paginated(
            Organization::query()
                ->when($request->string('type')->toString(), fn ($query, string $type) => $query->where('type', $type))
                ->when($request->string('status')->toString(), fn ($query, string $status) => $query->where('status', $status))
                ->latest(),
            $request,
            fn (Organization $organization): array => $this->organizationPayload($organization)
        ));
    }

    public function createOrganization(Request $request): JsonResponse
    {
        $this->authorize('create', Organization::class);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:regulator,manufacturer,pharmacy'],
            'address' => ['nullable', 'string', 'max:2000'],
            'phone' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'status' => ['nullable', 'in:pending,approved,rejected,suspended'],
        ]);

        $organization = Organization::create([
            ...$data,
            'status' => $data['status'] ?? 'pending',
        ]);

        return response()->json(['data' => $this->organizationPayload($organization)], 201);
    }

    public function drugTypes(Request $request): JsonResponse
    {
        $this->authorize('viewAny', DrugType::class);

        return response()->json($this->paginated(
            DrugType::query()
                ->when($request->string('status')->toString(), fn ($query, string $status) => $query->where('status', $status))
                ->latest(),
            $request,
            fn (DrugType $drugType): array => $this->drugTypePayload($drugType)
        ));
    }

    public function createDrugType(Request $request): JsonResponse
    {
        $this->authorize('create', DrugType::class);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'generic_name' => ['nullable', 'string', 'max:255'],
            'dosage_form' => ['nullable', 'string', 'max:255'],
            'strength' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'status' => ['nullable', 'in:active,inactive'],
        ]);

        $drugType = DrugType::create([
            ...$data,
            'status' => $data['status'] ?? 'active',
            'created_by' => $request->user()->id,
        ]);

        activity('supply-chain')
            ->event('api.drug_type.created')
            ->causedBy($request->user())
            ->performedOn($drugType)
            ->log('api.drug_type.created');

        return response()->json(['data' => $this->drugTypePayload($drugType)], 201);
    }

    public function licenses(Request $request): JsonResponse
    {
        $this->authorize('viewAny', License::class);

        return response()->json($this->paginated(
            License::query()
                ->with(['organization', 'drugType', 'issuer'])
                ->when($request->string('status')->toString(), fn ($query, string $status) => $query->where('status', $status))
                ->when($request->integer('organization_id'), fn ($query, int $organizationId) => $query->where('organization_id', $organizationId))
                ->latest(),
            $request,
            fn (License $license): array => $this->licensePayload($license)
        ));
    }

    public function createLicense(Request $request, LicenseService $licenseService): JsonResponse
    {
        $this->authorize('create', License::class);

        $data = $request->validate([
            'organization_id' => ['required', 'exists:organizations,id'],
            'drug_type_id' => ['required', 'exists:drug_types,id'],
            'license_number' => ['nullable', 'string', 'max:255', 'unique:licenses,license_number'],
            'license_type' => ['required', 'string', 'max:255'],
            'expires_at' => ['required', 'date', 'after:today'],
        ]);

        $license = $licenseService->issue(
            $request->user(),
            Organization::findOrFail($data['organization_id']),
            DrugType::findOrFail($data['drug_type_id']),
            $data
        );

        return response()->json(['data' => $this->licensePayload($license->load(['organization', 'drugType', 'issuer']))], 201);
    }

    public function batches(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Batch::class);

        $query = Batch::query()
            ->with(['drugType', 'manufacturer'])
            ->withCount('medicineUnits')
            ->when($request->string('status')->toString(), fn ($query, string $status) => $query->where('status', $status));

        if ($request->user()->hasRole('manufacturer')) {
            $query->where('manufacturer_id', $request->user()->organization_id);
        }

        return response()->json($this->paginated(
            $query->latest(),
            $request,
            fn (Batch $batch): array => $this->batchPayload($batch)
        ));
    }

    public function createBatch(Request $request, BatchService $batchService): JsonResponse
    {
        $this->authorize('create', Batch::class);

        $data = $request->validate([
            'drug_type_id' => ['required', 'exists:drug_types,id'],
            'batch_number' => ['required', 'string', 'max:255', 'unique:batches,batch_number'],
            'manufacture_date' => ['required', 'date', 'before_or_equal:today'],
            'expiry_date' => ['required', 'date', 'after:manufacture_date'],
            'quantity' => ['required', 'integer', 'min:1', 'max:10000'],
        ]);

        $batch = $batchService->create($request->user(), DrugType::findOrFail($data['drug_type_id']), $data);

        return response()->json(['data' => $this->batchPayload($batch->load(['drugType', 'manufacturer']))], 201);
    }

    public function generateUnits(Request $request, Batch $batch, MedicineUnitService $medicineUnitService): JsonResponse
    {
        $this->authorize('generateUnits', $batch);

        $data = $request->validate([
            'count' => ['required', 'integer', 'min:1', 'max:1000'],
        ]);

        $units = $medicineUnitService->generate($request->user(), $batch, (int) $data['count']);

        return response()->json([
            'data' => collect($units)->map(fn (MedicineUnit $unit): array => $this->unitPayload($unit->load(['drugType', 'batch', 'manufacturer', 'currentOwner'])))->all(),
        ], 201);
    }

    public function units(Request $request): JsonResponse
    {
        $this->authorize('viewAny', MedicineUnit::class);

        $query = MedicineUnit::query()
            ->with(['drugType', 'batch', 'manufacturer', 'currentOwner'])
            ->when($request->string('status')->toString(), fn ($query, string $status) => $query->where('status', $status));

        if ($request->user()->hasRole('manufacturer')) {
            $query->where('manufacturer_id', $request->user()->organization_id);
        }

        if ($request->user()->hasRole('pharmacy')) {
            $query->where('current_owner_id', $request->user()->organization_id);
        }

        return response()->json($this->paginated(
            $query->latest(),
            $request,
            fn (MedicineUnit $unit): array => $this->unitPayload($unit)
        ));
    }

    public function unit(Request $request, string $uuid): JsonResponse
    {
        $unit = MedicineUnit::query()
            ->with(['drugType', 'batch', 'manufacturer', 'currentOwner'])
            ->where('uuid', $uuid)
            ->firstOrFail();

        $this->authorize('view', $unit);

        return response()->json(['data' => $this->unitPayload($unit)]);
    }

    public function transfers(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Transfer::class);

        $query = Transfer::query()
            ->with(['medicineUnit.drugType', 'fromOrganization', 'toOrganization', 'initiator', 'accepter'])
            ->when($request->string('status')->toString(), fn ($query, string $status) => $query->where('status', $status));

        if ($request->user()->hasRole('manufacturer')) {
            $query->where('from_organization_id', $request->user()->organization_id);
        }

        if ($request->user()->hasRole('pharmacy')) {
            $query->where('to_organization_id', $request->user()->organization_id);
        }

        return response()->json($this->paginated(
            $query->latest(),
            $request,
            fn (Transfer $transfer): array => $this->transferPayload($transfer)
        ));
    }

    public function createPharmacyTransfer(Request $request, TransferService $transferService): JsonResponse
    {
        $data = $request->validate([
            'medicine_unit_uuid' => ['required', 'uuid', 'exists:medicine_units,uuid'],
            'to_organization_id' => ['required', 'exists:organizations,id'],
        ]);

        $unit = MedicineUnit::query()->where('uuid', $data['medicine_unit_uuid'])->firstOrFail();
        $this->authorize('transfer', $unit);

        $transfer = $transferService->initiateToPharmacy(
            $request->user(),
            $unit,
            Organization::findOrFail($data['to_organization_id'])
        );

        return response()->json(['data' => $this->transferPayload($transfer->load(['medicineUnit.drugType', 'fromOrganization', 'toOrganization', 'initiator', 'accepter']))], 201);
    }

    public function acceptTransfer(Request $request, Transfer $transfer, TransferService $transferService): JsonResponse
    {
        $this->authorize('accept', $transfer);

        $transfer = $transferService->accept($request->user(), $transfer);

        return response()->json(['data' => $this->transferPayload($transfer->load(['medicineUnit.drugType', 'fromOrganization', 'toOrganization', 'initiator', 'accepter']))]);
    }

    public function rejectTransfer(Request $request, Transfer $transfer, TransferService $transferService): JsonResponse
    {
        $this->authorize('reject', $transfer);

        $transfer = $transferService->reject($request->user(), $transfer);

        return response()->json(['data' => $this->transferPayload($transfer->load(['medicineUnit.drugType', 'fromOrganization', 'toOrganization', 'initiator', 'accepter']))]);
    }

    public function dispenseUnit(Request $request, string $uuid, TransferService $transferService): JsonResponse
    {
        $data = $request->validate([
            'recipient_name' => ['nullable', 'string', 'max:255'],
        ]);

        $unit = MedicineUnit::query()->where('uuid', $uuid)->firstOrFail();
        $this->authorize('dispense', $unit);

        $transfer = $transferService->markSold($request->user(), $unit, $data['recipient_name'] ?? null);

        return response()->json(['data' => $this->transferPayload($transfer->load(['medicineUnit.drugType', 'fromOrganization', 'toOrganization', 'initiator', 'accepter']))]);
    }

    public function auditActivity(Request $request): JsonResponse
    {
        abort_unless($request->user()->hasAnyRole(['super-admin', 'regulator']), 403);

        return response()->json($this->paginated(
            Activity::query()
                ->with('causer')
                ->latest(),
            $request,
            fn (Activity $activity): array => [
                'id' => $activity->id,
                'log_name' => $activity->log_name,
                'event' => $activity->event,
                'description' => $activity->description,
                'subject_type' => $activity->subject_type,
                'subject_id' => $activity->subject_id,
                'causer' => $activity->causer ? [
                    'id' => $activity->causer->id,
                    'name' => $activity->causer->name,
                    'email' => $activity->causer->email,
                ] : null,
                'properties' => $activity->properties,
                'created_at' => $activity->created_at?->toIso8601String(),
            ]
        ));
    }

    /**
     * @template TModel of \Illuminate\Database\Eloquent\Model
     *
     * @param  Builder<TModel>  $query
     * @param  callable(TModel): array<string, mixed>  $mapper
     * @return array{data: list<array<string, mixed>>, meta: array<string, mixed>}
     */
    private function paginated($query, Request $request, callable $mapper): array
    {
        $perPage = min(max((int) $request->integer('per_page', 25), 1), 100);
        /** @var LengthAwarePaginator $page */
        $page = $query->paginate($perPage);

        return [
            'data' => $page->getCollection()->map($mapper)->values()->all(),
            'meta' => [
                'current_page' => $page->currentPage(),
                'per_page' => $page->perPage(),
                'total' => $page->total(),
                'last_page' => $page->lastPage(),
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function organizationPayload(Organization $organization): array
    {
        return [
            'id' => $organization->id,
            'name' => $organization->name,
            'type' => $organization->type,
            'address' => $organization->address,
            'phone' => $organization->phone,
            'email' => $organization->email,
            'status' => $organization->status,
            'created_at' => $organization->created_at?->toIso8601String(),
            'updated_at' => $organization->updated_at?->toIso8601String(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function drugTypePayload(DrugType $drugType): array
    {
        return [
            'id' => $drugType->id,
            'name' => $drugType->name,
            'generic_name' => $drugType->generic_name,
            'dosage_form' => $drugType->dosage_form,
            'strength' => $drugType->strength,
            'description' => $drugType->description,
            'status' => $drugType->status,
            'created_by' => $drugType->created_by,
            'created_at' => $drugType->created_at?->toIso8601String(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function licensePayload(License $license): array
    {
        return [
            'id' => $license->id,
            'license_number' => $license->license_number,
            'license_type' => $license->license_type,
            'status' => $license->status,
            'issued_at' => $license->issued_at?->toIso8601String(),
            'expires_at' => $license->expires_at?->toDateString(),
            'organization' => $license->organization ? $this->organizationPayload($license->organization) : null,
            'drug_type' => $license->drugType ? $this->drugTypePayload($license->drugType) : null,
            'issued_by' => $license->issuer?->only(['id', 'name', 'email']),
            'event_hash' => $license->event_hash,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function batchPayload(Batch $batch): array
    {
        return [
            'id' => $batch->id,
            'batch_number' => $batch->batch_number,
            'status' => $batch->status,
            'manufacture_date' => $batch->manufacture_date?->toDateString(),
            'expiry_date' => $batch->expiry_date?->toDateString(),
            'quantity' => $batch->quantity,
            'generated_units' => $batch->medicine_units_count ?? $batch->medicineUnits()->count(),
            'drug_type' => $batch->drugType ? $this->drugTypePayload($batch->drugType) : null,
            'manufacturer' => $batch->manufacturer ? $this->organizationPayload($batch->manufacturer) : null,
            'event_hash' => $batch->event_hash,
            'created_at' => $batch->created_at?->toIso8601String(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function unitPayload(MedicineUnit $unit): array
    {
        return [
            'id' => $unit->id,
            'uuid' => $unit->uuid,
            'status' => $unit->status,
            'qr_code_url' => $unit->qr_code_path ? asset('storage/'.$unit->qr_code_path) : null,
            'verification_url' => route('verify.show', $unit->uuid),
            'drug_type' => $unit->drugType ? $this->drugTypePayload($unit->drugType) : null,
            'batch' => $unit->batch ? [
                'id' => $unit->batch->id,
                'batch_number' => $unit->batch->batch_number,
                'manufacture_date' => $unit->batch->manufacture_date?->toDateString(),
                'expiry_date' => $unit->batch->expiry_date?->toDateString(),
            ] : null,
            'manufacturer' => $unit->manufacturer ? $this->organizationPayload($unit->manufacturer) : null,
            'current_owner' => $unit->currentOwner ? $this->organizationPayload($unit->currentOwner) : null,
            'sold_to_name' => $unit->sold_to_name,
            'sold_at' => $unit->sold_at?->toIso8601String(),
            'event_hash' => $unit->event_hash,
            'created_at' => $unit->created_at?->toIso8601String(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function transferPayload(Transfer $transfer): array
    {
        return [
            'id' => $transfer->id,
            'status' => $transfer->status,
            'medicine_unit' => $transfer->medicineUnit ? [
                'uuid' => $transfer->medicineUnit->uuid,
                'status' => $transfer->medicineUnit->status,
                'drug_type' => $transfer->medicineUnit->drugType ? $this->drugTypePayload($transfer->medicineUnit->drugType) : null,
            ] : null,
            'from_organization' => $transfer->fromOrganization ? $this->organizationPayload($transfer->fromOrganization) : null,
            'to_organization' => $transfer->toOrganization ? $this->organizationPayload($transfer->toOrganization) : null,
            'recipient_name' => $transfer->recipient_name,
            'initiated_by' => $transfer->initiator?->only(['id', 'name', 'email']),
            'accepted_by' => $transfer->accepter?->only(['id', 'name', 'email']),
            'accepted_at' => $transfer->accepted_at?->toIso8601String(),
            'event_hash' => $transfer->event_hash,
            'created_at' => $transfer->created_at?->toIso8601String(),
        ];
    }
}
