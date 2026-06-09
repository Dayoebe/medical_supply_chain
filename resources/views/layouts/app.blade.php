@php
    $user = Auth::user();
    $roleName = $user?->getRoleNames()->first();
    $roleLabel = $roleName ? ucwords(str_replace('-', ' ', $roleName)) : 'Workspace';
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Luminary') }}</title>
        <meta name="robots" content="noindex, nofollow, noarchive">
        <meta name="theme-color" content="#09090b">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=bricolage-grotesque:400,500,600,700,800&display=swap" rel="stylesheet" />
        <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
        <link rel="apple-touch-icon" href="{{ asset('icons/icon-192.png') }}">
        <link rel="manifest" href="{{ asset('site.webmanifest') }}">

        @livewireStyles
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-zinc-950 font-public text-zinc-950 antialiased">
        <div
            x-data="{ sidebarCollapsed: false, profileOpen: false, mobileSidebarOpen: false }"
            x-init="sidebarCollapsed = localStorage.getItem('luminary.sidebar.collapsed') === '1'; $watch('sidebarCollapsed', value => localStorage.setItem('luminary.sidebar.collapsed', value ? '1' : '0'))"
            class="app-shell min-h-screen bg-[#f5f3ea]"
        >
            @livewire('app.sidebar-navigation')

            <div
                class="flex min-h-screen flex-col transition-[padding] duration-300 ease-out"
                x-bind:class="sidebarCollapsed ? 'lg:pl-20' : 'lg:pl-72'"
            >
                @isset($header)
                    <header class="z-30 border-b border-zinc-200/80 bg-[#f5f3ea]/95 backdrop-blur lg:sticky lg:top-0">
                        <div class="app-container py-3 sm:py-4">
                            <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                                <div class="min-w-0">
                                    <p class="text-[0.68rem] font-extrabold uppercase tracking-[0.2em] text-zinc-500">{{ $roleLabel }} Command</p>
                                    <div class="app-page-header mt-1">
                                        {{ $header }}
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-2 sm:flex sm:items-center sm:justify-end">
                                    <div class="hidden min-h-10 items-center border border-zinc-200 bg-white px-3 text-xs font-extrabold text-zinc-600 shadow-sm xl:inline-flex">
                                        <span class="mr-2 h-2 w-2 rounded-full bg-emerald-400"></span>
                                        Production console
                                    </div>
                                    <a href="{{ route('verify.index') }}" class="inline-flex min-h-10 items-center justify-center rounded-md bg-zinc-950 px-3 text-xs font-extrabold text-white shadow-sm hover:bg-zinc-800 sm:px-4 sm:text-sm">
                                        Verify Medicine
                                    </a>
                                </div>
                            </div>
                        </div>
                    </header>
                @endisset

                <main class="flex-1">
                    {{ $slot }}
                </main>

                <footer class="hidden border-t border-zinc-200 bg-[#efeee4] lg:block">
                    <div class="app-container flex min-h-14 items-center justify-between gap-4 py-3 text-xs font-bold text-zinc-500">
                        <div class="flex min-w-0 items-center gap-3">
                            <span class="h-2 w-2 rounded-full bg-cyan-400"></span>
                            <span class="truncate">Luminary Operations Console</span>
                        </div>
                        <div class="flex items-center gap-4">
                            <span>Audit-ready by design</span>
                            <span>Private network ready</span>
                            <a href="{{ route('home') }}" class="font-extrabold text-zinc-800 hover:text-cyan-700">Public site</a>
                        </div>
                    </div>
                </footer>
            </div>
        </div>
        @livewireScripts
    </body>
</html>
