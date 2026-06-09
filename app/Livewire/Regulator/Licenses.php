<?php

namespace App\Livewire\Regulator;

use App\Models\DrugType;
use App\Models\License;
use App\Models\Organization;
use App\Services\LicenseService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;
use Livewire\WithPagination;

class Licenses extends Component
{
    use AuthorizesRequests, WithPagination;

    public string $search = '';

    public string $statusFilter = '';

    public string $filterOrganization = '';

    public string $dateFrom = '';

    public string $dateTo = '';

    public ?int $organization_id = null;

    public ?int $drug_type_id = null;

    public string $license_number = '';

    public string $license_type = 'manufacturing';

    public string $expires_at = '';

    public array $prolongUntil = [];

    public function mount(): void
    {
        $this->expires_at = now()->addYear()->toDateString();
    }

    public function updated(string $property): void
    {
        if (in_array($property, ['search', 'statusFilter', 'filterOrganization', 'dateFrom', 'dateTo'], true)) {
            $this->resetPage();
        }
    }

    public function issue(LicenseService $licenseService): void
    {
        $this->authorize('create', License::class);

        $data = $this->validate([
            'organization_id' => ['required', 'exists:organizations,id'],
            'drug_type_id' => ['required', 'exists:drug_types,id'],
            'license_number' => ['nullable', 'string', 'max:255', 'unique:licenses,license_number'],
            'license_type' => ['required', 'string', 'max:255'],
            'expires_at' => ['required', 'date', 'after:today'],
        ]);

        $licenseService->issue(
            auth()->user(),
            Organization::findOrFail($data['organization_id']),
            DrugType::findOrFail($data['drug_type_id']),
            $data
        );

        $this->reset(['organization_id', 'drug_type_id', 'license_number']);
        $this->license_type = 'manufacturing';
        $this->expires_at = now()->addYear()->toDateString();
        session()->flash('status', 'License issued.');
    }

    public function revoke(License $license, LicenseService $licenseService): void
    {
        $this->authorize('revoke', $license);
        $licenseService->revoke(auth()->user(), $license);
        session()->flash('status', 'License revoked.');
    }

    public function prolong(License $license, LicenseService $licenseService): void
    {
        $this->authorize('prolong', $license);

        $key = (string) $license->id;
        $this->validate([
            "prolongUntil.{$key}" => ['required', 'date', 'after:today'],
        ]);

        $licenseService->prolong(auth()->user(), $license, $this->prolongUntil[$key]);
        session()->flash('status', 'License prolonged.');
    }

    public function render()
    {
        return view('livewire.regulator.licenses', [
            'licenses' => License::query()
                ->with(['organization', 'drugType'])
                ->when($this->search, fn ($query) => $query->where(function ($query) {
                    $query->where('license_number', 'like', "%{$this->search}%")
                        ->orWhere('status', 'like', "%{$this->search}%")
                        ->orWhereHas('organization', fn ($query) => $query->where('name', 'like', "%{$this->search}%"))
                        ->orWhereHas('drugType', fn ($query) => $query->where('name', 'like', "%{$this->search}%"));
                }))
                ->when($this->statusFilter, fn ($query) => $query->where('status', $this->statusFilter))
                ->when($this->filterOrganization, fn ($query) => $query->where('organization_id', $this->filterOrganization))
                ->when($this->dateFrom, fn ($query) => $query->whereDate('created_at', '>=', $this->dateFrom))
                ->when($this->dateTo, fn ($query) => $query->whereDate('created_at', '<=', $this->dateTo))
                ->latest()
                ->paginate(10),
            'organizations' => Organization::query()
                ->whereIn('type', ['manufacturer', 'pharmacy'])
                ->where('status', 'approved')
                ->orderBy('name')
                ->get(),
            'drugTypes' => DrugType::query()
                ->where('status', 'active')
                ->orderBy('name')
                ->get(),
            'filterOrganizations' => Organization::query()
                ->orderBy('name')
                ->get(['id', 'name']),
        ]);
    }
}
