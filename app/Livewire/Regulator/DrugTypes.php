<?php

namespace App\Livewire\Regulator;

use App\Models\DrugType;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;
use Livewire\WithPagination;

class DrugTypes extends Component
{
    use AuthorizesRequests, WithPagination;

    public string $search = '';

    public string $statusFilter = '';

    public string $dateFrom = '';

    public string $dateTo = '';

    public string $name = '';

    public string $generic_name = '';

    public string $dosage_form = '';

    public string $strength = '';

    public string $description = '';

    public function updated(string $property): void
    {
        if (in_array($property, ['search', 'statusFilter', 'dateFrom', 'dateTo'], true)) {
            $this->resetPage();
        }
    }

    public function create(): void
    {
        $this->authorize('create', DrugType::class);

        $data = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'generic_name' => ['nullable', 'string', 'max:255'],
            'dosage_form' => ['nullable', 'string', 'max:255'],
            'strength' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $data['created_by'] = auth()->id();
        $data['status'] = 'active';

        $drugType = DrugType::create($data);

        activity('supply-chain')
            ->event('drug_type.created')
            ->causedBy(auth()->user())
            ->performedOn($drugType)
            ->log('drug_type.created');

        $this->reset(['name', 'generic_name', 'dosage_form', 'strength', 'description']);
        session()->flash('status', 'Drug type registered.');
    }

    public function setStatus(DrugType $drugType, string $status): void
    {
        $this->authorize('update', $drugType);

        if (! in_array($status, ['active', 'inactive'], true)) {
            return;
        }

        $drugType->update(['status' => $status]);
        session()->flash('status', 'Drug type updated.');
    }

    public function render()
    {
        return view('livewire.regulator.drug-types', [
            'drugTypes' => DrugType::query()
                ->when($this->search, fn ($query) => $query->where(function ($query) {
                    $query->where('name', 'like', "%{$this->search}%")
                        ->orWhere('generic_name', 'like', "%{$this->search}%")
                        ->orWhere('strength', 'like', "%{$this->search}%");
                }))
                ->when($this->statusFilter, fn ($query) => $query->where('status', $this->statusFilter))
                ->when($this->dateFrom, fn ($query) => $query->whereDate('created_at', '>=', $this->dateFrom))
                ->when($this->dateTo, fn ($query) => $query->whereDate('created_at', '<=', $this->dateTo))
                ->latest()
                ->paginate(10),
        ]);
    }
}
