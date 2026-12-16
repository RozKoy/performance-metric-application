<?php

namespace Database\Seeders;

use App\Models\UnitLevel;
use Illuminate\Database\Seeder;

class UnitLevelSeeder extends Seeder
{
    /**
     * Seed the default organization levels.
     */
    public function run(): void
    {
        $levels = [
            ['code' => 'department', 'name' => 'Department', 'description' => 'A major functional area of the organization.', 'position' => 1],
            ['code' => 'sub-department', 'name' => 'Sub-department', 'description' => 'A specialized group within a department.', 'position' => 2],
            ['code' => 'division', 'name' => 'Division', 'description' => 'A business division focused on a product or service line.', 'position' => 3],
            ['code' => 'team', 'name' => 'Team', 'description' => 'A group of people working toward a shared goal.', 'position' => 4],
            ['code' => 'section', 'name' => 'Section', 'description' => 'A focused part of a team or division.', 'position' => 5],
            ['code' => 'squad', 'name' => 'Squad', 'description' => 'A small cross-functional delivery group.', 'position' => 6],
            ['code' => 'group', 'name' => 'Group', 'description' => 'A collection of related teams or sections.', 'position' => 7],
            ['code' => 'branch', 'name' => 'Branch', 'description' => 'A regional or satellite office of the organization.', 'position' => 8],
            ['code' => 'office', 'name' => 'Office', 'description' => 'A local office responsible for a specific market.', 'position' => 9],
            ['code' => 'committee', 'name' => 'Committee', 'description' => 'A standing body that governs a cross-functional area.', 'position' => 10],
            ['code' => 'working-group', 'name' => 'Working Group', 'description' => 'A temporary group formed around a shared initiative.', 'position' => 11],
            ['code' => 'task-force', 'name' => 'Task Force', 'description' => 'A short-lived group assembled for a specific mission.', 'position' => 12],
        ];

        foreach ($levels as $level) {
            UnitLevel::query()->firstOrCreate(
                ['code' => $level['code']],
                $level,
            );
        }
    }
}
