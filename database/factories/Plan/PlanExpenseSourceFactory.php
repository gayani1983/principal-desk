<?php

namespace Database\Factories\Plan;

use App\Models\Plan\PlanExpenseSource;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<PlanExpenseSource>
 */
class PlanExpenseSourceFactory extends Factory
{
    protected $model = PlanExpenseSource::class;

    public function definition(): array
    {
        $title = $this->faker->unique()->words(3, true);

        return [
            'code' => Str::upper('EXP-'.Str::random(4)),
            'title_en' => Str::title($title),
            'description_en' => $this->faker->optional()->sentence(),
            'status' => $this->faker->randomElement(['draft', 'active']),
            'order_no' => $this->faker->numberBetween(1, 120),
        ];
    }
}
