<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\MasterAcademicYear>
 */
class MasterAcademicYearFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $year = (int) $this->faker->unique()->numberBetween(2018, 2030);

        $start = Carbon::create($year, 1, 1);
        $end = Carbon::create($year, 12, 31);

        return [
            'year_code' => sprintf('AY-%d', $year),
            'name_en' => sprintf('%d Academic Year', $year),
            'name_ta' => null,
            'name_si' => null,
            'name_ta_ttf' => null,
            'name_si_ttf' => null,
            'start_date' => $start,
            'end_date' => $end,
            'status' => 'planned',
        ];
    }
}
