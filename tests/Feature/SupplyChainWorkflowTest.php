<?php

namespace Tests\Feature;

use App\Livewire\Regulator\DrugTypes as RegulatorDrugTypes;
use App\Models\Batch;
use App\Models\DrugType;
use App\Models\License;
use App\Models\MedicineUnit;
use App\Models\Organization;
use App\Models\Transfer;
use App\Models\User;
use App\Services\BatchService;
use App\Services\LicenseService;
use App\Services\MedicineUnitService;
use App\Services\TransferService;
use App\Services\VerificationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class SupplyChainWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (['regulator', 'manufacturer', 'pharmacy'] as $role) {
            Role::findOrCreate($role);
        }
    }

    public function test_regulator_can_create_drug_type(): void
    {
        $regulator = $this->userWithRole('regulator', Organization::factory()->regulator()->create());

        Livewire::actingAs($regulator)
            ->test(RegulatorDrugTypes::class)
            ->set('name', 'Paracetamol 500mg')
            ->set('generic_name', 'Acetaminophen')
            ->set('dosage_form', 'tablet')
            ->set('strength', '500mg')
            ->call('create')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('drug_types', [
            'name' => 'Paracetamol 500mg',
            'created_by' => $regulator->id,
            'status' => 'active',
        ]);
    }

    public function test_regulator_can_issue_license(): void
    {
        [$regulator, $manufacturerOrg, $drugType] = $this->licensedSetupWithoutLicense();

        $license = app(LicenseService::class)->issue($regulator, $manufacturerOrg, $drugType, [
            'license_number' => 'LIC-TEST-001',
            'license_type' => 'manufacturing',
            'expires_at' => now()->addYear()->toDateString(),
        ]);

        $this->assertInstanceOf(License::class, $license);
        $this->assertDatabaseHas('licenses', [
            'organization_id' => $manufacturerOrg->id,
            'drug_type_id' => $drugType->id,
            'license_number' => 'LIC-TEST-001',
            'status' => 'active',
        ]);
        $this->assertNotNull($license->event_hash);
    }

    public function test_manufacturer_can_create_batch(): void
    {
        [$manufacturer, $drugType] = $this->licensedManufacturerSetup();

        $batch = app(BatchService::class)->create($manufacturer, $drugType, [
            'batch_number' => 'BATCH-TEST-001',
            'manufacture_date' => now()->subDay()->toDateString(),
            'expiry_date' => now()->addYear()->toDateString(),
            'quantity' => 20,
        ]);

        $this->assertInstanceOf(Batch::class, $batch);
        $this->assertDatabaseHas('batches', [
            'batch_number' => 'BATCH-TEST-001',
            'manufacturer_id' => $manufacturer->organization_id,
            'quantity' => 20,
        ]);
    }

    public function test_manufacturer_can_generate_medicine_units(): void
    {
        Storage::fake('public');
        [$manufacturer, $drugType] = $this->licensedManufacturerSetup();
        $batch = $this->batchFor($manufacturer, $drugType, quantity: 3);

        $units = app(MedicineUnitService::class)->generate($manufacturer, $batch, 3);

        $this->assertCount(3, $units);
        $this->assertDatabaseCount('medicine_units', 3);
        Storage::disk('public')->assertExists($units[0]->qr_code_path);
    }

    public function test_manufacturer_can_transfer_unit_to_pharmacy(): void
    {
        [$manufacturer, $pharmacy, $unit] = $this->generatedUnitReadyForTransfer();

        $transfer = app(TransferService::class)->initiateToPharmacy($manufacturer, $unit, $pharmacy->organization);

        $this->assertInstanceOf(Transfer::class, $transfer);
        $this->assertDatabaseHas('transfers', [
            'medicine_unit_id' => $unit->id,
            'from_organization_id' => $manufacturer->organization_id,
            'to_organization_id' => $pharmacy->organization_id,
            'status' => 'pending',
        ]);
        $this->assertDatabaseHas('medicine_units', [
            'id' => $unit->id,
            'status' => 'in_transit',
        ]);
    }

    public function test_pharmacy_can_accept_transfer(): void
    {
        [$manufacturer, $pharmacy, $unit] = $this->generatedUnitReadyForTransfer();
        $transfer = app(TransferService::class)->initiateToPharmacy($manufacturer, $unit, $pharmacy->organization);

        app(TransferService::class)->accept($pharmacy, $transfer);

        $this->assertDatabaseHas('transfers', [
            'id' => $transfer->id,
            'status' => 'accepted',
            'accepted_by' => $pharmacy->id,
        ]);
        $this->assertDatabaseHas('medicine_units', [
            'id' => $unit->id,
            'current_owner_id' => $pharmacy->organization_id,
            'status' => 'received',
        ]);
    }

    public function test_public_can_verify_uuid(): void
    {
        [$manufacturer, $pharmacy, $unit] = $this->generatedUnitReadyForTransfer();
        $transfer = app(TransferService::class)->initiateToPharmacy($manufacturer, $unit, $pharmacy->organization);
        app(TransferService::class)->accept($pharmacy, $transfer);

        $result = app(VerificationService::class)->verify($unit->uuid);

        $this->assertSame('genuine', $result['status']);
        $this->assertDatabaseHas('verification_logs', [
            'medicine_unit_id' => $unit->id,
            'uuid_searched' => $unit->uuid,
            'result_status' => 'genuine',
        ]);

        $this->get(route('verify.show', $unit->uuid))
            ->assertOk()
            ->assertSee($unit->uuid)
            ->assertSee('Genuine')
            ->assertSee('What this result means')
            ->assertSee('Printable Verification Certificate');
    }

    public function test_public_verification_surfaces_exception_severity_states(): void
    {
        $drugType = DrugType::factory()->create();
        $manufacturer = Organization::factory()->manufacturer()->create();
        $activeBatch = Batch::factory()->create([
            'drug_type_id' => $drugType->id,
            'manufacturer_id' => $manufacturer->id,
            'expiry_date' => now()->addYear()->toDateString(),
        ]);
        $expiredBatch = Batch::factory()->create([
            'drug_type_id' => $drugType->id,
            'manufacturer_id' => $manufacturer->id,
            'expiry_date' => now()->subDay()->toDateString(),
        ]);

        $expiredUnit = MedicineUnit::factory()->create([
            'drug_type_id' => $drugType->id,
            'batch_id' => $expiredBatch->id,
            'manufacturer_id' => $manufacturer->id,
            'current_owner_id' => $manufacturer->id,
        ]);
        $recalledUnit = MedicineUnit::factory()->create([
            'drug_type_id' => $drugType->id,
            'batch_id' => $activeBatch->id,
            'manufacturer_id' => $manufacturer->id,
            'current_owner_id' => $manufacturer->id,
            'status' => 'recalled',
        ]);
        $suspiciousUnit = MedicineUnit::factory()->create([
            'drug_type_id' => $drugType->id,
            'batch_id' => $activeBatch->id,
            'manufacturer_id' => $manufacturer->id,
            'current_owner_id' => $manufacturer->id,
            'status' => 'suspicious',
        ]);

        $this->assertSame('expired', app(VerificationService::class)->verify($expiredUnit->uuid)['status']);
        $this->assertSame('recalled', app(VerificationService::class)->verify($recalledUnit->uuid)['status']);
        $this->assertSame('suspicious', app(VerificationService::class)->verify($suspiciousUnit->uuid)['status']);

        $this->get(route('verify.show', $expiredUnit->uuid))
            ->assertOk()
            ->assertSee('Expired')
            ->assertSee('Do not dispense');

        $this->get(route('verify.show', $recalledUnit->uuid))
            ->assertOk()
            ->assertSee('Recalled')
            ->assertSee('Remove immediately');

        $this->get(route('verify.show', $suspiciousUnit->uuid))
            ->assertOk()
            ->assertSee('Suspicious')
            ->assertSee('Escalate for review');
    }

    public function test_unauthorized_users_cannot_access_restricted_dashboards(): void
    {
        $manufacturer = $this->userWithRole('manufacturer', Organization::factory()->manufacturer()->create());

        $this->actingAs($manufacturer)
            ->get(route('regulator.dashboard'))
            ->assertForbidden();
    }

    public function test_regulator_can_export_audit_activity(): void
    {
        $regulator = $this->userWithRole('regulator', Organization::factory()->regulator()->create());

        activity('supply-chain')
            ->event('license.reviewed')
            ->causedBy($regulator)
            ->log('license.reviewed');

        $response = $this->actingAs($regulator)
            ->get(route('regulator.audit.export.activity'))
            ->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=UTF-8');

        $this->assertStringContainsString('license.reviewed', $response->streamedContent());
    }

    /**
     * @return array{User, Organization, DrugType}
     */
    private function licensedSetupWithoutLicense(): array
    {
        $regulator = $this->userWithRole('regulator', Organization::factory()->regulator()->create());
        $manufacturerOrg = Organization::factory()->manufacturer()->create();
        $drugType = DrugType::factory()->create(['created_by' => $regulator->id]);

        return [$regulator, $manufacturerOrg, $drugType];
    }

    /**
     * @return array{User, DrugType}
     */
    private function licensedManufacturerSetup(): array
    {
        [$regulator, $manufacturerOrg, $drugType] = $this->licensedSetupWithoutLicense();
        $manufacturer = $this->userWithRole('manufacturer', $manufacturerOrg);

        app(LicenseService::class)->issue($regulator, $manufacturerOrg, $drugType, [
            'license_number' => 'LIC-'.fake()->unique()->numerify('######'),
            'license_type' => 'manufacturing',
            'expires_at' => now()->addYear()->toDateString(),
        ]);

        return [$manufacturer, $drugType];
    }

    private function batchFor(User $manufacturer, DrugType $drugType, int $quantity = 1): Batch
    {
        return app(BatchService::class)->create($manufacturer, $drugType, [
            'batch_number' => 'BATCH-'.fake()->unique()->numerify('######'),
            'manufacture_date' => now()->subDay()->toDateString(),
            'expiry_date' => now()->addYear()->toDateString(),
            'quantity' => $quantity,
        ]);
    }

    /**
     * @return array{User, User, MedicineUnit}
     */
    private function generatedUnitReadyForTransfer(): array
    {
        Storage::fake('public');
        [$manufacturer, $drugType] = $this->licensedManufacturerSetup();
        $pharmacy = $this->userWithRole('pharmacy', Organization::factory()->pharmacy()->create());
        $batch = $this->batchFor($manufacturer, $drugType);
        $unit = app(MedicineUnitService::class)->generate($manufacturer, $batch, 1)[0];

        return [$manufacturer, $pharmacy, $unit->refresh()];
    }

    private function userWithRole(string $role, Organization $organization): User
    {
        $user = User::factory()->create(['organization_id' => $organization->id]);
        $user->assignRole($role);

        return $user;
    }
}
