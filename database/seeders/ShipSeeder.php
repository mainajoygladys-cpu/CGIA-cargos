<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Ship;

class ShipSeeder extends Seeder
{
    public function run(): void
    {
        Ship::factory()->count(20)->create();
    }
}
