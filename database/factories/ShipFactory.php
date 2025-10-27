<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ShipFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->unique()->company() . ' Vessel',
            'registration_number' => strtoupper($this->faker->bothify('SH-####')),
            'capacity_in_tonnes' => $this->faker->numberBetween(500, 20000),
            'type' => $this->faker->randomElement(['cargo','passenger','fishing','military',
                'icebreaker','barge']),
            'status' => $this->faker->randomElement(['active', 'under_maintenance']),
            'is_active' => $this->faker->boolean(90),
        ];
    }
}

