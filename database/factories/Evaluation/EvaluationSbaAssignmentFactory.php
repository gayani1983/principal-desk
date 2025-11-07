<?php

namespace Database\Factories\Evaluation;

use App\Models\Admin\AdminClassAllocation;
use App\Models\Evaluation\EvaluationSbaAssignment;
use App\Models\MasterAcademicYear;
use App\Models\MasterSubject;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EvaluationSbaAssignment>
 */
class EvaluationSbaAssignmentFactory extends Factory
{
    protected $model = EvaluationSbaAssignment::class;

    public function definition(): array
    {
        return [
            'academic_year_id' => MasterAcademicYear::factory(),
            'class_allocation_id' => AdminClassAllocation::factory(),
            'subject_id' => MasterSubject::factory(),
            'name' => $this->faker->words(3, true),
            'description' => $this->faker->optional()->paragraph(),
            'max_marks' => $this->faker->randomFloat(2, 10, 100),
            'due_date' => $this->faker->optional()->date(),
        ];
    }
}
