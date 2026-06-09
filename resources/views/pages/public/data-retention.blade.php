@extends('layouts.public')

@section('title', 'Data Retention | Luminary')
@section('description', 'Data retention principles for Luminary operational records, verification logs, audit events, contact inquiries, and account data.')

@section('content')
    <section class="bg-white py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <p class="brand-eyebrow text-cyan-700">Data retention</p>
            <h1 class="mt-5 max-w-4xl text-4xl font-extrabold leading-tight tracking-tight text-zinc-950 sm:text-5xl">Retention rules should protect both compliance evidence and privacy.</h1>
            <p class="mt-6 max-w-3xl text-lg leading-8 text-zinc-600">Medicine traceability programs need durable records, but retention must still be intentional. Luminary separates operational records, verification logs, account data, and support inquiries so policies can be mapped clearly.</p>
        </div>
    </section>

    <section class="border-y border-zinc-200 bg-stone-100 py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="overflow-hidden border border-zinc-200 bg-white shadow-sm">
                <div class="grid border-b border-zinc-200 bg-zinc-950 px-5 py-4 text-sm font-extrabold uppercase tracking-[0.14em] text-white md:grid-cols-[0.8fr_1.2fr_1fr]">
                    <div>Record category</div>
                    <div class="hidden md:block">Purpose</div>
                    <div class="hidden md:block">Recommended policy</div>
                </div>
                @foreach ([
                    ['category' => 'Traceability records', 'purpose' => 'Drug types, licenses, batches, units, transfers, recalls, and suspicious reports establish medicine identity and custody.', 'policy' => 'Retain for the applicable regulatory period and archive rather than delete where possible.'],
                    ['category' => 'Audit events', 'purpose' => 'Activity logs and event hashes support accountability and change review.', 'policy' => 'Retain at least as long as the operational record they describe.'],
                    ['category' => 'Verification logs', 'purpose' => 'UUID lookups help detect suspicious verification spikes, repeated scans, and public safety events.', 'policy' => 'Retain long enough for investigation and trend analysis, then aggregate or purge where policy permits.'],
                    ['category' => 'Staff accounts', 'purpose' => 'Accounts support access control, delegation, and accountability.', 'policy' => 'Deactivate users when roles change and retain access history for audit review.'],
                    ['category' => 'Contact inquiries', 'purpose' => 'Messages support sales, implementation, and support follow-up.', 'policy' => 'Retain only while needed for the relationship or inquiry lifecycle.'],
                ] as $row)
                    <div class="grid gap-3 border-b border-zinc-100 px-5 py-5 text-sm leading-7 last:border-b-0 md:grid-cols-[0.8fr_1.2fr_1fr]">
                        <div class="font-extrabold text-zinc-950">{{ $row['category'] }}</div>
                        <div class="text-zinc-600">{{ $row['purpose'] }}</div>
                        <div class="font-semibold text-zinc-700">{{ $row['policy'] }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-white py-20">
        <div class="mx-auto grid max-w-7xl gap-5 px-4 sm:px-6 lg:grid-cols-3 lg:px-8">
            @foreach ([
                ['title' => 'Region-ready policy', 'body' => 'Retention periods should be finalized against local law, health regulator expectations, procurement requirements, and program contracts.', 'bar' => 'bg-cyan-300'],
                ['title' => 'Export before purge', 'body' => 'Where records are eligible for deletion, export and review procedures should be defined before any production purge is approved.', 'bar' => 'bg-amber-300'],
                ['title' => 'Least exposure', 'body' => 'Public verification should show authenticity evidence, not private staff data or unnecessary personal information.', 'bar' => 'bg-rose-500'],
            ] as $item)
                <article class="border border-zinc-200 bg-stone-50 p-6 shadow-sm">
                    <div class="h-1 w-12 {{ $item['bar'] }}"></div>
                    <h2 class="mt-4 text-lg font-extrabold text-zinc-950">{{ $item['title'] }}</h2>
                    <p class="mt-3 text-sm leading-7 text-zinc-600">{{ $item['body'] }}</p>
                </article>
            @endforeach
        </div>
    </section>
@endsection
