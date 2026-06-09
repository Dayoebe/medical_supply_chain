@extends('layouts.public')

@section('title', 'Implementation | Luminary')
@section('description', 'Implementation planning for Luminary regulatory programs, national rollout pilots, private networks, support readiness, and integration phases.')

@section('content')
    <section class="bg-white py-20">
        <div class="mx-auto grid max-w-7xl gap-10 px-4 sm:px-6 lg:grid-cols-[0.78fr_0.22fr] lg:items-end lg:px-8">
            <div class="max-w-4xl">
                <p class="brand-eyebrow text-cyan-700">Implementation</p>
                <h1 class="mt-5 text-4xl font-extrabold leading-tight tracking-tight text-zinc-950 sm:text-5xl">A rollout model for regulated supply-chain programs.</h1>
                <p class="mt-6 max-w-3xl text-lg leading-8 text-zinc-600">Luminary is implemented in controlled phases so regulators, manufacturers, pharmacies, and public verification channels can move from pilot to national or private network scale without losing operational discipline.</p>
            </div>
            <div class="hidden border border-zinc-200 bg-zinc-950 p-5 text-white shadow-sm lg:block">
                <div class="text-xs font-extrabold uppercase tracking-[0.18em] text-zinc-500">Rollout posture</div>
                <div class="mt-5 grid gap-3 text-sm font-extrabold">
                    <span class="text-cyan-200">Program design</span>
                    <span class="text-amber-200">Pilot validation</span>
                    <span class="text-rose-200">Scale readiness</span>
                </div>
            </div>
        </div>
    </section>

    <section class="border-y border-zinc-200 bg-stone-100 py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-10 lg:grid-cols-[0.7fr_1.3fr]">
                <div>
                    <p class="brand-eyebrow text-rose-600">Deployment timeline</p>
                    <h2 class="mt-4 text-4xl font-extrabold leading-tight tracking-tight text-zinc-950">Clear stages before wider activation.</h2>
                    <p class="mt-5 text-sm leading-7 text-zinc-600">Each stage has acceptance criteria, training needs, operational owners, and measurable readiness signals.</p>
                </div>
                <div class="grid gap-4">
                    @foreach ([
                        ['phase' => '01', 'title' => 'Regulatory program design', 'body' => 'Confirm country or network policy, organization approval rules, license classes, recall procedures, public verification language, retention expectations, and go-live governance.', 'bar' => 'bg-cyan-300'],
                        ['phase' => '02', 'title' => 'Data and role setup', 'body' => 'Load drug master data, approve pilot organizations, create staff roles, configure manufacturer and pharmacy access, and test account delegation.', 'bar' => 'bg-amber-300'],
                        ['phase' => '03', 'title' => 'Pilot operating cycle', 'body' => 'Run batch creation, UUID generation, QR printing, transfer acceptance, public scan checks, suspicious reporting, and recall drills with real operating teams.', 'bar' => 'bg-rose-500'],
                        ['phase' => '04', 'title' => 'Network expansion', 'body' => 'Scale onboarding, publish support channels, monitor verification trends, harden infrastructure, and prepare API or reporting integrations around stable workflows.', 'bar' => 'bg-zinc-950'],
                    ] as $step)
                        <article class="grid gap-4 border border-zinc-200 bg-white p-5 shadow-sm sm:grid-cols-[4.5rem_1fr]">
                            <div class="flex h-14 items-center justify-center text-lg font-extrabold text-zinc-950 {{ $step['bar'] }}">{{ $step['phase'] }}</div>
                            <div>
                                <h3 class="text-lg font-extrabold text-zinc-950">{{ $step['title'] }}</h3>
                                <p class="mt-2 text-sm leading-7 text-zinc-600">{{ $step['body'] }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="bg-zinc-950 py-20 text-white">
        <div class="mx-auto grid max-w-7xl gap-5 px-4 sm:px-6 lg:grid-cols-3 lg:px-8">
            @foreach ([
                ['title' => 'Implementation owners', 'body' => 'Regulatory sponsor, technical lead, data steward, support lead, manufacturer coordinator, and pharmacy coordinator are identified before pilot launch.', 'bar' => 'bg-cyan-300'],
                ['title' => 'Go-live evidence', 'body' => 'User acceptance checks, audit event review, QR verification tests, backup validation, support workflow review, and staff access review are completed before production traffic.', 'bar' => 'bg-amber-300'],
                ['title' => 'Change control', 'body' => 'Policy changes, new license types, integration changes, and retention changes should be documented before they affect live operational records.', 'bar' => 'bg-rose-500'],
            ] as $item)
                <article class="border border-white/10 bg-white/[0.04] p-6 shadow-2xl shadow-black/20">
                    <div class="h-1 w-12 {{ $item['bar'] }}"></div>
                    <h2 class="mt-4 text-lg font-extrabold">{{ $item['title'] }}</h2>
                    <p class="mt-3 text-sm leading-7 text-zinc-300">{{ $item['body'] }}</p>
                </article>
            @endforeach
        </div>
    </section>
@endsection
