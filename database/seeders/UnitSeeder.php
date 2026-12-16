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
                'code'        => 'HR',
                'name'        => 'People & Culture',
                'description' => 'Handles recruitment, employee relations, and organizational development.',
                'level_code'  => 'department',
                'parent_code' => null,
            ],
            [
                'code'        => 'MKT',
                'name'        => 'Marketing',
                'description' => 'Drives brand awareness, demand generation, and customer acquisition.',
                'level_code'  => 'department',
                'parent_code' => null,
            ],
            [
                'code'        => 'LEG',
                'name'        => 'Legal',
                'description' => 'Protects the organization through contracts, compliance, and risk management.',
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
                'code'        => 'SALES',
                'name'        => 'Sales',
                'description' => 'Converts market demand into revenue and manages customer relationships.',
                'level_code'  => 'sub-department',
                'parent_code' => 'MKT',
            ],
            [
                'code'        => 'CS',
                'name'        => 'Customer Success',
                'description' => 'Supports customers after purchase and drives retention.',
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
                'code'        => 'APPS',
                'name'        => 'Applications',
                'description' => 'Delivers and maintains customer-facing applications.',
                'level_code'  => 'division',
                'parent_code' => 'ENG',
            ],
            [
                'code'        => 'DATA',
                'name'        => 'Data & Analytics',
                'description' => 'Builds data products, reporting, and analytical models.',
                'level_code'  => 'division',
                'parent_code' => 'ENG',
            ],
            [
                'code'        => 'ACCT',
                'name'        => 'Accounting',
                'description' => 'Maintains the general ledger and financial records.',
                'level_code'  => 'division',
                'parent_code' => 'FIN',
            ],
            [
                'code'        => 'TA',
                'name'        => 'Talent Acquisition',
                'description' => 'Finds, evaluates, and hires new employees.',
                'level_code'  => 'division',
                'parent_code' => 'HR',
            ],
            [
                'code'        => 'BRAND',
                'name'        => 'Brand & Communications',
                'description' => 'Shapes the brand voice and manages external communications.',
                'level_code'  => 'division',
                'parent_code' => 'MKT',
            ],
            [
                'code'        => 'CORE',
                'name'        => 'Core Platform',
                'description' => 'Maintains core services and platform reliability.',
                'level_code'  => 'team',
                'parent_code' => 'PLAT',
            ],
            [
                'code'        => 'WEB',
                'name'        => 'Web Applications',
                'description' => 'Develops and maintains the web application suite.',
                'level_code'  => 'team',
                'parent_code' => 'APPS',
            ],
            [
                'code'        => 'MOBILE',
                'name'        => 'Mobile Applications',
                'description' => 'Develops and maintains the mobile application suite.',
                'level_code'  => 'team',
                'parent_code' => 'APPS',
            ],
            [
                'code'        => 'QA',
                'name'        => 'Quality Assurance',
                'description' => 'Tests releases and safeguards product quality.',
                'level_code'  => 'team',
                'parent_code' => 'APPS',
            ],
            [
                'code'        => 'BI',
                'name'        => 'Business Intelligence',
                'description' => 'Provides dashboards and self-service reporting.',
                'level_code'  => 'team',
                'parent_code' => 'DATA',
            ],
            [
                'code'        => 'ML',
                'name'        => 'Machine Learning',
                'description' => 'Builds predictive models and machine learning services.',
                'level_code'  => 'team',
                'parent_code' => 'DATA',
            ],
            [
                'code'        => 'PAY',
                'name'        => 'Payroll',
                'description' => 'Processes payroll and manages compensation records.',
                'level_code'  => 'team',
                'parent_code' => 'ACCT',
            ],
            [
                'code'        => 'AP',
                'name'        => 'Accounts Payable',
                'description' => 'Processes vendor invoices and outgoing payments.',
                'level_code'  => 'team',
                'parent_code' => 'ACCT',
            ],
            [
                'code'        => 'REC',
                'name'        => 'Recruitment',
                'description' => 'Coordinates candidate pipelines and hiring processes.',
                'level_code'  => 'team',
                'parent_code' => 'TA',
            ],
            [
                'code'        => 'CONTENT',
                'name'        => 'Content',
                'description' => 'Produces written and visual content for campaigns.',
                'level_code'  => 'team',
                'parent_code' => 'BRAND',
            ],
            [
                'code'        => 'DESIGN',
                'name'        => 'Design',
                'description' => 'Creates brand, product, and marketing design assets.',
                'level_code'  => 'team',
                'parent_code' => 'BRAND',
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
