<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Client;

class CargoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'description' => $this->faker->sentence(6),
            'weight' => $this->faker->randomFloat(2, 10, 10000), // weight between 10–10000kg
            'volume' => $this->faker->randomFloat(2, 1, 100),    // volume in cubic meters
            'client_id' => Client::inRandomOrder()->first()->id ?? Client::factory(), // link to random client
            'cargo_type' => $this->faker->randomElement(['perishable', 'dangerous', 'general', 'other']),
            'is_active' => $this->faker->boolean(90), // 90% active
        ];
    }
}

