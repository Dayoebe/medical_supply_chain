<?php

namespace Database\Seeders;

use App\Models\Batch;
use App\Models\DrugType;
use App\Models\License;
use App\Models\Organization;
use App\Models\Transfer;
use App\Models\User;
use App\Services\BatchService;
use App\Services\LicenseService;
use App\Services\MedicineUnitService;
use App\Services\TransferService;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'manage staff',
            'manage organizations',
            'manage drug types',
            'manage licenses',
            'recall medicine',
            'view all traceability',
            'create batches',
            'generate medicine units',
            'transfer medicine units',
            'receive medicine units',
            'dispense medicine units',
            'report suspicious medicine',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission);
        }

        $operationalPermissions = array_values(array_filter(
            $permissions,
            fn (string $permission) => $permission !== 'manage staff'
        ));

        $superAdminRole = Role::findOrCreate('super-admin');
        $regulatorRole = Role::findOrCreate('regulator');
        $manufacturerRole = Role::findOrCreate('manufacturer');
        $pharmacyRole = Role::findOrCreate('pharmacy');

        $superAdminRole->givePermissionTo($permissions);
        $regulatorRole->givePermissionTo($operationalPermissions);
        $manufacturerRole->givePermissionTo([
            'create batches',
            'generate medicine units',
            'transfer medicine units',
            'report suspicious medicine',
        ]);
        $pharmacyRole->givePermissionTo([
            'receive medicine units',
            'dispense medicine units',
            'report suspicious medicine',
        ]);

        $superAdmin = User::firstOrCreate(
            ['email' => 'super@admin.com'],
            ['name' => 'Super Admin', 'password' => 'admin']
        );
        $superAdmin->forceFill([
            'name' => 'Super Admin',
            'organization_id' => null,
            'password' => 'admin',
            'email_verified_at' => now(),
        ])->save();
        $superAdmin->syncRoles([$superAdminRole]);

        $regulatorOrg = Organization::firstOrCreate(
            ['email' => 'regulator@example.com'],
            [
                'name' => 'National Medicines Regulatory Authority',
                'type' => 'regulator',
                'address' => 'Global Health Secretariat',
                'phone' => '+442071230001',
                'status' => 'approved',
            ]
        );

        $manufacturerOrg = Organization::firstOrCreate(
            ['email' => 'manufacturer@example.com'],
            [
                'name' => 'Aster Biologics Manufacturing',
                'type' => 'manufacturer',
                'address' => '48 Helix Park, Basel',
                'phone' => '+41445550002',
                'status' => 'approved',
            ]
        );

        $pharmacyOrg = Organization::firstOrCreate(
            ['email' => 'pharmacy@example.com'],
            [
                'name' => 'NexaCare Pharmacy Network',
                'type' => 'pharmacy',
                'address' => '18 Meridian Health District, Singapore',
                'phone' => '+6565550003',
                'status' => 'approved',
            ]
        );

        $regulator = User::firstOrCreate(
            ['email' => 'regulator@example.com'],
            ['organization_id' => $regulatorOrg->id, 'name' => 'Regulator Admin', 'password' => 'password']
        );
        $regulator->forceFill([
            'organization_id' => $regulatorOrg->id,
            'name' => 'Regulator Admin',
            'password' => 'password',
            'email_verified_at' => now(),
        ])->save();
        $regulator->syncRoles([$regulatorRole]);

        $manufacturer = User::firstOrCreate(
            ['email' => 'manufacturer@example.com'],
            ['organization_id' => $manufacturerOrg->id, 'name' => 'Manufacturer Admin', 'password' => 'password']
        );
        $manufacturer->forceFill([
            'organization_id' => $manufacturerOrg->id,
            'name' => 'Manufacturer Admin',
            'password' => 'password',
            'email_verified_at' => now(),
        ])->save();
        $manufacturer->syncRoles([$manufacturerRole]);

        $pharmacy = User::firstOrCreate(
            ['email' => 'pharmacy@example.com'],
            ['organization_id' => $pharmacyOrg->id, 'name' => 'Pharmacy Admin', 'password' => 'password']
        );
        $pharmacy->forceFill([
            'organization_id' => $pharmacyOrg->id,
            'name' => 'Pharmacy Admin',
            'password' => 'password',
            'email_verified_at' => now(),
        ])->save();
        $pharmacy->syncRoles([$pharmacyRole]);

        $drugType = DrugType::firstOrCreate(
            ['name' => 'Paracetamol 500mg'],
            [
                'generic_name' => 'Acetaminophen',
                'dosage_form' => 'tablet',
                'strength' => '500mg',
                'description' => 'Analgesic and antipyretic medicine.',
                'status' => 'active',
                'created_by' => $regulator->id,
            ]
        );

        $license = License::where('license_number', 'LIC-DEMO-001')->first()
            ?? app(LicenseService::class)->issue($regulator, $manufacturerOrg, $drugType, [
                'license_number' => 'LIC-DEMO-001',
                'license_type' => 'manufacturing',
                'expires_at' => now()->addYear()->toDateString(),
            ]);

        $batch = Batch::where('batch_number', 'BATCH-DEMO-001')->first()
            ?? app(BatchService::class)->create($manufacturer, $drugType, [
                'batch_number' => 'BATCH-DEMO-001',
                'manufacture_date' => now()->subMonth()->toDateString(),
                'expiry_date' => now()->addMonths(18)->toDateString(),
                'quantity' => 5,
            ]);

        if ($batch->medicineUnits()->count() === 0) {
            app(MedicineUnitService::class)->generate($manufacturer, $batch, 5);
        }

        if (! Transfer::where('to_organization_id', $pharmacyOrg->id)->where('status', 'accepted')->exists()) {
            $unit = $batch->medicineUnits()
                ->where('current_owner_id', $manufacturerOrg->id)
                ->where('status', 'created')
                ->oldest()
                ->first();

            if ($unit) {
                $transfer = app(TransferService::class)->initiateToPharmacy($manufacturer, $unit, $pharmacyOrg);
                app(TransferService::class)->accept($pharmacy, $transfer);
            }
        }

        if (! Transfer::where('to_organization_id', $pharmacyOrg->id)->where('status', 'pending')->exists()) {
            $unit = $batch->medicineUnits()
                ->where('current_owner_id', $manufacturerOrg->id)
                ->where('status', 'created')
                ->oldest()
                ->first();

            if ($unit) {
                app(TransferService::class)->initiateToPharmacy($manufacturer, $unit, $pharmacyOrg);
            }
        }
    }
}
