<?php

namespace App\Livewire\Manufacturer;

use App\Models\Batch;
use App\Models\DrugType;
use App\Services\BatchService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;
use Livewire\WithPagination;

class Batches extends Component
{
    use AuthorizesRequests, WithPagination;

    public string $search = '';

    public string $statusFilter = '';

    public string $dateFrom = '';

    public string $dateTo = '';

    public ?int $drug_type_id = null;

    public string $batch_number = '';

    public string $manufacture_date = '';

    public string $expiry_date = '';

    public int $quantity = 1;

    public function mount(): void
    {
        $this->manufacture_date = now()->toDateString();
        $this->expiry_date = now()->addYear()->toDateString();
    }

    public function updated(string $property): void
    {
        if (in_array($property, ['search', 'statusFilter', 'dateFrom', 'dateTo'], true)) {
            $this->resetPage();
        }
    }

    public function create(BatchService $batchService): void
    {
        $this->authorize('create', Batch::class);

        $data = $this->validate([
            'drug_type_id' => ['required', 'exists:drug_types,id'],
            'batch_number' => ['required', 'string', 'max:255', 'unique:batches,batch_number'],
            'manufacture_date' => ['required', 'date', 'before_or_equal:today'],
            'expiry_date' => ['required', 'date', 'after:manufacture_date'],
            'quantity' => ['required', 'integer', 'min:1', 'max:10000'],
        ]);

        $batchService->create(auth()->user(), DrugType::findOrFail($data['drug_type_id']), $data);

        $this->reset(['drug_type_id', 'batch_number']);
        $this->quantity = 1;
        $this->manufacture_date = now()->toDateString();
        $this->expiry_date = now()->addYear()->toDateString();
        session()->flash('status', 'Batch created.');
    }

    public function render()
    {
        $organizationId = auth()->user()->organization_id;

        return view('livewire.manufacturer.batches', [
            'batches' => Batch::query()
                ->with('drugType')
                ->where('manufacturer_id', $organizationId)
                ->when($this->search, fn ($query) => $query->where(function ($query) {
                    $query->where('batch_number', 'like', "%{$this->search}%")
                        ->orWhere('status', 'like', "%{$this->search}%")
                        ->orWhereHas('drugType', fn ($query) => $query->where('name', 'like', "%{$this->search}%"));
                }))
                ->when($this->statusFilter, fn ($query) => $query->where('status', $this->statusFilter))
                ->when($this->dateFrom, fn ($query) => $query->whereDate('created_at', '>=', $this->dateFrom))
                ->when($this->dateTo, fn ($query) => $query->whereDate('created_at', '<=', $this->dateTo))
                ->latest()
                ->paginate(10),
            'drugTypes' => DrugType::query()
                ->where('status', 'active')
                ->whereHas('licenses', function ($query) use ($organizationId) {
                    $query->where('organization_id', $organizationId)
                        ->where('status', 'active')
                        ->whereDate('expires_at', '>=', now()->toDateString());
                })
                ->orderBy('name')
                ->get(),
        ]);
    }
}
