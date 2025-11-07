<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\MasterDepartment>
 */
class MasterDepartmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $code = strtoupper($this->faker->unique()->bothify('DEPT-###'));

        return [
            'department_code' => $code,
            'name_en' => $this->faker->unique()->words(2, true),
            'name_ta' => null,
            'name_si' => null,
            'name_ta_ttf' => null,
            'name_si_ttf' => null,
            'description_en' => $this->faker->sentence(),
            'description_ta' => null,
            'description_si' => null,
            'description_ta_ttf' => null,
            'description_si_ttf' => null,
            'category' => $this->faker->randomElement(['administration', 'curriculum', 'co_curricular', 'other']),
            'status' => 'active',
        ];
    }
}
