<x-app-layout>
    <x-slot name="header">
        <h2>Two-Factor Setup</h2>
    </x-slot>

    <div class="app-page">
        <div class="app-container">
            <section class="grid gap-5 lg:grid-cols-[0.75fr_1.25fr]">
                <div class="app-surface p-5 sm:p-8">
                    <div class="h-1 w-16 bg-amber-300"></div>
                    <h1 class="mt-5 text-2xl font-extrabold text-zinc-950">Connect an authenticator app.</h1>
                    <p class="mt-3 text-sm leading-7 text-zinc-600">Scan the QR code with your authenticator app, then enter the current six-digit code to enable two-factor authentication for this staff account.</p>

                    <div class="mt-6 inline-block border border-zinc-200 bg-white p-4">
                        {!! $qrCode !!}
                    </div>

                    <div class="mt-5 border border-zinc-200 bg-stone-50 p-4">
                        <div class="text-xs font-extrabold uppercase tracking-[0.14em] text-zinc-500">Manual setup key</div>
                        <div class="mt-2 break-all font-mono text-sm font-bold text-zinc-950">{{ $secret }}</div>
                    </div>
                </div>

                <form method="POST" action="{{ route('profile.two-factor.enable') }}" class="app-surface p-5 sm:p-8">
                    @csrf

                    <h2 class="text-xl font-extrabold text-zinc-950">Verify setup</h2>
                    <p class="mt-2 text-sm leading-7 text-zinc-600">Two-factor authentication is not enabled until this code is accepted.</p>

                    <div class="mt-6">
                        <x-input-label for="code" :value="__('Six-digit code')" />
                        <x-text-input id="code" name="code" class="mt-1 block w-full text-center font-mono text-lg tracking-[0.25em]" inputmode="numeric" autocomplete="one-time-code" autofocus required />
                        <x-input-error :messages="$errors->get('code')" class="mt-2" />
                    </div>

                    <div class="mt-6 flex flex-col gap-3 sm:flex-row">
                        <x-primary-button>{{ __('Enable 2FA') }}</x-primary-button>
                        <a href="{{ route('profile.edit') }}" class="app-secondary-button">Cancel</a>
                    </div>
                </form>
            </section>
        </div>
    </div>
</x-app-layout>
