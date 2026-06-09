<div class="space-y-6" x-data="{ recallUnitId: null, recallBatchId: null }">
    @if (session('status'))
        <div class="rounded-md border border-cyan-200 bg-cyan-50 px-4 py-3 text-sm text-cyan-800">{{ session('status') }}</div>
    @endif

    <div class="app-surface overflow-hidden">
        <div class="app-card-header">
            <div>
                <h2 class="app-card-title">Medicine Units</h2>
                <p class="app-card-kicker">Unit-level status, owner, expiry, recall, and verification controls</p>
            </div>
            <button type="button" x-on:click="luminaryExportTable('regulator-units-table', 'luminary-regulator-units.csv')" class="app-secondary-button">Export CSV</button>
        </div>

        <div class="app-filter-bar">
            <input wire:model.live.debounce.300ms="search" placeholder="Search UUID, drug, batch">
            <select wire:model.live="statusFilter">
                <option value="">All statuses</option>
                @foreach (['created', 'in_transit', 'received', 'sold', 'recalled', 'suspicious'] as $status)
                    <option value="{{ $status }}">{{ ucwords(str_replace('_', ' ', $status)) }}</option>
                @endforeach
            </select>
            <select wire:model.live="organizationFilter">
                <option value="">All organizations</option>
                @foreach ($organizations as $organization)
                    <option value="{{ $organization->id }}">{{ $organization->name }}</option>
                @endforeach
            </select>
            <input wire:model.live="dateFrom" type="date" aria-label="From date">
            <input wire:model.live="dateTo" type="date" aria-label="To date">
        </div>

        <div class="app-table-wrap">
            <table id="regulator-units-table" class="app-table">
                <thead>
                    <tr>
                        <th>UUID</th>
                        <th>Drug</th>
                        <th>Batch</th>
                        <th>Owner</th>
                        <th>Expiry</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($units as $unit)
                        <tr>
                            <td class="font-mono text-xs font-bold text-zinc-800">{{ $unit->uuid }}</td>
                            <td>{{ $unit->drugType?->name }}</td>
                            <td>{{ $unit->batch?->batch_number }}</td>
                            <td>{{ $unit->currentOwner?->name ?? 'Public sale' }}</td>
                            <td>{{ $unit->batch?->expiry_date?->toDateString() }}</td>
                            <td><x-app-status-badge :status="$unit->status" /></td>
                            <td>
                                <div class="flex min-w-72 justify-end gap-2">
                                    <a href="{{ route('verify.show', $unit->uuid) }}" target="_blank" class="app-secondary-button min-h-9 px-3 py-1.5 text-xs">Verify</a>
                                    <button type="button" x-on:click="recallUnitId = {{ $unit->id }}; recallBatchId = null" class="app-danger-button min-h-9 px-3 py-1.5 text-xs">Recall Unit</button>
                                    <button type="button" x-on:click="recallBatchId = {{ $unit->batch_id }}; recallUnitId = null" class="app-danger-button min-h-9 px-3 py-1.5 text-xs">Recall Batch</button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7"><x-app-empty-state title="No medicine units found" body="Try changing search, status, organization, or date filters." /></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-zinc-200 px-5 py-4">{{ $units->links() }}</div>
    </div>

    <div x-cloak x-show="recallUnitId || recallBatchId" class="fixed inset-0 z-50 flex items-center justify-center bg-zinc-950/50 p-4">
        <div x-on:click.outside="recallUnitId = null; recallBatchId = null" class="w-full max-w-lg rounded-lg bg-white p-5 shadow-xl">
            <h3 class="text-base font-extrabold text-zinc-950">Recall medicine</h3>
            <textarea wire:model="recallReason" rows="3" placeholder="Recall reason" class="mt-4 w-full"></textarea>
            @error('recallReason') <div class="mt-1 text-xs text-red-600">{{ $message }}</div> @enderror
            <div class="mt-5 flex justify-end gap-2">
                <button type="button" x-on:click="recallUnitId = null; recallBatchId = null" class="app-secondary-button">Cancel</button>
                <button type="button" x-on:click="recallUnitId ? $wire.recallUnit(recallUnitId) : $wire.recallBatch(recallBatchId); recallUnitId = null; recallBatchId = null" class="app-danger-button bg-rose-700 text-white hover:bg-rose-800">Recall</button>
            </div>
        </div>
    </div>
</div>
