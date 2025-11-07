<?php

namespace Database\Factories\Evaluation;

use App\Models\Evaluation\EvaluationSbaAssignment;
use App\Models\Evaluation\EvaluationSbaMark;
use App\Models\MasterStudent;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EvaluationSbaMark>
 */
class EvaluationSbaMarkFactory extends Factory
{
    protected $model = EvaluationSbaMark::class;

    public function definition(): array
    {
        return [
            'sba_assignment_id' => EvaluationSbaAssignment::factory(),
            'student_id' => MasterStudent::factory(),
            'marks' => $this->faker->randomFloat(2, 0, 100),
            'remarks' => $this->faker->optional()->sentence(),
            'submission_date' => $this->faker->optional()->date(),
        ];
    }
}
