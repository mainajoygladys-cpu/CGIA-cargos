<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Cargo;

class CargoSeeder extends Seeder
{
    public function run(): void
    {
        // Create 200 fake cargo records
        Cargo::factory()->count(200)->create();
    }
}
