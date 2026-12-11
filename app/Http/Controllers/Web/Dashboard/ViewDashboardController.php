<?php

namespace App\Http\Controllers\Web\Dashboard;

use Illuminate\View\View;
use App\Http\Controllers\Controller;

class ViewDashboardController extends Controller
{
    /**
     * Show the authenticated dashboard.
     */
    public function __invoke(): View
    {
        return view('dashboard.index');
    }
}
