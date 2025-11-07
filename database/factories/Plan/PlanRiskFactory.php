<?php

namespace Database\Factories\Plan;

use App\Models\Plan\PlanRisk;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<PlanRisk>
 */
class PlanRiskFactory extends Factory
{
    protected $model = PlanRisk::class;

    public function definition(): array
    {
        $title = $this->faker->unique()->sentence(3);

        return [
            'risk_code' => Str::upper('RISK-'.Str::random(4)),
            'name_en' => $title,
            'category' => $this->faker->randomElement(['Operational', 'Financial', 'Strategic']),
            'description_en' => $this->faker->optional()->paragraph(),
            'mitigation_en' => $this->faker->optional()->sentence(12),
            'mitigation_ta' => null,
            'mitigation_si' => null,
            'mitigation_ta_ttf' => null,
            'mitigation_si_ttf' => null,
            'status' => $this->faker->randomElement(['draft', 'active']),
            'order_no' => $this->faker->numberBetween(1, 120),
        ];
    }
}
