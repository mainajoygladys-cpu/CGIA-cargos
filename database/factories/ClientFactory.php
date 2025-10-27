<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ClientFactory extends Factory
{
    public function definition(): array
    {
       return [
    'first_name' => $this->faker->firstName(),
    'last_name' => $this->faker->lastName(),
    'email_address' => $this->faker->unique()->safeEmail(),
    'phone_number' => $this->faker->unique()->phoneNumber(),
    'is_active' => true,
];

    }
}
