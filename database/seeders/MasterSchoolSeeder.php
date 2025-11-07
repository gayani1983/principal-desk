<?php

namespace Database\Seeders;

use App\Models\MasterSchool;
use App\Models\User;
use Illuminate\Database\Seeder;

class MasterSchoolSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure there's at least one user to assign as creator/updater
        $admin = User::first() ?? User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
        ]);

        // Create 10 master schools and set created_by/updated_by to the admin user
        MasterSchool::factory()->count(10)->create([
            'created_by' => $admin->id,
            'updated_by' => $admin->id,
        ]);
    }
}
