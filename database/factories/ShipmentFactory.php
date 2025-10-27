<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Cargo;
use App\Models\Ship;
use App\Models\Port;

class ShipmentFactory extends Factory
{
    public function definition(): array
    {
        $origin = Port::inRandomOrder()->first() ?? Port::factory();
        $destination = Port::inRandomOrder()->where('id', '!=', optional($origin)->id)->first() ?? Port::factory();

        $departure = $this->faker->dateTimeBetween('-1 month', '+1 month');
        $arrivalEstimate = (clone $departure)->modify('+'.rand(2, 15).' days');

        return [
            'cargo_id' => Cargo::inRandomOrder()->first()->id ?? Cargo::factory(),
            'ship_id' => Ship::inRandomOrder()->first()->id ?? Ship::factory(),
            'origin_port_id' => $origin->id ?? Port::factory(),
            'destination_port_id' => $destination->id ?? Port::factory(),
            'departure_date' => $departure,
            'arrival_estimate' => $arrivalEstimate,
            'actual_arrival_date' => rand(0,1) ? $arrivalEstimate : null,
            'status' => $this->faker->randomElement(['pending', 'in_transit', 'delivered', 'delayed']),
            'is_active' => $this->faker->boolean(95),
        ];
    }
}

