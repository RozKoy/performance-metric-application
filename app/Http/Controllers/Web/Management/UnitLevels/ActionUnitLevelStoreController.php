<?php

namespace App\Http\Controllers\Web\Management\UnitLevels;

use App\Models\UnitLevel;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\Web\Management\UnitLevels\StoreUnitLevelRequest;

class ActionUnitLevelStoreController extends Controller
{
    /**
     * Create a new unit level.
     */
    public function __invoke(StoreUnitLevelRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $actor = $request->user();

        UnitLevel::query()->create([
            'code'        => $validated['code'],
            'name'        => $validated['name'],
            'description' => $validated['description'] ?? null,
            'position'    => $validated['position'],
            'created_by'  => $actor->id,
            'updated_by'  => $actor->id,
        ]);

        return redirect()
            ->route('management.unit-levels.index')
            ->with('status', __('message.management.unit_levels.store.success'));
    }
}
