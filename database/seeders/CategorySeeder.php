<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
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
                'name' => 'Health & Wellness',
                'created_at' => now(),
            ],
            [
                'name' => 'INJECTABLES',
                'created_at' => now(),
            ],
            [
                'name' => 'SKINCARE TREATMENTS',
                'created_at' => now(),
            ],
            [
                'name' => 'WELLNESS SERVICES',
                'created_at' => now(),
            ],
            [
                'name' => 'LASER HAIR REMOVAL',
                'created_at' => now(),
            ],
            [
                'name' => 'Iv infusions',
                'created_at' => now(),
            ],
            [
                'name' => 'TATTOO REMOVAL',
                'created_at' => now(),
            ],
            [
                'name' => 'RADIO FREQUENCY',
                'created_at' => now(),
            ],
        ]);
    }
}
