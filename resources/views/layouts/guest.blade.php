<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="theme-color" content="#09090b">

        <title>{{ config('app.name', 'Luminary') }}</title>
        <meta name="robots" content="noindex, nofollow, noarchive">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=bricolage-grotesque:400,500,600,700,800&display=swap" rel="stylesheet" />
        <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
        <link rel="apple-touch-icon" href="{{ asset('icons/icon-192.png') }}">
        <link rel="manifest" href="{{ asset('site.webmanifest') }}">

        @livewireStyles
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-zinc-950 font-public text-zinc-950 antialiased">
        <main class="grid min-h-screen lg:grid-cols-[1.08fr_0.92fr]">
            <section class="relative hidden overflow-hidden bg-zinc-950 text-white lg:block">
                <img src="{{ asset('images/medical-supply-traceability-hero.png') }}" alt="Medicine packages being verified in a regulated supply chain facility" class="absolute inset-0 h-full w-full object-cover opacity-55">
                <div class="absolute inset-0 bg-zinc-950/60"></div>
                <div class="relative flex h-full flex-col justify-between p-10">
                    <a href="{{ route('home') }}">
                        <x-brand-lockup variant="dark" tagline="Operations Access" />
                    </a>

                    <div class="max-w-xl">
                        <div class="inline-flex border border-cyan-300/40 px-3 py-1 text-xs font-extrabold uppercase tracking-[0.18em] text-cyan-200">Secure staff workspace</div>
                        <h1 class="mt-5 text-5xl font-extrabold leading-tight tracking-tight">Traceability operations for accountable supply networks.</h1>
                        <p class="mt-5 text-base leading-8 text-zinc-300">Access role-based tools for regulatory oversight, licensed production, pharmacy receiving, stock verification, and public authenticity response.</p>
                    </div>

                    <div class="grid grid-cols-3 gap-2">
                        <div class="h-2 bg-cyan-300"></div>
                        <div class="h-2 bg-amber-300"></div>
                        <div class="h-2 bg-rose-500"></div>
                    </div>
                </div>
            </section>

            <section class="flex min-h-screen items-center bg-stone-100 px-4 py-8 sm:px-6 lg:px-10">
                <div class="mx-auto w-full max-w-md">
                    <div class="mb-8 flex items-center justify-between gap-4 lg:hidden">
                        <a href="{{ route('home') }}">
                            <x-brand-lockup />
                        </a>
                        <a href="{{ route('verify.index') }}" class="rounded-md border border-cyan-300 bg-cyan-50 px-3 py-2 text-xs font-extrabold text-zinc-950">Verify</a>
                    </div>

                    <div class="border border-zinc-200 bg-white p-5 shadow-xl shadow-zinc-950/10 sm:p-7">
                        {{ $slot }}
                    </div>
                </div>
            </section>
        </main>
        @livewireScripts
    </body>
</html>
