@php
    $tones = [
        ['bar' => 'bg-cyan-300', 'panel' => 'bg-cyan-50 border-cyan-100'],
        ['bar' => 'bg-amber-300', 'panel' => 'bg-amber-50 border-amber-100'],
        ['bar' => 'bg-rose-500', 'panel' => 'bg-rose-50 border-rose-100'],
        ['bar' => 'bg-zinc-950', 'panel' => 'bg-stone-50 border-zinc-200'],
    ];

    $quickActions = [
        ['label' => 'Create batch', 'route' => route('manufacturer.batches'), 'accent' => 'bg-cyan-300'],
        ['label' => 'Generate units', 'route' => route('manufacturer.units'), 'accent' => 'bg-amber-300'],
        ['label' => 'Transfer stock', 'route' => route('manufacturer.units'), 'accent' => 'bg-rose-500'],
        ['label' => 'Transfer history', 'route' => route('manufacturer.transfers'), 'accent' => 'bg-zinc-950'],
    ];
@endphp

<div class="space-y-5 sm:space-y-6">
    <section class="overflow-hidden rounded-lg border border-zinc-800 bg-zinc-950 text-white shadow-sm">
        <div class="grid gap-6 p-5 sm:p-6 lg:grid-cols-[1fr_22rem] lg:items-end">
            <div>
                <div class="inline-flex border border-amber-300/40 px-3 py-1 text-xs font-extrabold uppercase tracking-[0.18em] text-amber-200">Licensed production</div>
                <h3 class="mt-5 text-3xl font-extrabold leading-tight tracking-tight sm:text-4xl">Batch, unit, and transfer control.</h3>
                <p class="mt-3 max-w-2xl text-sm leading-6 text-zinc-300">Track active licenses, create compliant batches, generate UUID units, and move stock into approved pharmacy networks.</p>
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

    <section class="grid gap-3 sm:grid-cols-2 xl:grid-cols-5">
        @foreach ($cards as $label => $value)
            @php($tone = $tones[$loop->index % count($tones)])
            <article class="app-stat-card {{ $tone['panel'] }}">
                <div class="flex items-start justify-between gap-3 xl:block">
                    <div>
                        <div class="text-xs font-extrabold uppercase tracking-[0.14em] text-zinc-500">{{ $label }}</div>
                        <div class="mt-3 text-3xl font-extrabold tracking-tight text-zinc-950">{{ number_format($value) }}</div>
                    </div>
                    <div class="h-10 w-10 {{ $tone['bar'] }} xl:mt-5"></div>
                </div>
            </article>
        @endforeach
    </section>

    <section class="app-surface overflow-hidden">
        <div class="flex items-center justify-between gap-4 border-b border-zinc-200 px-5 py-4">
            <div>
                <h2 class="text-base font-extrabold text-zinc-950">Recent transfers</h2>
                <p class="mt-1 text-xs font-semibold text-zinc-500">Latest outbound custody events</p>
            </div>
            <a href="{{ route('manufacturer.transfers') }}" class="app-secondary-button hidden sm:inline-flex">View all</a>
        </div>
        <div class="divide-y divide-zinc-100">
            @forelse ($recentTransfers as $transfer)
                <div class="grid gap-3 px-5 py-4 sm:grid-cols-[1fr_auto] sm:items-center">
                    <div class="min-w-0">
                        <div class="truncate font-mono text-xs font-bold text-zinc-600">{{ $transfer->medicineUnit?->uuid }}</div>
                        <div class="mt-1 text-sm font-extrabold text-zinc-950">{{ $transfer->medicineUnit?->drugType?->name }}</div>
                        <div class="mt-1 text-xs font-semibold text-zinc-500">To {{ $transfer->toOrganization?->name }}</div>
                    </div>
                    <x-app-status-badge :status="$transfer->status" />
                </div>
            @empty
                <x-app-empty-state title="No transfers yet" body="Outbound transfer activity will appear after stock is sent to an approved pharmacy." />
            @endforelse
        </div>
    </section>
</div>
