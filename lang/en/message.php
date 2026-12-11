<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Message Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines contain user-facing messages grouped by menu,
    | page, and purpose.
    |
    */

    // A
    'auth' => [
        // F
        'forgot_password' => [
            // S
            'sent'     => 'If an account matches that email address, a reset link has been sent.',
            'subtitle' => 'Enter your email address and we will send you a link to reset it.',

            // T
            'title' => 'Forgot your password?',
        ],

        // L
        'layout' => [
            // D
            'description' => 'A secure workspace for tracking performance metrics and making confident decisions.',

            // F
            'features' => [
                // L
                'language' => [
                    // D
                    'description' => 'Switch between English and Bahasa Indonesia without losing your place.',

                    // T
                    'title' => 'Bilingual by design',
                ],

                // S
                'secure' => [
                    // D
                    'description' => 'Rate limits, account lockouts, and short-lived reset links protect every account.',

                    // T
                    'title' => 'Security first',
                ],

                // T
                'theme' => [
                    // D
                    'description' => 'Follow your system theme or choose light and dark modes manually.',

                    // T
                    'title' => 'Comfortable in any light',
                ],
            ],

            // T
            'tagline' => 'Measure what matters. Improve what you can.',
        ],
        'login' => [
            // F
            'failed' => 'These credentials do not match our records.',

            // S
            'subtitle' => 'Enter your email and password to access your account.',
            'success'  => 'You have been signed in successfully.',

            // T
            'title' => 'Welcome back',
        ],
        'logout' => [
            // S
            'success' => 'You have been signed out.',
        ],

        // M
        'mail' => [
            // R
            'reset_password' => [
                // A
                'action' => 'Reset password',

                // E
                'expiry' => 'This link will expire in :minutes minutes.',

                // F
                'fallback' => 'If the button does not work, copy and paste this URL into your browser:',

                // G
                'greeting' => 'Hello :name,',

                // I
                'ignore' => 'If you did not request a password reset, no further action is required.',
                'intro'  => 'We received a request to reset the password for your :app account.',

                // S
                'subject' => 'Reset your :app password',
            ],
        ],

        // R
        'rate_limited'   => 'Too many attempts. Please try again in :seconds seconds.',
        'reset_password' => [
            // E
            'expired' => 'This password reset link has expired. Request a new one to continue.',

            // I
            'invalid_token' => 'This password reset link is invalid or has expired.',

            // S
            'subtitle' => 'Your reset link is only valid for a short time.',
            'success'  => 'Your password has been reset. Sign in with your new password.',

            // T
            'title' => 'Choose a new password',
        ],
    ],

    // C
    'common' => [
        // L
        'language_updated' => 'Language updated.',

        // U
        'unexpected_error' => 'Something went wrong. Please try again.',

        // V
        'validation_error' => 'Please review the highlighted fields and try again.',
    ],

    // D
    'dashboard' => [
        // C
        'cards' => [
            // A
            'account' => [
                // D
                'description' => 'Your account is active and ready to use.',

                // T
                'title' => 'Account',
            ],

            // L
            'language' => [
                // D
                'description' => 'Switch between English and Bahasa Indonesia at any time.',

                // T
                'title' => 'Language',
            ],

            // S
            'security' => [
                // D
                'description' => 'Your session is protected with a secure, verified login.',

                // T
                'title' => 'Security',
            ],
        ],

        // S
        'subtitle' => 'Welcome back, :name.',

        // T
        'title' => 'Dashboard',
    ],
];
