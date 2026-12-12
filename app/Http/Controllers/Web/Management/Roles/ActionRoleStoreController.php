<?php

namespace App\Http\Controllers\Web\Management\Roles;

use App\Models\Role;
use App\Models\Permission;
use Illuminate\Support\Str;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\Web\Management\Roles\StoreRoleRequest;

class ActionRoleStoreController extends Controller
{
    /**
     * Create a new role.
     */
    public function __invoke(StoreRoleRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $role = Role::query()->create([
            'name'        => $validated['name'],
            'slug'        => $this->uniqueSlug($validated['name']),
            'description' => $validated['description'] ?? null,
        ]);

        $role->permissions()->sync(
            Permission::query()
                ->whereIn('slug', $validated['permissions'] ?? [])
                ->pluck('id'),
        );

        return redirect()
            ->route('management.roles.index')
            ->with('status', __('message.management.roles.store.success'));
    }

    /**
     * Build a unique slug from the role name.
     */
    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'role';
        $slug = $base;
        $suffix = 2;

        while (Role::query()->where('slug', $slug)->exists()) {
            $slug = "{$base}-{$suffix}";
            $suffix++;
        }

        return $slug;
    }
}
