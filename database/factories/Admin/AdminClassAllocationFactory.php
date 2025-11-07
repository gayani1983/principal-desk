<?php

namespace Database\Factories\Admin;

use App\Models\Admin\AdminClassAllocation;
use App\Models\MasterAcademicYear;
use App\Models\MasterGrade;
use App\Models\MasterResource;
use App\Models\MasterStaff;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AdminClassAllocation>
 */
class AdminClassAllocationFactory extends Factory
{
    protected $model = AdminClassAllocation::class;

    public function definition(): array
    {
        return [
            'class_code' => strtoupper($this->faker->unique()->bothify('CLS-###')),
            'grade_id' => MasterGrade::factory(),
            'academic_year_id' => MasterAcademicYear::factory(),
            'class_name' => $this->faker->words(2, true),
            'class_teacher_id' => MasterStaff::factory(),
            'max_students' => $this->faker->numberBetween(20, 40),
            'room_id' => MasterResource::factory(),
            'status' => 'active',
        ];
    }
}
