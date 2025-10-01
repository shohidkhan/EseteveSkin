<?php

namespace Database\Seeders;

use App\Models\AfterBeforeCategory;
use App\Models\AfterBeforeGallery;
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
            [
                'category_name' => 'Dermal Fillers',
                'created_at' => now(),
            ],
            [
                'category_name' => 'Emsculpt Neo',
                'created_at' => now(),
            ],
            [
                'category_name' => 'PDO Thread Lift',
                'created_at' => now(),
            ],
            [
                'category_name' => 'PDO Thread Neck Lift',
                'created_at' => now(),
            ],
            [
                'category_name' => 'PicoWay',
                'created_at' => now(),
            ],
            [
                'category_name' => 'Pigmented Spots',
                'created_at' => now(),
            ],
            [
                'category_name' => 'Under-Eye Rejuvenation',
                'created_at' => now(),
            ],
        ]);




        AfterBeforeGallery::insert([
            [
                'after_before_category_id' => 1,
                'image' => 'backend/images/lip_f.jpg',
                'created_at' => now(),
            ],
            [
                'after_before_category_id' => 2,
                'image' => 'backend/images/lip_fil.jpg',
                'created_at' => now(),
            ],
            [
                'after_before_category_id' => 3,
                'image' => 'backend/images/non_s.jpg',
                'created_at' => now(),
            ],
            [
                'after_before_category_id' => 4,
                'image' => 'backend/images/dermal_fil.jpg',
                'created_at' => now(),
            ],
            [
                'after_before_category_id' => 5,
                'image' => 'backend/images/emsculpt.jpg',
                'created_at' => now(),
            ],
            [
                'after_before_category_id' => 6,
                'image' => 'backend/images/pdo_lift.jpg',
                'created_at' => now(),
            ],
            [
                'after_before_category_id' => 7,
                'image' => 'backend/images/pdo_neck_lift.jpg',
                'created_at' => now(),
            ],
            [
                'after_before_category_id' => 8,
                'image' => 'backend/images/picoway.jpg',
                'created_at' => now(),
            ],
            [
                'after_before_category_id' => 9,
                'image' => 'backend/images/pigmented_spots.jpg',
                'created_at' => now(),
            ],
            [
                'after_before_category_id' => 9,
                'image' => 'backend/images/rejuvenation.jpg',
                'created_at' => now(),
            ],
        ]);
    }
}
