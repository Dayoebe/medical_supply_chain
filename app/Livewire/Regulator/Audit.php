<?php

namespace App\Livewire\Regulator;

use App\Models\VerificationLog;
use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Activitylog\Models\Activity;

class Audit extends Component
{
    use WithPagination;

    public string $tab = 'activity';

    public string $search = '';

    public string $resultStatus = '';

    public string $dateFrom = '';

    public string $dateTo = '';

    public function setTab(string $tab): void
    {
        if (in_array($tab, ['activity', 'verification'], true)) {
            $this->tab = $tab;
            $this->resetPage('activitiesPage');
            $this->resetPage('verificationPage');
        }
    }

    public function updated(string $property): void
    {
        if (in_array($property, ['search', 'resultStatus', 'dateFrom', 'dateTo'], true)) {
            $this->resetPage('activitiesPage');
            $this->resetPage('verificationPage');
        }
    }

    public function render()
    {
        return view('livewire.regulator.audit', [
            'activities' => Activity::query()
                ->with('causer')
                ->when($this->search, fn ($query) => $query->where(function ($query) {
                    $query->where('event', 'like', "%{$this->search}%")
                        ->orWhere('description', 'like', "%{$this->search}%")
                        ->orWhere('subject_type', 'like', "%{$this->search}%")
                        ->orWhereHas('causer', fn ($query) => $query->where('name', 'like', "%{$this->search}%")->orWhere('email', 'like', "%{$this->search}%"));
                }))
                ->when($this->dateFrom, fn ($query) => $query->whereDate('created_at', '>=', $this->dateFrom))
                ->when($this->dateTo, fn ($query) => $query->whereDate('created_at', '<=', $this->dateTo))
                ->latest()
                ->paginate(10, ['*'], 'activitiesPage'),
            'verificationLogs' => VerificationLog::query()
                ->with('medicineUnit.drugType')
                ->when($this->search, fn ($query) => $query->where(function ($query) {
                    $query->where('uuid_searched', 'like', "%{$this->search}%")
                        ->orWhere('result_status', 'like', "%{$this->search}%")
                        ->orWhere('ip_address', 'like', "%{$this->search}%")
                        ->orWhereHas('medicineUnit.drugType', fn ($query) => $query->where('name', 'like', "%{$this->search}%"));
                }))
                ->when($this->resultStatus, fn ($query) => $query->where('result_status', $this->resultStatus))
                ->when($this->dateFrom, fn ($query) => $query->whereDate('created_at', '>=', $this->dateFrom))
                ->when($this->dateTo, fn ($query) => $query->whereDate('created_at', '<=', $this->dateTo))
                ->latest()
                ->paginate(10, ['*'], 'verificationPage'),
        ]);
    }
}
