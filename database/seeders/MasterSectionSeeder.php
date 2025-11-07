<?php

namespace Database\Seeders;

use App\Models\MasterSection;
use App\Models\User;
use Illuminate\Database\Seeder;

class MasterSectionSeeder extends Seeder
{
    public function run(): void
    {
        $adminId = User::query()->value('id');

        $sections = [
            [
                'section_code' => 'PRIMARY',
                'name_en' => 'Primary Section',
                'order_no' => 1,
            ],
            [
                'section_code' => 'SECONDARY',
                'name_en' => 'Secondary Section',
                'order_no' => 2,
            ],
        ];

        foreach ($sections as $section) {
            MasterSection::updateOrCreate(
                ['section_code' => $section['section_code']],
                array_merge($section, [
                    'status' => 'active',
                    'created_by' => $adminId,
                    'updated_by' => $adminId,
                    'deleted_by' => null,
                ])
            );
        }
    }
}
