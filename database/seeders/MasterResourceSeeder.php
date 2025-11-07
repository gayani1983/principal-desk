<?php

namespace Database\Seeders;

use App\Models\MasterResource;
use App\Models\User;
use Illuminate\Database\Seeder;

class MasterResourceSeeder extends Seeder
{
    public function run(): void
    {
        $adminId = User::query()->value('id');

        $resources = [
            [
                'resource_code' => 'LAB-CHEM',
                'type' => 'lab',
                'name_en' => 'Chemistry Lab',
                'location_en' => 'Science Block - First Floor',
                'capacity' => 40,
            ],
            [
                'resource_code' => 'HALL-MAIN',
                'type' => 'hall',
                'name_en' => 'Main Assembly Hall',
                'location_en' => 'Central Building',
                'capacity' => 500,
            ],
            [
                'resource_code' => 'LIBRARY',
                'type' => 'room',
                'name_en' => 'School Library',
                'location_en' => 'Ground Floor',
                'capacity' => 150,
            ],
        ];

        foreach ($resources as $resource) {
            MasterResource::updateOrCreate(
                ['resource_code' => $resource['resource_code']],
                [
                    'school_id' => $resource['school_id'] ?? null,
                    'type' => $resource['type'] ?? 'room',
                    'name_en' => $resource['name_en'] ?? null,
                    'name_ta' => $resource['name_ta'] ?? null,
                    'name_si' => $resource['name_si'] ?? null,
                    'name_ta_ttf' => $resource['name_ta_ttf'] ?? null,
                    'name_si_ttf' => $resource['name_si_ttf'] ?? null,
                    'location_en' => $resource['location_en'] ?? null,
                    'location_ta' => $resource['location_ta'] ?? null,
                    'location_si' => $resource['location_si'] ?? null,
                    'location_ta_ttf' => $resource['location_ta_ttf'] ?? null,
                    'location_si_ttf' => $resource['location_si_ttf'] ?? null,
                    'capacity' => $resource['capacity'] ?? null,
                    'status' => 'active',
                    'created_by' => $adminId,
                    'updated_by' => $adminId,
                    'deleted_by' => null,
                ]
            );
        }
    }
}
