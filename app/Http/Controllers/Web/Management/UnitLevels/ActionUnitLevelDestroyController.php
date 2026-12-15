<?php

namespace App\Http\Controllers\Web\Management\UnitLevels;

use App\Models\UnitLevel;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;

class ActionUnitLevelDestroyController extends Controller
{
    /**
     * Delete a unit level.
     */
    public function __invoke(Request $request, UnitLevel $unitLevel): RedirectResponse
    {
        $unitCount = $unitLevel->units()->count();

        if ($unitCount > 0) {
            return redirect()
                ->route('management.unit-levels.index')
                ->with('error', __('message.management.unit_levels.delete.in_use', ['count' => $unitCount]));
        }

        $unitLevel->forceFill(['deleted_by' => $request->user()->id])->save();
        $unitLevel->delete();

        return redirect()
            ->route('management.unit-levels.index')
            ->with('status', __('message.management.unit_levels.delete.success'));
    }
}
