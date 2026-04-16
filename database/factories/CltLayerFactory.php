<?php

namespace Database\Factories;

use App\Models\CltLayer;
use Illuminate\Database\Eloquent\Factories\Factory;

class CltLayerFactory extends Factory
{
    protected $model = CltLayer::class;

    public function definition(): array
    {
        return [
            'layer_order' => fake()->numberBetween(1, 10),
            'thickness' => fake()->randomFloat(4, 10, 100),
            'width' => fake()->randomFloat(4, 50, 500),
            'angle' => fake()->randomElement([0, 45, 90, -45]),
        ];
    }
}
