@extends('layouts.public')

@section('title', 'Support | Luminary')
@section('description', 'Support model for Luminary implementation, production operations, incident triage, user administration, and verification issues.')

@section('content')
    <section class="bg-white py-20">
        <div class="mx-auto grid max-w-7xl gap-10 px-4 sm:px-6 lg:grid-cols-[0.8fr_0.2fr] lg:items-end lg:px-8">
            <div class="max-w-4xl">
                <p class="brand-eyebrow text-amber-700">Support</p>
                <h1 class="mt-5 text-4xl font-extrabold leading-tight tracking-tight text-zinc-950 sm:text-5xl">Support built around operational continuity.</h1>
                <p class="mt-6 max-w-3xl text-lg leading-8 text-zinc-600">Luminary support should help teams resolve access, verification, transfer, recall, suspicious report, and integration issues quickly while preserving evidence for review.</p>
            </div>
            <div class="hidden border border-zinc-200 bg-amber-300 p-5 text-zinc-950 shadow-sm lg:block">
                <div class="text-xs font-extrabold uppercase tracking-[0.18em] text-zinc-700">Primary channel</div>
                <div class="mt-4 text-lg font-extrabold">Contact implementation support</div>
            </div>
        </div>
    </section>

    <section class="border-y border-zinc-200 bg-stone-100 py-20">
        <div class="mx-auto grid max-w-7xl gap-5 px-4 sm:px-6 md:grid-cols-2 lg:grid-cols-4 lg:px-8">
            @foreach ([
                ['title' => 'Severity 1', 'body' => 'Public verification unavailable, production login outage, or critical supply-chain workflow blocked.', 'bar' => 'bg-rose-500'],
                ['title' => 'Severity 2', 'body' => 'Major user group affected, transfer workflow degraded, verification logs failing, or recall workflow issue.', 'bar' => 'bg-amber-300'],
                ['title' => 'Severity 3', 'body' => 'Single organization issue, staff delegation support, report clarification, or non-critical dashboard problem.', 'bar' => 'bg-cyan-300'],
                ['title' => 'Severity 4', 'body' => 'General question, onboarding assistance, documentation request, or planned configuration change.', 'bar' => 'bg-zinc-950'],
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
        <div class="mx-auto grid max-w-7xl gap-8 px-4 sm:px-6 lg:grid-cols-[0.75fr_1.25fr] lg:px-8">
            <div>
                <p class="brand-eyebrow text-cyan-200">Support readiness</p>
                <h2 class="mt-4 text-4xl font-extrabold leading-tight tracking-tight">What to include in a production support request.</h2>
                <a href="{{ route('contact') }}" class="mt-8 inline-flex rounded-md bg-cyan-300 px-5 py-3 text-sm font-extrabold text-zinc-950 shadow-sm hover:bg-cyan-200">Open Contact Page</a>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                @foreach ([
                    'Affected organization and staff role.',
                    'Medicine UUID, batch number, license number, or transfer reference when applicable.',
                    'What changed, when it changed, and whether the issue is still active.',
                    'Screenshots or exported audit rows when available.',
                    'Expected business impact and safety impact.',
                    'Preferred response contact and timezone.',
                ] as $item)
                    <div class="border border-white/10 bg-white/[0.04] p-5 text-sm font-bold leading-7 text-zinc-300">{{ $item }}</div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
