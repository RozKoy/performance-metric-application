<?php

namespace App\Http\Controllers\Web\Base;

use App\Http\Controllers\Controller;

class WelcomeBaseController extends Controller
{
    public function __invoke()
    {
        return view('welcome');
    }
}
