@props([
    'variant' => 'light',
    'tagline' => 'Medical Supply Intelligence',
])

@php
    $primary = $variant === 'dark' ? 'text-white' : 'text-zinc-950';
    $secondary = $variant === 'dark' ? 'text-zinc-400' : 'text-zinc-500';
@endphp

<span {{ $attributes->merge(['class' => 'flex min-w-0 items-center gap-3']) }}>
    <x-brand-mark :variant="$variant" class="shrink-0" />
    <span class="min-w-0">
        <span class="block truncate text-base font-extrabold tracking-tight {{ $primary }}">Luminary</span>
        <span class="hidden text-xs font-bold uppercase tracking-[0.2em] {{ $secondary }} sm:block">{{ $tagline }}</span>
    </span>
</span>
