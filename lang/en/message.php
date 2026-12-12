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
        // A
        'activation' => [
            // E
            'expired' => 'This activation link has expired. Ask an administrator to send a new one.',

            // I
            'invalid_token' => 'This activation link is invalid or has expired.',

            // S
            'subtitle' => 'Create a password to activate your account and sign in.',
            'success'  => 'Your account has been activated. Sign in with your new password.',

            // T
            'title' => 'Activate your account',
        ],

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
            'failed'   => 'These credentials do not match our records.',
            'inactive' => 'This account has not been activated yet. Use the activation link sent to your email.',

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
            // A
            'activation' => [
                // A
                'action' => 'Activate account',

                // E
                'expiry' => 'This link will expire in :minutes minutes.',

                // F
                'fallback' => 'If the button does not work, copy and paste this URL into your browser:',

                // G
                'greeting' => 'Hello :name,',

                // I
                'ignore' => 'If you were not expecting this invitation, no further action is required.',
                'intro'  => 'An account has been created for you on :app. Set your password to activate it.',

                // S
                'subject' => 'Activate your :app account',
            ],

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

        // P
        'pagination' => 'Showing :from to :to of :total results.',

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

    // M
    'management' => [
        // R
        'roles' => [
            // C
            'create' => [
                'subtitle' => 'Choose a name, description, and the permissions this role grants.',
                'title'    => 'Create role',
            ],

            // D
            'delete' => [
                'confirm'   => 'Delete the ":name" role? This action cannot be undone.',
                'in_use'    => 'This role is assigned to :count user(s). Remove it from those users before deleting it.',
                'protected' => 'This role is protected and cannot be deleted.',
                'success'   => 'Role deleted successfully.',
            ],

            // E
            'edit' => [
                'forbidden' => 'Only a super admin can edit this protected role.',
                'protected' => 'This role is protected. Its name and description can be changed, but its permissions are fixed.',
                'subtitle'  => 'Update the role name, description, and permissions.',
                'title'     => 'Edit role',
            ],

            // I
            'index' => [
                'description' => 'Define what each role can access and who can manage your workspace.',
                'empty'       => 'No roles have been created yet.',
                'title'       => 'Role management',
            ],

            // P
            'permissions_hint' => 'Select the actions this role is allowed to perform.',

            // S
            'store' => [
                'success' => 'Role created successfully.',
            ],

            // U
            'update' => [
                'success' => 'Role updated successfully.',
            ],
        ],

        // U
        'users' => [
            // C
            'create' => [
                'subtitle' => 'Add a user and assign one or more roles. An activation link will be emailed to them.',
                'title'    => 'Create user',
            ],

            // D
            'delete' => [
                'confirm'              => 'Delete the account for :name? This action cannot be undone.',
                'last_super_admin'     => 'The last super admin cannot be deleted.',
                'self'                 => 'You cannot delete your own account.',
                'success'              => 'User deleted successfully.',
                'super_admin_required' => 'Only a super admin can delete a super admin account.',
            ],

            // E
            'edit' => [
                'locked_hint' => 'This account is currently locked. Unlock it from the user list after saving your changes.',
                'subtitle'    => 'Update this user\'s account details and roles.',
                'title'       => 'Edit user',
            ],

            // F
            'form' => [
                'activation_hint' => 'The new user starts inactive. We will email an activation link so they can create their own password.',
            ],

            // I
            'index' => [
                'description' => 'Manage accounts, assign roles, activate users, and resolve locked accounts.',
                'empty'       => 'No users match your search.',
                'title'       => 'User management',
            ],

            // R
            'roles_hint' => 'Assign at least one role to define what this user can access.',

            // S
            'status' => [
                'activated'   => 'User activated. An activation link has been sent.',
                'deactivated' => 'User deactivated.',
                'self'        => 'You cannot deactivate your own account.',
            ],
            'store' => [
                'success' => 'User created. An activation link has been sent.',
            ],
            'super_admin_required' => 'Only a super admin can manage the super admin role.',

            // U
            'unlock' => [
                'not_locked' => 'This account is not locked.',
                'success'    => 'Account unlocked successfully.',
            ],
            'update' => [
                'last_super_admin' => 'The last super admin must keep the super admin role.',
                'success'          => 'User updated successfully.',
            ],
        ],
    ],
];
