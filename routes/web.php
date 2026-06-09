<?php

use App\Http\Controllers\AuditExportController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StatusController;
use App\Http\Controllers\TwoFactorController;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Route;
use Illuminate\View\Middleware\ShareErrorsFromSession;

$statelessDiscoveryMiddleware = [
    EncryptCookies::class,
    AddQueuedCookiesToResponse::class,
    StartSession::class,
    ShareErrorsFromSession::class,
    VerifyCsrfToken::class,
];

Route::get('/robots.txt', fn () => response(file_get_contents(public_path('robots.txt')), 200, ['Content-Type' => 'text/plain', 'Cache-Control' => 'public, max-age=3600']))
    ->withoutMiddleware($statelessDiscoveryMiddleware);
Route::get('/sitemap.xml', fn () => response(file_get_contents(public_path('sitemap.xml')), 200, ['Content-Type' => 'application/xml', 'Cache-Control' => 'public, max-age=3600']))
    ->withoutMiddleware($statelessDiscoveryMiddleware);
Route::get('/llms.txt', fn () => response(file_get_contents(public_path('llms.txt')), 200, ['Content-Type' => 'text/markdown; charset=UTF-8', 'Cache-Control' => 'public, max-age=3600']))
    ->withoutMiddleware($statelessDiscoveryMiddleware);
Route::get('/llms-full.txt', fn () => response(file_get_contents(public_path('llms-full.txt')), 200, ['Content-Type' => 'text/markdown; charset=UTF-8', 'Cache-Control' => 'public, max-age=3600']))
    ->withoutMiddleware($statelessDiscoveryMiddleware);
Route::get('/ai.txt', fn () => response(file_get_contents(public_path('ai.txt')), 200, ['Content-Type' => 'text/plain; charset=UTF-8', 'Cache-Control' => 'public, max-age=3600']))
    ->withoutMiddleware($statelessDiscoveryMiddleware);
Route::get('/openapi.yaml', fn () => response(file_get_contents(public_path('openapi.yaml')), 200, ['Content-Type' => 'application/yaml; charset=UTF-8', 'Cache-Control' => 'public, max-age=3600']))
    ->withoutMiddleware($statelessDiscoveryMiddleware);
Route::get('/site.webmanifest', fn () => response(file_get_contents(public_path('site.webmanifest')), 200, ['Content-Type' => 'application/manifest+json', 'Cache-Control' => 'public, max-age=3600']))
    ->withoutMiddleware($statelessDiscoveryMiddleware);
Route::get('/sw.js', fn () => response(file_get_contents(public_path('sw.js')), 200, ['Content-Type' => 'text/javascript', 'Cache-Control' => 'no-cache']))
    ->withoutMiddleware($statelessDiscoveryMiddleware);

Route::view('/', 'pages.public.home')->name('home');
Route::view('/about', 'pages.public.about')->name('about');
Route::view('/services', 'pages.public.services')->name('services');
Route::redirect('/service', '/services');
Route::view('/how-it-works', 'pages.public.how-it-works')->name('how-it-works');
Route::redirect('/how-to', '/how-it-works');
Route::redirect('/about-us', '/about');
Route::redirect('/contact-us', '/contact');
Route::view('/implementation', 'pages.public.implementation')->name('implementation');
Route::view('/api-integrations', 'pages.public.api-integrations')->name('api-integrations');
Route::redirect('/integrations', '/api-integrations');
Route::view('/compliance', 'pages.public.compliance')->name('compliance');
Route::view('/data-retention', 'pages.public.data-retention')->name('data-retention');
Route::view('/support', 'pages.public.support')->name('support');
Route::get('/status', StatusController::class)->name('status');
Route::get('/status.json', [StatusController::class, 'json'])->name('status.json');
Route::view('/security', 'pages.public.security')->name('security');
Route::view('/faq', 'pages.public.faq')->name('faq');
Route::view('/privacy', 'pages.public.privacy')->name('privacy');
Route::view('/terms', 'pages.public.terms')->name('terms');
Route::get('/contact', [ContactController::class, 'create'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:contact-form')->name('contact.store');

Route::view('/verify', 'pages.public.verify')->middleware('throttle:public-verification')->name('verify.index');
Route::get('/verify/{uuid}', fn (string $uuid) => view('pages.public.verify', ['uuid' => $uuid]))->middleware('throttle:public-verification')->name('verify.show');

Route::get('/dashboard', function () {
    $user = auth()->user();

    return match (true) {
        $user->hasRole('super-admin') => redirect()->route('super-admin.dashboard'),
        $user->hasRole('regulator') => redirect()->route('regulator.dashboard'),
        $user->hasRole('manufacturer') => redirect()->route('manufacturer.dashboard'),
        $user->hasRole('pharmacy') => redirect()->route('pharmacy.dashboard'),
        default => view('dashboard'),
    };
})->middleware(['auth', 'verified', 'two_factor.verified'])->name('dashboard');

Route::middleware(['auth', 'two_factor.verified'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/profile/two-factor', [TwoFactorController::class, 'setup'])->name('profile.two-factor.setup');
    Route::post('/profile/two-factor', [TwoFactorController::class, 'enable'])->name('profile.two-factor.enable');
    Route::delete('/profile/two-factor', [TwoFactorController::class, 'disable'])->name('profile.two-factor.disable');
});

Route::middleware(['auth', 'verified', 'two_factor.verified', 'role:super-admin'])
    ->prefix('super-admin')
    ->name('super-admin.')
    ->group(function () {
        Route::view('/', 'pages.super-admin.dashboard')->name('dashboard');
        Route::view('/staff', 'pages.super-admin.staff')->name('staff');
    });

Route::middleware(['auth', 'verified', 'two_factor.verified', 'role:super-admin|regulator'])
    ->prefix('regulator')
    ->name('regulator.')
    ->group(function () {
        Route::view('/', 'pages.regulator.dashboard')->name('dashboard');
        Route::view('/drug-types', 'pages.regulator.drug-types')->name('drug-types');
        Route::view('/organizations', 'pages.regulator.organizations')->name('organizations');
        Route::view('/licenses', 'pages.regulator.licenses')->name('licenses');
        Route::view('/units', 'pages.regulator.units')->name('units');
        Route::view('/transfers', 'pages.regulator.transfers')->name('transfers');
        Route::view('/audit', 'pages.regulator.audit')->name('audit');
        Route::get('/audit/export/activity', [AuditExportController::class, 'activity'])->name('audit.export.activity');
        Route::get('/audit/export/verification', [AuditExportController::class, 'verification'])->name('audit.export.verification');
    });

Route::middleware(['auth', 'verified', 'two_factor.verified', 'role:manufacturer'])
    ->prefix('manufacturer')
    ->name('manufacturer.')
    ->group(function () {
        Route::view('/', 'pages.manufacturer.dashboard')->name('dashboard');
        Route::view('/batches', 'pages.manufacturer.batches')->name('batches');
        Route::view('/units', 'pages.manufacturer.units')->name('units');
        Route::view('/transfers', 'pages.manufacturer.transfers')->name('transfers');
    });

Route::middleware(['auth', 'verified', 'two_factor.verified', 'role:pharmacy'])
    ->prefix('pharmacy')
    ->name('pharmacy.')
    ->group(function () {
        Route::view('/', 'pages.pharmacy.dashboard')->name('dashboard');
        Route::view('/incoming', 'pages.pharmacy.incoming')->name('incoming');
        Route::view('/stock', 'pages.pharmacy.stock')->name('stock');
    });

require __DIR__.'/auth.php';
