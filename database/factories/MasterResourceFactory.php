<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\MasterResource>
 */
class MasterResourceFactory extends Factory
{
    public function definition(): array
    {
        $code = strtoupper($this->faker->unique()->bothify('RES-###'));

        return [
            'resource_code' => $code,
            'school_id' => null,
            'type' => $this->faker->randomElement(['room', 'lab', 'hall', 'equipment', 'vehicle', 'other']),
            'name_en' => $this->faker->words(3, true),
            'name_ta' => null,
            'name_si' => null,
            'name_ta_ttf' => null,
            'name_si_ttf' => null,
            'location_en' => $this->faker->streetAddress(),
            'location_ta' => null,
            'location_si' => null,
            'location_ta_ttf' => null,
            'location_si_ttf' => null,
            'capacity' => $this->faker->numberBetween(10, 200),
            'status' => $this->faker->randomElement(['active', 'maintenance', 'inactive']),
        ];
    }
}
