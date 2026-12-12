<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\Permission;
use Illuminate\Support\Str;
use App\Support\Permissions;
use Illuminate\Database\Seeder;

class RbacSeeder extends Seeder
{
    /**
     * Seed the default roles and permissions.
     */
    public function run(): void
    {
        $permissions = collect(Permissions::all())
            ->mapWithKeys(function (string $slug): array {
                $permission = Permission::query()->updateOrCreate(
                    ['slug' => $slug],
                    ['name' => Str::headline(str_replace('.', ' ', $slug))],
                );

                return [$slug => $permission];
            });

        $superAdmin = Role::query()->updateOrCreate(
            ['slug' => Role::SUPER_ADMIN],
            [
                'name'         => 'Super Admin',
                'description'  => 'Full access to every feature.',
                'is_protected' => true,
            ],
        );

        $superAdmin->permissions()->sync($permissions->pluck('id'));

        $administrator = Role::query()->firstOrCreate(
            ['slug' => 'administrator'],
            [
                'name'        => 'Administrator',
                'description' => 'Manage roles and users.',
            ],
        );

        if ($administrator->wasRecentlyCreated) {
            $administrator->permissions()->sync($permissions->pluck('id'));
        }

        Role::query()->firstOrCreate(
            ['slug' => 'member'],
            [
                'name'        => 'Member',
                'description' => 'Access the dashboard only.',
            ],
        );
    }
}
