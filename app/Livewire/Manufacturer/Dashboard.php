<?php

namespace App\Livewire\Manufacturer;

use App\Models\Batch;
use App\Models\License;
use App\Models\MedicineUnit;
use App\Models\Transfer;
use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        $organizationId = auth()->user()->organization_id;

        return view('livewire.manufacturer.dashboard', [
            'cards' => [
                'Active licenses' => License::where('organization_id', $organizationId)->where('status', 'active')->count(),
                'Batches' => Batch::where('manufacturer_id', $organizationId)->count(),
                'Units in stock' => MedicineUnit::where('current_owner_id', $organizationId)->whereIn('status', ['created', 'received'])->count(),
                'Units in transit' => MedicineUnit::where('manufacturer_id', $organizationId)->where('status', 'in_transit')->count(),
                'Transfers' => Transfer::where('from_organization_id', $organizationId)->count(),
            ],
            'recentTransfers' => Transfer::query()
                ->with(['medicineUnit.drugType', 'toOrganization'])
                ->where('from_organization_id', $organizationId)
                ->latest()
                ->limit(8)
                ->get(),
        ]);
    }
}
