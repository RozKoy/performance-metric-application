<?php

use App\Providers\AppServiceProvider;
use App\Providers\RateLimiting\LoginRateLimiterServiceProvider;
use App\Providers\RateLimiting\ResetPasswordRateLimiterServiceProvider;
use App\Providers\RateLimiting\ForgotPasswordRateLimiterServiceProvider;

return [
    AppServiceProvider::class,
    LoginRateLimiterServiceProvider::class,
    ResetPasswordRateLimiterServiceProvider::class,
    ForgotPasswordRateLimiterServiceProvider::class,
];
