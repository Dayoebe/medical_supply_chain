@php
    $tones = [
        ['bar' => 'bg-cyan-300', 'panel' => 'bg-cyan-50 border-cyan-100'],
        ['bar' => 'bg-amber-300', 'panel' => 'bg-amber-50 border-amber-100'],
        ['bar' => 'bg-rose-500', 'panel' => 'bg-rose-50 border-rose-100'],
        ['bar' => 'bg-zinc-950', 'panel' => 'bg-stone-50 border-zinc-200'],
    ];
@endphp

<div class="space-y-5 sm:space-y-6">
    @if (session('status'))
        <div class="border border-cyan-200 bg-cyan-50 px-4 py-3 text-sm font-bold text-cyan-800">{{ session('status') }}</div>
    @endif

    <section class="overflow-hidden rounded-lg border border-zinc-800 bg-zinc-950 text-white shadow-sm">
        <div class="grid gap-6 p-5 sm:p-6 lg:grid-cols-[1fr_24rem] lg:items-end">
            <div>
                <div class="inline-flex border border-cyan-300/40 px-3 py-1 text-xs font-extrabold uppercase tracking-[0.18em] text-cyan-200">Super admin control</div>
                <h3 class="mt-5 text-3xl font-extrabold leading-tight tracking-tight sm:text-4xl">Create staff and delegate access.</h3>
                <p class="mt-3 max-w-2xl text-sm leading-6 text-zinc-300">Add operational users, assign regulator, manufacturer, pharmacy, or super-admin authority, and connect staff to the organization they operate under.</p>
            </div>
            <div class="grid grid-cols-2 gap-2">
                @foreach ($summary as $label => $value)
                    <div class="border border-white/10 bg-white/[0.04] p-3">
                        <div class="text-[0.68rem] font-extrabold uppercase tracking-[0.16em] text-zinc-500">{{ $label }}</div>
                        <div class="mt-2 text-2xl font-extrabold text-white">{{ number_format($value) }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="app-surface overflow-hidden">
        <div class="app-card-header">
            <div>
                <h2 class="app-card-title">Production onboarding</h2>
                <p class="app-card-kicker">Move from seeded demo data into a real operating network</p>
            </div>
            <div class="text-sm font-extrabold text-zinc-700">
                {{ collect($onboardingSteps)->where('complete', true)->count() }} / {{ count($onboardingSteps) }} complete
            </div>
        </div>

        <div class="grid gap-3 p-4 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($onboardingSteps as $step)
                <article @class([
                    'border p-4 shadow-sm',
                    'border-cyan-200 bg-cyan-50' => $step['complete'],
                    'border-zinc-200 bg-white' => ! $step['complete'],
                ])>
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <div class="text-xs font-extrabold uppercase tracking-[0.16em] {{ $step['complete'] ? 'text-cyan-700' : 'text-zinc-500' }}">
                                Step {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}
                            </div>
                            <h3 class="mt-3 text-base font-extrabold text-zinc-950">{{ $step['title'] }}</h3>
                        </div>
                        <x-app-status-badge :status="$step['complete'] ? 'active' : 'pending'" :label="$step['complete'] ? 'Done' : 'Next'" />
                    </div>
                    <p class="mt-3 text-sm leading-6 text-zinc-600">{{ $step['body'] }}</p>
                    <a href="{{ $step['route'] }}" class="app-secondary-button mt-4 w-full">{{ $step['action'] }}</a>
                </article>
            @endforeach
        </div>
    </section>

    <section class="grid gap-5 xl:grid-cols-[0.82fr_1.18fr]">
        <form wire:submit="createStaff" class="app-action-card" x-data="{ role: @entangle('role') }">
            <div class="h-1 w-16 bg-cyan-300"></div>
            <h2 class="mt-5 text-xl font-extrabold text-zinc-950">Add staff</h2>
            <p class="mt-2 text-sm leading-6 text-zinc-600">Create a verified account and assign the first workspace delegation immediately.</p>

            <div class="mt-5 grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="staff_name">Full name</label>
                    <input id="staff_name" wire:model="name" class="mt-1 w-full">
                    @error('name') <div class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</div> @enderror
                </div>
                <div>
                    <label for="staff_email">Email</label>
                    <input id="staff_email" wire:model="email" type="email" class="mt-1 w-full">
                    @error('email') <div class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</div> @enderror
                </div>
                <div>
                    <label for="staff_password">Temporary password</label>
                    <input id="staff_password" wire:model="password" type="password" class="mt-1 w-full">
                    @error('password') <div class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</div> @enderror
                </div>
                <div>
                    <label for="staff_role">Role</label>
                    <select id="staff_role" wire:model.live="role" x-model="role" class="mt-1 w-full">
                        @foreach ($roles as $roleOption)
                            <option value="{{ $roleOption }}">{{ ucwords(str_replace('-', ' ', $roleOption)) }}</option>
                        @endforeach
                    </select>
                    @error('role') <div class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</div> @enderror
                </div>
                <div class="sm:col-span-2">
                    <label for="staff_organization">Organization</label>
                    <select id="staff_organization" wire:model="organization_id" x-bind:disabled="role === 'super-admin'" class="mt-1 w-full disabled:bg-stone-100 disabled:text-zinc-400">
                        <option value="">Select organization</option>
                        @foreach ($organizations as $organization)
                            <option value="{{ $organization->id }}">{{ $organization->name }} ({{ ucwords($organization->type) }})</option>
                        @endforeach
                    </select>
                    @error('organization_id') <div class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</div> @enderror
                </div>
            </div>

            <button class="app-primary-button mt-5 w-full">Create Staff</button>
        </form>

        <section class="app-surface overflow-hidden">
            <div class="app-card-header">
                <div>
                    <h2 class="app-card-title">Staff delegation</h2>
                    <p class="app-card-kicker">Update role and organization assignments</p>
                </div>
                <div class="grid gap-2 sm:flex sm:items-center">
                    <input wire:model.live.debounce.300ms="search" placeholder="Search staff" class="w-full sm:w-64">
                    <button type="button" x-on:click="luminaryExportTable('super-admin-staff-table', 'luminary-staff-delegation.csv')" class="app-secondary-button">Export CSV</button>
                </div>
            </div>

            <table id="super-admin-staff-table" class="hidden">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Organization</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($staffUsers as $staff)
                        <tr>
                            <td>{{ $staff->name }}</td>
                            <td>{{ $staff->email }}</td>
                            <td>{{ $staff->roles->first()?->name ?? 'unassigned' }}</td>
                            <td>{{ $staff->organization?->name ?? 'No organization' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="grid gap-3 p-4">
                @forelse ($staffUsers as $staff)
                    @php($roleName = $staff->roles->first()?->name ?? 'unassigned')
                    @php($tone = $tones[$loop->index % count($tones)])
                    <article class="border {{ $tone['panel'] }} p-4">
                        <div class="grid gap-4 lg:grid-cols-[minmax(0,1fr)_13rem_15rem_auto] lg:items-end">
                            <div class="min-w-0">
                                <div class="flex items-center gap-3">
                                    <span class="h-10 w-10 shrink-0 {{ $tone['bar'] }}"></span>
                                    <div class="min-w-0">
                                        <h3 class="truncate text-sm font-extrabold text-zinc-950">{{ $staff->name }}</h3>
                                        <p class="truncate text-xs font-semibold text-zinc-500">{{ $staff->email }}</p>
                                    </div>
                                </div>
                                <div class="mt-3 flex flex-wrap gap-2">
                                    <span class="border border-zinc-300 bg-white px-2 py-1 text-[0.68rem] font-extrabold uppercase tracking-[0.14em] text-zinc-700">{{ ucwords(str_replace('-', ' ', $roleName)) }}</span>
                                    <span class="border border-zinc-300 bg-white px-2 py-1 text-[0.68rem] font-extrabold uppercase tracking-[0.14em] text-zinc-500">{{ $staff->organization?->name ?? 'No organization' }}</span>
                                </div>
                            </div>

                            <div>
                                <label for="role_{{ $staff->id }}">Role</label>
                                <select id="role_{{ $staff->id }}" wire:model="staffRoles.{{ $staff->id }}" class="mt-1 w-full">
                                    @foreach ($roles as $roleOption)
                                        <option value="{{ $roleOption }}">{{ ucwords(str_replace('-', ' ', $roleOption)) }}</option>
                                    @endforeach
                                </select>
                                @error("staffRoles.{$staff->id}") <div class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</div> @enderror
                            </div>

                            <div>
                                <label for="org_{{ $staff->id }}">Organization</label>
                                <select id="org_{{ $staff->id }}" wire:model="staffOrganizations.{{ $staff->id }}" class="mt-1 w-full">
                                    <option value="">No organization</option>
                                    @foreach ($organizations as $organization)
                                        <option value="{{ $organization->id }}">{{ $organization->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <button type="button" wire:click="updateStaff({{ $staff->id }})" class="app-secondary-button w-full">Save</button>
                        </div>
                    </article>
                @empty
                    <x-app-empty-state title="No staff found" body="Create a staff account or adjust the search term." />
                @endforelse
            </div>
        </section>
    </section>
</div>
