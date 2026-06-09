<div class="space-y-6">
    @if (session('status'))
        <div class="rounded-md border border-cyan-200 bg-cyan-50 px-4 py-3 text-sm text-cyan-800">{{ session('status') }}</div>
    @endif

    <div class="grid gap-6 xl:grid-cols-3">
        <form wire:submit="verify" class="app-action-card">
            <h2 class="text-base font-extrabold text-zinc-950">Verify Unit</h2>
            <input wire:model="verify_uuid" placeholder="Medicine UUID" class="mt-4 w-full">
            @error('verify_uuid') <div class="mt-1 text-xs text-red-600">{{ $message }}</div> @enderror
            <button class="app-primary-button mt-4">Verify</button>
            @if ($verification_status)
                <div class="mt-4 rounded-md bg-stone-50 p-3 text-sm">
                    <x-app-status-badge :status="$verification_status" />
                    <div class="mt-2 text-zinc-600">{{ $verification_message }}</div>
                    @if ($verificationUnit)
                        <div class="mt-2 text-xs font-semibold text-zinc-500">{{ $verificationUnit->drugType?->name }} | {{ $verificationUnit->batch?->batch_number }}</div>
                    @endif
                </div>
            @endif
        </form>

        <form wire:submit="sell" class="app-action-card">
            <h2 class="text-base font-extrabold text-zinc-950">Dispense Medicine</h2>
            <select wire:model="sell_unit_id" class="mt-4 w-full">
                <option value="">Select unit</option>
                @foreach ($sellableUnits as $unit)
                    <option value="{{ $unit->id }}">{{ $unit->uuid }}</option>
                @endforeach
            </select>
            @error('sell_unit_id') <div class="mt-1 text-xs text-red-600">{{ $message }}</div> @enderror
            <input wire:model="recipient_name" placeholder="Patient name or blank for anonymous sale" class="mt-3 w-full">
            <button class="app-primary-button mt-4">Mark Sold</button>
        </form>

        <form wire:submit="report" class="app-action-card">
            <h2 class="text-base font-extrabold text-zinc-950">Report Suspicious</h2>
            <select wire:model="report_unit_id" class="mt-4 w-full">
                <option value="">Select unit</option>
                @foreach ($reportableUnits as $unit)
                    <option value="{{ $unit->id }}">{{ $unit->uuid }}</option>
                @endforeach
            </select>
            @error('report_unit_id') <div class="mt-1 text-xs text-red-600">{{ $message }}</div> @enderror
            <textarea wire:model="report_reason" rows="2" placeholder="Reason" class="mt-3 w-full"></textarea>
            @error('report_reason') <div class="mt-1 text-xs text-red-600">{{ $message }}</div> @enderror
            <button class="app-danger-button mt-4">Report</button>
        </form>
    </div>

    <div class="app-surface overflow-hidden">
        <div class="app-card-header">
            <div>
                <h2 class="app-card-title">Stock</h2>
                <p class="app-card-kicker">Received products, expiry, manufacturer, and dispensing state</p>
            </div>
            <button type="button" x-on:click="luminaryExportTable('pharmacy-stock-table', 'luminary-pharmacy-stock.csv')" class="app-secondary-button">Export CSV</button>
        </div>

        <div class="app-filter-bar">
            <input wire:model.live.debounce.300ms="search" placeholder="Search UUID, drug, status">
            <select wire:model.live="statusFilter">
                <option value="">All statuses</option>
                @foreach (['received', 'sold', 'recalled', 'suspicious'] as $status)
                    <option value="{{ $status }}">{{ ucfirst($status) }}</option>
                @endforeach
            </select>
            <input wire:model.live="dateFrom" type="date" aria-label="From date">
            <input wire:model.live="dateTo" type="date" aria-label="To date">
            <button type="button" wire:click="$set('search', '')" class="app-secondary-button">Clear Search</button>
        </div>

        <div class="app-table-wrap">
            <table id="pharmacy-stock-table" class="app-table">
                <thead>
                    <tr>
                        <th>UUID</th>
                        <th>Drug</th>
                        <th>Manufacturer</th>
                        <th>Expiry</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($units as $unit)
                        <tr>
                            <td class="font-mono text-xs font-bold text-zinc-800">{{ $unit->uuid }}</td>
                            <td>{{ $unit->drugType?->name }}</td>
                            <td>{{ $unit->manufacturer?->name }}</td>
                            <td>{{ $unit->batch?->expiry_date?->toDateString() }}</td>
                            <td><x-app-status-badge :status="$unit->status" /></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5"><x-app-empty-state title="No stock found" body="Accepted transfers will appear here for verification and dispensing." /></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-zinc-200 px-5 py-4">{{ $units->links() }}</div>
    </div>
</div>
