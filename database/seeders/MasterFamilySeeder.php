<?php

namespace Database\Seeders;

use App\Models\MasterFamily;
use App\Models\User;
use Illuminate\Database\Seeder;

class MasterFamilySeeder extends Seeder
{
    public function run(): void
    {
        $adminId = User::query()->value('id');

        $families = [
            [
                'family_code' => 'FAM-SMITH',
                'family_name_en' => 'Smith Family',
                'contact_name_en' => 'John Smith',
                'contact_phone' => '+94 71 123 4567',
                'contact_email' => 'john.smith@example.com',
                'address_en' => '123 Main Street, Colombo',
            ],
            [
                'family_code' => 'FAM-PERERA',
                'family_name_en' => 'Perera Family',
                'contact_name_en' => 'Anura Perera',
                'contact_phone' => '+94 72 987 6543',
                'contact_email' => 'anura.perera@example.com',
                'address_en' => '456 Lake Road, Kandy',
            ],
        ];

        foreach ($families as $family) {
            MasterFamily::updateOrCreate(
                ['family_code' => $family['family_code']],
                [
                    'family_name_en' => $family['family_name_en'] ?? null,
                    'family_name_ta' => $family['family_name_ta'] ?? null,
                    'family_name_si' => $family['family_name_si'] ?? null,
                    'family_name_ta_ttf' => $family['family_name_ta_ttf'] ?? null,
                    'family_name_si_ttf' => $family['family_name_si_ttf'] ?? null,
                    'contact_name_en' => $family['contact_name_en'] ?? null,
                    'contact_name_ta' => $family['contact_name_ta'] ?? null,
                    'contact_name_si' => $family['contact_name_si'] ?? null,
                    'contact_name_ta_ttf' => $family['contact_name_ta_ttf'] ?? null,
                    'contact_name_si_ttf' => $family['contact_name_si_ttf'] ?? null,
                    'contact_phone' => $family['contact_phone'] ?? null,
                    'contact_email' => $family['contact_email'] ?? null,
                    'address_en' => $family['address_en'] ?? null,
                    'address_ta' => $family['address_ta'] ?? null,
                    'address_si' => $family['address_si'] ?? null,
                    'address_ta_ttf' => $family['address_ta_ttf'] ?? null,
                    'address_si_ttf' => $family['address_si_ttf'] ?? null,
                    'status' => 'active',
                    'created_by' => $adminId,
                    'updated_by' => $adminId,
                    'deleted_by' => null,
                ]
            );
        }
    }
}
