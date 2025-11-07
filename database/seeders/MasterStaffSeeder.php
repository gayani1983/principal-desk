<?php

namespace Database\Seeders;

use App\Models\MasterStaff;
use App\Models\User;
use Illuminate\Database\Seeder;

class MasterStaffSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminId = User::query()->value('id');

        MasterStaff::factory()->count(10)->create([
            'created_by' => $adminId,
            'updated_by' => $adminId,
        ]);

        MasterStaff::query()->first()?->update([
            'appointed_subject_id' => null,
            'type_of_appointment' => 'Permanent',
        ]);
    }
}
