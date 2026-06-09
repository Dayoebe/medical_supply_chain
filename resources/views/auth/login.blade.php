<x-guest-layout>
    <div class="h-1 w-16 bg-cyan-300"></div>
    <div class="mt-5">
        <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-rose-600">Staff sign in</p>
        <h1 class="mt-3 text-3xl font-extrabold leading-tight tracking-tight text-zinc-950">Access Luminary.</h1>
        <p class="mt-3 text-sm leading-6 text-zinc-600">Use your assigned staff account to enter the correct operations workspace.</p>
    </div>

    <x-auth-session-status class="mt-5 border border-cyan-200 bg-cyan-50 px-4 py-3 text-sm font-bold text-cyan-800" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-5">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email address')" />
            <x-text-input id="email" class="mt-1 block w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="staff@example.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div x-data="{ showPassword: false }">
            <div class="flex items-center justify-between gap-3">
                <x-input-label for="password" :value="__('Password')" />
                @if (Route::has('password.request'))
                    <a class="text-xs font-extrabold text-zinc-500 hover:text-zinc-950" href="{{ route('password.request') }}">
                        {{ __('Reset') }}
                    </a>
                @endif
            </div>

            <div class="relative mt-1">
                <input id="password" class="block min-h-11 w-full rounded-md border-zinc-300 bg-white pr-12 text-base shadow-sm focus:border-cyan-500 focus:ring-cyan-500 sm:text-sm" x-bind:type="showPassword ? 'text' : 'password'" name="password" required autocomplete="current-password" placeholder="Enter password">
                <button type="button" x-on:click="showPassword = ! showPassword" class="absolute inset-y-0 right-0 flex w-12 items-center justify-center text-zinc-500 hover:text-zinc-950" x-bind:aria-label="showPassword ? 'Hide password' : 'Show password'">
                    <svg x-show="! showPassword" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.25 12S5.75 5.25 12 5.25 21.75 12 21.75 12 18.25 18.75 12 18.75 2.25 12 2.25 12Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15.25A3.25 3.25 0 1 0 12 8.75a3.25 3.25 0 0 0 0 6.5Z" />
                    </svg>
                    <svg x-cloak x-show="showPassword" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3l18 18" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.58 10.58A2 2 0 0 0 13.42 13.42" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.88 5.55A8.77 8.77 0 0 1 12 5.25C18.25 5.25 21.75 12 21.75 12a18.7 18.7 0 0 1-2.13 3.04" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6.61 6.61C3.87 8.42 2.25 12 2.25 12S5.75 18.75 12 18.75a8.78 8.78 0 0 0 4.04-.98" />
                    </svg>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <label for="remember_me" class="flex items-center gap-3 border border-zinc-200 bg-stone-50 px-3 py-3">
            <input id="remember_me" type="checkbox" class="rounded border-zinc-300 text-cyan-600 shadow-sm focus:ring-cyan-500" name="remember">
            <span class="text-sm font-bold text-zinc-700">{{ __('Keep me signed in') }}</span>
        </label>

        <x-primary-button class="w-full justify-center py-3">
            {{ __('Log in') }}
        </x-primary-button>

        <div class="grid grid-cols-3 gap-2">
            <div class="h-2 bg-cyan-300"></div>
            <div class="h-2 bg-amber-300"></div>
            <div class="h-2 bg-rose-500"></div>
        </div>
    </form>
</x-guest-layout>
