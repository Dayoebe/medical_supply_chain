<div class="space-y-6" x-data="{ acceptId: null, rejectId: null }">
    @if (session('status'))
        <div class="rounded-md border border-cyan-200 bg-cyan-50 px-4 py-3 text-sm text-cyan-800">{{ session('status') }}</div>
    @endif

    <div class="app-surface overflow-hidden">
        <div class="app-card-header">
            <div>
                <h2 class="app-card-title">Incoming Transfers</h2>
                <p class="app-card-kicker">Review inbound custody, accept clean stock, or reject exceptions</p>
            </div>
            <button type="button" x-on:click="luminaryExportTable('pharmacy-incoming-table', 'luminary-pharmacy-incoming.csv')" class="app-secondary-button">Export CSV</button>
        </div>

        <div class="app-filter-bar">
            <input wire:model.live.debounce.300ms="search" placeholder="Search UUID, drug, manufacturer">
            <select wire:model.live="statusFilter">
                <option value="">All statuses</option>
                @foreach (['pending', 'accepted', 'rejected'] as $status)
                    <option value="{{ $status }}">{{ ucfirst($status) }}</option>
                @endforeach
            </select>
            <input wire:model.live="dateFrom" type="date" aria-label="From date">
            <input wire:model.live="dateTo" type="date" aria-label="To date">
            <button type="button" wire:click="$set('search', '')" class="app-secondary-button">Clear Search</button>
        </div>

        <div class="app-table-wrap">
            <table id="pharmacy-incoming-table" class="app-table">
                <thead>
                    <tr>
                        <th>Unit</th>
                        <th>Drug</th>
                        <th>From</th>
                        <th>Expiry</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transfers as $transfer)
                        <tr>
                            <td class="font-mono text-xs font-bold text-zinc-800">{{ $transfer->medicineUnit?->uuid }}</td>
                            <td>{{ $transfer->medicineUnit?->drugType?->name }}</td>
                            <td>{{ $transfer->fromOrganization?->name }}</td>
                            <td>{{ $transfer->medicineUnit?->batch?->expiry_date?->toDateString() }}</td>
                            <td><x-app-status-badge :status="$transfer->status" /></td>
                            <td>
                                @if ($transfer->status === 'pending')
                                    <div class="flex justify-end gap-2">
                                        <button type="button" x-on:click="acceptId = {{ $transfer->id }}" class="app-secondary-button min-h-9 px-3 py-1.5 text-xs">Accept</button>
                                        <button type="button" x-on:click="rejectId = {{ $transfer->id }}" class="app-danger-button min-h-9 px-3 py-1.5 text-xs">Reject</button>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6"><x-app-empty-state title="No incoming transfers found" body="Inbound stock awaiting pharmacy action will appear here." /></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-zinc-200 px-5 py-4">{{ $transfers->links() }}</div>
    </div>

    <div x-cloak x-show="acceptId || rejectId" class="fixed inset-0 z-50 flex items-center justify-center bg-zinc-950/50 p-4">
        <div x-on:click.outside="acceptId = null; rejectId = null" class="w-full max-w-md rounded-lg bg-white p-5 shadow-xl">
            <h3 class="text-base font-extrabold text-zinc-950" x-text="acceptId ? 'Accept transfer' : 'Reject transfer'"></h3>
            <p class="mt-2 text-sm text-zinc-600">This action updates the medicine unit ownership and audit trail.</p>
            <div class="mt-5 flex justify-end gap-2">
                <button type="button" x-on:click="acceptId = null; rejectId = null" class="app-secondary-button">Cancel</button>
                <button type="button" x-show="acceptId" x-on:click="$wire.accept(acceptId); acceptId = null" class="app-primary-button">Accept</button>
                <button type="button" x-show="rejectId" x-on:click="$wire.reject(rejectId); rejectId = null" class="app-danger-button bg-rose-700 text-white hover:bg-rose-800">Reject</button>
            </div>
        </div>
    </div>
</div>
