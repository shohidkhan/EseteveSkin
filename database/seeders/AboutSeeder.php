<?php

namespace Database\Seeders;

use App\Models\CMS;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AboutSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CMS::insert([
            [
                'page_name' => 'about',
                'section_name' => 'about_how_it_works',
                'title' => 'Your Team Of Aesthetic Experts In The Heart Of Las Vegas',
                'sub_title' => null,
                'description' => '<p>In the dynamic field of aesthetics, the skill and passion of the practitioner make all the difference. Our Las Vegas team is a perfect mix of talent and expertise, led by Dr. Roger Estevez and featuring the talented aesthetician Ruby Mendez. Ruby, known for her meticulous care and artistic touch in treatments, alongside our skilled professionals, is not just versed in the latest aesthetic technologies like laser skin rejuvenation and non-surgical treatments; they’re artists who view each client as a unique canvas.<br><br>Our approach is holistic and personal. We see beyond the treatments, focusing on how they enhance your overall well-being. Services like Botox, dermal fillers, advanced body sculpting, custom facials, and chemical peels are more than procedures they are tools to help you reflect your inner beauty on the outside.</p>',
                'image_url' => '/frontend/about.jpg'
            ],
            [
                'page_name' => 'about',
                'section_name' => 'about_beginning',
                'title' => 'How We Were Founded',
                'sub_title' => null,
                'description' => '<p>Estevez Aesthetics was born from Jenn Estevez’s passion for combining advanced aesthetic care with a deeply personal touch. With years of experience in the beauty and wellness industry, Jenn saw a need for a space where clients could receive not only effective treatments, but also genuine guidance and support. She envisioned a boutique practice where results would be natural, care would be honest, and each person’s journey would be truly respected.<br>From the beginning, her mission was to offer more than just cosmetic enhancements—she aimed to build confidence, educate clients, and create a welcoming environment rooted in trust and transparency. What started as a solo vision has now grown into a trusted name in aesthetic care, proudly helping people look and feel their best every day.</p>',
                'image_url' => '/frontend/about.jpg'
            ],
            [
                'page_name' => 'about',
                'section_name' => 'about_vision',
                'title' => 'Vision',
                'sub_title' => 'Discover Estevez Aesthetics Medical Spa In Las Vegas, NV',
                'description' => '<p>Welcome to Estevez Aesthetics, a hidden gem in the heart of Las Vegas, NV, where your beauty and wellness dreams come true. We’re more than just a clinic; we’re your partners in the journey to self-enhancement. Whether you’re exploring Botox injections for a youthful glow, seeking the natural lift of dermal fillers, intrigued by the transformative powers of Morpheus8 and body sculpting, or looking to rejuvenate your skin with custom facials and chemical peels, we offer a bespoke service tailored just for you.<br><br>Step into our world, and you’ll feel it instantly: a vibe of sophistication blended with the warmth of a close-knit team. We don’t just offer treatments; we offer experiences. From our cozy lobby to our private treatment rooms, every corner of Estevez Aesthetics is designed with your comfort and confidentiality.</p>',
                'image_url' => null
            ],
            [
                'page_name' => 'about',
                'section_name' => 'about_doctor',
                'title' => 'Meet Dr. Roger Estevez',
                'sub_title' => null,
                'description' => '<p>Dr. Roger Estevez, a seasoned medical professional with over 20 years of experience, is a cornerstone of Estevez Aesthetics. An honored graduate of the University of Medical Sciences Carlos J Finlay in Camaguey, Dr. Estevez brings a deep understanding of internal medicine to the world of medical aesthetics. His unique ability to bridge health and beauty ensures that our clients not only look their best but feel their best, too. Under his expert guidance, Estevez Aesthetics provides a holistic approach to aesthetic treatments, tailoring each experience to individual needs and focusing on natural beauty and overall well-being.<br><br>Your journey to beauty and wellness deserves the expertise and personalized attention Estevez Aesthetics offers. We’re here to realize your aesthetic aspirations. Let’s embark on this journey together.</p>',
                'image_url' => '/frontend/dr.jpg',
            ],
        ]);
    }
}
