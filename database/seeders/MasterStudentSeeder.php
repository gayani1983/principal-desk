<?php

namespace Database\Seeders;

use App\Models\MasterFamily;
use App\Models\MasterStudent;
use App\Models\User;
use Illuminate\Database\Seeder;

class MasterStudentSeeder extends Seeder
{
    public function run(): void
    {
        $adminId = User::query()->value('id');

        $families = MasterFamily::query()->pluck('id', 'family_code')->toArray();

        $students = [
            [
                'admission_no' => 'ADM-001',
                'first_name_en' => 'Emily',
                'last_name_en' => 'Smith',
                'gender' => 'female',
                'family_code' => 'FAM-SMITH',
            ],
            [
                'admission_no' => 'ADM-002',
                'first_name_en' => 'Liam',
                'last_name_en' => 'Smith',
                'gender' => 'male',
                'family_code' => 'FAM-SMITH',
            ],
            [
                'admission_no' => 'ADM-003',
                'first_name_en' => 'Nadeesha',
                'last_name_en' => 'Perera',
                'gender' => 'female',
                'family_code' => 'FAM-PERERA',
            ],
        ];

        foreach ($students as $student) {
            MasterStudent::updateOrCreate(
                ['admission_no' => $student['admission_no']],
                [
                    'nic_no' => $student['nic_no'] ?? null,
                    'email' => $student['email'] ?? null,
                    'phone' => $student['phone'] ?? null,
                    'first_name_en' => $student['first_name_en'] ?? null,
                    'first_name_ta' => $student['first_name_ta'] ?? null,
                    'first_name_si' => $student['first_name_si'] ?? null,
                    'first_name_ta_ttf' => $student['first_name_ta_ttf'] ?? null,
                    'first_name_si_ttf' => $student['first_name_si_ttf'] ?? null,
                    'last_name_en' => $student['last_name_en'] ?? null,
                    'last_name_ta' => $student['last_name_ta'] ?? null,
                    'last_name_si' => $student['last_name_si'] ?? null,
                    'last_name_ta_ttf' => $student['last_name_ta_ttf'] ?? null,
                    'last_name_si_ttf' => $student['last_name_si_ttf'] ?? null,
                    'gender' => $student['gender'] ?? null,
                    'dob' => $student['dob'] ?? null,
                    'photo_url' => $student['photo_url'] ?? null,
                    'family_id' => $student['family_code'] ? ($families[$student['family_code']] ?? null) : null,
                    'status' => 'active',
                    'created_by' => $adminId,
                    'updated_by' => $adminId,
                    'deleted_by' => null,
                ]
            );
        }
    }
}
