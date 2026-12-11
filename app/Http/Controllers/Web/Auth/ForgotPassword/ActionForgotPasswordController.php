<?php

namespace App\Http\Controllers\Web\Auth\ForgotPassword;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Password;
use App\Http\Requests\Web\Auth\ForgotPasswordRequest;

class ActionForgotPasswordController extends Controller
{
    /**
     * Send a password reset link.
     */
    public function __invoke(ForgotPasswordRequest $request): RedirectResponse
    {
        Password::sendResetLink($request->only('email'));

        // The same response is returned whether or not the account exists to
        // avoid exposing which email addresses are registered.
        return back()
            ->withInput($request->only('email'))
            ->with('status', __('message.auth.forgot_password.sent'));
    }
}
