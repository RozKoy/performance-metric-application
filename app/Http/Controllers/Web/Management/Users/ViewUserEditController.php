<?php

namespace App\Http\Controllers\Web\Management\Users;

use App\Models\Role;
use App\Models\Unit;
use App\Models\User;
use Illuminate\View\View;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;

class ViewUserEditController extends Controller
{
    /**
     * Show the edit user form.
     */
    public function __invoke(User $user): View|RedirectResponse
    {
        if ($user->isSuperAdmin() && !auth()->user()->isSuperAdmin()) {
            return redirect()
                ->route('management.users.index')
                ->with('error', __('message.management.users.super_admin_required'));
        }

        $user->load(['roles', 'units']);

        return view('management.users.edit', [
            'user'  => $user,
            'roles' => Role::query()->orderBy('name')->get(),
            'units' => Unit::query()->with('level')->orderedByLevel()->get(),
        ]);
    }
}
