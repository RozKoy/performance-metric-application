<?php

namespace App\Http\Controllers\Web\Management\Units;

use App\Models\Unit;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;

class ActionUnitDestroyController extends Controller
{
    /**
     * Delete a unit.
     */
    public function __invoke(Request $request, Unit $unit): RedirectResponse
    {
        $userCount = $unit->users()->count();

        if ($userCount > 0) {
            return redirect()
                ->route('management.units.index')
                ->with('error', __('message.management.units.delete.in_use', ['count' => $userCount]));
        }

        $childCount = $unit->children()->count();

        if ($childCount > 0) {
            return redirect()
                ->route('management.units.index')
                ->with('error', __('message.management.units.delete.children', ['count' => $childCount]));
        }

        $unit->forceFill(['deleted_by' => $request->user()->id])->save();
        $unit->delete();

        return redirect()
            ->route('management.units.index')
            ->with('status', __('message.management.units.delete.success'));
    }
}
