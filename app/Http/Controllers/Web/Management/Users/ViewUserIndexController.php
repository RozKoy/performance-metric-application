<?php

namespace App\Http\Controllers\Web\Management\Users;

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

        $users = User::query()
            ->with('roles')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('management.users.index', [
            'users'  => $users,
            'search' => $search,
        ]);
    }
}
