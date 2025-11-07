<?php

namespace Database\Factories\Plan;

use App\Models\Plan\PlanDataSource;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<PlanDataSource>
 */
class PlanDataSourceFactory extends Factory
{
    protected $model = PlanDataSource::class;

    public function definition(): array
    {
        $title = $this->faker->unique()->company();

        return [
            'data_source_code' => Str::upper('DS-'.Str::random(4)),
            'name_en' => $title,
            'description_en' => $this->faker->optional()->paragraph(),
            'status' => $this->faker->randomElement(['draft', 'active']),
            'order_no' => $this->faker->numberBetween(1, 100),
        ];
    }
}
