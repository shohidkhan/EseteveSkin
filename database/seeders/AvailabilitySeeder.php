<?php

namespace Database\Seeders;

use App\Models\Availability;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AvailabilitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Availability::insert([
            [
                'treatment_id' => 6,
                'date' => "2025-10-14",
            ],
            [
                'treatment_id' => 2,
                'date' => "2025-10-14",
            ],
            [
                'treatment_id' => 6,
                'date' => "2025-10-15",
            ],
        ]);
    }
}
