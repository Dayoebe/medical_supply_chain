<div class="app-surface overflow-hidden">
    <div class="app-card-header">
        <div>
            <h2 class="app-card-title">Transfer History</h2>
            <p class="app-card-kicker">Outbound custody events and receiving status</p>
        </div>
        <button type="button" x-on:click="luminaryExportTable('manufacturer-transfers-table', 'luminary-manufacturer-transfers.csv')" class="app-secondary-button">Export CSV</button>
    </div>

    <div class="app-filter-bar">
        <input wire:model.live.debounce.300ms="search" placeholder="Search UUID, drug, pharmacy">
        <select wire:model.live="statusFilter">
            <option value="">All statuses</option>
            @foreach (['pending', 'accepted', 'rejected', 'sold'] as $status)
                <option value="{{ $status }}">{{ ucfirst($status) }}</option>
            @endforeach
        </select>
        <input wire:model.live="dateFrom" type="date" aria-label="From date">
        <input wire:model.live="dateTo" type="date" aria-label="To date">
        <button type="button" wire:click="$set('search', '')" class="app-secondary-button">Clear Search</button>
    </div>

    <div class="app-table-wrap">
        <table id="manufacturer-transfers-table" class="app-table">
            <thead>
                <tr>
                    <th>Unit</th>
                    <th>Drug</th>
                    <th>To</th>
                    <th>Status</th>
                    <th>Accepted by</th>
                    <th>Time</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($transfers as $transfer)
                    <tr>
                        <td class="font-mono text-xs font-bold text-zinc-800">{{ $transfer->medicineUnit?->uuid }}</td>
                        <td>{{ $transfer->medicineUnit?->drugType?->name }}</td>
                        <td>{{ $transfer->toOrganization?->name ?? $transfer->recipient_name }}</td>
                        <td><x-app-status-badge :status="$transfer->status" /></td>
                        <td>{{ $transfer->accepter?->name ?? '-' }}</td>
                        <td>{{ $transfer->created_at->toDayDateTimeString() }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6"><x-app-empty-state title="No transfers found" body="Transfer events will appear here after stock is sent to a pharmacy." /></td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="border-t border-zinc-200 px-5 py-4">{{ $transfers->links() }}</div>
</div>
