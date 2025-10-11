<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::insert([
            [
                'name' => 'CONSULTATION',
                'created_at' => now(),
            ],
            [
                'name' => 'COSMETIC PROCEDURES',
                'created_at' => now(),
            ],
            [
                'name' => 'INJECTABLES',
                'created_at' => now(),
            ],
            [
                'name' => 'IV INFUSIONS',
                'created_at' => now(),
            ],
            [
                'name' => 'LASER HAIR REMOVAL',
                'created_at' => now(),
            ],
            [
                'name' => 'LASER TREATMENTS',
                'created_at' => now(),
            ],
             [
                'name' => 'RADIO FREQUENCY MICRONEEDLING',
                'created_at' => now(),
            ],
            [
                'name' => 'SKIN RESURFACING TIGHTENING',
                'created_at' => now(),
            ],

            [
                'name' => 'SKINCARE TREATMENTS',
                'created_at' => now(),
            ],

            [
                'name' => 'TATTOO REMOVAL',
                'created_at' => now(),
            ],
            [
                'name' => 'WELLNESS SERVICES',
                'created_at' => now(),
            ],
        ]);
    }
}
