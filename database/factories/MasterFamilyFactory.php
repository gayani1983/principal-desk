<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\MasterFamily>
 */
class MasterFamilyFactory extends Factory
{
    public function definition(): array
    {
        $code = strtoupper($this->faker->unique()->bothify('FAM-###'));

        return [
            'family_code' => $code,
            'family_name_en' => $this->faker->lastName(),
            'family_name_ta' => null,
            'family_name_si' => null,
            'family_name_ta_ttf' => null,
            'family_name_si_ttf' => null,
            'contact_name_en' => $this->faker->name(),
            'contact_name_ta' => null,
            'contact_name_si' => null,
            'contact_name_ta_ttf' => null,
            'contact_name_si_ttf' => null,
            'contact_phone' => $this->faker->phoneNumber(),
            'contact_email' => $this->faker->unique()->safeEmail(),
            'address_en' => $this->faker->address(),
            'address_ta' => null,
            'address_si' => null,
            'address_ta_ttf' => null,
            'address_si_ttf' => null,
            'status' => $this->faker->randomElement(['active', 'inactive']),
        ];
    }
}
