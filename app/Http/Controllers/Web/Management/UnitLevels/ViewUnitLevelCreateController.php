<?php

namespace App\Http\Controllers\Web\Management\UnitLevels;

use Illuminate\View\View;
use App\Http\Controllers\Controller;

class ViewUnitLevelCreateController extends Controller
{
    /**
     * Show the create unit level form.
     */
    public function __invoke(): View
    {
        return view('management.unit-levels.create', [
            'unitLevel' => null,
        ]);
    }
}
