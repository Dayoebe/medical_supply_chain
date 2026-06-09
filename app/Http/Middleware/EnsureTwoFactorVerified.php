<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTwoFactorVerified
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || ! $user->hasTwoFactorEnabled()) {
            return $next($request);
        }

        if ((int) $request->session()->get('auth.2fa.passed') === $user->id) {
            return $next($request);
        }

        if ($request->expectsJson()) {
            abort(423, 'Two-factor authentication required.');
        }

        $request->session()->put('auth.2fa.pending', $user->id);

        return redirect()->route('two-factor.challenge');
    }
}
