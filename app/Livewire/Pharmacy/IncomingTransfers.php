<?php

namespace App\Livewire\Pharmacy;

use App\Models\Transfer;
use App\Services\TransferService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;
use Livewire\WithPagination;

class IncomingTransfers extends Component
{
    use AuthorizesRequests, WithPagination;

    public string $search = '';

    public string $statusFilter = '';

    public string $dateFrom = '';

    public string $dateTo = '';

    public function updated(string $property): void
    {
        if (in_array($property, ['search', 'statusFilter', 'dateFrom', 'dateTo'], true)) {
            $this->resetPage();
        }
    }

    public function accept(Transfer $transfer, TransferService $transferService): void
    {
        $this->authorize('accept', $transfer);
        $transferService->accept(auth()->user(), $transfer);
        session()->flash('status', 'Transfer accepted.');
    }

    public function reject(Transfer $transfer, TransferService $transferService): void
    {
        $this->authorize('reject', $transfer);
        $transferService->reject(auth()->user(), $transfer);
        session()->flash('status', 'Transfer rejected.');
    }

    public function render()
    {
        return view('livewire.pharmacy.incoming-transfers', [
            'transfers' => Transfer::query()
                ->with(['medicineUnit.drugType', 'medicineUnit.batch', 'fromOrganization'])
                ->where('to_organization_id', auth()->user()->organization_id)
                ->when($this->search, fn ($query) => $query->where(function ($query) {
                    $query->where('status', 'like', "%{$this->search}%")
                        ->orWhereHas('medicineUnit', fn ($query) => $query->where('uuid', 'like', "%{$this->search}%"))
                        ->orWhereHas('medicineUnit.drugType', fn ($query) => $query->where('name', 'like', "%{$this->search}%"))
                        ->orWhereHas('fromOrganization', fn ($query) => $query->where('name', 'like', "%{$this->search}%"));
                }))
                ->when($this->statusFilter, fn ($query) => $query->where('status', $this->statusFilter))
                ->when($this->dateFrom, fn ($query) => $query->whereDate('created_at', '>=', $this->dateFrom))
                ->when($this->dateTo, fn ($query) => $query->whereDate('created_at', '<=', $this->dateTo))
                ->latest()
                ->paginate(10),
        ]);
    }
}
