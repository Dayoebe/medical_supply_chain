@extends('layouts.public')

@section('title', 'FAQ | Luminary')
@section('description', 'Answers to common questions about medicine verification, UUID tracking, licenses, transfers, recalls, and audit logs.')

@section('content')
    <section class="bg-white py-20">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <p class="text-sm font-extrabold uppercase tracking-[0.22em] text-cyan-700">FAQ</p>
            <h1 class="mt-5 text-4xl font-extrabold leading-tight tracking-tight text-zinc-950 sm:text-5xl">Common questions</h1>
            <div class="mt-10 space-y-4">
                @foreach ([
                    ['q' => 'Does the MVP require blockchain?', 'a' => 'No. The first production version uses secure operational records, audit logs, and event hashes. Blockchain anchoring can be added later without changing the core workflow model.', 'bar' => 'bg-cyan-300'],
                    ['q' => 'Can the public verify medicine without logging in?', 'a' => 'Yes. The public verification page is available at /verify and /verify/{uuid}. It is read-only and shows authenticity status plus movement history.', 'bar' => 'bg-amber-300'],
                    ['q' => 'Who can create medicine units?', 'a' => 'Only approved manufacturers with an active license for the selected drug type can create batches and generate medicine units.', 'bar' => 'bg-rose-500'],
                    ['q' => 'What happens when a license is revoked?', 'a' => 'A revoked license blocks new batch and unit creation under that license. Existing records remain available for oversight and traceability.', 'bar' => 'bg-zinc-950'],
                    ['q' => 'Can a pharmacy reject a transfer?', 'a' => 'Yes. Incoming transfers can be accepted or rejected. The action is logged and the unit status is updated accordingly.', 'bar' => 'bg-cyan-300'],
                    ['q' => 'How are recalls handled?', 'a' => 'Regulators can recall an individual medicine unit or an entire batch. Verification then shows the recalled status.', 'bar' => 'bg-amber-300'],
                ] as $item)
                    <details class="border border-zinc-200 bg-stone-50 p-5 shadow-sm">
                        <summary class="cursor-pointer text-base font-extrabold text-zinc-950">
                            <span class="mr-3 inline-block h-3 w-3 {{ $item['bar'] }}"></span>{{ $item['q'] }}
                        </summary>
                        <p class="mt-4 text-sm leading-7 text-zinc-600">{{ $item['a'] }}</p>
                    </details>
                @endforeach
            </div>
        </div>
    </section>
@endsection
