<?php

namespace Tests\Feature;

use App\Mail\ContactMessageSubmitted;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_render(): void
    {
        $pages = [
            route('home') => 'Medical supply chain intelligence',
            route('about') => 'A production system for accountable medicine movement.',
            route('services') => 'Traceability services for the full medicine lifecycle.',
            route('how-it-works') => 'From license approval to public verification.',
            route('implementation') => 'A rollout model for regulated supply-chain programs.',
            route('api-integrations') => 'Connect traceability records to the systems already running the supply chain.',
            route('compliance') => 'Compliance evidence for accountable medicine movement.',
            route('data-retention') => 'Retention rules should protect both compliance evidence and privacy.',
            route('security') => 'Designed for controlled healthcare operations.',
            route('support') => 'Support built around operational continuity.',
            route('status') => 'Live operational readiness for Luminary services.',
            route('faq') => 'Common questions',
            route('privacy') => 'Privacy Policy',
            route('terms') => 'Terms of Use',
            route('contact') => 'Plan a production rollout.',
            route('verify.index') => 'Verify Medicine',
        ];

        foreach ($pages as $url => $expectedText) {
            $this->get($url)
                ->assertOk()
                ->assertSee($expectedText);
        }
    }

    public function test_contact_form_stores_message(): void
    {
        Mail::fake();

        $this->post(route('contact.store'), [
            'name' => 'Maya Chen',
            'organization' => 'Regional Medicines Program',
            'email' => 'maya.chen@example.com',
            'phone' => '+442071234567',
            'role' => 'Regulator',
            'subject' => 'Production rollout planning',
            'message' => 'We need implementation support for onboarding manufacturers and pharmacies in a controlled medicine verification rollout.',
        ])->assertRedirect(route('contact'));

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Maya Chen',
            'organization' => 'Regional Medicines Program',
            'email' => 'maya.chen@example.com',
            'status' => 'new',
        ]);

        Mail::assertSent(ContactMessageSubmitted::class, function (ContactMessageSubmitted $mail): bool {
            return $mail->hasTo('oyetoke.ebenezer@gmail.com')
                && $mail->contactMessage->email === 'maya.chen@example.com'
                && $mail->contactMessage->subject === 'Production rollout planning';
        });
    }

    public function test_authenticated_users_see_dashboard_link_on_public_pages(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('home'))
            ->assertOk()
            ->assertSee('Dashboard')
            ->assertDontSee('Staff Login');
    }

    public function test_contact_honeypot_discards_bot_submission(): void
    {
        Mail::fake();

        $this->post(route('contact.store'), [
            'name' => 'Automated Submitter',
            'organization' => 'Spam Network',
            'email' => 'bot@example.com',
            'subject' => 'Automated message',
            'message' => 'This automated submission should be discarded by the hidden honeypot field.',
            'website' => 'https://spam.example.com',
        ])->assertRedirect(route('contact'));

        $this->assertDatabaseMissing('contact_messages', [
            'email' => 'bot@example.com',
        ]);

        Mail::assertNothingSent();
    }

    public function test_public_seo_assets_render(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('property="og:title"', false)
            ->assertSee('name="twitter:card"', false)
            ->assertSee('application/ld+json', false)
            ->assertSee('LLM-readable site guide')
            ->assertSee('OpenAPI contract')
            ->assertSee('Install from the website')
            ->assertSee('regulator-dashboard-mockup.svg')
            ->assertSee('pharmacy-scan-flow.svg')
            ->assertSee('supply-chain-movement-map.svg');

        $this->get('/robots.txt')
            ->assertOk()
            ->assertSee('Sitemap: https://luminary.health/sitemap.xml');

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertSee('<loc>https://luminary.health/verify</loc>', false)
            ->assertSee('<loc>https://luminary.health/implementation</loc>', false)
            ->assertSee('<loc>https://luminary.health/compliance</loc>', false)
            ->assertSee('<loc>https://luminary.health/openapi.yaml</loc>', false);

        $this->get('/llms.txt')
            ->assertOk()
            ->assertSee('Luminary')
            ->assertSee('Primary Pages')
            ->assertSee('Data Retention');

        $this->get('/llms-full.txt')
            ->assertOk()
            ->assertSee('Public Verification')
            ->assertSee('Private Areas Not For Indexing')
            ->assertSee('https://luminary.health/api-integrations');

        $this->get('/ai.txt')
            ->assertOk()
            ->assertSee('Preferred source order')
            ->assertSee('/openapi.yaml')
            ->assertSee('/support');

        $this->get('/site.webmanifest')
            ->assertOk()
            ->assertSee('"display": "standalone"', false)
            ->assertSee('/icons/icon-512.png');

        $this->get('/sw.js')
            ->assertOk()
            ->assertSee('luminary-static-v1');
    }

    public function test_security_headers_are_applied_to_web_pages(): void
    {
        $this->get(route('home'))
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeader('Cross-Origin-Opener-Policy', 'same-origin-allow-popups')
            ->assertHeader('Permissions-Policy', 'camera=(self), geolocation=(), microphone=(), payment=(), usb=()');
    }
}
