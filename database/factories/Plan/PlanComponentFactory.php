<?php

namespace Database\Factories\Plan;

use App\Models\Plan\PlanComponent;
use App\Models\Plan\PlanThrustArea;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<PlanComponent>
 */
class PlanComponentFactory extends Factory
{
    protected $model = PlanComponent::class;

    public function definition(): array
    {
        $title = $this->faker->unique()->sentence(3);

        return [
            'thrust_area_id' => PlanThrustArea::factory(),
            'code' => (string) Str::of($title)->slug('_')->upper()->substr(0, 50),
            'title_en' => $title,
            'description_en' => $this->faker->sentence(15),
            'status' => $this->faker->randomElement(['draft', 'active']),
            'order_no' => $this->faker->numberBetween(1, 100),
        ];
    }
}
