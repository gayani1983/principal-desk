<?php

namespace Database\Factories\Plan;

use App\Models\Plan\PlanIncomeSource;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<PlanIncomeSource>
 */
class PlanIncomeSourceFactory extends Factory
{
    protected $model = PlanIncomeSource::class;

    public function definition(): array
    {
        $title = $this->faker->unique()->words(3, true);

        return [
            'code' => Str::upper('INC-'.Str::random(4)),
            'title_en' => Str::title($title),
            'description_en' => $this->faker->optional()->sentence(),
            'status' => $this->faker->randomElement(['draft', 'active']),
            'order_no' => $this->faker->numberBetween(1, 120),
        ];
    }
}
