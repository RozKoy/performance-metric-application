<?php

namespace App\Http\Controllers\Web\Management\Units;

use App\Models\Unit;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\Web\Management\Units\UpdateUnitRequest;

class ActionUnitUpdateController extends Controller
{
    /**
     * Update an existing unit.
     */
    public function __invoke(UpdateUnitRequest $request, Unit $unit): RedirectResponse
    {
        $validated = $request->validated();

        $unit->update([
            'unit_level_id' => $validated['unit_level_id'],
            'parent_id'     => $validated['parent_id'] ?? null,
            'code'          => $validated['code'],
            'name'          => $validated['name'],
            'description'   => $validated['description'] ?? null,
            'updated_by'    => $request->user()->id,
        ]);

        $unit->users()->sync($validated['users'] ?? []);

        return redirect()
            ->route('management.units.index')
            ->with('status', __('message.management.units.update.success'));
    }
}
