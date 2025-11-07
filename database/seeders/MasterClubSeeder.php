<?php

namespace Database\Seeders;

use App\Models\MasterClub;
use App\Models\User;
use Illuminate\Database\Seeder;

class MasterClubSeeder extends Seeder
{
    public function run(): void
    {
        $adminId = User::query()->value('id');

        $clubs = [
            [
                'club_code' => 'SCIENCE',
                'title_en' => 'Science Club',
                'description_en' => 'Promotes scientific inquiry and experiments.',
            ],
            [
                'club_code' => 'DRAMA',
                'title_en' => 'Drama Club',
                'description_en' => 'Encourages theatrical performances and arts.',
            ],
            [
                'club_code' => 'SPORTS',
                'title_en' => 'Sports Club',
                'description_en' => 'Coordinates inter-school sports and fitness events.',
            ],
        ];

        foreach ($clubs as $club) {
            MasterClub::updateOrCreate(
                ['club_code' => $club['club_code']],
                [
                    'title_en' => $club['title_en'] ?? null,
                    'title_ta' => $club['title_ta'] ?? null,
                    'title_si' => $club['title_si'] ?? null,
                    'title_ta_ttf' => $club['title_ta_ttf'] ?? null,
                    'title_si_ttf' => $club['title_si_ttf'] ?? null,
                    'description_en' => $club['description_en'] ?? null,
                    'description_ta' => $club['description_ta'] ?? null,
                    'description_si' => $club['description_si'] ?? null,
                    'description_ta_ttf' => $club['description_ta_ttf'] ?? null,
                    'description_si_ttf' => $club['description_si_ttf'] ?? null,
                    'status' => 'active',
                    'created_by' => $adminId,
                    'updated_by' => $adminId,
                    'deleted_by' => null,
                ]
            );
        }
    }
}
