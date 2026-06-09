<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\TwoFactorAuthenticator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TwoFactorAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_can_enable_two_factor_authentication(): void
    {
        $user = User::factory()->create();
        $twoFactor = app(TwoFactorAuthenticator::class);
        $secret = $twoFactor->generateSecret();

        $this->actingAs($user)
            ->get(route('profile.two-factor.setup'))
            ->assertOk()
            ->assertSee('Manual setup key');

        $this->actingAs($user)
            ->withSession(['two_factor.setup_secret' => $secret])
            ->post(route('profile.two-factor.enable'), [
                'code' => $twoFactor->currentCode($secret),
            ])
            ->assertRedirect(route('profile.edit'));

        $user->refresh();

        $this->assertTrue($user->hasTwoFactorEnabled());
        $this->assertNotEmpty($user->two_factor_recovery_codes);
        $this->assertIsArray(session('two_factor_recovery_codes'));
    }

    public function test_enabled_two_factor_account_must_pass_challenge_after_login(): void
    {
        $user = User::factory()->create();
        $twoFactor = app(TwoFactorAuthenticator::class);
        $secret = $twoFactor->generateSecret();

        $user->forceFill([
            'two_factor_secret' => $secret,
            'two_factor_recovery_codes' => $twoFactor->hashRecoveryCodes(['ABCDE-FGHIJ']),
            'two_factor_confirmed_at' => now(),
        ])->save();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('two-factor.challenge'));

        $this->get(route('dashboard'))
            ->assertRedirect(route('two-factor.challenge'));

        $this->post(route('two-factor.confirm'), [
            'code' => $twoFactor->currentCode($secret),
        ])->assertRedirect(route('dashboard', absolute: false));

        $this->assertSame($user->id, session('auth.2fa.passed'));
    }
}
