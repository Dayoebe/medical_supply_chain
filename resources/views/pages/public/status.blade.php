@extends('layouts.public')

@section('title', 'System Status | Luminary')
@section('description', 'Live operational status checks for Luminary public verification, staff dashboards, API integrations, storage, cache, mail, and monitoring readiness.')

@php
    $overallStatus ??= 'degraded';
    $checkedAt ??= now();
    $components ??= [];

    $statusStyles = [
        'operational' => ['label' => 'Operational', 'badge' => 'border-emerald-300 bg-emerald-50 text-emerald-800', 'bar' => 'bg-emerald-300'],
        'degraded' => ['label' => 'Degraded', 'badge' => 'border-amber-300 bg-amber-50 text-amber-900', 'bar' => 'bg-amber-300'],
        'down' => ['label' => 'Down', 'badge' => 'border-rose-300 bg-rose-50 text-rose-800', 'bar' => 'bg-rose-500'],
    ];

    $overallStyle = $statusStyles[$overallStatus] ?? $statusStyles['degraded'];
@endphp

@section('content')
    <section class="bg-white py-20">
        <div class="mx-auto grid max-w-7xl gap-10 px-4 sm:px-6 lg:grid-cols-[0.78fr_0.22fr] lg:items-end lg:px-8">
            <div class="max-w-4xl">
                <p class="brand-eyebrow text-cyan-700">System status</p>
                <h1 class="mt-5 text-4xl font-extrabold leading-tight tracking-tight text-zinc-950 sm:text-5xl">Live operational readiness for Luminary services.</h1>
                <p class="mt-6 max-w-3xl text-lg leading-8 text-zinc-600">This page runs application-level checks for the database, cache, storage, queue configuration, mail configuration, public discovery assets, OpenAPI availability, and monitoring setup.</p>
            </div>
            <div class="border border-zinc-200 bg-stone-50 p-5 shadow-sm">
                <div class="text-xs font-extrabold uppercase tracking-[0.18em] text-zinc-500">Current status</div>
                <div class="mt-4 h-1 w-14 {{ $overallStyle['bar'] }}"></div>
                <div class="mt-4 inline-flex border px-3 py-1 text-xs font-extrabold uppercase tracking-[0.14em] {{ $overallStyle['badge'] }}">{{ $overallStyle['label'] }}</div>
                <div class="mt-4 text-xs font-bold text-zinc-500">Checked {{ $checkedAt->format('M j, Y H:i T') }}</div>
                <a href="{{ route('status.json') }}" class="mt-5 inline-flex rounded-md border border-zinc-300 bg-white px-3 py-2 text-xs font-extrabold text-zinc-800 hover:bg-zinc-50">View JSON</a>
            </div>
        </div>
    </section>

    <section class="border-y border-zinc-200 bg-stone-100 py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-4">
                @foreach ($components as $component)
                    @php
                        $style = $statusStyles[$component['status']] ?? $statusStyles['degraded'];
                    @endphp

                    <article class="grid gap-4 border border-zinc-200 bg-white p-5 shadow-sm md:grid-cols-[1fr_auto_1.4fr] md:items-center">
                        <div class="min-w-0">
                            <div class="h-1 w-12 {{ $style['bar'] }}"></div>
                            <h2 class="mt-4 text-lg font-extrabold text-zinc-950">{{ $component['name'] }}</h2>
                            <p class="mt-2 text-xs font-bold uppercase tracking-[0.14em] text-zinc-500">{{ $component['description'] }}</p>
                        </div>
                        <span class="inline-flex w-fit border px-3 py-1 text-xs font-extrabold uppercase tracking-[0.14em] {{ $style['badge'] }}">{{ $style['label'] }}</span>
                        <p class="text-sm leading-7 text-zinc-600">{{ $component['detail'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-white py-20">
        <div class="mx-auto grid max-w-7xl gap-8 px-4 sm:px-6 lg:grid-cols-[0.85fr_1.15fr] lg:px-8">
            <div>
                <p class="brand-eyebrow text-rose-600">Incident communication</p>
                <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-zinc-950">Connect uptime monitoring during deployment.</h2>
                <p class="mt-4 text-sm leading-7 text-zinc-600">The application now exposes live checks. Production deployment should connect an external uptime provider, incident workflow, subscriber notifications, and maintenance windows using the monitoring URLs in environment configuration.</p>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <a href="{{ route('support') }}" class="border border-zinc-200 bg-stone-50 p-5 text-sm font-extrabold text-zinc-800 hover:bg-white">Support path</a>
                <a href="{{ route('status.json') }}" class="border border-zinc-200 bg-stone-50 p-5 text-sm font-extrabold text-zinc-800 hover:bg-white">Machine-readable status</a>
                <a href="{{ url('/openapi.yaml') }}" class="border border-zinc-200 bg-stone-50 p-5 text-sm font-extrabold text-zinc-800 hover:bg-white">OpenAPI contract</a>
                <a href="{{ route('api-integrations') }}" class="border border-zinc-200 bg-stone-50 p-5 text-sm font-extrabold text-zinc-800 hover:bg-white">Integration guidance</a>
            </div>
        </div>
    </section>
@endsection
