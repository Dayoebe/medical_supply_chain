<div class="space-y-6">
    @if (session('status'))
        <div class="rounded-md border border-cyan-200 bg-cyan-50 px-4 py-3 text-sm text-cyan-800">{{ session('status') }}</div>
    @endif

    <form wire:submit="create" class="app-action-card">
        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-5">
            <div>
                <label for="batch_drug">Drug type</label>
                <select id="batch_drug" wire:model="drug_type_id" class="mt-1 w-full">
                    <option value="">Select licensed drug</option>
                    @foreach ($drugTypes as $drugType)
                        <option value="{{ $drugType->id }}">{{ $drugType->name }}</option>
                    @endforeach
                </select>
                @error('drug_type_id') <div class="mt-1 text-xs text-red-600">{{ $message }}</div> @enderror
            </div>
            <div>
                <label for="batch_number">Batch number</label>
                <input id="batch_number" wire:model="batch_number" class="mt-1 w-full">
                @error('batch_number') <div class="mt-1 text-xs text-red-600">{{ $message }}</div> @enderror
            </div>
            <div>
                <label for="manufacture_date">Manufactured</label>
                <input id="manufacture_date" wire:model="manufacture_date" type="date" class="mt-1 w-full">
            </div>
            <div>
                <label for="expiry_date">Expires</label>
                <input id="expiry_date" wire:model="expiry_date" type="date" class="mt-1 w-full">
                @error('expiry_date') <div class="mt-1 text-xs text-red-600">{{ $message }}</div> @enderror
            </div>
            <div>
                <label for="quantity">Quantity</label>
                <input id="quantity" wire:model="quantity" type="number" min="1" class="mt-1 w-full">
            </div>
        </div>
        <div class="mt-4 flex justify-end">
            <button class="app-primary-button">Create Batch</button>
        </div>
    </form>

    <div class="app-surface overflow-hidden">
        <div class="app-card-header">
            <div>
                <h2 class="app-card-title">My Batches</h2>
                <p class="app-card-kicker">Production batches under active license scope</p>
            </div>
            <button type="button" x-on:click="luminaryExportTable('manufacturer-batches-table', 'luminary-manufacturer-batches.csv')" class="app-secondary-button">Export CSV</button>
        </div>

        <div class="app-filter-bar">
            <input wire:model.live.debounce.300ms="search" placeholder="Search batch, drug, status">
            <select wire:model.live="statusFilter">
                <option value="">All statuses</option>
                @foreach (['created', 'recalled'] as $status)
                    <option value="{{ $status }}">{{ ucfirst($status) }}</option>
                @endforeach
            </select>
            <input wire:model.live="dateFrom" type="date" aria-label="From date">
            <input wire:model.live="dateTo" type="date" aria-label="To date">
            <button type="button" wire:click="$set('search', '')" class="app-secondary-button">Clear Search</button>
        </div>

        <div class="app-table-wrap">
            <table id="manufacturer-batches-table" class="app-table">
                <thead>
                    <tr>
                        <th>Batch</th>
                        <th>Drug</th>
                        <th>Dates</th>
                        <th>Quantity</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($batches as $batch)
                        <tr>
                            <td class="font-extrabold text-zinc-950">{{ $batch->batch_number }}</td>
                            <td>{{ $batch->drugType?->name }}</td>
                            <td>{{ $batch->manufacture_date->toDateString() }} to {{ $batch->expiry_date->toDateString() }}</td>
                            <td>{{ number_format($batch->quantity) }}</td>
                            <td><x-app-status-badge :status="$batch->status" /></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5"><x-app-empty-state title="No batches found" body="Create a batch or adjust the filters." /></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-zinc-200 px-5 py-4">{{ $batches->links() }}</div>
    </div>
</div>
