@php
    $tones = [
        ['bar' => 'bg-cyan-300', 'text' => 'text-cyan-700', 'panel' => 'bg-cyan-50 border-cyan-100'],
        ['bar' => 'bg-amber-300', 'text' => 'text-amber-700', 'panel' => 'bg-amber-50 border-amber-100'],
        ['bar' => 'bg-rose-500', 'text' => 'text-rose-700', 'panel' => 'bg-rose-50 border-rose-100'],
        ['bar' => 'bg-zinc-950', 'text' => 'text-zinc-700', 'panel' => 'bg-stone-50 border-zinc-200'],
    ];

    $quickActions = [
        ['label' => 'Register drug', 'route' => route('regulator.drug-types'), 'accent' => 'bg-cyan-300'],
        ['label' => 'Review organizations', 'route' => route('regulator.organizations'), 'accent' => 'bg-amber-300'],
        ['label' => 'Issue license', 'route' => route('regulator.licenses'), 'accent' => 'bg-rose-500'],
        ['label' => 'Inspect units', 'route' => route('regulator.units'), 'accent' => 'bg-zinc-950'],
    ];
@endphp

<div class="space-y-5 sm:space-y-6">
    <section class="overflow-hidden rounded-lg border border-zinc-800 bg-zinc-950 text-white shadow-sm">
        <div class="grid gap-6 p-5 sm:p-6 lg:grid-cols-[1fr_22rem] lg:items-end">
            <div>
                <div class="inline-flex border border-cyan-300/40 px-3 py-1 text-xs font-extrabold uppercase tracking-[0.18em] text-cyan-200">Regulatory command</div>
                <h3 class="mt-5 text-3xl font-extrabold leading-tight tracking-tight sm:text-4xl">Market oversight in one control surface.</h3>
                <p class="mt-3 max-w-2xl text-sm leading-6 text-zinc-300">Monitor approvals, licensing, verification demand, custody movement, and audit activity from a mobile-ready operations view.</p>
            </div>
            <div class="grid grid-cols-2 gap-2">
                @foreach ($quickActions as $action)
                    <a href="{{ $action['route'] }}" class="border border-white/10 bg-white/[0.04] p-3 text-sm font-extrabold text-white">
                        <span class="mb-3 block h-1 w-10 {{ $action['accent'] }}"></span>
                        {{ $action['label'] }}
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
        @foreach ($cards as $label => $value)
            @php($tone = $tones[$loop->index % count($tones)])
            <article class="app-stat-card {{ $tone['panel'] }}">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <div class="text-xs font-extrabold uppercase tracking-[0.14em] text-zinc-500">{{ $label }}</div>
                        <div class="mt-3 text-3xl font-extrabold tracking-tight text-zinc-950">{{ number_format($value) }}</div>
                    </div>
                    <div class="h-10 w-10 {{ $tone['bar'] }}"></div>
                </div>
            </article>
        @endforeach
    </section>

    <section class="app-surface overflow-hidden">
        <div class="flex items-center justify-between gap-4 border-b border-zinc-200 px-5 py-4">
            <div>
                <h2 class="text-base font-extrabold text-zinc-950">Recent audit activity</h2>
                <p class="mt-1 text-xs font-semibold text-zinc-500">Latest critical events across the traceability system</p>
            </div>
            <a href="{{ route('regulator.audit') }}" class="app-secondary-button hidden sm:inline-flex">Open audit</a>
        </div>
        <div class="divide-y divide-zinc-100">
            @forelse ($recentActivities as $activity)
                <div class="grid gap-3 px-5 py-4 sm:grid-cols-[1fr_auto] sm:items-center">
                    <div class="min-w-0">
                        <div class="truncate text-sm font-extrabold text-zinc-950">{{ $activity->event ?? $activity->description }}</div>
                        <div class="mt-1 text-xs font-semibold text-zinc-500">{{ $activity->causer?->name ?? 'System' }}</div>
                    </div>
                    <div class="text-xs font-bold text-zinc-500 sm:text-right">{{ $activity->created_at->diffForHumans() }}</div>
                </div>
            @empty
                <x-app-empty-state title="No audit activity yet" body="Regulatory events will appear after staff begin approving, licensing, recalling, or reviewing records." />
            @endforelse
        </div>
    </section>
</div>
