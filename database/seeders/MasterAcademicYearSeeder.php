<?php

namespace Database\Seeders;

use App\Models\MasterAcademicYear;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class MasterAcademicYearSeeder extends Seeder
{
    public function run(): void
    {
        $adminId = User::query()->value('id');

        $years = [
            [
                'year_code' => 'AY-2023',
                'name_en' => 'Academic Year 2023',
                'start_date' => Carbon::create(2023, 1, 1),
                'end_date' => Carbon::create(2023, 12, 31),
                'status' => 'archived',
            ],
            [
                'year_code' => 'AY-2024',
                'name_en' => 'Academic Year 2024',
                'start_date' => Carbon::create(2024, 1, 1),
                'end_date' => Carbon::create(2024, 12, 31),
                'status' => now()->year === 2024 ? 'active' : 'archived',
            ],
            [
                'year_code' => 'AY-2025',
                'name_en' => 'Academic Year 2025',
                'start_date' => Carbon::create(2025, 1, 1),
                'end_date' => Carbon::create(2025, 12, 31),
                'status' => now()->year <= 2024 ? 'planned' : 'active',
            ],
        ];

        foreach ($years as $year) {
            MasterAcademicYear::updateOrCreate(
                ['year_code' => $year['year_code']],
                [
                    'name_en' => $year['name_en'] ?? null,
                    'name_ta' => $year['name_ta'] ?? null,
                    'name_si' => $year['name_si'] ?? null,
                    'name_ta_ttf' => $year['name_ta_ttf'] ?? null,
                    'name_si_ttf' => $year['name_si_ttf'] ?? null,
                    'start_date' => $year['start_date'],
                    'end_date' => $year['end_date'],
                    'status' => $year['status'] ?? 'planned',
                    'created_by' => $adminId,
                    'updated_by' => $adminId,
                    'deleted_by' => null,
                ]
            );
        }
    }
}
