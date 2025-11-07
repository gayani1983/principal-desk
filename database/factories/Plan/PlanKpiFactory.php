<?php

namespace Database\Factories\Plan;

use App\Models\Plan\PlanKpi;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<PlanKpi>
 */
class PlanKpiFactory extends Factory
{
    protected $model = PlanKpi::class;

    public function definition(): array
    {
        $title = $this->faker->unique()->sentence(3);

        return [
            'kpi_code' => Str::upper('KPI-'.Str::random(5)),
            'name_en' => $title,
            'unit' => $this->faker->randomElement(['%', 'Count', 'Index']),
            'status' => $this->faker->randomElement(['draft', 'active']),
            'order_no' => $this->faker->numberBetween(1, 100),
        ];
    }
}
