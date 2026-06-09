@php
    $navItems = [
        ['label' => 'Home', 'route' => 'home'],
        ['label' => 'About', 'route' => 'about'],
        ['label' => 'Services', 'route' => 'services'],
        ['label' => 'Implementation', 'route' => 'implementation'],
        ['label' => 'Compliance', 'route' => 'compliance'],
        ['label' => 'Support', 'route' => 'support'],
        ['label' => 'Contact', 'route' => 'contact'],
    ];

    $pageTitle = trim($__env->yieldContent('title', 'Luminary | Medical Supply Intelligence'));
    $pageDescription = trim($__env->yieldContent('description', 'A secure medicine traceability platform for registration, licensing, UUID tracking, ownership transfer, recalls, and public verification.'));
    $canonicalUrl = url()->current();
    $socialImage = asset(trim($__env->yieldContent('og_image', 'images/luminary-og.png')));
    $structuredData = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'Organization',
                '@id' => route('home').'#organization',
                'name' => 'Luminary',
                'url' => route('home'),
                'logo' => asset('icons/icon-512.png'),
            ],
            [
                '@type' => 'WebSite',
                '@id' => route('home').'#website',
                'name' => 'Luminary',
                'url' => route('home'),
                'publisher' => ['@id' => route('home').'#organization'],
            ],
            [
                '@type' => 'SoftwareApplication',
                '@id' => route('home').'#software',
                'name' => 'Luminary',
                'applicationCategory' => 'HealthApplication',
                'operatingSystem' => 'Web',
                'url' => route('home'),
                'description' => 'Medical supply chain intelligence, traceability, and public verification platform.',
                'publisher' => ['@id' => route('home').'#organization'],
                'featureList' => [
                    'Medicine registration',
                    'License-controlled batch creation',
                    'UUID and QR verification',
                    'Supply-chain transfer tracking',
                    'Recall and suspicious report workflows',
                    'Public authenticity checks',
                    'Installable web app experience',
                ],
                'offers' => [
                    '@type' => 'Offer',
                    'price' => '0',
                    'priceCurrency' => 'USD',
                    'category' => 'Public verification access',
                ],
            ],
            [
                '@type' => 'WebPage',
                '@id' => $canonicalUrl.'#webpage',
                'name' => $pageTitle,
                'url' => $canonicalUrl,
                'description' => $pageDescription,
                'isPartOf' => ['@id' => route('home').'#website'],
                'about' => ['@id' => route('home').'#software'],
            ],
        ],
    ];
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $pageTitle }}</title>
        <meta name="description" content="{{ $pageDescription }}">
        <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
        <link rel="canonical" href="{{ $canonicalUrl }}">
        <link rel="sitemap" type="application/xml" href="{{ url('/sitemap.xml') }}">
        <link rel="alternate" type="text/markdown" title="LLM-readable site guide" href="{{ url('/llms.txt') }}">
        <link rel="alternate" type="text/markdown" title="Complete AI-readable site brief" href="{{ url('/llms-full.txt') }}">
        <link rel="alternate" type="text/plain" title="AI agent access policy" href="{{ url('/ai.txt') }}">
        <link rel="service-desc" type="application/yaml" title="OpenAPI contract" href="{{ url('/openapi.yaml') }}">
        <meta property="og:site_name" content="Luminary">
        <meta property="og:type" content="website">
        <meta property="og:title" content="{{ $pageTitle }}">
        <meta property="og:description" content="{{ $pageDescription }}">
        <meta property="og:url" content="{{ $canonicalUrl }}">
        <meta property="og:image" content="{{ $socialImage }}">
        <meta property="og:image:width" content="1200">
        <meta property="og:image:height" content="630">
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="{{ $pageTitle }}">
        <meta name="twitter:description" content="{{ $pageDescription }}">
        <meta name="twitter:image" content="{{ $socialImage }}">
        <meta name="theme-color" content="#09090b">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=bricolage-grotesque:400,500,600,700,800&display=swap" rel="stylesheet" />
        <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
        <link rel="apple-touch-icon" href="{{ asset('icons/icon-192.png') }}">
        <link rel="manifest" href="{{ asset('site.webmanifest') }}">

        <script type="application/ld+json">
            {!! json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
        </script>

        @vite(['resources/css/app.css', 'resources/js/public.js'])
    </head>
    <body class="bg-stone-50 font-public text-zinc-950 antialiased">
        <div x-data="{ open: false, ...window.luminaryInstallApp() }" x-init="initInstallApp()" class="min-h-screen">
            <header class="sticky top-0 z-40 border-b border-zinc-200 bg-stone-50/95 backdrop-blur">
                <nav class="mx-auto flex h-[72px] max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
                    <a href="{{ route('home') }}">
                        <x-brand-lockup />
                    </a>

                    <div class="hidden items-center gap-1 rounded-full border border-zinc-200 bg-white px-2 py-1 shadow-sm xl:flex">
                        @foreach ($navItems as $item)
                            <a href="{{ route($item['route']) }}" @class([
                                'rounded-full px-3 py-2 text-xs font-bold transition 2xl:px-4 2xl:text-sm',
                                'bg-zinc-950 text-white shadow-sm' => request()->routeIs($item['route']),
                                'text-zinc-600 hover:bg-stone-100 hover:text-zinc-950' => ! request()->routeIs($item['route']),
                            ])>{{ $item['label'] }}</a>
                        @endforeach
                    </div>

                    <div class="hidden items-center gap-3 xl:flex">
                        <a href="{{ route('verify.index') }}" class="rounded-md border border-cyan-300 bg-cyan-50 px-4 py-2 text-sm font-bold text-zinc-950 shadow-sm hover:bg-cyan-100">Verify Medicine</a>
                        {{-- <button type="button" x-show="! installedApp" x-on:click="installApp()" x-text="installMessage" class="rounded-md border border-amber-300 bg-amber-50 px-4 py-2 text-sm font-bold text-zinc-950 shadow-sm hover:bg-amber-100">Install App</button> --}}
                        @auth
                            <a href="{{ route('dashboard') }}" class="rounded-md bg-zinc-950 px-4 py-2 text-sm font-bold text-white shadow-sm hover:bg-zinc-800">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="rounded-md bg-zinc-950 px-4 py-2 text-sm font-bold text-white shadow-sm hover:bg-zinc-800">Staff Login</a>
                        @endauth
                    </div>

                    <button type="button" x-on:click="open = ! open" class="inline-flex h-11 w-11 items-center justify-center rounded-md border border-zinc-300 bg-white text-zinc-800 shadow-sm xl:hidden">
                        <span class="sr-only">Open menu</span>
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path x-show="! open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7h16M4 12h16M4 17h16" />
                            <path x-cloak x-show="open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </nav>

                <div x-cloak x-show="open" x-transition class="border-t border-zinc-200 bg-stone-50 xl:hidden">
                    <div class="mx-auto grid max-w-7xl gap-1 px-4 py-4 sm:px-6">
                        @foreach ([...$navItems, ['label' => 'How It Works', 'route' => 'how-it-works'], ['label' => 'API Integrations', 'route' => 'api-integrations'], ['label' => 'Data Retention', 'route' => 'data-retention'], ['label' => 'Status', 'route' => 'status'], ['label' => 'FAQ', 'route' => 'faq']] as $item)
                            <a href="{{ route($item['route']) }}" class="rounded-md px-3 py-2 text-sm font-bold text-zinc-700 hover:bg-white hover:text-zinc-950">{{ $item['label'] }}</a>
                        @endforeach
                        <div class="mt-3 grid gap-2 sm:grid-cols-2">
                            <a href="{{ route('verify.index') }}" class="rounded-md border border-cyan-300 bg-cyan-50 px-4 py-2 text-center text-sm font-bold text-zinc-950">Verify Medicine</a>
                            <button type="button" x-show="! installedApp" x-on:click="installApp()" x-text="installMessage" class="rounded-md border border-amber-300 bg-amber-50 px-4 py-2 text-center text-sm font-bold text-zinc-950">Install App</button>
                            @auth
                                <a href="{{ route('dashboard') }}" class="rounded-md bg-zinc-950 px-4 py-2 text-center text-sm font-bold text-white">Dashboard</a>
                            @else
                                <a href="{{ route('login') }}" class="rounded-md bg-zinc-950 px-4 py-2 text-center text-sm font-bold text-white">Staff Login</a>
                            @endauth
                        </div>
                    </div>
                </div>
            </header>

            <main>
                @yield('content')
            </main>

            <footer class="border-t border-zinc-800 bg-zinc-950 text-white">
                <div class="mx-auto grid max-w-7xl gap-10 px-4 py-14 sm:px-6 lg:grid-cols-[1.35fr_1fr_1fr_1fr_1fr] lg:px-8">
                    <div>
                        <x-brand-lockup variant="dark" tagline="Medical Supply Intelligence" />
                        <p class="mt-5 max-w-md text-sm leading-6 text-zinc-300">Production-grade medicine traceability for regulatory programs, private supply networks, national rollouts, and public authenticity checks.</p>
                        <button type="button" x-show="! installedApp" x-on:click="installApp()" class="mt-5 inline-flex rounded-md bg-amber-300 px-4 py-2 text-sm font-extrabold text-zinc-950 hover:bg-amber-200">
                            <span x-text="installMessage">Install App</span>
                        </button>
                        <div class="mt-6 flex flex-wrap gap-2">
                            <span class="rounded-full border border-cyan-400/40 px-3 py-1 text-xs font-bold text-cyan-200">UUID tracking</span>
                            <span class="rounded-full border border-amber-300/40 px-3 py-1 text-xs font-bold text-amber-200">License control</span>
                            <span class="rounded-full border border-rose-400/40 px-3 py-1 text-xs font-bold text-rose-200">Recall ready</span>
                        </div>
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-cyan-200">Platform</h2>
                        <div class="mt-4 grid gap-3 text-sm text-zinc-300">
                            <a href="{{ route('services') }}" class="hover:text-white">Services</a>
                            <a href="{{ route('how-it-works') }}" class="hover:text-white">How It Works</a>
                            <a href="{{ route('security') }}" class="hover:text-white">Security</a>
                            <a href="{{ route('verify.index') }}" class="hover:text-white">Public Verification</a>
                        </div>
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-cyan-200">Trust</h2>
                        <div class="mt-4 grid gap-3 text-sm text-zinc-300">
                            <a href="{{ route('implementation') }}" class="hover:text-white">Implementation</a>
                            <a href="{{ route('api-integrations') }}" class="hover:text-white">API Integrations</a>
                            <a href="{{ route('compliance') }}" class="hover:text-white">Compliance</a>
                            <a href="{{ route('data-retention') }}" class="hover:text-white">Data Retention</a>
                        </div>
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-amber-200">Company</h2>
                        <div class="mt-4 grid gap-3 text-sm text-zinc-300">
                            <a href="{{ route('about') }}" class="hover:text-white">About</a>
                            <a href="{{ route('contact') }}" class="hover:text-white">Contact</a>
                            <a href="{{ route('support') }}" class="hover:text-white">Support</a>
                            <a href="{{ route('status') }}" class="hover:text-white">Status</a>
                            <a href="{{ route('faq') }}" class="hover:text-white">FAQ</a>
                        </div>
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-rose-200">Legal</h2>
                        <div class="mt-4 grid gap-3 text-sm text-zinc-300">
                            <a href="{{ route('privacy') }}" class="hover:text-white">Privacy Policy</a>
                            <a href="{{ route('terms') }}" class="hover:text-white">Terms of Use</a>
                        </div>
                    </div>
                </div>
                <div class="border-t border-zinc-800 px-4 py-6 text-center text-xs text-zinc-500">
                    &copy; {{ now()->year }} Luminary. Built for accountable healthcare operations.
                </div>
            </footer>
        </div>
    </body>
</html>
