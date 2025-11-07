<?php

namespace Database\Seeders;

use App\Models\MasterDepartment;
use App\Models\User;
use Illuminate\Database\Seeder;

class MasterDepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $adminId = User::query()->value('id');

        $departments = [
            [
                'department_code' => 'ADMIN',
                'name_en' => 'Administration',
                'description_en' => 'Handles overall school administration and governance.',
                'category' => 'administration',
                'order' => 1,
            ],
            [
                'department_code' => 'CURR',
                'name_en' => 'Curriculum Development',
                'description_en' => 'Plans academic programs, curriculum, and instructional design.',
                'category' => 'curriculum',
                'order' => 2,
            ],
            [
                'department_code' => 'COCURR',
                'name_en' => 'Co-Curricular Activities',
                'description_en' => 'Coordinates sports, cultural, and club activities.',
                'category' => 'co_curricular',
                'order' => 3,
            ],
            [
                'department_code' => 'STUDENT',
                'name_en' => 'Student Services',
                'description_en' => 'Supports student welfare, counseling, and discipline.',
                'category' => 'other',
                'order' => 4,
            ],
        ];

        foreach ($departments as $department) {
            MasterDepartment::updateOrCreate(
                ['department_code' => $department['department_code']],
                [
                    'name_en' => $department['name_en'] ?? null,
                    'name_ta' => $department['name_ta'] ?? null,
                    'name_si' => $department['name_si'] ?? null,
                    'name_ta_ttf' => $department['name_ta_ttf'] ?? null,
                    'name_si_ttf' => $department['name_si_ttf'] ?? null,
                    'description_en' => $department['description_en'] ?? null,
                    'description_ta' => $department['description_ta'] ?? null,
                    'description_si' => $department['description_si'] ?? null,
                    'description_ta_ttf' => $department['description_ta_ttf'] ?? null,
                    'description_si_ttf' => $department['description_si_ttf'] ?? null,
                    'category' => $department['category'] ?? 'administration',
                    'status' => 'active',
                    'created_by' => $adminId,
                    'updated_by' => $adminId,
                    'deleted_by' => null,
                ]
            );
        }
    }
}
