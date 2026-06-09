<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\TwoFactorAuthenticator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TwoFactorChallengeController extends Controller
{
    public function create(Request $request): View|RedirectResponse
    {
        if (! $request->user()?->hasTwoFactorEnabled()) {
            return redirect()->intended(route('dashboard', absolute: false));
        }

        if ((int) $request->session()->get('auth.2fa.passed') === $request->user()->id) {
            return redirect()->intended(route('dashboard', absolute: false));
        }

        return view('auth.two-factor-challenge');
    }

    public function store(Request $request, TwoFactorAuthenticator $twoFactor): RedirectResponse
    {
        $request->validate([
            'code' => ['required', 'string', 'max:32'],
        ]);

        $key = $this->throttleKey($request);

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);

            throw ValidationException::withMessages([
                'code' => "Too many verification attempts. Try again in {$seconds} seconds.",
            ]);
        }

        if (! $twoFactor->verifyUserCode($request->user(), $request->string('code')->toString())) {
            RateLimiter::hit($key, 300);

            throw ValidationException::withMessages([
                'code' => 'The verification code is invalid.',
            ]);
        }

        RateLimiter::clear($key);
        $request->session()->put('auth.2fa.passed', $request->user()->id);
        $request->session()->forget('auth.2fa.pending');

        return redirect()->intended(route('dashboard', absolute: false));
    }

    private function throttleKey(Request $request): string
    {
        return 'two-factor-challenge:'.Str::lower($request->user()->email).'|'.$request->ip();
    }
}
