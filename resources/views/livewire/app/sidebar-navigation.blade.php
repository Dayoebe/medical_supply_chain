<div>
    <aside
        class="fixed inset-y-0 left-0 z-40 hidden flex-col border-r border-zinc-900 bg-zinc-950 text-white shadow-2xl shadow-zinc-950/30 transition-[width] duration-300 ease-out lg:flex"
        x-bind:class="sidebarCollapsed ? 'w-20' : 'w-72'"
    >
        <div class="flex min-h-0 flex-1 flex-col">
            <div class="flex h-16 items-center justify-between gap-2 border-b border-white/10 px-4">
                <a href="{{ route('dashboard') }}" class="flex min-w-0 items-center gap-3" x-bind:class="sidebarCollapsed ? 'justify-center' : ''" title="Luminary dashboard" wire:navigate>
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
                    wire:navigate
                >
                    <x-app-nav-icon name="verify" class="h-5 w-5 shrink-0" />
                    <span x-cloak x-show="! sidebarCollapsed" x-transition.opacity>Verify Medicine</span>
                </a>
            </div>

            <nav class="min-h-0 flex-1 space-y-5 overflow-y-auto px-3 pb-4">
                @foreach ($groups as $group)
                    <section class="space-y-1">
                        <div x-cloak x-show="! sidebarCollapsed" x-transition.opacity class="px-3 text-[0.62rem] font-extrabold uppercase tracking-[0.22em] text-zinc-600">
                            {{ $group['label'] }}
                        </div>

                        @foreach ($group['items'] as $item)
                            @php
                                $hasChildren = count($item['children']) > 0;
                                $submenuId = 'nav-submenu-'.md5($group['label'].$item['label'].$item['url']);
                            @endphp

                            <div
                                class="space-y-1"
                                @if ($hasChildren)
                                    x-data="{ open: @js($item['is_active']) }"
                                    x-init="$watch('sidebarCollapsed', value => { if (value) open = false })"
                                @endif
                            >
                                @if ($hasChildren)
                                    <button
                                        type="button"
                                        title="{{ $item['label'] }}"
                                        aria-controls="{{ $submenuId }}"
                                        x-bind:aria-expanded="open.toString()"
                                        x-on:click="if (sidebarCollapsed) { sidebarCollapsed = false; open = true } else { open = ! open }"
                                        @class([
                                            'group flex min-h-11 w-full items-center gap-3 rounded-lg px-3 text-left text-sm font-extrabold transition',
                                            'bg-white text-zinc-950 shadow-sm' => $item['is_active'],
                                            'text-zinc-400 hover:bg-white/10 hover:text-white' => ! $item['is_active'],
                                        ])
                                        x-bind:class="sidebarCollapsed ? 'justify-center' : ''"
                                    >
                                        <span @class([
                                            'flex h-8 w-8 shrink-0 items-center justify-center rounded-md',
                                            $item['accent'] => $item['is_active'],
                                            'bg-white/5 text-zinc-400 group-hover:bg-white/10 group-hover:text-white' => ! $item['is_active'],
                                        ])>
                                            <x-app-nav-icon :name="$item['icon']" class="h-4 w-4" />
                                        </span>
                                        <span x-cloak x-show="! sidebarCollapsed" x-transition.opacity class="min-w-0 flex-1 truncate">{{ $item['label'] }}</span>
                                        <svg
                                            x-cloak
                                            x-show="! sidebarCollapsed"
                                            x-bind:class="open ? 'rotate-180' : ''"
                                            @class([
                                                'h-4 w-4 shrink-0 transition',
                                                'text-zinc-950' => $item['is_active'],
                                                'text-zinc-600 group-hover:text-zinc-300' => ! $item['is_active'],
                                            ])
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            aria-hidden="true"
                                        >
                                            <path d="m8 9 4 4 4-4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </button>

                                    <div
                                        id="{{ $submenuId }}"
                                        x-cloak
                                        x-show="open && ! sidebarCollapsed"
                                        x-transition.opacity
                                        class="ml-7 border-l border-white/10 pl-3"
                                    >
                                        @foreach ($item['children'] as $child)
                                            <a
                                                href="{{ $child['url'] }}"
                                                @class([
                                                    'block rounded-md px-3 py-2 text-xs font-bold transition',
                                                    'bg-white/10 text-white' => $child['is_active'],
                                                    'text-zinc-500 hover:bg-white/5 hover:text-white' => ! $child['is_active'],
                                                ])
                                                wire:navigate
                                            >
                                                {{ $child['label'] }}
                                            </a>
                                        @endforeach
                                    </div>
                                @else
                                    <a
                                        href="{{ $item['url'] }}"
                                        title="{{ $item['label'] }}"
                                        @class([
                                            'group flex min-h-11 items-center gap-3 rounded-lg px-3 text-sm font-extrabold transition',
                                            'bg-white text-zinc-950 shadow-sm' => $item['is_active'],
                                            'text-zinc-400 hover:bg-white/10 hover:text-white' => ! $item['is_active'],
                                        ])
                                        x-bind:class="sidebarCollapsed ? 'justify-center' : ''"
                                        wire:navigate
                                    >
                                        <span @class([
                                            'flex h-8 w-8 shrink-0 items-center justify-center rounded-md',
                                            $item['accent'] => $item['is_active'],
                                            'bg-white/5 text-zinc-400 group-hover:bg-white/10 group-hover:text-white' => ! $item['is_active'],
                                        ])>
                                            <x-app-nav-icon :name="$item['icon']" class="h-4 w-4" />
                                        </span>
                                        <span x-cloak x-show="! sidebarCollapsed" x-transition.opacity class="min-w-0 flex-1 truncate">{{ $item['label'] }}</span>
                                        <span x-cloak x-show="! sidebarCollapsed" @class([
                                            'h-2 w-2 rounded-full',
                                            $item['accent'],
                                            'opacity-100' => $item['is_active'],
                                            'opacity-0 group-hover:opacity-60' => ! $item['is_active'],
                                        ])></span>
                                    </a>
                                @endif
                            </div>
                        @endforeach
                    </section>
                @endforeach
            </nav>

            <div class="border-t border-white/10 p-3">
                <div x-cloak x-show="profileOpen && ! sidebarCollapsed" x-transition class="mb-3 rounded-lg border border-white/10 bg-white/[0.04] p-3">
                    <div class="min-w-0">
                        <div class="truncate text-sm font-extrabold text-white">{{ $user?->name }}</div>
                        <div class="truncate text-xs font-semibold text-zinc-500">{{ $user?->email }}</div>
                    </div>
                    <div class="mt-3 grid gap-2">
                        <a href="{{ route('profile.edit') }}" class="rounded-md border border-white/10 px-3 py-2 text-sm font-bold text-zinc-300 hover:bg-white/10 hover:text-white" wire:navigate>Profile settings</a>
                        <a href="{{ route('profile.two-factor.setup') }}" class="rounded-md border border-white/10 px-3 py-2 text-sm font-bold text-zinc-300 hover:bg-white/10 hover:text-white" wire:navigate>Two-factor security</a>
                        <a href="{{ route('home') }}" class="rounded-md border border-white/10 px-3 py-2 text-sm font-bold text-zinc-300 hover:bg-white/10 hover:text-white" wire:navigate>Public site</a>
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
            <div class="flex min-w-0 items-center gap-3">
                <button
                    type="button"
                    x-on:click="mobileSidebarOpen = true; profileOpen = false"
                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-md border border-white/10 bg-white/[0.04] text-zinc-200"
                    aria-label="Open navigation menu"
                >
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M4 7h16M4 12h16M4 17h16" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </button>
                <a href="{{ route('dashboard') }}" class="min-w-0" wire:navigate>
                    <x-brand-lockup variant="dark" :tagline="$roleLabel.' Workspace'" />
                </a>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('verify.index') }}" class="flex h-10 w-10 items-center justify-center rounded-md bg-cyan-300 text-zinc-950" aria-label="Verify medicine" wire:navigate>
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
                <a href="{{ route('profile.edit') }}" class="rounded-md border border-white/10 px-3 py-2 text-sm font-bold text-zinc-300 hover:bg-white/10 hover:text-white" wire:navigate>Profile settings</a>
                <a href="{{ route('profile.two-factor.setup') }}" class="rounded-md border border-white/10 px-3 py-2 text-sm font-bold text-zinc-300 hover:bg-white/10 hover:text-white" wire:navigate>Two-factor security</a>
                <a href="{{ route('home') }}" class="rounded-md border border-white/10 px-3 py-2 text-sm font-bold text-zinc-300 hover:bg-white/10 hover:text-white" wire:navigate>Public site</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="w-full rounded-md border border-rose-400/40 px-3 py-2 text-sm font-extrabold text-rose-200 hover:bg-rose-500/10">Log out</button>
                </form>
            </div>
        </div>
    </header>

    <div x-cloak x-show="mobileSidebarOpen" x-transition.opacity class="fixed inset-0 z-50 bg-zinc-950/70 backdrop-blur-sm lg:hidden" x-on:click="mobileSidebarOpen = false"></div>

    <aside
        x-cloak
        x-show="mobileSidebarOpen"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="-translate-x-full"
        x-transition:enter-end="translate-x-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="translate-x-0"
        x-transition:leave-end="-translate-x-full"
        class="fixed inset-y-0 left-0 z-50 flex w-[min(21rem,88vw)] flex-col border-r border-zinc-900 bg-zinc-950 text-white shadow-2xl shadow-zinc-950/40 lg:hidden"
        x-on:keydown.escape.window="mobileSidebarOpen = false"
    >
        <div class="flex h-16 items-center justify-between gap-3 border-b border-white/10 px-4">
            <a href="{{ route('dashboard') }}" class="min-w-0" x-on:click="mobileSidebarOpen = false" wire:navigate>
                <x-brand-lockup variant="dark" :tagline="$roleLabel.' Workspace'" />
            </a>
            <button
                type="button"
                x-on:click="mobileSidebarOpen = false"
                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-md border border-white/10 bg-white/[0.04] text-zinc-300"
                aria-label="Close navigation menu"
            >
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M6 6l12 12M18 6 6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </button>
        </div>

        <div class="border-b border-white/10 px-4 py-4">
            <a
                href="{{ route('verify.index') }}"
                class="flex min-h-11 items-center gap-3 rounded-lg bg-cyan-300 px-3 text-sm font-extrabold text-zinc-950 shadow-sm"
                x-on:click="mobileSidebarOpen = false"
                wire:navigate
            >
                <x-app-nav-icon name="verify" class="h-5 w-5 shrink-0" />
                <span>Verify Medicine</span>
            </a>
        </div>

        <nav class="min-h-0 flex-1 space-y-5 overflow-y-auto px-4 py-5">
            @foreach ($groups as $group)
                <section class="space-y-1">
                    <div class="px-1 text-[0.62rem] font-extrabold uppercase tracking-[0.22em] text-zinc-600">
                        {{ $group['label'] }}
                    </div>

                    @foreach ($group['items'] as $item)
                        @php
                            $hasChildren = count($item['children']) > 0;
                            $mobileSubmenuId = 'mobile-nav-submenu-'.md5($group['label'].$item['label'].$item['url']);
                        @endphp

                        <div
                            class="space-y-1"
                            @if ($hasChildren)
                                x-data="{ open: @js($item['is_active']) }"
                            @endif
                        >
                            @if ($hasChildren)
                                <button
                                    type="button"
                                    aria-controls="{{ $mobileSubmenuId }}"
                                    x-bind:aria-expanded="open.toString()"
                                    x-on:click="open = ! open"
                                    @class([
                                        'group flex min-h-12 w-full items-center gap-3 rounded-lg px-3 text-left text-sm font-extrabold transition',
                                        'bg-white text-zinc-950 shadow-sm' => $item['is_active'],
                                        'text-zinc-400 hover:bg-white/10 hover:text-white' => ! $item['is_active'],
                                    ])
                                >
                                    <span @class([
                                        'flex h-8 w-8 shrink-0 items-center justify-center rounded-md',
                                        $item['accent'] => $item['is_active'],
                                        'bg-white/5 text-zinc-400 group-hover:bg-white/10 group-hover:text-white' => ! $item['is_active'],
                                    ])>
                                        <x-app-nav-icon :name="$item['icon']" class="h-4 w-4" />
                                    </span>
                                    <span class="min-w-0 flex-1 truncate">{{ $item['label'] }}</span>
                                    <svg
                                        x-bind:class="open ? 'rotate-180' : ''"
                                        @class([
                                            'h-4 w-4 shrink-0 transition',
                                            'text-zinc-950' => $item['is_active'],
                                            'text-zinc-600 group-hover:text-zinc-300' => ! $item['is_active'],
                                        ])
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        aria-hidden="true"
                                    >
                                        <path d="m8 9 4 4 4-4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </button>

                                <div id="{{ $mobileSubmenuId }}" x-cloak x-show="open" x-transition.opacity class="ml-7 border-l border-white/10 pl-3">
                                    @foreach ($item['children'] as $child)
                                        <a
                                            href="{{ $child['url'] }}"
                                            @class([
                                                'block rounded-md px-3 py-2 text-sm font-bold transition',
                                                'bg-white/10 text-white' => $child['is_active'],
                                                'text-zinc-500 hover:bg-white/5 hover:text-white' => ! $child['is_active'],
                                            ])
                                            x-on:click="mobileSidebarOpen = false"
                                            wire:navigate
                                        >
                                            {{ $child['label'] }}
                                        </a>
                                    @endforeach
                                </div>
                            @else
                                <a
                                    href="{{ $item['url'] }}"
                                    @class([
                                        'group flex min-h-12 items-center gap-3 rounded-lg px-3 text-sm font-extrabold transition',
                                        'bg-white text-zinc-950 shadow-sm' => $item['is_active'],
                                        'text-zinc-400 hover:bg-white/10 hover:text-white' => ! $item['is_active'],
                                    ])
                                    x-on:click="mobileSidebarOpen = false"
                                    wire:navigate
                                >
                                    <span @class([
                                        'flex h-8 w-8 shrink-0 items-center justify-center rounded-md',
                                        $item['accent'] => $item['is_active'],
                                        'bg-white/5 text-zinc-400 group-hover:bg-white/10 group-hover:text-white' => ! $item['is_active'],
                                    ])>
                                        <x-app-nav-icon :name="$item['icon']" class="h-4 w-4" />
                                    </span>
                                    <span class="min-w-0 flex-1 truncate">{{ $item['label'] }}</span>
                                </a>
                            @endif
                        </div>
                    @endforeach
                </section>
            @endforeach
        </nav>

        <div class="border-t border-white/10 p-4">
            <div class="flex items-center gap-3 rounded-lg border border-white/10 bg-white/[0.04] p-3">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-md bg-amber-300 text-xs font-extrabold text-zinc-950">{{ $initials }}</span>
                <div class="min-w-0">
                    <div class="truncate text-sm font-extrabold text-white">{{ $user?->name }}</div>
                    <div class="truncate text-xs font-semibold text-zinc-500">{{ $user?->email }}</div>
                </div>
            </div>
        </div>
    </aside>

    <div class="fixed inset-x-0 bottom-0 z-40 border-t border-zinc-800 bg-zinc-950/95 px-2 pb-[env(safe-area-inset-bottom)] shadow-2xl shadow-zinc-950/30 backdrop-blur lg:hidden">
        <div class="mx-auto flex max-w-lg gap-1 overflow-x-auto py-2">
            @foreach ($mobileItems as $item)
                <a href="{{ $item['url'] }}" @class([
                    'relative flex min-w-[4.9rem] flex-1 flex-col items-center gap-1 rounded-lg px-2 py-2 text-[0.68rem] font-extrabold',
                    'bg-white text-zinc-950' => $item['is_active'],
                    'text-zinc-400' => ! $item['is_active'],
                ]) wire:navigate>
                    <span @class([
                        'flex h-7 w-7 items-center justify-center rounded-md',
                        $item['accent'] => $item['is_active'],
                        'bg-white/5' => ! $item['is_active'],
                    ])>
                        <x-app-nav-icon :name="$item['icon']" class="h-4 w-4" />
                    </span>
                    <span class="max-w-[4.5rem] truncate">{{ $item['short'] ?? $item['label'] }}</span>
                </a>
            @endforeach
        </div>
    </div>
</div>
