<?php

namespace App\Livewire\Regulator;

use App\Models\Organization;
use App\Models\Transfer;
use Livewire\Component;
use Livewire\WithPagination;

class Transfers extends Component
{
    use WithPagination;

    public string $search = '';

    public string $statusFilter = '';

    public string $organizationFilter = '';

    public string $dateFrom = '';

    public string $dateTo = '';

    public function updated(string $property): void
    {
        if (in_array($property, ['search', 'statusFilter', 'organizationFilter', 'dateFrom', 'dateTo'], true)) {
            $this->resetPage();
        }
    }

    public function render()
    {
        return view('livewire.regulator.transfers', [
            'transfers' => Transfer::query()
                ->with(['medicineUnit.drugType', 'fromOrganization', 'toOrganization', 'initiator', 'accepter'])
                ->when($this->search, fn ($query) => $query->where(function ($query) {
                    $query->where('status', 'like', "%{$this->search}%")
                        ->orWhere('recipient_name', 'like', "%{$this->search}%")
                        ->orWhereHas('medicineUnit', fn ($query) => $query->where('uuid', 'like', "%{$this->search}%"))
                        ->orWhereHas('fromOrganization', fn ($query) => $query->where('name', 'like', "%{$this->search}%"))
                        ->orWhereHas('toOrganization', fn ($query) => $query->where('name', 'like', "%{$this->search}%"));
                }))
                ->when($this->statusFilter, fn ($query) => $query->where('status', $this->statusFilter))
                ->when($this->organizationFilter, fn ($query) => $query->where(function ($query) {
                    $query->where('from_organization_id', $this->organizationFilter)
                        ->orWhere('to_organization_id', $this->organizationFilter);
                }))
                ->when($this->dateFrom, fn ($query) => $query->whereDate('created_at', '>=', $this->dateFrom))
                ->when($this->dateTo, fn ($query) => $query->whereDate('created_at', '<=', $this->dateTo))
                ->latest()
                ->paginate(10),
            'organizations' => Organization::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }
}
