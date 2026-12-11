<?php

namespace App\Providers\RateLimiting;

use Illuminate\Http\Request;
use Illuminate\Support\ServiceProvider;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\RateLimiter;

class ResetPasswordRateLimiterServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the reset-password rate limiter.
     */
    public function boot(): void
    {
        RateLimiter::for('reset-password', function (Request $request) {
            return Limit::perMinute(5)->by($request->ip());
        });
    }
}
