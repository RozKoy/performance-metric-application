<?php

namespace App\Http\Controllers\Web\Auth\Login;

use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\Web\Auth\LoginRequest;
use Illuminate\Validation\ValidationException;

class ActionLoginController extends Controller
{
    /**
     * A valid bcrypt hash used to keep the password check timing consistent
     * when the supplied email address does not belong to an account.
     */
    private const DUMMY_HASH = '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';

    /**
     * Authenticate the user.
     */
    public function __invoke(LoginRequest $request): RedirectResponse
    {
        $email = (string) $request->input('email');
        $password = (string) $request->input('password');

        $user = User::query()->whereRaw('lower(email) = ?', [$email])->first();

        $passwordMatches = $user
            ? Hash::check($password, $user->password)
            : Hash::check($password, self::DUMMY_HASH);

        if (! $user || ! $passwordMatches || $user->isLocked()) {
            if ($user && ! $user->isLocked()) {
                $user->recordFailedLogin();
            }

            throw ValidationException::withMessages([
                'email' => __('message.auth.login.failed'),
            ]);
        }

        if (! $user->isActive()) {
            throw ValidationException::withMessages([
                'email' => __('message.auth.login.inactive'),
            ]);
        }

        Auth::login($user, $request->boolean('remember'));

        $user->unlock();

        $request->session()->regenerate();

        return redirect()
            ->intended(route('dashboard'))
            ->with('status', __('message.auth.login.success'));
    }
}
