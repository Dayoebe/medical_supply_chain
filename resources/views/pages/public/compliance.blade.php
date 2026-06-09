@extends('layouts.public')

@section('title', 'Compliance | Luminary')
@section('description', 'Compliance posture for Luminary role control, audit evidence, verification records, recall workflows, and regulated supply-chain operations.')

@section('content')
    <section class="bg-white py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <p class="brand-eyebrow text-rose-600">Compliance</p>
            <h1 class="mt-5 max-w-4xl text-4xl font-extrabold leading-tight tracking-tight text-zinc-950 sm:text-5xl">Compliance evidence for accountable medicine movement.</h1>
            <p class="mt-6 max-w-3xl text-lg leading-8 text-zinc-600">Luminary helps teams produce clear operational evidence around licensing, product movement, verification, exceptions, and staff actions. It is a platform foundation, not a substitute for legal or regulatory advice.</p>
        </div>
    </section>

    <section class="border-y border-zinc-200 bg-stone-100 py-20">
        <div class="mx-auto grid max-w-7xl gap-5 px-4 sm:px-6 md:grid-cols-2 lg:grid-cols-3 lg:px-8">
            @foreach ([
                ['title' => 'Role governance', 'body' => 'Staff access is separated by super admin, regulator, manufacturer, and pharmacy roles, with organization assignment for operational scope.', 'bar' => 'bg-cyan-300'],
                ['title' => 'License control', 'body' => 'Manufacturing workflows depend on active licenses linked to approved organizations and drug types.', 'bar' => 'bg-amber-300'],
                ['title' => 'Audit trail', 'body' => 'Critical changes create activity records and hash-linked event data for review and future external anchoring.', 'bar' => 'bg-rose-500'],
                ['title' => 'Recall response', 'body' => 'Unit and batch recall states are reflected in public verification so unsafe products can be removed from circulation.', 'bar' => 'bg-zinc-950'],
                ['title' => 'Verification records', 'body' => 'Public and internal checks are logged with UUID searched, result status, timestamp, and technical request context.', 'bar' => 'bg-cyan-300'],
                ['title' => 'Data minimization', 'body' => 'Public verification exposes authenticity fields and does not expose staff workspaces or private account data.', 'bar' => 'bg-amber-300'],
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
        <div class="mx-auto grid max-w-7xl gap-8 px-4 sm:px-6 lg:grid-cols-[0.8fr_1.2fr] lg:px-8">
            <div>
                <p class="brand-eyebrow text-cyan-200">Program mapping</p>
                <h2 class="mt-4 text-4xl font-extrabold leading-tight tracking-tight">Adapt controls to the operating jurisdiction.</h2>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                @foreach ([
                    'Map regulator approval rules to organization status and license status.',
                    'Define evidence retention periods before production launch.',
                    'Create recall and suspicious report escalation procedures.',
                    'Review public verification wording for country or region expectations.',
                ] as $item)
                    <div class="border border-white/10 bg-white/[0.04] p-5 text-sm font-bold leading-7 text-zinc-300">{{ $item }}</div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
