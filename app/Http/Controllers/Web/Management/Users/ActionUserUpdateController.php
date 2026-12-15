<?php

namespace App\Http\Controllers\Web\Management\Users;

use App\Models\Role;
use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\Web\Management\Users\UpdateUserRequest;

class ActionUserUpdateController extends Controller
{
    /**
     * Update an existing user.
     */
    public function __invoke(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $validated = $request->validated();
        $actor = $request->user();

        $superAdminRoleId = Role::superAdminId();
        $assignsSuperAdmin = $superAdminRoleId !== null && in_array($superAdminRoleId, $validated['roles'], true);

        if (!$actor->isSuperAdmin() && ($user->isSuperAdmin() || $assignsSuperAdmin)) {
            return back()
                ->withInput()
                ->with('error', __('message.management.users.super_admin_required'));
        }

        if (!$assignsSuperAdmin && $user->isLastSuperAdmin()) {
            return back()
                ->withInput()
                ->with('error', __('message.management.users.update.last_super_admin'));
        }

        $user->update([
            'name'  => $validated['name'],
            'email' => $validated['email'],
        ]);

        $user->roles()->sync($validated['roles']);
        $user->units()->sync($validated['units'] ?? []);

        return redirect()
            ->route('management.users.index')
            ->with('status', __('message.management.users.update.success'));
    }
}
