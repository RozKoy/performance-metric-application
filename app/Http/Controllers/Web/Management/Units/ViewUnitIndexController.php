<?php

namespace App\Http\Controllers\Web\Management\Units;

use App\Models\Unit;
use App\Models\UnitLevel;
use Illuminate\View\View;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ViewUnitIndexController extends Controller
{
    /**
     * Show the unit management page.
     */
    public function __invoke(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $levels = UnitLevel::query()
            ->orderBy('position')
            ->orderBy('name')
            ->get();

        $levelFilter = trim((string) $request->query('level', ''));

        if (!$levels->contains('id', $levelFilter)) {
            $levelFilter = '';
        }

        $units = Unit::query()
            ->with(['level', 'parent'])
            ->withCount('users')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%");
                });
            })
            ->when($levelFilter !== '', function ($query) use ($levelFilter): void {
                $query->where('unit_level_id', $levelFilter);
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('management.units.index', [
            'units'       => $units,
            'levels'      => $levels,
            'search'      => $search,
            'levelFilter' => $levelFilter,
        ]);
    }
}
