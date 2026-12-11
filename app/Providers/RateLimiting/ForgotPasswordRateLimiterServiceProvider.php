<?php

namespace App\Providers\RateLimiting;

use Illuminate\Http\Request;
use Illuminate\Support\ServiceProvider;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\RateLimiter;
use App\Providers\RateLimiting\Concerns\NormalizesEmail;

class ForgotPasswordRateLimiterServiceProvider extends ServiceProvider
{
    use NormalizesEmail;

    /**
     * Bootstrap the forgot-password rate limiter.
     */
    public function boot(): void
    {
        RateLimiter::for('forgot-password', function (Request $request) {
            $email = $this->normalizedEmail($request);

            return [
                Limit::perMinute(3)->by($email . '|' . $request->ip()),
                Limit::perMinute(10)->by($request->ip()),
            ];
        });
    }
}
