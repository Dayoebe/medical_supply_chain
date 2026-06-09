<div class="space-y-6">
    @if (session('status'))
        <div class="rounded-md border border-cyan-200 bg-cyan-50 px-4 py-3 text-sm text-cyan-800">{{ session('status') }}</div>
    @endif

    <form wire:submit="create" class="app-action-card">
        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-5">
            <div>
                <label for="name">Medicine name</label>
                <input id="name" wire:model="name" class="mt-1 w-full">
                @error('name') <div class="mt-1 text-xs text-red-600">{{ $message }}</div> @enderror
            </div>
            <div>
                <label for="generic_name">Generic name</label>
                <input id="generic_name" wire:model="generic_name" class="mt-1 w-full">
            </div>
            <div>
                <label for="dosage_form">Dosage form</label>
                <input id="dosage_form" wire:model="dosage_form" class="mt-1 w-full">
            </div>
            <div>
                <label for="strength">Strength</label>
                <input id="strength" wire:model="strength" class="mt-1 w-full">
            </div>
            <div class="flex items-end">
                <button class="app-primary-button w-full">Register</button>
            </div>
        </div>
        <div class="mt-4">
            <label for="description">Description</label>
            <textarea id="description" wire:model="description" rows="2" class="mt-1 w-full"></textarea>
        </div>
    </form>

    <div class="app-surface overflow-hidden">
        <div class="app-card-header">
            <div>
                <h2 class="app-card-title">Drug Types</h2>
                <p class="app-card-kicker">Approved product master data and activation state</p>
            </div>
            <button type="button" x-on:click="luminaryExportTable('regulator-drug-types-table', 'luminary-drug-types.csv')" class="app-secondary-button">Export CSV</button>
        </div>

        <div class="app-filter-bar">
            <input wire:model.live.debounce.300ms="search" placeholder="Search medicine, generic, strength">
            <select wire:model.live="statusFilter">
                <option value="">All statuses</option>
                @foreach (['active', 'inactive'] as $status)
                    <option value="{{ $status }}">{{ ucfirst($status) }}</option>
                @endforeach
            </select>
            <input wire:model.live="dateFrom" type="date" aria-label="From date">
            <input wire:model.live="dateTo" type="date" aria-label="To date">
            <button type="button" wire:click="$set('search', '')" class="app-secondary-button">Clear Search</button>
        </div>

        <div class="app-table-wrap">
            <table id="regulator-drug-types-table" class="app-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Generic</th>
                        <th>Form</th>
                        <th>Strength</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($drugTypes as $drugType)
                        <tr>
                            <td class="font-extrabold text-zinc-950">{{ $drugType->name }}</td>
                            <td>{{ $drugType->generic_name ?? '-' }}</td>
                            <td>{{ $drugType->dosage_form ?? '-' }}</td>
                            <td>{{ $drugType->strength ?? '-' }}</td>
                            <td><x-app-status-badge :status="$drugType->status" /></td>
                            <td class="text-right">
                                <button wire:click="setStatus({{ $drugType->id }}, '{{ $drugType->status === 'active' ? 'inactive' : 'active' }}')" class="app-secondary-button min-h-9 px-3 py-1.5 text-xs">
                                    {{ $drugType->status === 'active' ? 'Deactivate' : 'Activate' }}
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6"><x-app-empty-state title="No drug types found" body="Register a medicine or adjust the filters." /></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-zinc-200 px-5 py-4">{{ $drugTypes->links() }}</div>
    </div>
</div>
