<?php

namespace App\Livewire\Regulator;

use App\Models\DrugType;
use App\Models\License;
use App\Models\MedicineUnit;
use App\Models\Organization;
use App\Models\Transfer;
use App\Models\VerificationLog;
use Livewire\Component;
use Spatie\Activitylog\Models\Activity;

class Dashboard extends Component
{
    public function render()
    {
        return view('livewire.regulator.dashboard', [
            'cards' => [
                'Drug types' => DrugType::count(),
                'Active licenses' => License::where('status', 'active')->count(),
                'Medicine units' => MedicineUnit::count(),
                'Pending transfers' => Transfer::where('status', 'pending')->count(),
                'Verification scans' => VerificationLog::count(),
                'Pending organizations' => Organization::where('status', 'pending')->count(),
            ],
            'recentActivities' => Activity::query()
                ->latest()
                ->limit(8)
                ->get(),
        ]);
    }
}
