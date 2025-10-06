<?php

namespace Database\Seeders;

use App\Enum\PageEnum;
use App\Enum\SectionEnum;
use App\Models\CMS;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CMSSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CMS::insert([
            [
                'page_name' => PageEnum::HOME,
                'section_name' => SectionEnum::HOME_BANNER,
                'title' => 'Aesthetic & Wellness in Perfect Harmony',
                'sub_title' => 'Estevez Aesthetics Medical Spa, Las Vegas, NV.',
                'description' => null,
                'image_url' => null,
                'background_image' => null,
                'before_image' => null,
                'after_image' => null,
            ],
            [
                'page_name' => PageEnum::HOME,
                'section_name' => SectionEnum::HOME_BANNERS,
                'title' => null,
                'sub_title' => null,
                'description' => null,
                'image_url' => null,
                'background_image' => '/backend/images/acne_banner-min.jpg',
                'before_image' => null,
                'after_image' => null,
            ],
            [
                'page_name' => PageEnum::HOME,
                'section_name' => SectionEnum::HOME_BANNERS,
                'title' => null,
                'sub_title' => null,
                'description' => null,
                'image_url' => null,
                'background_image' => '/backend/images/dye.jpg',
                'before_image' => null,
                'after_image' => null,
            ],
            [
                'page_name' => PageEnum::HOME,
                'section_name' => SectionEnum::HOME_BANNERS,
                'title' => null,
                'sub_title' => null,
                'description' => null,
                'image_url' => null,
                'background_image' => '/backend/images/bull_banner-min.jpg',
                'before_image' => null,
                'after_image' => null,
            ],
            [
                'page_name' => PageEnum::HOME,
                'section_name' => SectionEnum::HOME_POTENTIAL,
                'title' => 'Unleash Your True Potential',
                'sub_title' => 'Estevez Aeshtetics Las Vegas NV',
                'description' => 'At Estevez Aesthetics in Las Vegas, we combine advanced treatments with holistic
                    wellness to help you look and feel your best. Led by Dr. Roger Estevez, our team
                    offers personalized care that bridges health and beauty. Our services include
                    Morpheus8, Opus Plasma skin rejuvenation, and wellness options like hormone
                    therapy and IV infusions.',
                'image_url' => 'backend/images/potential.jpg',
                'before_image' => null,
                'after_image' => null,
                'background_image' => null,
            ],
            [
                'page_name' => PageEnum::HOME,
                'section_name' => SectionEnum::HOME_NAVIGATE,
                'title' => 'Navigate to Flawless Skin',
                'sub_title' => 'Esteves Aesthetics Featured Procedures',
                'description' => 'Wondering what treatment will help you achieve your desired look? Why not book a free consultation? You can even opt for a cool 3D photography session to capture your face and body. This way, you’ll get a clear idea of what to expect with some awesome "before" photos to kick off your aesthetic journey, and later, "after" photos to track your progress. Let’s make your aesthetic goals a reality!',
                'image_url' => null,
                 'before_image' => null,
                'after_image' => null,
                'background_image' => null,
            ],
            [
                'page_name' => PageEnum::HOME,
                'section_name' => SectionEnum::HOME_AFTER_BEFORE,
                'title' => 'The Art of Transformation',
                'sub_title' => 'before & after',
                'description' => "At Esteveza Aesthetics, transformation is more than just visual it's a journey toward renewed confidence and authentic beauty. Every image you see below reflects the subtle artistry, precision, and personalized care we pour into each treatment. Explore our gallery of real clients and real results, and discover the quiet power of expert refinement.",
                'image_url' => null,
                 'before_image' => null,
                'after_image' => null,
                'background_image' => null,
            ],
            [
                'page_name' => PageEnum::HOME,
                'section_name' => SectionEnum::HOME_AFTER_BEFORES,
                'title' => null,
                'sub_title' => null,
                'description' => null,
                'image_url' => null,
                'background_image' => null,
                'before_image' => 'backend/images/before.jpg',
                'after_image' => '/backend/images/after.jpg',
            ],
            [
                'page_name' => PageEnum::HOME,
                'section_name' => SectionEnum::HOME_AFTER_BEFORES,
                'title' => null,
                'sub_title' => null,
                'description' => null,
                'image_url' => null,
                'background_image' => null,
                'before_image' => 'backend/images/before.jpg',
                'after_image' => '/backend/images/after.jpg',
            ],
            [
                'page_name' => PageEnum::HOME,
                'section_name' => SectionEnum::HOME_AFTER_BEFORES,
                'title' => null,
                'sub_title' => null,
                'description' => null,
                'image_url' => null,
                'background_image' => null,
                'before_image' => 'backend/images/before.jpg',
                'after_image' => '/backend/images/after.jpg',
            ],
            [
                'page_name' => PageEnum::HOME,
                'section_name' => SectionEnum::HOME_WHY_CHOOSE,
                'title' => "Why choose us?",
                'sub_title' => "Nothing Basic About Esteves Aesthetics",
                'description' => "At Esteves Aesthetics, your beauty journey is our priority. We combine cutting-edge technology, proven techniques, and a personalized approach to deliver results that are both natural and transformative. Our commitment to safety, comfort, and excellence ensures every treatment is tailored to your unique needs. With a team of highly trained experts and a passion for helping you feel confident in your own skin, we’re not just enhancing your appearance we’re elevating your entire self-care experience.",
                'image_url' => "backend/images/home_choose.png",
                'background_image' => null,
                'before_image' => null,
                'after_image' => null,
            ],
            [
                'page_name' => PageEnum::HOME,
                'section_name' => SectionEnum::HOME_STUFF,
                'title' => "HELPFUL STUFF FOR PATIENTS",
                'sub_title' => "Clarity and Care for hour Aesthetic Choices",
                'description' => "At Estevez Aesthetics in Las Vegas, we combine advanced treatments with holistic
                wellness to help you look and feel your best. Led by Dr. Roger Estevez, our team
                offers personalized care that bridges health and beauty. Our services include
                Morpheus8, Opus Plasma skin rejuvenation, and wellness options like hormone
                therapy and IV infusions.",
                'image_url' => "backend/images/helpful_stuff.jpg",
                'background_image' => null,
                'before_image' => null,
                'after_image' => null,
            ],
        ]);
    }
}
