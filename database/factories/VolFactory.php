<?php
namespace Database\Factories;

use App\Models\CompagnieAerienne;
use Illuminate\Database\Eloquent\Factories\Factory;

class VolFactory extends Factory
{
    public function definition(): array
    {
        return [
            'NumeroVol' => strtoupper(fake()->unique()->bothify('??###')),
            'Destination' => fake()->city(),
            'compagnie_id' => CompagnieAerienne::factory(),
        ];
    }
}
