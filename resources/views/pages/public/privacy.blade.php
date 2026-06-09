@extends('layouts.public')

@section('title', 'Privacy Policy | Luminary')
@section('description', 'Privacy policy for public verification, contact messages, and authenticated supply chain users.')

@section('content')
    <section class="bg-white py-20">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <p class="text-sm font-extrabold uppercase tracking-[0.22em] text-cyan-700">Privacy Policy</p>
            <h1 class="mt-5 text-4xl font-extrabold tracking-tight text-zinc-950">Privacy Policy</h1>
            <p class="mt-4 text-sm font-semibold text-zinc-500">Last updated: {{ now()->format('F j, Y') }}</p>

            <div class="mt-10 space-y-5 text-sm leading-7 text-zinc-600">
                @foreach ([
                    ['title' => 'Information we collect', 'body' => 'The platform stores account information for authorized users, organization details, supply chain records, verification logs, contact form submissions, IP addresses, user agents, and audit activity needed to operate the service.', 'bar' => 'bg-cyan-300'],
                    ['title' => 'How information is used', 'body' => 'Data is used to authenticate users, enforce role permissions, track medicine movement, support regulatory oversight, respond to inquiries, investigate suspicious reports, and maintain system integrity.', 'bar' => 'bg-amber-300'],
                    ['title' => 'Public verification', 'body' => 'Public verification is read-only. It may show medicine name, manufacturer, batch number, expiry date, status, current owner category or organization, and movement history relevant to authenticity.', 'bar' => 'bg-rose-500'],
                    ['title' => 'Retention and access', 'body' => 'Traceability and audit records should be retained according to applicable regulatory requirements. Access to operational dashboards is restricted to authorized users and assigned roles.', 'bar' => 'bg-zinc-950'],
                    ['title' => 'Contact', 'body' => 'Questions about privacy controls or retention should be sent through the contact page.', 'bar' => 'bg-cyan-300'],
                ] as $section)
                    <section class="border border-zinc-200 bg-stone-50 p-5">
                        <div class="h-1 w-12 {{ $section['bar'] }}"></div>
                        <h2 class="mt-4 text-xl font-extrabold text-zinc-950">{{ $section['title'] }}</h2>
                        <p class="mt-3">{{ $section['body'] }}</p>
                    </section>
                @endforeach
            </div>
        </div>
    </section>
@endsection
