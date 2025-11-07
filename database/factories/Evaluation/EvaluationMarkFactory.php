<?php

namespace Database\Factories\Evaluation;

use App\Models\Evaluation\EvaluationExamSchedule;
use App\Models\Evaluation\EvaluationMark;
use App\Models\MasterStudent;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EvaluationMark>
 */
class EvaluationMarkFactory extends Factory
{
    protected $model = EvaluationMark::class;

    public function definition(): array
    {
        return [
            'exam_schedule_id' => EvaluationExamSchedule::factory(),
            'student_id' => MasterStudent::factory(),
            'marks' => $this->faker->randomFloat(2, 0, 100),
            'is_absent' => false,
            'remarks' => $this->faker->optional()->sentence(),
        ];
    }
}
