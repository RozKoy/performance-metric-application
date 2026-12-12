<?php

namespace App\Http\Controllers\Web\Management\Roles;

use App\Models\Role;
use App\Models\Permission;
use App\Support\Permissions;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\Web\Management\Roles\UpdateRoleRequest;

class ActionRoleUpdateController extends Controller
{
    /**
     * Update an existing role.
     */
    public function __invoke(UpdateRoleRequest $request, Role $role): RedirectResponse
    {
        if ($role->is_protected && !$request->user()->isSuperAdmin()) {
            return redirect()
                ->route('management.roles.index')
                ->with('error', __('message.management.roles.edit.forbidden'));
        }

        $validated = $request->validated();

        $role->update([
            'name'        => $validated['name'],
            'description' => $validated['description'] ?? null,
        ]);

        $permissions = $role->isSuperAdmin()
            ? Permissions::all()
            : ($validated['permissions'] ?? []);

        $role->permissions()->sync(
            Permission::query()
                ->whereIn('slug', $permissions)
                ->pluck('id'),
        );

        return redirect()
            ->route('management.roles.index')
            ->with('status', __('message.management.roles.update.success'));
    }
}
