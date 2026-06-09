<?php

namespace Tests\Feature;

use App\Livewire\SuperAdmin\Staff;
use App\Models\Organization;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class SuperAdminStaffTest extends TestCase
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

    public function test_database_seeder_creates_requested_super_admin_credentials(): void
    {
        $this->seed(DatabaseSeeder::class);

        $superAdmin = User::where('email', 'super@admin.com')->firstOrFail();

        $this->assertTrue(Hash::check('admin', $superAdmin->password));
        $this->assertTrue($superAdmin->hasRole('super-admin'));
        $this->actingAs($superAdmin)
            ->get(route('dashboard'))
            ->assertRedirect(route('super-admin.dashboard'));
    }

    public function test_super_admin_can_create_and_delegate_staff(): void
    {
        $superAdmin = User::factory()->create([
            'email' => 'super@admin.com',
            'password' => 'admin',
        ]);
        $superAdmin->assignRole('super-admin');

        $manufacturer = Organization::factory()->manufacturer()->create();
        $pharmacy = Organization::factory()->pharmacy()->create();

        $this->actingAs($superAdmin)
            ->get(route('super-admin.dashboard'))
            ->assertOk()
            ->assertSee('Create staff and delegate access');

        Livewire::actingAs($superAdmin)
            ->test(Staff::class)
            ->set('name', 'Regional Operations Lead')
            ->set('email', 'regional.lead@example.com')
            ->set('password', 'secure-password')
            ->set('role', 'manufacturer')
            ->set('organization_id', $manufacturer->id)
            ->call('createStaff')
            ->assertHasNoErrors();

        $staff = User::where('email', 'regional.lead@example.com')->firstOrFail();

        $this->assertTrue($staff->hasRole('manufacturer'));
        $this->assertSame($manufacturer->id, $staff->organization_id);

        Livewire::actingAs($superAdmin)
            ->test(Staff::class)
            ->set("staffRoles.{$staff->id}", 'pharmacy')
            ->set("staffOrganizations.{$staff->id}", $pharmacy->id)
            ->call('updateStaff', $staff->id)
            ->assertHasNoErrors();

        $staff->refresh();

        $this->assertTrue($staff->hasRole('pharmacy'));
        $this->assertSame($pharmacy->id, $staff->organization_id);
    }
}
