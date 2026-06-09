@extends('layouts.public')

@section('title', 'Terms of Use | Luminary')
@section('description', 'Terms of use for the medical supply chain traceability platform and public verification service.')

@section('content')
    <section class="bg-white py-20">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <p class="text-sm font-extrabold uppercase tracking-[0.22em] text-amber-700">Terms of Use</p>
            <h1 class="mt-5 text-4xl font-extrabold tracking-tight text-zinc-950">Terms of Use</h1>
            <p class="mt-4 text-sm font-semibold text-zinc-500">Last updated: {{ now()->format('F j, Y') }}</p>

            <div class="mt-10 space-y-5 text-sm leading-7 text-zinc-600">
                @foreach ([
                    ['title' => 'Authorized use', 'body' => 'Authenticated dashboards are for authorized regulator, manufacturer, and pharmacy users. Users are responsible for keeping credentials secure and ensuring entered data is accurate.', 'bar' => 'bg-cyan-300'],
                    ['title' => 'Public verification', 'body' => 'The public verification page provides authenticity and traceability information based on records in the system. It should be used alongside official product labels, pharmacy guidance, and regulator instructions.', 'bar' => 'bg-amber-300'],
                    ['title' => 'Operational records', 'body' => 'Transfers, recalls, suspicious reports, verification logs, and audit events may be retained for regulatory, security, and traceability purposes.', 'bar' => 'bg-rose-500'],
                    ['title' => 'Availability', 'body' => 'Production deployments should include monitoring, backups, disaster recovery procedures, and incident response ownership defined by the operating organization.', 'bar' => 'bg-zinc-950'],
                    ['title' => 'Changes', 'body' => 'These terms may be updated as the platform expands, integrations are added, or regulatory requirements change.', 'bar' => 'bg-cyan-300'],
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
