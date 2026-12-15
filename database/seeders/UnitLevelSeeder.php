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
            ['code' => 'department', 'name' => 'Department', 'position' => 1],
            ['code' => 'sub-department', 'name' => 'Sub-department', 'position' => 2],
            ['code' => 'division', 'name' => 'Division', 'position' => 3],
            ['code' => 'team', 'name' => 'Team', 'position' => 4],
        ];

        foreach ($levels as $level) {
            UnitLevel::query()->firstOrCreate(
                ['code' => $level['code']],
                $level,
            );
        }
    }
}
