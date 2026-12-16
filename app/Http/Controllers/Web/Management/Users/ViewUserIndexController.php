<?php

namespace App\Http\Controllers\Web\Management\Users;

use App\Models\Role;
use App\Models\User;
use Illuminate\View\View;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ViewUserIndexController extends Controller
{
    /**
     * Show the user management page.
     */
    public function __invoke(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $roles = Role::query()->orderBy('name')->get();

        $roleFilter = trim((string) $request->query('role', ''));

        if (!$roles->contains('id', $roleFilter)) {
            $roleFilter = '';
        }

        $statusFilter = trim((string) $request->query('status', ''));

        if (!in_array($statusFilter, [User::STATUS_ACTIVE, User::STATUS_INACTIVE], true)) {
            $statusFilter = '';
        }

        $users = User::query()
            ->with('roles')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($roleFilter !== '', function ($query) use ($roleFilter): void {
                $query->whereHas('roles', function ($query) use ($roleFilter): void {
                    $query->whereKey($roleFilter);
                });
            })
            ->when($statusFilter !== '', function ($query) use ($statusFilter): void {
                $query->where('status', $statusFilter);
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('management.users.index', [
            'users'        => $users,
            'roles'        => $roles,
            'search'       => $search,
            'roleFilter'   => $roleFilter,
            'statusFilter' => $statusFilter,
        ]);
    }
}
