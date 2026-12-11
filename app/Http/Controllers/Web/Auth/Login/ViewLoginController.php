<?php

namespace App\Http\Controllers\Web\Auth\Login;

use Illuminate\View\View;
use App\Http\Controllers\Controller;

class ViewLoginController extends Controller
{
    /**
     * Show the login form.
     */
    public function __invoke(): View
    {
        return view('auth.login');
    }
}
