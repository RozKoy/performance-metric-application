<?php

namespace App\Providers\RateLimiting\Concerns;

use Illuminate\Support\Str;
use Illuminate\Http\Request;

trait NormalizesEmail
{
    /**
     * Normalize the submitted email for use as a rate limiter key.
     */
    protected function normalizedEmail(Request $request): string
    {
        $email = $request->input('email');

        return is_string($email) ? Str::lower(trim($email)) : '';
    }
}
