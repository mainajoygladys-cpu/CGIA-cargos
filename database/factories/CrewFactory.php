<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Ship;

class CrewFactory extends Factory
{
    public function definition(): array
    {
        return [
            'first_name' => $this->faker->firstName(),
            'last_name' => $this->faker->lastName(),
            'role' => $this->faker->randomElement(['Captain', 'Engineer', 'Cook', 'Deckhand', 'First Officer']),
            'phone_number' => $this->faker->unique()->phoneNumber(),
            'nationality' => $this->faker->country(),
            'ship_id' => Ship::inRandomOrder()->first()->id ?? Ship::factory(),
            'is_active' => $this->faker->boolean(85),
        ];
    }
}

