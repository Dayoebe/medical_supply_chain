<?php

namespace App\Http\Controllers;

use App\Services\TwoFactorAuthenticator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class TwoFactorController extends Controller
{
    public function setup(Request $request, TwoFactorAuthenticator $twoFactor): View
    {
        $secret = $request->session()->get('two_factor.setup_secret')
            ?? $twoFactor->generateSecret();

        $request->session()->put('two_factor.setup_secret', $secret);

        $otpauthUri = $twoFactor->otpauthUri($request->user(), $secret);
        $qrCode = QrCode::format('svg')->size(190)->margin(1)->generate($otpauthUri);

        return view('profile.two-factor-setup', [
            'secret' => $secret,
            'otpauthUri' => $otpauthUri,
            'qrCode' => $qrCode,
        ]);
    }

    public function enable(Request $request, TwoFactorAuthenticator $twoFactor): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:12'],
        ]);

        $secret = $request->session()->get('two_factor.setup_secret');

        if (! $secret) {
            return redirect()->route('profile.two-factor.setup');
        }

        if (! $twoFactor->verifyCode($secret, $data['code'])) {
            throw ValidationException::withMessages([
                'code' => 'The verification code is invalid.',
            ]);
        }

        $recoveryCodes = $twoFactor->generateRecoveryCodes();

        $request->user()->forceFill([
            'two_factor_secret' => $secret,
            'two_factor_recovery_codes' => $twoFactor->hashRecoveryCodes($recoveryCodes),
            'two_factor_confirmed_at' => now(),
        ])->save();

        $request->session()->forget('two_factor.setup_secret');
        $request->session()->put('auth.2fa.passed', $request->user()->id);

        return redirect()
            ->route('profile.edit')
            ->with('status', 'two-factor-enabled')
            ->with('two_factor_recovery_codes', $recoveryCodes);
    }

    public function disable(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
        ]);

        $request->user()->forceFill([
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null,
            'two_factor_confirmed_at' => null,
        ])->save();

        $request->session()->forget(['auth.2fa.passed', 'auth.2fa.pending', 'two_factor.setup_secret']);

        return redirect()
            ->route('profile.edit')
            ->with('status', 'two-factor-disabled');
    }
}
