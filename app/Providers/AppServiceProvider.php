<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        RateLimiter::for('contact-form', fn (Request $request) => Limit::perMinute(3)->by('contact:'.$request->ip()));

        RateLimiter::for('public-verification', fn (Request $request) => Limit::perMinute(60)->by('public-verification:'.$request->ip()));

        RateLimiter::for('api-integration', fn (Request $request) => Limit::perMinute(120)->by(
            'api-integration:'.($request->user()?->id ?: $request->ip())
        ));
    }
}
