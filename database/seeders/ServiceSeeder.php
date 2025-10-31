<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\ServiceFaq;
use App\Models\SubService;
use App\Models\SubServiceBenefit;
use App\Models\SubServiceCandidate;
use App\Models\SubServiceDetails;
use App\Models\SubServiceOption;
use App\Models\SubServiceProcedure;
use App\Models\SubServiceResult;
use App\Models\SubServiceTechnology;
use App\Models\SubServiceTestimonial;
use App\Models\SubServiceTreatment;
use App\Models\SubServiceType;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Service::insert([
            [
                'title' => 'Injectables & Filler',
                'image' => 'backend/images/suppliments_banner-min.jpg',
                'created_at' => now(),
            ],
            [
                'title' => 'Laser & Light Treatments',
                'image' => 'backend/images/suppliments_banner-min.jpg',
                'created_at' => now(),
            ],
            [
                'title' => 'Skin Rejuvenation',
                'image' => 'backend/images/suppliments_banner-min.jpg',
                'created_at' => now(),
            ],
            [
                'title' => 'Wellness & PRP',
                'image' => 'backend/images/suppliments_banner-min.jpg',
                'created_at' => now(),
            ],
            [
                'title' => 'Body Sculpting',
                'image' => 'backend/images/suppliments_banner-min.jpg',
                'created_at' => now(),
            ],
        ]);

        SubService::insert([
            // ────────────────────────────────────────────────────────────── 1. Botox
            [
                'banner_image' => 'backend/images/botox.jpg',
                'banner_text'  => 'Turn back the clock with confidence.',
                'created_at'   => now(),
                'description'  => 'Botox is one of the most popular and effective non-surgical treatments for reducing fine lines and wrinkles, helping you achieve a smoother, more youthful appearance. This FDA-approved injectable works by temporarily relaxing the underlying facial muscles that cause expression lines, such as frown lines, crow’s feet, and forehead creases. The result is a natural, refreshed look without the need for downtime or invasive procedures. The treatment is quick, typically taking just 10–15 minutes, and most patients can return to their normal activities immediately afterward. Botox not only softens existing lines but can also help prevent new wrinkles from forming, making it an excellent choice for both corrective and preventative care. Results generally become noticeable within a few days and can last three to four months, depending on individual factors. With precise application by skilled professionals, Botox delivers subtle, beautiful results that enhance your natural features and boost your confidence.',
                'is_after_before' => 0,
                'is_benefits'     => 1,
                'is_candidate'    => 1,
                'is_choose'       => 0,
                'is_consultation' => 1,
                'is_definition'   => 1,
                'is_difference'   => 0,
                'is_faq'          => 1,
                'is_how_works'    => 0,
                'is_option'       => 0,
                'is_others'       => 0,
                'is_others2'      => 0,
                'is_procedure'    => 1,
                'is_process'      => 0,
                'is_recovery'     => 0,
                'is_result'       => 1,
                'is_technology'   => 0,
                'is_testimonial'  => 0,
                'is_treatment'    => 0,
                'is_type'         => 0,
                'is_versa'        => 0,
                'name'            => 'Botox',
                'service_id'      => 1,
                'slug'            => 'botox',
                'sub_title'       => 'At Esteves Aesthetics, Botox is more than just a treatment it’s a way to help you look refreshed, confident, and naturally beautiful. Our expert injectors use advanced techniques to smooth fine lines and wrinkles, while preserving your unique facial expressions for results that feel authentically you.',
                'title'           => 'Botox at Esteves Aesthetics',
                'updated_at'      => now(),
            ],

            // ────────────────────────────────────────────────────────────── 2. Dysport
            [
                'banner_image' => 'backend/images/dysport.jpg',
                'banner_text'  => 'Smooth away wrinkles with natural, lasting results',
                'created_at'   => now(),
                'description'  => 'Dysport at Esteves Aesthetics
        At Esteves Aesthetics, we are proud to offer Dysport, a highly effective injectable treatment designed to smooth fine lines and wrinkles while maintaining a natural look. As one of the most trusted wrinkle relaxers, Dysport works quickly and seamlessly to soften unwanted expression lines—giving you a refreshed and youthful appearance without altering your natural expressions.
        Our expert providers specialize in customizing each Dysport treatment to your unique features, ensuring results that are subtle, balanced, and confidence-boosting. Whether you’re concerned about frown lines, forehead creases, or crow’s feet, Dysport is a proven solution for achieving radiant, natural-looking results.',
                'is_after_before' => 0,
                'is_benefits'     => 1,
                'is_candidate'    => 1,
                'is_choose'       => 0,
                'is_consultation' => 1,
                'is_definition'   => 1,
                'is_difference'   => 1,
                'is_faq'          => 1,
                'is_how_works'    => 0,
                'is_option'       => 0,
                'is_others'       => 0,
                'is_others2'      => 0,
                'is_procedure'    => 1,
                'is_process'      => 0,
                'is_recovery'     => 0,
                'is_result'       => 1,
                'is_technology'   => 0,
                'is_testimonial'  => 0,
                'is_treatment'    => 0,
                'is_type'         => 0,
                'is_versa'        => 0,
                'name'            => 'Dysport',
                'service_id'      => 1,
                'slug'            => 'dysport',
                'sub_title'       => null,
                'title'           => 'Dysport at Esteves Aesthetics',
                'updated_at'      => now(),
            ],

            // ────────────────────────────────────────────────────────────── 3. Dermal Fillers
            [
                'banner_image' => 'backend/images/dermal.jpg',
                'banner_text'  => 'Restore Youthful Contours and Natural Balance',
                'created_at'   => now(),
                'description'  => 'Dermal fillers at Esteves Aesthetics are designed to refresh your appearance by restoring lost volume, softening lines, and enhancing your natural features. Our approach is centered on subtle, natural-looking results that highlight your best self. With advanced techniques and high-quality products, our specialists deliver safe, precise treatments that help you feel more confident and radiant.',
                'is_after_before' => 0,
                'is_benefits'     => 0,
                'is_candidate'    => 0,
                'is_choose'       => 0,
                'is_consultation' => 1,
                'is_definition'   => 1,
                'is_difference'   => 0,
                'is_faq'          => 1,
                'is_how_works'    => 0,
                'is_option'       => 1,
                'is_others'       => 1,
                'is_others2'      => 0,
                'is_procedure'    => 1,
                'is_process'      => 0,
                'is_recovery'     => 0,
                'is_result'       => 0,
                'is_technology'   => 0,
                'is_testimonial'  => 0,
                'is_treatment'    => 0,
                'is_type'         => 0,
                'is_versa'        => 0,
                'name'            => 'Dermal Fillers',
                'service_id'      => 1,
                'slug'            => 'dermal-fillers',
                'sub_title'       => null,
                'title'           => 'Dermal Fillers at Esteves Aesthetics',
                'updated_at'      => now(),
            ],

            // ────────────────────────────────────────────────────────────── 4. Lip Fillers
            [
                'banner_image' => 'backend/images/lip.jpg',
                'banner_text'  => 'Restore Youthful Contours and Natural Balance',
                'created_at'   => now(),
                'description'  => 'Enhance your natural beauty with smooth and easy-flowing lip fillers designed to give your lips a soft, plump, and youthful appearance. Our advanced lip filler treatments are tailored to create a natural look while ensuring comfort and precision.',
                'is_after_before' => 1,
                'is_benefits'     => 1,
                'is_candidate'    => 0,
                'is_choose'       => 0,
                'is_consultation' => 1,
                'is_definition'   => 1,
                'is_difference'   => 0,
                'is_faq'          => 1,
                'is_how_works'    => 0,
                'is_option'       => 1,
                'is_others'       => 1,
                'is_others2'      => 1,
                'is_procedure'    => 0,
                'is_process'      => 0,
                'is_recovery'     => 1,
                'is_result'       => 1,
                'is_technology'   => 0,
                'is_testimonial'  => 0,
                'is_treatment'    => 0,
                'is_type'         => 0,
                'is_versa'        => 0,
                'name'            => 'Lip Fillers',
                'service_id'      => 1,
                'slug'            => 'lip-fillers',
                'sub_title'       => null,
                'title'           => 'The Secret to Luscious Lips',
                'updated_at'      => now(),
            ],

            // ────────────────────────────────────────────────────────────── 5. Sculptra
            [
                'banner_image' => 'backend/images/sculptra.jpg',
                'banner_text'  => 'Restore Youthful Contours and Natural Balance',
                'created_at'   => now(),
                'description'  => 'As we age, our skin loses collagen the essential protein that keeps it firm, smooth, and youthful. This gradual decline often leads to sagging, hollow areas, and deep wrinkles. Sculptra is a collagen-stimulating injectable treatment designed to restore volume and improve skin quality over time, giving you results that are natural-looking and long-lasting. At Glo & Spa-rkle Aesthetics & Med Spa, we’re proud to offer some of the best Sculptra treatments in Lubbock to help you refresh and rejuvenate your look.',
                'is_after_before' => 0,
                'is_benefits'     => 1,
                'is_candidate'    => 1,
                'is_choose'       => 1,
                'is_consultation' => 1,
                'is_definition'   => 1,
                'is_difference'   => 0,
                'is_faq'          => 1,
                'is_how_works'    => 0,
                'is_option'       => 0,
                'is_others'       => 0,
                'is_others2'      => 0,
                'is_procedure'    => 1,
                'is_process'      => 0,
                'is_recovery'     => 0,
                'is_result'       => 1,
                'is_technology'   => 0,
                'is_testimonial'  => 0,
                'is_treatment'    => 0,
                'is_type'         => 0,
                'is_versa'        => 0,
                'name'            => 'Sculptra',
                'service_id'      => 1,
                'slug'            => 'sculptra',
                'sub_title'       => null,
                'title'           => 'Sculptra in Lubbock, TX',
                'updated_at'      => now(),
            ],

            // ────────────────────────────────────────────────────────────── 6. Tetra C02 Laser
            [
                'banner_image' => 'backend/images/sculptra.jpg',   // you probably want a different image
                'banner_text'  => 'Restore Youthful Contours and Natural Balance',
                'created_at'   => now(),
                'description'  => 'At Estevez Aesthetics, we understand that today’s patients want transformative skin rejuvenation without the extended downtime. That’s why we offer the Tetra PRO CO2 laser, an advanced device delivering powerful 40W fractional resurfacing with precision and versatility. Featuring the award-winning Cool Peel treatment and the innovative Move technology for smooth, in-motion application, Tetra PRO sets a new standard in skin renewal. Ideal for all ages, it’s the perfect choice for brighter, smoother skin faster.',
                'is_after_before' => 0,
                'is_benefits'     => 1,
                'is_candidate'    => 0,
                'is_choose'       => 0,
                'is_consultation' => 0,
                'is_definition'   => 1,
                'is_difference'   => 0,
                'is_faq'          => 0,
                'is_how_works'    => 0,
                'is_option'       => 0,
                'is_others'       => 0,
                'is_others2'      => 0,
                'is_procedure'    => 0,
                'is_process'      => 0,
                'is_recovery'     => 0,
                'is_result'       => 0,
                'is_technology'   => 1,
                'is_testimonial'  => 1,
                'is_treatment'    => 0,
                'is_type'         => 0,
                'is_versa'        => 0,
                'name'            => 'Tetra C02 Laser',
                'service_id'      => 2,
                'slug'            => 'tetra-c02-laser',
                'sub_title'       => null,
                'title'           => 'Award-Winning CO2 Treatment & Technology at Estevez Aesthetics',
                'updated_at'      => now(),
            ],

            // ────────────────────────────────────────────────────────────── 7. Laser Hair Removal
            [
                'banner_image' => 'backend/images/laser.jpg',
                'banner_text'  => 'Restore Youthful Contours and Natural Balance',
                'created_at'   => now(),
                'description'  => 'Soprano ICE is a state-of-the-art laser hair removal system that offers a comprehensive and effective solution for unwanted hair. Available at Estevez Aesthetics Medical Spa in Las Vegas, NV, this advanced technology combines three distinct laser wavelengths in a single handpiece, allowing for the treatment of a wide range of patients and hair types. The system is designed to administer treatments quickly and comfortably, ensuring optimal clinical outcomes. Whether you want to remove hair from your face, arms, legs, or more intimate areas, Soprano ICE has you covered.

        The results of Soprano ICE are both immediate and long-lasting. Most patients see a sign improvement in hair reduction after only a few sessions, with results that can last for months or even years with proper maintenance. Soprano ICE is suitable for all skin types and is especially effective for those with darker skin tones, thanks to its unique combination of laser wavelengths. If you’re tired of the endless chore of shaving, waxing, or plucking, we invite you to book an appointment online at Estevez Aesthetics Medical Spa in Las Vegas, NV, and experience the transformative power of Soprano ICE.',
                'is_after_before' => 0,
                'is_benefits'     => 1,
                'is_candidate'    => 0,
                'is_choose'       => 1,
                'is_consultation' => 0,
                'is_definition'   => 1,
                'is_difference'   => 0,
                'is_faq'          => 1,
                'is_how_works'    => 0,
                'is_option'       => 0,
                'is_others'       => 1,
                'is_others2'      => 0,
                'is_procedure'    => 0,
                'is_process'      => 0,
                'is_recovery'     => 0,
                'is_result'       => 1,
                'is_technology'   => 0,
                'is_testimonial'  => 0,
                'is_treatment'    => 1,
                'is_type'         => 0,
                'is_versa'        => 0,
                'name'            => 'Laser Hair Removal',
                'service_id'      => 2,
                'slug'            => 'laser-hair-removal',
                'sub_title'       => 'Laser Hair Removal with Esteves Aesthetics',
                'title'           => 'Advanced Laser Hair Removal for Silky Skin Without the Hassle',
                'updated_at'      => now(),
            ],

            // ────────────────────────────────────────────────────────────── 8. Clear Lift
            [
                'banner_image' => 'backend/images/lift.jpg',
                'banner_text'  => 'Restore Youthful Contours and Natural Balance',
                'created_at'   => now(),
                'description'  => 'Clear Lift is a non-ablative laser treatment that rejuvenates the skin without downtime. It targets deeper layers to stimulate collagen production, improving texture, tone, and fine lines while keeping the surface intact.',
                'is_after_before' => 0,
                'is_benefits'     => 1,
                'is_candidate'    => 0,
                'is_choose'       => 1,
                'is_consultation' => 0,
                'is_definition'   => 1,
                'is_difference'   => 0,
                'is_faq'          => 1,
                'is_how_works'    => 1,
                'is_option'       => 0,
                'is_others'       => 0,
                'is_others2'      => 0,
                'is_procedure'    => 0,
                'is_process'      => 0,
                'is_recovery'     => 0,
                'is_result'       => 1,
                'is_technology'   => 0,
                'is_testimonial'  => 0,
                'is_treatment'    => 1,
                'is_type'         => 0,
                'is_versa'        => 0,
                'name'            => 'Clear Lift (Non-ablative rejuvenation)',
                'service_id'      => 2,
                'slug'            => 'clear-lift',
                'sub_title'       => 'Laser Hair Removal with Esteves Aesthetics',
                'title'           => 'Advanced Laser Hair Removal for Silky Skin Without the Hassle',
                'updated_at'      => now(),
            ],

            // ────────────────────────────────────────────────────────────── 9. Dye-VL
            [
                'banner_image' => 'backend/images/dye.jpg',
                'banner_text'  => 'Restore Youthful Contours and Natural Balance',
                'created_at'   => now(),
                'description'  => 'At Esteves Aesthetics in Las Vegas, NV, we offer Dye-VL technology — a powerful, non-invasive solution designed to treat a variety of skin pigmentation and vascular issues such as sunspots, age spots, rosacea, facial veins, and broken capillaries. This advanced light-based therapy helps restore a more even, radiant complexion without harsh chemicals or downtime.

        Dye-VL (Dye-Filtered Pulsed Light) is a next-generation treatment that combines the benefits of traditional pulsed light with a precision dye filter to effectively target melanin (pigment) and hemoglobin (blood vessels) in the skin. It delivers intense light energy in a controlled, focused way — making it especially effective for reducing brown spots, redness, and vascular lesions while preserving the surrounding skin. Unlike older IPL treatments, Dye-VL provides enhanced specificity, meaning faster results with less risk of irritation, making it ideal for sensitive skin types and delicate areas such as the face, neck, and chest.',
                'is_after_before' => 0,
                'is_benefits'     => 1,
                'is_candidate'    => 0,
                'is_choose'       => 1,
                'is_consultation' => 0,
                'is_definition'   => 1,
                'is_difference'   => 0,
                'is_faq'          => 1,
                'is_how_works'    => 1,
                'is_option'       => 0,
                'is_others'       => 0,
                'is_others2'      => 0,
                'is_procedure'    => 0,
                'is_process'      => 0,
                'is_recovery'     => 0,
                'is_result'       => 1,
                'is_technology'   => 0,
                'is_testimonial'  => 0,
                'is_treatment'    => 1,
                'is_type'         => 0,
                'is_versa'        => 0,
                'name'            => 'Dye-VL (Pigmentation & Vascular Lesions)',
                'service_id'      => 2,
                'slug'            => 'dye-vl',
                'sub_title'       => 'Target Unwanted Spots and Redness with Precision & Care',
                'title'           => 'Dye-VL Treatment for Pigmentation & Vascular Lesions',
                'updated_at'      => now(),
            ],

            // ────────────────────────────────────────────────────────────── 10. Nail Fungus Laser
            [
                'banner_image' => 'backend/images/nail.jpg',
                'banner_text'  => 'Clearer, Healthier Nails Without the Chemicals or Downtime',
                'created_at'   => now(),
                'description'  => 'Laser Nail Fungus Therapy is a cutting-edge treatment designed to effectively combat nail fungal infections, which often manifest as discolored or rough-textured nails. At Estevez Aesthetics, we use the state-of-the-art Harmony XL PRO laser device to target and eliminate the underlying fungus, offering a more effective solution than over-the-counter creams. Laser Nail Fungus Therapy is ideal for anyone suffering from persistent nail fungus on their fingers or toes. If you’re experiencing symptoms of a fungal infection, our experienced providers can help.

        Results from Laser Nail Fungus Therapy can be significant even after just one session, although most patients require 3 – 4 treatments to completely eradicate the fungus. Each Laser Nail Fungus session is spaced several weeks apart to ensure optimal results. If you’re tired of dealing with stubborn nail fungus and are looking for a long-lasting solution, schedule an appointment at Estevez Aesthetics in Las Vegas, NV. Our experienced team is here to help you reclaim the health and appearance of your nails!',
                'is_after_before' => 0,
                'is_benefits'     => 1,
                'is_candidate'    => 0,
                'is_choose'       => 1,
                'is_consultation' => 0,
                'is_definition'   => 1,
                'is_difference'   => 0,
                'is_faq'          => 1,
                'is_how_works'    => 1,
                'is_option'       => 0,
                'is_others'       => 0,
                'is_others2'      => 0,
                'is_procedure'    => 0,
                'is_process'      => 0,
                'is_recovery'     => 0,
                'is_result'       => 1,
                'is_technology'   => 0,
                'is_testimonial'  => 0,
                'is_treatment'    => 1,
                'is_type'         => 0,
                'is_versa'        => 0,
                'name'            => 'Nail Fungus Laser',
                'service_id'      => 2,
                'slug'            => 'nail-fungus-laser',
                'sub_title'       => 'Gentle. Effective. No Downtime.',
                'title'           => 'Clearer, Healthier Nails Without the Chemicals or Downtime',
                'updated_at'      => now(),
            ],

            // ────────────────────────────────────────────────────────────── 11. Tattoo Removal
            [
                'banner_image' => 'backend/images/tatto.jpg',
                'banner_text'  => 'Restore Youthful Contours and Natural Balance',
                'created_at'   => now(),
                'description'  => 'At Esteves Aesthetics, we combine cutting-edge laser technology with our deep understanding of skin health. We don’t just remove ink; we care for your skin throughout the process, ensuring a result you can feel confident about.',
                'is_after_before' => 0,
                'is_benefits'     => 1,
                'is_candidate'    => 1,
                'is_choose'       => 1,
                'is_consultation' => 0,
                'is_definition'   => 1,
                'is_difference'   => 0,
                'is_faq'          => 1,
                'is_how_works'    => 0,
                'is_option'       => 0,
                'is_others'       => 0,
                'is_others2'      => 0,
                'is_procedure'    => 0,
                'is_process'      => 1,
                'is_recovery'     => 0,
                'is_result'       => 1,
                'is_technology'   => 1,
                'is_testimonial'  => 0,
                'is_treatment'    => 0,
                'is_type'         => 0,
                'is_versa'        => 0,
                'name'            => 'Tattoo Removal',
                'service_id'      => 2,
                'slug'            => 'tattoo-removal',
                'sub_title'       => 'Gentle. Effective. No Downtime.',
                'title'           => 'Reveal the Skin You Were Meant to Have',
                'updated_at'      => now(),
            ],

            // ────────────────────────────────────────────────────────────── 12. Custom Facials
            [
                'banner_image' => 'backend/images/facial.jpg',
                'banner_text'  => 'Restore Youthful Contours and Natural Balance',
                'created_at'   => now(),
                'description'  => 'Facial Balancing at Esteves Aesthetics is a refined, artistic approach to enhancing your natural features while restoring harmony and proportion to your face. As we age, volume loss, skin laxity, and changes in facial structure can create imbalance. Our expert practitioners use a combination of advanced injectables and cutting-edge techniques to rejuvenate and rebalance your appearance—helping you look like the best version of yourself, refreshed and radiant.',
                'is_after_before' => 0,
                'is_benefits'     => 1,
                'is_candidate'    => 1,
                'is_choose'       => 1,
                'is_consultation' => 0,
                'is_definition'   => 1,
                'is_difference'   => 0,
                'is_faq'          => 1,
                'is_how_works'    => 0,
                'is_option'       => 0,
                'is_others'       => 1,
                'is_others2'      => 0,
                'is_procedure'    => 0,
                'is_process'      => 1,
                'is_recovery'     => 0,
                'is_result'       => 1,
                'is_technology'   => 0,
                'is_testimonial'  => 0,
                'is_treatment'    => 0,
                'is_type'         => 0,
                'is_versa'        => 0,
                'name'            => 'Custom Facials',
                'service_id'      => 3,
                'slug'            => 'custom-facials',
                'sub_title'       => null,
                'title'           => 'Harmonize Your Natural Beauty',
                'updated_at'      => now(),
            ],

            // ────────────────────────────────────────────────────────────── 13. Chemical Peels
            [
                'banner_image' => 'backend/images/facial.jpg',
                'banner_text'  => 'Restore Youthful Contours and Natural Balance',
                'created_at'   => now(),
                'description'  => 'Facial Balancing at Esteves Aesthetics is a refined, artistic approach to enhancing your natural features while restoring harmony and proportion to your face. As we age, volume loss, skin laxity, and changes in facial structure can create imbalance. Our expert practitioners use a combination of advanced injectables and cutting-edge techniques to rejuvenate and rebalance your appearance—helping you look like the best version of yourself, refreshed and radiant.',
                'is_after_before' => 0,
                'is_benefits'     => 1,
                'is_candidate'    => 1,
                'is_choose'       => 1,
                'is_consultation' => 0,
                'is_definition'   => 1,
                'is_difference'   => 0,
                'is_faq'          => 1,
                'is_how_works'    => 0,
                'is_option'       => 0,
                'is_others'       => 1,
                'is_others2'      => 0,
                'is_procedure'    => 0,
                'is_process'      => 1,
                'is_recovery'     => 0,
                'is_result'       => 1,
                'is_technology'   => 0,
                'is_testimonial'  => 0,
                'is_treatment'    => 0,
                'is_type'         => 1,
                'is_versa'        => 0,
                'name'            => 'Chemical Peels',
                'service_id'      => 3,
                'slug'            => 'chemical-peels',
                'sub_title'       => null,
                'title'           => 'Reveal Your Skin’s Natural Radiance',
                'updated_at'      => now(),
            ],

            // ────────────────────────────────────────────────────────────── 14. Microneedling
            [
                'banner_image' => 'backend/images/facial.jpg',
                'banner_text'  => 'Restore Youthful Contours and Natural Balance',
                'created_at'   => now(),
                'description'  => 'Facial Balancing at Esteves Aesthetics is a refined, artistic approach to enhancing your natural features while restoring harmony and proportion to your face. As we age, volume loss, skin laxity, and changes in facial structure can create imbalance. Our expert practitioners use a combination of advanced injectables and cutting-edge techniques to rejuvenate and rebalance your appearance—helping you look like the best version of yourself, refreshed and radiant.',
                'is_after_before' => 0,
                'is_benefits'     => 1,
                'is_candidate'    => 1,
                'is_choose'       => 1,
                'is_consultation' => 0,
                'is_definition'   => 1,
                'is_difference'   => 0,
                'is_faq'          => 1,
                'is_how_works'    => 0,
                'is_option'       => 0,
                'is_others'       => 1,
                'is_others2'      => 0,
                'is_procedure'    => 0,
                'is_process'      => 1,
                'is_recovery'     => 0,
                'is_result'       => 1,
                'is_technology'   => 0,
                'is_testimonial'  => 0,
                'is_treatment'    => 0,
                'is_type'         => 0,
                'is_versa'        => 0,
                'name'            => 'Microneedling',
                'service_id'      => 3,
                'slug'            => 'microneedling',
                'sub_title'       => null,
                'title'           => 'Reveal Your Skin’s Natural Radiance',
                'updated_at'      => now(),
            ],

            // ────────────────────────────────────────────────────────────── 15. Opus Plasma
            [
                'banner_image' => 'backend/images/facial.jpg',
                'banner_text'  => 'Restore Youthful Contours and Natural Balance',
                'created_at'   => now(),
                'description'  => 'Facial Balancing at Esteves Aesthetics is a refined, artistic approach to enhancing your natural features while restoring harmony and proportion to your face. As we age, volume loss, skin laxity, and changes in facial structure can create imbalance. Our expert practitioners use a combination of advanced injectables and cutting-edge techniques to rejuvenate and rebalance your appearance—helping you look like the best version of yourself, refreshed and radiant.',
                'is_after_before' => 0,
                'is_benefits'     => 1,
                'is_candidate'    => 1,
                'is_choose'       => 1,
                'is_consultation' => 1,
                'is_definition'   => 1,
                'is_difference'   => 0,
                'is_faq'          => 1,
                'is_how_works'    => 0,
                'is_option'       => 0,
                'is_others'       => 0,
                'is_others2'      => 0,
                'is_procedure'    => 0,
                'is_process'      => 1,
                'is_recovery'     => 0,
                'is_result'       => 1,
                'is_technology'   => 0,
                'is_testimonial'  => 0,
                'is_treatment'    => 0,
                'is_type'         => 1,
                'is_versa'        => 0,
                'name'            => 'Opus Plasma (Skin Resurfacing)',
                'service_id'      => 3,
                'slug'            => 'opus-plasma-skin-resurfacing',
                'sub_title'       => null,
                'title'           => 'Reveal Your Skin’s Natural Radiance',
                'updated_at'      => now(),
            ],

            // ────────────────────────────────────────────────────────────── 16. Morpheus8
            [
                'banner_image' => 'backend/images/facial.jpg',
                'banner_text'  => 'Restore Youthful Contours and Natural Balance',
                'created_at'   => now(),
                'description'  => 'Facial Balancing at Esteves Aesthetics is a refined, artistic approach to enhancing your natural features while restoring harmony and proportion to your face. As we age, volume loss, skin laxity, and changes in facial structure can create imbalance. Our expert practitioners use a combination of advanced injectables and cutting-edge techniques to rejuvenate and rebalance your appearance—helping you look like the best version of yourself, refreshed and radiant.',
                'is_after_before' => 0,
                'is_benefits'     => 1,
                'is_candidate'    => 1,
                'is_choose'       => 1,
                'is_consultation' => 1,
                'is_definition'   => 1,
                'is_difference'   => 0,
                'is_faq'          => 1,
                'is_how_works'    => 0,
                'is_option'       => 0,
                'is_others'       => 0,
                'is_others2'      => 0,
                'is_procedure'    => 0,
                'is_process'      => 1,
                'is_recovery'     => 0,
                'is_result'       => 1,
                'is_technology'   => 0,
                'is_testimonial'  => 0,
                'is_treatment'    => 0,
                'is_type'         => 1,
                'is_versa'        => 0,
                'name'            => 'Morpheus8 (Microneedling & Skin Tightening)',
                'service_id'      => 3,
                'slug'            => 'morpheus8-microneedling-skin-tightening',
                'sub_title'       => null,
                'title'           => 'Reveal Your Skin’s Natural Radiance',
                'updated_at'      => now(),
            ],

            // ────────────────────────────────────────────────────────────── 17. Skin Tag Removal
            [
                'banner_image' => 'backend/images/facial.jpg',
                'banner_text'  => 'Restore Youthful Contours and Natural Balance',
                'created_at'   => now(),
                'description'  => 'Facial Balancing at Esteves Aesthetics is a refined, artistic approach to enhancing your natural features while restoring harmony and proportion to your face. As we age, volume loss, skin laxity, and changes in facial structure can create imbalance. Our expert practitioners use a combination of advanced injectables and cutting-edge techniques to rejuvenate and rebalance your appearance—helping you look like the best version of yourself, refreshed and radiant.',
                'is_after_before' => 0,
                'is_benefits'     => 1,
                'is_candidate'    => 1,
                'is_choose'       => 0,
                'is_consultation' => 0,
                'is_definition'   => 1,
                'is_difference'   => 0,
                'is_faq'          => 1,
                'is_how_works'    => 0,
                'is_option'       => 0,
                'is_others'       => 0,
                'is_others2'      => 0,
                'is_procedure'    => 0,
                'is_process'      => 0,
                'is_recovery'     => 0,
                'is_result'       => 0,
                'is_technology'   => 0,
                'is_testimonial'  => 0,
                'is_treatment'    => 0,
                'is_type'         => 1,
                'is_versa'        => 0,
                'name'            => 'Skin Tag Removal',
                'service_id'      => 3,
                'slug'            => 'skin-tag-removal',
                'sub_title'       => null,
                'title'           => 'Reveal Your Skin’s Natural Radiance',
                'updated_at'      => now(),
            ],

            // ────────────────────────────────────────────────────────────── 18. Bodytite
            [
                'banner_image' => 'backend/images/facial.jpg',
                'banner_text'  => 'Restore Youthful Contours and Natural Balance',
                'created_at'   => now(),
                'description'  => 'Facial Balancing at Esteves Aesthetics is a refined, artistic approach to enhancing your natural features while restoring harmony and proportion to your face. As we age, volume loss, skin laxity, and changes in facial structure can create imbalance. Our expert practitioners use a combination of advanced injectables and cutting-edge techniques to rejuvenate and rebalance your appearance—helping you look like the best version of yourself, refreshed and radiant.',
                'is_after_before' => 0,
                'is_benefits'     => 1,
                'is_candidate'    => 1,
                'is_choose'       => 1,
                'is_consultation' => 0,
                'is_definition'   => 1,
                'is_difference'   => 0,
                'is_faq'          => 1,
                'is_how_works'    => 0,
                'is_option'       => 0,
                'is_others'       => 0,
                'is_others2'      => 0,
                'is_procedure'    => 0,
                'is_process'      => 1,
                'is_recovery'     => 0,
                'is_result'       => 1,
                'is_technology'   => 0,
                'is_testimonial'  => 0,
                'is_treatment'    => 0,
                'is_type'         => 0,
                'is_versa'        => 0,
                'name'            => 'Bodytite (RF fat reduction + tightening for larger areas)',
                'service_id'      => 5,
                'slug'            => 'bodytite-rf-fat-reduction-tightening-for-larger-areas',
                'sub_title'       => null,
                'title'           => 'Reveal Your Skin’s Natural Radiance',
                'updated_at'      => now(),
            ],

            // ────────────────────────────────────────────────────────────── 19. AccuTite
            [
                'banner_image' => 'backend/images/facial.jpg',
                'banner_text'  => 'Restore Youthful Contours and Natural Balance',
                'created_at'   => now(),
                'description'  => 'Facial Balancing at Esteves Aesthetics is a refined, artistic approach to enhancing your natural features while restoring harmony and proportion to your face. As we age, volume loss, skin laxity, and changes in facial structure can create imbalance. Our expert practitioners use a combination of advanced injectables and cutting-edge techniques to rejuvenate and rebalance your appearance—helping you look like the best version of yourself, refreshed and radiant.',
                'is_after_before' => 0,
                'is_benefits'     => 1,
                'is_candidate'    => 1,
                'is_choose'       => 1,
                'is_consultation' => 0,
                'is_definition'   => 1,
                'is_difference'   => 0,
                'is_faq'          => 1,
                'is_how_works'    => 0,
                'is_option'       => 0,
                'is_others'       => 0,
                'is_others2'      => 0,
                'is_procedure'    => 0,
                'is_process'      => 1,
                'is_recovery'     => 0,
                'is_result'       => 1,
                'is_technology'   => 0,
                'is_testimonial'  => 0,
                'is_treatment'    => 0,
                'is_type'         => 0,
                'is_versa'        => 0,
                'name'            => 'AccuTite (Smaller, delicate areas)',
                'service_id'      => 5,
                'slug'            => 'accutite-smaller-delicate-areas',
                'sub_title'       => null,
                'title'           => 'Reveal Your Skin’s Natural Radiance',
                'updated_at'      => now(),
            ],

            // ────────────────────────────────────────────────────────────── 20. FaceTite
            [
                'banner_image' => 'backend/images/facial.jpg',
                'banner_text'  => 'Restore Youthful Contours and Natural Balance',
                'created_at'   => now(),
                'description'  => 'Facial Balancing at Esteves Aesthetics is a refined, artistic approach to enhancing your natural features while restoring harmony and proportion to your face. As we age, volume loss, skin laxity, and changes in facial structure can create imbalance. Our expert practitioners use a combination of advanced injectables and cutting-edge techniques to rejuvenate and rebalance your appearance—helping you look like the best version of yourself, refreshed and radiant.',
                'is_after_before' => 0,
                'is_benefits'     => 1,
                'is_candidate'    => 1,
                'is_choose'       => 1,
                'is_consultation' => 0,
                'is_definition'   => 1,
                'is_difference'   => 0,
                'is_faq'          => 1,
                'is_how_works'    => 0,
                'is_option'       => 0,
                'is_others'       => 0,
                'is_others2'      => 0,
                'is_procedure'    => 0,
                'is_process'      => 1,
                'is_recovery'     => 0,
                'is_result'       => 1,
                'is_technology'   => 0,
                'is_testimonial'  => 0,
                'is_treatment'    => 0,
                'is_type'         => 0,
                'is_versa'        => 0,
                'name'            => 'FaceTite (Lower face + jawline)',
                'service_id'      => 5,
                'slug'            => 'facetite-lower-face-jawline',
                'sub_title'       => null,
                'title'           => 'Reveal Your Skin’s Natural Radiance',
                'updated_at'      => now(),
            ],

            // ────────────────────────────────────────────────────────────── 21. Semaglutide
            [
                'banner_image' => 'backend/images/facial.jpg',
                'banner_text'  => 'Restore Youthful Contours and Natural Balance',
                'created_at'   => now(),
                'description'  => 'Facial Balancing at Esteves Aesthetics is a refined, artistic approach to enhancing your natural features while restoring harmony and proportion to your face. As we age, volume loss, skin laxity, and changes in facial structure can create imbalance. Our expert practitioners use a combination of advanced injectables and cutting-edge techniques to rejuvenate and rebalance your appearance—helping you look like the best version of yourself, refreshed and radiant.',
                'is_after_before' => 0,
                'is_benefits'     => 1,
                'is_candidate'    => 1,
                'is_choose'       => 1,
                'is_consultation' => 0,
                'is_definition'   => 1,
                'is_difference'   => 0,
                'is_faq'          => 1,
                'is_how_works'    => 0,
                'is_option'       => 0,
                'is_others'       => 0,
                'is_others2'      => 0,
                'is_procedure'    => 0,
                'is_process'      => 1,
                'is_recovery'     => 1,
                'is_result'       => 0,
                'is_technology'   => 0,
                'is_testimonial'  => 0,
                'is_treatment'    => 0,
                'is_type'         => 1,
                'is_versa'        => 0,
                'name'            => 'Semaglutide (Medical Weight Loss)',
                'service_id'      => 4,
                'slug'            => 'semaglutide-medical-weight-loss',
                'sub_title'       => null,
                'title'           => 'Reveal Your Skin’s Natural Radiance',
                'updated_at'      => now(),
            ],

            // ────────────────────────────────────────────────────────────── 22. Hormone Replacement Therapy
            [
                'banner_image' => 'backend/images/facial.jpg',
                'banner_text'  => 'Restore Balance, Energy & Confidence',
                'created_at'   => now(),
                'description'  => "At Esteves Aesthetics, facial balancing is more than just enhancing your appearance—it’s about restoring harmony to the features that make you uniquely beautiful. As we age, subtle shifts in facial proportions can lead to a look that feels unfamiliar. You might notice volume loss, asymmetry, or sagging in specific areas, even if you can’t quite define what’s changed. That’s where our facial balancing treatments come in. Facial balancing is a non-surgical, highly personalized treatment that gently corrects these imbalances using precise dermal fillers and other advanced techniques. By adjusting contours in key areas like the cheeks, chin, jawline, and lips, we help bring your facial features back into alignment leaving you looking refreshed, rested, and naturally radiant.",
                'is_after_before' => 0,
                'is_benefits'     => 1,
                'is_candidate'    => 1,
                'is_choose'       => 1,
                'is_consultation' => 1,
                'is_definition'   => 1,
                'is_difference'   => 0,
                'is_faq'          => 1,
                'is_how_works'    => 0,
                'is_option'       => 0,
                'is_others'       => 1,
                'is_others2'      => 0,
                'is_procedure'    => 0,
                'is_process'      => 1,
                'is_recovery'     => 0,
                'is_result'       => 1,
                'is_technology'   => 0,
                'is_testimonial'  => 0,
                'is_treatment'    => 0,
                'is_type'         => 1,
                'is_versa'        => 0,
                'name'            => 'Hormone Replacement Therapy',
                'service_id'      => 4,
                'slug'            => 'hormone-replacement-therapy',
                'sub_title'       => null,
                'title'           => 'Hormone Replacement Therapy at Esteves Aesthetics',
                'updated_at'      => now(),
            ],

            // ────────────────────────────────────────────────────────────── 23. Alma Duo
            [
                'banner_image' => 'backend/images/facial.jpg',
                'banner_text'  => 'Restore Youthful Contours and Natural Balance',
                'created_at'   => now(),
                'description'  => 'Facial Balancing at Esteves Aesthetics is a refined, artistic approach to enhancing your natural features while restoring harmony and proportion to your face. As we age, volume loss, skin laxity, and changes in facial structure can create imbalance. Our expert practitioners use a combination of advanced injectables and cutting-edge techniques to rejuvenate and rebalance your appearance—helping you look like the best version of yourself, refreshed and radiant.',
                'is_after_before' => 0,
                'is_benefits'     => 1,
                'is_candidate'    => 1,
                'is_choose'       => 1,
                'is_consultation' => 1,
                'is_definition'   => 1,
                'is_difference'   => 0,
                'is_faq'          => 1,
                'is_how_works'    => 0,
                'is_option'       => 0,
                'is_others'       => 0,
                'is_others2'      => 0,
                'is_procedure'    => 0,
                'is_process'      => 1,
                'is_recovery'     => 0,
                'is_result'       => 1,
                'is_technology'   => 0,
                'is_testimonial'  => 0,
                'is_treatment'    => 0,
                'is_type'         => 1,
                'is_versa'        => 0,
                'name'            => 'Alma Duo (Sexual Wellness)',
                'service_id'      => 4,
                'slug'            => 'alma-duo-sexual-wellness',
                'sub_title'       => null,
                'title'           => 'Reveal Your Skin’s Natural Radiance',
                'updated_at'      => now(),
            ],

            // ────────────────────────────────────────────────────────────── 24. IV Drip Therapy / PRP
            [
                'banner_image' => 'backend/images/facial.jpg',
                'banner_text'  => 'Restore Youthful Contours and Natural Balance',
                'created_at'   => now(),
                'description'  => 'Facial Balancing at Esteves Aesthetics is a refined, artistic approach to enhancing your natural features while restoring harmony and proportion to your face. As we age, volume loss, skin laxity, and changes in facial structure can create imbalance. Our expert practitioners use a combination of advanced injectables and cutting-edge techniques to rejuvenate and rebalance your appearance—helping you look like the best version of yourself, refreshed and radiant.',
                'is_after_before' => 0,
                'is_benefits'     => 1,
                'is_candidate'    => 1,
                'is_choose'       => 0,
                'is_consultation' => 0,
                'is_definition'   => 1,
                'is_difference'   => 0,
                'is_faq'          => 1,
                'is_how_works'    => 0,
                'is_option'       => 0,
                'is_others'       => 1,
                'is_others2'      => 0,
                'is_procedure'    => 0,
                'is_process'      => 0,
                'is_recovery'     => 0,
                'is_result'       => 0,
                'is_technology'   => 0,
                'is_testimonial'  => 0,
                'is_treatment'    => 0,
                'is_type'         => 1,
                'is_versa'        => 0,
                'name'            => 'IV Drip Therapy',
                'service_id'      => 4,
                'slug'            => 'iv-drip-therapy',
                'sub_title'       => null,
                'title'           => 'Reveal Your Skin’s Natural Radiance',
                'updated_at'      => now(),
            ],
            [
                'banner_image' => 'backend/images/facial.jpg',
                'banner_text'  => 'Target pigmentation and vascular imperfections with precision using Dye-VL at Esteves Aesthetics.',
                'created_at'   => now(),
                'description'  => "Chemical peels are a time-tested, transformative treatment designed to rejuvenate your skin by exfoliating damaged outer layers and revealing smoother, brighter, and more youthful skin beneath. Whether you're looking to reduce fine lines, fade hyperpigmentation, or simply refresh your complexion, Esteves Aesthetics offers medical-grade chemical peels tailored to your unique skin needs.",
                'is_after_before' => 0,
                'is_benefits'     => 1,
                'is_candidate'    => 1,
                'is_choose'       => 1,
                'is_consultation' => 1,
                'is_definition'   => 1,
                'is_difference'   => 0,
                'is_faq'          => 1,
                'is_how_works'    => 0,
                'is_option'       => 0,
                'is_others'       => 0,
                'is_others2'      => 0,
                'is_procedure'    => 0,
                'is_process'      => 1,
                'is_recovery'     => 0,
                'is_result'       => 1,
                'is_technology'   => 0,
                'is_testimonial'  => 0,
                'is_treatment'    => 0,
                'is_type'         => 1,
                'is_versa'        => 0,
                'name'            => 'PRP Regenerative Treatments',
                'service_id'      => 4,
                'slug'            => 'prp-regenerative-treatments',
                'sub_title'       => null,
                'title'           => 'PRP Regenerative Treatments',
                'updated_at'      => now(),
            ],

        ]);


        SubServiceDetails::insert([
        [
                'sub_service_id' => 1,

                // definition
                'definition_title'=>"The Science Behind Botox",
                'definition_sub_title'=>"What Is Botox",
                'definition_description'=>"Botox is a popular, non-surgical cosmetic treatment that uses a purified form of botulinum toxin to temporarily relax targeted facial muscles, reducing the appearance of fine lines and wrinkles. It works by blocking nerve signals that cause muscles to contract, resulting in smoother, more youthful-looking skin. Commonly used to treat areas such as forehead lines, frown lines, and crow’s feet, Botox is a quick, minimally invasive procedure with little to no downtime. In addition to its aesthetic benefits, Botox is also used for various medical purposes, including treating migraines, excessive sweating, and muscle spasms. The results typically become visible within a few days and can last for several months, making it a highly sought-after solution for both cosmetic enhancement and therapeutic relief.",
                'definition_image'=>'backend/images/botox_def.png',

                // benefits
                "benefits_title"=> "The Transformative Benefits of Botox",
                "benefits_sub_title"=> null,
                "benefits_description"=> "Experience the power of advanced aesthetic science to smooth fine lines, refresh tired features, and restore a youthful, natural-looking radiance that enhances your confidence every day.",
                "benefits_image"=> null,

                //candidate
                "candidate_title"=> "Who Should Consider Botox?",
                "candidate_sub_title"=> null,
                "candidate_description"=> "Botox is an excellent option for individuals looking to reduce the appearance of fine lines and wrinkles caused by repetitive facial expressions, such as frowning, squinting, or smiling. Ideal candidates are generally healthy adults who wish to achieve a smoother, more refreshed look without surgery or extensive downtime. It is particularly effective for treating crow’s feet, forehead lines, and frown lines between the brows. Botox may also be suitable for those seeking to prevent the early signs of aging before wrinkles become deeply set. However, individuals who are pregnant, breastfeeding, or have certain neurological conditions should avoid Botox.",
                "candidate_image" => null,

                //procedure
                "procedure_title" => "What to Expect Before Your Botox Treatment",
                "procedure_sub_title" => "Procedure",
                "procedure_description" => "Before receiving Botox, a thorough consultation is essential to ensure the treatment is safe, effective, and tailored to your needs. During your appointment, your provider will discuss your aesthetic goals, review your medical history, and assess your facial anatomy to determine the best injection sites and dosage for optimal results. This is also the time to address any questions or concerns you may have about the procedure, recovery, and expected outcomes. In preparation for Botox, you may be advised to avoid certain medications or supplements that can increase bruising such as aspirin, ibuprofen, vitamin E, and fish oil for about a week prior to your treatment.",
                "procedure_image" => "backend/images/botox_procedure.png",

                //result
                "result_title" =>"Botox Results, Recovery, and Aftercare,",
                "result_sub_title" => "Smooth Results, Seamless Recovery",
                "result_description" => "Botox delivers noticeable, natural-looking results within a few days, with full effects typically visible in about 7–14 days. The treatment requires minimal downtime, allowing most clients to resume daily activities immediately after their appointment. You may experience slight redness, swelling, or tenderness at the injection sites, which usually resolves within a few hours
                To ensure the best outcome, we recommend avoiding strenuous exercise, excessive heat, and rubbing the treated areas for at least 24 hours. Your results can last 3–4 months, and regular maintenance sessions will help you preserve your refreshed, youthful appearance. At Esteves Aesthetics, we guide you through every step of the process from your initial consultation to post-treatment care so you can enjoy smooth, confident, and long-lasting results.",
                "result_image" => "backend/images/botox_def.png",

                //consultation
                "consultation_title" => "Schedule Your Botox Consultation",
                "consultation_sub_title" => null,
                "consultation_description" => "To schedule your Botox consultation, please visit our website and contact us. We look forward to helping you achieve your aesthetic goals with Botox.",
                "consultation_image" => null,
                // after before
                "after_before_title" => null,
                "after_before_sub_title" => null,
                "after_before_image_1" =>null,
                "after_before_image_2" =>null,
                "after_before_image_3" =>null,
                //option
                "option_title" => null,
                "option_sub_title" => null,
                "option_description" => null,
                "option_image" => null,

                //recovery
                "recovery_title" => null,
                "recovery_sub_title" => null,
                "recovery_image" => null,
                "recovery_description" => null,

                // choose
                "choose_title" => null,
                "choose_sub_title" => null,
                "choose_image" => null,
                "choose_description" => null,

                //treatment
                "treatment_title" => null,
                "treatment_sub_title" => null,
                "treatment_image" => null,
                "treatment_description" => null,

                //difference
                "difference_title" => null,
                "difference_sub_title" => null,
                "difference_image" => null,
                "difference_description" => null,

                //versa
                "versa_title" => null,
                "versa_sub_title" => null,
                "versa_image" => null,
                "versa_description" => null,

                //technology
                "technology_title" => null,
                "technology_sub_title" => null,
                "technology_image" => null,
                "technology_description" => null,

                //process
                "process_title" => null,
                "process_sub_title" => null,
                "process_image" => null,
                "process_description" => null,

                //how_works
                "how_works_title" => null,
                "how_works_sub_title" => null,
                "how_works_image" => null,
                "how_works_description" => null,


                //others
                "others_title" => null,
                "others_sub_title" => null,
                "others_image" => null,
                "others_description" => null,

                // others2
                "others2_title" => null,
                "others2_sub_title" => null,
                "others2_image" => null,
                "others2_description" => null,

                //testimonial
                "testimonial_title" => null,
                "testimonial_sub_title" => null,
        ],
            // dysport
        [
                'sub_service_id' => 2,
                // definition
                'definition_title'=>"The Science Behind Smoother Skin",
                'definition_sub_title'=>"What is Dysport",
                'definition_description'=>"Dysport is an FDA-approved injectable treatment designed to temporarily relax specific facial muscles that cause wrinkles and fine lines. It works by targeting the underlying muscle activity responsible for dynamic wrinkles—those that appear when you frown, squint, or raise your eyebrows. By reducing this activity, Dysport smooths the skin’s surface, helping you achieve a softer, more youthful appearance without altering your natural expressions.

                At Esteves Aesthetics, we use Dysport to treat common areas such as forehead lines, frown lines (glabellar lines), and crow’s feet, delivering results that are both subtle and long-lasting. Most patients notice improvements within just a few days, with effects that can last up to four months, making it a convenient and effective solution for maintaining a refreshed, confident look.",
                'definition_image'=>'backend/images/botox_def.png',

                // benefits
                "benefits_title"=> "The Transformative Benefits of  Dysport",
                "benefits_sub_title"=> null,
                "benefits_description"=> "Discover how Dysport can rejuvenate your appearance by smoothing wrinkles, enhancing natural expressions, and restoring youthful confidence with fast, comfortable, and long-lasting results.",
                "benefits_image"=> null,

                //candidate
                "candidate_title"=> "Dysport Candidates",
                "candidate_sub_title"=> null,
                "candidate_description"=> "The ideal candidates for Dysport are generally healthy adults who want to reduce the appearance of forehead lines, frown lines, and crow’s feet while maintaining natural facial expressions. It is perfect for those looking for a non-surgical, minimally invasive solution to rejuvenate their look. Candidates should have realistic expectations about the results and understand that maintenance treatments may be required every few months to sustain the desired effect. Dysport is suitable for a wide range of skin types and is most effective for treating early to moderate dynamic wrinkles caused by facial expressions.",
                "candidate_image" => null,


                //procedure
                "procedure_title" => "What to Expect Before Your Dysport Treatment",
                "procedure_sub_title" => "Procedure",
                "procedure_description" => "The Dysport procedure at Esteves Aesthetics is quick, precise, and minimally invasive. After a personalized consultation to assess your facial structure and treatment goals, our skilled practitioners use fine injections to target the specific muscles responsible for dynamic wrinkles. The treatment typically takes just 10–20 minutes, depending on the number of areas being treated, and requires no downtime, allowing you to resume daily activities immediately. During the procedure, most patients experience only minimal discomfort, and our team ensures accuracy and safety at every step. The result is a smooth, natural-looking appearance that enhances your features without compromising your expressions.",
                "procedure_image" => "backend/images/botox_procedure.png",

                //result
                "result_title" =>"What to Expect After Treatment",
                "result_sub_title" => "Smooth Results, Seamless Recovery",
                "result_description" => "After your Dysport treatment at Esteves Aesthetics, you can expect to see initial improvements within 2–3 days, with full results becoming visible in about one to two weeks. The effects typically last 3–4 months, after which maintenance sessions are recommended to sustain your refreshed, youthful appearance. Recovery is minimal, and most patients can return to their normal activities immediately. Some temporary redness, swelling, or mild bruising at the injection sites may occur but usually resolves within a few hours to a couple of days. To maximize results, it’s recommended to avoid strenuous exercise, excessive heat, and rubbing the treated areas for at least 24 hours. Proper aftercare ensures that your Dysport treatment delivers smooth, natural-looking, and long-lasting results.",
                "result_image" => "backend/images/botox_def.png",

                //consultation
                "consultation_title" => "Schedule Your Botox Consultation",
                "consultation_sub_title" => null,
                "consultation_description" => "To schedule your Botox consultation, please visit our website and contact us. We look forward to helping you achieve your aesthetic goals with Botox.",
                "consultation_image" => null,

                // after before
                "after_before_title" => null,
                "after_before_sub_title" => null,
                "after_before_image_1" =>null,
                "after_before_image_2" =>null,
                "after_before_image_3" =>null,
                //option
                "option_title" => null,
                "option_sub_title" => null,
                "option_description" => null,
                "option_image" => null,

                //recovery
                "recovery_title" => "What to Expect During Dysport",
                "recovery_sub_title" => null,
                "recovery_image" => null,
                "recovery_description" => "A comfortable, quick, and precise treatment designed to smooth wrinkles, enhance your natural expressions, and leave you looking refreshed with minimal downtime.",

                // choose
                "choose_title" => "Why Choose Esteves Aesthetics?",
                "choose_sub_title" => null,
                "choose_image" => null,
                "choose_description" => "At Esteves Aesthetics, the Botox procedure is quick, precise, and designed for your comfort. After a brief consultation to confirm your treatment plan, your provider will cleanse the area and may apply a topical numbing cream if desired. Using an ultra-fine needle, small amounts of Botox are carefully injected into the targeted muscles.",

                //treatment
                "treatment_title" => null,
                "treatment_sub_title" => null,
                "treatment_image" => null,
                "treatment_description" => null,

                //difference
                "difference_title" => " Which Treatment is Right for You?",
                "difference_sub_title" => "Dysport vs Botox",
                "difference_image" => null,
                "difference_description" => "Dysport and Botox are both popular injectable treatments designed to smooth wrinkles and fine lines by temporarily relaxing targeted facial muscles. While they work in similar ways, there are subtle differences that may make one more suitable for your unique goals. Dysport tends to spread more easily, making it an excellent choice for larger treatment areas like the forehead, while Botox offers precise targeting for smaller, more defined lines. The right option depends on your skin concerns, desired results, and how your body responds to each formula. At Esteves Aesthetics, our experienced team will guide you through the decision process, ensuring you receive a treatment plan that delivers the most natural, rejuvenating results possible.",

                //versa
                "versa_title" => null,
                "versa_sub_title" => null,
                "versa_image" => null,
                "versa_description" => null,

                //technology
                "technology_title" => null,
                "technology_sub_title" => null,
                "technology_image" => null,
                "technology_description" => null,

                //process
                "process_title" => null,
                "process_sub_title" => null,
                "process_image" => null,
                "process_description" => null,

                //how_works
                "how_works_title" => null,
                "how_works_sub_title" => null,
                "how_works_image" => null,
                "how_works_description" => null,

                //testimonial
                "testimonial_title" => null,
                "testimonial_sub_title" => null,

                //others
                "others_title" => null,
                "others_sub_title" => null,
                "others_image" => null,
                "others_description" => null,

                // others2
                "others2_title" => null,
                "others2_sub_title" => null,
                "others2_image" => null,
                "others2_description" => null,
            ],
            [
                'sub_service_id' => 3,
                // definition
                'definition_title'=>"Restoring Volume and Fullness",
                'definition_sub_title'=>"What is Dermal Fillers.",
                'definition_description'=>"Dysport is an FDA-approved injectable treatment designed to temporarily relax specific facial muscles that cause wrinkles and fine lines. It works by targeting the underlying muscle activity responsible for dynamic wrinkles—those that appear when you frown, squint, or raise your eyebrows. By reducing this activity, Dysport smooths the skin’s surface, helping you achieve a softer, more youthful appearance without altering your natural expressions.

                At Esteves Aesthetics, we use Dysport to treat common areas such as forehead lines, frown lines (glabellar lines), and crow’s feet, delivering results that are both subtle and long-lasting. Most patients notice improvements within just a few days, with effects that can last up to four months, making it a convenient and effective solution for maintaining a refreshed, confident look.",
                'definition_image'=>'backend/images/botox_def.png',

                // benefits
                "benefits_title"=> "The Transformative Benefits of  Dysport",
                "benefits_sub_title"=> null,
                "benefits_description"=> "Discover how Dysport can rejuvenate your appearance by smoothing wrinkles, enhancing natural expressions, and restoring youthful confidence with fast, comfortable, and long-lasting results.",
                "benefits_image"=> null,

                //candidate
                "candidate_title"=> "Dysport Candidates",
                "candidate_sub_title"=> null,
                "candidate_description"=> null,
                "candidate_image" => null,


                //procedure
                "procedure_title" => "What Makes Revanesse Versa Unique?",
                "procedure_sub_title" => "Procedure",
                "procedure_description" => null,
                "procedure_image" =>null,

                //result
                "result_title" =>null,
                "result_sub_title" => null,
                "result_description" => null,
                "result_image" => null,

                //consultation
                "consultation_title" => "Schedule Your Botox Consultation",
                "consultation_sub_title" => null,
                "consultation_description" => "To schedule your Botox consultation, please visit our website and contact us. We look forward to helping you achieve your aesthetic goals with Botox.",
                "consultation_image" => null,

                // after before
                "after_before_title" => null,
                "after_before_sub_title" => null,
                "after_before_image_1" =>null,
                "after_before_image_2" =>null,
                "after_before_image_3" =>null,
                //option
                "option_title" => "Dermal Filler Options",
                "option_sub_title" => null,
                "option_description" => "nullWe provide a wide variety of dermal fillers to address different areas of concern. Each option is chosen based on your goals and aesthetic needs",
                "option_image" => null,

                //recovery
                "recovery_title" => "Are Fillers Right for You?",
                "recovery_sub_title" => null,
                "recovery_image" => null,
                "recovery_description" => "Dermal fillers are suitable for men and women looking to reduce signs of aging, restore facial balance, or enhance natural features—all without surgery. Ideal candidates are generally healthy, have realistic expectations, and want natural results. At Esteves Aesthetics, we’ll evaluate your concerns and design a treatment plan personalized to your goals.",

                // choose
                "choose_title" => null,
                "choose_sub_title" => null,
                "choose_image" => null,
                "choose_description" => null,

                //treatment
                "treatment_title" => null,
                "treatment_sub_title" => null,
                "treatment_image" => null,
                "treatment_description" => null,

                //difference
                "difference_title" => null,
                "difference_sub_title" => null,
                "difference_image" => null,
                "difference_description" => null,

                //versa
                "versa_title" => "What is Revanesse Versa?",
                "versa_sub_title" => "Revanesse@ Versa TM",
                "versa_image" => null,
                "versa_description" => "Revanesse Versa is an innovative dermal filler designed to reduce wrinkles and folds, especially in the nose-to-mouth area. Its unique formula helps minimize swelling and provides smooth, natural results. Many patients prefer Versa for its refined finish and reliable outcomes, making it a great option for those looking for subtle yet noticeable improvements.",

                //technology
                "technology_title" => null,
                "technology_sub_title" => null,
                "technology_image" => null,
                "technology_description" => null,

                //process
                "process_title" => null,
                "process_sub_title" => null,
                "process_image" => null,
                "process_description" => null,

                //how_works
                "how_works_title" => null,
                "how_works_sub_title" => null,
                "how_works_image" => null,
                "how_works_description" => null,

                //testimonial
                "testimonial_title" => null,
                "testimonial_sub_title" => null,

                //others
                "others_title" => "What is Juvéderm?",
                "others_sub_title" => null,
                "others_image" => null,
                "others_description" => "Juvéderm is a family of dermal fillers made with hyaluronic acid, a substance naturally found in your skin. It’s used to smooth lines, restore volume, and enhance features like lips and cheeks. Known for its smooth consistency and lasting results, Juvéderm is a trusted option for patients who want a refreshed appearance with natural, youthful contours.",

                // others2
                "others2_title" => null,
                "others2_sub_title" => null,
                "others2_image" => null,
                "others2_description" => null,
            ],
            [
                'sub_service_id' => 4,
                // definition
                'definition_title'=>"Smooth and Easy-Flowing Lip Fillers",
                'definition_sub_title'=>"What Is Lip Villers",
                'definition_description'=>"Enhance your lips with natural-looking volume and shape using smooth, easy-flowing fillers. These hyaluronic acid-based fillers glide effortlessly for even, soft results, improving symmetry, smoothing fine lines, and adding hydration. Ideal for anyone seeking fuller, youthful lips with minimal discomfort and immediate results. Effects typically last 6–12 months, and treatments are fully customizable to your desired look.",
                'definition_image'=>'backend/images/botox_def.png',

                // benefits
                "benefits_title"=> "Lips worth a second glance",
                "benefits_sub_title"=> "Benefits",
                "benefits_description"=> "Discover how Dysport can rejuvenate your appearance by smoothing wrinkles, enhancing natural expressions, and restoring youthful confidence with fast, comfortable, and long-lasting results.",
                "benefits_image"=> null,

                //candidate
                "candidate_title"=> "Who Is an Ideal Candidate?",
                "candidate_sub_title"=> "Candidate",
                "candidate_description"=>"Lip fillers are suitable for many people who want to enhance the natural beauty of their lips. You may be a great candidate if you" ,
                "candidate_image" => "backend/images/lip_viller_candi.png",


                //procedure
                "procedure_title" => "What Makes Revanesse Versa Unique?",
                "procedure_sub_title" => "Procedure",
                "procedure_description" => null,
                "procedure_image" =>null,

                //result
                "result_title" =>"What Results Can I Expect with Lip Filler?",
                "result_sub_title" => "Result",
                "result_description" => "With lip fillers, you can expect fuller, naturally shaped lips with enhanced symmetry and definition. Fine lines around the mouth are smoothed, lips feel soft and hydrated, and your overall appearance looks refreshed and youthful. Results are immediate and can last 6–12 months, depending on the product and individual factors.",
                "result_image" => null,

                //consultation
                "consultation_title" => "Schedule Your Botox Consultation",
                "consultation_sub_title" => null,
                "consultation_description" => "To schedule your Botox consultation, please visit our website and contact us. We look forward to helping you achieve your aesthetic goals with Botox.",
                "consultation_image" => null,

                // after before
                "after_before_title" => "Lip Villers Before & after",
                "after_before_sub_title" => null,
                "after_before_image_1" =>"backend/images/lip_viller_1.jpg",
                "after_before_image_2" =>"backend/images/lip_viller_2.jpg",
                "after_before_image_3" =>"backend/images/lip_viller_3.jpg",
                //option
                "option_title" => "Dermal Filler Options",
                "option_sub_title" => null,
                "option_description" => "nullWe provide a wide variety of dermal fillers to address different areas of concern. Each option is chosen based on your goals and aesthetic needs",
                "option_image" => null,

                //recovery
                "recovery_title" => "Lip Fillers Recovery and Aftercare",
                "recovery_sub_title" => 'Recovery',
                "recovery_image" => null,
                "recovery_description" => "Lip fillers are a non-surgical solution to enhance the fullness, shape, and definition of your lips. Using high-quality, clinically proven products, our skilled practitioners carefully administer each treatment to achieve a natural, youthful appearance. Every session is tailored to your unique facial features, ensuring results that are balanced and harmonious. 
                At Estevez Aesthetics, we know that lip enhancement is personal. Whether you desire a subtle lift or a more noticeable pout, our specialists use precise techniques to ensure your lips feel soft, natural, and beautifully proportioned. Our goal is to enhance your natural beauty while allowing your lips to reflect your individual style and personality.",

                // choose
                "choose_title" => null,
                "choose_sub_title" => null,
                "choose_image" => null,
                "choose_description" => null,

                //treatment
                "treatment_title" => null,
                "treatment_sub_title" => null,
                "treatment_image" => null,
                "treatment_description" => null,

                //difference
                "difference_title" => null,
                "difference_sub_title" => null,
                "difference_image" => null,
                "difference_description" => null,

                //versa
                "versa_title" => "What is Revanesse Versa?",
                "versa_sub_title" => "Revanesse@ Versa TM",
                "versa_image" => null,
                "versa_description" => "Revanesse Versa is an innovative dermal filler designed to reduce wrinkles and folds, especially in the nose-to-mouth area. Its unique formula helps minimize swelling and provides smooth, natural results. Many patients prefer Versa for its refined finish and reliable outcomes, making it a great option for those looking for subtle yet noticeable improvements.",

                //technology
                "technology_title" => null,
                "technology_sub_title" => null,
                "technology_image" => null,
                "technology_description" => null,

                //process
                "process_title" => null,
                "process_sub_title" => null,
                "process_image" => null,
                "process_description" => null,

                //how_works
                "how_works_title" => null,
                "how_works_sub_title" => null,
                "how_works_image" => null,
                "how_works_description" => null,

                //testimonial
                "testimonial_title" => null,
                "testimonial_sub_title" => null,

                //others
                "others_title" => "The Secret to Plumper Lips",
                "others_sub_title" => null,
                "others_image" => null,
                "others_description" => "nulLip fillers are a non-surgical solution to enhance the fullness, shape, and definition of your lips. Using high-quality, clinically proven products, our skilled practitioners carefully administer each treatment to achieve a natural, youthful appearance. Every session is tailored to your unique facial features, ensuring results that are balanced and harmonious. 
                At Estevez Aesthetics, we know that lip enhancement is personal. Whether you desire a subtle lift or a more noticeable pout, our specialists use precise techniques to ensure your lips feel soft, natural, and beautifully proportioned. Our goal is to enhance your natural beauty while allowing your lips to reflect your individual style and personality.",

                // others2
                "others2_title" => "Perfect Your Pout",
                "others2_sub_title" => null,
                "others2_image" => null,
                "others2_description" => "Bring out the beauty of your lips with treatments designed to enhance volume, shape, and symmetry. Using advanced, smooth-flowing fillers, we create a soft, natural look that complements your facial features. Whether you want a subtle boost or a more defined pout, our personalized approach ensures your lips look youthful, balanced, and effortlessly kissable.",
            ],
            [
                'sub_service_id' => 5,
                // definition
                'definition_title'=>"How Sculptra Revitalizes Your Skin",
                'definition_sub_title'=>"What is Sculptra",
                'definition_description'=>"Sculptra is an FDA-approved injectable made of poly-L-lactic acid (PLLA), a biocompatible material that works beneath the skin to stimulate your body’s natural collagen production. Unlike traditional fillers that deliver immediate volume, Sculptra works gradually, building a foundation of collagen that enhances facial structure and skin quality over several months.  The result? A subtle, natural rejuvenation that develops over time and can last up to two years or more.",
                'definition_image'=>'backend/images/botox_def.png',

                // benefits
                "benefits_title"=> "Unlock a Youthful Glow",
                "benefits_sub_title"=> "Benefits",
                "benefits_description"=> "Discover how Dysport can rejuvenate your appearance by smoothing wrinkles, enhancing natural expressions, and restoring youthful confidence with fast, comfortable, and long-lasting results.",
                "benefits_image"=> null,

                //candidate
                "candidate_title"=> "Who Is an Ideal Candidate?",
                "candidate_sub_title"=> "Candidate",
                "candidate_description"=>"Lip fillers are suitable for many people who want to enhance the natural beauty of their lips. You may be a great candidate if you" ,
                "candidate_image" => "backend/images/lip_viller_candi.png",


                //procedure
                "procedure_title" => "The Sculptra Procedure",
                "procedure_sub_title" => "Procedure",
                "procedure_description" => "Your Sculptra treatment is performed in-office and typically takes about 30–45 minutes. A series of small injections are placed in targeted areas to stimulate collagen growth. For optimal results, most patients benefit from a series of 2–3 sessions, spaced several weeks apart.

                Numbing cream or local anesthetic may be used to maximize comfort, and you can return to your normal routine shortly after treatment.",
                "procedure_image" =>null,

                //result
                "result_title" =>"What Results Can I Expect with Lip Filler?",
                "result_sub_title" => "Result",
                "result_description" => "With lip fillers, you can expect fuller, naturally shaped lips with enhanced symmetry and definition. Fine lines around the mouth are smoothed, lips feel soft and hydrated, and your overall appearance looks refreshed and youthful. Results are immediate and can last 6–12 months, depending on the product and individual factors.",
                "result_image" => null,

                //consultation
                "consultation_title" => "Schedule Your Botox Consultation",
                "consultation_sub_title" => null,
                "consultation_description" => "To schedule your Botox consultation, please visit our website and contact us. We look forward to helping you achieve your aesthetic goals with Botox.",
                "consultation_image" => null,

                // after before
                "after_before_title" => "Lip Villers Before & after",
                "after_before_sub_title" => null,
                "after_before_image_1" =>"backend/images/lip_viller_1.jpg",
                "after_before_image_2" =>"backend/images/lip_viller_2.jpg",
                "after_before_image_3" =>"backend/images/lip_viller_3.jpg",
                //option
                "option_title" => "Dermal Filler Options",
                "option_sub_title" => null,
                "option_description" => "nullWe provide a wide variety of dermal fillers to address different areas of concern. Each option is chosen based on your goals and aesthetic needs",
                "option_image" => null,

                //recovery
                "recovery_title" => "Lip Fillers Recovery and Aftercare",
                "recovery_sub_title" => 'Recovery',
                "recovery_image" => null,
                "recovery_description" => "Lip fillers are a non-surgical solution to enhance the fullness, shape, and definition of your lips. Using high-quality, clinically proven products, our skilled practitioners carefully administer each treatment to achieve a natural, youthful appearance. Every session is tailored to your unique facial features, ensuring results that are balanced and harmonious. 
                At Estevez Aesthetics, we know that lip enhancement is personal. Whether you desire a subtle lift or a more noticeable pout, our specialists use precise techniques to ensure your lips feel soft, natural, and beautifully proportioned. Our goal is to enhance your natural beauty while allowing your lips to reflect your individual style and personality.",

                // choose
                "choose_title" => "Why Choose Esteves Aesthetics for Sculptra?",
                "choose_sub_title" => " Why Choose us",
                "choose_image" => null,
                "choose_description" => "At Esteves Aesthetics, we take pride in delivering personalized, natural-looking results. Our experienced injectors understand the artistry behind facial balance and work with you to create a treatment plan that enhances your beauty without compromising your unique features.",

                //treatment
                "treatment_title" => null,
                "treatment_sub_title" => null,
                "treatment_image" => null,
                "treatment_description" => null,

                //difference
                "difference_title" => "nullSculptra vs. Dermal Fillers",
                "difference_sub_title" => null,
                "difference_image" => null,
                "difference_description" => "While dermal fillers provide immediate volume and correction, Sculptra works by stimulating collagen for gradual, longer-lasting improvements. Many patients choose to combine both treatments for comprehensive facial rejuvenation.",

                //versa
                "versa_title" => "What is Revanesse Versa?",
                "versa_sub_title" => "Revanesse@ Versa TM",
                "versa_image" => null,
                "versa_description" => "Revanesse Versa is an innovative dermal filler designed to reduce wrinkles and folds, especially in the nose-to-mouth area. Its unique formula helps minimize swelling and provides smooth, natural results. Many patients prefer Versa for its refined finish and reliable outcomes, making it a great option for those looking for subtle yet noticeable improvements.",

                //technology
                "technology_title" => null,
                "technology_sub_title" => null,
                "technology_image" => null,
                "technology_description" => null,

                //process
                "process_title" => null,
                "process_sub_title" => null,
                "process_image" => null,
                "process_description" => null,

                //how_works
                "how_works_title" => null,
                "how_works_sub_title" => null,
                "how_works_image" => null,
                "how_works_description" => null,

                //testimonial
                "testimonial_title" => null,
                "testimonial_sub_title" => null,

                //others
                "others_title" => null,
                "others_sub_title" => null,
                "others_image" => null,
                "others_description" => null,

                // others2
                "others2_title" => null,
                "others2_sub_title" => null,
                "others2_image" => null,
                "others2_description" => null,
            ],
            [
                'sub_service_id' => 6,
                // definition
                'definition_title'=>"Innovative Technology, Visible Results at Estevez Aesthetics",
                'definition_sub_title'=>null,
                'definition_description'=>"At Estevez Aesthetics, our Tetra PRO laser allows precise control over power, density, and pulse duration to customize each treatment perfectly delivering outstanding results tailored to your unique skin needs.",
                'definition_image'=>'backend/images/botox_def.png',

                // benefits
                "benefits_title"=> "Unlock a Youthful Glow",
                "benefits_sub_title"=> "Benefits",
                "benefits_description"=> "Discover how Dysport can rejuvenate your appearance by smoothing wrinkles, enhancing natural expressions, and restoring youthful confidence with fast, comfortable, and long-lasting results.",
                "benefits_image"=> null,

                //candidate
                "candidate_title"=> "Who Is an Ideal Candidate?",
                "candidate_sub_title"=> "Candidate",
                "candidate_description"=>"Lip fillers are suitable for many people who want to enhance the natural beauty of their lips. You may be a great candidate if you" ,
                "candidate_image" => "backend/images/lip_viller_candi.png",


                //procedure
                "procedure_title" => "The Sculptra Procedure",
                "procedure_sub_title" => "Procedure",
                "procedure_description" => "Your Sculptra treatment is performed in-office and typically takes about 30–45 minutes. A series of small injections are placed in targeted areas to stimulate collagen growth. For optimal results, most patients benefit from a series of 2–3 sessions, spaced several weeks apart.

                Numbing cream or local anesthetic may be used to maximize comfort, and you can return to your normal routine shortly after treatment.",
                "procedure_image" =>null,

                //result
                "result_title" =>"What Results Can I Expect with Lip Filler?",
                "result_sub_title" => "Result",
                "result_description" => "With lip fillers, you can expect fuller, naturally shaped lips with enhanced symmetry and definition. Fine lines around the mouth are smoothed, lips feel soft and hydrated, and your overall appearance looks refreshed and youthful. Results are immediate and can last 6–12 months, depending on the product and individual factors.",
                "result_image" => null,

                //consultation
                "consultation_title" => "Schedule Your Botox Consultation",
                "consultation_sub_title" => null,
                "consultation_description" => "To schedule your Botox consultation, please visit our website and contact us. We look forward to helping you achieve your aesthetic goals with Botox.",
                "consultation_image" => null,

                // after before
                "after_before_title" => "Lip Villers Before & after",
                "after_before_sub_title" => null,
                "after_before_image_1" =>"backend/images/lip_viller_1.jpg",
                "after_before_image_2" =>"backend/images/lip_viller_2.jpg",
                "after_before_image_3" =>"backend/images/lip_viller_3.jpg",
                //option
                "option_title" => "Dermal Filler Options",
                "option_sub_title" => null,
                "option_description" => "nullWe provide a wide variety of dermal fillers to address different areas of concern. Each option is chosen based on your goals and aesthetic needs",
                "option_image" => null,

                //recovery
                "recovery_title" => "Lip Fillers Recovery and Aftercare",
                "recovery_sub_title" => 'Recovery',
                "recovery_image" => null,
                "recovery_description" => "Lip fillers are a non-surgical solution to enhance the fullness, shape, and definition of your lips. Using high-quality, clinically proven products, our skilled practitioners carefully administer each treatment to achieve a natural, youthful appearance. Every session is tailored to your unique facial features, ensuring results that are balanced and harmonious. 
                At Estevez Aesthetics, we know that lip enhancement is personal. Whether you desire a subtle lift or a more noticeable pout, our specialists use precise techniques to ensure your lips feel soft, natural, and beautifully proportioned. Our goal is to enhance your natural beauty while allowing your lips to reflect your individual style and personality.",

                // choose
                "choose_title" => "Why Choose Esteves Aesthetics for Sculptra?",
                "choose_sub_title" => " Why Choose us",
                "choose_image" => "backend/images/why_choose.jpg",
                "choose_description" => "At Esteves Aesthetics, we take pride in delivering personalized, natural-looking results. Our experienced injectors understand the artistry behind facial balance and work with you to create a treatment plan that enhances your beauty without compromising your unique features.",

                //treatment
                "treatment_title" => null,
                "treatment_sub_title" => null,
                "treatment_image" => null,
                "treatment_description" => null,

                //difference
                "difference_title" => "nullSculptra vs. Dermal Fillers",
                "difference_sub_title" => null,
                "difference_image" => null,
                "difference_description" => "While dermal fillers provide immediate volume and correction, Sculptra works by stimulating collagen for gradual, longer-lasting improvements. Many patients choose to combine both treatments for comprehensive facial rejuvenation.",

                //versa
                "versa_title" => "What is Revanesse Versa?",
                "versa_sub_title" => "Revanesse@ Versa TM",
                "versa_image" => null,
                "versa_description" => "Revanesse Versa is an innovative dermal filler designed to reduce wrinkles and folds, especially in the nose-to-mouth area. Its unique formula helps minimize swelling and provides smooth, natural results. Many patients prefer Versa for its refined finish and reliable outcomes, making it a great option for those looking for subtle yet noticeable improvements.",

                //technology
                "technology_title" => null,
                "technology_sub_title" => null,
                "technology_image" => null,
                "technology_description" => null,

                //process
                "process_title" => null,
                "process_sub_title" => null,
                "process_image" => null,
                "process_description" => null,

                //how_works
                "how_works_title" => null,
                "how_works_sub_title" => null,
                "how_works_image" => null,
                "how_works_description" => null,

                //testimonial
                "testimonial_title" => "What People Are Saying",
                "testimonial_sub_title" => "testimonial",


                //others
                "others_title" => null,
                "others_sub_title" => null,
                "others_image" => null,
                "others_description" => null,

                // others2
                "others2_title" => null,
                "others2_sub_title" => null,
                "others2_image" => null,
                "others2_description" => null,
            ],
            [
                'sub_service_id' => 7,
                // definition
                'definition_title'=>"Experience the Beauty of Smooth Skin",
                'definition_sub_title'=>"What is Laser Hair Removal?",
                'definition_description'=>"Laser Hair Removal is a safe, effective treatment designed to reduce unwanted hair by targeting the hair follicles with concentrated light energy. This light is absorbed by the pigment in the hair, damaging the follicle to prevent future growth. Over a series of sessions, you'll enjoy smoother skin with significantly reduced hair regrowth.",
                'definition_image'=>'backend/images/botox_def.png',

                // benefits
                "benefits_title"=> "Silky to the Touch",
                "benefits_sub_title"=> "Benefits of Laser I lair Removal",
                "benefits_description"=> "Laser Hair Removal offers a safe, long-lasting solution for reducing unwanted hair on virtually any area of the body. Unlike shaving or waxing, which provide only temporary results, laser treatments target the hair follicle to significantly reduce regrowth over time. This means smoother skin with fewer ingrown hairs, less irritation, and no more daily maintenance. The treatment is precise, fast, and increasingly comfortable thanks to advanced laser technology — making it ideal even for sensitive areas. With each session, you'll notice your skin becoming softer, more even-toned, and virtually hair-free. Whether you're looking to simplify your beauty routine or enhance your confidence, Laser Hair Removal is a convenient, effective choice that delivers lasting results you can both see and feel.",
                "benefits_image"=> null,

                //candidate
                "candidate_title"=> null,
                "candidate_sub_title"=> null,
                "candidate_description"=> null,
                "candidate_image" => null,


                //procedure
                "procedure_title" =>null,
                "procedure_sub_title" => null,
                "procedure_description" => null,
                "procedure_image" =>null,

                //result
                "result_title" =>"Results That Speak for Themselves",
                "result_sub_title" => "nullPost-Treatment Results & Care",
                "result_description" => "At Esteves Aesthetics & Med Spa, our clients enjoy real, visible transformations — smoother skin, reduced hair growth, and long-lasting confidence with every session. Backed by advanced laser technology and a personalized approach, our results are not only seen but truly felt.",
                "result_image" => null,

                //consultation
                "consultation_title" => "Schedule Your Botox Consultation",
                "consultation_sub_title" => null,
                "consultation_description" => "To schedule your Botox consultation, please visit our website and contact us. We look forward to helping you achieve your aesthetic goals with Botox.",
                "consultation_image" => null,

                // after before
                "after_before_title" => null,
                "after_before_sub_title" => null,
                "after_before_image_1" => null,
                "after_before_image_2" =>null,
                "after_before_image_3" =>null,
                //option
                "option_title" => null,
                "option_sub_title" => null,
                "option_description" => null,
                "option_image" => null,

                //recovery
                "recovery_title" => null,
                "recovery_sub_title" => null,
                "recovery_image" => null,
                "recovery_description" => null,

                // choose
                "choose_title" =>"Advanced Technology. Real Results.",
                "choose_sub_title" => "Why Choose Esteves Aesthetics",
                "choose_image" => "backend/images/why_choose.jpg",
                "choose_description" => "At Esteves Aesthetics & Med Spa, we combine medical-grade technology with personalized care to deliver laser hair removal treatments that are safe, effective, and tailored to your unique needs. Our licensed professionals have advanced training in laser treatments, ensuring you receive optimal results with minimal discomfort and downtime.

                We don’t believe in one-size-fits-all beauty. That’s why every treatment begins with a thorough consultation, so we can assess your skin type, hair density, and goals to create a plan that works for you. Whether you're treating a small area or going full body, you'll experience precision, comfort, and professionalism from start to finish.",

                //treatment
                "treatment_title" => "Tailored Hair Removal Coverage",
                "treatment_sub_title" => "Treatment Areas",
                "treatment_image" => "backend/images/treatment.png",
                "treatment_description" => 'Laser Hair Removal is versatile and can be used on most areas of the body, including',

                //difference
                "difference_title" => null,
                "difference_sub_title" => null,
                "difference_image" => null,
                "difference_description" => null,

                //versa
                "versa_title" => null,
                "versa_sub_title" =>    null,
                "versa_image" => null,
                "versa_description" => null,

                //technology
                "technology_title" => null,
                "technology_sub_title" => null,
                "technology_image" => null,
                "technology_description" => null,

                //process
                "process_title" => null,
                "process_sub_title" => null,
                "process_image" => null,
                "process_description" => null,

                //how_works
                "how_works_title" => null,
                "how_works_sub_title" => null,
                "how_works_image" => null,
                "how_works_description" => null,

                //testimonial
                "testimonial_title" => null,
                "testimonial_sub_title" => null,


                //others
                "others_title" => "Let’s Get You Laser-Ready!",
                "others_sub_title" => "Your First Step Toward Hair-Free Confidence",
                "others_image" => "backend/images/others.jpg",
                "others_description" => " Before your first laser hair removal session, we’ll start with a personalized consultation to assess your skin type, hair color, and treatment goals. This ensures the safest, most effective results tailored just for you. You’ll also receive detailed prep instructions — like avoiding sun exposure, shaving the treatment area, and pausing certain skincare products. Our expert team is here to guide you through every step, so you feel informed, confident, and completely ready for your smooth skin journey.",

                // others2
                "others2_title" => null,
                "others2_sub_title" => null,
                "others2_image" => null,
                "others2_description" => null,
            ],
            [
                'sub_service_id' => 8,
                // definition
                'definition_title'=>"Powerful. Non-Ablative Skin Rejuvenation",
                'definition_sub_title'=>"What is ClearLift?",
                'definition_description'=>"ClearLift™ is a revolutionary non-ablative laser treatment designed to rejuvenate your skin from within — with zero downtime and virtually no discomfort. Unlike traditional ablative lasers that remove layers of skin, ClearLift uses fractional Q-switched laser technology to stimulate collagen deep beneath the surface, tightening the skin and improving tone, texture, and clarity — all without damaging the outer layer of your skin.

                It’s often referred to as the “Lunchtime Facelift” due to its quick, gentle, and effective results.",
                'definition_image'=>'backend/images/botox_def.png',

                // benefits
                "benefits_title"=> "Silky to the Touch",
                "benefits_sub_title"=> "Benefits of Laser I lair Removal",
                "benefits_description"=> "Laser Hair Removal offers a safe, long-lasting solution for reducing unwanted hair on virtually any area of the body. Unlike shaving or waxing, which provide only temporary results, laser treatments target the hair follicle to significantly reduce regrowth over time. This means smoother skin with fewer ingrown hairs, less irritation, and no more daily maintenance. The treatment is precise, fast, and increasingly comfortable thanks to advanced laser technology — making it ideal even for sensitive areas. With each session, you'll notice your skin becoming softer, more even-toned, and virtually hair-free. Whether you're looking to simplify your beauty routine or enhance your confidence, Laser Hair Removal is a convenient, effective choice that delivers lasting results you can both see and feel.",
                "benefits_image"=> null,

                //candidate
                "candidate_title"=> null,
                "candidate_sub_title"=> null,
                "candidate_description"=> null,
                "candidate_image" => null,


                //procedure
                "procedure_title" =>null,
                "procedure_sub_title" => null,
                "procedure_description" => null,
                "procedure_image" =>null,

                //result
                "result_title" =>"Results That Speak for Themselves",
                "result_sub_title" => "nullPost-Treatment Results & Care",
                "result_description" => "At Esteves Aesthetics & Med Spa, our clients enjoy real, visible transformations — smoother skin, reduced hair growth, and long-lasting confidence with every session. Backed by advanced laser technology and a personalized approach, our results are not only seen but truly felt.",
                "result_image" => null,

                //consultation
                "consultation_title" => "Schedule Your Botox Consultation",
                "consultation_sub_title" => null,
                "consultation_description" => "To schedule your Botox consultation, please visit our website and contact us. We look forward to helping you achieve your aesthetic goals with Botox.",
                "consultation_image" => null,

                // after before
                "after_before_title" => null,
                "after_before_sub_title" => null,
                "after_before_image_1" => null,
                "after_before_image_2" =>null,
                "after_before_image_3" =>null,
                //option
                "option_title" => null,
                "option_sub_title" => null,
                "option_description" => null,
                "option_image" => null,

                //recovery
                "recovery_title" => null,
                "recovery_sub_title" => null,
                "recovery_image" => null,
                "recovery_description" => null,

                // choose
                "choose_title" =>"Advanced Technology. Real Results.",
                "choose_sub_title" => "Why Choose Esteves Aesthetics",
                "choose_image" => "backend/images/why_choose.jpg",
                "choose_description" => "At Esteves Aesthetics & Med Spa, we combine medical-grade technology with personalized care to deliver laser hair removal treatments that are safe, effective, and tailored to your unique needs. Our licensed professionals have advanced training in laser treatments, ensuring you receive optimal results with minimal discomfort and downtime.

                We don’t believe in one-size-fits-all beauty. That’s why every treatment begins with a thorough consultation, so we can assess your skin type, hair density, and goals to create a plan that works for you. Whether you're treating a small area or going full body, you'll experience precision, comfort, and professionalism from start to finish.",

                //treatment
                "treatment_title" => "The ClearLift Difference",
                "treatment_sub_title" => "Treatment Areas of laser hair removal",
                "treatment_image" => "backend/images/treatment.png",
                "treatment_description" => 'See how this non-ablative laser technology offers visible, lasting results with no disruption to your routine.',

                //difference
                "difference_title" => null,
                "difference_sub_title" => null,
                "difference_image" => null,
                "difference_description" => null,

                //versa
                "versa_title" => null,
                "versa_sub_title" =>    null,
                "versa_image" => null,
                "versa_description" => null,

                //technology
                "technology_title" => null,
                "technology_sub_title" => null,
                "technology_image" => null,
                "technology_description" => null,

                //process
                "process_title" => null,
                "process_sub_title" => null,
                "process_image" => null,
                "process_description" => null,

                 //how_works
                "how_works_title" => "ClearLift Laser Treatment",
                "how_works_sub_title" => "How Does It Work",
                "how_works_image" => "backend/images/others.jpg",
                "how_works_description" => "ClearLift delivers short, powerful bursts of light energy into the dermis using a non-ablative Q-switched Nd:YAG laser, which stimulates natural collagen production without harming the top layer of skin. The result is firmer, younger-looking skin with reduced wrinkles, fine lines, pigmentation, and more — all achieved safely and comfortably.",

                //testimonial
                "testimonial_title" => null,
                "testimonial_sub_title" => null,

                //others
                "others_title" => null,
                "others_sub_title" => null,
                "others_image" => null,
                "others_description" =>null,

                // others2
                "others2_title" => null,
                "others2_sub_title" => null,
                "others2_image" => null,
                "others2_description" => null,
            ],
            [
                'sub_service_id' => 9,
                // definition
                'definition_title'=>"Reveal Radiant Skin with Dye-VL",
                'definition_sub_title'=>"What Is Dye-VL",
                'definition_description'=>"Dye-VL is an advanced light-based technology used to treat vascular and pigmented skin lesions such as age spots, sunspots, rosacea, spider veins, and more. It works by emitting a specific spectrum of light that is absorbed by unwanted pigmentation and blood vessels, breaking them down without harming the surrounding tissue. The result? Clearer, brighter, and more evenly toned skin with minimal discomfort and downtime.",
                'definition_image'=>'backend/images/botox_def.png',

                // benefits
                "benefits_title"=> "Silky to the Touch",
                "benefits_sub_title"=> "Benefits of Laser I lair Removal",
                "benefits_description"=> "Laser Hair Removal offers a safe, long-lasting solution for reducing unwanted hair on virtually any area of the body. Unlike shaving or waxing, which provide only temporary results, laser treatments target the hair follicle to significantly reduce regrowth over time. This means smoother skin with fewer ingrown hairs, less irritation, and no more daily maintenance. The treatment is precise, fast, and increasingly comfortable thanks to advanced laser technology — making it ideal even for sensitive areas. With each session, you'll notice your skin becoming softer, more even-toned, and virtually hair-free. Whether you're looking to simplify your beauty routine or enhance your confidence, Laser Hair Removal is a convenient, effective choice that delivers lasting results you can both see and feel.",
                "benefits_image"=> null,

                //candidate
                "candidate_title"=> null,
                "candidate_sub_title"=> null,
                "candidate_description"=> null,
                "candidate_image" => null,


                //procedure
                "procedure_title" =>null,
                "procedure_sub_title" => null,
                "procedure_description" => null,
                "procedure_image" =>null,

                //result
                "result_title" =>"Results That Speak for Themselves",
                "result_sub_title" => "nullPost-Treatment Results & Care",
                "result_description" => "At Esteves Aesthetics & Med Spa, our clients enjoy real, visible transformations — smoother skin, reduced hair growth, and long-lasting confidence with every session. Backed by advanced laser technology and a personalized approach, our results are not only seen but truly felt.",
                "result_image" => null,

                //consultation
                "consultation_title" => "Schedule Your Botox Consultation",
                "consultation_sub_title" => null,
                "consultation_description" => "To schedule your Botox consultation, please visit our website and contact us. We look forward to helping you achieve your aesthetic goals with Botox.",
                "consultation_image" => null,

                // after before
                "after_before_title" => null,
                "after_before_sub_title" => null,
                "after_before_image_1" => null,
                "after_before_image_2" =>null,
                "after_before_image_3" =>null,
                //option
                "option_title" => null,
                "option_sub_title" => null,
                "option_description" => null,
                "option_image" => null,

                //recovery
                "recovery_title" => null,
                "recovery_sub_title" => null,
                "recovery_image" => null,
                "recovery_description" => null,

                // choose
                "choose_title" =>"Advanced Technology. Real Results.",
                "choose_sub_title" => "Why Choose Esteves Aesthetics",
                "choose_image" => "backend/images/why_choose.jpg",
                "choose_description" => "At Esteves Aesthetics & Med Spa, we combine medical-grade technology with personalized care to deliver laser hair removal treatments that are safe, effective, and tailored to your unique needs. Our licensed professionals have advanced training in laser treatments, ensuring you receive optimal results with minimal discomfort and downtime.

                We don’t believe in one-size-fits-all beauty. That’s why every treatment begins with a thorough consultation, so we can assess your skin type, hair density, and goals to create a plan that works for you. Whether you're treating a small area or going full body, you'll experience precision, comfort, and professionalism from start to finish.",

                //treatment
                "treatment_title" => "The ClearLift Difference",
                "treatment_sub_title" => "Treatment Areas of laser hair removal",
                "treatment_image" => "backend/images/treatment.png",
                "treatment_description" => 'See how this non-ablative laser technology offers visible, lasting results with no disruption to your routine.',

                //difference
                "difference_title" => null,
                "difference_sub_title" => null,
                "difference_image" => null,
                "difference_description" => null,

                //versa
                "versa_title" => null,
                "versa_sub_title" =>    null,
                "versa_image" => null,
                "versa_description" => null,

                //technology
                "technology_title" => null,
                "technology_sub_title" => null,
                "technology_image" => null,
                "technology_description" => null,

                //process
                "process_title" => null,
                "process_sub_title" => null,
                "process_image" => null,
                "process_description" => null,

                //how_works
                "how_works_title" => "ClearLift Laser Treatment",
                "how_works_sub_title" => "How Does It Work",
                "how_works_image" => "backend/images/others.jpg",
                "how_works_description" => "ClearLift delivers short, powerful bursts of light energy into the dermis using a non-ablative Q-switched Nd:YAG laser, which stimulates natural collagen production without harming the top layer of skin. The result is firmer, younger-looking skin with reduced wrinkles, fine lines, pigmentation, and more — all achieved safely and comfortably.",

                //testimonial
                "testimonial_title" => null,
                "testimonial_sub_title" => null,


               //others
                "others_title" => null,
                "others_sub_title" =>null,
                "others_image" => null,
                "others_description" => null,

                // others2
                "others2_title" => null,
                "others2_sub_title" => null,
                "others2_image" => null,
                "others2_description" => null,
            ],
            [
                'sub_service_id' => 10,
                // definition
                'definition_title'=>"Painless Solution for Stubborn Nail Fungus",
                'definition_sub_title'=>"What Is Laser Nail Fungus Therapy?",
                'definition_description'=>"Laser nail fungus therapy is a non-invasive, FDA-cleared treatment that uses targeted laser light to eliminate fungal infections beneath the nail bed. Unlike topical creams or oral medications, laser therapy penetrates the nail plate to kill the fungus at its source — without side effects or long recovery periods.",
                'definition_image'=>'backend/images/botox_def.png',

                // benefits
                "benefits_title"=> "What Makes Laser Therapy So Effective?",
                "benefits_sub_title"=> "Benefits of Laser Nail Fungus Therapy",
                "benefits_description"=> "See how this non-ablative laser technology offers visible, lasting results with no disruption to your routine.",
                "benefits_image"=> "backend/images/benefit.png",

                //candidate
                "candidate_title"=> null,
                "candidate_sub_title"=> null,
                "candidate_description"=> null,
                "candidate_image" => null,


                //procedure
                "procedure_title" =>null,
                "procedure_sub_title" => null,
                "procedure_description" => null,
                "procedure_image" =>null,

                //result
                "result_title" =>"Results & Recovery",
                "result_sub_title" => "Nail-Treatment Results & Care",
                "result_description" => "Improvement won’t be immediate — as the fungus dies off, your healthy nail will gradually grow in. Most patients see clearer, healthier nails in 3–6 months. Multiple sessions may be recommended for severe cases.",
                "result_image" => null,

                //consultation
                "consultation_title" => "Schedule Your Botox Consultation",
                "consultation_sub_title" => null,
                "consultation_description" => "To schedule your Botox consultation, please visit our website and contact us. We look forward to helping you achieve your aesthetic goals with Botox.",
                "consultation_image" => null,

                // after before
                "after_before_title" => null,
                "after_before_sub_title" => null,
                "after_before_image_1" => null,
                "after_before_image_2" =>null,
                "after_before_image_3" =>null,
                //option
                "option_title" => null,
                "option_sub_title" => null,
                "option_description" => null,
                "option_image" => null,

                //recovery
                "recovery_title" => null,
                "recovery_sub_title" => null,
                "recovery_image" => null,
                "recovery_description" => null,

                // choose
                "choose_title" =>"Trusted Care for Healthier, Fungus-Free Nails",
                "choose_sub_title" => "Why Choose Esteves Aesthetics",
                "choose_image" => "backend/images/why_choos.png",
                "choose_description" => "At Esteves Aesthetics, we believe in making your treatment experience as smooth and effective as possible. Your journey begins with a personalized consultation to assess the condition of your nails and determine if laser therapy is the right solution for you. During the treatment, a specialized laser device targets and penetrates the nail bed, destroying the fungus without harming the surrounding skin or tissue. The procedure is quick, comfortable, and requires no downtime, allowing you to return to your day immediately. With each session, you'll be one step closer to healthier, clearer nails — and our expert team will be with you every step of the way to ensure optimal results and care.",

                //treatment
                "treatment_title" => "Our Laser Nail Therapy",
                "treatment_sub_title" => "Treatment Process",
                "treatment_image" => "backend/images/treatment.png",
                "treatment_description" => 'See how this non-ablative laser technology offers visible, lasting results with no disruption to your routine.',

                //difference
                "difference_title" => null,
                "difference_sub_title" => null,
                "difference_image" => null,
                "difference_description" => null,

                //versa
                "versa_title" => null,
                "versa_sub_title" =>    null,
                "versa_image" => null,
                "versa_description" => null,

                //technology
                "technology_title" => null,
                "technology_sub_title" => null,
                "technology_image" => null,
                "technology_description" => null,

                //process
                "process_title" => "Our Laser Nail Therapy ",
                "process_sub_title" =>  "Treatment Process",
                "process_image" => "backend/images/process.png",
                "process_description" => "At Esteves Aesthetics, we believe in making your treatment experience as smooth and effective as possible. Your journey begins with a personalized consultation to assess the condition of your nails and determine if laser therapy is the right solution for you. During the treatment, a specialized laser device targets and penetrates the nail bed, destroying the fungus without harming the surrounding skin or tissue. The procedure is quick, comfortable, and requires no downtime, allowing you to return to your day immediately. With each session, you'll be one step closer to healthier, clearer nails — and our expert team will be with you every step of the way to ensure optimal results and care.",

                //how_works
                "how_works_title" => "ClearLift Laser Treatment",
                "how_works_sub_title" => "How Does It Work",
                "how_works_image" => "backend/images/others.jpg",
                "how_works_description" => "ClearLift delivers short, powerful bursts of light energy into the dermis using a non-ablative Q-switched Nd:YAG laser, which stimulates natural collagen production without harming the top layer of skin. The result is firmer, younger-looking skin with reduced wrinkles, fine lines, pigmentation, and more — all achieved safely and comfortably.",

                //testimonial
                "testimonial_title" => null,
                "testimonial_sub_title" => null,

                //others
                "others_title" => "Let’s Get You Laser-Ready!",
                "others_sub_title" => "Your First Step Toward Hair-Free Confidence",
                "others_image" => "backend/images/others.jpg",
                "others_description" => " Before your first laser hair removal session, we’ll start with a personalized consultation to assess your skin type, hair color, and treatment goals. This ensures the safest, most effective results tailored just for you. You’ll also receive detailed prep instructions — like avoiding sun exposure, shaving the treatment area, and pausing certain skincare products. Our expert team is here to guide you through every step, so you feel informed, confident, and completely ready for your smooth skin journey.",

                // others2
                "others2_title" => null,
                "others2_sub_title" => null,
                "others2_image" => null,
                "others2_description" => null,
            ],
            [
                'sub_service_id' => 11,
                // definition
                'definition_title'=>"What is Tattoo Removal?",
                'definition_sub_title'=>"What is Tattoo Removal?",
                'definition_description'=>"A tattoo is created by depositing ink particles permanently into the dermis layer of the skin. Laser tattoo removal works by targeting these particles with highly concentrated beams of light. The laser energy breaks the ink into tiny fragments, which are then naturally flushed away by your body’s immune system over the following weeks. This process gradually fades the tattoo with each treatment session.",
                'definition_image'=>'backend/images/botox_def.png',

                // benefits
                "benefits_title"=> "Benefits of Tattoo Removal",
                "benefits_sub_title"=> "Benefits",
                "benefits_description"=> "Choosing to remove a tattoo can be a powerful decision for your self-confidence and lifestyle. Benefits include ",
                "benefits_image"=> "backend/images/benefit.png",

                //candidate
                "candidate_title"=> "The Candidates ",
                "candidate_sub_title"=> "The Candidates ",
                "candidate_description"=> "Tattoo removal is a great option for many, but the best candidates generally are",
                "candidate_image" => "backend/images/candidate.png",


                //procedure
                "procedure_title" =>"Consultation and Preparation",
                "procedure_sub_title" => null,
                "procedure_description" => null,
                "procedure_image" =>null,

                //result
                "result_title" =>"Results & Recovery",
                "result_sub_title" => "Aftercare & Results",
                "result_description" => "Right after treatment, the area will be tender. Keep it clean, moisturized, and protected. Avoid sun, soaking, and scratching. Strict sun protection is key once healed. Proper care ensures better results and smoother healing.",
                "result_image" => null,

                //consultation
                "consultation_title" => "Schedule Your Botox Consultation",
                "consultation_sub_title" => null,
                "consultation_description" => "To schedule your Botox consultation, please visit our website and contact us. We look forward to helping you achieve your aesthetic goals with Botox.",
                "consultation_image" => null,

                // after before
                "after_before_title" => null,
                "after_before_sub_title" => null,
                "after_before_image_1" => null,
                "after_before_image_2" =>null,
                "after_before_image_3" =>null,
                //option
                "option_title" => null,
                "option_sub_title" => null,
                "option_description" => null,
                "option_image" => null,

                //recovery
                "recovery_title" => null,
                "recovery_sub_title" => null,
                "recovery_image" => null,
                "recovery_description" => null,

                // choose
                "choose_title" =>"Why choose Esteves Aesthetics",
                "choose_sub_title" => "Why choose US",
                "choose_image" => "backend/images/why_choos.png",
                "choose_description" => "If you’re ready to restore youthful fullness and boost your skin’s natural collagen, Sculptra may be the perfect treatment for you. Contact Esteves Aesthetics today to book your consultation and begin your journey toward a naturally refreshed appearance.",

                //treatment
                "treatment_title" => "Our Laser Nail Therapy",
                "treatment_sub_title" => "Treatment Process",
                "treatment_image" => "backend/images/treatment.png",
                "treatment_description" => 'See how this non-ablative laser technology offers visible, lasting results with no disruption to your routine.',

                //difference
                "difference_title" => null,
                "difference_sub_title" => null,
                "difference_image" => null,
                "difference_description" => null,

                //versa
                "versa_title" => null,
                "versa_sub_title" =>    null,
                "versa_image" => null,
                "versa_description" => null,

                //technology
                "technology_title" => "The Technology Behind the Transformation",
                "technology_sub_title" => "The Technology",
                "technology_image" => null,
                "technology_description" => "At Esteves Aesthetics, we utilize cutting-edge Q-Switched Nd:YAG Laser technology. This system is renowned for its precision and effectiveness across a wide spectrum of ink colors.",

                //process
                "process_title" => null,
                "process_sub_title" =>  null,
                "process_image" => null,
                "process_description" => null,

                //how_works
                "how_works_title" => "ClearLift Laser Treatment",
                "how_works_sub_title" => "How Does It Work",
                "how_works_image" => null,
                "how_works_description" => "ClearLift delivers short, powerful bursts of light energy into the dermis using a non-ablative Q-switched Nd:YAG laser, which stimulates natural collagen production without harming the top layer of skin. The result is firmer, younger-looking skin with reduced wrinkles, fine lines, pigmentation, and more — all achieved safely and comfortably.",

                //testimonial
                "testimonial_title" => null,
                "testimonial_sub_title" => null,

                //others
                "others_title" => null,
                "others_sub_title" => null,
                "others_image" => null,
                "others_description" => null,

                // others2
                "others2_title" => null,
                "others2_sub_title" => null,
                "others2_image" => null,
                "others2_description" => null,
            ],
            [
                'sub_service_id' => 12,
                // definition
                'definition_title'=>"It’s All About Harmony",
                'definition_sub_title'=>"What is Facial Balancing?",
                'definition_description'=>"Facial balancing is a customized, non-surgical treatment plan designed to improve facial symmetry, replace lost volume, and create smoother contours. It goes beyond addressing individual wrinkles or lines it takes a holistic view of your face to ensure all your features work in harmony.",
                'definition_image'=>'backend/images/botox_def.png',

                // benefits
                "benefits_title"=> "Benefits of Tattoo Removal",
                "benefits_sub_title"=> "Benefits",
                "benefits_description"=> "Choosing to remove a tattoo can be a powerful decision for your self-confidence and lifestyle. Benefits include ",
                "benefits_image"=> "backend/images/benefit.png",

                //candidate
                "candidate_title"=> "The Candidates ",
                "candidate_sub_title"=> "The Candidates ",
                "candidate_description"=> "Tattoo removal is a great option for many, but the best candidates generally are",
                "candidate_image" => "backend/images/candidate.png",


                //procedure
                "procedure_title" =>"Consultation and Preparation",
                "procedure_sub_title" => null,
                "procedure_description" => null,
                "procedure_image" =>null,

                //result
                "result_title" =>"Results & Recovery",
                "result_sub_title" => "Aftercare & Results",
                "result_description" => "Right after treatment, the area will be tender. Keep it clean, moisturized, and protected. Avoid sun, soaking, and scratching. Strict sun protection is key once healed. Proper care ensures better results and smoother healing.",
                "result_image" => null,

                //consultation
                "consultation_title" => "Schedule Your Botox Consultation",
                "consultation_sub_title" => null,
                "consultation_description" => "To schedule your Botox consultation, please visit our website and contact us. We look forward to helping you achieve your aesthetic goals with Botox.",
                "consultation_image" => null,

                // after before
                "after_before_title" => null,
                "after_before_sub_title" => null,
                "after_before_image_1" => null,
                "after_before_image_2" =>null,
                "after_before_image_3" =>null,
                //option
                "option_title" => null,
                "option_sub_title" => null,
                "option_description" => null,
                "option_image" => null,

                //recovery
                "recovery_title" => "What to Expect During Your Treatment",
                "recovery_sub_title" => "Aftercare & Recovery",
                "recovery_image" => null,
                "recovery_description" => "Recovery is generally minimal. You may experience mild swelling, redness, or bruising, but these usually resolve within a few days. We’ll provide detailed aftercare instructions, which may include avoiding strenuous exercise, excessive sun exposure, and certain skincare products temporarily. Most clients return to their daily routine right away.",

                // choose
                "choose_title" =>"Why choose Esteves Aesthetics",
                "choose_sub_title" => "Why choose US",
                "choose_image" => "backend/images/why_choos.png",
                "choose_description" => "If you’re ready to restore youthful fullness and boost your skin’s natural collagen, Sculptra may be the perfect treatment for you. Contact Esteves Aesthetics today to book your consultation and begin your journey toward a naturally refreshed appearance.",

                //treatment
                "treatment_title" => "Our Facial Balancing Treatments Include",
                "treatment_sub_title" => null,
                "treatment_image" => null,
                "treatment_description" => null,

                //difference
                "difference_title" => null,
                "difference_sub_title" => null,
                "difference_image" => null,
                "difference_description" => null,

                //versa
                "versa_title" => null,
                "versa_sub_title" =>    null,
                "versa_image" => null,
                "versa_description" => null,

                //technology
                "technology_title" => "The Technology Behind the Transformation",
                "technology_sub_title" => "The Technology",
                "technology_image" => null,
                "technology_description" => "At Esteves Aesthetics, we utilize cutting-edge Q-Switched Nd:YAG Laser technology. This system is renowned for its precision and effectiveness across a wide spectrum of ink colors.",

                //process
                "process_title" => "What to Expect During Your Treatment",
                "process_sub_title" =>  "The Process",
                "process_image" => null,
                "process_description" => "Every facial balancing treatment begins with a thorough consultation. We’ll discuss your concerns and goals, then create a fully customized treatment plan. Most treatments are quick and comfortable, performed right in our office with topical numbing as needed. You’ll be involved throughout the process—we may use a mirror so you can see the transformation in real-time. Treatments typically take 30–60 minutes, with results that can be seen immediately or within days.",

                //how_works
                "how_works_title" => "ClearLift Laser Treatment",
                "how_works_sub_title" => "How Does It Work",
                "how_works_image" => null,
                "how_works_description" => "ClearLift delivers short, powerful bursts of light energy into the dermis using a non-ablative Q-switched Nd:YAG laser, which stimulates natural collagen production without harming the top layer of skin. The result is firmer, younger-looking skin with reduced wrinkles, fine lines, pigmentation, and more — all achieved safely and comfortably.",

                //testimonial
                "testimonial_title" => null,
                "testimonial_sub_title" => null,

                //others
               "others_title" => "Ready for Renewed Skin?",
                "others_sub_title" => null,
                "others_image" => null,
                "others_description" => "Uncover a brighter, smoother, and more youthful complexion with a professional chemical peel at Esteves Aesthetics. Schedule a consultation today to find the perfect peel for your skin.",

                // others2
                "others2_title" => null,
                "others2_sub_title" => null,
                "others2_image" => null,
                "others2_description" => null,
            ],
            [
                'sub_service_id' => 13,
                // definition
                'definition_title'=>"It’s All About Harmony",
                'definition_sub_title'=>"What Are Chemical Peels?",
                'definition_description'=>"A chemical peel is a professional skin-resurfacing treatment that uses a carefully formulated solution to exfoliate the skin. As the outer layers peel away, they reveal healthier, more even-toned skin underneath. This process stimulates collagen production, improving skin texture, tone, and clarity over time.",
                'definition_image'=>'backend/images/botox_def.png',

                // benefits
                "benefits_title"=> "Benefits of Chemical Peels",
                "benefits_sub_title"=> "Benefits",
                "benefits_description"=> "Choosing to remove a tattoo can be a powerful decision for your self-confidence and lifestyle. Benefits include ",
                "benefits_image"=> "backend/images/benefit.png",

                //candidate
                "candidate_title"=> "Ideal Candidates",
                "candidate_sub_title"=> "Ideal Candidates",
                "candidate_description"=> "Chemical peels are suitable for most skin types and tones. You may be a good candidate if you",
                "candidate_image" => "backend/images/candidate.png",


                //procedure
                "procedure_title" =>"Consultation and Preparation",
                "procedure_sub_title" => null,
                "procedure_description" => null,
                "procedure_image" =>null,

                //result
                "result_title" =>"Recovery varies based on peel depth",
                "result_sub_title" => "Aftercare & Results",
                "result_description" => null,
                "result_image" => null,

                //consultation
                "consultation_title" => "Schedule Your Botox Consultation",
                "consultation_sub_title" => null,
                "consultation_description" => "To schedule your Botox consultation, please visit our website and contact us. We look forward to helping you achieve your aesthetic goals with Botox.",
                "consultation_image" => null,

                // after before
                "after_before_title" => null,
                "after_before_sub_title" => null,
                "after_before_image_1" => null,
                "after_before_image_2" =>null,
                "after_before_image_3" =>null,
                //option
                "option_title" => null,
                "option_sub_title" => null,
                "option_description" => null,
                "option_image" => null,

                //recovery
                "recovery_title" => null,
                "recovery_sub_title" => null,
                "recovery_image" => null,
                "recovery_description" => null,

                // choose
                "choose_title" =>"Why choose Esteves Aesthetics",
                "choose_sub_title" => "Why choose US",
                "choose_image" => "backend/images/why_choos.png",
                "choose_description" => "If you’re ready to restore youthful fullness and boost your skin’s natural collagen, Sculptra may be the perfect treatment for you. Contact Esteves Aesthetics today to book your consultation and begin your journey toward a naturally refreshed appearance.",

                //treatment
                "treatment_title" => "Types of Chemical Peels",
                "treatment_sub_title" => null,
                "treatment_image" => null,
                "treatment_description" => null,

                //difference
                "difference_title" => null,
                "difference_sub_title" => null,
                "difference_image" => null,
                "difference_description" => null,

                //versa
                "versa_title" => null,
                "versa_sub_title" =>    null,
                "versa_image" => null,
                "versa_description" => null,

                //technology
                "technology_title" => null,
                "technology_sub_title" => null,
                "technology_image" => null,
                "technology_description" => null,

                //process
                "process_title" => "What to Expect During Your Treatment",
                "process_sub_title" =>  "The Process",
                "process_image" => null,
                "process_description" => "Your treatment will begin with a thorough skin cleanse. The chemical solution is then applied evenly to your skin. You may feel a mild tingling or warming sensation during the process. Depending on the peel depth, the procedure can take between 15–45 minutes. Once the solution is removed, a soothing cream or serum is applied to calm the skin.",

                //how_works
                "how_works_title" => null,
                "how_works_sub_title" => null,
                "how_works_image" => null,
                "how_works_description" => null,

                //testimonial
                "testimonial_title" => null,
                "testimonial_sub_title" => null,

                //others
                "others_title" => "Ready for Renewed Skin?",
                "others_sub_title" => null,
                "others_image" => null,
                "others_description" => "Uncover a brighter, smoother, and more youthful complexion with a professional chemical peel at Esteves Aesthetics. Schedule a consultation today to find the perfect peel for your skin.",

                // others2
                "others2_title" => null,
                "others2_sub_title" => null,
                "others2_image" => null,
                "others2_description" => null,
            ],
            [
                'sub_service_id' => 14,
                // definition
                'definition_title'=>"It’s All About Harmony",
                'definition_sub_title'=>"What Are Microneedling?",
                'definition_description'=>"A chemical peel is a professional skin-resurfacing treatment that uses a carefully formulated solution to exfoliate the skin. As the outer layers peel away, they reveal healthier, more even-toned skin underneath. This process stimulates collagen production, improving skin texture, tone, and clarity over time.",
                'definition_image'=>'backend/images/botox_def.png',

                // benefits
                "benefits_title"=> "What Makes Custom Facials Worth It",
                "benefits_sub_title"=> "Benefits of Microneedling",
                "benefits_description"=> "Removing a tattoo doesn’t just change your skin—it can change how you feel. Laser tattoo removal at Esteves Aesthetics offers:",
                "benefits_image"=> "backend/images/benefit.png",

                //candidate
                "candidate_title"=> "Is This Facial Right for You?",
                "candidate_sub_title"=> "Ideal Candidates",
                "candidate_description"=> "If you're generally healthy and ready to part ways with your tattoo, you're likely a candidate. Ideal individuals include those who:",
                "candidate_image" => "backend/images/candidate.png",


                //procedure
                "procedure_title" =>"Consultation and Preparation",
                "procedure_sub_title" => null,
                "procedure_description" => null,
                "procedure_image" =>null,

                //result
                "result_title" =>"Recovery varies based on peel depth",
                "result_sub_title" => "Aftercare & Results",
                "result_description" => null,
                "result_image" => null,

                //consultation
                "consultation_title" => "Your Personalized Experience Begins Here",
                "consultation_sub_title" => "Consultation & Preparation at Esteves Aesthetics",
                "consultation_description" => "Every journey begins with a thorough consultation. During your visit, our team will assess your tattoo's size, color, age, and depth, as well as your skin type and medical history. We’ll also outline a treatment plan tailored to your needs and discuss what to expect before, during, and after the procedure—so you feel confident every step of the way.",
                "consultation_image" => "backend/images/consultation.jpg",

                // after before
                "after_before_title" => null,
                "after_before_sub_title" => null,
                "after_before_image_1" => null,
                "after_before_image_2" =>null,
                "after_before_image_3" =>null,
                //option
                "option_title" => null,
                "option_sub_title" => null,
                "option_description" => null,
                "option_image" => null,

                //recovery
                "recovery_title" => null,
                "recovery_sub_title" => null,
                "recovery_image" => null,
                "recovery_description" => null,

                // choose
                "choose_title" =>"Why choose Esteves Aesthetics",
                "choose_sub_title" => "Why choose US",
                "choose_image" => "backend/images/why_choos.png",
                "choose_description" => "If you’re ready to restore youthful fullness and boost your skin’s natural collagen, Sculptra may be the perfect treatment for you. Contact Esteves Aesthetics today to book your consultation and begin your journey toward a naturally refreshed appearance.",

                //treatment
                "treatment_title" => "Types of Chemical Peels",
                "treatment_sub_title" => null,
                "treatment_image" => null,
                "treatment_description" => null,

                //difference
                "difference_title" => null,
                "difference_sub_title" => null,
                "difference_image" => null,
                "difference_description" => null,

                //versa
                "versa_title" => null,
                "versa_sub_title" =>    null,
                "versa_image" => null,
                "versa_description" => null,

                //technology
                "technology_title" => null,
                "technology_sub_title" => null,
                "technology_image" => null,
                "technology_description" => null,

                //process
                "process_title" => "What to Expect During Your Treatment",
                "process_sub_title" =>  "The Process",
                "process_image" => null,
                "process_description" => "Your treatment will begin with a thorough skin cleanse. The chemical solution is then applied evenly to your skin. You may feel a mild tingling or warming sensation during the process. Depending on the peel depth, the procedure can take between 15–45 minutes. Once the solution is removed, a soothing cream or serum is applied to calm the skin.",

                //how_works
                "how_works_title" => null,
                "how_works_sub_title" => null,
                "how_works_image" => null,
                "how_works_description" => null,

                //testimonial
                "testimonial_title" => null,
                "testimonial_sub_title" => null,

                //others
                "others_title" => "nullTake the First Step Toward Clearer Skin",
                "others_sub_title" => "nullSay Goodbye to the Past — Start Fresh Today",
                "others_image" => null,
                "others_description" => "Ready to remove the ink and rediscover your skin? At Esteves Aesthetics, we’re here to help you feel more confident in your appearance with results you can see and feel. Schedule your consultation today and begin the journey toward a tattoo-free future—on your terms.",

                // others2
                "others2_title" => null,
                "others2_sub_title" => null,
                "others2_image" => null,
                "others2_description" => null,
            ],
            [
                'sub_service_id' => 17,
                // definition
                'definition_title'=>"It’s All About Harmony",
                'definition_sub_title'=>"What Are Skin Tag Removal?",
                'definition_description'=>"A chemical peel is a professional skin-resurfacing treatment that uses a carefully formulated solution to exfoliate the skin. As the outer layers peel away, they reveal healthier, more even-toned skin underneath. This process stimulates collagen production, improving skin texture, tone, and clarity over time.",
                'definition_image'=>'backend/images/botox_def.png',

                // benefits
                "benefits_title"=> "What Makes Custom Facials Worth It",
                "benefits_sub_title"=> "Benefits of Microneedling",
                "benefits_description"=> "Removing a tattoo doesn’t just change your skin—it can change how you feel. Laser tattoo removal at Esteves Aesthetics offers:",
                "benefits_image"=> "backend/images/benefit.png",

                //candidate
                "candidate_title"=> "Is This Facial Right for You?",
                "candidate_sub_title"=> "Ideal Candidates",
                "candidate_description"=> "If you're generally healthy and ready to part ways with your tattoo, you're likely a candidate. Ideal individuals include those who:",
                "candidate_image" => "backend/images/candidate.png",


                //procedure
                "procedure_title" =>"Consultation and Preparation",
                "procedure_sub_title" => null,
                "procedure_description" => null,
                "procedure_image" =>null,

                //result
                "result_title" =>"Recovery varies based on peel depth",
                "result_sub_title" => "Aftercare & Results",
                "result_description" => null,
                "result_image" => null,

                //consultation
                "consultation_title" => "Your Personalized Experience Begins Here",
                "consultation_sub_title" => "Consultation & Preparation at Esteves Aesthetics",
                "consultation_description" => "Every journey begins with a thorough consultation. During your visit, our team will assess your tattoo's size, color, age, and depth, as well as your skin type and medical history. We’ll also outline a treatment plan tailored to your needs and discuss what to expect before, during, and after the procedure—so you feel confident every step of the way.",
                "consultation_image" => "backend/images/consultation.jpg",

                // after before
                "after_before_title" => null,
                "after_before_sub_title" => null,
                "after_before_image_1" => null,
                "after_before_image_2" =>null,
                "after_before_image_3" =>null,
                //option
                "option_title" => null,
                "option_sub_title" => null,
                "option_description" => null,
                "option_image" => null,

                //recovery
                "recovery_title" => null,
                "recovery_sub_title" => null,
                "recovery_image" => null,
                "recovery_description" => null,

                // choose
                "choose_title" =>"Why choose Esteves Aesthetics",
                "choose_sub_title" => "Why choose US",
                "choose_image" => "backend/images/why_choos.png",
                "choose_description" => "If you’re ready to restore youthful fullness and boost your skin’s natural collagen, Sculptra may be the perfect treatment for you. Contact Esteves Aesthetics today to book your consultation and begin your journey toward a naturally refreshed appearance.",

                //treatment
                "treatment_title" => "Types of Chemical Peels",
                "treatment_sub_title" => null,
                "treatment_image" => null,
                "treatment_description" => null,

                //difference
                "difference_title" => null,
                "difference_sub_title" => null,
                "difference_image" => null,
                "difference_description" => null,

                //versa
                "versa_title" => null,
                "versa_sub_title" =>    null,
                "versa_image" => null,
                "versa_description" => null,

                //technology
                "technology_title" => null,
                "technology_sub_title" => null,
                "technology_image" => null,
                "technology_description" => null,

                //process
                "process_title" => "What to Expect During Your Treatment",
                "process_sub_title" =>  "The Process",
                "process_image" => null,
                "process_description" => "Your treatment will begin with a thorough skin cleanse. The chemical solution is then applied evenly to your skin. You may feel a mild tingling or warming sensation during the process. Depending on the peel depth, the procedure can take between 15–45 minutes. Once the solution is removed, a soothing cream or serum is applied to calm the skin.",

                //how_works
                "how_works_title" => null,
                "how_works_sub_title" => null,
                "how_works_image" => null,
                "how_works_description" => null,

                //testimonial
                "testimonial_title" => null,
                "testimonial_sub_title" => null,

                //others
                "others_title" => "nullTake the First Step Toward Clearer Skin",
                "others_sub_title" => "nullSay Goodbye to the Past — Start Fresh Today",
                "others_image" => null,
                "others_description" => "Ready to remove the ink and rediscover your skin? At Esteves Aesthetics, we’re here to help you feel more confident in your appearance with results you can see and feel. Schedule your consultation today and begin the journey toward a tattoo-free future—on your terms.",

                // others2
                "others2_title" => null,
                "others2_sub_title" => null,
                "others2_image" => null,
                "others2_description" => null,
            ],
            [
                'sub_service_id' => 15,
                // definition
                'definition_title'=>"It’s All About Harmony",
                'definition_sub_title'=>"What Are Opus Plasma ?",
                'definition_description'=>"A chemical peel is a professional skin-resurfacing treatment that uses a carefully formulated solution to exfoliate the skin. As the outer layers peel away, they reveal healthier, more even-toned skin underneath. This process stimulates collagen production, improving skin texture, tone, and clarity over time.",
                'definition_image'=>'backend/images/botox_def.png',

                // benefits
                "benefits_title"=> "What Makes Opus Plasma Worth It",
                "benefits_sub_title"=> "Benefits of Opus Plasma",
                "benefits_description"=> "Removing a tattoo doesn’t just change your skin—it can change how you feel. Laser tattoo removal at Esteves Aesthetics offers:",
                "benefits_image"=> "backend/images/benefit.png",

                //candidate
                "candidate_title"=> "Is This Opus Plasma Right for You?",
                "candidate_sub_title"=> "Ideal Opus Plasma",
                "candidate_description"=> "If you're generally healthy and ready to part ways with your tattoo, you're likely a candidate. Ideal individuals include those who:",
                "candidate_image" => "backend/images/candidate.png",


                //procedure
                "procedure_title" =>null,
                "procedure_sub_title" => null,
                "procedure_description" => null,
                "procedure_image" =>null,

                //result
                "result_title" =>"Recovery varies based on peel depth",
                "result_sub_title" => "Aftercare & Results",
                "result_description" => null,
                "result_image" => null,

                //consultation
                "consultation_title" => "Ready for Renewed Skin?",
                "consultation_sub_title" => null,
                "consultation_description" => "Uncover a brighter, smoother, and more youthful complexion with a professional chemical peel at Esteves Aesthetics. Schedule a consultation today to find the perfect peel for your skin.",
                "consultation_image" => "backend/images/consultation.jpg",

                // after before
                "after_before_title" => null,
                "after_before_sub_title" => null,
                "after_before_image_1" => null,
                "after_before_image_2" =>null,
                "after_before_image_3" =>null,
                //option
                "option_title" => null,
                "option_sub_title" => null,
                "option_description" => null,
                "option_image" => null,

                //recovery
                "recovery_title" => null,
                "recovery_sub_title" => null,
                "recovery_image" => null,
                "recovery_description" => null,

                // choose
                "choose_title" =>"Why choose Esteves Aesthetics",
                "choose_sub_title" => "Why choose US",
                "choose_image" => "backend/images/why_choos.png",
                "choose_description" => "If you’re ready to restore youthful fullness and boost your skin’s natural collagen, Sculptra may be the perfect treatment for you. Contact Esteves Aesthetics today to book your consultation and begin your journey toward a naturally refreshed appearance.",

                //treatment
                "treatment_title" => "Types of Chemical Peels",
                "treatment_sub_title" => null,
                "treatment_image" => null,
                "treatment_description" => null,

                //difference
                "difference_title" => null,
                "difference_sub_title" => null,
                "difference_image" => null,
                "difference_description" => null,

                //versa
                "versa_title" => null,
                "versa_sub_title" =>    null,
                "versa_image" => null,
                "versa_description" => null,

                //technology
                "technology_title" => null,
                "technology_sub_title" => null,
                "technology_image" => null,
                "technology_description" => null,

                //process
                "process_title" => "What to Expect During Your Treatment",
                "process_sub_title" =>  "The Process",
                "process_image" => null,
                "process_description" => "Your treatment will begin with a thorough skin cleanse. The chemical solution is then applied evenly to your skin. You may feel a mild tingling or warming sensation during the process. Depending on the peel depth, the procedure can take between 15–45 minutes. Once the solution is removed, a soothing cream or serum is applied to calm the skin.",

                //how_works
                "how_works_title" => null,
                "how_works_sub_title" => null,
                "how_works_image" => null,
                "how_works_description" => null,

                //testimonial
                "testimonial_title" => null,
                "testimonial_sub_title" => null,

                //others
                "others_title" => "nullTake the First Step Toward Clearer Skin",
                "others_sub_title" => "nullSay Goodbye to the Past — Start Fresh Today",
                "others_image" => null,
                "others_description" => "Ready to remove the ink and rediscover your skin? At Esteves Aesthetics, we’re here to help you feel more confident in your appearance with results you can see and feel. Schedule your consultation today and begin the journey toward a tattoo-free future—on your terms.",

                // others2
                "others2_title" => null,
                "others2_sub_title" => null,
                "others2_image" => null,
                "others2_description" => null,
            ],
            [
                'sub_service_id' => 16,
                // definition
                'definition_title'=>"It’s All About Harmony",
                'definition_sub_title'=>"What Are Morpheus8?",
                'definition_description'=>"A chemical peel is a professional skin-resurfacing treatment that uses a carefully formulated solution to exfoliate the skin. As the outer layers peel away, they reveal healthier, more even-toned skin underneath. This process stimulates collagen production, improving skin texture, tone, and clarity over time.",
                'definition_image'=>'backend/images/botox_def.png',

                // benefits
                "benefits_title"=> "What Makes Morpheus8 Worth It",
                "benefits_sub_title"=> "Benefits of Morpheus8",
                "benefits_description"=> "Removing a tattoo doesn’t just change your skin—it can change how you feel. Laser tattoo removal at Esteves Aesthetics offers:",
                "benefits_image"=> "backend/images/benefit.png",

                //candidate
                "candidate_title"=> "Is This Morpheus8 Right for You?",
                "candidate_sub_title"=> "Ideal Morpheus8",
                "candidate_description"=> "If you're generally healthy and ready to part ways with your tattoo, you're likely a candidate. Ideal individuals include those who:",
                "candidate_image" => "backend/images/candidate.png",


                //procedure
                "procedure_title" =>null,
                "procedure_sub_title" => null,
                "procedure_description" => null,
                "procedure_image" =>null,

                //result
                "result_title" =>"Recovery varies based on peel depth",
                "result_sub_title" => "Aftercare & Results",
                "result_description" => null,
                "result_image" => null,

                //consultation
                "consultation_title" => "Ready for Renewed Skin?",
                "consultation_sub_title" => null,
                "consultation_description" => "Uncover a brighter, smoother, and more youthful complexion with a professional chemical peel at Esteves Aesthetics. Schedule a consultation today to find the perfect peel for your skin.",
                "consultation_image" => "backend/images/consultation.jpg",

                // after before
                "after_before_title" => null,
                "after_before_sub_title" => null,
                "after_before_image_1" => null,
                "after_before_image_2" =>null,
                "after_before_image_3" =>null,
                //option
                "option_title" => null,
                "option_sub_title" => null,
                "option_description" => null,
                "option_image" => null,

                //recovery
                "recovery_title" => null,
                "recovery_sub_title" => null,
                "recovery_image" => null,
                "recovery_description" => null,

                // choose
                "choose_title" =>"Why choose Esteves Aesthetics",
                "choose_sub_title" => "Why choose US",
                "choose_image" => "backend/images/why_choos.png",
                "choose_description" => "If you’re ready to restore youthful fullness and boost your skin’s natural collagen, Sculptra may be the perfect treatment for you. Contact Esteves Aesthetics today to book your consultation and begin your journey toward a naturally refreshed appearance.",

                //treatment
                "treatment_title" => "Types of Chemical Peels",
                "treatment_sub_title" => null,
                "treatment_image" => null,
                "treatment_description" => null,

                //difference
                "difference_title" => null,
                "difference_sub_title" => null,
                "difference_image" => null,
                "difference_description" => null,

                //versa
                "versa_title" => null,
                "versa_sub_title" =>    null,
                "versa_image" => null,
                "versa_description" => null,

                //technology
                "technology_title" => null,
                "technology_sub_title" => null,
                "technology_image" => null,
                "technology_description" => null,

                //process
                "process_title" => "What to Expect During Your Treatment",
                "process_sub_title" =>  "The Process",
                "process_image" => null,
                "process_description" => "Your treatment will begin with a thorough skin cleanse. The chemical solution is then applied evenly to your skin. You may feel a mild tingling or warming sensation during the process. Depending on the peel depth, the procedure can take between 15–45 minutes. Once the solution is removed, a soothing cream or serum is applied to calm the skin.",

                //how_works
                "how_works_title" => null,
                "how_works_sub_title" => null,
                "how_works_image" => null,
                "how_works_description" => null,

                //testimonial
                "testimonial_title" => null,
                "testimonial_sub_title" => null,

                //others
                "others_title" => "nullTake the First Step Toward Clearer Skin",
                "others_sub_title" => "nullSay Goodbye to the Past — Start Fresh Today",
                "others_image" => null,
                "others_description" => "Ready to remove the ink and rediscover your skin? At Esteves Aesthetics, we’re here to help you feel more confident in your appearance with results you can see and feel. Schedule your consultation today and begin the journey toward a tattoo-free future—on your terms.",

                // others2
                "others2_title" => null,
                "others2_sub_title" => null,
                "others2_image" => null,
                "others2_description" => null,
            ],
            [
                'sub_service_id' => 21,
                // definition
                'definition_title'=>"It’s All About Harmony",
                'definition_sub_title'=>"What Are Morpheus8?",
                'definition_description'=>"A chemical peel is a professional skin-resurfacing treatment that uses a carefully formulated solution to exfoliate the skin. As the outer layers peel away, they reveal healthier, more even-toned skin underneath. This process stimulates collagen production, improving skin texture, tone, and clarity over time.",
                'definition_image'=>'backend/images/botox_def.png',

                // benefits
                "benefits_title"=> "What Makes Morpheus8 Worth It",
                "benefits_sub_title"=> "Benefits of Morpheus8",
                "benefits_description"=> "Removing a tattoo doesn’t just change your skin—it can change how you feel. Laser tattoo removal at Esteves Aesthetics offers:",
                "benefits_image"=> "backend/images/benefit.png",

                //candidate
                "candidate_title"=> "Is This Morpheus8 Right for You?",
                "candidate_sub_title"=> "Ideal Morpheus8",
                "candidate_description"=> "If you're generally healthy and ready to part ways with your tattoo, you're likely a candidate. Ideal individuals include those who:",
                "candidate_image" => "backend/images/candidate.png",


                //procedure
                "procedure_title" =>null,
                "procedure_sub_title" => null,
                "procedure_description" => null,
                "procedure_image" =>null,

                //result
                "result_title" =>null,
                "result_sub_title" => null,
                "result_description" => null,
                "result_image" => null,

                //consultation
                "consultation_title" => "Ready for Renewed Skin?",
                "consultation_sub_title" => null,
                "consultation_description" => "Uncover a brighter, smoother, and more youthful complexion with a professional chemical peel at Esteves Aesthetics. Schedule a consultation today to find the perfect peel for your skin.",
                "consultation_image" => "backend/images/consultation.jpg",

                // after before
                "after_before_title" => null,
                "after_before_sub_title" => null,
                "after_before_image_1" => null,
                "after_before_image_2" =>null,
                "after_before_image_3" =>null,
                //option
                "option_title" => null,
                "option_sub_title" => null,
                "option_description" => null,
                "option_image" => null,

                //recovery
                "recovery_title" => "Recovery varies based on peel depth",
                "recovery_sub_title" => "Aftercare & Results",
                "recovery_image" => null,
                "recovery_description" => null,

                // choose
                "choose_title" =>"Why choose Esteves Aesthetics",
                "choose_sub_title" => "Why choose US",
                "choose_image" => "backend/images/why_choos.png",
                "choose_description" => "If you’re ready to restore youthful fullness and boost your skin’s natural collagen, Sculptra may be the perfect treatment for you. Contact Esteves Aesthetics today to book your consultation and begin your journey toward a naturally refreshed appearance.",

                //treatment
                "treatment_title" => null,
                "treatment_sub_title" => null,
                "treatment_image" => null,
                "treatment_description" => null,

                //difference
                "difference_title" => null,
                "difference_sub_title" => null,
                "difference_image" => null,
                "difference_description" => null,

                //versa
                "versa_title" => null,
                "versa_sub_title" =>    null,
                "versa_image" => null,
                "versa_description" => null,

                //technology
                "technology_title" => null,
                "technology_sub_title" => null,
                "technology_image" => null,
                "technology_description" => null,

                //process
                "process_title" => "What to Expect During Your Treatment",
                "process_sub_title" =>  "The Process",
                "process_image" => null,
                "process_description" => "Your treatment will begin with a thorough skin cleanse. The chemical solution is then applied evenly to your skin. You may feel a mild tingling or warming sensation during the process. Depending on the peel depth, the procedure can take between 15–45 minutes. Once the solution is removed, a soothing cream or serum is applied to calm the skin.",

                //how_works
                "how_works_title" => null,
                "how_works_sub_title" => null,
                "how_works_image" => null,
                "how_works_description" => null,

                //testimonial
                "testimonial_title" => null,
                "testimonial_sub_title" => null,

                //others
                "others_title" => "nullTake the First Step Toward Clearer Skin",
                "others_sub_title" => "nullSay Goodbye to the Past — Start Fresh Today",
                "others_image" => null,
                "others_description" => "Ready to remove the ink and rediscover your skin? At Esteves Aesthetics, we’re here to help you feel more confident in your appearance with results you can see and feel. Schedule your consultation today and begin the journey toward a tattoo-free future—on your terms.",

                // others2
                "others2_title" => null,
                "others2_sub_title" => null,
                "others2_image" => null,
                "others2_description" => null,
            ],


             [
                'sub_service_id' => 22,
                // definition
                'definition_title'=>"It’s All About Harmony",
                'definition_sub_title'=>"What Are Morpheus8?",
                'definition_description'=>"A chemical peel is a professional skin-resurfacing treatment that uses a carefully formulated solution to exfoliate the skin. As the outer layers peel away, they reveal healthier, more even-toned skin underneath. This process stimulates collagen production, improving skin texture, tone, and clarity over time.",
                'definition_image'=>'backend/images/botox_def.png',

                // benefits
                "benefits_title"=> "What Makes Morpheus8 Worth It",
                "benefits_sub_title"=> "Benefits of Morpheus8",
                "benefits_description"=> "Removing a tattoo doesn’t just change your skin—it can change how you feel. Laser tattoo removal at Esteves Aesthetics offers:",
                "benefits_image"=> "backend/images/benefit.png",

                //candidate
                "candidate_title"=> "Is This Morpheus8 Right for You?",
                "candidate_sub_title"=> "Ideal Morpheus8",
                "candidate_description"=> "If you're generally healthy and ready to part ways with your tattoo, you're likely a candidate. Ideal individuals include those who:",
                "candidate_image" => "backend/images/candidate.png",


                //procedure
                "procedure_title" =>null,
                "procedure_sub_title" => null,
                "procedure_description" => null,
                "procedure_image" =>null,

                //result
                "result_title" =>null,
                "result_sub_title" => null,
                "result_description" => null,
                "result_image" => null,

                //consultation
                "consultation_title" => "Ready for Renewed Skin?",
                "consultation_sub_title" => null,
                "consultation_description" => "Uncover a brighter, smoother, and more youthful complexion with a professional chemical peel at Esteves Aesthetics. Schedule a consultation today to find the perfect peel for your skin.",
                "consultation_image" => "backend/images/consultation.jpg",

                // after before
                "after_before_title" => null,
                "after_before_sub_title" => null,
                "after_before_image_1" => null,
                "after_before_image_2" =>null,
                "after_before_image_3" =>null,
                //option
                "option_title" => null,
                "option_sub_title" => null,
                "option_description" => null,
                "option_image" => null,

                //recovery
                "recovery_title" => null,
                "recovery_sub_title" => null,
                "recovery_image" => null,
                "recovery_description" => null,

                // choose
                "choose_title" =>"Why choose Esteves Aesthetics",
                "choose_sub_title" => "Why choose US",
                "choose_image" => "backend/images/why_choos.png",
                "choose_description" => "If you’re ready to restore youthful fullness and boost your skin’s natural collagen, Sculptra may be the perfect treatment for you. Contact Esteves Aesthetics today to book your consultation and begin your journey toward a naturally refreshed appearance.",

                //treatment
                "treatment_title" => null,
                "treatment_sub_title" => null,
                "treatment_image" => null,
                "treatment_description" => null,

                //difference
                "difference_title" => null,
                "difference_sub_title" => null,
                "difference_image" => null,
                "difference_description" => null,

                //versa
                "versa_title" => null,
                "versa_sub_title" =>    null,
                "versa_image" => null,
                "versa_description" => null,

                //technology
                "technology_title" => null,
                "technology_sub_title" => null,
                "technology_image" => null,
                "technology_description" => null,

                //process
                "process_title" => null,
                "process_sub_title" => null,
                "process_image" => null,
                "process_description" => null,

                //how_works
                "how_works_title" => null,
                "how_works_sub_title" => null,
                "how_works_image" => null,
                "how_works_description" => null,

                //testimonial
                "testimonial_title" => null,
                "testimonial_sub_title" => null,

                //others
                "others_title" => "Take the First Step Toward Clearer Skin",
                "others_sub_title" => "Say Goodbye to the Past — Start Fresh Today",
                "others_image" => null,
                "others_description" => "Ready to remove the ink and rediscover your skin? At Esteves Aesthetics, we’re here to help you feel more confident in your appearance with results you can see and feel. Schedule your consultation today and begin the journey toward a tattoo-free future—on your terms.",

                // others2
                "others2_title" => null,
                "others2_sub_title" => null,
                "others2_image" => null,
                "others2_description" => null,
            ],

            [
                'sub_service_id' => 23,
                // definition
                'definition_title'=>"It’s All About Harmony",
                'definition_sub_title'=>"What Are Morpheus8?",
                'definition_description'=>"A chemical peel is a professional skin-resurfacing treatment that uses a carefully formulated solution to exfoliate the skin. As the outer layers peel away, they reveal healthier, more even-toned skin underneath. This process stimulates collagen production, improving skin texture, tone, and clarity over time.",
                'definition_image'=>'backend/images/botox_def.png',

                // benefits
                "benefits_title"=> "What Makes Morpheus8 Worth It",
                "benefits_sub_title"=> "Benefits of Morpheus8",
                "benefits_description"=> "Removing a tattoo doesn’t just change your skin—it can change how you feel. Laser tattoo removal at Esteves Aesthetics offers:",
                "benefits_image"=> "backend/images/benefit.png",

                //candidate
                "candidate_title"=> "Is This Morpheus8 Right for You?",
                "candidate_sub_title"=> "Ideal Morpheus8",
                "candidate_description"=> "If you're generally healthy and ready to part ways with your tattoo, you're likely a candidate. Ideal individuals include those who:",
                "candidate_image" => "backend/images/candidate.png",


                //procedure
                "procedure_title" =>null,
                "procedure_sub_title" => null,
                "procedure_description" => null,
                "procedure_image" =>null,

                //result
                "result_title" =>"Recovery varies based on peel depth",
                "result_sub_title" => "Aftercare & Recovery",
                "result_description" => null,
                "result_image" => null,

                //consultation
                "consultation_title" => "Ready for Renewed Skin?",
                "consultation_sub_title" => null,
                "consultation_description" => "Uncover a brighter, smoother, and more youthful complexion with a professional chemical peel at Esteves Aesthetics. Schedule a consultation today to find the perfect peel for your skin.",
                "consultation_image" => "backend/images/consultation.jpg",

                // after before
                "after_before_title" => null,
                "after_before_sub_title" => null,
                "after_before_image_1" => null,
                "after_before_image_2" =>null,
                "after_before_image_3" =>null,
                //option
                "option_title" => null,
                "option_sub_title" => null,
                "option_description" => null,
                "option_image" => null,

                //recovery
                "recovery_title" => null,
                "recovery_sub_title" => null,
                "recovery_image" => null,
                "recovery_description" => null,

                // choose
                "choose_title" =>"Why choose Esteves Aesthetics",
                "choose_sub_title" => "Why choose US",
                "choose_image" => null,
                "choose_description" => "We combine clinical expertise with a personalized approach. Our trained professionals ensure your treatment is safe, effective, and tailored to help you achieve your skin goals. We use only medical-grade solutions and advanced techniques to deliver visible, lasting results.",

                //treatment
                "treatment_title" => null,
                "treatment_sub_title" => null,
                "treatment_image" => null,
                "treatment_description" => null,

                //difference
                "difference_title" => null,
                "difference_sub_title" => null,
                "difference_image" => null,
                "difference_description" => null,

                //versa
                "versa_title" => null,
                "versa_sub_title" =>    null,
                "versa_image" => null,
                "versa_description" => null,

                //technology
                "technology_title" => null,
                "technology_sub_title" => null,
                "technology_image" => null,
                "technology_description" => null,

                //process
                "process_title" => "What to Expect During Treatment",
                "process_sub_title" => "The Process",
                "process_image" => null,
                "process_description" => "Your treatment will begin with a thorough skin cleanse. The chemical solution is then applied evenly to your skin. You may feel a mild tingling or warming sensation during the process. Depending on the peel depth, the procedure can take between 15–45 minutes. Once the solution is removed, a soothing cream or serum is applied to calm the skin.",

                //how_works
                "how_works_title" => null,
                "how_works_sub_title" => null,
                "how_works_image" => null,
                "how_works_description" => null,

                //testimonial
                "testimonial_title" => null,
                "testimonial_sub_title" => null,

                //others
                "others_title" => null,
                "others_sub_title" => null,
                "others_image" => null,
                "others_description" => null,

                // others2
                "others2_title" => null,
                "others2_sub_title" => null,
                "others2_image" => null,
                "others2_description" => null,
            ],
            [
                'sub_service_id' => 24,
                // definition
                'definition_title'=>"It’s All About Harmony",
                'definition_sub_title'=>"What Are Morpheus8?",
                'definition_description'=>"A chemical peel is a professional skin-resurfacing treatment that uses a carefully formulated solution to exfoliate the skin. As the outer layers peel away, they reveal healthier, more even-toned skin underneath. This process stimulates collagen production, improving skin texture, tone, and clarity over time.",
                'definition_image'=>'backend/images/botox_def.png',

                // benefits
                "benefits_title"=> "What Makes Morpheus8 Worth It",
                "benefits_sub_title"=> "Benefits of Morpheus8",
                "benefits_description"=> "Removing a tattoo doesn’t just change your skin—it can change how you feel. Laser tattoo removal at Esteves Aesthetics offers:",
                "benefits_image"=> "backend/images/benefit.png",

                //candidate
                "candidate_title"=> "Is This Morpheus8 Right for You?",
                "candidate_sub_title"=> "Ideal Morpheus8",
                "candidate_description"=> "If you're generally healthy and ready to part ways with your tattoo, you're likely a candidate. Ideal individuals include those who:",
                "candidate_image" => "backend/images/candidate.png",


                //procedure
                "procedure_title" =>null,
                "procedure_sub_title" => null,
                "procedure_description" => null,
                "procedure_image" =>null,

                //result
                "result_title" =>null,
                "result_sub_title" => null,
                "result_description" => null,
                "result_image" => null,

                //consultation
                "consultation_title" => "Ready for Renewed Skin?",
                "consultation_sub_title" => null,
                "consultation_description" => "Uncover a brighter, smoother, and more youthful complexion with a professional chemical peel at Esteves Aesthetics. Schedule a consultation today to find the perfect peel for your skin.",
                "consultation_image" => "backend/images/consultation.jpg",

                // after before
                "after_before_title" => null,
                "after_before_sub_title" => null,
                "after_before_image_1" => null,
                "after_before_image_2" =>null,
                "after_before_image_3" =>null,
                //option
                "option_title" => null,
                "option_sub_title" => null,
                "option_description" => null,
                "option_image" => null,

                //recovery
                "recovery_title" => null,
                "recovery_sub_title" => null,
                "recovery_image" => null,
                "recovery_description" => null,

                // choose
                "choose_title" =>null,
                "choose_sub_title" => null,
                "choose_image" => null,
                "choose_description" => null,

                //treatment
                "treatment_title" => null,
                "treatment_sub_title" => null,
                "treatment_image" => null,
                "treatment_description" => null,

                //difference
                "difference_title" => null,
                "difference_sub_title" => null,
                "difference_image" => null,
                "difference_description" => null,

                //versa
                "versa_title" => null,
                "versa_sub_title" =>    null,
                "versa_image" => null,
                "versa_description" => null,

                //technology
                "technology_title" => null,
                "technology_sub_title" => null,
                "technology_image" => null,
                "technology_description" => null,

                //process
                "process_title" => null,
                "process_sub_title" => null,
                "process_image" => null,
                "process_description" => null,

                //how_works
                "how_works_title" => null,
                "how_works_sub_title" => null,
                "how_works_image" => null,
                "how_works_description" => null,

                //testimonial
                "testimonial_title" => null,
                "testimonial_sub_title" => null,

                //others
                "others_title" => "Take the First Step Toward Clearer Skin",
                "others_sub_title" => "Say Goodbye to the Past — Start Fresh Today",
                "others_image" => null,
                "others_description" => "Ready to remove the ink and rediscover your skin? At Esteves Aesthetics, we’re here to help you feel more confident in your appearance with results you can see and feel. Schedule your consultation today and begin the journey toward a tattoo-free future—on your terms.",

                // others2
                "others2_title" => null,
                "others2_sub_title" => null,
                "others2_image" => null,
                "others2_description" => null,
            ],
            [
                'sub_service_id' => 25,
                // definition
                'definition_title'=>"It’s All About Harmony",
                'definition_sub_title'=>"What Are Morpheus8?",
                'definition_description'=>"A chemical peel is a professional skin-resurfacing treatment that uses a carefully formulated solution to exfoliate the skin. As the outer layers peel away, they reveal healthier, more even-toned skin underneath. This process stimulates collagen production, improving skin texture, tone, and clarity over time.",
                'definition_image'=>'backend/images/botox_def.png',

                // benefits
                "benefits_title"=> "What Makes Morpheus8 Worth It",
                "benefits_sub_title"=> "Benefits of Morpheus8",
                "benefits_description"=> "Removing a tattoo doesn’t just change your skin—it can change how you feel. Laser tattoo removal at Esteves Aesthetics offers:",
                "benefits_image"=> "backend/images/benefit.png",

                //candidate
                "candidate_title"=> "Is This Morpheus8 Right for You?",
                "candidate_sub_title"=> "Ideal Morpheus8",
                "candidate_description"=> "If you're generally healthy and ready to part ways with your tattoo, you're likely a candidate. Ideal individuals include those who:",
                "candidate_image" => "backend/images/candidate.png",


                //procedure
                "procedure_title" =>null,
                "procedure_sub_title" => null,
                "procedure_description" => null,
                "procedure_image" =>null,

                //result
                "result_title" =>"Recovery varies based on peel depth",
                "result_sub_title" => "Aftercare & Recovery",
                "result_description" => null,
                "result_image" => null,

                //consultation
                "consultation_title" => "Ready for Renewed Skin?",
                "consultation_sub_title" => null,
                "consultation_description" => "Uncover a brighter, smoother, and more youthful complexion with a professional chemical peel at Esteves Aesthetics. Schedule a consultation today to find the perfect peel for your skin.",
                "consultation_image" => "backend/images/consultation.jpg",

                // after before
                "after_before_title" => null,
                "after_before_sub_title" => null,
                "after_before_image_1" => null,
                "after_before_image_2" =>null,
                "after_before_image_3" =>null,
                //option
                "option_title" => null,
                "option_sub_title" => null,
                "option_description" => null,
                "option_image" => null,

                //recovery
                "recovery_title" => null,
                "recovery_sub_title" => null,
                "recovery_image" => null,
                "recovery_description" => null,

                // choose
                "choose_title" =>"Why choose Esteves Aesthetics",
                "choose_sub_title" => "Why choose US",
                "choose_image" => null,
                "choose_description" => "We combine clinical expertise with a personalized approach. Our trained professionals ensure your treatment is safe, effective, and tailored to help you achieve your skin goals. We use only medical-grade solutions and advanced techniques to deliver visible, lasting results.",

                //treatment
                "treatment_title" => null,
                "treatment_sub_title" => null,
                "treatment_image" => null,
                "treatment_description" => null,

                //difference
                "difference_title" => null,
                "difference_sub_title" => null,
                "difference_image" => null,
                "difference_description" => null,

                //versa
                "versa_title" => null,
                "versa_sub_title" =>    null,
                "versa_image" => null,
                "versa_description" => null,

                //technology
                "technology_title" => null,
                "technology_sub_title" => null,
                "technology_image" => null,
                "technology_description" => null,

                //process
                "process_title" => "What to Expect During Treatment",
                "process_sub_title" => "The Process",
                "process_image" => null,
                "process_description" => "Your treatment will begin with a thorough skin cleanse. The chemical solution is then applied evenly to your skin. You may feel a mild tingling or warming sensation during the process. Depending on the peel depth, the procedure can take between 15–45 minutes. Once the solution is removed, a soothing cream or serum is applied to calm the skin.",

                //how_works
                "how_works_title" => null,
                "how_works_sub_title" => null,
                "how_works_image" => null,
                "how_works_description" => null,

                //testimonial
                "testimonial_title" => null,
                "testimonial_sub_title" => null,

                //others
                "others_title" => null,
                "others_sub_title" => null,
                "others_image" => null,
                "others_description" => null,

                // others2
                "others2_title" => null,
                "others2_sub_title" => null,
                "others2_image" => null,
                "others2_description" => null,
            ],
        ]);


        SubServiceBenefit::insert([

            // for botox sub service id 1 start
            [
                'sub_service_id' => 1,
                'benefit_title' => 'Fine lines and wrinkles are reduced',
                'benefit_sub_title' =>null ,
                'benefit_description' => null,
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' => 1,
                'benefit_title' => 'Long-lasting effects',
                'benefit_sub_title' =>null ,
                'benefit_description' => null,
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' => 1,
                'benefit_title' => 'Little to no downtime',
                'benefit_sub_title' =>null ,
                'benefit_description' => null,
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' => 1,
                'benefit_title' => 'Quick treatment sessions',
                'benefit_sub_title' =>null ,
                'benefit_description' => null,
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' => 1,
                'benefit_title' => 'Quick treatment sessions',
                'benefit_sub_title' =>null ,
                'benefit_description' => null,
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' => 1,
                'benefit_title' => 'Safe and FDA-approved',
                'benefit_sub_title' =>null ,
                'benefit_description' => null,
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' => 1,
                'benefit_title' => 'Enhances the overall facial appearance',
                'benefit_sub_title' =>null ,
                'benefit_description' => null,
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' => 1,
                'benefit_title' => 'Customizable to individual needs',
                'benefit_sub_title' =>null ,
                'benefit_description' => null,
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' => 1,
                'benefit_title' => 'Can prevent the formation of new wrinkles',
                'benefit_sub_title' =>null ,
                'benefit_description' => null,
                'benefit_icon' =>null ,
            ],
            // for dysport sub service id 1 end

            // for dysport sub service id 2 start
            [
                'sub_service_id' => 2,
                'benefit_title' => 'Fine lines and wrinkles are reduced',
                'benefit_sub_title' =>null ,
                'benefit_description' => null,
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' => 2,
                'benefit_title' => 'Long-lasting effects',
                'benefit_sub_title' =>null ,
                'benefit_description' => null,
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' => 2,
                'benefit_title' => 'Little to no downtime',
                'benefit_sub_title' =>null ,
                'benefit_description' => null,
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' => 2,
                'benefit_title' => 'Quick treatment sessions',
                'benefit_sub_title' =>null ,
                'benefit_description' => null,
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' => 2,
                'benefit_title' => 'Quick treatment sessions',
                'benefit_sub_title' =>null ,
                'benefit_description' => null,
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' => 2,
                'benefit_title' => 'Safe and FDA-approved',
                'benefit_sub_title' =>null ,
                'benefit_description' => null,
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' => 2,
                'benefit_title' => 'Enhances the overall facial appearance',
                'benefit_sub_title' =>null ,
                'benefit_description' => null,
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' => 2,
                'benefit_title' => 'Customizable to individual needs',
                'benefit_sub_title' =>null ,
                'benefit_description' => null,
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' => 2,
                'benefit_title' => 'Can prevent the formation of new wrinkles',
                'benefit_sub_title' =>null ,
                'benefit_description' => null,
                'benefit_icon' =>null ,
            ],
            // for dysport sub service id 2 end
            // for lip villers sub service id 4 start
            [
                'sub_service_id' =>  4,
                'benefit_title' => 'Natural Volume',
                'benefit_sub_title' =>null ,
                'benefit_description' => "Our advanced fillers add fullness to your lips while maintaining a soft and natural appearance. Rather than looking overdone, your lips will simply appear refreshed, youthful, and perfectly balanced.",
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' =>4  ,
                'benefit_title' => 'Defined Shape',
                'benefit_sub_title' =>null ,
                'benefit_description' => "We carefully enhance the natural contours of your lips to create symmetry and definition. This subtle sculpting highlights your smile, giving you a beautifully proportioned pout that complements your overall facial features.",
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' => 4 ,
                'benefit_title' => 'Smooth Texture',
                'benefit_sub_title' =>null ,
                'benefit_description' => "Fine lines and wrinkles around the mouth are gently softened, leaving your lips with a smooth, even surface. This creates a more youthful, polished look that enhances both your lips and the surrounding area.",
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' => 4 ,
                'benefit_title' => 'Hydration Boost',
                'benefit_sub_title' =>null ,
                'benefit_description' => "Formulated with hyaluronic acid, our fillers not only add volume but also lock in moisture. This keeps your lips soft, supple, and naturally hydrated for a healthier, more radiant appearance.",
                'benefit_icon' =>null ,
            ],


            // for Lip Villers sub service id 4 end
            // for lip villers sub service id 5 start
            [
                'sub_service_id' =>  5,
                'benefit_title' => 'Natural Volume',
                'benefit_sub_title' =>null ,
                'benefit_description' => "Our advanced fillers add fullness to your lips while maintaining a soft and natural appearance. Rather than looking overdone, your lips will simply appear refreshed, youthful, and perfectly balanced.",
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' =>5  ,
                'benefit_title' => 'Defined Shape',
                'benefit_sub_title' =>null ,
                'benefit_description' => "We carefully enhance the natural contours of your lips to create symmetry and definition. This subtle sculpting highlights your smile, giving you a beautifully proportioned pout that complements your overall facial features.",
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' => 5 ,
                'benefit_title' => 'Smooth Texture',
                'benefit_sub_title' =>null ,
                'benefit_description' => "Fine lines and wrinkles around the mouth are gently softened, leaving your lips with a smooth, even surface. This creates a more youthful, polished look that enhances both your lips and the surrounding area.",
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' => 5 ,
                'benefit_title' => 'Hydration Boost',
                'benefit_sub_title' =>null ,
                'benefit_description' => "Formulated with hyaluronic acid, our fillers not only add volume but also lock in moisture. This keeps your lips soft, supple, and naturally hydrated for a healthier, more radiant appearance.",
                'benefit_icon' =>null ,
            ],
            // for lip villers sub service id 5 start
            [
                'sub_service_id' =>  6,
                'benefit_title' => 'Natural Volume',
                'benefit_sub_title' =>null ,
                'benefit_description' => "Our advanced fillers add fullness to your lips while maintaining a soft and natural appearance. Rather than looking overdone, your lips will simply appear refreshed, youthful, and perfectly balanced.",
                'benefit_icon' =>"backend/images/co2.png" ,
            ],
            [
                'sub_service_id' =>6  ,
                'benefit_title' => 'Defined Shape',
                'benefit_sub_title' =>null ,
                'benefit_description' => "We carefully enhance the natural contours of your lips to create symmetry and definition. This subtle sculpting highlights your smile, giving you a beautifully proportioned pout that complements your overall facial features.",
                'benefit_icon' =>"backend/images/co2.png" ,
            ],
            [
                'sub_service_id' => 6 ,
                'benefit_title' => 'Smooth Texture',
                'benefit_sub_title' =>null ,
                'benefit_description' => "Fine lines and wrinkles around the mouth are gently softened, leaving your lips with a smooth, even surface. This creates a more youthful, polished look that enhances both your lips and the surrounding area.",
                'benefit_icon' =>"backend/images/co2.png" ,
            ],
            [
                'sub_service_id' => 6 ,
                'benefit_title' => 'Hydration Boost',
                'benefit_sub_title' =>null ,
                'benefit_description' => "Formulated with hyaluronic acid, our fillers not only add volume but also lock in moisture. This keeps your lips soft, supple, and naturally hydrated for a healthier, more radiant appearance.",
                'benefit_icon' =>"backend/images/co2.png" ,
            ],


            // for Lip Villers sub service id 5 end
            // for lip villers sub service id 5 start
            [
                'sub_service_id' =>  10,
                'benefit_title' => 'Non-invasive treatment',
                'benefit_sub_title' =>null ,
                'benefit_description' => null,
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' =>  10,
                'benefit_title' => 'Quick procedure time',
                'benefit_sub_title' =>null ,
                'benefit_description' => null,
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' =>  10,
                'benefit_title' => 'High success rate',
                'benefit_sub_title' =>null ,
                'benefit_description' => null,
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' =>  10,
                'benefit_title' => 'No downtime',
                'benefit_sub_title' =>null ,
                'benefit_description' => null,
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' =>  10,
                'benefit_title' => 'Minimal side effects',
                'benefit_sub_title' =>null ,
                'benefit_description' => null,
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' =>  10,
                'benefit_title' => 'No downtime required',
                'benefit_sub_title' =>null ,
                'benefit_description' => null,
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' =>  10,
                'benefit_title' => 'Targets the root cause of the infection',
                'benefit_sub_title' =>null ,
                'benefit_description' => null,
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' =>  10,
                'benefit_title' => 'Safe for all skin types',
                'benefit_sub_title' =>null ,
                'benefit_description' => null,
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' =>  10,
                'benefit_title' => 'No need for anesthesia',
                'benefit_sub_title' =>null ,
                'benefit_description' => null,
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' =>  10,
                'benefit_title' => 'Long-lasting results',
                'benefit_sub_title' =>null ,
                'benefit_description' => null,
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' =>  10,
                'benefit_title' => 'Improves the appearance of the nail',
                'benefit_sub_title' =>null ,
                'benefit_description' => null,
                'benefit_icon' =>null ,
            ],

            [
                'sub_service_id' =>  13,
                'benefit_title' => 'Impro skin texture and tone',
                'benefit_sub_title' =>null ,
                'benefit_description' => null,
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' =>  13,
                'benefit_title' => 'Diminishes the appearance of fine lines and wrinkles',
                'benefit_sub_title' =>null ,
                'benefit_description' => null,
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' =>  13,
                'benefit_title' => 'Fades dark spots, sun damage, and hyperpigmentation',
                'benefit_sub_title' =>null ,
                'benefit_description' => null,
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' =>  13,
                'benefit_title' => 'Reduces the look of acne scars and large pores',
                'benefit_sub_title' =>null ,
                'benefit_description' => null,
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' =>  13,
                'benefit_title' => 'Boosts collagen production for firmer skin',
                'benefit_sub_title' =>null ,
                'benefit_description' => null,
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' =>  13,
                'benefit_title' => 'Enhances overall radiance and clarity',
                'benefit_sub_title' =>null ,
                'benefit_description' => null,
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' =>  13,
                'benefit_title' => 'Minimal downtime with customizable treatment depth',
                'benefit_sub_title' =>null ,
                'benefit_description' => null,
                'benefit_icon' =>null ,
            ],



            // for Lip Villers sub service id 5 end

               [
                'sub_service_id' =>  11,
                'benefit_title' => 'Renewed Confidence',
                'benefit_sub_title' =>null ,
                'benefit_description' => "Feel comfortable and confident in your own skin, without the reminder of a past regret.",
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' =>  11,
                'benefit_title' => 'Professional Freedom',
                'benefit_sub_title' =>null ,
                'benefit_description' => "Remove visible tattoos for career opportunities that may have strict appearance policies.",
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' =>  11,
                'benefit_title' => 'A Clean Slate',
                'benefit_sub_title' =>null ,
                'benefit_description' => "Make room for new beginnings, whether that’s bare skin or a brand-new cover-up tattoo you’ll love forever.",
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' =>  11,
                'benefit_title' => 'Skin Rejuvenation',
                'benefit_sub_title' =>null ,
                'benefit_description' => "Our laser technology can also stimulate collagen production, potentially improving the texture and tone of the treated area over time.",
                'benefit_icon' =>null ,
            ],
            // for Lip Villers sub service id 5 end

               [
                'sub_service_id' =>  12,
                'benefit_title' => 'Renewed Confidence',
                'benefit_sub_title' =>null ,
                'benefit_description' => "Feel comfortable and confident in your own skin, without the reminder of a past regret.",
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' =>  12,
                'benefit_title' => 'Professional Freedom',
                'benefit_sub_title' =>null ,
                'benefit_description' => "Remove visible tattoos for career opportunities that may have strict appearance policies.",
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' =>  12,
                'benefit_title' => 'A Clean Slate',
                'benefit_sub_title' =>null ,
                'benefit_description' => "Make room for new beginnings, whether that’s bare skin or a brand-new cover-up tattoo you’ll love forever.",
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' =>  14,
                'benefit_title' => '',
                'benefit_sub_title' =>null ,
                'benefit_description' => "Deep Cleansing of the Skin",
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' =>  14,
                'benefit_title' => null,
                'benefit_sub_title' =>null ,
                'benefit_description' => "Improved Skin Hydration",
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' =>  14,
                'benefit_title' => null,
                'benefit_sub_title' =>null ,
                'benefit_description' => "Enhanced Skin Tone and Texture",
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' =>  14,
                'benefit_title' => null,
                'benefit_sub_title' =>null ,
                'benefit_description' => "Reduction in Acne and Breakouts",
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' =>  14,
                'benefit_title' => null,
                'benefit_sub_title' =>null ,
                'benefit_description' => "Minimized Pores",
                'benefit_icon' =>null ,
            ],
               [
                'sub_service_id' =>  14,
                'benefit_title' => null,
                'benefit_sub_title' =>null ,
                'benefit_description' => "Anti-Aging Benefits",
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' =>  14,
                'benefit_title' => null,
                'benefit_sub_title' =>null ,
                'benefit_description' => "Improved Blood Circulation",
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' =>  14,
                'benefit_title' => null,
                'benefit_sub_title' =>null ,
                'benefit_description' => "Stress Reduction",
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' =>  14,
                'benefit_title' => null,
                'benefit_sub_title' =>null ,
                'benefit_description' => "Detoxification",
                'benefit_icon' =>null ,
            ],


            [
                'sub_service_id' =>  17,
                'benefit_title' => '',
                'benefit_sub_title' =>null ,
                'benefit_description' => "Deep Cleansing of the Skin",
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' =>  17,
                'benefit_title' => null,
                'benefit_sub_title' =>null ,
                'benefit_description' => "Improved Skin Hydration",
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' =>  17,
                'benefit_title' => null,
                'benefit_sub_title' =>null ,
                'benefit_description' => "Enhanced Skin Tone and Texture",
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' =>  17,
                'benefit_title' => null,
                'benefit_sub_title' =>null ,
                'benefit_description' => "Reduction in Acne and Breakouts",
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' =>  17,
                'benefit_title' => null,
                'benefit_sub_title' =>null ,
                'benefit_description' => "Minimized Pores",
                'benefit_icon' =>null ,
            ],
               [
                'sub_service_id' =>  17,
                'benefit_title' => null,
                'benefit_sub_title' =>null ,
                'benefit_description' => "Anti-Aging Benefits",
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' =>  17,
                'benefit_title' => null,
                'benefit_sub_title' =>null ,
                'benefit_description' => "Improved Blood Circulation",
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' =>  17,
                'benefit_title' => null,
                'benefit_sub_title' =>null ,
                'benefit_description' => "Stress Reduction",
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' =>  17,
                'benefit_title' => null,
                'benefit_sub_title' =>null ,
                'benefit_description' => "Detoxification",
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' =>  15,
                'benefit_title' => null,
                'benefit_sub_title' =>null ,
                'benefit_description' => "Minimized Pores",
                'benefit_icon' =>null ,
            ],
               [
                'sub_service_id' =>  15,
                'benefit_title' => null,
                'benefit_sub_title' =>null ,
                'benefit_description' => "Anti-Aging Benefits",
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' =>  15,
                'benefit_title' => null,
                'benefit_sub_title' =>null ,
                'benefit_description' => "Improved Blood Circulation",
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' =>  15,
                'benefit_title' => null,
                'benefit_sub_title' =>null ,
                'benefit_description' => "Stress Reduction",
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' =>  15,
                'benefit_title' => null,
                'benefit_sub_title' =>null ,
                'benefit_description' => "Detoxification",
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' =>  16,
                'benefit_title' => null,
                'benefit_sub_title' =>null ,
                'benefit_description' => "Minimized Pores",
                'benefit_icon' =>null ,
            ],
               [
                'sub_service_id' =>  16,
                'benefit_title' => null,
                'benefit_sub_title' =>null ,
                'benefit_description' => "Anti-Aging Benefits",
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' =>  16,
                'benefit_title' => null,
                'benefit_sub_title' =>null ,
                'benefit_description' => "Improved Blood Circulation",
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' =>  16,
                'benefit_title' => null,
                'benefit_sub_title' =>null ,
                'benefit_description' => "Stress Reduction",
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' =>  16,
                'benefit_title' => null,
                'benefit_sub_title' =>null ,
                'benefit_description' => "Detoxification",
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' =>  21,
                'benefit_title' => null,
                'benefit_sub_title' =>null ,
                'benefit_description' => "Minimized Pores",
                'benefit_icon' =>null ,
            ],
               [
                'sub_service_id' =>  21,
                'benefit_title' => null,
                'benefit_sub_title' =>null ,
                'benefit_description' => "Anti-Aging Benefits",
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' =>  21,
                'benefit_title' => null,
                'benefit_sub_title' =>null ,
                'benefit_description' => "Improved Blood Circulation",
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' =>  21,
                'benefit_title' => null,
                'benefit_sub_title' =>null ,
                'benefit_description' => "Stress Reduction",
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' =>  21,
                'benefit_title' => null,
                'benefit_sub_title' =>null ,
                'benefit_description' => "Detoxification",
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' =>  22,
                'benefit_title' => null,
                'benefit_sub_title' =>null ,
                'benefit_description' => "Minimized Pores",
                'benefit_icon' =>null ,
            ],
               [
                'sub_service_id' =>  22,
                'benefit_title' => null,
                'benefit_sub_title' =>null ,
                'benefit_description' => "Anti-Aging Benefits",
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' =>  22,
                'benefit_title' => null,
                'benefit_sub_title' =>null ,
                'benefit_description' => "Improved Blood Circulation",
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' =>  22,
                'benefit_title' => null,
                'benefit_sub_title' =>null ,
                'benefit_description' => "Stress Reduction",
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' =>  22,
                'benefit_title' => null,
                'benefit_sub_title' =>null ,
                'benefit_description' => "Detoxification",
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' =>  23,
                'benefit_title' => null,
                'benefit_sub_title' =>null ,
                'benefit_description' => "Minimized Pores",
                'benefit_icon' =>null ,
            ],
               [
                'sub_service_id' =>  23,
                'benefit_title' => null,
                'benefit_sub_title' =>null ,
                'benefit_description' => "Anti-Aging Benefits",
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' =>  23,
                'benefit_title' => null,
                'benefit_sub_title' =>null ,
                'benefit_description' => "Improved Blood Circulation",
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' =>  23,
                'benefit_title' => null,
                'benefit_sub_title' =>null ,
                'benefit_description' => "Stress Reduction",
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' =>  23,
                'benefit_title' => null,
                'benefit_sub_title' =>null ,
                'benefit_description' => "Detoxification",
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' =>  24,
                'benefit_title' => null,
                'benefit_sub_title' =>null ,
                'benefit_description' => "Minimized Pores",
                'benefit_icon' =>null ,
            ],
               [
                'sub_service_id' =>  24,
                'benefit_title' => null,
                'benefit_sub_title' =>null ,
                'benefit_description' => "Anti-Aging Benefits",
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' =>  24,
                'benefit_title' => null,
                'benefit_sub_title' =>null ,
                'benefit_description' => "Improved Blood Circulation",
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' =>  24,
                'benefit_title' => null,
                'benefit_sub_title' =>null ,
                'benefit_description' => "Stress Reduction",
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' =>  24,
                'benefit_title' => null,
                'benefit_sub_title' =>null ,
                'benefit_description' => "Detoxification",
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' =>  25,
                'benefit_title' => null,
                'benefit_sub_title' =>null ,
                'benefit_description' => "Minimized Pores",
                'benefit_icon' =>null ,
            ],
               [
                'sub_service_id' =>  25,
                'benefit_title' => null,
                'benefit_sub_title' =>null ,
                'benefit_description' => "Anti-Aging Benefits",
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' =>  25,
                'benefit_title' => null,
                'benefit_sub_title' =>null ,
                'benefit_description' => "Improved Blood Circulation",
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' =>  25,
                'benefit_title' => null,
                'benefit_sub_title' =>null ,
                'benefit_description' => "Stress Reduction",
                'benefit_icon' =>null ,
            ],
            [
                'sub_service_id' =>  25,
                'benefit_title' => null,
                'benefit_sub_title' =>null ,
                'benefit_description' => "Detoxification",
                'benefit_icon' =>null ,
            ],
        ]);


        SubServiceResult::insert([
           [
            'sub_service_id' => 13,
            'result_name' => 'Light Peels',
            'result_description' => 'No downtime. Slight flaking or dryness may occur for a few days.',
           ],
           [
            'sub_service_id' => 13,
            'result_name' => 'Medium Peels',
            'result_description' => 'Redness and peeling for 5–7 days.',
           ],
           [
            'sub_service_id' => 13,
            'result_name' => 'Deep Peels',
            'result_description' => 'No downtime. Slight flaking or dryness may occur for a few days.',
           ],
           [
            'sub_service_id' => 13,
            'result_name' => 'Light Peels',
            'result_description' => 'Several days of recovery with more significant peeling; less common and carefully planned.',
           ],
           [
            'sub_service_id' => 15,
            'result_name' => 'Light Peels',
            'result_description' => 'No downtime. Slight flaking or dryness may occur for a few days.',
           ],
           [
            'sub_service_id' => 15,
            'result_name' => 'Medium Peels',
            'result_description' => 'Redness and peeling for 5–7 days.',
           ],
           [
            'sub_service_id' => 15,
            'result_name' => 'Deep Peels',
            'result_description' => 'No downtime. Slight flaking or dryness may occur for a few days.',
           ],
           [
            'sub_service_id' => 15,
            'result_name' => 'Light Peels',
            'result_description' => 'Several days of recovery with more significant peeling; less common and carefully planned.',
           ],
           [
            'sub_service_id' => 23,
            'result_name' => 'Light Peels',
            'result_description' => 'No downtime. Slight flaking or dryness may occur for a few days.',
           ],
           [
            'sub_service_id' => 23,
            'result_name' => 'Medium Peels',
            'result_description' => 'Redness and peeling for 5–7 days.',
           ],
           [
            'sub_service_id' => 23,
            'result_name' => 'Deep Peels',
            'result_description' => 'No downtime. Slight flaking or dryness may occur for a few days.',
           ],
           [
            'sub_service_id' => 23,
            'result_name' => 'Light Peels',
            'result_description' => 'Several days of recovery with more significant peeling; less common and carefully planned.',
           ],
           [
            'sub_service_id' => 25,
            'result_name' => 'Medium Peels',
            'result_description' => 'Redness and peeling for 5–7 days.',
           ],
           [
            'sub_service_id' => 25,
            'result_name' => 'Deep Peels',
            'result_description' => 'No downtime. Slight flaking or dryness may occur for a few days.',
           ],
           [
            'sub_service_id' => 25,
            'result_name' => 'Light Peels',
            'result_description' => 'Several days of recovery with more significant peeling; less common and carefully planned.',
           ],
        ]);


        ServiceFaq::insert([
            //for botox sub service id 1 start
            [
                "sub_service_id" => 1,
                "question" => "What is Botox?",
                "answer" => "Botox is a non-invasive treatment that uses a small dose of botulinum toxin to relax facial muscles, resulting in smoother, more youthful appearance.",
            ],
            [
                "sub_service_id" => 1,
                "question" => "How long does Botox last?",
                "answer" => "Botox results typically last between 3 to 4 months. Over time, muscle activity gradually returns, and fine lines or wrinkles may reappear. Regular maintenance sessions can help extend and maintain your results.",
            ],
            [
                "sub_service_id" => 1,
                "question" => "Does Botox require a recovery period?",
                "answer" => "No, Botox does not require a recovery period. You can resume daily activities immediately after your appointment.",
            ],
            [
                "sub_service_id" => 1,
                "question" => "Are there any side effects or risks associated with Botox?",
                "answer" => "Botox is a non-invasive treatment, and there are no known side effects or risks associated with it.",
            ],
            //for botox sub service id 1 end

            //for botox sub service id 2 start
            [
                "sub_service_id" => 2,
                "question" => "What is dysport",
                "answer" => "Botox is a non-invasive treatment that uses a small dose of botulinum toxin to relax facial muscles, resulting in smoother, more youthful appearance.",
            ],
            [
                "sub_service_id" => 2,
                "question" => "What is Dysport and how is it different from Botox?",
                "answer" => "Dysport and Botox are both neuromodulators used to relax facial muscles and reduce wrinkles. Dysport spreads more easily, making it ideal for larger areas like the forehead, while Botox allows precise targeting for smaller areas. Both produce natural-looking, long-lasting results.",
            ],
            [
                "sub_service_id" => 13,
                "question" => "Are chemical peels safe?",
                "answer" => "Yes, when performed by qualified professionals. We assess your skin beforehand to ensure the best and safest treatment.",
            ],
            [
                "sub_service_id" => 13,
                "question" => "How many sessions will I need?",
                "answer" => "Dysport and Botox are both neuromodulators used to relax facial muscles and reduce wrinkles. Dysport spreads more easily, making it ideal for larger areas like the forehead, while Botox allows precise targeting for smaller areas. Both produce natural-looking, long-lasting results.",
            ],
            //for botox sub service id 2 end
            //for dermal sub service id 3 start
            [
                "sub_service_id" =>3,
                "question" => "What is dermal fillers?",
                "answer" => "Botox is a non-invasive treatment that uses a small dose of botulinum toxin to relax facial muscles, resulting in smoother, more youthful appearance.",
            ],
            [
                "sub_service_id" =>3,
                "question" => "How long do dermal fillers last?",
                "answer" => "Depending on the filler type and treatment area, results usually last between 6 and 18 months.",
            ],
            //for dermal sub service id 3 end
            //for dermal sub service id 4 start
            [
                "sub_service_id" =>4,
                "question" => "What is dermal fillers?",
                "answer" => "Botox is a non-invasive treatment that uses a small dose of botulinum toxin to relax facial muscles, resulting in smoother, more youthful appearance.",
            ],
            [
                "sub_service_id" =>4,
                "question" => "How long do dermal fillers last?",
                "answer" => "Depending on the filler type and treatment area, results usually last between 6 and 18 months.",
            ],
            //for dermal sub service id 4 end
            //for dermal sub service id 5 start
            [
                "sub_service_id" =>5,
                "question" => "What is Sculptra?",
                "answer" => "Sculptra is an FDA-approved injectable treatment that is different from traditional dermal fillers. Instead of providing immediate volume with a gel, it works as a powerful collagen stimulator, prompting your body to produce its own natural collagen over time.",
            ],
            [
                "sub_service_id" =>5,
                "question" => "How long do dermal fillers last?",
                "answer" => "Depending on the filler type and treatment area, results usually last between 6 and 18 months.",
            ],
            //for dermal sub service id 5 end
            //for dermal sub service id 7 start
            [
                "sub_service_id" =>7,
                "question" => "Does it hurt?",
                "answer" => "It offers long-term hair reduction. While not 100% permanent for everyone, many experience significant and lasting results.",
            ],
            [
                "sub_service_id" =>7,
                "question" => "Does it hurt?",
                "answer" => "It offers long-term hair reduction. While not 100% permanent for everyone, many experience significant and lasting results.",
            ],

            //for dermal sub service id 7 end
            //for dermal sub service id 8 start
            [
                "sub_service_id" =>8,
                "question" => "Is ClearLift safe for darker skin tones?",
                "answer" => "Yes! ClearLift is safe for all skin tones, including Fitzpatrick types IV–VI.",
            ],
            [
                "sub_service_id" =>8,
                "question" => "Is ClearLift safe for darker skin tones?",
                "answer" => "Yes! ClearLift is safe for all skin tones, including Fitzpatrick types IV–VI.",
            ],


            //for dermal sub service id 8 end
            //for dermal sub service id 8 start
            [
                "sub_service_id" =>9,
                "question" => "Is Dye-VL painful?",
                "answer" => "Most clients describe it as a mild snapping sensation. A cooling system is used to increase comfort during the procedure.",
            ],
            [
                "sub_service_id" =>9,
                "question" => "Is Dye-VL painful?",
                "answer" => "Most clients describe it as a mild snapping sensation. A cooling system is used to increase comfort during the procedure.",
            ],


            //for dermal sub service id 8 end
            //for dermal sub service id 8 start
            [
                "sub_service_id" =>10,
                "question" => "Is it painful?",
                "answer" => "Most clients describe it as a mild snapping sensation. A cooling system is used to increase comfort during the procedure.",
            ],
            [
                "sub_service_id" =>10,
                "question" => "Is it painful?",
                "answer" => "Most clients describe it as a mild snapping sensation. A cooling system is used to increase comfort during the procedure.",
            ],


            [
                "sub_service_id" =>11,
                "question" => "Is tattoo removal painful?",
                "answer" => "Most patients describe the sensation as a quick, 'sharp' snap similar to a rubber band. We use a topical numbing cream to significantly minimize discomfort.",
            ],
            [
                "sub_service_id" =>12,
                "question" => "Is facial balancing customizable?",
                "answer" => "Yes—each treatment plan is designed around your unique facial structure and goals.",
            ],

            [
                "sub_service_id" =>13,
                "question" => "Is it painful?",
                "answer" => "Most clients describe it as a mild snapping sensation. A cooling system is used to increase comfort during the procedure.",
            ],
            [
                "sub_service_id" =>13,
                "question" => "Is it painful?",
                "answer" => "Most clients describe it as a mild snapping sensation. A cooling system is used to increase comfort during the procedure.",
            ],


            [
                "sub_service_id" =>14,
                "question" => "Is tattoo removal painful?",
                "answer" => "Most patients describe the sensation as a quick, 'sharp' snap similar to a rubber band. We use a topical numbing cream to significantly minimize discomfort.",
            ],
            [
                "sub_service_id" =>14,
                "question" => "Is facial balancing customizable?",
                "answer" => "Yes—each treatment plan is designed around your unique facial structure and goals.",
            ],
            [
                "sub_service_id" =>17,
                "question" => "Is tattoo removal painful?",
                "answer" => "Most patients describe the sensation as a quick, 'sharp' snap similar to a rubber band. We use a topical numbing cream to significantly minimize discomfort.",
            ],
            [
                "sub_service_id" =>17,
                "question" => "Is facial balancing customizable?",
                "answer" => "Yes—each treatment plan is designed around your unique facial structure and goals.",
            ],
            [
                "sub_service_id" =>15,
                "question" => "Is tattoo removal painful?",
                "answer" => "Most patients describe the sensation as a quick, 'sharp' snap similar to a rubber band. We use a topical numbing cream to significantly minimize discomfort.",
            ],
            [
                "sub_service_id" =>15,
                "question" => "Is facial balancing customizable?",
                "answer" => "Yes—each treatment plan is designed around your unique facial structure and goals.",
            ],
            [
                "sub_service_id" =>15,
                "question" => "Is tattoo removal painful?",
                "answer" => "Most patients describe the sensation as a quick, 'sharp' snap similar to a rubber band. We use a topical numbing cream to significantly minimize discomfort.",
            ],
            [
                "sub_service_id" =>15,
                "question" => "Is facial balancing customizable?",
                "answer" => "Yes—each treatment plan is designed around your unique facial structure and goals.",
            ],
            [
                "sub_service_id" =>16,
                "question" => "Is tattoo removal painful?",
                "answer" => "Most patients describe the sensation as a quick, 'sharp' snap similar to a rubber band. We use a topical numbing cream to significantly minimize discomfort.",
            ],
            [
                "sub_service_id" =>16,
                "question" => "Is facial balancing customizable?",
                "answer" => "Yes—each treatment plan is designed around your unique facial structure and goals.",
            ],
            [
                "sub_service_id" =>16,
                "question" => "Is tattoo removal painful?",
                "answer" => "Most patients describe the sensation as a quick, 'sharp' snap similar to a rubber band. We use a topical numbing cream to significantly minimize discomfort.",
            ],
            [
                "sub_service_id" =>16,
                "question" => "Is facial balancing customizable?",
                "answer" => "Yes—each treatment plan is designed around your unique facial structure and goals.",
            ],
            [
                "sub_service_id" =>21,
                "question" => "Is tattoo removal painful?",
                "answer" => "Most patients describe the sensation as a quick, 'sharp' snap similar to a rubber band. We use a topical numbing cream to significantly minimize discomfort.",
            ],
            [
                "sub_service_id" =>21,
                "question" => "Is facial balancing customizable?",
                "answer" => "Yes—each treatment plan is designed around your unique facial structure and goals.",
            ],
            [
                "sub_service_id" =>21,
                "question" => "Is tattoo removal painful?",
                "answer" => "Most patients describe the sensation as a quick, 'sharp' snap similar to a rubber band. We use a topical numbing cream to significantly minimize discomfort.",
            ],
            [
                "sub_service_id" =>21,
                "question" => "Is facial balancing customizable?",
                "answer" => "Yes—each treatment plan is designed around your unique facial structure and goals.",
            ],
            [
                "sub_service_id" =>22,
                "question" => "Is tattoo removal painful?",
                "answer" => "Most patients describe the sensation as a quick, 'sharp' snap similar to a rubber band. We use a topical numbing cream to significantly minimize discomfort.",
            ],
            [
                "sub_service_id" =>22,
                "question" => "Is facial balancing customizable?",
                "answer" => "Yes—each treatment plan is designed around your unique facial structure and goals.",
            ],
            [
                "sub_service_id" =>22,
                "question" => "Is tattoo removal painful?",
                "answer" => "Most patients describe the sensation as a quick, 'sharp' snap similar to a rubber band. We use a topical numbing cream to significantly minimize discomfort.",
            ],
            [
                "sub_service_id" =>22,
                "question" => "Is facial balancing customizable?",
                "answer" => "Yes—each treatment plan is designed around your unique facial structure and goals.",
            ],
            [
                "sub_service_id" =>23,
                "question" => "Is tattoo removal painful?",
                "answer" => "Most patients describe the sensation as a quick, 'sharp' snap similar to a rubber band. We use a topical numbing cream to significantly minimize discomfort.",
            ],
            [
                "sub_service_id" =>23,
                "question" => "Is facial balancing customizable?",
                "answer" => "Yes—each treatment plan is designed around your unique facial structure and goals.",
            ],
            [
                "sub_service_id" =>23,
                "question" => "Is tattoo removal painful?",
                "answer" => "Most patients describe the sensation as a quick, 'sharp' snap similar to a rubber band. We use a topical numbing cream to significantly minimize discomfort.",
            ],
            [
                "sub_service_id" =>23,
                "question" => "Is facial balancing customizable?",
                "answer" => "Yes—each treatment plan is designed around your unique facial structure and goals.",
            ],
            [
                "sub_service_id" =>24,
                "question" => "Is tattoo removal painful?",
                "answer" => "Most patients describe the sensation as a quick, 'sharp' snap similar to a rubber band. We use a topical numbing cream to significantly minimize discomfort.",
            ],
            [
                "sub_service_id" =>24,
                "question" => "Is facial balancing customizable?",
                "answer" => "Yes—each treatment plan is designed around your unique facial structure and goals.",
            ],
            [
                "sub_service_id" =>24,
                "question" => "Is tattoo removal painful?",
                "answer" => "Most patients describe the sensation as a quick, 'sharp' snap similar to a rubber band. We use a topical numbing cream to significantly minimize discomfort.",
            ],
            [
                "sub_service_id" =>24,
                "question" => "Is facial balancing customizable?",
                "answer" => "Yes—each treatment plan is designed around your unique facial structure and goals.",
            ],
            [
                "sub_service_id" =>25,
                "question" => "Is tattoo removal painful?",
                "answer" => "Most patients describe the sensation as a quick, 'sharp' snap similar to a rubber band. We use a topical numbing cream to significantly minimize discomfort.",
            ],
            [
                "sub_service_id" =>25,
                "question" => "Is facial balancing customizable?",
                "answer" => "Yes—each treatment plan is designed around your unique facial structure and goals.",
            ],
            [
                "sub_service_id" =>25,
                "question" => "Is tattoo removal painful?",
                "answer" => "Most patients describe the sensation as a quick, 'sharp' snap similar to a rubber band. We use a topical numbing cream to significantly minimize discomfort.",
            ],
            [
                "sub_service_id" =>25,
                "question" => "Is facial balancing customizable?",
                "answer" => "Yes—each treatment plan is designed around your unique facial structure and goals.",
            ],


            //for dermal sub service id 8 end
        ]);

        SubServiceOption::insert([

            // for dermal fillers
            [
                'sub_service_id' => 3,
                'option_name' => 'Restylane Lyft with Lidocaine',
                'option_description' => "Formulated for deeper injection, Restylane Lyft is ideal for restoring volume to the cheeks and midface. It provides a lifting effect that softens sagging skin and redefines facial contours.",
            ],
            [
                'sub_service_id' => 3,
                'option_name' => 'Restylane Kysse',
                'option_description' => "Specially designed for lips, Restylane Kysse enhances volume while maintaining flexibility for natural movement. Whether you want to subtly define your lip border or achieve a fuller pout, this filler delivers smooth, soft, and kissable results that look and feel natural—without compromising expression.",
            ],
            [
                'sub_service_id' => 3,
                'option_name' => 'Restylane Defyne',
                'option_description' => "A perfect choice for moderate wrinkles and folds, Restylane Refyne smooths lines while adapting seamlessly to facial movement. It’s often chosen by patients seeking subtle improvements that rejuvenate without being obvious, creating a natural, rested appearance.",
            ],
            [
                'sub_service_id' => 3,
                'option_name' => 'Restylane Contour',
                'option_description' => "Developed specifically for cheek enhancement, Restylane Contour restores volume and definition in the midface while maintaining a soft, natural look. Its flexible formula allows for natural expression and durability, making it an excellent option for sculpting youthful, lifted contours.",
            ],
            // for Lip villers
            [
                'sub_service_id' => 4,
                'option_name' => 'Restylane Lyft with Lidocaine',
                'option_description' => "Formulated for deeper injection, Restylane Lyft is ideal for restoring volume to the cheeks and midface. It provides a lifting effect that softens sagging skin and redefines facial contours.",
            ],
            [
                'sub_service_id' => 4,
                'option_name' => 'Restylane Kysse',
                'option_description' => "Specially designed for lips, Restylane Kysse enhances volume while maintaining flexibility for natural movement. Whether you want to subtly define your lip border or achieve a fuller pout, this filler delivers smooth, soft, and kissable results that look and feel natural—without compromising expression.",
            ],
            [
                'sub_service_id' => 4,
                'option_name' => 'Restylane Defyne',
                'option_description' => "A perfect choice for moderate wrinkles and folds, Restylane Refyne smooths lines while adapting seamlessly to facial movement. It’s often chosen by patients seeking subtle improvements that rejuvenate without being obvious, creating a natural, rested appearance.",
            ],
            [
                'sub_service_id' => 4,
                'option_name' => 'Restylane Contour',
                'option_description' => "Developed specifically for cheek enhancement, Restylane Contour restores volume and definition in the midface while maintaining a soft, natural look. Its flexible formula allows for natural expression and durability, making it an excellent option for sculpting youthful, lifted contours.",
            ],
        ]);


        SubServiceProcedure::insert([

            // for dermal fillers sub service id 3

            [
                'sub_service_id' => 3,
                'procedure_name' => "Boosts self-confidence and appearance",
                'procedure_description' => null
            ],
            [
                'sub_service_id' => 3,
                'procedure_name' => "Boosts self-confidence and appearance",
                 'procedure_description' => null
            ],
            [
                'sub_service_id' => 3,
                'procedure_name' => "Prevents wrinkles from forming",
                 'procedure_description' => null
            ],
            [
                'sub_service_id' => 3,
                'procedure_name' => "Suitable for both men and women",
                 'procedure_description' => null
            ],
            [
                'sub_service_id' => 3,
                'procedure_name' => "Effects last up to four months",
                 'procedure_description' => null
            ],
            [
                'sub_service_id' => 3,
                'procedure_name' => "Results appear within a few days",
                 'procedure_description' => null
            ],


            [
                'sub_service_id' => 11,
                'procedure_name' => "Comfort First",
                'procedure_description' => 'A topical numbing cream is applied to the area to ensure your comfort throughout the session.'
            ],
            [
                'sub_service_id' => 11,
                'procedure_name' => "Laser Treatment",
                'procedure_description' => 'Our specialist will use the laser handpiece to deliver precise pulses of light to the tattoo. You may feel a sensation similar to the snapping of a rubber band.'
            ],
            [
                'sub_service_id' => 11,
                'procedure_name' => "Immediate Aftermath",
                'procedure_description' => 'The area may appear red and swollen, with possible pinpoint bleeding or whitening of the skin. This is normal and subsides quickly.'
            ],



        ]);



        SubServiceCandidate::insert([
            [
                'sub_service_id' => 4,
                'candidate_name' => 'Want fuller, plumper lips without surgery',
            ],
            [
                'sub_service_id' => 4,
                'candidate_name' => 'Wish to improve lip symmetry or definition',
            ],
            [
                'sub_service_id' => 4,
                'candidate_name' => 'Want to smooth fine lines around the mouth',
            ],
            [
                'sub_service_id' => 4,
                'candidate_name' => 'Are in good overall health with realistic expectations',
            ],
            [
                'sub_service_id' => 4,
                'candidate_name' => 'Have noticed volume loss or thinning lips with age',
            ],
            [
                'sub_service_id' => 5,
                'candidate_name' => 'Want fuller, plumper lips without surgery',
            ],
            [
                'sub_service_id' => 5,
                'candidate_name' => 'Wish to improve lip symmetry or definition',
            ],
            [
                'sub_service_id' => 5,
                'candidate_name' => 'Want to smooth fine lines around the mouth',
            ],
            [
                'sub_service_id' => 5,
                'candidate_name' => 'Are in good overall health with realistic expectations',
            ],
            [
                'sub_service_id' => 5,
                'candidate_name' => 'Have noticed volume loss or thinning lips with age',
            ],


            [
                'sub_service_id' => 11,
                'candidate_name' => 'Have realistic expectations about the number of sessions needed and the gradual fading process.',
            ],
            [
                'sub_service_id' => 11,
                'candidate_name' => 'Individuals with a history of keloid scarring may require a special consultation.',
            ],
            [
                'sub_service_id' => 11,
                'candidate_name' => 'Free of active skin infections or conditions in the treatment area.',
            ],
            [
                'sub_service_id' => 11,
                'candidate_name' => 'In good general health.',
            ],
            [
                'sub_service_id' => 11,
                'candidate_name' => 'Not pregnant or breastfeeding.',
            ],

            [
                'sub_service_id' => 12,
                'candidate_name' => 'Have realistic expectations about the number of sessions needed and the gradual fading process.',
            ],
            [
                'sub_service_id' => 12,
                'candidate_name' => 'Individuals with a history of keloid scarring may require a special consultation.',
            ],
            [
                'sub_service_id' => 12,
                'candidate_name' => 'Free of active skin infections or conditions in the treatment area.',
            ],
            [
                'sub_service_id' => 12,
                'candidate_name' => 'In good general health.',
            ],
            [
                'sub_service_id' => 12,
                'candidate_name' => 'Not pregnant or breastfeeding.',
            ],

            [
                'sub_service_id' => 13,
                'candidate_name' => 'Want to improve skin tone and texture',
            ],
            [
                'sub_service_id' => 13,
                'candidate_name' => 'Struggle with acne or post-acne marks',
            ],
            [
                'sub_service_id' => 13,
                'candidate_name' => 'Have sun damage, age spots, or melasma',
            ],
            [
                'sub_service_id' => 13,
                'candidate_name' => 'Desire a fresher, more revitalized appearance',
            ],
            [
                'sub_service_id' => 13,
                'candidate_name' => 'Are committed to following pre- and post-care instructions.',
            ],


            [
                'sub_service_id' => 14,
                'candidate_name' => 'Wish to enhance the effects of other aesthetic treatments like peels or laser therapy',
            ],
            [
                'sub_service_id' => 14,
                'candidate_name' => "Want a tailored, non-invasive solution to improve your skin's appearance",
            ],
            [
                'sub_service_id' => 14,
                'candidate_name' => 'Are experiencing skin concerns such as dryness, acne, congestion, dullness, or sensitivity',
            ],
            [
                'sub_service_id' => 14,
                'candidate_name' => 'Need a skin-safe treatment for pregnancy, post-surgery, or reactive skin',
            ],
            [
                'sub_service_id' => 14,
                'candidate_name' => 'Are looking for ongoing skin maintenance and nourishment',
            ],

            [
                'sub_service_id' => 17,
                'candidate_name' => 'Wish to enhance the effects of other aesthetic treatments like peels or laser therapy',
            ],
            [
                'sub_service_id' => 17,
                'candidate_name' => "Want a tailored, non-invasive solution to improve your skin's appearance",
            ],
            [
                'sub_service_id' => 17,
                'candidate_name' => 'Are experiencing skin concerns such as dryness, acne, congestion, dullness, or sensitivity',
            ],
            [
                'sub_service_id' => 17,
                'candidate_name' => 'Need a skin-safe treatment for pregnancy, post-surgery, or reactive skin',
            ],
            [
                'sub_service_id' => 17,
                'candidate_name' => 'Are looking for ongoing skin maintenance and nourishment',
            ],

            [
                'sub_service_id' => 15,
                'candidate_name' => 'Wish to enhance the effects of other aesthetic treatments like peels or laser therapy',
            ],
            [
                'sub_service_id' => 15,
                'candidate_name' => "Want a tailored, non-invasive solution to improve your skin's appearance",
            ],
            [
                'sub_service_id' => 15,
                'candidate_name' => 'Are experiencing skin concerns such as dryness, acne, congestion, dullness, or sensitivity',
            ],
            [
                'sub_service_id' => 15,
                'candidate_name' => 'Need a skin-safe treatment for pregnancy, post-surgery, or reactive skin',
            ],
            [
                'sub_service_id' => 15,
                'candidate_name' => 'Are looking for ongoing skin maintenance and nourishment',
            ],
            [
                'sub_service_id' => 16,
                'candidate_name' => 'Wish to enhance the effects of other aesthetic treatments like peels or laser therapy',
            ],
            [
                'sub_service_id' => 16,
                'candidate_name' => "Want a tailored, non-invasive solution to improve your skin's appearance",
            ],
            [
                'sub_service_id' => 16,
                'candidate_name' => 'Are experiencing skin concerns such as dryness, acne, congestion, dullness, or sensitivity',
            ],
            [
                'sub_service_id' => 16,
                'candidate_name' => 'Need a skin-safe treatment for pregnancy, post-surgery, or reactive skin',
            ],
            [
                'sub_service_id' => 16,
                'candidate_name' => 'Are looking for ongoing skin maintenance and nourishment',
            ],
            [
                'sub_service_id' => 21,
                'candidate_name' => 'Wish to enhance the effects of other aesthetic treatments like peels or laser therapy',
            ],
            [
                'sub_service_id' => 21,
                'candidate_name' => "Want a tailored, non-invasive solution to improve your skin's appearance",
            ],
            [
                'sub_service_id' => 21,
                'candidate_name' => 'Are experiencing skin concerns such as dryness, acne, congestion, dullness, or sensitivity',
            ],
            [
                'sub_service_id' => 21,
                'candidate_name' => 'Need a skin-safe treatment for pregnancy, post-surgery, or reactive skin',
            ],
            [
                'sub_service_id' => 21,
                'candidate_name' => 'Are looking for ongoing skin maintenance and nourishment',
            ],
            [
                'sub_service_id' => 22,
                'candidate_name' => 'Wish to enhance the effects of other aesthetic treatments like peels or laser therapy',
            ],
            [
                'sub_service_id' => 22,
                'candidate_name' => "Want a tailored, non-invasive solution to improve your skin's appearance",
            ],
            [
                'sub_service_id' => 22,
                'candidate_name' => 'Are experiencing skin concerns such as dryness, acne, congestion, dullness, or sensitivity',
            ],
            [
                'sub_service_id' => 22,
                'candidate_name' => 'Need a skin-safe treatment for pregnancy, post-surgery, or reactive skin',
            ],
            [
                'sub_service_id' => 22,
                'candidate_name' => 'Are looking for ongoing skin maintenance and nourishment',
            ],


            [
                'sub_service_id' => 23,
                'candidate_name' => 'Wish to enhance the effects of other aesthetic treatments like peels or laser therapy',
            ],
            [
                'sub_service_id' => 23,
                'candidate_name' => "Want a tailored, non-invasive solution to improve your skin's appearance",
            ],
            [
                'sub_service_id' => 23,
                'candidate_name' => 'Are experiencing skin concerns such as dryness, acne, congestion, dullness, or sensitivity',
            ],
            [
                'sub_service_id' => 23,
                'candidate_name' => 'Need a skin-safe treatment for pregnancy, post-surgery, or reactive skin',
            ],
            [
                'sub_service_id' => 23,
                'candidate_name' => 'Are looking for ongoing skin maintenance and nourishment',
            ],


            [
                'sub_service_id' => 24,
                'candidate_name' => 'Wish to enhance the effects of other aesthetic treatments like peels or laser therapy',
            ],
            [
                'sub_service_id' => 24,
                'candidate_name' => "Want a tailored, non-invasive solution to improve your skin's appearance",
            ],
            [
                'sub_service_id' => 24,
                'candidate_name' => 'Are experiencing skin concerns such as dryness, acne, congestion, dullness, or sensitivity',
            ],
            [
                'sub_service_id' => 24,
                'candidate_name' => 'Need a skin-safe treatment for pregnancy, post-surgery, or reactive skin',
            ],
            [
                'sub_service_id' => 24,
                'candidate_name' => 'Are looking for ongoing skin maintenance and nourishment',
            ],
            [
                'sub_service_id' => 25,
                'candidate_name' => 'Wish to enhance the effects of other aesthetic treatments like peels or laser therapy',
            ],
            [
                'sub_service_id' => 25,
                'candidate_name' => "Want a tailored, non-invasive solution to improve your skin's appearance",
            ],
            [
                'sub_service_id' => 25,
                'candidate_name' => 'Are experiencing skin concerns such as dryness, acne, congestion, dullness, or sensitivity',
            ],
            [
                'sub_service_id' => 25,
                'candidate_name' => 'Need a skin-safe treatment for pregnancy, post-surgery, or reactive skin',
            ],
            [
                'sub_service_id' => 25,
                'candidate_name' => 'Are looking for ongoing skin maintenance and nourishment',
            ],
        ]);


        /// seb service id 6 er testimonial baki acha
        SubServiceTestimonial::insert([
            [
                'sub_service_id'  => 6,
                'service_name' => 'Tetra Co2',
                'customer_name' => 'John Doe',
                'testimonial' => "I'm amazed at how refreshed and
                    glowing my skin looks after the C02Lift@ treatment at Estevez
                    Aesthetics. The results were instant and the whole experience was so
                    relaxing—highly recommend!"
            ],
            [
                'sub_service_id'  => 6,
                'service_name' => 'Tetra Co2',
                'customer_name' => 'John Doe',
                'testimonial' => "I'm amazed at how refreshed and
                    glowing my skin looks after the C02Lift@ treatment at Estevez
                    Aesthetics. The results were instant and the whole experience was so
                    relaxing—highly recommend!"
            ],
            [
                'sub_service_id'  => 6,
                'service_name' => 'Tetra Co2',
                'customer_name' => 'John Doe',
                'testimonial' => "I'm amazed at how refreshed and
                    glowing my skin looks after the C02Lift@ treatment at Estevez
                    Aesthetics. The results were instant and the whole experience was so
                    relaxing—highly recommend!"
            ],
            ]);



            // sub services treatments


            SubServiceTreatment::insert([
               [
                'sub_service_id'  => 7,
                'treatment_name' => 'Face (upper lip, chin, sideburns)',
                'treatment_description' => null,
               ],
               [
                'sub_service_id'  => 7,
                'treatment_name' => 'Underarms',
                'treatment_description' => null,
               ],
               [
                'sub_service_id'  => 7,
                'treatment_name' => 'Arms and hands',
                'treatment_description' => null,
               ],
               [
                'sub_service_id'  => 7,
                'treatment_name' => 'Shoulders & neck',
                'treatment_description' => null,
               ],
               [
                'sub_service_id'  => 7,
                'treatment_name' => 'Chest & back',
                'treatment_description' => null,
               ],
               [
                'sub_service_id'  => 7,
                'treatment_name' => 'Bikini area & Brazilian',
                'treatment_description' => null,
               ],
               [
                'sub_service_id'  => 7,
                'treatment_name' => 'Legs and feet',
                'treatment_description' => null,
               ],


               [
                'sub_service_id'  => 8,
                'treatment_name' => 'Customizable treatment plans',
                'treatment_description' => null,
               ],
               [
                'sub_service_id'  => 8,
                'treatment_name' => 'Can treat multiple body areas',
                'treatment_description' => null,
               ],
               [
                'sub_service_id'  => 8,
                'treatment_name' => 'Safe and FDA-approved technology',
                'treatment_description' => null,
               ],
               [
                'sub_service_id'  => 8,
                'treatment_name' => 'No downtime required',
                'treatment_description' => null,
               ],
               [
                'sub_service_id'  => 8,
                'treatment_name' => 'Long-lasting results',
                'treatment_description' => null,
               ],
               [
                'sub_service_id'  => 8,
                'treatment_name' => 'Minimal discomfort during the procedure',
                'treatment_description' => null,
               ],
               [
                'sub_service_id'  => 8,
                'treatment_name' => 'Quick treatment sessions',
                'treatment_description' => null,
               ],
               [
                'sub_service_id'  => 8,
                'treatment_name' => 'Effective on a variety of hair types',
                'treatment_description' => null,
               ],
               [
                'sub_service_id'  => 8,
                'treatment_name' => 'Suitable for all skin types',
                'treatment_description' => null,
               ],



               [
                'sub_service_id'  => 9,
                'treatment_name' => 'Customizable treatment plans',
                'treatment_description' => null,
               ],
               [
                'sub_service_id'  => 9,
                'treatment_name' => 'Can treat multiple body areas',
                'treatment_description' => null,
               ],
               [
                'sub_service_id'  => 9,
                'treatment_name' => 'Safe and FDA-approved technology',
                'treatment_description' => null,
               ],
               [
                'sub_service_id'  => 9,
                'treatment_name' => 'No downtime required',
                'treatment_description' => null,
               ],
               [
                'sub_service_id'  => 9,
                'treatment_name' => 'Long-lasting results',
                'treatment_description' => null,
               ],
               [
                'sub_service_id'  => 9,
                'treatment_name' => 'Minimal discomfort during the procedure',
                'treatment_description' => null,
               ],
               [
                'sub_service_id'  => 9,
                'treatment_name' => 'Quick treatment sessions',
                'treatment_description' => null,
               ],
               [
                'sub_service_id'  => 9,
                'treatment_name' => 'Effective on a variety of hair types',
                'treatment_description' => null,
               ],
               [
                'sub_service_id'  => 9,
                'treatment_name' => 'Suitable for all skin types',
                'treatment_description' => null,
               ],

               [
                'sub_service_id'  => 12,
                'treatment_name' => 'Dermal Fillers',
                'treatment_description' => "Hyaluronic acid-based fillers replace lost volume, smooth deep lines, and enhance facial contours for a naturally youthful appearance.",
               ],
               [
                'sub_service_id'  => 12,
                'treatment_name' => 'Neurotoxins',
                'treatment_description' => "Ideal for reducing the appearance of dynamic wrinkles—such as frown lines and crow's feet—by relaxing overactive facial muscles.",
               ],
               [
                'sub_service_id'  => 12,
                'treatment_name' => 'Lip Enhancement',
                'treatment_description' => "Subtly add volume, shape, and definition to lips while maintaining natural movement and expression.",
               ],
               [
                'sub_service_id'  => 12,
                'treatment_name' => 'Non-Surgical Lifting',
                'treatment_description' => "Using advanced techniques and products like threads or collagen-stimulating fillers to lift and redefine the jawline, cheeks, and midface.",
               ],
               [
                'sub_service_id'  => 12,
                'treatment_name' => 'Laser & Energy-Based Treatments',
                'treatment_description' => "Complementary treatments like laser resurfacing or radiofrequency to improve skin tone, texture, and tightness.",
               ],

               [
                'sub_service_id'  => 13,
                'treatment_name' => 'Dermal Fillers',
                'treatment_description' => "Hyaluronic acid-based fillers replace lost volume, smooth deep lines, and enhance facial contours for a naturally youthful appearance.",
               ],
               [
                'sub_service_id'  => 13,
                'treatment_name' => 'Neurotoxins',
                'treatment_description' => "Ideal for reducing the appearance of dynamic wrinkles—such as frown lines and crow's feet—by relaxing overactive facial muscles.",
               ],
               [
                'sub_service_id'  => 13,
                'treatment_name' => 'Lip Enhancement',
                'treatment_description' => "Subtly add volume, shape, and definition to lips while maintaining natural movement and expression.",
               ],
               [
                'sub_service_id'  => 13,
                'treatment_name' => 'Non-Surgical Lifting',
                'treatment_description' => "Using advanced techniques and products like threads or collagen-stimulating fillers to lift and redefine the jawline, cheeks, and midface.",
               ],
               [
                'sub_service_id'  => 13,
                'treatment_name' => 'Laser & Energy-Based Treatments',
                'treatment_description' => "Complementary treatments like laser resurfacing or radiofrequency to improve skin tone, texture, and tightness.",
               ],

            ]);

            SubServiceTechnology::insert([
                [
                    'sub_service_id'=> 11,
                    'technology_name' => 'Precision Targeting',
                    'technology_description' => "Our laser emits specific wavelengths of light that are selectively absorbed by the tattoo pigment, leaving the surrounding skin tissue largely unaffected.",
                ],
                [
                    'sub_service_id'=> 11,
                    'technology_name' => 'Versatility',
                    'technology_description' => "The technology is effective on both amateur and professional tattoos and can be safely used on a variety of skin tones.",
                ],
                [
                    'sub_service_id'=> 11,
                    'technology_name' => 'Speed and Comfort',
                    'technology_description' => "Ultra-short pulse durations shatter ink particles efficiently, making treatments faster and more comfortable compared to older technologies.",
                ],
            ]);

            SubServiceType::insert([
                [
                    'sub_service_id'=> 13,
                    'type_title' => 'Refresh Peel (Light)',
                    'type_description' => 'Ideal for first-time peel patients or those seeking mild exfoliation and a quick glow. Perfect for regular maintenance.',
                ],
                [
                    'sub_service_id'=> 13,
                    'type_title' => 'Clarity Peel (Light-Medium)',
                    'type_description' => 'Targets acne-prone skin, reduces oil production, and helps clear congestion while brightening the complexion.',
                ],
                [
                    'sub_service_id'=> 13,
                    'type_title' => 'Renew Peel (Medium)',
                    'type_description' => 'Addresses hyperpigmentation, sun damage, and fine lines with a more intensive exfoliation process.',
                ],
                [
                    'sub_service_id'=> 13,
                    'type_title' => 'Corrective Peel (Medium-Deep)',
                    'type_description' => 'Formulated to improve the appearance of deeper wrinkles, significant sun damage, and acne scars.
                        Each peel is selected based on your skin type, concerns, and desired outcome. ',
                ],

                [
                    'sub_service_id'=> 14,
                    'type_title' => 'Dermal Fillers',
                    'type_description' => "Dermal fillers are one of the primary tools in facial balancing. They add volume where it's been lost such as the cheeks, under-eyes, or temples and sculpt features like the chin or jawline. Fillers are made with hyaluronic acid, a naturally occurring substance in the body, and they provide immediate results with little to no downtime.",
                ],
                [
                    'sub_service_id'=> 14,
                    'type_title' => 'Laser Skin Resurfacing',
                    'type_description' => "Skin texture and tone play a key role in overall facial harmony. Laser skin resurfacing helps improve skin quality by targeting fine lines, pigmentation, acne scars, and uneven texture. It not only enhances the skin’s appearance but also ensures that any facial contouring looks even more refined and radiant.",
                ],
                [
                    'sub_service_id'=> 14,
                    'type_title' => 'Lip Filler',
                    'type_description' => "A well-balanced face includes proportionate, defined lips. Whether you're looking to restore volume lost with age or create a more symmetrical shape, lip fillers can be tailored to enhance your natural contours without overfilling. Subtle lip enhancement brings harmony to the lower third of the face and contributes to an overall youthful look.",
                ],
                [
                    'sub_service_id'=> 14,
                    'type_title' => 'Neurotoxins',
                    'type_description' => "Neurotoxins relax the muscles that cause expression lines—like forehead wrinkles, frown lines, and crow’s feet. In facial balancing, they can also be used strategically to lift brows, soften the jawline, or refine asymmetries. The result is smoother skin and a more relaxed, refreshed appearance.",
                ],
                [
                    'sub_service_id'=> 14,
                    'type_title' => 'Thread Lifts',
                    'type_description' => "Thread lifts are a minimally invasive alternative to surgical facelifts. Using medical-grade threads inserted beneath the skin, this treatment provides a gentle lift to sagging areas like the cheeks, jawline, or neck. It also stimulates collagen production over time, improving skin firmness and structure naturally.",
                ],
                [
                    'sub_service_id'=> 17,
                    'type_title' => 'Dermal Fillers',
                    'type_description' => "Dermal fillers are one of the primary tools in facial balancing. They add volume where it's been lost such as the cheeks, under-eyes, or temples and sculpt features like the chin or jawline. Fillers are made with hyaluronic acid, a naturally occurring substance in the body, and they provide immediate results with little to no downtime.",
                ],
                [
                    'sub_service_id'=> 17,
                    'type_title' => 'Laser Skin Resurfacing',
                    'type_description' => "Skin texture and tone play a key role in overall facial harmony. Laser skin resurfacing helps improve skin quality by targeting fine lines, pigmentation, acne scars, and uneven texture. It not only enhances the skin’s appearance but also ensures that any facial contouring looks even more refined and radiant.",
                ],
                [
                    'sub_service_id'=> 17,
                    'type_title' => 'Lip Filler',
                    'type_description' => "A well-balanced face includes proportionate, defined lips. Whether you're looking to restore volume lost with age or create a more symmetrical shape, lip fillers can be tailored to enhance your natural contours without overfilling. Subtle lip enhancement brings harmony to the lower third of the face and contributes to an overall youthful look.",
                ],
                [
                    'sub_service_id'=> 17,
                    'type_title' => 'Neurotoxins',
                    'type_description' => "Neurotoxins relax the muscles that cause expression lines—like forehead wrinkles, frown lines, and crow’s feet. In facial balancing, they can also be used strategically to lift brows, soften the jawline, or refine asymmetries. The result is smoother skin and a more relaxed, refreshed appearance.",
                ],
                [
                    'sub_service_id'=> 17,
                    'type_title' => 'Thread Lifts',
                    'type_description' => "Thread lifts are a minimally invasive alternative to surgical facelifts. Using medical-grade threads inserted beneath the skin, this treatment provides a gentle lift to sagging areas like the cheeks, jawline, or neck. It also stimulates collagen production over time, improving skin firmness and structure naturally.",
                ],
                [
                    'sub_service_id'=> 15,
                    'type_title' => 'Laser Skin Resurfacing',
                    'type_description' => "Skin texture and tone play a key role in overall facial harmony. Laser skin resurfacing helps improve skin quality by targeting fine lines, pigmentation, acne scars, and uneven texture. It not only enhances the skin’s appearance but also ensures that any facial contouring looks even more refined and radiant.",
                ],
                [
                    'sub_service_id'=> 15,
                    'type_title' => 'Lip Filler',
                    'type_description' => "A well-balanced face includes proportionate, defined lips. Whether you're looking to restore volume lost with age or create a more symmetrical shape, lip fillers can be tailored to enhance your natural contours without overfilling. Subtle lip enhancement brings harmony to the lower third of the face and contributes to an overall youthful look.",
                ],
                [
                    'sub_service_id'=> 15,
                    'type_title' => 'Neurotoxins',
                    'type_description' => "Neurotoxins relax the muscles that cause expression lines—like forehead wrinkles, frown lines, and crow’s feet. In facial balancing, they can also be used strategically to lift brows, soften the jawline, or refine asymmetries. The result is smoother skin and a more relaxed, refreshed appearance.",
                ],
                [
                    'sub_service_id'=> 15,
                    'type_title' => 'Thread Lifts',
                    'type_description' => "Thread lifts are a minimally invasive alternative to surgical facelifts. Using medical-grade threads inserted beneath the skin, this treatment provides a gentle lift to sagging areas like the cheeks, jawline, or neck. It also stimulates collagen production over time, improving skin firmness and structure naturally.",
                ],
                [
                    'sub_service_id'=> 16,
                    'type_title' => 'Laser Skin Resurfacing',
                    'type_description' => "Skin texture and tone play a key role in overall facial harmony. Laser skin resurfacing helps improve skin quality by targeting fine lines, pigmentation, acne scars, and uneven texture. It not only enhances the skin’s appearance but also ensures that any facial contouring looks even more refined and radiant.",
                ],
                [
                    'sub_service_id'=> 16,
                    'type_title' => 'Lip Filler',
                    'type_description' => "A well-balanced face includes proportionate, defined lips. Whether you're looking to restore volume lost with age or create a more symmetrical shape, lip fillers can be tailored to enhance your natural contours without overfilling. Subtle lip enhancement brings harmony to the lower third of the face and contributes to an overall youthful look.",
                ],
                [
                    'sub_service_id'=> 16,
                    'type_title' => 'Neurotoxins',
                    'type_description' => "Neurotoxins relax the muscles that cause expression lines—like forehead wrinkles, frown lines, and crow’s feet. In facial balancing, they can also be used strategically to lift brows, soften the jawline, or refine asymmetries. The result is smoother skin and a more relaxed, refreshed appearance.",
                ],
                [
                    'sub_service_id'=> 16,
                    'type_title' => 'Thread Lifts',
                    'type_description' => "Thread lifts are a minimally invasive alternative to surgical facelifts. Using medical-grade threads inserted beneath the skin, this treatment provides a gentle lift to sagging areas like the cheeks, jawline, or neck. It also stimulates collagen production over time, improving skin firmness and structure naturally.",
                ],

                [
                    'sub_service_id'=> 21,
                    'type_title' => 'Thread Lifts',
                    'type_description' => "Thread lifts are a minimally invasive alternative to surgical facelifts. Using medical-grade threads inserted beneath the skin, this treatment provides a gentle lift to sagging areas like the cheeks, jawline, or neck. It also stimulates collagen production over time, improving skin firmness and structure naturally.",
                ],
                [
                    'sub_service_id'=> 21,
                    'type_title' => 'Laser Skin Resurfacing',
                    'type_description' => "Skin texture and tone play a key role in overall facial harmony. Laser skin resurfacing helps improve skin quality by targeting fine lines, pigmentation, acne scars, and uneven texture. It not only enhances the skin’s appearance but also ensures that any facial contouring looks even more refined and radiant.",
                ],
                [
                    'sub_service_id'=> 21,
                    'type_title' => 'Lip Filler',
                    'type_description' => "A well-balanced face includes proportionate, defined lips. Whether you're looking to restore volume lost with age or create a more symmetrical shape, lip fillers can be tailored to enhance your natural contours without overfilling. Subtle lip enhancement brings harmony to the lower third of the face and contributes to an overall youthful look.",
                ],
                [
                    'sub_service_id'=> 21,
                    'type_title' => 'Neurotoxins',
                    'type_description' => "Neurotoxins relax the muscles that cause expression lines—like forehead wrinkles, frown lines, and crow’s feet. In facial balancing, they can also be used strategically to lift brows, soften the jawline, or refine asymmetries. The result is smoother skin and a more relaxed, refreshed appearance.",
                ],
                [
                    'sub_service_id'=> 21,
                    'type_title' => 'Thread Lifts',
                    'type_description' => "Thread lifts are a minimally invasive alternative to surgical facelifts. Using medical-grade threads inserted beneath the skin, this treatment provides a gentle lift to sagging areas like the cheeks, jawline, or neck. It also stimulates collagen production over time, improving skin firmness and structure naturally.",
                ],


                [
                    'sub_service_id'=> 22,
                    'type_title' => 'Thread Lifts',
                    'type_description' => "Thread lifts are a minimally invasive alternative to surgical facelifts. Using medical-grade threads inserted beneath the skin, this treatment provides a gentle lift to sagging areas like the cheeks, jawline, or neck. It also stimulates collagen production over time, improving skin firmness and structure naturally.",
                ],
                [
                    'sub_service_id'=> 22,
                    'type_title' => 'Laser Skin Resurfacing',
                    'type_description' => "Skin texture and tone play a key role in overall facial harmony. Laser skin resurfacing helps improve skin quality by targeting fine lines, pigmentation, acne scars, and uneven texture. It not only enhances the skin’s appearance but also ensures that any facial contouring looks even more refined and radiant.",
                ],
                [
                    'sub_service_id'=> 22,
                    'type_title' => 'Lip Filler',
                    'type_description' => "A well-balanced face includes proportionate, defined lips. Whether you're looking to restore volume lost with age or create a more symmetrical shape, lip fillers can be tailored to enhance your natural contours without overfilling. Subtle lip enhancement brings harmony to the lower third of the face and contributes to an overall youthful look.",
                ],
                [
                    'sub_service_id'=> 22,
                    'type_title' => 'Neurotoxins',
                    'type_description' => "Neurotoxins relax the muscles that cause expression lines—like forehead wrinkles, frown lines, and crow’s feet. In facial balancing, they can also be used strategically to lift brows, soften the jawline, or refine asymmetries. The result is smoother skin and a more relaxed, refreshed appearance.",
                ],
                [
                    'sub_service_id'=> 22,
                    'type_title' => 'Thread Lifts',
                    'type_description' => "Thread lifts are a minimally invasive alternative to surgical facelifts. Using medical-grade threads inserted beneath the skin, this treatment provides a gentle lift to sagging areas like the cheeks, jawline, or neck. It also stimulates collagen production over time, improving skin firmness and structure naturally.",
                ],



                [
                    'sub_service_id'=> 23,
                    'type_title' => 'Thread Lifts',
                    'type_description' => "Thread lifts are a minimally invasive alternative to surgical facelifts. Using medical-grade threads inserted beneath the skin, this treatment provides a gentle lift to sagging areas like the cheeks, jawline, or neck. It also stimulates collagen production over time, improving skin firmness and structure naturally.",
                ],
                [
                    'sub_service_id'=> 23,
                    'type_title' => 'Laser Skin Resurfacing',
                    'type_description' => "Skin texture and tone play a key role in overall facial harmony. Laser skin resurfacing helps improve skin quality by targeting fine lines, pigmentation, acne scars, and uneven texture. It not only enhances the skin’s appearance but also ensures that any facial contouring looks even more refined and radiant.",
                ],
                [
                    'sub_service_id'=> 23,
                    'type_title' => 'Lip Filler',
                    'type_description' => "A well-balanced face includes proportionate, defined lips. Whether you're looking to restore volume lost with age or create a more symmetrical shape, lip fillers can be tailored to enhance your natural contours without overfilling. Subtle lip enhancement brings harmony to the lower third of the face and contributes to an overall youthful look.",
                ],
                [
                    'sub_service_id'=> 23,
                    'type_title' => 'Neurotoxins',
                    'type_description' => "Neurotoxins relax the muscles that cause expression lines—like forehead wrinkles, frown lines, and crow’s feet. In facial balancing, they can also be used strategically to lift brows, soften the jawline, or refine asymmetries. The result is smoother skin and a more relaxed, refreshed appearance.",
                ],
                [
                    'sub_service_id'=> 23,
                    'type_title' => 'Thread Lifts',
                    'type_description' => "Thread lifts are a minimally invasive alternative to surgical facelifts. Using medical-grade threads inserted beneath the skin, this treatment provides a gentle lift to sagging areas like the cheeks, jawline, or neck. It also stimulates collagen production over time, improving skin firmness and structure naturally.",
                ],
                [
                    'sub_service_id'=> 24,
                    'type_title' => 'Thread Lifts',
                    'type_description' => "Thread lifts are a minimally invasive alternative to surgical facelifts. Using medical-grade threads inserted beneath the skin, this treatment provides a gentle lift to sagging areas like the cheeks, jawline, or neck. It also stimulates collagen production over time, improving skin firmness and structure naturally.",
                ],
                [
                    'sub_service_id'=> 24,
                    'type_title' => 'Laser Skin Resurfacing',
                    'type_description' => "Skin texture and tone play a key role in overall facial harmony. Laser skin resurfacing helps improve skin quality by targeting fine lines, pigmentation, acne scars, and uneven texture. It not only enhances the skin’s appearance but also ensures that any facial contouring looks even more refined and radiant.",
                ],
                [
                    'sub_service_id'=> 24,
                    'type_title' => 'Lip Filler',
                    'type_description' => "A well-balanced face includes proportionate, defined lips. Whether you're looking to restore volume lost with age or create a more symmetrical shape, lip fillers can be tailored to enhance your natural contours without overfilling. Subtle lip enhancement brings harmony to the lower third of the face and contributes to an overall youthful look.",
                ],
                [
                    'sub_service_id'=> 24,
                    'type_title' => 'Neurotoxins',
                    'type_description' => "Neurotoxins relax the muscles that cause expression lines—like forehead wrinkles, frown lines, and crow’s feet. In facial balancing, they can also be used strategically to lift brows, soften the jawline, or refine asymmetries. The result is smoother skin and a more relaxed, refreshed appearance.",
                ],
                [
                    'sub_service_id'=> 24,
                    'type_title' => 'Thread Lifts',
                    'type_description' => "Thread lifts are a minimally invasive alternative to surgical facelifts. Using medical-grade threads inserted beneath the skin, this treatment provides a gentle lift to sagging areas like the cheeks, jawline, or neck. It also stimulates collagen production over time, improving skin firmness and structure naturally.",
                ],
                [
                    'sub_service_id'=> 25,
                    'type_title' => 'Thread Lifts',
                    'type_description' => "Thread lifts are a minimally invasive alternative to surgical facelifts. Using medical-grade threads inserted beneath the skin, this treatment provides a gentle lift to sagging areas like the cheeks, jawline, or neck. It also stimulates collagen production over time, improving skin firmness and structure naturally.",
                ],
                [
                    'sub_service_id'=> 25,
                    'type_title' => 'Laser Skin Resurfacing',
                    'type_description' => "Skin texture and tone play a key role in overall facial harmony. Laser skin resurfacing helps improve skin quality by targeting fine lines, pigmentation, acne scars, and uneven texture. It not only enhances the skin’s appearance but also ensures that any facial contouring looks even more refined and radiant.",
                ],
                [
                    'sub_service_id'=> 25,
                    'type_title' => 'Lip Filler',
                    'type_description' => "A well-balanced face includes proportionate, defined lips. Whether you're looking to restore volume lost with age or create a more symmetrical shape, lip fillers can be tailored to enhance your natural contours without overfilling. Subtle lip enhancement brings harmony to the lower third of the face and contributes to an overall youthful look.",
                ],
                [
                    'sub_service_id'=> 25,
                    'type_title' => 'Neurotoxins',
                    'type_description' => "Neurotoxins relax the muscles that cause expression lines—like forehead wrinkles, frown lines, and crow’s feet. In facial balancing, they can also be used strategically to lift brows, soften the jawline, or refine asymmetries. The result is smoother skin and a more relaxed, refreshed appearance.",
                ],
                [
                    'sub_service_id'=> 25,
                    'type_title' => 'Thread Lifts',
                    'type_description' => "Thread lifts are a minimally invasive alternative to surgical facelifts. Using medical-grade threads inserted beneath the skin, this treatment provides a gentle lift to sagging areas like the cheeks, jawline, or neck. It also stimulates collagen production over time, improving skin firmness and structure naturally.",
                ],
            ]);

    }
}
