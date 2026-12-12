<?php

namespace App\Http\Controllers\Web\Management\Roles;

use App\Models\Role;
use Illuminate\View\View;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;

class ViewRoleEditController extends Controller
{
    /**
     * Show the edit role form.
     */
    public function __invoke(Role $role): View|RedirectResponse
    {
        if ($role->is_protected && !auth()->user()->isSuperAdmin()) {
            return redirect()
                ->route('management.roles.index')
                ->with('error', __('message.management.roles.edit.forbidden'));
        }

        $role->load('permissions');

        return view('management.roles.edit', [
            'role' => $role,
        ]);
    }
}
