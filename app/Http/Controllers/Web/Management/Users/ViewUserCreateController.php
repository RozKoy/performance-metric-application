<?php

namespace App\Http\Controllers\Web\Management\Users;

use App\Models\Role;
use App\Models\Unit;
use Illuminate\View\View;
use App\Http\Controllers\Controller;

class ViewUserCreateController extends Controller
{
    /**
     * Show the create user form.
     */
    public function __invoke(): View
    {
        return view('management.users.create', [
            'user'  => null,
            'roles' => Role::query()->orderBy('name')->get(),
            'units' => Unit::query()->with('level')->orderedByLevel()->get(),
        ]);
    }
}
