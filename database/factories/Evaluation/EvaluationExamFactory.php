<?php

namespace Database\Factories\Evaluation;

use App\Models\Evaluation\EvaluationExam;
use App\Models\Evaluation\EvaluationExamType;
use App\Models\MasterAcademicYear;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EvaluationExam>
 */
class EvaluationExamFactory extends Factory
{
    protected $model = EvaluationExam::class;

    public function definition(): array
    {
        return [
            'academic_year_id' => MasterAcademicYear::factory(),
            'exam_type_id' => EvaluationExamType::factory(),
            'name' => $this->faker->words(3, true),
            'exam_date' => $this->faker->dateTimeBetween('first day of January', 'last day of December'),
            'status' => $this->faker->randomElement(['scheduled', 'ongoing', 'completed', 'cancelled']),
        ];
    }
}
