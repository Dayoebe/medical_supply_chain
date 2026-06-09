@extends('layouts.public')

@section('title', 'Luminary | Medical Supply Intelligence')
@section('description', 'Secure medicine registration, licensing, UUID tracking, ownership transfer, recalls, and public verification for modern healthcare supply chains.')

@section('content')
    <section class="relative isolate overflow-hidden bg-zinc-950">
        <img src="{{ asset('images/medical-supply-traceability-hero.png') }}" alt="Medicine packages being verified with a scanner in a pharmaceutical logistics facility" class="absolute inset-0 -z-10 h-full w-full object-cover opacity-70">
        <div class="absolute inset-0 -z-10 bg-zinc-950/58"></div>
        <div class="absolute inset-x-0 bottom-0 -z-10 h-32 bg-zinc-950"></div>

        <div class="mx-auto grid min-h-[calc(100vh-72px)] max-w-7xl content-center gap-12 px-4 py-16 sm:px-6 lg:grid-cols-[minmax(0,0.95fr)_minmax(320px,0.55fr)] lg:px-8">
            <div class="max-w-4xl">
                <div class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-zinc-950/55 px-3 py-1 text-xs font-bold uppercase tracking-[0.2em] text-cyan-200 backdrop-blur">
                    <span class="h-2 w-2 rounded-full bg-cyan-300"></span>
                    Luminary production traceability
                </div>
                <h1 class="mt-7 text-5xl font-extrabold leading-[1.02] tracking-tight text-white sm:text-6xl lg:text-7xl">Medical supply chain intelligence for accountable markets.</h1>
                <p class="mt-6 max-w-2xl text-lg leading-8 pl-6 bg-white text-red-500">A regulated operating system for medicine registration, licensing, UUID unit tracking, pharmacy transfer, recall response, and public verification.</p>
                <div class="mt-9 flex flex-col gap-3 sm:flex-row">
                    <a href="{{ route('verify.index') }}" class="rounded-md bg-cyan-300 px-5 py-3 text-center text-sm font-extrabold text-zinc-950 shadow-sm hover:bg-cyan-200">Verify Medicine</a>
                    <a href="{{ route('contact') }}" class="rounded-md border border-white/30 bg-white/10 px-5 py-3 text-center text-sm font-extrabold text-white backdrop-blur hover:bg-white/15">Plan Deployment</a>
                    <button type="button" x-show="! installedApp" x-on:click="installApp()" class="rounded-md border border-amber-300/60 bg-amber-300 px-5 py-3 text-center text-sm font-extrabold text-zinc-950 shadow-sm hover:bg-amber-200">
                        <span x-text="installMessage">Install App</span>
                    </button>
                </div>
            </div>

            <aside class="self-end border border-white/15 bg-zinc-950/72 p-5 shadow-2xl backdrop-blur-md">
                <div class="grid grid-cols-3 gap-2">
                    <div class="h-2 bg-cyan-300"></div>
                    <div class="h-2 bg-amber-300"></div>
                    <div class="h-2 bg-rose-500"></div>
                </div>
                <h2 class="mt-5 text-sm font-bold uppercase tracking-[0.18em] text-amber-500">Control surface</h2>
                <div class="mt-5 space-y-4">
                    @foreach ([
                        ['label' => 'Unit identity', 'value' => 'UUID + QR', 'color' => 'text-cyan-200'],
                        ['label' => 'Operational gate', 'value' => 'Active license required', 'color' => 'text-amber-200'],
                        ['label' => 'Exception response', 'value' => 'Recall and suspicious flags', 'color' => 'text-rose-200'],
                    ] as $item)
                        <div class="border-t border-white/10 pt-4">
                            <div class="text-xs font-semibold uppercase tracking-[0.16em] text-rose-500">{{ $item['label'] }}</div>
                            <div class="mt-1 text-base font-bold {{ $item['color'] }}">{{ $item['value'] }}</div>
                        </div>
                    @endforeach
                </div>
            </aside>
        </div>
    </section>

    <section class="bg-zinc-950 py-10 text-white">
        <div class="mx-auto grid max-w-7xl gap-3 px-4 sm:grid-cols-2 sm:px-6 lg:grid-cols-4 lg:px-8">
            @foreach ([
                ['label' => 'For regulators', 'value' => 'Licensing and recall oversight', 'bar' => 'bg-cyan-300'],
                ['label' => 'For manufacturers', 'value' => 'Licensed batch and unit creation', 'bar' => 'bg-amber-300'],
                ['label' => 'For pharmacies', 'value' => 'Receipt, verification, dispensing', 'bar' => 'bg-rose-500'],
                ['label' => 'For citizens', 'value' => 'No-login public checks', 'bar' => 'bg-white'],
            ] as $item)
                <div class="border border-white/10 bg-white/[0.03] p-5">
                    <div class="h-1 w-12 {{ $item['bar'] }}"></div>
                    <div class="mt-4 text-xs font-bold uppercase tracking-[0.18em] text-zinc-500">{{ $item['label'] }}</div>
                    <div class="mt-2 text-base font-bold text-zinc-100">{{ $item['value'] }}</div>
                </div>
            @endforeach
        </div>
    </section>

    <section class="bg-white py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-10 lg:grid-cols-[0.82fr_1.18fr] lg:items-end">
                <div>
                    <p class="brand-eyebrow text-cyan-700">Credibility framework</p>
                    <h2 class="mt-4 text-4xl font-extrabold leading-tight tracking-tight text-zinc-950">Built for international healthcare supply programs.</h2>
                </div>
                <p class="text-base leading-8 text-zinc-600">Luminary is structured for region-ready deployment: public-sector regulatory programs, national rollout operations, private manufacturer-pharmacy networks, and API integrations with existing infrastructure.</p>
            </div>

            <div class="mt-12 grid gap-5 md:grid-cols-2 xl:grid-cols-3">
                @foreach ([
                    ['title' => 'Built for regulators', 'body' => 'License issuance, organization approval, recall oversight, verification logs, and audit review for supervisory teams.', 'bar' => 'bg-cyan-300'],
                    ['title' => 'For licensed manufacturers', 'body' => 'Batch creation, unit generation, QR code production, and pharmacy transfer within active license boundaries.', 'bar' => 'bg-amber-300'],
                    ['title' => 'For pharmacies', 'body' => 'Incoming stock acceptance, internal verification, suspicious reporting, and dispensing records.', 'bar' => 'bg-rose-500'],
                    ['title' => 'For citizens', 'body' => 'No-login authenticity checks from a QR code or UUID, with clear status language and movement history.', 'bar' => 'bg-zinc-950'],
                    ['title' => 'Audit-ready by design', 'body' => 'Activity logs and event hashes are created around critical actions so oversight is built into the workflow.', 'bar' => 'bg-cyan-300'],
                    ['title' => 'Blockchain-ready without blockchain dependency', 'body' => 'The platform works as an operational traceability system now, while preserving hash anchors for future ledger integration.', 'bar' => 'bg-amber-300'],
                ] as $item)
                    <article class="brand-panel p-6">
                        <div class="h-1 w-12 {{ $item['bar'] }}"></div>
                        <h3 class="mt-4 text-lg font-extrabold text-zinc-950">{{ $item['title'] }}</h3>
                        <p class="mt-3 text-sm leading-7 text-zinc-600">{{ $item['body'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="border-y border-zinc-200 bg-zinc-950 py-20 text-white">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-10 lg:grid-cols-[0.75fr_1.25fr] lg:items-end">
                <div>
                    <p class="brand-eyebrow text-cyan-200">Operational views</p>
                    <h2 class="mt-4 text-4xl font-extrabold leading-tight tracking-tight">Purpose-built visuals for daily supply-chain decisions.</h2>
                </div>
                <p class="text-base leading-8 text-zinc-300">Regulators, pharmacies, and supply-chain teams work from focused control surfaces designed around licensing, scanning, receiving, movement history, and exception response.</p>
            </div>

            <div class="mt-12 grid gap-5 lg:grid-cols-3">
                @foreach ([
                    ['title' => 'Regulator dashboard mockup', 'body' => 'Market oversight, licensing signals, audit activity, and risk distribution in one command view.', 'image' => 'images/regulator-dashboard-mockup.svg', 'bar' => 'bg-cyan-300'],
                    ['title' => 'Pharmacy scan and receive flow', 'body' => 'Camera scan, receipt decision, verification state, and dispensing action designed for fast counter workflows.', 'image' => 'images/pharmacy-scan-flow.svg', 'bar' => 'bg-amber-300'],
                    ['title' => 'Supply-chain movement map', 'body' => 'Manufacturer, transfer, pharmacy, recall, and verification paths represented as operational movement intelligence.', 'image' => 'images/supply-chain-movement-map.svg', 'bar' => 'bg-rose-500'],
                ] as $visual)
                    <article class="overflow-hidden border border-white/10 bg-white/[0.04] shadow-2xl shadow-black/20">
                        <img src="{{ asset($visual['image']) }}" alt="{{ $visual['title'] }}" class="aspect-[1.46/1] w-full object-cover">
                        <div class="p-5">
                            <div class="h-1 w-12 {{ $visual['bar'] }}"></div>
                            <h3 class="mt-4 text-lg font-extrabold">{{ $visual['title'] }}</h3>
                            <p class="mt-3 text-sm leading-7 text-zinc-300">{{ $visual['body'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="border-y border-zinc-200 bg-stone-100 py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-10 lg:grid-cols-[0.7fr_1.3fr]">
                <div>
                    <p class="brand-eyebrow text-rose-600">Deployment path</p>
                    <h2 class="mt-4 text-4xl font-extrabold leading-tight tracking-tight text-zinc-950">Implementation timeline for production rollout.</h2>
                    <p class="mt-5 text-sm leading-7 text-zinc-600">The rollout model is designed for phased adoption across countries, regions, agencies, private networks, or mixed public-private programs.</p>
                </div>
                <div class="grid gap-4">
                    @foreach ([
                        ['phase' => 'Phase 01', 'title' => 'Regulatory Program Setup', 'body' => 'Configure drug types, regulator users, organization approval rules, license categories, and audit retention policy.', 'color' => 'bg-cyan-300'],
                        ['phase' => 'Phase 02', 'title' => 'National Rollout Pilot', 'body' => 'Onboard selected manufacturers and pharmacies, validate unit generation, run transfer scenarios, and verify public QR flows.', 'color' => 'bg-amber-300'],
                        ['phase' => 'Phase 03', 'title' => 'Private Network Expansion', 'body' => 'Scale licensed participants, refine operating procedures, add support workflows, and monitor verification adoption.', 'color' => 'bg-rose-500 text-white'],
                        ['phase' => 'Phase 04', 'title' => 'API Integrations', 'body' => 'Connect ERP, warehouse, reporting, identity, analytics, and optional ledger anchoring around stable operational records.', 'color' => 'bg-zinc-950 text-white'],
                    ] as $step)
                        <article class="grid gap-4 border border-zinc-200 bg-white p-5 sm:grid-cols-[8rem_1fr]">
                            <div class="flex h-14 items-center justify-center text-sm font-extrabold {{ $step['color'] }}">{{ $step['phase'] }}</div>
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

    <section class="bg-stone-50 py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-10 lg:grid-cols-[0.8fr_1.2fr] lg:items-end">
                <div>
                    <p class="text-sm font-extrabold uppercase tracking-[0.2em] text-rose-600">Production first</p>
                    <h2 class="mt-4 text-4xl font-extrabold leading-tight tracking-tight text-zinc-950">A strong operational traceability system before ledger anchoring.</h2>
                </div>
                <p class="max-w-3xl text-base leading-8 text-zinc-600">The platform prioritizes real operational control: records, permissions, transfer state, verification logs, and hash-linked audit events. Blockchain can be added later as an anchoring layer, not as a distraction from the workflows that need to work every day.</p>
            </div>

            <div class="mt-12 grid gap-5 md:grid-cols-3">
                @foreach ([
                    ['title' => 'License-controlled production', 'body' => 'Manufacturers create batches and units only for drug types covered by active regulator-issued licenses.', 'color' => 'border-cyan-300'],
                    ['title' => 'Traceable custody movement', 'body' => 'Every unit moves through controlled manufacturer-to-pharmacy transfer and pharmacy acceptance workflows.', 'color' => 'border-amber-300'],
                    ['title' => 'Public authenticity checks', 'body' => 'Citizens and pharmacy staff can scan or enter a UUID to see status, expiry, owner, and movement history.', 'color' => 'border-rose-400'],
                ] as $card)
                    <article class="border border-zinc-200 bg-white p-6 shadow-sm {{ $card['color'] }} border-t-4">
                        <h3 class="text-lg font-extrabold text-zinc-950">{{ $card['title'] }}</h3>
                        <p class="mt-3 text-sm leading-7 text-zinc-600">{{ $card['body'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-white py-20">
        <div class="mx-auto grid max-w-7xl gap-12 px-4 sm:px-6 lg:grid-cols-[0.85fr_1.15fr] lg:px-8">
            <div>
                <p class="text-sm font-extrabold uppercase tracking-[0.2em] text-cyan-700">Operational modules</p>
                <h2 class="mt-4 text-4xl font-extrabold leading-tight tracking-tight text-zinc-950">Built for the daily work of medicine oversight.</h2>
                <p class="mt-5 text-base leading-8 text-zinc-600">The product surface is organized around the people responsible for product integrity: regulator teams, licensed manufacturers, pharmacy operators, and citizens checking authenticity.</p>
                <a href="{{ route('services') }}" class="mt-8 inline-flex rounded-md bg-zinc-950 px-5 py-3 text-sm font-extrabold text-white shadow-sm hover:bg-zinc-800">View Services</a>
            </div>
            <div class="grid gap-3 sm:grid-cols-2">
                @foreach ([
                    ['Drug registration and product master data', 'bg-cyan-50 border-cyan-200'],
                    ['Manufacturer and pharmacy licensing', 'bg-amber-50 border-amber-200'],
                    ['Batch creation with quantity limits', 'bg-white border-zinc-200'],
                    ['QR code generation for every unit', 'bg-white border-zinc-200'],
                    ['Transfer acceptance and rejection', 'bg-white border-zinc-200'],
                    ['Recall and suspicious report workflows', 'bg-rose-50 border-rose-200'],
                    ['Public verification logs', 'bg-white border-zinc-200'],
                    ['Regulator audit trail', 'bg-zinc-950 border-zinc-950 text-white'],
                ] as [$feature, $classes])
                    <div class="border p-4 text-sm font-bold {{ $classes }}">{{ $feature }}</div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="border-y border-zinc-200 bg-stone-100 py-20">
        <div class="mx-auto grid max-w-7xl gap-10 px-4 sm:px-6 lg:grid-cols-[0.85fr_1.15fr] lg:items-center lg:px-8">
            <div>
                <p class="brand-eyebrow text-cyan-700">Install from the website</p>
                <h2 class="mt-4 text-4xl font-extrabold leading-tight tracking-tight text-zinc-950">Use Luminary like an app on phone, tablet, or desktop.</h2>
                <p class="mt-5 text-base leading-8 text-zinc-600">Visitors can install Luminary directly from the browser for quick access to public verification, implementation pages, and operational entry points.</p>
                <button type="button" x-show="! installedApp" x-on:click="installApp()" class="mt-8 rounded-md bg-zinc-950 px-5 py-3 text-sm font-extrabold text-white shadow-sm hover:bg-zinc-800">
                    <span x-text="installMessage">Install App</span>
                </button>
            </div>
            <div class="grid gap-4 sm:grid-cols-3">
                @foreach ([
                    ['title' => 'Fast return access', 'body' => 'Open Luminary from the home screen or desktop dock.', 'bar' => 'bg-cyan-300'],
                    ['title' => 'Verification shortcut', 'body' => 'Jump directly into medicine UUID and QR checks.', 'bar' => 'bg-amber-300'],
                    ['title' => 'Offline fallback', 'body' => 'Installed users get a clean connection screen when network access drops.', 'bar' => 'bg-rose-500'],
                ] as $item)
                    <article class="border border-zinc-200 bg-white p-5 shadow-sm">
                        <div class="h-1 w-12 {{ $item['bar'] }}"></div>
                        <h3 class="mt-4 text-base font-extrabold text-zinc-950">{{ $item['title'] }}</h3>
                        <p class="mt-3 text-sm leading-7 text-zinc-600">{{ $item['body'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-amber-300 py-16 text-zinc-950">
        <div class="mx-auto flex max-w-7xl flex-col gap-6 px-4 sm:px-6 lg:flex-row lg:items-center lg:justify-between lg:px-8">
            <div>
                <p class="text-sm font-extrabold uppercase tracking-[0.2em] text-zinc-700">International rollout ready</p>
                <h2 class="mt-2 text-3xl font-extrabold tracking-tight">Operationalize medicine traceability with a production foundation.</h2>
                <p class="mt-3 max-w-2xl text-sm leading-6 text-zinc-800">Start with the operational system, then expand into integrations, analytics, external identity, and ledger anchoring as the program matures.</p>
            </div>
            <a href="{{ route('contact') }}" class="rounded-md bg-zinc-950 px-5 py-3 text-center text-sm font-extrabold text-white shadow-sm hover:bg-zinc-800">Contact Implementation</a>
        </div>
    </section>
@endsection
