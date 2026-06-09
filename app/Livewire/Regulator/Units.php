<?php

namespace App\Livewire\Regulator;

use App\Models\Batch;
use App\Models\MedicineUnit;
use App\Models\Organization;
use App\Models\Recall;
use App\Services\RecallService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;
use Livewire\WithPagination;

class Units extends Component
{
    use AuthorizesRequests, WithPagination;

    public string $search = '';

    public string $statusFilter = '';

    public string $organizationFilter = '';

    public string $dateFrom = '';

    public string $dateTo = '';

    public string $recallReason = '';

    public function updated(string $property): void
    {
        if (in_array($property, ['search', 'statusFilter', 'organizationFilter', 'dateFrom', 'dateTo'], true)) {
            $this->resetPage();
        }
    }

    public function recallUnit(MedicineUnit $unit, RecallService $recallService): void
    {
        $this->authorize('recall', $unit);
        $this->validate(['recallReason' => ['required', 'string', 'max:2000']]);

        $recallService->recallUnit(auth()->user(), $unit, $this->recallReason);
        $this->reset('recallReason');
        session()->flash('status', 'Medicine unit recalled.');
    }

    public function recallBatch(Batch $batch, RecallService $recallService): void
    {
        $this->authorize('create', Recall::class);
        $this->validate(['recallReason' => ['required', 'string', 'max:2000']]);

        $recallService->recallBatch(auth()->user(), $batch, $this->recallReason);
        $this->reset('recallReason');
        session()->flash('status', 'Batch recalled.');
    }

    public function render()
    {
        return view('livewire.regulator.units', [
            'units' => MedicineUnit::query()
                ->with(['drugType', 'batch', 'manufacturer', 'currentOwner'])
                ->when($this->search, fn ($query) => $query->where(function ($query) {
                    $query->where('uuid', 'like', "%{$this->search}%")
                        ->orWhere('status', 'like', "%{$this->search}%")
                        ->orWhereHas('drugType', fn ($query) => $query->where('name', 'like', "%{$this->search}%"))
                        ->orWhereHas('batch', fn ($query) => $query->where('batch_number', 'like', "%{$this->search}%"));
                }))
                ->when($this->statusFilter, fn ($query) => $query->where('status', $this->statusFilter))
                ->when($this->organizationFilter, fn ($query) => $query->where(function ($query) {
                    $query->where('manufacturer_id', $this->organizationFilter)
                        ->orWhere('current_owner_id', $this->organizationFilter);
                }))
                ->when($this->dateFrom, fn ($query) => $query->whereDate('created_at', '>=', $this->dateFrom))
                ->when($this->dateTo, fn ($query) => $query->whereDate('created_at', '<=', $this->dateTo))
                ->latest()
                ->paginate(10),
            'organizations' => Organization::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }
}
