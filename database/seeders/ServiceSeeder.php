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
use App\Models\SubServiceTestimonial;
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
            [
                'service_id' => 1,
                'name' => 'Botox',
                'slug' => 'botox',
                'title' => 'Botox at Esteves Aesthetics',
                'sub_title' => 'At Esteves Aesthetics, Botox is more than just a treatment it’s a way to help you look refreshed, confident, and naturally beautiful. Our expert injectors use advanced techniques to smooth fine lines and wrinkles, while preserving your unique facial expressions for results that feel authentically you.',
                'banner_image' => 'backend/images/botox.jpg',
                'description' => 'Botox is one of the most popular and effective non-surgical treatments for reducing fine lines and wrinkles, helping you achieve a smoother, more youthful appearance. This FDA-approved injectable works by temporarily relaxing the underlying facial muscles that cause expression lines, such as frown lines, crow’s feet, and forehead creases. The result is a natural, refreshed look without the need for downtime or invasive procedures. The treatment is quick, typically taking just 10–15 minutes, and most patients can return to their normal activities immediately afterward. Botox not only softens existing lines but can also help prevent new wrinkles from forming, making it an excellent choice for both corrective and preventative care. Results generally become noticeable within a few days and can last three to four months, depending on individual factors. With precise application by skilled professionals, Botox delivers subtle, beautiful results that enhance your natural features and boost your confidence.',
                'is_definition' => true,
                'is_benefits' => true,
                'is_candidate' => true,
                'is_procedure' => true,
                'is_result' => true,
                'is_faq' => true,
                'is_difference' => false,
                'is_consultation' => true,
                'is_option' => false,
                'is_after_before' => false,
                'is_recovery' => false,
                'is_choose' => false,
                'is_testimonial' => false,
                'is_treatment' => false,
                'is_technology' => false,
                'is_versa' => false,
                'is_process' => false,
                'is_how_works' => false,
                'created_at' => now(),
            ],
            [
                'service_id' => 1,
                'name' => 'Dysport',
                'slug' => 'dysport',
                'title' => 'Dysport at Esteves Aesthetics',
                'sub_title' => null,
                'description' => 'Dysport at Esteves Aesthetics
                At Esteves Aesthetics, we are proud to offer Dysport, a highly effective injectable treatment designed to smooth fine lines and wrinkles while maintaining a natural look. As one of the most trusted wrinkle relaxers, Dysport works quickly and seamlessly to soften unwanted expression lines—giving you a refreshed and youthful appearance without altering your natural expressions.

                Our expert providers specialize in customizing each Dysport treatment to your unique features, ensuring results that are subtle, balanced, and confidence-boosting. Whether you’re concerned about frown lines, forehead creases, or crow’s feet, Dysport is a proven solution for achieving radiant, natural-looking results.',
                'is_definition' => true,
                'is_benefits' => true,
                'is_candidate' => true,
                'is_procedure' => true,
                'is_result' => true,
                'is_faq' => true,
                'is_difference' => true,
                'is_consultation' => true,
                'is_option' => false,
                'is_after_before' => false,
                'is_recovery' => false,
                'is_choose' => false,
                'is_testimonial' => false,
                'is_treatment' => false,
                'is_technology' => false,
                'is_versa' => false,
                'is_process' => false,
                'is_how_works' => false,
                'banner_image' => 'backend/images/dysport.jpg',
                'created_at' => now(),
            ],
            [
                'service_id' => 1,
                'name' => 'Dermal Fillers',
                'slug' => 'dermal-fillers',
                'title' => 'Dermal Fillers at Esteves Aesthetics',
                'sub_title' => null,
                'description' => 'Dermal fillers at Esteves Aesthetics are designed to refresh your appearance by restoring lost volume, softening lines, and enhancing your natural features. Our approach is centered on subtle, natural-looking results that highlight your best self. With advanced techniques and high-quality products, our specialists deliver safe, precise treatments that help you feel more confident and radiant.',
                'is_definition' => true,
                'is_benefits' => false,
                'is_candidate' => false,
                'is_procedure' => true,
                'is_result' => false,
                'is_faq' => true,
                'is_difference' => false,
                'is_consultation' => true,
                'is_option' => true,
                'is_after_before' => false,
                'is_recovery' => false,
                'is_choose' => false,
                'is_testimonial' => false,
                'is_treatment' => false,
                'is_technology' => false,
                'is_versa' => false,
                'is_process' => false,
                'is_how_works' => false,
                'banner_image' => 'backend/images/dermal.jpg',
                'created_at' => now(),
            ],
            [
                'service_id' => 1,
                'name' => 'Lip Villers',
                'slug' => 'lip-villers',
                'title' => 'The Secret to Luscious Lips',
                'sub_title' => null,
                'description' => 'Enhance your natural beauty with smooth and easy-flowing lip fillers designed to give your lips a soft, plump, and youthful appearance. Our advanced lip filler treatments are tailored to create a natural look while ensuring comfort and precision.',
                'is_definition' => true,
                'is_benefits' => true,
                'is_candidate' => false,
                'is_procedure' => false,
                'is_result' => true,
                'is_faq' => true,
                'is_difference' => false,
                'is_consultation' => true,
                'is_option' => true,
                'is_after_before' => true,
                'is_recovery' => true,
                'is_choose' => false,
                'is_testimonial' => false,
                'is_treatment' => false,
                'is_technology' => false,
                'is_versa' => false,
                'is_process' => false,
                'is_how_works' => false,
                'banner_image' => 'backend/images/lip.jpg',
                'created_at' => now(),
            ],
            [
                'service_id' => 1,
                'name' => 'Sculptra',
                'slug' => 'sculptra',
                'title' => 'Sculptra in Lubbock, TX',
                'sub_title' => null,
                'description' => 'As we age, our skin loses collagen the essential protein that keeps it firm, smooth, and youthful. This gradual decline often leads to sagging, hollow areas, and deep wrinkles. Sculptra is a collagen-stimulating injectable treatment designed to restore volume and improve skin quality over time, giving you results that are natural-looking and long-lasting. At Glo & Spa-rkle Aesthetics & Med Spa, we’re proud to offer some of the best Sculptra treatments in Lubbock to help you refresh and rejuvenate your look.',
                'is_definition' => true,
                'is_benefits' => true,
                'is_candidate' => true,
                'is_procedure' => true,
                'is_result' => true,
                'is_faq' => true,
                'is_difference' => false,
                'is_consultation' => true,
                'is_option' => false,
                'is_after_before' => false,
                'is_recovery' => false,
                'is_choose' => true,
                'is_testimonial' => false,
                'is_treatment' => false,
                'is_technology' => false,
                'is_versa' => false,
                'is_process' => false,
                'is_how_works' => false,
                'banner_image' => 'backend/images/sculptra.jpg',
                'created_at' => now(),
            ],
            [
                'service_id' => 2,
                'name' => 'Tetra C02 Laser',
                'slug' => 'tetra-c02-laser',
                'title' => 'Award-Winning CO2 Treatment & Technology at Estevez Aesthetics',
                'sub_title' => null,
                'description' => 'At Estevez Aesthetics, we understand that today’s patients want transformative skin rejuvenation without the extended downtime. That’s why we offer the Tetra PRO CO2 laser, an advanced device delivering powerful 40W fractional resurfacing with precision and versatility. Featuring the award-winning Cool Peel treatment and the innovative Move technology for smooth, in-motion application, Tetra PRO sets a new standard in skin renewal. Ideal for all ages, it’s the perfect choice for brighter, smoother skin faster.',
                'is_definition' => true,
                'is_benefits' => true,
                'is_candidate' => false,
                'is_procedure' => false,
                'is_result' => false,
                'is_faq' => false,
                'is_difference' => false,
                'is_consultation' => false,
                'is_option' => false,
                'is_after_before' => false,
                'is_recovery' => false,
                'is_choose' => false,
                'is_testimonial' => true,
                'is_treatment' => false,
                'is_technology' => false,
                'is_versa' => false,
                'is_process' => false,
                'is_how_works' => false,
                'banner_image' => 'backend/images/sculptra.jpg',
                'created_at' => now(),
            ],
            [
                'service_id' => 2,
                'name' => 'Laser Hair Removal',
                'slug' => 'laser-hair-removal',
                'title' => 'Advanced Laser Hair Removal for Silky Skin Without the Hassle',
                'sub_title' => 'Laser Hair Removal with Esteves Aesthetics ',
                'description' => 'Soprano ICE is a state-of-the-art laser hair removal system that offers a comprehensive and effective solution for unwanted hair. Available at Estevez Aesthetics Medical Spa in Las Vegas, NV, this advanced technology combines three distinct laser wavelengths in a single handpiece, allowing for the treatment of a wide range of patients and hair types. The system is designed to administer treatments quickly and comfortably, ensuring optimal clinical outcomes. Whether you want to remove hair from your face, arms, legs, or more intimate areas, Soprano ICE has you covered.

                The results of Soprano ICE are both immediate and long-lasting. Most patients see a sign improvement in hair reduction after only a few sessions, with results that can last for months or even years with proper maintenance. Soprano ICE is suitable for all skin types and is especially effective for those with darker skin tones, thanks to its unique combination of laser wavelengths. If you’re tired of the endless chore of shaving, waxing, or plucking, we invite you to book an appointment online at Estevez Aesthetics Medical Spa in Las Vegas, NV, and experience the transformative power of Soprano ICE.',

                'is_definition' => true,
                'is_benefits' => true,
                'is_candidate' => false,
                'is_procedure' => false,
                'is_result' => false,
                'is_faq' => true,
                'is_difference' => false,
                'is_consultation' => false,
                'is_option' => false,
                'is_after_before' => false,
                'is_recovery' => false,
                'is_choose' => false,
                'is_testimonial' => false,
                'is_treatment' => true,
                'is_technology' => false,
                'is_versa' => false,
                'is_process' => false,
                'is_how_works' => false,
                'banner_image' => 'backend/images/laser.jpg',
                'created_at' => now(),
            ],
            [
                'service_id' => 2,
                'name' => 'Clear Lift (Non-ablative rejuvenation)',
                'slug' => 'clear-lift',
                'title' => 'Advanced Laser Hair Removal for Silky Skin Without the Hassle',
                'sub_title' => 'Laser Hair Removal with Esteves Aesthetics ',
                'description' => 'Soprano ICE is a state-of-the-art laser hair removal system that offers a comprehensive and effective solution for unwanted hair. Available at Estevez Aesthetics Medical Spa in Las Vegas, NV, this advanced technology combines three distinct laser wavelengths in a single handpiece, allowing for the treatment of a wide range of patients and hair types. The system is designed to administer treatments quickly and comfortably, ensuring optimal clinical outcomes. Whether you want to remove hair from your face, arms, legs, or more intimate areas, Soprano ICE has you covered.

                The results of Soprano ICE are both immediate and long-lasting. Most patients see a sign improvement in hair reduction after only a few sessions, with results that can last for months or even years with proper maintenance. Soprano ICE is suitable for all skin types and is especially effective for those with darker skin tones, thanks to its unique combination of laser wavelengths. If you’re tired of the endless chore of shaving, waxing, or plucking, we invite you to book an appointment online at Estevez Aesthetics Medical Spa in Las Vegas, NV, and experience the transformative power of Soprano ICE.',

                'is_definition' => true,
                'is_benefits' => true,
                'is_candidate' => false,
                'is_procedure' => false,
                'is_result' => false,
                'is_faq' => true,
                'is_difference' => false,
                'is_consultation' => false,
                'is_option' => false,
                'is_after_before' => false,
                'is_recovery' => false,
                'is_choose' => false,
                'is_testimonial' => false,
                'is_treatment' => true,
                'is_technology' => false,
                'is_versa' => false,
                'is_process' => false,
                'is_how_works' => false,
                'banner_image' => 'backend/images/lift.jpg',
                'created_at' => now(),
            ],
            [
                'service_id' => 2,
                'name' => 'Dye-VL (Pigmentation & Vascular Lesions)',
                'slug' => 'dye-vl',
                'title' => 'Dye-VL Treatment for Pigmentation & Vascular Lesions',
                'sub_title' => 'Target Unwanted Spots and Redness with Precision & Care',
                'description' => 'At Esteves Aesthetics in Las Vegas, NV, we offer Dye-VL technology — a powerful, non-invasive solution designed to treat a variety of skin pigmentation and vascular issues such as sunspots, age spots, rosacea, facial veins, and broken capillaries. This advanced light-based therapy helps restore a more even, radiant complexion without harsh chemicals or downtime.

                Dye-VL (Dye-Filtered Pulsed Light) is a next-generation treatment that combines the benefits of traditional pulsed light with a precision dye filter to effectively target melanin (pigment) and hemoglobin (blood vessels) in the skin. It delivers intense light energy in a controlled, focused way — making it especially effective for reducing brown spots, redness, and vascular lesions while preserving the surrounding skin. Unlike older IPL treatments, Dye-VL provides enhanced specificity, meaning faster results with less risk of irritation, making it ideal for sensitive skin types and delicate areas such as the face, neck, and chest.',

                'is_definition' => true,
                'is_benefits' => true,
                'is_candidate' => false,
                'is_procedure' => false,
                'is_result' => false,
                'is_faq' => true,
                'is_difference' => false,
                'is_consultation' => false,
                'is_option' => false,
                'is_after_before' => false,
                'is_recovery' => false,
                'is_choose' => false,
                'is_testimonial' => false,
                'is_treatment' => true,
                'is_technology' => false,
                'is_versa' => false,
                'is_process' => false,
                'is_how_works' => false,
                'banner_image' => 'backend/images/dye.jpg',
                'created_at' => now(),
            ],
            [
                'service_id' => 2,
                'name' => 'Nail Fungus Laser',
                'slug' => 'nail-fungus-laser',
                'title' => 'Clearer, Healthier Nails Without the Chemicals or Downtime',
                'sub_title' => 'Gentle. Effective. No Downtime.',
                'description' => 'Laser Nail Fungus Therapy is a cutting-edge treatment designed to effectively combat nail fungal infections, which often manifest as discolored or rough-textured nails. At Estevez Aesthetics, we use the state-of-the-art Harmony XL PRO laser device to target and eliminate the underlying fungus, offering a more effective solution than over-the-counter creams. Laser Nail Fungus Therapy is ideal for anyone suffering from persistent nail fungus on their fingers or toes. If you’re experiencing symptoms of a fungal infection, our experienced providers can help.

                Results from Laser Nail Fungus Therapy can be significant even after just one session, although most patients require 3 – 4 treatments to completely eradicate the fungus. Each Laser Nail Fungus session is spaced several weeks apart to ensure optimal results. If you’re tired of dealing with stubborn nail fungus and are looking for a long-lasting solution, schedule an appointment at Estevez Aesthetics in Las Vegas, NV. Our experienced team is here to help you reclaim the health and appearance of your nails!',

                'is_definition' => true,
                'is_benefits' => true,
                'is_candidate' => false,
                'is_procedure' => false,
                'is_result' => true,
                'is_faq' => true,
                'is_difference' => false,
                'is_consultation' => false,
                'is_option' => false,
                'is_after_before' => false,
                'is_recovery' => false,
                'is_choose' => true,
                'is_how_works' => true,
                'is_testimonial' => false,
                'is_treatment' => true,
                'is_technology' => false,
                'is_versa' => false,
                'is_process' => false,
                'banner_image' => 'backend/images/nail.jpg',
                'created_at' => now(),
            ],
            [
                'service_id' => 2,
                'name' => 'Tattoo Removal',
                'slug' => 'tattoo-removal',
                'title' => 'Reveal the Skin You Were Meant to Have',
                'sub_title' => 'Gentle. Effective. No Downtime.',
                'description' => ' At Esteves Aesthetics, we combine cutting-edge laser technology with our deep understanding of skin health. We don’t just remove ink; we care for your skin throughout the process, ensuring a result you can feel confident about.',

                'is_definition' => true,
                'is_benefits' => true,
                'is_candidate' => true,
                'is_procedure' => false,
                'is_result' => true,
                'is_faq' => true,
                'is_difference' => false,
                'is_consultation' => false,
                'is_option' => false,
                'is_after_before' => false,
                'is_recovery' => false,
                'is_choose' => true,
                'is_how_works' => false,
                'is_testimonial' => false,
                'is_treatment' => false,
                'is_technology' => true,
                'is_versa' => false,
                'is_process' => true,
                'banner_image' => 'backend/images/tatto.jpg',
                'created_at' => now(),
            ],
            [
                'service_id' => 3,
                'name' => 'Custom Facials',
                'slug' => 'custom-facials',
                'title' => 'Harmonize Your Natural Beauty',
                'sub_title' => null,
                'description' => 'Facial Balancing at Esteves Aesthetics is a refined, artistic approach to enhancing your natural features while restoring harmony and proportion to your face. As we age, volume loss, skin laxity, and changes in facial structure can create imbalance. Our expert practitioners use a combination of advanced injectables and cutting-edge techniques to rejuvenate and rebalance your appearance—helping you look like the best version of yourself, refreshed and radiant.',

                'is_definition' => true,
                'is_benefits' => true,
                'is_candidate' => true,
                'is_procedure' => false,
                'is_result' => true,
                'is_faq' => true,
                'is_difference' => false,
                'is_consultation' => false,
                'is_option' => false,
                'is_after_before' => false,
                'is_recovery' => false,
                'is_choose' => true,
                'is_how_works' => false,
                'is_testimonial' => false,
                'is_treatment' => false,
                'is_technology' => false,
                'is_versa' => false,
                'is_process' => true,
                'banner_image' => 'backend/images/facial.jpg',
                'created_at' => now(),
            ],
            [
                'service_id' => 3,
                'name' => 'Chemical Peels',
                'slug' => 'chemical-peels',
                'title' => 'Reveal Your Skin’s Natural Radiance',
                'sub_title' => null,
                'description' => 'Facial Balancing at Esteves Aesthetics is a refined, artistic approach to enhancing your natural features while restoring harmony and proportion to your face. As we age, volume loss, skin laxity, and changes in facial structure can create imbalance. Our expert practitioners use a combination of advanced injectables and cutting-edge techniques to rejuvenate and rebalance your appearance—helping you look like the best version of yourself, refreshed and radiant.',

                'is_definition' => true,
                'is_benefits' => true,
                'is_candidate' => true,
                'is_procedure' => false,
                'is_result' => true,
                'is_faq' => true,
                'is_difference' => false,
                'is_consultation' => false,
                'is_option' => false,
                'is_after_before' => false,
                'is_recovery' => false,
                'is_choose' => true,
                'is_how_works' => false,
                'is_testimonial' => false,
                'is_treatment' => false,
                'is_technology' => false,
                'is_versa' => false,
                'is_process' => true,
                'banner_image' => 'backend/images/facial.jpg',
                'created_at' => now(),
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
                "recovery_title" => null,
                "recovery_sub_title" => null,
                "recovery_image" => null,
                "recovery_description" => null,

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
            //for dermal sub service id 4 start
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
            //for dermal sub service id 4 end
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
            ],
            [
                'sub_service_id' => 3,
                'procedure_name' => "Boosts self-confidence and appearance",
            ],
            [
                'sub_service_id' => 3,
                'procedure_name' => "Prevents wrinkles from forming",
            ],
            [
                'sub_service_id' => 3,
                'procedure_name' => "Suitable for both men and women",
            ],
            [
                'sub_service_id' => 3,
                'procedure_name' => "Effects last up to four months",
            ],
            [
                'sub_service_id' => 3,
                'procedure_name' => "Results appear within a few days",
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
        ]);


        /// seb service id 6 er testimonial baki acha
        SubServiceTestimonial::insert([
            [
                'sub_service_id'  => 6,
            ]
            ]);

    }
}