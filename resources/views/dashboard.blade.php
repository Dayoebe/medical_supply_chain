<x-app-layout>
    <x-slot name="header">
        <h2>{{ __('Dashboard') }}</h2>
    </x-slot>

    <div class="app-page">
        <div class="app-container">
            <div class="app-surface p-5 sm:p-6">
                <div class="h-1 w-16 bg-cyan-300"></div>
                <h3 class="mt-5 text-xl font-extrabold text-zinc-950">Workspace ready</h3>
                <p class="mt-2 text-sm leading-6 text-zinc-600">Your account is authenticated. Once a role is assigned, Luminary will route you into the correct regulator, manufacturer, or pharmacy workspace.</p>
            </div>
        </div>
    </div>
</x-app-layout>
