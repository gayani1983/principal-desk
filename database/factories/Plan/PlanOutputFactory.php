<?php

namespace Database\Factories\Plan;

use App\Models\Plan\PlanOutcome;
use App\Models\Plan\PlanOutput;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<PlanOutput>
 */
class PlanOutputFactory extends Factory
{
    protected $model = PlanOutput::class;

    public function definition(): array
    {
        $title = $this->faker->unique()->sentence(4);

        return [
            'outcome_id' => PlanOutcome::factory(),
            'code' => Str::upper(Str::random(6)),
            'title_en' => $title,
            'status' => $this->faker->randomElement(['draft', 'active']),
            'order_no' => $this->faker->numberBetween(1, 200),
        ];
    }
}
