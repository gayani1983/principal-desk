<?php

namespace Database\Seeders;

use App\Models\MasterSection;
use App\Models\MasterSubsection;
use App\Models\User;
use Illuminate\Database\Seeder;

class MasterSubsectionSeeder extends Seeder
{
    public function run(): void
    {
        $adminId = User::query()->value('id');

        $sectionsByCode = MasterSection::query()
            ->pluck('id', 'section_code');

        $subsections = [
            [
                'subsection_code' => 'PRIMARY_LOWER',
                'section_code' => 'PRIMARY',
                'name_en' => 'Lower Primary',
                'order_no' => 1,
            ],
            [
                'subsection_code' => 'PRIMARY_UPPER',
                'section_code' => 'PRIMARY',
                'name_en' => 'Upper Primary',
                'order_no' => 2,
            ],
            [
                'subsection_code' => 'SECONDARY_JUNIOR',
                'section_code' => 'SECONDARY',
                'name_en' => 'Junior Secondary',
                'order_no' => 3,
            ],
            [
                'subsection_code' => 'SECONDARY_SENIOR',
                'section_code' => 'SECONDARY',
                'name_en' => 'Senior Secondary',
                'order_no' => 4,
            ],
        ];

        foreach ($subsections as $subsection) {
            $sectionId = $sectionsByCode[$subsection['section_code']] ?? null;

            MasterSubsection::updateOrCreate(
                ['subsection_code' => $subsection['subsection_code']],
                [
                    'section_id' => $sectionId,
                    'name_en' => $subsection['name_en'] ?? null,
                    'name_ta' => $subsection['name_ta'] ?? null,
                    'name_si' => $subsection['name_si'] ?? null,
                    'name_ta_ttf' => $subsection['name_ta_ttf'] ?? null,
                    'name_si_ttf' => $subsection['name_si_ttf'] ?? null,
                    'order_no' => $subsection['order_no'] ?? null,
                    'status' => 'active',
                    'created_by' => $adminId,
                    'updated_by' => $adminId,
                    'deleted_by' => null,
                ]
            );
        }
    }
}
