<?php

namespace App\Http\Controllers\Web\Management\UnitLevels;

use App\Models\UnitLevel;
use Illuminate\View\View;
use App\Http\Controllers\Controller;

class ViewUnitLevelIndexController extends Controller
{
    /**
     * Show the unit level management page.
     */
    public function __invoke(): View
    {
        $unitLevels = UnitLevel::query()
            ->withCount('units')
            ->orderBy('position')
            ->orderBy('name')
            ->get();

        return view('management.unit-levels.index', [
            'unitLevels' => $unitLevels,
        ]);
    }
}
