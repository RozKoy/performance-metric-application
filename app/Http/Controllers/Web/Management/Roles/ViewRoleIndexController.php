<?php

namespace App\Http\Controllers\Web\Management\Roles;

use App\Models\Role;
use Illuminate\View\View;
use App\Http\Controllers\Controller;

class ViewRoleIndexController extends Controller
{
    /**
     * Show the role management page.
     */
    public function __invoke(): View
    {
        $roles = Role::query()
            ->with('permissions')
            ->withCount('users')
            ->orderBy('name')
            ->get();

        return view('management.roles.index', [
            'roles' => $roles,
        ]);
    }
}
