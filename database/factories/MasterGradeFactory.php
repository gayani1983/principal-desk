<?php

namespace Database\Factories;

use App\Models\MasterSubsection;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\MasterGrade>
 */
class MasterGradeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'grade_code' => $this->faker->unique()->bothify('GRADE-###'),
            'subsection_id' => MasterSubsection::factory(),
            'name_en' => $this->faker->unique()->words(2, true),
            'name_ta' => null,
            'name_si' => null,
            'name_ta_ttf' => null,
            'name_si_ttf' => null,
            'order_no' => $this->faker->numberBetween(1, 100),
            'status' => 'active',
        ];
    }
}
