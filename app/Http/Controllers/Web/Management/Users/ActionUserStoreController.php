<?php

namespace App\Http\Controllers\Web\Management\Users;

use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Str;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\Web\Management\Users\StoreUserRequest;

class ActionUserStoreController extends Controller
{
    /**
     * Create a new user.
     */
    public function __invoke(StoreUserRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $superAdminRoleId = Role::superAdminId();

        if ($superAdminRoleId && in_array($superAdminRoleId, $validated['roles'], true) && !$request->user()->isSuperAdmin()) {
            return back()
                ->withInput()
                ->with('error', __('message.management.users.super_admin_required'));
        }

        $user = User::query()->create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Str::random(40),
            'status'   => User::STATUS_INACTIVE,
        ]);

        $user->roles()->sync($validated['roles']);
        $user->units()->sync($validated['units'] ?? []);

        $user->sendAccountActivationNotification();

        return redirect()
            ->route('management.users.index')
            ->with('status', __('message.management.users.store.success'));
    }
}
