<?php

namespace App\Http\Controllers\Web\Auth\ActivateAccount;

use App\Models\User;
use Illuminate\View\View;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Password;

class ViewActivateAccountController extends Controller
{
    /**
     * Show the account activation form.
     */
    public function __invoke(Request $request, string $token): View
    {
        $email = $request->query('email');
        $email = is_string($email) ? Str::lower(trim($email)) : '';

        $user = $email === ''
            ? null
            : User::query()->whereRaw('lower(email) = ?', [$email])->first();

        $valid = false;
        $expiresAt = null;

        if ($user) {
            $valid = Password::tokenExists($user, $token);

            $record = DB::table(config('auth.passwords.users.table'))
                ->where('email', $user->getEmailForPasswordReset())
                ->first();

            if ($valid && $record?->created_at) {
                $expiresAt = Carbon::parse($record->created_at)
                    ->addMinutes((int) config('auth.passwords.users.expire'))
                    ->toIso8601String();
            }
        }

        return view('auth.activate-account', [
            'token'     => $token,
            'email'     => $email,
            'valid'     => $valid,
            'expiresAt' => $expiresAt,
        ]);
    }
}
