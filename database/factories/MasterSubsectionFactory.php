<?php

namespace Database\Factories;

use App\Models\MasterSection;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\MasterSubsection>
 */
class MasterSubsectionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'subsection_code' => $this->faker->unique()->bothify('SUBSEC-###'),
            'section_id' => MasterSection::factory(),
            'name_en' => $this->faker->unique()->sentence(2),
            'name_ta' => null,
            'name_si' => null,
            'name_ta_ttf' => null,
            'name_si_ttf' => null,
            'order_no' => $this->faker->numberBetween(1, 50),
            'status' => 'active',
        ];
    }
}
