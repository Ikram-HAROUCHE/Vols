<?php
namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CompagnieAerienneFactory extends Factory
{
    public function definition(): array
    {
        return [
            'Nom' => fake()->unique()->company(),
            'description' => fake()->sentence(),
        ];
    }
}
