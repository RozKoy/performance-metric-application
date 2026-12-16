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

        $roles = [
            [
                'slug'        => 'hr-manager',
                'name'        => 'HR Manager',
                'description' => 'Manages people operations, policies, and employee records.',
            ],
            [
                'slug'        => 'finance-manager',
                'name'        => 'Finance Manager',
                'description' => 'Oversees budgeting, accounting, and financial reporting.',
            ],
            [
                'slug'        => 'operations-manager',
                'name'        => 'Operations Manager',
                'description' => 'Coordinates day-to-day operations and service delivery.',
            ],
            [
                'slug'        => 'engineering-manager',
                'name'        => 'Engineering Manager',
                'description' => 'Leads engineering delivery and technical standards.',
            ],
            [
                'slug'        => 'team-lead',
                'name'        => 'Team Lead',
                'description' => 'Guides a team\'s day-to-day work and performance.',
            ],
            [
                'slug'        => 'supervisor',
                'name'        => 'Supervisor',
                'description' => 'Reviews and supports individual contributor performance.',
            ],
            [
                'slug'        => 'performance-analyst',
                'name'        => 'Performance Analyst',
                'description' => 'Reviews metrics, targets, and performance reports.',
            ],
            [
                'slug'        => 'auditor',
                'name'        => 'Auditor',
                'description' => 'Verifies compliance and data accuracy.',
            ],
            [
                'slug'        => 'quality-assurance',
                'name'        => 'Quality Assurance',
                'description' => 'Ensures quality standards across processes and output.',
            ],
            [
                'slug'        => 'project-coordinator',
                'name'        => 'Project Coordinator',
                'description' => 'Tracks project plans, schedules, and deliverables.',
            ],
        ];

        foreach ($roles as $role) {
            Role::query()->firstOrCreate(
                ['slug' => $role['slug']],
                $role,
            );
        }
    }
}
