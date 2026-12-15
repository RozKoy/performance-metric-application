<?php

namespace App\Http\Controllers\Web\Management\Units;

use App\Models\Unit;
use App\Models\User;
use App\Models\UnitLevel;
use Illuminate\View\View;
use App\Http\Controllers\Controller;

class ViewUnitEditController extends Controller
{
    /**
     * Show the edit unit form.
     */
    public function __invoke(Unit $unit): View
    {
        $unit->load(['level', 'parent', 'users']);

        $forbiddenParentIds = [$unit->id, ...$unit->descendantIds()];

        return view('management.units.edit', [
            'unit'          => $unit,
            'levels'        => UnitLevel::query()->orderBy('position')->orderBy('name')->get(),
            'parentOptions' => Unit::query()
                ->with('level')
                ->whereNotIn('units.id', $forbiddenParentIds)
                ->orderedByLevel()
                ->get(),
            'users' => User::query()->orderBy('name')->get(),
        ]);
    }
}
