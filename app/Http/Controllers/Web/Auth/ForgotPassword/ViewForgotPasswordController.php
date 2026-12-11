<?php

namespace App\Http\Controllers\Web\Auth\ForgotPassword;

use Illuminate\View\View;
use App\Http\Controllers\Controller;

class ViewForgotPasswordController extends Controller
{
    /**
     * Show the forgot password form.
     */
    public function __invoke(): View
    {
        return view('auth.forgot-password');
    }
}
