@php
    $user = Auth::user();
    $roleName = $user?->getRoleNames()->first();
    $roleLabel = $roleName ? ucwords(str_replace('-', ' ', $roleName)) : 'Workspace';
    $initials = collect(explode(' ', trim($user?->name ?? 'User')))
        ->filter()
        ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
        ->take(2)
        ->implode('');

    $navLinks = [
        ['label' => 'Dashboard', 'route' => 'dashboard', 'active' => 'dashboard', 'accent' => 'bg-cyan-300', 'icon' => 'dashboard'],
    ];

    if ($user?->hasRole('super-admin')) {
        $navLinks = [
            ['label' => 'Command Center', 'short' => 'Home', 'route' => 'super-admin.dashboard', 'active' => 'super-admin.dashboard', 'accent' => 'bg-cyan-300', 'icon' => 'dashboard'],
            ['label' => 'Staff Delegation', 'short' => 'Staff', 'route' => 'super-admin.staff', 'active' => 'super-admin.staff', 'accent' => 'bg-amber-300', 'icon' => 'staff'],
        ];
    } elseif ($user?->hasRole('regulator')) {
        $navLinks = [
            ['label' => 'Command Center', 'short' => 'Home', 'route' => 'regulator.dashboard', 'active' => 'regulator.dashboard', 'accent' => 'bg-cyan-300', 'icon' => 'dashboard'],
            ['label' => 'Drug Registry', 'short' => 'Drugs', 'route' => 'regulator.drug-types', 'active' => 'regulator.drug-types', 'accent' => 'bg-amber-300', 'icon' => 'drugs'],
            ['label' => 'Organizations', 'short' => 'Orgs', 'route' => 'regulator.organizations', 'active' => 'regulator.organizations', 'accent' => 'bg-rose-500', 'icon' => 'organizations'],
            ['label' => 'Licensing', 'short' => 'Licenses', 'route' => 'regulator.licenses', 'active' => 'regulator.licenses', 'accent' => 'bg-emerald-300', 'icon' => 'licenses'],
            ['label' => 'Medicine Units', 'short' => 'Units', 'route' => 'regulator.units', 'active' => 'regulator.units', 'accent' => 'bg-cyan-300', 'icon' => 'units'],
            ['label' => 'Transfers', 'short' => 'Transfers', 'route' => 'regulator.transfers', 'active' => 'regulator.transfers', 'accent' => 'bg-amber-300', 'icon' => 'transfers'],
            ['label' => 'Audit Trail', 'short' => 'Audit', 'route' => 'regulator.audit', 'active' => 'regulator.audit', 'accent' => 'bg-zinc-100', 'icon' => 'audit'],
        ];
    } elseif ($user?->hasRole('manufacturer')) {
        $navLinks = [
            ['label' => 'Command Center', 'short' => 'Home', 'route' => 'manufacturer.dashboard', 'active' => 'manufacturer.dashboard', 'accent' => 'bg-cyan-300', 'icon' => 'dashboard'],
            ['label' => 'Batch Control', 'short' => 'Batches', 'route' => 'manufacturer.batches', 'active' => 'manufacturer.batches', 'accent' => 'bg-amber-300', 'icon' => 'drugs'],
            ['label' => 'Medicine Units', 'short' => 'Units', 'route' => 'manufacturer.units', 'active' => 'manufacturer.units', 'accent' => 'bg-rose-500', 'icon' => 'units'],
            ['label' => 'Transfer History', 'short' => 'Transfers', 'route' => 'manufacturer.transfers', 'active' => 'manufacturer.transfers', 'accent' => 'bg-emerald-300', 'icon' => 'transfers'],
        ];
    } elseif ($user?->hasRole('pharmacy')) {
        $navLinks = [
            ['label' => 'Command Center', 'short' => 'Home', 'route' => 'pharmacy.dashboard', 'active' => 'pharmacy.dashboard', 'accent' => 'bg-cyan-300', 'icon' => 'dashboard'],
            ['label' => 'Incoming Receipts', 'short' => 'Incoming', 'route' => 'pharmacy.incoming', 'active' => 'pharmacy.incoming', 'accent' => 'bg-amber-300', 'icon' => 'incoming'],
            ['label' => 'Stock Control', 'short' => 'Stock', 'route' => 'pharmacy.stock', 'active' => 'pharmacy.stock', 'accent' => 'bg-rose-500', 'icon' => 'stock'],
        ];
    }
@endphp

<aside
    class="fixed inset-y-0 left-0 z-40 hidden flex-col border-r border-zinc-900 bg-zinc-950 text-white shadow-2xl shadow-zinc-950/30 transition-[width] duration-300 ease-out lg:flex"
    x-bind:class="sidebarCollapsed ? 'w-20' : 'w-72'"
>
    <div class="flex min-h-0 flex-1 flex-col">
        <div class="flex h-16 items-center justify-between gap-2 border-b border-white/10 px-4">
            <a href="{{ route('dashboard') }}" class="flex min-w-0 items-center gap-3" x-bind:class="sidebarCollapsed ? 'justify-center' : ''" title="Luminary dashboard">
                <x-brand-mark variant="dark" class="h-10 w-10 shrink-0" />
                <span x-cloak x-show="! sidebarCollapsed" x-transition.opacity class="min-w-0">
                    <span class="block truncate text-base font-extrabold tracking-tight text-white">Luminary</span>
                    <span class="block truncate text-[0.65rem] font-extrabold uppercase tracking-[0.22em] text-zinc-500">{{ $roleLabel }}</span>
                </span>
            </a>

            <button
                type="button"
                x-on:click="sidebarCollapsed = ! sidebarCollapsed; profileOpen = false"
                x-bind:title="sidebarCollapsed ? 'Expand sidebar' : 'Collapse sidebar'"
                class="hidden h-9 w-9 shrink-0 items-center justify-center rounded-md border border-white/10 text-zinc-400 hover:bg-white/10 hover:text-white lg:inline-flex"
                aria-label="Toggle sidebar"
            >
                <svg x-show="! sidebarCollapsed" class="h-4 w-4" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="m15 6-6 6 6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <svg x-cloak x-show="sidebarCollapsed" class="h-4 w-4" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="m9 6 6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        </div>

        <div class="px-3 py-4">
            <a
                href="{{ route('verify.index') }}"
                title="Verify Medicine"
                class="flex min-h-11 items-center gap-3 rounded-lg border border-cyan-300/30 bg-cyan-300 px-3 text-sm font-extrabold text-zinc-950 shadow-sm shadow-cyan-950/20 hover:bg-cyan-200"
                x-bind:class="sidebarCollapsed ? 'justify-center' : ''"
            >
                <x-app-nav-icon name="verify" class="h-5 w-5 shrink-0" />
                <span x-cloak x-show="! sidebarCollapsed" x-transition.opacity>Verify Medicine</span>
            </a>
        </div>

        <nav class="min-h-0 flex-1 space-y-1 overflow-y-auto px-3 pb-4">
            @foreach ($navLinks as $link)
                <a
                    href="{{ route($link['route']) }}"
                    title="{{ $link['label'] }}"
                    @class([
                        'group flex min-h-11 items-center gap-3 rounded-lg px-3 text-sm font-extrabold transition',
                        'bg-white text-zinc-950 shadow-sm' => request()->routeIs($link['active']),
                        'text-zinc-400 hover:bg-white/10 hover:text-white' => ! request()->routeIs($link['active']),
                    ])
                    x-bind:class="sidebarCollapsed ? 'justify-center' : ''"
                >
                    <span @class([
                        'flex h-8 w-8 shrink-0 items-center justify-center rounded-md',
                        $link['accent'] => request()->routeIs($link['active']),
                        'bg-white/5 text-zinc-400 group-hover:bg-white/10 group-hover:text-white' => ! request()->routeIs($link['active']),
                    ])>
                        <x-app-nav-icon :name="$link['icon']" class="h-4 w-4" />
                    </span>
                    <span x-cloak x-show="! sidebarCollapsed" x-transition.opacity class="min-w-0 flex-1 truncate">{{ $link['label'] }}</span>
                    <span x-cloak x-show="! sidebarCollapsed" @class([
                        'h-2 w-2 rounded-full',
                        $link['accent'],
                        'opacity-100' => request()->routeIs($link['active']),
                        'opacity-0 group-hover:opacity-60' => ! request()->routeIs($link['active']),
                    ])></span>
                </a>
            @endforeach
        </nav>

        <div class="border-t border-white/10 p-3">
            <div x-cloak x-show="profileOpen && ! sidebarCollapsed" x-transition class="mb-3 rounded-lg border border-white/10 bg-white/[0.04] p-3">
                <div class="min-w-0">
                    <div class="truncate text-sm font-extrabold text-white">{{ $user?->name }}</div>
                    <div class="truncate text-xs font-semibold text-zinc-500">{{ $user?->email }}</div>
                </div>
                <div class="mt-3 grid gap-2">
                    <a href="{{ route('profile.edit') }}" class="rounded-md border border-white/10 px-3 py-2 text-sm font-bold text-zinc-300 hover:bg-white/10 hover:text-white">Profile settings</a>
                    <a href="{{ route('home') }}" class="rounded-md border border-white/10 px-3 py-2 text-sm font-bold text-zinc-300 hover:bg-white/10 hover:text-white">Public site</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="w-full rounded-md border border-rose-400/40 px-3 py-2 text-sm font-extrabold text-rose-200 hover:bg-rose-500/10">Log out</button>
                    </form>
                </div>
            </div>

            <button
                type="button"
                x-on:click="if (sidebarCollapsed) { sidebarCollapsed = false; profileOpen = true } else { profileOpen = ! profileOpen }"
                class="flex min-h-12 w-full items-center gap-3 rounded-lg border border-white/10 bg-white/[0.04] px-2 text-left hover:bg-white/10"
                x-bind:class="sidebarCollapsed ? 'justify-center' : ''"
                title="Open profile menu"
                aria-label="Open profile menu"
            >
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-amber-300 text-xs font-extrabold text-zinc-950">{{ $initials }}</span>
                <span x-cloak x-show="! sidebarCollapsed" x-transition.opacity class="min-w-0 flex-1">
                    <span class="block truncate text-sm font-extrabold text-white">{{ $user?->name }}</span>
                    <span class="block truncate text-[0.68rem] font-bold uppercase tracking-[0.14em] text-zinc-500">{{ $roleLabel }}</span>
                </span>
            </button>
        </div>
    </div>
</aside>

<header class="sticky top-0 z-40 border-b border-zinc-800 bg-zinc-950 text-white shadow-xl shadow-zinc-950/20 lg:hidden">
    <div class="flex h-16 items-center justify-between gap-3 px-4">
        <a href="{{ route('dashboard') }}" class="min-w-0">
            <x-brand-lockup variant="dark" :tagline="$roleLabel.' Workspace'" />
        </a>

        <div class="flex items-center gap-2">
            <a href="{{ route('verify.index') }}" class="flex h-10 w-10 items-center justify-center rounded-md bg-cyan-300 text-zinc-950" aria-label="Verify medicine">
                <x-app-nav-icon name="verify" class="h-5 w-5" />
            </a>
            <button type="button" x-on:click="profileOpen = ! profileOpen" class="flex h-10 w-10 items-center justify-center rounded-md border border-amber-300/40 bg-amber-300 text-sm font-extrabold text-zinc-950" aria-label="Open profile menu">
                {{ $initials }}
            </button>
        </div>
    </div>

    <div x-cloak x-show="profileOpen" x-transition x-on:click.outside="profileOpen = false" class="absolute right-4 top-16 z-50 w-[min(22rem,calc(100vw-2rem))] rounded-lg border border-zinc-800 bg-zinc-950 p-4 shadow-2xl">
        <div class="flex items-start gap-3">
            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-md bg-amber-300 text-sm font-extrabold text-zinc-950">{{ $initials }}</div>
            <div class="min-w-0">
                <div class="truncate text-sm font-extrabold text-white">{{ $user?->name }}</div>
                <div class="truncate text-xs text-zinc-400">{{ $user?->email }}</div>
                <div class="mt-2 inline-flex border border-cyan-300/40 px-2 py-0.5 text-[0.68rem] font-extrabold uppercase tracking-[0.16em] text-cyan-200">{{ $roleLabel }}</div>
            </div>
        </div>

        <div class="mt-4 grid gap-2">
            <a href="{{ route('profile.edit') }}" class="rounded-md border border-white/10 px-3 py-2 text-sm font-bold text-zinc-300 hover:bg-white/10 hover:text-white">Profile settings</a>
            <a href="{{ route('home') }}" class="rounded-md border border-white/10 px-3 py-2 text-sm font-bold text-zinc-300 hover:bg-white/10 hover:text-white">Public site</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full rounded-md border border-rose-400/40 px-3 py-2 text-sm font-extrabold text-rose-200 hover:bg-rose-500/10">Log out</button>
            </form>
        </div>
    </div>
</header>

<div class="fixed inset-x-0 bottom-0 z-40 border-t border-zinc-800 bg-zinc-950/95 px-2 pb-[env(safe-area-inset-bottom)] shadow-2xl shadow-zinc-950/30 backdrop-blur lg:hidden">
    <div class="mx-auto flex max-w-lg gap-1 overflow-x-auto py-2">
        @foreach ($navLinks as $link)
            <a href="{{ route($link['route']) }}" @class([
                'relative flex min-w-[4.9rem] flex-1 flex-col items-center gap-1 rounded-lg px-2 py-2 text-[0.68rem] font-extrabold',
                'bg-white text-zinc-950' => request()->routeIs($link['active']),
                'text-zinc-400' => ! request()->routeIs($link['active']),
            ])>
                <span @class([
                    'flex h-7 w-7 items-center justify-center rounded-md',
                    $link['accent'] => request()->routeIs($link['active']),
                    'bg-white/5' => ! request()->routeIs($link['active']),
                ])>
                    <x-app-nav-icon :name="$link['icon']" class="h-4 w-4" />
                </span>
                <span class="max-w-[4.5rem] truncate">{{ $link['short'] ?? $link['label'] }}</span>
            </a>
        @endforeach
    </div>
</div>
