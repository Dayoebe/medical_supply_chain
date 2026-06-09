<?php

namespace App\Livewire\Pharmacy;

use App\Models\MedicineUnit;
use App\Models\SuspiciousReport;
use App\Models\Transfer;
use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        $organizationId = auth()->user()->organization_id;

        return view('livewire.pharmacy.dashboard', [
            'cards' => [
                'Pending receipts' => Transfer::where('to_organization_id', $organizationId)->where('status', 'pending')->count(),
                'Units in stock' => MedicineUnit::where('current_owner_id', $organizationId)->where('status', 'received')->count(),
                'Sold units' => MedicineUnit::where('current_owner_id', $organizationId)->where('status', 'sold')->count(),
                'Suspicious reports' => SuspiciousReport::where('organization_id', $organizationId)->count(),
            ],
            'incomingTransfers' => Transfer::query()
                ->with(['medicineUnit.drugType', 'fromOrganization'])
                ->where('to_organization_id', $organizationId)
                ->where('status', 'pending')
                ->latest()
                ->limit(8)
                ->get(),
        ]);
    }
}
