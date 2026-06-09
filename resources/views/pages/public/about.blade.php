@extends('layouts.public')

@section('title', 'About | Luminary')
@section('description', 'About the medicine traceability platform for regulators, manufacturers, pharmacies, and public verification.')

@section('content')
    <section class="bg-zinc-950 py-20 text-white">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-10 lg:grid-cols-[0.78fr_0.22fr] lg:items-end">
                <div class="max-w-4xl">
                    <p class="text-sm font-extrabold uppercase tracking-[0.22em] text-cyan-200">About the platform</p>
                    <h1 class="mt-5 text-4xl font-extrabold leading-tight tracking-tight sm:text-5xl">A production system for accountable medicine movement.</h1>
                    <p class="mt-6 max-w-3xl text-lg leading-8 text-zinc-300">Luminary gives healthcare authorities and licensed operators a shared operational record for registration, licensing, batch creation, unit tracking, transfers, recalls, and public authenticity checks.</p>
                </div>
                <div class="grid grid-cols-3 gap-2 lg:block lg:space-y-2">
                    <div class="h-14 bg-cyan-300"></div>
                    <div class="h-14 bg-amber-300"></div>
                    <div class="h-14 bg-rose-500"></div>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-white py-20">
        <div class="mx-auto grid max-w-7xl gap-12 px-4 sm:px-6 lg:grid-cols-[0.9fr_1.1fr] lg:px-8">
            <div>
                <p class="text-sm font-extrabold uppercase tracking-[0.2em] text-rose-600">Why this exists</p>
                <h2 class="mt-4 text-4xl font-extrabold leading-tight tracking-tight text-zinc-950">The supply chain needs evidence, not assumptions.</h2>
                <p class="mt-5 text-base leading-8 text-zinc-600">Paper records and disconnected spreadsheets cannot reliably answer whether a package is genuine, where it came from, who currently owns it, whether it is expired, or whether it has already been dispensed.</p>
                <p class="mt-4 text-base leading-8 text-zinc-600">This platform focuses on practical traceability first: role permissions, audit logs, QR codes, UUIDs, controlled workflows, and hash-linked events before any ledger layer is added.</p>
            </div>
            <div class="border border-zinc-200 bg-stone-50 p-6">
                <h3 class="text-lg font-extrabold text-zinc-950">Operating principles</h3>
                <div class="mt-6 grid gap-4">
                    @foreach ([
                        ['title' => 'Regulator-controlled approval', 'body' => 'Organizations and licenses are reviewed before sensitive actions are allowed.', 'bar' => 'bg-cyan-300'],
                        ['title' => 'Owner-only transfer', 'body' => 'Only the current owner can initiate a transfer for a medicine unit.', 'bar' => 'bg-amber-300'],
                        ['title' => 'Public read-only verification', 'body' => 'Citizens can verify medicine authenticity without access to administration tools.', 'bar' => 'bg-rose-500'],
                        ['title' => 'Audit-first data model', 'body' => 'Important events are logged and hashed so they can be reviewed, exported, or anchored later.', 'bar' => 'bg-zinc-950'],
                    ] as $item)
                        <div class="border border-zinc-200 bg-white p-4">
                            <div class="h-1 w-12 {{ $item['bar'] }}"></div>
                            <h4 class="mt-3 font-extrabold text-zinc-950">{{ $item['title'] }}</h4>
                            <p class="mt-2 text-sm leading-6 text-zinc-600">{{ $item['body'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="border-y border-zinc-200 bg-stone-100 py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <p class="text-sm font-extrabold uppercase tracking-[0.2em] text-cyan-700">Stakeholders</p>
                <h2 class="mt-4 text-4xl font-extrabold tracking-tight text-zinc-950">Who it serves</h2>
            </div>
            <div class="mt-10 grid gap-5 md:grid-cols-3">
                @foreach ([
                    ['title' => 'Government and regulators', 'body' => 'Register medicines, approve organizations, issue licenses, monitor transfers, inspect verification logs, and execute recalls.', 'color' => 'border-cyan-300'],
                    ['title' => 'Manufacturers', 'body' => 'Create licensed batches, generate UUID medicine units, print QR codes, and transfer stock to approved pharmacies.', 'color' => 'border-amber-300'],
                    ['title' => 'Pharmacies and citizens', 'body' => 'Receive stock, verify units, dispense medicine, report suspicious products, and confirm authenticity from a public page.', 'color' => 'border-rose-400'],
                ] as $card)
                    <article class="border border-zinc-200 bg-white p-6 shadow-sm {{ $card['color'] }} border-t-4">
                        <h3 class="text-lg font-extrabold text-zinc-950">{{ $card['title'] }}</h3>
                        <p class="mt-3 text-sm leading-7 text-zinc-600">{{ $card['body'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection
