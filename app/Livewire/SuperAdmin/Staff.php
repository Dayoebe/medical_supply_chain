<?php

namespace App\Livewire\SuperAdmin;

use App\Models\Batch;
use App\Models\License;
use App\Models\MedicineUnit;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Spatie\Permission\Models\Role;

class Staff extends Component
{
    public string $name = '';

    public string $email = '';

    public string $password = '';

    public string $role = 'regulator';

    public ?int $organization_id = null;

    public string $search = '';

    /**
     * @var array<int, string>
     */
    public array $staffRoles = [];

    /**
     * @var array<int, int|null>
     */
    public array $staffOrganizations = [];

    /**
     * @var array<int, string>
     */
    private array $assignableRoles = ['super-admin', 'regulator', 'manufacturer', 'pharmacy'];

    public function mount(): void
    {
        $this->syncStaffState(User::with(['roles', 'organization'])->get());
    }

    public function createStaff(): void
    {
        $data = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email:rfc', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'max:255'],
            'role' => ['required', Rule::in($this->assignableRoles)],
            'organization_id' => [
                Rule::requiredIf(fn () => $this->role !== 'super-admin'),
                'nullable',
                'integer',
                'exists:organizations,id',
            ],
        ]);

        $organizationId = $data['role'] === 'super-admin' ? null : $data['organization_id'];

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'organization_id' => $organizationId,
        ]);
        $user->forceFill(['email_verified_at' => now()])->save();
        $user->syncRoles([$data['role']]);

        $this->reset(['name', 'email', 'password', 'organization_id']);
        $this->role = 'regulator';
        $this->syncStaffState(User::with(['roles', 'organization'])->get());

        session()->flash('status', 'Staff account created and delegated.');
    }

    public function updateStaff(int $userId): void
    {
        $user = User::findOrFail($userId);
        $role = $this->staffRoles[$userId] ?? $user->roles->first()?->name;

        validator(
            [
                'role' => $role,
                'organization_id' => $this->staffOrganizations[$userId] ?? null,
            ],
            [
                'role' => ['required', Rule::in($this->assignableRoles)],
                'organization_id' => [
                    Rule::requiredIf(fn () => $role !== 'super-admin'),
                    'nullable',
                    'integer',
                    'exists:organizations,id',
                ],
            ]
        )->validate();

        if ($user->is(auth()->user()) && $role !== 'super-admin') {
            $this->addError("staffRoles.{$userId}", 'You cannot remove your own super admin access.');

            return;
        }

        $user->forceFill([
            'organization_id' => $role === 'super-admin' ? null : $this->staffOrganizations[$userId],
        ])->save();
        $user->syncRoles([$role]);

        $this->syncStaffState(User::with(['roles', 'organization'])->get());
        session()->flash('status', 'Staff delegation updated.');
    }

    public function render()
    {
        $staffUsers = User::query()
            ->with(['roles', 'organization'])
            ->when($this->search, function ($query) {
                $query->where(function ($query) {
                    $query->where('name', 'like', "%{$this->search}%")
                        ->orWhere('email', 'like', "%{$this->search}%")
                        ->orWhereHas('roles', fn ($query) => $query->where('name', 'like', "%{$this->search}%"))
                        ->orWhereHas('organization', fn ($query) => $query->where('name', 'like', "%{$this->search}%"));
                });
            })
            ->latest()
            ->get();

        $this->syncStaffState($staffUsers);

        return view('livewire.super-admin.staff', [
            'staffUsers' => $staffUsers,
            'organizations' => Organization::query()->orderBy('name')->get(),
            'roles' => Role::query()->whereIn('name', $this->assignableRoles)->orderBy('name')->pluck('name')->all(),
            'summary' => [
                'Total staff' => User::count(),
                'Super admins' => User::role('super-admin')->count(),
                'Operational staff' => User::whereHas('roles', fn ($query) => $query->whereIn('name', ['regulator', 'manufacturer', 'pharmacy']))->count(),
                'Organizations' => Organization::count(),
            ],
            'onboardingSteps' => $this->onboardingSteps(),
        ]);
    }

    /**
     * @return array<int, array{title: string, body: string, complete: bool, route: string, action: string}>
     */
    private function onboardingSteps(): array
    {
        $operationalUsers = User::whereHas('roles', fn ($query) => $query->whereIn('name', ['regulator', 'manufacturer', 'pharmacy']))->count();
        $roleAssignedUsers = User::whereHas('roles')->count();

        return [
            [
                'title' => 'Create organization',
                'body' => 'Register regulator, manufacturer, and pharmacy organizations before production work starts.',
                'complete' => Organization::whereIn('type', ['regulator', 'manufacturer', 'pharmacy'])->exists(),
                'route' => route('regulator.organizations'),
                'action' => 'Open organizations',
            ],
            [
                'title' => 'Invite users',
                'body' => 'Create staff accounts for the people who will operate each organization workspace.',
                'complete' => $operationalUsers > 0,
                'route' => route('super-admin.staff'),
                'action' => 'Add staff',
            ],
            [
                'title' => 'Assign role',
                'body' => 'Delegate regulator, manufacturer, pharmacy, or super admin access with the correct organization scope.',
                'complete' => $roleAssignedUsers > 1,
                'route' => route('super-admin.staff'),
                'action' => 'Review delegation',
            ],
            [
                'title' => 'Issue license',
                'body' => 'Authorize a manufacturer or pharmacy before licensed product workflows begin.',
                'complete' => License::where('status', 'active')->exists(),
                'route' => route('regulator.licenses'),
                'action' => 'Open licensing',
            ],
            [
                'title' => 'Create first batch',
                'body' => 'Manufacturer staff should create the first licensed batch after license approval.',
                'complete' => Batch::exists(),
                'route' => route('super-admin.staff'),
                'action' => 'Delegate manufacturer',
            ],
            [
                'title' => 'Generate first QR',
                'body' => 'Generate UUID medicine units and QR labels for the first production batch.',
                'complete' => MedicineUnit::whereNotNull('qr_code_path')->exists(),
                'route' => route('super-admin.staff'),
                'action' => 'Confirm manufacturer access',
            ],
        ];
    }

    private function syncStaffState(Collection $users): void
    {
        foreach ($users as $user) {
            $this->staffRoles[$user->id] ??= $user->roles->first()?->name ?? 'regulator';
            $this->staffOrganizations[$user->id] ??= $user->organization_id;
        }
    }
}
