<?php

namespace App\Http\Controllers\Web\Management\Roles;

use App\Models\Role;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;

class ActionRoleDestroyController extends Controller
{
    /**
     * Delete a role.
     */
    public function __invoke(Role $role): RedirectResponse
    {
        if ($role->is_protected) {
            return redirect()
                ->route('management.roles.index')
                ->with('error', __('message.management.roles.delete.protected'));
        }

        $userCount = $role->users()->count();

        if ($userCount > 0) {
            return redirect()
                ->route('management.roles.index')
                ->with('error', __('message.management.roles.delete.in_use', ['count' => $userCount]));
        }

        $role->delete();

        return redirect()
            ->route('management.roles.index')
            ->with('status', __('message.management.roles.delete.success'));
    }
}
