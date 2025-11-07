<?php

namespace Database\Seeders;

use App\Models\MasterSubject;
use App\Models\User;
use Illuminate\Database\Seeder;

class MasterSubjectSeeder extends Seeder
{
    public function run(): void
    {
        $adminId = User::query()->value('id');

        $defaults = [
            'name_ta' => null,
            'name_si' => null,
            'name_ta_ttf' => null,
            'name_si_ttf' => null,
            'short_name_ta' => null,
            'short_name_si' => null,
            'short_name_ta_ttf' => null,
            'short_name_si_ttf' => null,
            'subject_type' => 'core',
            'status' => 'active',
        ];

        $subjects = [
            [
                'subject_code' => 'MAT',
                'name_en' => 'Mathematics',
                'short_name_en' => 'Math',
            ],
            [
                'subject_code' => 'SCI',
                'name_en' => 'Science',
                'short_name_en' => 'Sci',
            ],
            [
                'subject_code' => 'ENG',
                'name_en' => 'English Language',
                'short_name_en' => 'English',
            ],
            [
                'subject_code' => 'ICT',
                'name_en' => 'Information & Communication Technology',
                'short_name_en' => 'ICT',
                'subject_type' => 'elective',
            ],
            [
                'subject_code' => 'ART',
                'name_en' => 'Art & Design',
                'short_name_en' => 'Art',
                'subject_type' => 'optional',
            ],
        ];

        foreach ($subjects as $subject) {
            $data = array_merge($defaults, $subject, [
                'name_en' => $subject['name_en'] ?? null,
                'short_name_en' => $subject['short_name_en'] ?? null,
                'created_by' => $adminId,
                'updated_by' => $adminId,
                'deleted_by' => null,
            ]);

            MasterSubject::updateOrCreate(
                ['subject_code' => $data['subject_code']],
                $data,
            );
        }
    }
}
