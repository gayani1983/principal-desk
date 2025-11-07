<?php

namespace Database\Factories;

use App\Models\MasterSchool;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\MasterSchool>
 */
class MasterSchoolFactory extends Factory
{
    protected $model = MasterSchool::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $code = strtoupper(Str::random(6));

        return [
            'school_code' => $code,
            'name_en' => $this->faker->company(),
            'name_ta' => null,
            'name_si' => null,
            'name_ta_ttf' => null,
            'name_si_ttf' => null,
            'address_en' => $this->faker->address(),
            'address_ta' => null,
            'address_si' => null,
            'address_ta_ttf' => null,
            'address_si_ttf' => null,
            'phone' => $this->faker->phoneNumber(),
            'email' => $this->faker->unique()->safeEmail(),
            'website' => $this->faker->optional()->url(),
            'logo_url' => null,
            'status' => $this->faker->randomElement(['active', 'inactive']),
            'created_by' => User::factory(),
            'updated_by' => null,
            'deleted_by' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
