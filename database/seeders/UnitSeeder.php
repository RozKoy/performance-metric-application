<?php

namespace Database\Seeders;

use App\Models\Unit;
use App\Models\UnitLevel;
use Illuminate\Database\Seeder;

class UnitSeeder extends Seeder
{
    /**
     * Seed sample organization units.
     */
    public function run(): void
    {
        $levelIds = UnitLevel::query()->pluck('id', 'code');

        $units = [
            [
                'code'        => 'OPS',
                'name'        => 'Operations',
                'description' => 'Coordinates day-to-day operations across the organization.',
                'level_code'  => 'department',
                'parent_code' => null,
            ],
            [
                'code'        => 'FIN',
                'name'        => 'Finance',
                'description' => 'Manages budgeting, accounting, and financial reporting.',
                'level_code'  => 'department',
                'parent_code' => null,
            ],
            [
                'code'        => 'ENG',
                'name'        => 'Engineering',
                'description' => 'Builds and maintains the organization\'s products and platforms.',
                'level_code'  => 'sub-department',
                'parent_code' => 'OPS',
            ],
            [
                'code'        => 'PLAT',
                'name'        => 'Platform',
                'description' => 'Owns shared infrastructure and developer tooling.',
                'level_code'  => 'division',
                'parent_code' => 'ENG',
            ],
            [
                'code'        => 'CORE',
                'name'        => 'Core Platform',
                'description' => 'Maintains core services and platform reliability.',
                'level_code'  => 'team',
                'parent_code' => 'PLAT',
            ],
        ];

        foreach ($units as $unit) {
            $levelId = $levelIds->get($unit['level_code']);

            if ($levelId === null) {
                throw new \RuntimeException("Unit level [{$unit['level_code']}] is missing. Run UnitLevelSeeder first.");
            }

            $parentId = $unit['parent_code'] === null
                ? null
                : Unit::query()->where('code', $unit['parent_code'])->value('id');

            Unit::query()->firstOrCreate(
                ['code' => $unit['code']],
                [
                    'unit_level_id' => $levelId,
                    'parent_id'     => $parentId,
                    'name'          => $unit['name'],
                    'description'   => $unit['description'],
                ],
            );
        }
    }
}
