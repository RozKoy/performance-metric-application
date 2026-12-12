<?php

namespace App\Http\Controllers\Web\Management\Users;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;

class ActionUserDestroyController extends Controller
{
    /**
     * Delete a user.
     */
    public function __invoke(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            return back()->with('error', __('message.management.users.delete.self'));
        }

        if ($user->isLastSuperAdmin()) {
            return back()->with('error', __('message.management.users.delete.last_super_admin'));
        }

        if ($user->isSuperAdmin() && !$request->user()->isSuperAdmin()) {
            return back()->with('error', __('message.management.users.delete.super_admin_required'));
        }

        $user->delete();

        return redirect()
            ->route('management.users.index')
            ->with('status', __('message.management.users.delete.success'));
    }
}
