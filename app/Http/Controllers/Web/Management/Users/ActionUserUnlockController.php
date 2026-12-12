<?php

namespace App\Http\Controllers\Web\Management\Users;

use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;

class ActionUserUnlockController extends Controller
{
    /**
     * Unlock a user account.
     */
    public function __invoke(User $user): RedirectResponse
    {
        if (!$user->isLocked()) {
            return back()->with('error', __('message.management.users.unlock.not_locked'));
        }

        $user->unlock();

        return back()->with('status', __('message.management.users.unlock.success'));
    }
}
