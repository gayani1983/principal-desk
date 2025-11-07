<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\MasterClub>
 */
class MasterClubFactory extends Factory
{
    public function definition(): array
    {
        $code = strtoupper($this->faker->unique()->bothify('CLUB-###'));

        return [
            'club_code' => $code,
            'title_en' => $this->faker->words(3, true),
            'title_ta' => null,
            'title_si' => null,
            'title_ta_ttf' => null,
            'title_si_ttf' => null,
            'description_en' => $this->faker->sentence(),
            'description_ta' => null,
            'description_si' => null,
            'description_ta_ttf' => null,
            'description_si_ttf' => null,
            'status' => $this->faker->randomElement(['active', 'inactive']),
        ];
    }
}
