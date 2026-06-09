<div class="space-y-6" x-data="{ revokeId: null }">
    @if (session('status'))
        <div class="rounded-md border border-cyan-200 bg-cyan-50 px-4 py-3 text-sm text-cyan-800">{{ session('status') }}</div>
    @endif

    <form wire:submit="issue" class="app-action-card">
        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-5">
            <div>
                <label for="license_org">Organization</label>
                <select id="license_org" wire:model="organization_id" class="mt-1 w-full">
                    <option value="">Select organization</option>
                    @foreach ($organizations as $organization)
                        <option value="{{ $organization->id }}">{{ $organization->name }} ({{ $organization->type }})</option>
                    @endforeach
                </select>
                @error('organization_id') <div class="mt-1 text-xs text-red-600">{{ $message }}</div> @enderror
            </div>
            <div>
                <label for="license_drug">Drug type</label>
                <select id="license_drug" wire:model="drug_type_id" class="mt-1 w-full">
                    <option value="">Select drug</option>
                    @foreach ($drugTypes as $drugType)
                        <option value="{{ $drugType->id }}">{{ $drugType->name }}</option>
                    @endforeach
                </select>
                @error('drug_type_id') <div class="mt-1 text-xs text-red-600">{{ $message }}</div> @enderror
            </div>
            <div>
                <label for="license_number">License number</label>
                <input id="license_number" wire:model="license_number" placeholder="Auto if blank" class="mt-1 w-full">
                @error('license_number') <div class="mt-1 text-xs text-red-600">{{ $message }}</div> @enderror
            </div>
            <div>
                <label for="license_type">License type</label>
                <input id="license_type" wire:model="license_type" class="mt-1 w-full">
            </div>
            <div>
                <label for="license_expiry">Expires</label>
                <input id="license_expiry" wire:model="expires_at" type="date" class="mt-1 w-full">
                @error('expires_at') <div class="mt-1 text-xs text-red-600">{{ $message }}</div> @enderror
            </div>
        </div>
        <div class="mt-4 flex justify-end">
            <button class="app-primary-button">Issue License</button>
        </div>
    </form>

    <div class="app-surface overflow-hidden">
        <div class="app-card-header">
            <div>
                <h2 class="app-card-title">Licenses</h2>
                <p class="app-card-kicker">Filter by organization, status, and issue date</p>
            </div>
            <button type="button" x-on:click="luminaryExportTable('regulator-licenses-table', 'luminary-licenses.csv')" class="app-secondary-button">Export CSV</button>
        </div>

        <div class="app-filter-bar">
            <input wire:model.live.debounce.300ms="search" placeholder="Search license, drug, organization">
            <select wire:model.live="statusFilter">
                <option value="">All statuses</option>
                @foreach (['active', 'revoked', 'expired'] as $status)
                    <option value="{{ $status }}">{{ ucfirst($status) }}</option>
                @endforeach
            </select>
            <select wire:model.live="filterOrganization">
                <option value="">All organizations</option>
                @foreach ($filterOrganizations as $organization)
                    <option value="{{ $organization->id }}">{{ $organization->name }}</option>
                @endforeach
            </select>
            <input wire:model.live="dateFrom" type="date" aria-label="From date">
            <input wire:model.live="dateTo" type="date" aria-label="To date">
        </div>

        <div class="app-table-wrap">
            <table id="regulator-licenses-table" class="app-table">
                <thead>
                    <tr>
                        <th>License</th>
                        <th>Organization</th>
                        <th>Drug</th>
                        <th>Expires</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($licenses as $license)
                        <tr>
                            <td>
                                <div class="font-extrabold text-zinc-950">{{ $license->license_number }}</div>
                                <div class="mt-1 text-xs font-semibold text-zinc-500">{{ $license->license_type }}</div>
                            </td>
                            <td>{{ $license->organization?->name }}</td>
                            <td>{{ $license->drugType?->name }}</td>
                            <td>{{ $license->expires_at->toFormattedDateString() }}</td>
                            <td><x-app-status-badge :status="$license->status" /></td>
                            <td>
                                <div class="flex min-w-72 items-center justify-end gap-2">
                                    <input type="date" wire:model="prolongUntil.{{ $license->id }}" class="w-40 text-xs">
                                    <button wire:click="prolong({{ $license->id }})" class="app-secondary-button min-h-9 px-3 py-1.5 text-xs">Prolong</button>
                                    <button type="button" x-on:click="revokeId = {{ $license->id }}" class="app-danger-button min-h-9 px-3 py-1.5 text-xs">Revoke</button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6"><x-app-empty-state title="No licenses found" body="Try changing search, organization, status, or date filters." /></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-zinc-200 px-5 py-4">{{ $licenses->links() }}</div>
    </div>

    <div x-cloak x-show="revokeId" class="fixed inset-0 z-50 flex items-center justify-center bg-zinc-950/50 p-4">
        <div x-on:click.outside="revokeId = null" class="w-full max-w-md rounded-lg bg-white p-5 shadow-xl">
            <h3 class="text-base font-extrabold text-zinc-950">Revoke license</h3>
            <p class="mt-2 text-sm text-zinc-600">Revoking a license prevents new units from being generated under it.</p>
            <div class="mt-5 flex justify-end gap-2">
                <button type="button" x-on:click="revokeId = null" class="app-secondary-button">Cancel</button>
                <button type="button" x-on:click="$wire.revoke(revokeId); revokeId = null" class="app-danger-button bg-rose-700 text-white hover:bg-rose-800">Revoke</button>
            </div>
        </div>
    </div>
</div>
