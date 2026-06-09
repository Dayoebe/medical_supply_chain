<div class="app-surface overflow-hidden">
    <div class="app-card-header">
        <div>
            <h2 class="app-card-title">Transfers</h2>
            <p class="app-card-kicker">Custody movement across manufacturers, pharmacies, and public sale records</p>
        </div>
        <button type="button" x-on:click="luminaryExportTable('regulator-transfers-table', 'luminary-regulator-transfers.csv')" class="app-secondary-button">Export CSV</button>
    </div>

    <div class="app-filter-bar">
        <input wire:model.live.debounce.300ms="search" placeholder="Search UUID, organization, recipient">
        <select wire:model.live="statusFilter">
            <option value="">All statuses</option>
            @foreach (['pending', 'accepted', 'rejected', 'sold'] as $status)
                <option value="{{ $status }}">{{ ucfirst($status) }}</option>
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
        <table id="regulator-transfers-table" class="app-table">
            <thead>
                <tr>
                    <th>Unit</th>
                    <th>From</th>
                    <th>To</th>
                    <th>Status</th>
                    <th>Initiated</th>
                    <th>Accepted</th>
                    <th>Hash</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($transfers as $transfer)
                    <tr>
                        <td>
                            <div class="font-mono text-xs font-bold text-zinc-800">{{ $transfer->medicineUnit?->uuid }}</div>
                            <div class="mt-1 text-xs font-semibold text-zinc-500">{{ $transfer->medicineUnit?->drugType?->name }}</div>
                        </td>
                        <td>{{ $transfer->fromOrganization?->name }}</td>
                        <td>{{ $transfer->toOrganization?->name ?? $transfer->recipient_name ?? 'Public sale' }}</td>
                        <td><x-app-status-badge :status="$transfer->status" /></td>
                        <td>{{ $transfer->created_at->toDayDateTimeString() }}</td>
                        <td>{{ $transfer->accepted_at?->toDayDateTimeString() ?? '-' }}</td>
                        <td class="font-mono text-xs">{{ Str::limit($transfer->event_hash, 16, '') ?: '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7"><x-app-empty-state title="No transfers found" body="Try changing the search, status, organization, or date filters." /></td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="border-t border-zinc-200 px-5 py-4">{{ $transfers->links() }}</div>
</div>
