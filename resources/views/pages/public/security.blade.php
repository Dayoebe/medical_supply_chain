@extends('layouts.public')

@section('title', 'Security and Compliance | Luminary')
@section('description', 'Security controls, authorization model, audit logging, and compliance posture for the medicine traceability platform.')

@section('content')
    <section class="bg-white py-20">
        <div class="mx-auto grid max-w-7xl gap-10 px-4 sm:px-6 lg:grid-cols-[0.82fr_0.18fr] lg:items-end lg:px-8">
            <div class="max-w-4xl">
                <p class="text-sm font-extrabold uppercase tracking-[0.22em] text-rose-600">Security and compliance</p>
                <h1 class="mt-5 text-4xl font-extrabold leading-tight tracking-tight text-zinc-950 sm:text-5xl">Designed for controlled healthcare operations.</h1>
                <p class="mt-6 max-w-3xl text-lg leading-8 text-zinc-600">The system uses layered authorization, validated workflows, immutable-style audit records, and public read-only verification to reduce operational risk.</p>
            </div>
            <div class="hidden border border-zinc-200 bg-zinc-950 p-5 text-white lg:block">
                <div class="text-xs font-bold uppercase tracking-[0.18em] text-zinc-500">Controls</div>
                <div class="mt-5 space-y-3 text-sm font-bold">
                    <div class="text-cyan-200">RBAC</div>
                    <div class="text-amber-200">Policies</div>
                    <div class="text-rose-200">Audit hashes</div>
                </div>
            </div>
        </div>
    </section>

    <section class="border-y border-zinc-200 bg-stone-100 py-20">
        <div class="mx-auto grid max-w-7xl gap-5 px-4 sm:px-6 md:grid-cols-2 lg:px-8">
            @foreach ([
                ['title' => 'Role-based access control', 'body' => 'Clear permission boundaries separate regulator, manufacturer, and pharmacy capabilities. Public verification requires no account and cannot modify records.', 'bar' => 'bg-cyan-300'],
                ['title' => 'Workflow authorization', 'body' => 'Authorization controls enforce current-owner transfer rules, regulator-only license actions, and pharmacy-only receiving and dispensing actions.', 'bar' => 'bg-amber-300'],
                ['title' => 'Validated forms', 'body' => 'Input is validated before records are created or workflow transitions are attempted.', 'bar' => 'bg-rose-500'],
                ['title' => 'Audit logs', 'body' => 'Important actions are recorded, including license events, batch creation, unit generation, transfers, sales, recalls, and suspicious reports.', 'bar' => 'bg-zinc-950'],
                ['title' => 'Event hashes', 'body' => 'Sensitive records store SHA-256 event hashes that can later be exported or anchored to a blockchain ledger.', 'bar' => 'bg-cyan-300'],
                ['title' => 'Operational separation', 'body' => 'Dashboards are authenticated and role-gated, while verification exposes only the public authenticity subset.', 'bar' => 'bg-amber-300'],
            ] as $item)
                <article class="border border-zinc-200 bg-white p-6 shadow-sm">
                    <div class="h-1 w-12 {{ $item['bar'] }}"></div>
                    <h2 class="mt-4 text-lg font-extrabold text-zinc-950">{{ $item['title'] }}</h2>
                    <p class="mt-3 text-sm leading-7 text-zinc-600">{{ $item['body'] }}</p>
                </article>
            @endforeach
        </div>
    </section>

    <section class="bg-zinc-950 py-20 text-white">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <p class="text-sm font-extrabold uppercase tracking-[0.2em] text-cyan-200">Deployment posture</p>
            <h2 class="mt-4 text-3xl font-extrabold tracking-tight">Production deployment considerations</h2>
            <div class="mt-6 space-y-4 text-sm leading-7 text-zinc-300">
                <p>Production should run behind HTTPS, use managed database backups, protect environment secrets, enable queue monitoring, and configure alerting for failed jobs and suspicious verification spikes.</p>
                <p>Organizations should map internal governance requirements to role assignments, license approval procedures, retention periods, and incident response workflows before go-live.</p>
            </div>
        </div>
    </section>
@endsection
