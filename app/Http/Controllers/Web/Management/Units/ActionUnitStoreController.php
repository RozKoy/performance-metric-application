<?php

namespace App\Http\Controllers\Web\Management\Units;

use App\Models\Unit;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\Web\Management\Units\StoreUnitRequest;

class ActionUnitStoreController extends Controller
{
    /**
     * Create a new unit.
     */
    public function __invoke(StoreUnitRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $actor = $request->user();

        $unit = Unit::query()->create([
            'unit_level_id' => $validated['unit_level_id'],
            'parent_id'     => $validated['parent_id'] ?? null,
            'code'          => $validated['code'],
            'name'          => $validated['name'],
            'description'   => $validated['description'] ?? null,
            'created_by'    => $actor->id,
            'updated_by'    => $actor->id,
        ]);

        $unit->users()->sync($validated['users'] ?? []);

        return redirect()
            ->route('management.units.index')
            ->with('status', __('message.management.units.store.success'));
    }
}
