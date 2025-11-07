<?php

namespace Database\Factories\Plan;

use App\Models\Plan\PlanImpact;
use App\Models\Plan\PlanOutcome;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<PlanOutcome>
 */
class PlanOutcomeFactory extends Factory
{
    protected $model = PlanOutcome::class;

    public function definition(): array
    {
        $title = $this->faker->unique()->sentence(5);

        return [
            'impact_id' => PlanImpact::factory(),
            'code' => (string) Str::of($title)->slug('_')->upper()->substr(0, 50),
            'title_en' => $title,
            'status' => $this->faker->randomElement(['draft', 'active']),
            'order_no' => $this->faker->numberBetween(1, 150),
        ];
    }
}
