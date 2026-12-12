<?php

namespace App\Http\Controllers\Web\Auth\ActivateAccount;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Password;
use Illuminate\Auth\Events\PasswordReset;
use App\Http\Requests\Web\Auth\ResetPasswordRequest;

class ActionActivateAccountController extends Controller
{
    /**
     * Activate the account and store the user's password.
     */
    public function __invoke(ResetPasswordRequest $request): RedirectResponse
    {
        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password): void {
                $user->forceFill([
                    'password'              => $password,
                    'status'                => User::STATUS_ACTIVE,
                    'email_verified_at'     => $user->email_verified_at ?? now(),
                    'remember_token'        => Str::random(60),
                    'failed_login_attempts' => 0,
                    'locked_at'             => null,
                ])->save();

                // Sign the account out everywhere after activation.
                DB::table(config('session.table'))
                    ->where('user_id', $user->getAuthIdentifier())
                    ->delete();

                event(new PasswordReset($user));
            },
        );

        if ($status === Password::PASSWORD_RESET) {
            $request->session()->regenerateToken();

            return redirect()
                ->route('login')
                ->with('status', __('message.auth.activation.success'));
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors([
                'token' => __('message.auth.activation.invalid_token'),
            ]);
    }
}
