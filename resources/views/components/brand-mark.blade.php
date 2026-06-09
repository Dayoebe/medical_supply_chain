@props([
    'variant' => 'light',
])

@php
    $ink = $variant === 'dark' ? '#ffffff' : '#09090b';
@endphp

<svg {{ $attributes->merge(['class' => 'h-11 w-11']) }} viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Luminary mark">
    <rect x="3" y="3" width="58" height="58" rx="10" fill="{{ $ink }}"/>
    <path d="M32 12L47 18V30.5C47 40.8 40.6 49.1 32 53C23.4 49.1 17 40.8 17 30.5V18L32 12Z" fill="#FAFAF9"/>
    <path d="M24 33.8C24 28.5 28.1 24.4 33.4 24.4H42" stroke="#06B6D4" stroke-width="4.4" stroke-linecap="round"/>
    <path d="M40 24.4L34.8 19.2" stroke="#FCD34D" stroke-width="4.4" stroke-linecap="round"/>
    <path d="M40 24.4L34.8 29.6" stroke="#F43F5E" stroke-width="4.4" stroke-linecap="round"/>
    <circle cx="24" cy="34" r="4.2" fill="#09090B"/>
</svg>
