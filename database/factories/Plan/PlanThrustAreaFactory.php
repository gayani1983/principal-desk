<?php

namespace Database\Factories\Plan;

use App\Models\Plan\PlanThrustArea;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<PlanThrustArea>
 */
class PlanThrustAreaFactory extends Factory
{
    protected $model = PlanThrustArea::class;

    public function definition(): array
    {
        $title = $this->faker->unique()->words(3, true);

        return [
            'code' => (string) Str::of($title)->slug('_')->upper()->substr(0, 50),
            'title_en' => ucfirst($title),
            'description_en' => $this->faker->sentence(12),
            'status' => $this->faker->randomElement(['draft', 'active']),
            'order_no' => $this->faker->numberBetween(1, 50),
        ];
    }
}
