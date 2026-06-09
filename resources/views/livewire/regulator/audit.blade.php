<div class="space-y-5">
    <section class="app-surface overflow-hidden">
        <div class="app-card-header">
            <div>
                <h2 class="app-card-title">Audit timeline</h2>
                <p class="app-card-kicker">Review operational events and public verification checks</p>
            </div>
            <div class="grid gap-2 sm:flex sm:items-center">
                <div class="inline-flex rounded-md border border-zinc-200 bg-white p-1 shadow-sm">
                    <button wire:click="setTab('activity')" @class(['rounded px-4 py-2 text-sm font-extrabold', 'bg-zinc-950 text-white' => $tab === 'activity', 'text-zinc-600 hover:bg-stone-50' => $tab !== 'activity'])>Activity</button>
                    <button wire:click="setTab('verification')" @class(['rounded px-4 py-2 text-sm font-extrabold', 'bg-zinc-950 text-white' => $tab === 'verification', 'text-zinc-600 hover:bg-stone-50' => $tab !== 'verification'])>Verification</button>
                </div>
                <a href="{{ route('regulator.audit.export.activity') }}" class="app-secondary-button">Activity CSV</a>
                <a href="{{ route('regulator.audit.export.verification') }}" class="app-secondary-button">Verification CSV</a>
            </div>
        </div>

        <div class="app-filter-bar">
            <input wire:model.live.debounce.300ms="search" placeholder="Search event, UUID, user, IP">
            @if ($tab === 'verification')
                <select wire:model.live="resultStatus">
                    <option value="">All results</option>
                    @foreach (['genuine', 'expired', 'recalled', 'suspicious', 'sold', 'not_found'] as $status)
                        <option value="{{ $status }}">{{ ucwords(str_replace('_', ' ', $status)) }}</option>
                    @endforeach
                </select>
            @else
                <select disabled>
                    <option>All activity events</option>
                </select>
            @endif
            <input wire:model.live="dateFrom" type="date" aria-label="From date">
            <input wire:model.live="dateTo" type="date" aria-label="To date">
            <button type="button" x-on:click="luminaryExportTable('{{ $tab === 'activity' ? 'audit-activity-table' : 'audit-verification-table' }}', '{{ $tab === 'activity' ? 'luminary-audit-activity.csv' : 'luminary-verification-logs.csv' }}')" class="app-secondary-button">Export CSV</button>
        </div>
    </section>

    @if ($tab === 'activity')
        <section class="grid gap-5 xl:grid-cols-[0.44fr_0.56fr]">
            <div class="app-timeline">
                @forelse ($activities->getCollection()->take(5) as $activity)
                    <article class="app-timeline-item">
                        <div class="flex items-start gap-3">
                            <span class="mt-1 h-3 w-3 shrink-0 rounded-full bg-cyan-300"></span>
                            <div class="min-w-0">
                                <div class="truncate text-sm font-extrabold text-zinc-950">{{ $activity->event ?? $activity->description }}</div>
                                <div class="mt-1 text-xs font-semibold text-zinc-500">{{ $activity->causer?->name ?? 'System' }} - {{ $activity->created_at->diffForHumans() }}</div>
                            </div>
                        </div>
                    </article>
                @empty
                    <x-app-empty-state title="No audit timeline yet" body="Operational activity will appear after staff begin using the workspace." />
                @endforelse
            </div>

            <div class="app-surface overflow-hidden">
                <div class="app-table-wrap">
                    <table id="audit-activity-table" class="app-table">
                        <thead>
                            <tr>
                                <th>Event</th>
                                <th>User</th>
                                <th>Subject</th>
                                <th>Hash</th>
                                <th>Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($activities as $activity)
                                <tr>
                                    <td class="font-extrabold text-zinc-950">{{ $activity->event ?? $activity->description }}</td>
                                    <td>{{ $activity->causer?->name ?? 'System' }}</td>
                                    <td>{{ class_basename($activity->subject_type) }} #{{ $activity->subject_id }}</td>
                                    <td class="font-mono text-xs">{{ Str::limit((string) $activity->properties->get('event_hash'), 20, '') ?: '-' }}</td>
                                    <td>{{ $activity->created_at->toDayDateTimeString() }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5"><x-app-empty-state title="No activity found" body="Try changing the search or date filters." /></td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="border-t border-zinc-200 px-5 py-4">{{ $activities->links() }}</div>
            </div>
        </section>
    @else
        <section class="app-surface overflow-hidden">
            <div class="app-table-wrap">
                <table id="audit-verification-table" class="app-table">
                    <thead>
                        <tr>
                            <th>UUID searched</th>
                            <th>Drug</th>
                            <th>Result</th>
                            <th>IP</th>
                            <th>Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($verificationLogs as $log)
                            <tr>
                                <td class="font-mono text-xs text-zinc-800">{{ $log->uuid_searched }}</td>
                                <td>{{ $log->medicineUnit?->drugType?->name ?? '-' }}</td>
                                <td><x-app-status-badge :status="$log->result_status" /></td>
                                <td>{{ $log->ip_address ?? '-' }}</td>
                                <td>{{ $log->created_at->toDayDateTimeString() }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5"><x-app-empty-state title="No verification logs found" body="Public and internal verification checks will appear here." /></td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="border-t border-zinc-200 px-5 py-4">{{ $verificationLogs->links() }}</div>
        </section>
    @endif
</div>
