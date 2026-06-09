@props([
    'title' => 'Nothing to show',
    'body' => 'Records will appear here when there is activity.',
])

<div {{ $attributes->merge(['class' => 'app-empty-state']) }}>
    <div class="app-empty-icon">
        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <path d="M7 7h10M7 12h10M9 17h6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            <rect x="4" y="3" width="16" height="18" rx="2" stroke="currentColor" stroke-width="2"/>
        </svg>
    </div>
    <div class="app-empty-title">{{ $title }}</div>
    <p class="app-empty-copy">{{ $body }}</p>
</div>
