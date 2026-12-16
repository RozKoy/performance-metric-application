<?php

namespace App\Http\Controllers\Web\Management\Roles;

use App\Models\Role;
use Illuminate\View\View;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ViewRoleIndexController extends Controller
{
    /**
     * Show the role management page.
     */
    public function __invoke(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $roles = Role::query()
            ->with('permissions')
            ->withCount('users')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('management.roles.index', [
            'roles'  => $roles,
            'search' => $search,
        ]);
    }
}
