<?php

namespace Database\Seeders;

use App\Models\User;
use Database\Seeders\Plan\PlanCatalogSeeder;
use Database\Seeders\Plan\PlanHierarchySeeder;
use Database\Seeders\Report\PlanSummaryReportSeeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::query()->firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => bcrypt('password'),
            ]
        );

        $this->call([
            MasterAcademicYearSeeder::class,
            MasterSubjectSeeder::class,
            MasterSchoolSeeder::class,
            MasterSectionSeeder::class,
            MasterSubsectionSeeder::class,
            MasterGradeSeeder::class,
            MasterDepartmentSeeder::class,
            MasterPostSeeder::class,
            MasterResourceSeeder::class,
            MasterClubSeeder::class,
            MasterFamilySeeder::class,
            MasterStudentSeeder::class,
            MasterStaffSeeder::class,
            AdminCurriculumSeeder::class,
            PlanCatalogSeeder::class,
            PlanHierarchySeeder::class,
            PlanSummaryReportSeeder::class,
        ]);
    }
}
