<div class="space-y-6" x-data="{ transferOpen: false }">
    @if (session('status'))
        <div class="rounded-md border border-cyan-200 bg-cyan-50 px-4 py-3 text-sm text-cyan-800">{{ session('status') }}</div>
    @endif

    <div class="grid gap-6 xl:grid-cols-2">
        <form wire:submit="generate" class="app-action-card">
            <h2 class="text-base font-extrabold text-zinc-950">Generate Medicine Units</h2>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="unit_batch">Batch</label>
                    <select id="unit_batch" wire:model="batch_id" class="mt-1 w-full">
                        <option value="">Select batch</option>
                        @foreach ($batches as $batch)
                            <option value="{{ $batch->id }}">{{ $batch->batch_number }} ({{ $batch->quantity - $batch->medicine_units_count }} left)</option>
                        @endforeach
                    </select>
                    @error('batch_id') <div class="mt-1 text-xs text-red-600">{{ $message }}</div> @enderror
                </div>
                <div>
                    <label for="unit_count">Count</label>
                    <input id="unit_count" wire:model="count" type="number" min="1" class="mt-1 w-full">
                    @error('count') <div class="mt-1 text-xs text-red-600">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="mt-4 flex justify-end">
                <button class="app-primary-button">Generate</button>
            </div>
        </form>

        <form wire:submit="transfer" class="app-action-card">
            <h2 class="text-base font-extrabold text-zinc-950">Transfer to Pharmacy</h2>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="transfer_unit">Unit</label>
                    <select id="transfer_unit" wire:model="transfer_unit_id" class="mt-1 w-full">
                        <option value="">Select unit</option>
                        @foreach ($transferableUnits as $unit)
                            <option value="{{ $unit->id }}">{{ $unit->uuid }}</option>
                        @endforeach
                    </select>
                    @error('transfer_unit_id') <div class="mt-1 text-xs text-red-600">{{ $message }}</div> @enderror
                </div>
                <div>
                    <label for="to_organization">Pharmacy</label>
                    <select id="to_organization" wire:model="to_organization_id" class="mt-1 w-full">
                        <option value="">Select pharmacy</option>
                        @foreach ($pharmacies as $pharmacy)
                            <option value="{{ $pharmacy->id }}">{{ $pharmacy->name }}</option>
                        @endforeach
                    </select>
                    @error('to_organization_id') <div class="mt-1 text-xs text-red-600">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="mt-4 flex justify-end">
                <button class="app-primary-button">Initiate Transfer</button>
            </div>
        </form>
    </div>

    <div class="app-surface overflow-hidden">
        <div class="app-card-header">
            <div>
                <h2 class="app-card-title">Medicine Units</h2>
                <p class="app-card-kicker">Generated unit identity, owner state, and QR verification access</p>
            </div>
            <button type="button" x-on:click="luminaryExportTable('manufacturer-units-table', 'luminary-manufacturer-units.csv')" class="app-secondary-button">Export CSV</button>
        </div>

        <div class="app-filter-bar">
            <input wire:model.live.debounce.300ms="search" placeholder="Search UUID, drug, status">
            <select wire:model.live="statusFilter">
                <option value="">All statuses</option>
                @foreach (['created', 'in_transit', 'received', 'sold', 'recalled', 'suspicious'] as $status)
                    <option value="{{ $status }}">{{ ucwords(str_replace('_', ' ', $status)) }}</option>
                @endforeach
            </select>
            <input wire:model.live="dateFrom" type="date" aria-label="From date">
            <input wire:model.live="dateTo" type="date" aria-label="To date">
            <button type="button" wire:click="$set('search', '')" class="app-secondary-button">Clear Search</button>
        </div>

        <div class="app-table-wrap">
            <table id="manufacturer-units-table" class="app-table">
                <thead>
                    <tr>
                        <th>UUID</th>
                        <th>Drug</th>
                        <th>Batch</th>
                        <th>Owner</th>
                        <th>Status</th>
                        <th>QR</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($units as $unit)
                        <tr>
                            <td class="font-mono text-xs font-bold text-zinc-800">{{ $unit->uuid }}</td>
                            <td>{{ $unit->drugType?->name }}</td>
                            <td>{{ $unit->batch?->batch_number }}</td>
                            <td>{{ $unit->currentOwner?->name ?? 'Public sale' }}</td>
                            <td><x-app-status-badge :status="$unit->status" /></td>
                            <td>
                                <a href="{{ route('verify.show', $unit->uuid) }}" target="_blank" class="app-secondary-button min-h-9 px-3 py-1.5 text-xs">Open</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6"><x-app-empty-state title="No medicine units found" body="Generate units or adjust the filters." /></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-zinc-200 px-5 py-4">{{ $units->links() }}</div>
    </div>
</div>
