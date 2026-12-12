<?php

namespace App\Http\Controllers\Web\Management\Users;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;

class ActionUserToggleStatusController extends Controller
{
    /**
     * Toggle a user account between active and inactive.
     */
    public function __invoke(Request $request, User $user): RedirectResponse
    {
        if ($user->isSuperAdmin() && !$request->user()->isSuperAdmin()) {
            return back()->with('error', __('message.management.users.super_admin_required'));
        }

        if ($user->is($request->user()) && $user->isActive()) {
            return back()->with('error', __('message.management.users.status.self'));
        }

        if ($user->isActive()) {
            $user->forceFill(['status' => User::STATUS_INACTIVE])->save();

            return back()->with('status', __('message.management.users.status.deactivated'));
        }

        $user->forceFill(['status' => User::STATUS_ACTIVE])->save();

        $user->sendAccountActivationNotification();

        return back()->with('status', __('message.management.users.status.activated'));
    }
}
