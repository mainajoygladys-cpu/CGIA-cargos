<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Crew;

class CrewSeeder extends Seeder
{
    public function run(): void
    {
        Crew::factory()->count(60)->create();
    }
}

