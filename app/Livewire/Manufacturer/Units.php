<?php

namespace App\Livewire\Manufacturer;

use App\Models\Batch;
use App\Models\MedicineUnit;
use App\Models\Organization;
use App\Services\MedicineUnitService;
use App\Services\TransferService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;
use Livewire\WithPagination;

class Units extends Component
{
    use AuthorizesRequests, WithPagination;

    public ?int $batch_id = null;

    public int $count = 1;

    public string $search = '';

    public string $statusFilter = '';

    public string $dateFrom = '';

    public string $dateTo = '';

    public ?int $transfer_unit_id = null;

    public ?int $to_organization_id = null;

    public function updated(string $property): void
    {
        if (in_array($property, ['search', 'statusFilter', 'dateFrom', 'dateTo'], true)) {
            $this->resetPage();
        }
    }

    public function generate(MedicineUnitService $medicineUnitService): void
    {
        $data = $this->validate([
            'batch_id' => ['required', 'exists:batches,id'],
            'count' => ['required', 'integer', 'min:1', 'max:1000'],
        ]);

        $batch = Batch::findOrFail($data['batch_id']);
        $this->authorize('generateUnits', $batch);

        $medicineUnitService->generate(auth()->user(), $batch, $data['count']);
        $this->reset(['batch_id']);
        $this->count = 1;
        session()->flash('status', 'Medicine units generated.');
    }

    public function transfer(TransferService $transferService): void
    {
        $data = $this->validate([
            'transfer_unit_id' => ['required', 'exists:medicine_units,id'],
            'to_organization_id' => ['required', 'exists:organizations,id'],
        ]);

        $unit = MedicineUnit::findOrFail($data['transfer_unit_id']);
        $this->authorize('transfer', $unit);

        $transferService->initiateToPharmacy(
            auth()->user(),
            $unit,
            Organization::findOrFail($data['to_organization_id'])
        );

        $this->reset(['transfer_unit_id', 'to_organization_id']);
        session()->flash('status', 'Transfer initiated.');
    }

    public function render()
    {
        $organizationId = auth()->user()->organization_id;

        return view('livewire.manufacturer.units', [
            'batches' => Batch::query()
                ->withCount('medicineUnits')
                ->where('manufacturer_id', $organizationId)
                ->latest()
                ->get(),
            'units' => MedicineUnit::query()
                ->with(['drugType', 'batch', 'currentOwner'])
                ->where('manufacturer_id', $organizationId)
                ->when($this->search, fn ($query) => $query->where(function ($query) {
                    $query->where('uuid', 'like', "%{$this->search}%")
                        ->orWhere('status', 'like', "%{$this->search}%")
                        ->orWhereHas('drugType', fn ($query) => $query->where('name', 'like', "%{$this->search}%"));
                }))
                ->when($this->statusFilter, fn ($query) => $query->where('status', $this->statusFilter))
                ->when($this->dateFrom, fn ($query) => $query->whereDate('created_at', '>=', $this->dateFrom))
                ->when($this->dateTo, fn ($query) => $query->whereDate('created_at', '<=', $this->dateTo))
                ->latest()
                ->paginate(10),
            'transferableUnits' => MedicineUnit::query()
                ->where('manufacturer_id', $organizationId)
                ->where('current_owner_id', $organizationId)
                ->where('status', 'created')
                ->orderByDesc('id')
                ->limit(500)
                ->get(),
            'pharmacies' => Organization::query()
                ->where('type', 'pharmacy')
                ->where('status', 'approved')
                ->orderBy('name')
                ->get(),
        ]);
    }
}
