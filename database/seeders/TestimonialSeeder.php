<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Testimonial::insert([
            [
                'name' => 'Sarah & Michael Stone',
                'designation' => 'Homeowners',
                'testimonial' => 'Impressive service! I had a micro-needling facial. I was nervous about the unknown skill level of the esthetician. Ruby has skilled hands and knows what she is doing. My skin felt tight and really clean afterwards. I highly recommend a series of these. I am 65 and rarely experience such great customer service and results. I am also a cosmetologist who performed facials for three years, so I am extra critical. You are in good hands with Ruby.',
                'image' => 'backend/images/testimonial.jpg',
                'created_at' => now(),
            ],
        ]);
    }
}
