<?php

namespace Database\Factories;

use App\Models\MasterFamily;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\MasterStudent>
 */
class MasterStudentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'admission_no' => strtoupper(Str::random(6)),
            'nic_no' => strtoupper($this->faker->unique()->bothify('############')), // pseudo NIC
            'email' => $this->faker->unique()->safeEmail(),
            'phone' => $this->faker->phoneNumber(),
            'first_name_en' => $this->faker->firstName(),
            'first_name_ta' => null,
            'first_name_si' => null,
            'first_name_ta_ttf' => null,
            'first_name_si_ttf' => null,
            'last_name_en' => $this->faker->lastName(),
            'last_name_ta' => null,
            'last_name_si' => null,
            'last_name_ta_ttf' => null,
            'last_name_si_ttf' => null,
            'gender' => $this->faker->randomElement(['male', 'female', 'other']),
            'dob' => $this->faker->dateTimeBetween('-18 years', '-5 years')->format('Y-m-d'),
            'photo_url' => null,
            'family_id' => MasterFamily::factory(),
            'status' => $this->faker->randomElement(['active', 'inactive']),
        ];
    }
}
