<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PortFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->unique()->city() . ' Port',
            'country' => $this->faker->country(),
            'coordinates' => $this->faker->latitude() . ', ' . $this->faker->longitude(),
            'docking_capacity' => $this->faker->numberBetween(10, 100),
            'customs_authorized' => $this->faker->boolean(70),
            'is_active' => $this->faker->boolean(90),
        ];
    }
}

