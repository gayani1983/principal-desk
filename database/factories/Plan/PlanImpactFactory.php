<?php

namespace Database\Factories\Plan;

use App\Models\Plan\PlanComponent;
use App\Models\Plan\PlanImpact;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<PlanImpact>
 */
class PlanImpactFactory extends Factory
{
    protected $model = PlanImpact::class;

    public function definition(): array
    {
        $title = $this->faker->unique()->sentence(4);

        return [
            'component_id' => PlanComponent::factory(),
            'code' => (string) Str::of($title)->slug('_')->upper()->substr(0, 50),
            'title_en' => $title,
            'status' => $this->faker->randomElement(['draft', 'active']),
            'order_no' => $this->faker->numberBetween(1, 120),
        ];
    }
}
