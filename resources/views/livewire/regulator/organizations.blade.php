<div class="space-y-6">
    @if (session('status'))
        <div class="rounded-md border border-cyan-200 bg-cyan-50 px-4 py-3 text-sm text-cyan-800">{{ session('status') }}</div>
    @endif

    <form wire:submit="create" class="app-action-card">
        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            <div>
                <label for="org_name">Name</label>
                <input id="org_name" wire:model="name" class="mt-1 w-full">
                @error('name') <div class="mt-1 text-xs text-red-600">{{ $message }}</div> @enderror
            </div>
            <div>
                <label for="org_type">Type</label>
                <select id="org_type" wire:model="type" class="mt-1 w-full">
                    <option value="manufacturer">Manufacturer</option>
                    <option value="pharmacy">Pharmacy</option>
                    <option value="regulator">Regulator</option>
                </select>
            </div>
            <div>
                <label for="org_email">Email</label>
                <input id="org_email" wire:model="email" type="email" class="mt-1 w-full">
            </div>
            <div>
                <label for="org_phone">Phone</label>
                <input id="org_phone" wire:model="phone" class="mt-1 w-full">
            </div>
            <div class="md:col-span-2">
                <label for="org_address">Address</label>
                <input id="org_address" wire:model="address" class="mt-1 w-full">
            </div>
        </div>
        <div class="mt-4 flex justify-end">
            <button class="app-primary-button">Register Organization</button>
        </div>
    </form>

    <div class="app-surface overflow-hidden">
        <div class="app-card-header">
            <div>
                <h2 class="app-card-title">Organizations</h2>
                <p class="app-card-kicker">Approval, suspension, and operating type review</p>
            </div>
            <button type="button" x-on:click="luminaryExportTable('regulator-organizations-table', 'luminary-organizations.csv')" class="app-secondary-button">Export CSV</button>
        </div>

        <div class="app-filter-bar">
            <input wire:model.live.debounce.300ms="search" placeholder="Search name, email, type, status">
            <select wire:model.live="typeFilter">
                <option value="">All types</option>
                @foreach (['regulator', 'manufacturer', 'pharmacy'] as $type)
                    <option value="{{ $type }}">{{ ucfirst($type) }}</option>
                @endforeach
            </select>
            <select wire:model.live="statusFilter">
                <option value="">All statuses</option>
                @foreach (['pending', 'approved', 'rejected', 'suspended'] as $status)
                    <option value="{{ $status }}">{{ ucfirst($status) }}</option>
                @endforeach
            </select>
            <input wire:model.live="dateFrom" type="date" aria-label="From date">
            <input wire:model.live="dateTo" type="date" aria-label="To date">
        </div>

        <div class="app-table-wrap">
            <table id="regulator-organizations-table" class="app-table">
                <thead>
                    <tr>
                        <th>Organization</th>
                        <th>Type</th>
                        <th>Contact</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($organizations as $organization)
                        <tr>
                            <td>
                                <div class="font-extrabold text-zinc-950">{{ $organization->name }}</div>
                                <div class="mt-1 text-xs font-semibold text-zinc-500">{{ $organization->address ?? '-' }}</div>
                            </td>
                            <td class="capitalize">{{ $organization->type }}</td>
                            <td>
                                <div>{{ $organization->email ?? '-' }}</div>
                                <div class="text-xs font-semibold text-zinc-500">{{ $organization->phone ?? '-' }}</div>
                            </td>
                            <td><x-app-status-badge :status="$organization->status" /></td>
                            <td>
                                <div class="flex min-w-72 justify-end gap-2">
                                    @foreach (['approved', 'rejected', 'suspended'] as $status)
                                        <button wire:click="setStatus({{ $organization->id }}, '{{ $status }}')" class="{{ $status === 'approved' ? 'app-secondary-button' : 'app-danger-button' }} min-h-9 px-3 py-1.5 text-xs capitalize">{{ $status }}</button>
                                    @endforeach
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5"><x-app-empty-state title="No organizations found" body="Try changing search, type, status, or date filters." /></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-zinc-200 px-5 py-4">{{ $organizations->links() }}</div>
    </div>
</div>
