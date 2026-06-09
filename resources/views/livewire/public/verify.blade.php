@php
    $statusTone = $resultSeverity['tone'] ?? null;
    $statusClasses = match ($statusTone) {
        'genuine' => 'border-cyan-200 bg-cyan-50 text-cyan-900',
        'expired' => 'border-amber-200 bg-amber-50 text-amber-900',
        'recalled' => 'border-rose-300 bg-rose-50 text-rose-900',
        'suspicious' => 'border-zinc-800 bg-zinc-950 text-white',
        default => 'border-zinc-200 bg-stone-50 text-zinc-900',
    };
    $statusBar = match ($statusTone) {
        'genuine' => 'bg-cyan-300',
        'expired' => 'bg-amber-300',
        'recalled' => 'bg-rose-500',
        'suspicious' => 'bg-zinc-950',
        default => 'bg-zinc-400',
    };
@endphp

<div
    x-data="{ ...window.luminaryQrScanner($wire), ...window.luminaryInstallApp() }"
    x-init="initInstallApp()"
    x-on:beforeunload.window="stopScanner()"
    class="min-h-screen bg-stone-100"
>
    <header class="screen-only border-b border-zinc-800 bg-zinc-950 text-white">
        <div class="mx-auto flex max-w-[100rem] items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}">
                <x-brand-lockup variant="dark" tagline="Public Verification" />
            </a>
            <div class="flex items-center gap-2">
                <a href="{{ route('home') }}" class="hidden rounded-md border border-white/10 px-3 py-2 text-xs font-extrabold text-zinc-300 hover:bg-white/10 hover:text-white sm:inline-flex">Home</a>
                <button type="button" x-show="! installedApp" x-on:click="installApp()" x-text="installMessage" class="hidden rounded-md border border-amber-300/50 bg-amber-300 px-3 py-2 text-xs font-extrabold text-zinc-950 hover:bg-amber-200 sm:inline-flex">Install App</button>
                <a href="{{ route('login') }}" class="rounded-md bg-cyan-300 px-3 py-2 text-xs font-extrabold text-zinc-950 hover:bg-cyan-200">Staff login</a>
            </div>
        </div>
    </header>

    <main class="screen-layout mx-auto grid max-w-[100rem] gap-5 px-4 py-5 sm:px-6 lg:grid-cols-[0.72fr_1.28fr] lg:px-8 lg:py-8">
        <section class="screen-only space-y-5">
            <div class="overflow-hidden rounded-lg border border-zinc-800 bg-zinc-950 text-white shadow-sm">
                <div class="p-5 sm:p-6">
                    <div class="inline-flex border border-cyan-300/40 px-3 py-1 text-xs font-extrabold uppercase tracking-[0.18em] text-cyan-200">Medicine authenticity check</div>
                    <h1 class="mt-5 text-4xl font-extrabold leading-tight tracking-tight">Verify before use.</h1>
                    <p class="mt-3 text-sm leading-6 text-zinc-300">Enter the UUID from a package label or scan its QR code to check registry match, expiry state, recall flags, ownership state, and movement history.</p>

                    <form wire:submit="verify" class="mt-6 space-y-4 rounded-lg border border-white/10 bg-white/[0.04] p-4">
                        <div>
                            <label class="text-sm font-extrabold text-zinc-200" for="verify_uuid">Medicine UUID</label>
                            <input id="verify_uuid" wire:model="uuid" placeholder="550e8400-e29b-41d4-a716-446655440000" class="mt-1 min-h-12 w-full rounded-md border-white/10 bg-white text-base text-zinc-950 shadow-sm focus:border-cyan-500 focus:ring-cyan-500 sm:text-sm">
                            @error('uuid') <div class="mt-1 text-xs font-semibold text-rose-200">{{ $message }}</div> @enderror
                        </div>
                        <button class="brand-button-cyan w-full">Verify Unit</button>
                    </form>

                    <div class="mt-6 overflow-hidden rounded-lg border border-white/10 bg-white/[0.04]">
                        <div class="flex items-center justify-between gap-3 border-b border-white/10 px-4 py-3">
                            <div>
                                <h2 class="text-sm font-extrabold text-white">Scan QR from camera</h2>
                                <p class="mt-1 text-xs font-semibold text-zinc-400" x-text="scanMessage"></p>
                            </div>
                            <div class="flex gap-2">
                                <button type="button" x-on:click="startScanner()" x-show="! scanning" class="rounded-md bg-white px-3 py-2 text-xs font-extrabold text-zinc-950 hover:bg-cyan-100">Start scan</button>
                                <button type="button" x-on:click="stopScanner()" x-cloak x-show="scanning" class="rounded-md border border-rose-300/50 px-3 py-2 text-xs font-extrabold text-rose-100 hover:bg-rose-500/10">Stop</button>
                            </div>
                        </div>
                        <div class="relative aspect-[4/3] bg-black">
                            <video x-ref="qrVideo" class="h-full w-full object-cover" muted playsinline></video>
                            <div class="pointer-events-none absolute inset-8 border-2 border-cyan-300/80">
                                <div class="absolute -left-1 -top-1 h-5 w-5 border-l-4 border-t-4 border-amber-300"></div>
                                <div class="absolute -right-1 -top-1 h-5 w-5 border-r-4 border-t-4 border-amber-300"></div>
                                <div class="absolute -bottom-1 -left-1 h-5 w-5 border-b-4 border-l-4 border-amber-300"></div>
                                <div class="absolute -bottom-1 -right-1 h-5 w-5 border-b-4 border-r-4 border-amber-300"></div>
                            </div>
                        </div>
                        <p x-cloak x-show="scanError" x-text="scanError" class="border-t border-rose-300/20 bg-rose-500/10 px-4 py-3 text-xs font-bold leading-5 text-rose-100"></p>
                    </div>
                </div>
            </div>

            <div class="rounded-lg border border-zinc-200 bg-white p-4 shadow-sm">
                <h2 class="text-sm font-extrabold uppercase tracking-[0.16em] text-zinc-950">Result severity guide</h2>
                <div class="mt-4 grid gap-3">
                    @foreach ($statusGuide as $guide)
                        <article @class([
                            'rounded-md border p-3',
                            'border-cyan-200 bg-cyan-50' => $guide['tone'] === 'genuine',
                            'border-amber-200 bg-amber-50' => $guide['tone'] === 'expired',
                            'border-rose-200 bg-rose-50' => $guide['tone'] === 'recalled',
                            'border-zinc-800 bg-zinc-950 text-white' => $guide['tone'] === 'suspicious',
                        ])>
                            <div class="flex items-start justify-between gap-3">
                                <h3 class="text-sm font-extrabold">{{ $guide['label'] }}</h3>
                                <span @class([
                                    'h-2 w-8 rounded-full',
                                    'bg-cyan-300' => $guide['tone'] === 'genuine',
                                    'bg-amber-300' => $guide['tone'] === 'expired',
                                    'bg-rose-500' => $guide['tone'] === 'recalled',
                                    'bg-white' => $guide['tone'] === 'suspicious',
                                ])></span>
                            </div>
                            <p @class([
                                'mt-2 text-xs leading-5',
                                'text-zinc-600' => $guide['tone'] !== 'suspicious',
                                'text-zinc-300' => $guide['tone'] === 'suspicious',
                            ])>{{ $guide['meaning'] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="rounded-lg border border-zinc-200 bg-white shadow-sm">
            @if ($resultStatus)
                <div class="border-b border-zinc-200 p-5 sm:p-6">
                    <div class="grid gap-4 xl:grid-cols-[1fr_18rem] xl:items-start">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="brand-badge {{ $statusClasses }}">{{ $resultSeverity['label'] ?? str_replace('_', ' ', $resultStatus) }}</span>
                                @if ($unit)
                                    <span class="brand-badge border-zinc-200 bg-white text-zinc-600">Certificate {{ $certificateNumber }}</span>
                                @endif
                            </div>
                            <h2 class="mt-4 text-3xl font-extrabold tracking-tight text-zinc-950">{{ $resultMessage }}</h2>
                            <p class="mt-2 text-sm font-semibold text-zinc-500">Verified {{ $verifiedAt }}</p>
                        </div>
                        <div class="screen-only grid gap-2">
                            @if ($unit)
                                <button type="button" onclick="window.print()" class="app-primary-button w-full">Print Certificate</button>
                            @endif
                            <a href="{{ route('verify.index') }}" class="app-secondary-button w-full">New Check</a>
                        </div>
                    </div>

                    <div class="mt-5 grid gap-3 xl:grid-cols-[0.8fr_1.2fr]">
                        <div class="rounded-lg border {{ $statusClasses }} p-4">
                            <div class="flex items-start gap-3">
                                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-md {{ $statusBar }} text-zinc-950">
                                    @if (($resultSeverity['icon'] ?? '') === 'check')
                                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m6 12 4 4 8-8" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    @elseif (($resultSeverity['icon'] ?? '') === 'clock')
                                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 7v5l3 2M20 12a8 8 0 1 1-16 0 8 8 0 0 1 16 0Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    @elseif (($resultSeverity['icon'] ?? '') === 'flag')
                                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M6 20V5m0 0h9l-1 3 1 3H6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    @else
                                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 8v5m0 4h.01M10.2 4.8 3.4 17a2 2 0 0 0 1.7 3h13.8a2 2 0 0 0 1.7-3L13.8 4.8a2 2 0 0 0-3.6 0Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    @endif
                                </span>
                                <div>
                                    <div class="text-xs font-extrabold uppercase tracking-[0.16em] opacity-70">Severity</div>
                                    <h3 class="mt-1 text-xl font-extrabold">{{ $resultSeverity['headline'] ?? 'Verification result' }}</h3>
                                    <p class="mt-2 text-sm leading-6 opacity-85">{{ $resultSeverity['meaning'] ?? $resultInterpretation }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="grid gap-3 lg:grid-cols-2">
                            <div class="border border-zinc-200 bg-stone-50 p-4">
                                <div class="text-xs font-extrabold uppercase tracking-[0.16em] text-zinc-500">What this result means</div>
                                <p class="mt-2 text-sm leading-6 text-zinc-700">{{ $resultInterpretation }}</p>
                            </div>
                            <div class="border border-zinc-950 bg-zinc-950 p-4 text-white">
                                <div class="text-xs font-extrabold uppercase tracking-[0.16em] text-zinc-400">Recommended action</div>
                                <p class="mt-2 text-sm leading-6 text-zinc-200">{{ $recommendedAction }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-5 grid gap-3 sm:grid-cols-3">
                        @foreach ($verificationSignals as $signal)
                            <div @class([
                                'border px-3 py-3',
                                'status-genuine' => $signal['tone'] === 'genuine',
                                'status-caution' => $signal['tone'] === 'caution',
                                'status-risk' => $signal['tone'] === 'risk',
                            ])>
                                <div class="text-[0.68rem] font-extrabold uppercase tracking-[0.16em] opacity-75">{{ $signal['label'] }}</div>
                                <div class="mt-1 text-sm font-extrabold">{{ $signal['value'] }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>

                @if ($unit)
                    <div class="grid gap-4 p-5 sm:grid-cols-2 sm:p-6">
                        <div class="border-l-4 border-cyan-300 bg-cyan-50/50 p-4">
                            <div class="text-xs font-extrabold uppercase tracking-[0.16em] text-zinc-500">Medicine</div>
                            <div class="mt-1 text-sm font-extrabold text-zinc-950">{{ $unit->drugType?->name }}</div>
                            <div class="text-sm text-zinc-600">{{ $unit->drugType?->generic_name }} {{ $unit->drugType?->strength }}</div>
                        </div>
                        <div class="border-l-4 border-amber-300 bg-amber-50/50 p-4">
                            <div class="text-xs font-extrabold uppercase tracking-[0.16em] text-zinc-500">Manufacturer</div>
                            <div class="mt-1 text-sm font-extrabold text-zinc-950">{{ $unit->manufacturer?->name }}</div>
                            <div class="text-sm text-zinc-600">{{ $unit->batch?->batch_number }}</div>
                        </div>
                        <div class="border-l-4 border-rose-500 bg-rose-50/50 p-4">
                            <div class="text-xs font-extrabold uppercase tracking-[0.16em] text-zinc-500">Expiry</div>
                            <div class="mt-1 text-sm font-extrabold text-zinc-950">{{ $unit->batch?->expiry_date?->toFormattedDateString() }}</div>
                        </div>
                        <div class="border-l-4 border-zinc-950 bg-stone-50 p-4">
                            <div class="text-xs font-extrabold uppercase tracking-[0.16em] text-zinc-500">Current status</div>
                            <div class="mt-1 text-sm font-extrabold capitalize text-zinc-950">{{ $unit->status }}</div>
                            <div class="text-sm text-zinc-600">
                                @if ($unit->status === 'sold')
                                    Sold or dispensed
                                @else
                                    {{ $unit->currentOwner?->name ?? 'Public sale' }}
                                @endif
                            </div>
                        </div>
                        <div class="border-t border-zinc-200 pt-4 sm:col-span-2">
                            <div class="text-xs font-extrabold uppercase tracking-[0.16em] text-zinc-500">UUID</div>
                            <div class="mt-1 break-all font-mono text-xs text-zinc-700">{{ $unit->uuid }}</div>
                        </div>
                    </div>

                    <div class="border-t border-zinc-200 px-5 py-5 sm:px-6">
                        <h2 class="text-sm font-extrabold uppercase tracking-[0.16em] text-zinc-950">Movement History</h2>
                        <ol class="mt-5 space-y-4">
                            <li class="flex gap-3 text-sm">
                                <span class="mt-1 h-3 w-3 shrink-0 bg-cyan-300"></span>
                                <span>
                                    <span class="font-extrabold text-zinc-900">Created by {{ $unit->manufacturer?->name }}</span>
                                    <span class="block text-xs font-semibold text-zinc-500">{{ $unit->created_at->toDayDateTimeString() }}</span>
                                </span>
                            </li>
                            @foreach ($unit->transfers as $transfer)
                                <li class="flex gap-3 text-sm">
                                    <span class="mt-1 h-3 w-3 shrink-0 bg-amber-300"></span>
                                    <span>
                                        <span class="font-extrabold text-zinc-900">
                                            {{ $transfer->fromOrganization?->name }}
                                            to
                                            {{ $transfer->toOrganization?->name ?? $transfer->recipient_name ?? 'Public sale' }}
                                        </span>
                                        <span class="block text-xs font-semibold capitalize text-zinc-500">{{ $transfer->status }} | {{ $transfer->created_at->toDayDateTimeString() }}</span>
                                    </span>
                                </li>
                            @endforeach
                        </ol>
                    </div>

                    <section class="verification-certificate border-t border-zinc-200 bg-stone-50 p-5 sm:p-6">
                        <div class="border border-zinc-300 bg-white p-6">
                            <div class="flex items-start justify-between gap-4 border-b border-zinc-200 pb-5">
                                <div>
                                    <div class="text-xs font-extrabold uppercase tracking-[0.2em] text-zinc-500">Printable Verification Certificate</div>
                                    <h2 class="mt-2 text-2xl font-extrabold text-zinc-950">Luminary Medicine Verification</h2>
                                    <p class="mt-1 text-sm font-semibold text-zinc-500">{{ $certificateNumber }}</p>
                                </div>
                                <x-brand-mark class="h-14 w-14 shrink-0" />
                            </div>
                            <div class="mt-5 grid gap-4 sm:grid-cols-2">
                                <div>
                                    <div class="text-xs font-extrabold uppercase tracking-[0.16em] text-zinc-500">Verification result</div>
                                    <div class="mt-1 text-xl font-extrabold text-zinc-950">{{ $resultSeverity['label'] ?? str_replace('_', ' ', $resultStatus) }}</div>
                                </div>
                                <div>
                                    <div class="text-xs font-extrabold uppercase tracking-[0.16em] text-zinc-500">Verified at</div>
                                    <div class="mt-1 text-sm font-extrabold text-zinc-950">{{ $verifiedAt }}</div>
                                </div>
                                <div>
                                    <div class="text-xs font-extrabold uppercase tracking-[0.16em] text-zinc-500">Medicine</div>
                                    <div class="mt-1 text-sm font-extrabold text-zinc-950">{{ $unit->drugType?->name }}</div>
                                    <div class="text-sm text-zinc-600">{{ $unit->drugType?->generic_name }} {{ $unit->drugType?->strength }}</div>
                                </div>
                                <div>
                                    <div class="text-xs font-extrabold uppercase tracking-[0.16em] text-zinc-500">Batch and expiry</div>
                                    <div class="mt-1 text-sm font-extrabold text-zinc-950">{{ $unit->batch?->batch_number }}</div>
                                    <div class="text-sm text-zinc-600">{{ $unit->batch?->expiry_date?->toFormattedDateString() }}</div>
                                </div>
                                <div class="sm:col-span-2">
                                    <div class="text-xs font-extrabold uppercase tracking-[0.16em] text-zinc-500">UUID</div>
                                    <div class="mt-1 break-all font-mono text-xs text-zinc-700">{{ $unit->uuid }}</div>
                                </div>
                                <div class="sm:col-span-2">
                                    <div class="text-xs font-extrabold uppercase tracking-[0.16em] text-zinc-500">Meaning</div>
                                    <p class="mt-1 text-sm leading-6 text-zinc-700">{{ $resultInterpretation }}</p>
                                </div>
                            </div>
                        </div>
                    </section>
                @else
                    <div class="p-5 text-sm font-semibold leading-6 text-zinc-600 sm:p-6">Check the code on the medicine packaging or receipt and try again.</div>
                @endif
            @else
                <div class="flex min-h-[28rem] items-center justify-center p-8 text-center">
                    <div>
                        <x-brand-mark class="mx-auto h-16 w-16" />
                        <h2 class="mt-5 text-2xl font-extrabold tracking-tight text-zinc-950">Ready to verify</h2>
                        <p class="mt-3 max-w-md text-sm leading-6 text-zinc-500">Enter a UUID or scan a QR code to view authenticity, expiry, recall status, ownership state, and movement history.</p>
                        <div class="mt-6 grid grid-cols-3 gap-2">
                            <div class="h-2 bg-cyan-300"></div>
                            <div class="h-2 bg-amber-300"></div>
                            <div class="h-2 bg-rose-500"></div>
                        </div>
                    </div>
                </div>
            @endif
        </section>
    </main>
</div>
