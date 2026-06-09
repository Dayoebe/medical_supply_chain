<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Verify Medicine | Luminary</title>
        <meta name="description" content="Scan or enter a medicine UUID to check authenticity, expiry, recall status, ownership state, and movement history.">
        <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1">
        <link rel="canonical" href="{{ url()->current() }}">
        <link rel="sitemap" type="application/xml" href="{{ url('/sitemap.xml') }}">
        <link rel="alternate" type="text/markdown" title="LLM-readable site guide" href="{{ url('/llms.txt') }}">
        <link rel="alternate" type="text/markdown" title="Complete AI-readable site brief" href="{{ url('/llms-full.txt') }}">
        <link rel="alternate" type="text/plain" title="AI agent access policy" href="{{ url('/ai.txt') }}">
        <meta property="og:site_name" content="Luminary">
        <meta property="og:type" content="website">
        <meta property="og:title" content="Verify Medicine | Luminary">
        <meta property="og:description" content="Scan or enter a medicine UUID to check authenticity, expiry, recall status, ownership state, and movement history.">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:image" content="{{ asset('images/luminary-og.png') }}">
        <meta property="og:image:width" content="1200">
        <meta property="og:image:height" content="630">
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="Verify Medicine | Luminary">
        <meta name="twitter:description" content="Scan or enter a medicine UUID to check authenticity, expiry, recall status, ownership state, and movement history.">
        <meta name="twitter:image" content="{{ asset('images/luminary-og.png') }}">
        <meta name="theme-color" content="#09090b">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=bricolage-grotesque:400,500,600,700,800&display=swap" rel="stylesheet" />
        <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
        <link rel="apple-touch-icon" href="{{ asset('icons/icon-192.png') }}">
        <link rel="manifest" href="{{ asset('site.webmanifest') }}">

        <script type="application/ld+json">
            {!! json_encode([
                '@context' => 'https://schema.org',
                '@type' => 'WebApplication',
                'name' => 'Luminary Medicine Verification',
                'applicationCategory' => 'HealthApplication',
                'operatingSystem' => 'Web',
                'url' => route('verify.index'),
                'description' => 'Public medicine authenticity verification using UUID and QR code lookup.',
                'publisher' => [
                    '@type' => 'Organization',
                    'name' => 'Luminary',
                    'url' => route('home'),
                ],
            ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
        </script>

        @livewireStyles
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-public antialiased">
        @isset($uuid)
            @livewire('public-verify', ['uuid' => $uuid])
        @else
            @livewire('public-verify')
        @endisset
        @livewireScripts
    </body>
</html>
