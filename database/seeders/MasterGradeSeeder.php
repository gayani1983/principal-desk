<?php

namespace Database\Seeders;

use App\Models\MasterGrade;
use App\Models\MasterSubsection;
use App\Models\User;
use Illuminate\Database\Seeder;

class MasterGradeSeeder extends Seeder
{
    public function run(): void
    {
        $adminId = User::query()->value('id');

        $subsectionsByCode = MasterSubsection::query()
            ->pluck('id', 'subsection_code');

        $grades = [
            [
                'grade_code' => 'GRADE_01',
                'subsection_code' => 'PRIMARY_LOWER',
                'name_en' => 'Grade 1',
                'order_no' => 1,
            ],
            [
                'grade_code' => 'GRADE_02',
                'subsection_code' => 'PRIMARY_LOWER',
                'name_en' => 'Grade 2',
                'order_no' => 2,
            ],
            [
                'grade_code' => 'GRADE_03',
                'subsection_code' => 'PRIMARY_LOWER',
                'name_en' => 'Grade 3',
                'order_no' => 3,
            ],
            [
                'grade_code' => 'GRADE_04',
                'subsection_code' => 'PRIMARY_UPPER',
                'name_en' => 'Grade 4',
                'order_no' => 4,
            ],
            [
                'grade_code' => 'GRADE_05',
                'subsection_code' => 'PRIMARY_UPPER',
                'name_en' => 'Grade 5',
                'order_no' => 5,
            ],
            [
                'grade_code' => 'GRADE_06',
                'subsection_code' => 'SECONDARY_JUNIOR',
                'name_en' => 'Grade 6',
                'order_no' => 6,
            ],
            [
                'grade_code' => 'GRADE_07',
                'subsection_code' => 'SECONDARY_JUNIOR',
                'name_en' => 'Grade 7',
                'order_no' => 7,
            ],
            [
                'grade_code' => 'GRADE_08',
                'subsection_code' => 'SECONDARY_JUNIOR',
                'name_en' => 'Grade 8',
                'order_no' => 8,
            ],
            [
                'grade_code' => 'GRADE_09',
                'subsection_code' => 'SECONDARY_JUNIOR',
                'name_en' => 'Grade 9',
                'order_no' => 9,
            ],
            [
                'grade_code' => 'GRADE_10',
                'subsection_code' => 'SECONDARY_SENIOR',
                'name_en' => 'Grade 10',
                'order_no' => 10,
            ],
            [
                'grade_code' => 'GRADE_11',
                'subsection_code' => 'SECONDARY_SENIOR',
                'name_en' => 'Grade 11',
                'order_no' => 11,
            ],
            [
                'grade_code' => 'GRADE_12',
                'subsection_code' => 'SECONDARY_SENIOR',
                'name_en' => 'Grade 12',
                'order_no' => 12,
            ],
            [
                'grade_code' => 'GRADE_13',
                'subsection_code' => 'SECONDARY_SENIOR',
                'name_en' => 'Grade 13',
                'order_no' => 13,
            ],
        ];

        foreach ($grades as $grade) {
            $subsectionId = $subsectionsByCode[$grade['subsection_code']] ?? null;

            MasterGrade::updateOrCreate(
                ['grade_code' => $grade['grade_code']],
                [
                    'subsection_id' => $subsectionId,
                    'name_en' => $grade['name_en'] ?? null,
                    'name_ta' => $grade['name_ta'] ?? null,
                    'name_si' => $grade['name_si'] ?? null,
                    'name_ta_ttf' => $grade['name_ta_ttf'] ?? null,
                    'name_si_ttf' => $grade['name_si_ttf'] ?? null,
                    'order_no' => $grade['order_no'] ?? null,
                    'status' => 'active',
                    'created_by' => $adminId,
                    'updated_by' => $adminId,
                    'deleted_by' => null,
                ]
            );
        }
    }
}
