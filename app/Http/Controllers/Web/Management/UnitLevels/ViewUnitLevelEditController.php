<?php

namespace App\Http\Controllers\Web\Management\UnitLevels;

use App\Models\UnitLevel;
use Illuminate\View\View;
use App\Http\Controllers\Controller;

class ViewUnitLevelEditController extends Controller
{
    /**
     * Show the edit unit level form.
     */
    public function __invoke(UnitLevel $unitLevel): View
    {
        return view('management.unit-levels.edit', [
            'unitLevel' => $unitLevel,
        ]);
    }
}
