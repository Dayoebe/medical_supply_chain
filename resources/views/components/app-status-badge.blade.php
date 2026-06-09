@props([
    'status' => 'unknown',
    'label' => null,
])

@php
    $value = strtolower(str_replace(['_', ' '], '-', (string) $status));
    $tone = match (true) {
        in_array($value, ['active', 'approved', 'accepted', 'received', 'genuine', 'created', 'prepared'], true) => 'app-badge-good',
        in_array($value, ['pending', 'in-transit', 'planned', 'open', 'processing'], true) => 'app-badge-warn',
        in_array($value, ['revoked', 'rejected', 'recalled', 'suspicious', 'expired', 'suspended', 'failed', 'risk'], true) => 'app-badge-danger',
        in_array($value, ['sold', 'dispensed', 'inactive', 'closed'], true) => 'app-badge-neutral',
        default => 'app-badge-info',
    };
@endphp

<span {{ $attributes->merge(['class' => "app-badge {$tone}"]) }}>
    <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
    {{ $label ?? ucwords(str_replace(['-', '_'], ' ', (string) $status)) }}
</span>
