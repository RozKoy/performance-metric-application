<?php

namespace App\Http\Controllers\Web\Management\Units;

use App\Models\Unit;
use App\Models\User;
use App\Models\UnitLevel;
use Illuminate\View\View;
use App\Http\Controllers\Controller;

class ViewUnitCreateController extends Controller
{
    /**
     * Show the create unit form.
     */
    public function __invoke(): View
    {
        return view('management.units.create', [
            'unit'          => null,
            'levels'        => UnitLevel::query()->orderBy('position')->orderBy('name')->get(),
            'parentOptions' => Unit::query()->with('level')->orderedByLevel()->get(),
            'users'         => User::query()->orderBy('name')->get(),
        ]);
    }
}
