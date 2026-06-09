@extends('layouts.public')

@section('title', 'Services | Luminary')
@section('description', 'Platform services for medicine registration, licensing, UUID unit tracking, QR verification, recalls, and audit traceability.')

@section('content')
    <section class="bg-white py-20">
        <div class="mx-auto grid max-w-7xl gap-10 px-4 sm:px-6 lg:grid-cols-[0.82fr_0.18fr] lg:items-end lg:px-8">
            <div class="max-w-4xl">
                <p class="text-sm font-extrabold uppercase tracking-[0.22em] text-cyan-700">Services</p>
                <h1 class="mt-5 text-4xl font-extrabold leading-tight tracking-tight text-zinc-950 sm:text-5xl">Traceability services for the full medicine lifecycle.</h1>
                <p class="mt-6 max-w-3xl text-lg leading-8 text-zinc-600">The platform covers the operating model needed to supervise medicine movement from product registration through public verification.</p>
            </div>
            <div class="hidden grid-cols-3 gap-2 lg:grid">
                <div class="h-24 bg-cyan-300"></div>
                <div class="h-24 bg-amber-300"></div>
                <div class="h-24 bg-rose-500"></div>
            </div>
        </div>
    </section>

    <section class="border-y border-zinc-200 bg-stone-100 py-20">
        <div class="mx-auto grid max-w-7xl gap-5 px-4 sm:px-6 md:grid-cols-2 lg:grid-cols-3 lg:px-8">
            @foreach ([
                ['title' => 'Drug Registration', 'body' => 'Maintain approved drug types with generic name, dosage form, strength, description, and status.', 'bar' => 'bg-cyan-300'],
                ['title' => 'Organization Licensing', 'body' => 'Approve manufacturers and pharmacies, issue licenses, revoke licenses, and keep license expiry visible.', 'bar' => 'bg-amber-300'],
                ['title' => 'Batch Management', 'body' => 'Create production batches tied to licensed drug types, with manufacture date, expiry date, quantity, and status.', 'bar' => 'bg-rose-500'],
                ['title' => 'UUID Medicine Units', 'body' => 'Generate unique medicine units with UUIDs, QR code paths, current owner, status, and hash-linked event records.', 'bar' => 'bg-zinc-950'],
                ['title' => 'Controlled Transfers', 'body' => 'Move stock from manufacturer to pharmacy, require pharmacy acceptance, and keep rejection history when needed.', 'bar' => 'bg-cyan-300'],
                ['title' => 'Public Verification', 'body' => 'Let anyone search or scan a UUID and view medicine name, batch, expiry, owner status, and movement history.', 'bar' => 'bg-amber-300'],
                ['title' => 'Recall Management', 'body' => 'Recall individual units or entire batches and immediately surface recalled status during verification.', 'bar' => 'bg-rose-500'],
                ['title' => 'Suspicious Reporting', 'body' => 'Allow pharmacies to flag suspicious units and create an auditable investigation record.', 'bar' => 'bg-zinc-950'],
                ['title' => 'Audit and Event Hashing', 'body' => 'Record key actions through activity logs and SHA-256 event hashes for future ledger anchoring.', 'bar' => 'bg-cyan-300'],
            ] as $service)
                <article class="border border-zinc-200 bg-white p-6 shadow-sm">
                    <div class="h-1 w-12 {{ $service['bar'] }}"></div>
                    <h2 class="mt-4 text-lg font-extrabold text-zinc-950">{{ $service['title'] }}</h2>
                    <p class="mt-3 text-sm leading-7 text-zinc-600">{{ $service['body'] }}</p>
                </article>
            @endforeach
        </div>
    </section>

    <section class="bg-white py-20">
        <div class="mx-auto grid max-w-7xl gap-6 px-4 sm:px-6 lg:grid-cols-[1fr_1fr] lg:px-8">
            <div class="border border-zinc-200 bg-stone-50 p-7">
                <h2 class="text-2xl font-extrabold text-zinc-950">Implementation scope</h2>
                <ul class="mt-6 space-y-4 text-sm leading-7 text-zinc-600">
                    <li>Role-specific dashboards for regulator, manufacturer, and pharmacy teams.</li>
                    <li>Authorization enforcement around sensitive workflows.</li>
                    <li>Production database schema for organizations, licenses, batches, units, transfers, verification logs, recalls, suspicious reports, and audit logs.</li>
                    <li>Seeded administrator accounts and workflow tests for quality assurance.</li>
                </ul>
            </div>
            <div class="border border-zinc-950 bg-zinc-950 p-7 text-white">
                <h2 class="text-2xl font-extrabold">Expansion path</h2>
                <ul class="mt-6 space-y-4 text-sm leading-7 text-zinc-300">
                    <li><span class="font-bold text-cyan-200">Integrations:</span> ERP or warehouse feeds for automated batch import.</li>
                    <li><span class="font-bold text-amber-200">Reporting:</span> Regulatory exports and analytics dashboards.</li>
                    <li><span class="font-bold text-rose-200">Identity:</span> External identity provider integration for enterprise rollout.</li>
                    <li><span class="font-bold text-white">Ledger:</span> Blockchain anchoring of event hashes after the operational system is stable.</li>
                </ul>
            </div>
        </div>
    </section>
@endsection
