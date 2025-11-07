<?php

namespace Database\Factories\Plan;

use App\Models\Plan\PlanActivity;
use App\Models\Plan\PlanOutput;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<PlanActivity>
 */
class PlanActivityFactory extends Factory
{
    protected $model = PlanActivity::class;

    public function definition(): array
    {
        $title = $this->faker->unique()->sentence(5);

        return [
            'output_id' => PlanOutput::factory(),
            'code' => Str::upper(Str::random(8)),
            'title_en' => $title,
            'expense_code' => $this->faker->optional()->bothify('EXP-###'),
            'income_code' => $this->faker->optional()->bothify('INC-###'),
            'responsibility' => $this->faker->optional()->name(),
            'status' => $this->faker->randomElement(['draft', 'active']),
            'order_no' => $this->faker->numberBetween(1, 250),
        ];
    }
}
