<?php

namespace App\Livewire\Pharmacy;

use App\Models\MedicineUnit;
use App\Services\TransferService;
use App\Services\VerificationService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;
use Livewire\WithPagination;

class Stock extends Component
{
    use AuthorizesRequests, WithPagination;

    public string $search = '';

    public string $statusFilter = '';

    public string $dateFrom = '';

    public string $dateTo = '';

    public ?int $sell_unit_id = null;

    public string $recipient_name = '';

    public ?int $report_unit_id = null;

    public string $report_reason = '';

    public string $verify_uuid = '';

    public ?string $verification_status = null;

    public string $verification_message = '';

    public ?int $verification_unit_id = null;

    public function updated(string $property): void
    {
        if (in_array($property, ['search', 'statusFilter', 'dateFrom', 'dateTo'], true)) {
            $this->resetPage();
        }
    }

    public function sell(TransferService $transferService): void
    {
        $data = $this->validate([
            'sell_unit_id' => ['required', 'exists:medicine_units,id'],
            'recipient_name' => ['nullable', 'string', 'max:255'],
        ]);

        $unit = MedicineUnit::findOrFail($data['sell_unit_id']);
        $this->authorize('dispense', $unit);

        $transferService->markSold(auth()->user(), $unit, $data['recipient_name'] ?: null);
        $this->reset(['sell_unit_id', 'recipient_name']);
        session()->flash('status', 'Medicine marked as sold or dispensed.');
    }

    public function report(TransferService $transferService): void
    {
        $data = $this->validate([
            'report_unit_id' => ['required', 'exists:medicine_units,id'],
            'report_reason' => ['required', 'string', 'max:2000'],
        ]);

        $unit = MedicineUnit::findOrFail($data['report_unit_id']);
        $this->authorize('reportSuspicious', $unit);

        $transferService->reportSuspicious(auth()->user(), $unit, $data['report_reason']);
        $this->reset(['report_unit_id', 'report_reason']);
        session()->flash('status', 'Suspicious medicine reported.');
    }

    public function verify(VerificationService $verificationService): void
    {
        $this->validate(['verify_uuid' => ['required', 'string', 'max:80']]);
        $result = $verificationService->verify($this->verify_uuid, request());
        $this->verification_status = $result['status'];
        $this->verification_message = $result['message'];
        $this->verification_unit_id = $result['unit']?->id;
    }

    public function render()
    {
        $organizationId = auth()->user()->organization_id;

        return view('livewire.pharmacy.stock', [
            'units' => MedicineUnit::query()
                ->with(['drugType', 'batch', 'manufacturer'])
                ->where('current_owner_id', $organizationId)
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
            'sellableUnits' => MedicineUnit::query()
                ->where('current_owner_id', $organizationId)
                ->where('status', 'received')
                ->orderByDesc('id')
                ->limit(500)
                ->get(),
            'reportableUnits' => MedicineUnit::query()
                ->where('current_owner_id', $organizationId)
                ->orderByDesc('id')
                ->limit(500)
                ->get(),
            'verificationUnit' => $this->verification_unit_id
                ? MedicineUnit::with(['drugType', 'batch', 'manufacturer', 'currentOwner'])->find($this->verification_unit_id)
                : null,
        ]);
    }
}
