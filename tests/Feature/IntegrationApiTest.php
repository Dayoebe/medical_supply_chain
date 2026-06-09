<?php

namespace Tests\Feature;

use App\Models\ApiToken;
use App\Models\DrugType;
use App\Models\MedicineUnit;
use App\Models\Organization;
use App\Models\User;
use App\Services\BatchService;
use App\Services\LicenseService;
use App\Services\MedicineUnitService;
use App\Services\TransferService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class IntegrationApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (['super-admin', 'regulator', 'manufacturer', 'pharmacy'] as $role) {
            Role::findOrCreate($role);
        }
    }

    public function test_public_verification_api_returns_status_payload(): void
    {
        [, $pharmacy, $unit] = $this->generatedReceivedUnit();

        $this->getJson('/api/v1/verify/'.$unit->uuid)
            ->assertOk()
            ->assertJsonPath('data.status', 'genuine')
            ->assertJsonPath('data.unit.uuid', $unit->uuid)
            ->assertJsonPath('data.unit.current_owner.name', $pharmacy->organization->name);
    }

    public function test_protected_api_requires_bearer_token(): void
    {
        $this->getJson('/api/v1/drug-types')
            ->assertUnauthorized()
            ->assertJsonPath('message', 'Missing bearer token.');
    }

    public function test_regulator_token_can_create_and_list_drug_types(): void
    {
        $regulator = $this->userWithRole('regulator', Organization::factory()->regulator()->create());
        $plainTextToken = ApiToken::issue($regulator, 'Feature Test')['plain_text_token'];

        $this->withToken($plainTextToken)
            ->postJson('/api/v1/drug-types', [
                'name' => 'Lumefantrine 120mg',
                'generic_name' => 'Lumefantrine',
                'dosage_form' => 'tablet',
                'strength' => '120mg',
            ])
            ->assertCreated()
            ->assertJsonPath('data.name', 'Lumefantrine 120mg');

        $this->withToken($plainTextToken)
            ->getJson('/api/v1/drug-types')
            ->assertOk()
            ->assertJsonPath('data.0.name', 'Lumefantrine 120mg');
    }

    public function test_scoped_token_rejects_missing_write_ability(): void
    {
        $regulator = $this->userWithRole('regulator', Organization::factory()->regulator()->create());
        $plainTextToken = ApiToken::issue($regulator, 'Read Audit', ['audit:read'])['plain_text_token'];

        $this->withToken($plainTextToken)
            ->postJson('/api/v1/drug-types', ['name' => 'Restricted Write'])
            ->assertForbidden()
            ->assertJsonPath('required_ability', 'drug-types:write');
    }

    public function test_manufacturer_can_create_batch_and_generate_units_through_api(): void
    {
        Storage::fake('public');
        [$manufacturer, $drugType] = $this->licensedManufacturerSetup();
        $plainTextToken = ApiToken::issue($manufacturer, 'Manufacturer API', ['batches:write', 'units:write'])['plain_text_token'];

        $batchId = $this->withToken($plainTextToken)
            ->postJson('/api/v1/batches', [
                'drug_type_id' => $drugType->id,
                'batch_number' => 'API-BATCH-001',
                'manufacture_date' => now()->subDay()->toDateString(),
                'expiry_date' => now()->addYear()->toDateString(),
                'quantity' => 2,
            ])
            ->assertCreated()
            ->assertJsonPath('data.batch_number', 'API-BATCH-001')
            ->json('data.id');

        $this->withToken($plainTextToken)
            ->postJson("/api/v1/batches/{$batchId}/units", ['count' => 2])
            ->assertCreated()
            ->assertJsonCount(2, 'data');

        $this->assertDatabaseCount('medicine_units', 2);
    }

    /**
     * @return array{User, User, MedicineUnit}
     */
    private function generatedReceivedUnit(): array
    {
        Storage::fake('public');
        [$manufacturer, $drugType] = $this->licensedManufacturerSetup();
        $pharmacy = $this->userWithRole('pharmacy', Organization::factory()->pharmacy()->create());
        $batch = app(BatchService::class)->create($manufacturer, $drugType, [
            'batch_number' => 'API-VERIFY-BATCH',
            'manufacture_date' => now()->subDay()->toDateString(),
            'expiry_date' => now()->addYear()->toDateString(),
            'quantity' => 1,
        ]);
        $unit = app(MedicineUnitService::class)->generate($manufacturer, $batch, 1)[0];
        $transfer = app(TransferService::class)->initiateToPharmacy($manufacturer, $unit->refresh(), $pharmacy->organization);
        app(TransferService::class)->accept($pharmacy, $transfer);

        return [$manufacturer, $pharmacy, $unit->refresh()];
    }

    /**
     * @return array{User, DrugType}
     */
    private function licensedManufacturerSetup(): array
    {
        $regulator = $this->userWithRole('regulator', Organization::factory()->regulator()->create());
        $manufacturerOrg = Organization::factory()->manufacturer()->create();
        $manufacturer = $this->userWithRole('manufacturer', $manufacturerOrg);
        $drugType = DrugType::factory()->create(['created_by' => $regulator->id]);

        app(LicenseService::class)->issue($regulator, $manufacturerOrg, $drugType, [
            'license_number' => 'API-LIC-'.fake()->unique()->numerify('######'),
            'license_type' => 'manufacturing',
            'expires_at' => now()->addYear()->toDateString(),
        ]);

        return [$manufacturer, $drugType];
    }

    private function userWithRole(string $role, Organization $organization): User
    {
        $user = User::factory()->create(['organization_id' => $organization->id]);
        $user->assignRole($role);

        return $user;
    }
}
