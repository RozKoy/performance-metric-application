<?php

namespace App\Http\Controllers\Web\Management\Roles;

use Illuminate\View\View;
use App\Http\Controllers\Controller;

class ViewRoleCreateController extends Controller
{
    /**
     * Show the create role form.
     */
    public function __invoke(): View
    {
        return view('management.roles.create', [
            'role' => null,
        ]);
    }
}
