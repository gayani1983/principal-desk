<?php

namespace Database\Factories;

use App\Models\MasterStaff;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\MasterStaff>
 */
class MasterStaffFactory extends Factory
{
    protected $model = MasterStaff::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $gender = $this->faker->randomElement(['male', 'female']);
        $firstName = $this->faker->firstName($gender);
        $lastName = $this->faker->lastName();

        return [
            'emp_no' => 'T'.$this->faker->unique()->numberBetween(100, 999),
            'nic_no' => $this->faker->unique()->numerify('9########V'),
            'email' => strtolower($firstName.'.'.$lastName).'@ktmv.lk',
            'phone' => '07'.$this->faker->numberBetween(10000000, 99999999),

            'first_name_en' => $firstName,
            'first_name_ta' => 'பெயர்_'.$firstName,
            'first_name_si' => 'නම_'.$firstName,
            'first_name_ta_ttf' => 'TTF_'.$firstName,
            'first_name_si_ttf' => 'TTF_'.$firstName,

            'last_name_en' => $lastName,
            'last_name_ta' => 'கடைசி_'.$lastName,
            'last_name_si' => 'අවසන්_'.$lastName,
            'last_name_ta_ttf' => 'TTF_'.$lastName,
            'last_name_si_ttf' => 'TTF_'.$lastName,

            'gender' => $gender,
            'dob' => $this->faker->dateTimeBetween('-60 years', '-25 years')->format('Y-m-d'),
            'appointed_subject_id' => $this->faker->numberBetween(1, 10),
            'type_of_appointment' => $this->faker->randomElement(['Permanent', 'Temporary', 'Contract']),
            'photo_url' => '/storage/photos/'.strtolower($firstName).'.jpg',
            'status' => $this->faker->randomElement(['active', 'inactive']),
            'created_by' => 1,
            'updated_by' => 1,
        ];
    }
}
