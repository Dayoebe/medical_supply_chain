<section>
    <header>
        <h2 class="text-lg font-extrabold text-zinc-950">
            {{ __('Two-Factor Authentication') }}
        </h2>

        <p class="mt-1 text-sm leading-6 text-zinc-600">
            {{ __('Protect staff access with a time-based authenticator code and recovery codes.') }}
        </p>
    </header>

    @if (session('two_factor_recovery_codes'))
        <div class="mt-5 border border-amber-200 bg-amber-50 p-4">
            <div class="text-sm font-extrabold text-zinc-950">Save these recovery codes now.</div>
            <p class="mt-1 text-xs font-semibold text-zinc-600">They will not be shown again. Each code can be used once if the authenticator device is unavailable.</p>
            <div class="mt-4 grid gap-2 sm:grid-cols-2">
                @foreach (session('two_factor_recovery_codes') as $code)
                    <code class="border border-amber-200 bg-white px-3 py-2 text-sm font-bold text-zinc-950">{{ $code }}</code>
                @endforeach
            </div>
        </div>
    @endif

    <div class="mt-6 border border-zinc-200 bg-stone-50 p-4">
        @if ($user->hasTwoFactorEnabled())
            <x-app-status-badge status="active" label="Enabled" />
            <p class="mt-3 text-sm leading-6 text-zinc-600">This account requires a second factor after password sign-in.</p>

            <form method="POST" action="{{ route('profile.two-factor.disable') }}" class="mt-5 space-y-4">
                @csrf
                @method('delete')

                <div>
                    <x-input-label for="disable_two_factor_password" :value="__('Current password')" />
                    <x-text-input id="disable_two_factor_password" name="current_password" type="password" class="mt-1 block w-full" autocomplete="current-password" />
                    <x-input-error :messages="$errors->get('current_password')" class="mt-2" />
                </div>

                <x-danger-button>{{ __('Disable 2FA') }}</x-danger-button>
            </form>
        @else
            <x-app-status-badge status="pending" label="Not enabled" />
            <p class="mt-3 text-sm leading-6 text-zinc-600">Set up two-factor authentication before production rollout or when assigning privileged staff accounts.</p>
            <a href="{{ route('profile.two-factor.setup') }}" class="app-primary-button mt-5">Set Up 2FA</a>
        @endif
    </div>
</section>
