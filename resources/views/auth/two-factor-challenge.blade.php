<x-guest-layout>
    <div class="h-1 w-16 bg-amber-300"></div>
    <div class="mt-5">
        <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-cyan-700">Two-factor verification</p>
        <h1 class="mt-3 text-3xl font-extrabold leading-tight tracking-tight text-zinc-950">Confirm staff access.</h1>
        <p class="mt-3 text-sm leading-6 text-zinc-600">Enter a six-digit authenticator code or one recovery code to continue into the operations workspace.</p>
    </div>

    <form method="POST" action="{{ route('two-factor.confirm') }}" class="mt-6 space-y-5">
        @csrf

        <div>
            <x-input-label for="code" :value="__('Authenticator or recovery code')" />
            <x-text-input id="code" class="mt-1 block w-full text-center font-mono text-lg tracking-[0.25em]" type="text" name="code" required autofocus inputmode="numeric" autocomplete="one-time-code" />
            <x-input-error :messages="$errors->get('code')" class="mt-2" />
        </div>

        <x-primary-button class="w-full justify-center py-3">
            {{ __('Verify and continue') }}
        </x-primary-button>
    </form>
</x-guest-layout>
