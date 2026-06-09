@extends('layouts.public')

@section('title', 'API Integrations | Luminary')
@section('description', 'API and integration planning for Luminary ERP, warehouse, identity, reporting, analytics, and optional ledger anchoring workflows.')

@section('content')
    <section class="bg-white py-20">
        <div class="mx-auto grid max-w-7xl gap-10 px-4 sm:px-6 lg:grid-cols-[0.8fr_0.2fr] lg:items-end lg:px-8">
            <div class="max-w-4xl">
                <p class="brand-eyebrow text-amber-700">API and integrations</p>
                <h1 class="mt-5 text-4xl font-extrabold leading-tight tracking-tight text-zinc-950 sm:text-5xl">Connect traceability records to the systems already running the supply chain.</h1>
                <p class="mt-6 max-w-3xl text-lg leading-8 text-zinc-600">Luminary exposes a versioned REST API and OpenAPI contract for enterprise planning, warehouse, regulator reporting, identity, analytics, and ledger anchoring integrations once production governance is in place.</p>
                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    <a href="{{ url('/openapi.yaml') }}" class="rounded-md bg-zinc-950 px-5 py-3 text-center text-sm font-extrabold text-white shadow-sm hover:bg-zinc-800">View OpenAPI</a>
                    <a href="{{ url('/api/v1/verify/'.\Illuminate\Support\Str::uuid()) }}" class="rounded-md border border-zinc-300 bg-white px-5 py-3 text-center text-sm font-extrabold text-zinc-800 shadow-sm hover:bg-stone-50">Sample Verification API</a>
                </div>
            </div>
            <div class="hidden grid-cols-2 gap-2 lg:grid">
                <div class="h-24 bg-cyan-300"></div>
                <div class="h-24 bg-amber-300"></div>
                <div class="h-24 bg-rose-500"></div>
                <div class="h-24 bg-zinc-950"></div>
            </div>
        </div>
    </section>

    <section class="border-y border-zinc-200 bg-stone-100 py-20">
        <div class="mx-auto grid max-w-7xl gap-5 px-4 sm:px-6 md:grid-cols-2 lg:grid-cols-3 lg:px-8">
            @foreach ([
                ['title' => 'Product master import', 'body' => 'Create and list approved product names, generic names, forms, strengths, and identifiers through protected drug type endpoints.', 'bar' => 'bg-cyan-300'],
                ['title' => 'Batch feed', 'body' => 'Create batches and generate UUID medicine units from production systems through authenticated manufacturer endpoints.', 'bar' => 'bg-amber-300'],
                ['title' => 'Warehouse movement', 'body' => 'Synchronize custody events, shipment references, pharmacy receiving confirmations, and exception states through transfer endpoints.', 'bar' => 'bg-rose-500'],
                ['title' => 'Identity provider', 'body' => 'Connect enterprise single sign-on for staff accounts while keeping role and organization delegation controlled inside Luminary.', 'bar' => 'bg-zinc-950'],
                ['title' => 'Regulatory reporting', 'body' => 'Read license, batch, transfer, verification, and audit activity records for supervisory reporting and evidence review.', 'bar' => 'bg-cyan-300'],
                ['title' => 'Ledger anchoring', 'body' => 'Anchor event hashes to a private or public ledger later without making daily operations depend on the ledger.', 'bar' => 'bg-amber-300'],
            ] as $item)
                <article class="border border-zinc-200 bg-white p-6 shadow-sm">
                    <div class="h-1 w-12 {{ $item['bar'] }}"></div>
                    <h2 class="mt-4 text-lg font-extrabold text-zinc-950">{{ $item['title'] }}</h2>
                    <p class="mt-3 text-sm leading-7 text-zinc-600">{{ $item['body'] }}</p>
                </article>
            @endforeach
        </div>
    </section>

    <section class="bg-white py-20">
        <div class="mx-auto grid max-w-7xl gap-8 px-4 sm:px-6 lg:grid-cols-[0.85fr_1.15fr] lg:px-8">
            <div>
                <p class="brand-eyebrow text-cyan-700">Integration principles</p>
                <h2 class="mt-4 text-4xl font-extrabold leading-tight tracking-tight text-zinc-950">Stable operations first, automation second.</h2>
                <p class="mt-5 text-base leading-8 text-zinc-600">Integrations should preserve traceability meaning. Every imported record still needs a clear source, owner, status, timestamp, and audit trail.</p>
            </div>
            <div class="grid gap-4">
                @foreach ([
                    'Every write integration should be authenticated, authorized, validated, and logged.',
                    'External identifiers should map to Luminary records without replacing UUID medicine unit identity.',
                    'Failed integration jobs should be observable, retryable, and reviewable by support teams.',
                    'Exports should avoid private staff data unless it is required for regulatory accountability.',
                ] as $principle)
                    <div class="border border-zinc-200 bg-stone-50 p-5 text-sm font-bold leading-7 text-zinc-700">{{ $principle }}</div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
