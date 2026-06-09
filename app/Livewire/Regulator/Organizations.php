<?php

namespace App\Livewire\Regulator;

use App\Models\Organization;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;
use Livewire\WithPagination;

class Organizations extends Component
{
    use AuthorizesRequests, WithPagination;

    public string $search = '';

    public string $typeFilter = '';

    public string $statusFilter = '';

    public string $dateFrom = '';

    public string $dateTo = '';

    public string $name = '';

    public string $type = 'manufacturer';

    public string $address = '';

    public string $phone = '';

    public string $email = '';

    public function updated(string $property): void
    {
        if (in_array($property, ['search', 'typeFilter', 'statusFilter', 'dateFrom', 'dateTo'], true)) {
            $this->resetPage();
        }
    }

    public function create(): void
    {
        $this->authorize('create', Organization::class);

        $data = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:regulator,manufacturer,pharmacy'],
            'address' => ['nullable', 'string', 'max:2000'],
            'phone' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
        ]);

        $data['status'] = 'pending';
        Organization::create($data);

        $this->reset(['name', 'address', 'phone', 'email']);
        $this->type = 'manufacturer';
        session()->flash('status', 'Organization registered for review.');
    }

    public function setStatus(Organization $organization, string $status): void
    {
        $this->authorize('update', $organization);

        if (! in_array($status, ['pending', 'approved', 'rejected', 'suspended'], true)) {
            return;
        }

        $organization->update(['status' => $status]);
        session()->flash('status', 'Organization status updated.');
    }

    public function render()
    {
        return view('livewire.regulator.organizations', [
            'organizations' => Organization::query()
                ->when($this->search, fn ($query) => $query->where(function ($query) {
                    $query->where('name', 'like', "%{$this->search}%")
                        ->orWhere('email', 'like', "%{$this->search}%")
                        ->orWhere('type', 'like', "%{$this->search}%")
                        ->orWhere('status', 'like', "%{$this->search}%");
                }))
                ->when($this->typeFilter, fn ($query) => $query->where('type', $this->typeFilter))
                ->when($this->statusFilter, fn ($query) => $query->where('status', $this->statusFilter))
                ->when($this->dateFrom, fn ($query) => $query->whereDate('created_at', '>=', $this->dateFrom))
                ->when($this->dateTo, fn ($query) => $query->whereDate('created_at', '<=', $this->dateTo))
                ->latest()
                ->paginate(10),
        ]);
    }
}
