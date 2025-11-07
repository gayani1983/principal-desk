<?php

namespace Database\Factories\Evaluation;

use App\Models\Evaluation\EvaluationExamType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EvaluationExamType>
 */
class EvaluationExamTypeFactory extends Factory
{
    protected $model = EvaluationExamType::class;

    public function definition(): array
    {
        return [
            'code' => strtoupper($this->faker->unique()->bothify('EX##')),
            'name_en' => $this->faker->unique()->words(3, true),
            'name_ta' => null,
            'name_si' => null,
            'status' => $this->faker->randomElement(['active', 'inactive']),
        ];
    }
}
