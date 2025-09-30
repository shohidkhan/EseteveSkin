<?php

namespace Database\Seeders;

use App\Models\AfterBeforeCategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AfterBeforeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        AfterBeforeCategory::insert([
            [
                'category_name' => 'Lip Fillers',
                'created_at' => now(),
            ],
            [
                'category_name' => 'Lip Flip',
                'created_at' => now(),
            ],
            [
                'category_name' => 'Microneedling',
                'created_at' => now(),
            ],
            [
                'category_name' => 'Non-Surgical Rhinoplasty',
                'created_at' => now(),
            ],
            [
                'category_name' => 'Hair Restoration With PRP',
                'created_at' => now(),
            ],
        ]);
    }
}