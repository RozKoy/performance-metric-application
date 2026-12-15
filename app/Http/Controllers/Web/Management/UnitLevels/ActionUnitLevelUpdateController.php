<?php

namespace App\Http\Controllers\Web\Management\UnitLevels;

use App\Models\UnitLevel;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\Web\Management\UnitLevels\UpdateUnitLevelRequest;

class ActionUnitLevelUpdateController extends Controller
{
    /**
     * Update an existing unit level.
     */
    public function __invoke(UpdateUnitLevelRequest $request, UnitLevel $unitLevel): RedirectResponse
    {
        $validated = $request->validated();

        $unitLevel->update([
            'code'        => $validated['code'],
            'name'        => $validated['name'],
            'description' => $validated['description'] ?? null,
            'position'    => $validated['position'],
            'updated_by'  => $request->user()->id,
        ]);

        return redirect()
            ->route('management.unit-levels.index')
            ->with('status', __('message.management.unit_levels.update.success'));
    }
}
