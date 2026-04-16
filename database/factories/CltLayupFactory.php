<?php

namespace Database\Factories;

use App\Models\CltLayup;
use Illuminate\Database\Eloquent\Factories\Factory;

class CltLayupFactory extends Factory
{
    protected $model = CltLayup::class;

    public function definition(): array
    {
        return [
            'name' => fake()->unique()->bothify('Layup-##?'),
        ];
    }
}
