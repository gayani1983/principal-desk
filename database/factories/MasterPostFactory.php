<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\MasterPost>
 */
class MasterPostFactory extends Factory
{
    public function definition(): array
    {
        $code = strtoupper($this->faker->unique()->bothify('POST-###'));

        return [
            'post_code' => $code,
            'name_en' => $this->faker->jobTitle(),
            'name_ta' => null,
            'name_si' => null,
            'name_ta_ttf' => null,
            'name_si_ttf' => null,
            'description_en' => $this->faker->sentence(),
            'description_ta' => null,
            'description_si' => null,
            'description_ta_ttf' => null,
            'description_si_ttf' => null,
            'category' => $this->faker->randomElement(['leadership', 'administrative', 'support', 'other']),
            'order_no' => $this->faker->numberBetween(1, 20),
            'status' => $this->faker->randomElement(['active', 'inactive']),
        ];
    }
}
