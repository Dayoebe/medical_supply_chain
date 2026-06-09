@extends('layouts.public')

@section('title', 'Luminary | Medical Supply Intelligence')
@section('description', 'Secure medicine traceability for registration, licensing, UUID tracking, ownership transfer, recalls, and public verification.')

@section('content')
    <section class="bg-zinc-950 py-24 text-white">
        <div class="mx-auto max-w-5xl px-4 text-center sm:px-6 lg:px-8">
            <p class="text-sm font-extrabold uppercase tracking-[0.22em] text-cyan-200">Luminary</p>
            <h1 class="mt-5 text-4xl font-extrabold leading-tight tracking-tight sm:text-6xl">Medical supply chain intelligence for accountable markets.</h1>
            <p class="mx-auto mt-6 max-w-2xl text-base leading-8 text-zinc-300">Register medicines, license operators, trace units, manage transfers, respond to recalls, and support public authenticity checks from one controlled platform.</p>
            <div class="mt-9 flex flex-col justify-center gap-3 sm:flex-row">
                <a href="{{ route('home') }}" class="rounded-md bg-cyan-300 px-5 py-3 text-sm font-extrabold text-zinc-950 shadow-sm hover:bg-cyan-200">Open Homepage</a>
                <a href="{{ route('verify.index') }}" class="rounded-md border border-white/20 px-5 py-3 text-sm font-extrabold text-white hover:bg-white/10">Verify Medicine</a>
            </div>
        </div>
    </section>
@endsection
