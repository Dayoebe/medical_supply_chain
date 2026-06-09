@extends('layouts.public')

@section('title', 'How It Works | Luminary')
@section('description', 'How medicine is registered, licensed, generated, transferred, dispensed, recalled, and verified in the platform.')

@section('content')
    <section class="bg-zinc-950 py-20 text-white">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="max-w-4xl">
                <p class="text-sm font-extrabold uppercase tracking-[0.22em] text-amber-200">How it works</p>
                <h1 class="mt-5 text-4xl font-extrabold leading-tight tracking-tight sm:text-5xl">From license approval to public verification.</h1>
                <p class="mt-6 max-w-3xl text-lg leading-8 text-zinc-300">Each step creates structured records, applies role-based authorization, and leaves an audit trail that regulators can inspect.</p>
            </div>
        </div>
    </section>

    <section class="bg-stone-50 py-20">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            <div class="space-y-4">
                @foreach ([
                    ['step' => '01', 'title' => 'Regulator registers medicine and organizations', 'body' => 'The regulator creates drug types, reviews manufacturers and pharmacies, and approves organizations that can participate in the supply chain.', 'color' => 'bg-cyan-300'],
                    ['step' => '02', 'title' => 'Regulator issues licenses', 'body' => 'Licenses are tied to an organization and drug type. Revoked or expired licenses prevent new batch and unit creation.', 'color' => 'bg-amber-300'],
                    ['step' => '03', 'title' => 'Manufacturer creates batches', 'body' => 'A manufacturer creates batches only for licensed drug types and defines quantity, manufacture date, and expiry date.', 'color' => 'bg-rose-500 text-white'],
                    ['step' => '04', 'title' => 'Manufacturer generates UUID units', 'body' => 'Each medicine unit receives a unique UUID, QR code, ownership status, and event hash.', 'color' => 'bg-zinc-950 text-white'],
                    ['step' => '05', 'title' => 'Stock is transferred to pharmacy', 'body' => 'The manufacturer initiates a transfer to an approved pharmacy. The unit remains in transit until the pharmacy accepts or rejects it.', 'color' => 'bg-cyan-300'],
                    ['step' => '06', 'title' => 'Pharmacy receives, verifies, and dispenses', 'body' => 'The pharmacy accepts stock, verifies units internally, dispenses medicine, or reports suspicious products.', 'color' => 'bg-amber-300'],
                    ['step' => '07', 'title' => 'Public verifies by QR or UUID', 'body' => 'Citizens can open the public verification page, enter a UUID, and view authenticity status and movement history.', 'color' => 'bg-rose-500 text-white'],
                    ['step' => '08', 'title' => 'Regulator monitors and recalls', 'body' => 'The regulator can inspect audit logs, verification logs, transfers, and recall individual units or entire batches.', 'color' => 'bg-zinc-950 text-white'],
                ] as $item)
                    <article class="grid gap-5 border border-zinc-200 bg-white p-5 shadow-sm sm:grid-cols-[5.5rem_1fr]">
                        <div class="flex h-16 w-16 items-center justify-center text-xl font-extrabold {{ $item['color'] }}">{{ $item['step'] }}</div>
                        <div>
                            <h2 class="text-xl font-extrabold text-zinc-950">{{ $item['title'] }}</h2>
                            <p class="mt-2 text-sm leading-7 text-zinc-600">{{ $item['body'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection
