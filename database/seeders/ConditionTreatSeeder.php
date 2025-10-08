<?php

namespace Database\Seeders;

use App\Models\ConditionTreat;
use App\Models\SubConditionTreat;
use App\Models\SubConditionTreatDetails;
use Illuminate\Database\Seeder;

class ConditionTreatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ConditionTreat::insert([
            [
                'condition_treat_name' => 'Skin Concerns',
                'condition_treat_description' => 'Your Guide to Radiant Skin & Timeless Beauty',
                'created_at' => now(),
            ],
            [
                'condition_treat_name' => 'Fat, Sculpting & Contouring',
                'condition_treat_description' => 'Your Guide to Radiant Skin & Timeless Beauty',
                'created_at' => now(),
            ],
            [
                'condition_treat_name' => 'Hair & ScalpSkin Concerns',
                'condition_treat_description' => 'Your Guide to Radiant Skin & Timeless Beauty',
                'created_at' => now(),
            ],
            [
                'condition_treat_name' => 'Vascular & Pigment Issues',
                'condition_treat_description' => 'Your Guide to Radiant Skin & Timeless Beauty',
                'created_at' => now(),
            ],
            [
                'condition_treat_name' => 'Unwanted Growths',
                'condition_treat_description' => 'Your Guide to Radiant Skin & Timeless Beauty',
                'created_at' => now(),
            ],
            [
                'condition_treat_name' => 'Wellness & Hormonal',
                'condition_treat_description' => 'Your Guide to Radiant Skin & Timeless Beauty',
                'created_at' => now(),
            ],
            [
                'condition_treat_name' => 'Laser-Specific',
                'condition_treat_description' => 'Your Guide to Radiant Skin & Timeless Beauty',
                'created_at' => now(),
            ],
        ]);

        SubConditionTreat::insert([
            [
                'condition_treat_id' => 1,
                'title' => 'Wrinkles & Fine Lines',
                'name' => 'Wrinkles & Fine Lines',
                'slug' => 'wrinkles-and-fine-lines',
                'description' => 'Smooth, Firm, and Restore Your Skin’s Youthful Glow',
                'banner_text' => 'Smooth, Firm, and Restore Your Skin’s Youthful Glow',
                'banner_image' => 'backend/images/wrinkle.jpg',
                'is_botox' => true,
                'is_dysport' => true,
                'is_dermal_fillers' => true,
                'is_morpheus' => true,
                'is_opus_plasma' => true,
                'is_tetra_co2' => true,
                'is_clear_lift' => true,
                'is_microneedling' => false,
                'is_chemical_peels' => false,
                'is_custom_facials' => false,
                'is_bodytite' => false,
                'is_facetite' => false,
                'is_accutite' => false,
                'is_dyevl' => false,
                'is_hormone_therapy' => false,
                'is_laser_hair_removal' => false,
                'is_laser_tattoo_removal' => false,
                'is_nail_fungus_laser_treatment' => false,
                'is_hormone_replacement_therapy' => false,
                'is_iv_drip_therapy' => false,
                'is_skin_tag_removal' => false,
                'is_semaglutide' => false,
                'is_alma_duo' => false, 'is_prp_hair_restoration' => false,
                'created_at' => now(),
            ],

            [
                'condition_treat_id' => 1,
                'title' => 'Melassma',
                'name' => 'Melasma',
                'slug' => 'melasma',
                'description' => 'Smooth, Firm, and Restore Your Skin’s Youthful Glow',
                'banner_text' => 'Understanding Melasma: How to Identify It, What Makes It Worse, and How to Fade It Safely and Effectively',
                'banner_image' => 'backend/images/melasma.jpg',
                'is_botox' => false,
                'is_dysport' => false,
                'is_dermal_fillers' => false,
                'is_morpheus' => false,
                'is_opus_plasma' => false,
                'is_tetra_co2' => true,
                'is_clear_lift' => false,
                'is_microneedling' => false,
                'is_chemical_peels' => true,
                'is_custom_facials' => true,
                'is_bodytite' => false,
                'is_facetite' => false,
                'is_accutite' => false,
                'is_dyevl' => true,
                'is_hormone_therapy' => false,
                'is_laser_hair_removal' => false,
                'is_laser_tattoo_removal' => false,
                'is_nail_fungus_laser_treatment' => false,
                'is_hormone_replacement_therapy' => false,
                'is_iv_drip_therapy' => false,
                'is_skin_tag_removal' => false,
                'is_semaglutide' => false,
                'is_alma_duo' => false, 'is_prp_hair_restoration' => false,
                'created_at' => now(),
            ],
            [
                'condition_treat_id' => 1,
                'title' => 'Enlarged Pores',
                'name' => 'Enlarged Pores',
                'slug' => 'enlarged-pores',
                'description' => 'Smooth, Firm, and Restore Your Skin’s Youthful Glow',
                'banner_text' => 'Discover Expert-Recommended Solutions to Shrink Pores, Balance Oil Production, and Improve Skin Texture',
                'banner_image' => 'backend/images/opus.jpg',
                'is_botox' => false,
                'is_dysport' => false,
                'is_dermal_fillers' => false,
                'is_morpheus' => false,
                'is_opus_plasma' => true,
                'is_tetra_co2' => false,
                'is_clear_lift' => false,
                'is_microneedling' => true,
                'is_chemical_peels' => true,
                'is_custom_facials' => true,
                'is_bodytite' => false,
                'is_facetite' => false,
                'is_accutite' => false,
                'is_dyevl' => false,
                'is_hormone_therapy' => false,
                'is_laser_hair_removal' => false,
                'is_laser_tattoo_removal' => false,
                'is_nail_fungus_laser_treatment' => false,
                'is_hormone_replacement_therapy' => false,
                'is_iv_drip_therapy' => false,
                'is_skin_tag_removal' => false,
                'is_alma_duo' => false, 'is_prp_hair_restoration' => false,
                'is_semaglutide' => false,
                'created_at' => now(),
            ],
            [
                'condition_treat_id' => 1,
                'title' => 'Skin Laxity',
                'name' => 'Skin Laxity',
                'slug' => 'skin-laxity',
                'description' => 'Smooth, Firm, and Restore Your Skin’s Youthful Glow',
                'banner_text' => 'Discover Expert-Recommended Solutions to Shrink Pores, Balance Oil Production, and Improve Skin Texture',
                'banner_image' => 'backend/images/opus.jpg',
                'is_botox' => false,
                'is_dysport' => false,
                'is_dermal_fillers' => false,
                'is_morpheus' => false,
                'is_opus_plasma' => false,
                'is_tetra_co2' => true,
                'is_clear_lift' => true,
                'is_microneedling' => false,
                'is_chemical_peels' => false,
                'is_custom_facials' => true,
                'is_bodytite' => false,
                'is_facetite' => false,
                'is_accutite' => false,
                'is_dyevl' => true,
                'is_hormone_therapy' => false,
                'is_laser_hair_removal' => false,
                'is_laser_tattoo_removal' => false,
                'is_nail_fungus_laser_treatment' => false,
                'is_hormone_replacement_therapy' => false,
                'is_iv_drip_therapy' => false,
                'is_skin_tag_removal' => false,
                'is_alma_duo' => false, 'is_prp_hair_restoration' => false,
                'is_semaglutide' => false,
                'created_at' => now(),
            ],
            [
                'condition_treat_id' => 1,
                'title' => 'Sun Damage',
                'name' => 'Sun Damage',
                'slug' => 'sun-damage',
                'description' => 'Smooth, Firm, and Restore Your Skin’s Youthful Glow',
                'banner_text' => 'From Dark Spots to Premature Aging Everything You Need to Know About Recognizing and Treating Sun-Damaged Skin',
                'banner_image' => 'backend/images/sun_damage.jpg',
                'is_botox' => false,
                'is_dysport' => false,
                'is_dermal_fillers' => false,
                'is_morpheus' => true,
                'is_opus_plasma' => true,
                'is_tetra_co2' => true,
                'is_clear_lift' => true,
                'is_microneedling' => false,
                'is_chemical_peels' => false,
                'is_custom_facials' => true,
                'is_bodytite' => false,
                'is_facetite' => false,
                'is_accutite' => false,
                'is_dyevl' => false,
                'is_hormone_therapy' => false,
                'is_laser_hair_removal' => false,
                'is_laser_tattoo_removal' => false,
                'is_nail_fungus_laser_treatment' => false,
                'is_hormone_replacement_therapy' => false,
                'is_iv_drip_therapy' => false,
                'is_skin_tag_removal' => false,
                'is_alma_duo' => false, 'is_prp_hair_restoration' => false,
                'is_semaglutide' => false,
                'created_at' => now(),
            ],
            [
                'condition_treat_id' => 1,
                'title' => 'Hyperpigmentation',
                'name' => 'Hyperpigmentation',
                'slug' => 'hyperpigmentation',
                'description' => 'Smooth, Firm, and Restore Your Skin’s Youthful Glow',
                'banner_text' => 'Discover Proven Skincare Routines, Ingredients, and Professional Treatments That Help Brighten Discolored Skin',
                'banner_image' => 'backend/images/sun_damage.jpg',
                'is_botox' => false,
                'is_dysport' => false,
                'is_dermal_fillers' => false,
                'is_morpheus' => true,
                'is_opus_plasma' => true,
                'is_tetra_co2' => false,
                'is_clear_lift' => false,
                'is_microneedling' => false,
                'is_chemical_peels' => false,
                'is_custom_facials' => false,
                'is_bodytite' => true,
                'is_facetite' => true,
                'is_accutite' => true,
                'is_dyevl' => false,
                'is_hormone_therapy' => false,
                'is_laser_hair_removal' => false,
                'is_laser_tattoo_removal' => false,
                'is_nail_fungus_laser_treatment' => false,
                'is_hormone_replacement_therapy' => false,
                'is_iv_drip_therapy' => false,
                'is_skin_tag_removal' => false,
                'is_alma_duo' => false, 'is_prp_hair_restoration' => false,
                'is_semaglutide' => false,
                'created_at' => now(),
            ],

            [
                'condition_treat_id' => 1,
                'title' => 'Dull or Dehydrated Skin',
                'name' => 'Dull or Dehydrated Skin',
                'slug' => 'dull-or-dehydrated-skin',
                'description' => 'Smooth, Firm, and Restore Your Skin’s Youthful Glow',
                'banner_text' => 'From Environmental Stress to Skincare Mistakes Uncover the Causes of Dull Skin and How to Bring Back Your Natural Radiance',
                'banner_image' => 'backend/images/sun_damage.jpg',
                'is_botox' => false,
                'is_dysport' => false,
                'is_dermal_fillers' => false,
                'is_morpheus' => false,
                'is_opus_plasma' => false,
                'is_tetra_co2' => false,
                'is_clear_lift' => false,
                'is_microneedling' => false,
                'is_chemical_peels' => true,
                'is_custom_facials' => true,
                'is_bodytite' => false,
                'is_facetite' => false,
                'is_accutite' => false,
                'is_dyevl' => false,
                'is_hormone_therapy' => false,
                'is_laser_hair_removal' => false,
                'is_laser_tattoo_removal' => false,
                'is_nail_fungus_laser_treatment' => false,
                'is_hormone_replacement_therapy' => false,
                'is_iv_drip_therapy' => true,
                'is_skin_tag_removal' => false,
                'is_alma_duo' => false, 'is_prp_hair_restoration' => false,
                'is_semaglutide' => false,
                'created_at' => now(),
            ],
            [
                'condition_treat_id' => 1,
                'title' => 'Redness & Rosacea',
                'name' => 'Redness & Rosacea',
                'slug' => 'redness-and-rosacea',
                'description' => 'Smooth, Firm, and Restore Your Skin’s Youthful Glow',
                'banner_text' => 'From Environmental Stress to Skincare Mistakes Uncover the Causes of Dull Skin and How to Bring Back Your Natural Radiance',
                'banner_image' => 'backend/images/sun_damage.jpg',
                'is_botox' => false,
                'is_dysport' => false,
                'is_dermal_fillers' => false,
                'is_morpheus' => false,
                'is_opus_plasma' => false,
                'is_tetra_co2' => false,
                'is_clear_lift' => true,
                'is_microneedling' => false,
                'is_chemical_peels' => true,
                'is_custom_facials' => false,
                'is_bodytite' => false,
                'is_facetite' => false,
                'is_accutite' => false,
                'is_dyevl' => true,
                'is_hormone_therapy' => false,
                'is_laser_hair_removal' => false,
                'is_laser_tattoo_removal' => false,
                'is_nail_fungus_laser_treatment' => false,
                'is_hormone_replacement_therapy' => false,
                'is_iv_drip_therapy' => false,
                'is_skin_tag_removal' => false,
                'is_alma_duo' => false, 'is_prp_hair_restoration' => false,
                'is_semaglutide' => false,
                'created_at' => now(),
            ],
            [
                'condition_treat_id' => 1,
                'title' => 'Acne',
                'name' => 'Acne',
                'slug' => 'acne',
                'description' => 'Smooth, Firm, and Restore Your Skin’s Youthful Glow',
                'banner_text' => 'From Environmental Stress to Skincare Mistakes Uncover the Causes of Dull Skin and How to Bring Back Your Natural Radiance',
                'banner_image' => 'backend/images/sun_damage.jpg',
                'is_botox' => false,
                'is_dysport' => false,
                'is_dermal_fillers' => false,
                'is_morpheus' => false,
                'is_opus_plasma' => false,
                'is_tetra_co2' => true,
                'is_clear_lift' => false,
                'is_microneedling' => true,
                'is_chemical_peels' => true,
                'is_custom_facials' => true,
                'is_bodytite' => false,
                'is_facetite' => false,
                'is_accutite' => false,
                'is_dyevl' => false,
                'is_hormone_therapy' => false,
                'is_laser_hair_removal' => false,
                'is_laser_tattoo_removal' => false,
                'is_nail_fungus_laser_treatment' => false,
                'is_hormone_replacement_therapy' => false,
                'is_iv_drip_therapy' => false,
                'is_skin_tag_removal' => false,
                'is_alma_duo' => false, 'is_prp_hair_restoration' => false,
                'is_semaglutide' => false,
                'created_at' => now(),
            ],
            [
                'condition_treat_id' => 1,
                'title' => 'Acne Scars',
                'name' => 'Acne Scars',
                'slug' => 'acne-scars',
                'description' => 'Smooth, Firm, and Restore Your Skin’s Youthful Glow',
                'banner_text' => 'From Environmental Stress to Skincare Mistakes Uncover the Causes of Dull Skin and How to Bring Back Your Natural Radiance',
                'banner_image' => 'backend/images/sun_damage.jpg',
                'is_botox' => false,
                'is_dysport' => false,
                'is_dermal_fillers' => false,
                'is_morpheus' => true,
                'is_opus_plasma' => true,
                'is_tetra_co2' => true,
                'is_clear_lift' => false,
                'is_microneedling' => true,
                'is_chemical_peels' => false,
                'is_custom_facials' => false,
                'is_bodytite' => false,
                'is_facetite' => false,
                'is_accutite' => false,
                'is_dyevl' => false,
                'is_hormone_therapy' => false,
                'is_laser_hair_removal' => false,
                'is_laser_tattoo_removal' => false,
                'is_nail_fungus_laser_treatment' => false,
                'is_hormone_replacement_therapy' => false,
                'is_iv_drip_therapy' => false,
                'is_skin_tag_removal' => false,
                'is_alma_duo' => false, 'is_prp_hair_restoration' => false,
                'is_semaglutide' => false,
                'created_at' => now(),
            ],
            [
                'condition_treat_id' => 1,
                'title' => 'Scars',
                'name' => 'Scars',
                'slug' => 'scars',
                'description' => 'Smooth, Firm, and Restore Your Skin’s Youthful Glow',
                'banner_text' => 'A Complete Guide to Scar Treatment Including Professional Procedures, Home Remedies, and Long-Term Care Tips',
                'banner_image' => 'backend/images/sun_damage.jpg',
                'is_botox' => false,
                'is_dysport' => false,
                'is_dermal_fillers' => false,
                'is_morpheus' => true,
                'is_opus_plasma' => true,
                'is_tetra_co2' => true,
                'is_clear_lift' => false,
                'is_microneedling' => true,
                'is_chemical_peels' => false,
                'is_custom_facials' => false,
                'is_bodytite' => false,
                'is_facetite' => false,
                'is_accutite' => false,
                'is_dyevl' => false,
                'is_hormone_therapy' => false,
                'is_laser_hair_removal' => false,
                'is_laser_tattoo_removal' => false,
                'is_nail_fungus_laser_treatment' => false,
                'is_hormone_replacement_therapy' => false,
                'is_iv_drip_therapy' => false,
                'is_skin_tag_removal' => false,
                'is_alma_duo' => false, 'is_prp_hair_restoration' => false,
                'is_semaglutide' => false,
                'created_at' => now(),
            ],
            [
                'condition_treat_id' => 1,
                'title' => 'Stretch Marks',
                'name' => 'Stretch Marks',
                'slug' => 'stretch-marks',
                'description' => 'Smooth, Firm, and Restore Your Skin’s Youthful Glow',
                'banner_text' => 'A Complete Guide to Scar Treatment Including Professional Procedures, Home Remedies, and Long-Term Care Tips',
                'banner_image' => 'backend/images/sun_damage.jpg',
                'is_botox' => false,
                'is_dysport' => false,
                'is_dermal_fillers' => false,
                'is_morpheus' => true,
                'is_opus_plasma' => true,
                'is_tetra_co2' => false,
                'is_clear_lift' => false,
                'is_microneedling' => true,
                'is_chemical_peels' => false,
                'is_custom_facials' => false,
                'is_bodytite' => false,
                'is_facetite' => false,
                'is_accutite' => false,
                'is_dyevl' => false,
                'is_hormone_therapy' => false,
                'is_laser_hair_removal' => false,
                'is_laser_tattoo_removal' => false,
                'is_nail_fungus_laser_treatment' => false,
                'is_hormone_replacement_therapy' => false,
                'is_iv_drip_therapy' => false,
                'is_skin_tag_removal' => false,
                'is_alma_duo' => false, 'is_prp_hair_restoration' => false,
                'is_semaglutide' => false,
                'created_at' => now(),
            ],
            [
                'condition_treat_id' => 1,
                'title' => 'Skin Tag Removal',
                'name' => 'Skin Tag Removal',
                'slug' => 'skin-tag-removal',
                'description' => 'Smooth, Firm, and Restore Your Skin’s Youthful Glow',
                'banner_text' => 'Everything You Need to Know About Safe and Effective Skin Tag Removal Options From In-Clinic Treatments to At-Home Solutions',
                'banner_image' => 'backend/images/sun_damage.jpg',
                'is_botox' => false,
                'is_dysport' => false,
                'is_dermal_fillers' => false,
                'is_morpheus' => false,
                'is_opus_plasma' => false,
                'is_tetra_co2' => false,
                'is_clear_lift' => false,
                'is_microneedling' => false,
                'is_chemical_peels' => false,
                'is_custom_facials' => false,
                'is_bodytite' => false,
                'is_facetite' => false,
                'is_accutite' => false,
                'is_dyevl' => false,
                'is_hormone_therapy' => false,
                'is_laser_hair_removal' => false,
                'is_laser_tattoo_removal' => false,
                'is_nail_fungus_laser_treatment' => false,
                'is_hormone_replacement_therapy' => false,
                'is_iv_drip_therapy' => false,
                'is_skin_tag_removal' => true,
                'is_alma_duo' => false, 'is_prp_hair_restoration' => false,
                'is_semaglutide' => false,
                'created_at' => now(),
            ],
            [
                'condition_treat_id' => 2,
                'title' => 'Stubborn Body Fat',
                'name' => 'Stubborn Body Fat',
                'slug' => 'stubborn-body-fat',
                'description' => 'Smooth, Firm, and Restore Your Skin’s Youthful Glow',
                'banner_text' => 'Everything You Need to Know About Safe and Effective Skin Tag Removal Options From In-Clinic Treatments to At-Home Solutions',
                'banner_image' => 'backend/images/sun_damage.jpg',
                'is_botox' => false,
                'is_dysport' => false,
                'is_dermal_fillers' => false,
                'is_morpheus' => true,
                'is_opus_plasma' => false,
                'is_tetra_co2' => false,
                'is_clear_lift' => false,
                'is_microneedling' => false,
                'is_chemical_peels' => false,
                'is_custom_facials' => false,
                'is_bodytite' => true,
                'is_facetite' => false,
                'is_accutite' => false,
                'is_dyevl' => false,
                'is_hormone_therapy' => false,
                'is_laser_hair_removal' => false,
                'is_laser_tattoo_removal' => false,
                'is_nail_fungus_laser_treatment' => false,
                'is_hormone_replacement_therapy' => false,
                'is_iv_drip_therapy' => false,
                'is_skin_tag_removal' => false,
                'is_alma_duo' => false, 'is_prp_hair_restoration' => false,
                'is_semaglutide' => false,
                'created_at' => now(),
            ],
            [
                'condition_treat_id' => 2,
                'title' => 'Loose Skin on Arms, Abdomen, Thighs',
                'name' => 'Loose Skin on Arms, Abdomen, Thighs',
                'slug' => 'loose-skin-on-arms-abdomen-thighs',
                'description' => 'Smooth, Firm, and Restore Your Skin’s Youthful Glow',
                'banner_text' => 'Everything You Need to Know About Safe and Effective Skin Tag Removal Options From In-Clinic Treatments to At-Home Solutions',
                'banner_image' => 'backend/images/sun_damage.jpg',
                'is_botox' => false,
                'is_dysport' => false,
                'is_dermal_fillers' => false,
                'is_morpheus' => true,
                'is_opus_plasma' => false,
                'is_tetra_co2' => false,
                'is_clear_lift' => false,
                'is_microneedling' => false,
                'is_chemical_peels' => false,
                'is_custom_facials' => false,
                'is_bodytite' => true,
                'is_facetite' => false,
                'is_accutite' => false,
                'is_dyevl' => false,
                'is_hormone_therapy' => false,
                'is_laser_hair_removal' => false,
                'is_laser_tattoo_removal' => false,
                'is_nail_fungus_laser_treatment' => false,
                'is_hormone_replacement_therapy' => false,
                'is_iv_drip_therapy' => false,
                'is_skin_tag_removal' => false,
                'is_alma_duo' => false, 'is_prp_hair_restoration' => false,
                'is_semaglutide' => false,
                'created_at' => now(),
            ],
            [
                'condition_treat_id' => 2,
                'title' => 'Jowls or Sagging Jawline',
                'name' => 'Jowls or Sagging Jawline',
                'slug' => 'jowls-or-sagging-jawline',
                'description' => 'Smooth, Firm, and Restore Your Skin’s Youthful Glow',
                'banner_text' => 'Everything You Need to Know About Safe and Effective Skin Tag Removal Options From In-Clinic Treatments to At-Home Solutions',
                'banner_image' => 'backend/images/sun_damage.jpg',
                'is_botox' => false,
                'is_dysport' => false,
                'is_dermal_fillers' => false,
                'is_morpheus' => true,
                'is_opus_plasma' => false,
                'is_tetra_co2' => false,
                'is_clear_lift' => false,
                'is_microneedling' => false,
                'is_chemical_peels' => false,
                'is_custom_facials' => false,
                'is_bodytite' => false,
                'is_facetite' => true,
                'is_accutite' => false,
                'is_dyevl' => false,
                'is_hormone_therapy' => false,
                'is_laser_hair_removal' => false,
                'is_laser_tattoo_removal' => false,
                'is_nail_fungus_laser_treatment' => false,
                'is_hormone_replacement_therapy' => false,
                'is_iv_drip_therapy' => false,
                'is_skin_tag_removal' => false,
                'is_alma_duo' => false, 'is_prp_hair_restoration' => false,
                'is_semaglutide' => false,
                'created_at' => now(),
            ],
            [
                'condition_treat_id' => 2,
                'title' => 'Undefined Facial Contours',
                'name' => 'Undefined Facial Contours',
                'slug' => 'undefined-facial-contours',
                'description' => 'Smooth, Firm, and Restore Your Skin’s Youthful Glow',
                'banner_text' => 'Everything You Need to Know About Safe and Effective Skin Tag Removal Options From In-Clinic Treatments to At-Home Solutions',
                'banner_image' => 'backend/images/sun_damage.jpg',
                'is_botox' => false,
                'is_dysport' => false,
                'is_dermal_fillers' => true,
                'is_morpheus' => true,
                'is_opus_plasma' => false,
                'is_tetra_co2' => false,
                'is_clear_lift' => false,
                'is_microneedling' => false,
                'is_chemical_peels' => false,
                'is_custom_facials' => false,
                'is_bodytite' => false,
                'is_facetite' => true,
                'is_accutite' => false,
                'is_dyevl' => false,
                'is_hormone_therapy' => false,
                'is_laser_hair_removal' => false,
                'is_laser_tattoo_removal' => false,
                'is_nail_fungus_laser_treatment' => false,
                'is_hormone_replacement_therapy' => false,
                'is_iv_drip_therapy' => false,
                'is_skin_tag_removal' => false,
                'is_alma_duo' => false, 'is_prp_hair_restoration' => false,
                'is_semaglutide' => false,
                'created_at' => now(),
            ],
            [
                'condition_treat_id' => 4,
                'title' => 'Vascular Lesions',
                'name' => 'Vascular Lesions',
                'slug' => 'vascular-lesions',
                'description' => 'Smooth, Firm, and Restore Your Skin’s Youthful Glow',
                'banner_text' => 'Everything You Need to Know About Safe and Effective Skin Tag Removal Options From In-Clinic Treatments to At-Home Solutions',
                'banner_image' => 'backend/images/sun_damage.jpg',
                'is_botox' => false,
                'is_dysport' => false,
                'is_dermal_fillers' => false,
                'is_morpheus' => false,
                'is_opus_plasma' => false,
                'is_tetra_co2' => false,
                'is_clear_lift' => true,
                'is_microneedling' => false,
                'is_chemical_peels' => false,
                'is_custom_facials' => false,
                'is_bodytite' => false,
                'is_facetite' => false,
                'is_accutite' => false,
                'is_dyevl' => true,
                'is_hormone_therapy' => false,
                'is_laser_hair_removal' => false,
                'is_laser_tattoo_removal' => false,
                'is_nail_fungus_laser_treatment' => false,
                'is_hormone_replacement_therapy' => false,
                'is_iv_drip_therapy' => false,
                'is_skin_tag_removal' => false,
                'is_alma_duo' => false, 'is_prp_hair_restoration' => false,
                'is_semaglutide' => false,
                'created_at' => now(),
            ],
            [
                'condition_treat_id' => 4,
                'title' => 'Brown Spots & Age Spots',
                'name' => 'Brown Spots & Age Spots',
                'slug' => 'brown-spots-age-spots',
                'description' => 'Smooth, Firm, and Restore Your Skin’s Youthful Glow',
                'banner_text' => 'Everything You Need to Know About Safe and Effective Skin Tag Removal Options From In-Clinic Treatments to At-Home Solutions',
                'banner_image' => 'backend/images/sun_damage.jpg',
                'is_botox' => false,
                'is_dysport' => false,
                'is_dermal_fillers' => false,
                'is_morpheus' => false,
                'is_opus_plasma' => false,
                'is_tetra_co2' => true,
                'is_clear_lift' => true,
                'is_microneedling' => false,
                'is_chemical_peels' => false,
                'is_custom_facials' => false,
                'is_bodytite' => false,
                'is_facetite' => false,
                'is_accutite' => false,
                'is_dyevl' => true,
                'is_hormone_therapy' => false,
                'is_laser_hair_removal' => false,
                'is_laser_tattoo_removal' => false,
                'is_nail_fungus_laser_treatment' => false,
                'is_hormone_replacement_therapy' => false,
                'is_iv_drip_therapy' => false,
                'is_skin_tag_removal' => false,
                'is_alma_duo' => false, 'is_prp_hair_restoration' => false,
                'is_semaglutide' => false,
                'created_at' => now(),
            ],
            [
                'condition_treat_id' => 4,
                'title' => 'Uneven Skin Tone',
                'name' => 'Uneven Skin Tone',
                'slug' => 'uneven-skin-tone',
                'description' => 'Smooth, Firm, and Restore Your Skin’s Youthful Glow',
                'banner_text' => 'Everything You Need to Know About Safe and Effective Skin Tag Removal Options From In-Clinic Treatments to At-Home Solutions',
                'banner_image' => 'backend/images/sun_damage.jpg',
                'is_botox' => false,
                'is_dysport' => false,
                'is_dermal_fillers' => false,
                'is_morpheus' => false,
                'is_opus_plasma' => true,
                'is_tetra_co2' => false,
                'is_clear_lift' => true,
                'is_microneedling' => true,
                'is_chemical_peels' => true,
                'is_custom_facials' => false,
                'is_bodytite' => false,
                'is_facetite' => false,
                'is_accutite' => false,
                'is_dyevl' => false,
                'is_hormone_therapy' => false,
                'is_laser_hair_removal' => false,
                'is_laser_tattoo_removal' => false,
                'is_nail_fungus_laser_treatment' => false,
                'is_hormone_replacement_therapy' => false,
                'is_iv_drip_therapy' => false,
                'is_skin_tag_removal' => false,
                'is_semaglutide' => false,
                'is_alma_duo' => false, 'is_prp_hair_restoration' => false,
                'created_at' => now(),
            ],
            [
                'condition_treat_id' => 4,
                'title' => 'Spider Veins',
                'name' => 'Spider Veins',
                'slug' => 'spider-veins',
                'description' => 'Smooth, Firm, and Restore Your Skin’s Youthful Glow',
                'banner_text' => 'Everything You Need to Know About Safe and Effective Skin Tag Removal Options From In-Clinic Treatments to At-Home Solutions',
                'banner_image' => 'backend/images/sun_damage.jpg',
                'is_botox' => false,
                'is_dysport' => false,
                'is_dermal_fillers' => false,
                'is_morpheus' => false,
                'is_opus_plasma' => false,
                'is_tetra_co2' => false,
                'is_clear_lift' => false,
                'is_microneedling' => false,
                'is_chemical_peels' => false,
                'is_custom_facials' => false,
                'is_bodytite' => false,
                'is_facetite' => false,
                'is_accutite' => false,
                'is_dyevl' => true,
                'is_hormone_therapy' => false,
                'is_laser_hair_removal' => false,
                'is_laser_tattoo_removal' => false,
                'is_nail_fungus_laser_treatment' => false,
                'is_hormone_replacement_therapy' => false,
                'is_iv_drip_therapy' => false,
                'is_skin_tag_removal' => false,
                'is_semaglutide' => false,
                'is_alma_duo' => false, 'is_prp_hair_restoration' => false,
                'created_at' => now(),
            ],
            [
                'condition_treat_id' => 4,
                'title' => 'Broken Capillaries',
                'name' => 'Broken Capillaries',
                'slug' => 'broken-capillaries',
                'description' => 'Smooth, Firm, and Restore Your Skin’s Youthful Glow',
                'banner_text' => 'Everything You Need to Know About Safe and Effective Skin Tag Removal Options From In-Clinic Treatments to At-Home Solutions',
                'banner_image' => 'backend/images/sun_damage.jpg',
                'is_botox' => false,
                'is_dysport' => false,
                'is_dermal_fillers' => false,
                'is_morpheus' => false,
                'is_opus_plasma' => false,
                'is_tetra_co2' => false,
                'is_clear_lift' => false,
                'is_microneedling' => false,
                'is_chemical_peels' => false,
                'is_custom_facials' => false,
                'is_bodytite' => false,
                'is_facetite' => false,
                'is_accutite' => false,
                'is_dyevl' => true,
                'is_hormone_therapy' => false,
                'is_laser_hair_removal' => false,
                'is_laser_tattoo_removal' => false,
                'is_nail_fungus_laser_treatment' => false,
                'is_hormone_replacement_therapy' => false,
                'is_iv_drip_therapy' => false,
                'is_skin_tag_removal' => false,
                'is_semaglutide' => false,
                'is_alma_duo' => false, 'is_prp_hair_restoration' => false,
                'created_at' => now(),
            ],
            [
                'condition_treat_id' => 5,
                'title' => 'Skin Tags',
                'name' => 'Skin Tags',
                'slug' => 'skin-tags',
                'description' => 'Smooth, Firm, and Restore Your Skin’s Youthful Glow',
                'banner_text' => 'Everything You Need to Know About Safe and Effective Skin Tag Removal Options From In-Clinic Treatments to At-Home Solutions',
                'banner_image' => 'backend/images/sun_damage.jpg',
                'is_botox' => false,
                'is_dysport' => false,
                'is_dermal_fillers' => false,
                'is_morpheus' => false,
                'is_opus_plasma' => false,
                'is_tetra_co2' => false,
                'is_clear_lift' => false,
                'is_microneedling' => false,
                'is_chemical_peels' => false,
                'is_custom_facials' => false,
                'is_bodytite' => false,
                'is_facetite' => false,
                'is_accutite' => false,
                'is_dyevl' => false,
                'is_hormone_therapy' => false,
                'is_laser_hair_removal' => false,
                'is_laser_tattoo_removal' => false,
                'is_nail_fungus_laser_treatment' => false,
                'is_hormone_replacement_therapy' => false,
                'is_iv_drip_therapy' => false,
                'is_skin_tag_removal' => true,
                'is_alma_duo' => false, 'is_prp_hair_restoration' => false,
                'is_semaglutide' => false,
                'created_at' => now(),
            ],
            [
                'condition_treat_id' => 5,
                'title' => 'Benign Lesions',
                'name' => 'Benign Lesions',
                'slug' => 'benign-lesions',
                'description' => 'Smooth, Firm, and Restore Your Skin’s Youthful Glow',
                'banner_text' => 'Everything You Need to Know About Safe and Effective Skin Tag Removal Options From In-Clinic Treatments to At-Home Solutions',
                'banner_image' => 'backend/images/sun_damage.jpg',
                'is_botox' => false,
                'is_dysport' => false,
                'is_dermal_fillers' => false,
                'is_morpheus' => false,
                'is_opus_plasma' => false,
                'is_tetra_co2' => false,
                'is_clear_lift' => false,
                'is_microneedling' => false,
                'is_chemical_peels' => false,
                'is_custom_facials' => false,
                'is_bodytite' => false,
                'is_facetite' => false,
                'is_accutite' => false,
                'is_dyevl' => false,
                'is_hormone_therapy' => false,
                'is_laser_hair_removal' => false,
                'is_laser_tattoo_removal' => false,
                'is_nail_fungus_laser_treatment' => false,
                'is_hormone_replacement_therapy' => false,
                'is_iv_drip_therapy' => false,
                'is_skin_tag_removal' => true,
                'is_alma_duo' => false, 'is_prp_hair_restoration' => false,
                'is_semaglutide' => false,
                'created_at' => now(),
            ],
            [
                'condition_treat_id' => 5,
                'title' => 'Sebaceous Hyperplasia',
                'name' => 'Sebaceous Hyperplasia',
                'slug' => 'sebaceous-hyperplasia',
                'description' => 'Smooth, Firm, and Restore Your Skin’s Youthful Glow',
                'banner_text' => 'Everything You Need to Know About Safe and Effective Skin Tag Removal Options From In-Clinic Treatments to At-Home Solutions',
                'banner_image' => 'backend/images/sun_damage.jpg',
                'is_botox' => false,
                'is_dysport' => false,
                'is_dermal_fillers' => false,
                'is_morpheus' => false,
                'is_opus_plasma' => true,
                'is_tetra_co2' => true,
                'is_clear_lift' => false,
                'is_microneedling' => false,
                'is_chemical_peels' => false,
                'is_custom_facials' => false,
                'is_bodytite' => false,
                'is_facetite' => false,
                'is_accutite' => false,
                'is_dyevl' => false,
                'is_hormone_therapy' => false,
                'is_laser_hair_removal' => false,
                'is_laser_tattoo_removal' => false,
                'is_nail_fungus_laser_treatment' => false,
                'is_hormone_replacement_therapy' => false,
                'is_iv_drip_therapy' => false,
                'is_skin_tag_removal' => false,
                'is_alma_duo' => false, 'is_prp_hair_restoration' => false,
                'is_semaglutide' => false,
                'created_at' => now(),
            ],
            [
                'condition_treat_id' => 7,
                'title' => 'Unwanted Hair',
                'name' => 'Unwanted Hair',
                'slug' => 'unwanted-hair',
                'description' => 'Smooth, Firm, and Restore Your Skin’s Youthful Glow',
                'banner_text' => 'Everything You Need to Know About Safe and Effective Skin Tag Removal Options From In-Clinic Treatments to At-Home Solutions',
                'banner_image' => 'backend/images/sun_damage.jpg',
                'is_botox' => false,
                'is_dysport' => false,
                'is_dermal_fillers' => false,
                'is_morpheus' => false,
                'is_opus_plasma' => false,
                'is_tetra_co2' => false,
                'is_clear_lift' => false,
                'is_microneedling' => false,
                'is_chemical_peels' => false,
                'is_custom_facials' => false,
                'is_bodytite' => false,
                'is_facetite' => false,
                'is_accutite' => false,
                'is_dyevl' => false,
                'is_hormone_therapy' => false,
                'is_laser_hair_removal' => true,
                'is_laser_tattoo_removal' => false,
                'is_nail_fungus_laser_treatment' => false,
                'is_hormone_replacement_therapy' => false,
                'is_iv_drip_therapy' => false,
                'is_skin_tag_removal' => false,
                'is_alma_duo' => false, 'is_prp_hair_restoration' => false,
                'is_semaglutide' => false,
                'created_at' => now(),
            ],
            [
                'condition_treat_id' => 7,
                'title' => 'Tattoo Removal',
                'name' => 'Tattoo Removal',
                'slug' => 'tattoo-removal',
                'description' => 'Smooth, Firm, and Restore Your Skin’s Youthful Glow',
                'banner_text' => 'Everything You Need to Know About Safe and Effective Skin Tag Removal Options From In-Clinic Treatments to At-Home Solutions',
                'banner_image' => 'backend/images/sun_damage.jpg',
                'is_botox' => false,
                'is_dysport' => false,
                'is_dermal_fillers' => false,
                'is_morpheus' => false,
                'is_opus_plasma' => false,
                'is_tetra_co2' => false,
                'is_clear_lift' => false,
                'is_microneedling' => false,
                'is_chemical_peels' => false,
                'is_custom_facials' => false,
                'is_bodytite' => false,
                'is_facetite' => false,
                'is_accutite' => false,
                'is_dyevl' => false,
                'is_hormone_therapy' => false,
                'is_laser_hair_removal' => false,
                'is_laser_tattoo_removal' => true,
                'is_nail_fungus_laser_treatment' => false,
                'is_hormone_replacement_therapy' => false,
                'is_iv_drip_therapy' => false,
                'is_skin_tag_removal' => false,
                'is_alma_duo' => false, 'is_prp_hair_restoration' => false,
                'is_semaglutide' => false,
                'created_at' => now(),
            ],
            [
                'condition_treat_id' => 7,
                'title' => 'Nail Fungus',
                'name' => 'Nail Fungus',
                'slug' => 'nail-fungus',
                'description' => 'Smooth, Firm, and Restore Your Skin’s Youthful Glow',
                'banner_text' => 'Everything You Need to Know About Safe and Effective Skin Tag Removal Options From In-Clinic Treatments to At-Home Solutions',
                'banner_image' => 'backend/images/sun_damage.jpg',
                'is_botox' => false,
                'is_dysport' => false,
                'is_dermal_fillers' => false,
                'is_morpheus' => false,
                'is_opus_plasma' => false,
                'is_tetra_co2' => false,
                'is_clear_lift' => false,
                'is_microneedling' => false,
                'is_chemical_peels' => false,
                'is_custom_facials' => false,
                'is_bodytite' => false,
                'is_facetite' => false,
                'is_accutite' => false,
                'is_dyevl' => false,
                'is_hormone_therapy' => false,
                'is_laser_hair_removal' => false,
                'is_laser_tattoo_removal' => false,
                'is_nail_fungus_laser_treatment' => true,
                'is_hormone_replacement_therapy' => false,
                'is_iv_drip_therapy' => false,
                'is_skin_tag_removal' => false,
                'is_alma_duo' => false, 'is_prp_hair_restoration' => false,
                'is_semaglutide' => false,
                'created_at' => now(),
            ],
            [
                'condition_treat_id' => 6,
                'title' => 'Low Energy & Fatigue',
                'name' => 'Low Energy & Fatigue',
                'slug' => 'low-energy-fatigue',
                'description' => 'Smooth, Firm, and Restore Your Skin’s Youthful Glow',
                'banner_text' => 'Everything You Need to Know About Safe and Effective Skin Tag Removal Options From In-Clinic Treatments to At-Home Solutions',
                'banner_image' => 'backend/images/sun_damage.jpg',
                'is_botox' => false,
                'is_dysport' => false,
                'is_dermal_fillers' => false,
                'is_morpheus' => false,
                'is_opus_plasma' => false,
                'is_tetra_co2' => false,
                'is_clear_lift' => false,
                'is_microneedling' => false,
                'is_chemical_peels' => false,
                'is_custom_facials' => false,
                'is_bodytite' => false,
                'is_facetite' => false,
                'is_accutite' => false,
                'is_dyevl' => false,
                'is_hormone_therapy' => true,
                'is_laser_hair_removal' => false,
                'is_laser_tattoo_removal' => false,
                'is_nail_fungus_laser_treatment' => false,
                'is_hormone_replacement_therapy' => false,
                'is_iv_drip_therapy' => true,
                'is_skin_tag_removal' => false,
                'is_alma_duo' => false, 'is_prp_hair_restoration' => false,
                'is_semaglutide' => false,
                'created_at' => now(),
            ],
            [
                'condition_treat_id' => 6,
                'title' => 'Menopausal Symptoms',
                'name' => 'Menopausal Symptoms',
                'slug' => 'menopausal-symptoms',
                'description' => 'Smooth, Firm, and Restore Your Skin’s Youthful Glow',
                'banner_text' => 'Everything You Need to Know About Safe and Effective Skin Tag Removal Options From In-Clinic Treatments to At-Home Solutions',
                'banner_image' => 'backend/images/sun_damage.jpg',
                'is_botox' => false,
                'is_dysport' => false,
                'is_dermal_fillers' => false,
                'is_morpheus' => false,
                'is_opus_plasma' => false,
                'is_tetra_co2' => false,
                'is_clear_lift' => false,
                'is_microneedling' => false,
                'is_chemical_peels' => false,
                'is_custom_facials' => false,
                'is_bodytite' => false,
                'is_facetite' => false,
                'is_accutite' => false,
                'is_dyevl' => false,
                'is_hormone_therapy' => false,
                'is_laser_hair_removal' => false,
                'is_laser_tattoo_removal' => false,
                'is_nail_fungus_laser_treatment' => false,
                'is_hormone_replacement_therapy' => true,
                'is_iv_drip_therapy' => false,
                'is_skin_tag_removal' => false,
                'is_alma_duo' => false, 'is_prp_hair_restoration' => false,
                'is_semaglutide' => false,
                'created_at' => now(),
            ],
            [
                'condition_treat_id' => 6,
                'title' => 'Hormonal Imbalance',
                'name' => 'Hormonal Imbalance',
                'slug' => 'hormonal-imbalance',
                'description' => 'Smooth, Firm, and Restore Your Skin’s Youthful Glow',
                'banner_text' => 'Everything You Need to Know About Safe and Effective Skin Tag Removal Options From In-Clinic Treatments to At-Home Solutions',
                'banner_image' => 'backend/images/sun_damage.jpg',
                'is_botox' => false,
                'is_dysport' => false,
                'is_dermal_fillers' => false,
                'is_morpheus' => false,
                'is_opus_plasma' => false,
                'is_tetra_co2' => false,
                'is_clear_lift' => false,
                'is_microneedling' => false,
                'is_chemical_peels' => false,
                'is_custom_facials' => false,
                'is_bodytite' => false,
                'is_facetite' => false,
                'is_accutite' => false,
                'is_dyevl' => false,
                'is_hormone_therapy' => false,
                'is_laser_hair_removal' => false,
                'is_laser_tattoo_removal' => false,
                'is_nail_fungus_laser_treatment' => false,
                'is_hormone_replacement_therapy' => true,
                'is_iv_drip_therapy' => false,
                'is_skin_tag_removal' => false,
                'is_alma_duo' => false, 'is_prp_hair_restoration' => false,
                'is_semaglutide' => false,
                'created_at' => now(),
            ],
            [
                'condition_treat_id' => 6,
                'title' => 'Low Libido',
                'name' => 'Low Libido',
                'slug' => 'low-libido',
                'description' => 'Smooth, Firm, and Restore Your Skin’s Youthful Glow',
                'banner_text' => 'Everything You Need to Know About Safe and Effective Skin Tag Removal Options From In-Clinic Treatments to At-Home Solutions',
                'banner_image' => 'backend/images/sun_damage.jpg',
                'is_botox' => false,
                'is_dysport' => false,
                'is_dermal_fillers' => false,
                'is_morpheus' => false,
                'is_opus_plasma' => false,
                'is_tetra_co2' => false,
                'is_clear_lift' => false,
                'is_microneedling' => false,
                'is_chemical_peels' => false,
                'is_custom_facials' => false,
                'is_bodytite' => false,
                'is_facetite' => false,
                'is_accutite' => false,
                'is_dyevl' => false,
                'is_hormone_therapy' => true,
                'is_laser_hair_removal' => false,
                'is_laser_tattoo_removal' => false,
                'is_nail_fungus_laser_treatment' => false,
                'is_hormone_replacement_therapy' => false,
                'is_iv_drip_therapy' => false,
                'is_skin_tag_removal' => false,
                 'is_alma_duo' => true,
                 'is_prp_hair_restoration' => false,
                'is_semaglutide' => false,
                'created_at' => now(),
            ],
            [
                'condition_treat_id' => 6,
                'title' => 'Erectile Dysfunction',
                'name' => 'Erectile Dysfunction',
                'slug' => 'erectile-dysfunction',
                'description' => 'Smooth, Firm, and Restore Your Skin’s Youthful Glow',
                'banner_text' => 'Everything You Need to Know About Safe and Effective Skin Tag Removal Options From In-Clinic Treatments to At-Home Solutions',
                'banner_image' => 'backend/images/sun_damage.jpg',
                'is_botox' => false,
                'is_dysport' => false,
                'is_dermal_fillers' => false,
                'is_morpheus' => false,
                'is_opus_plasma' => false,
                'is_tetra_co2' => false,
                'is_clear_lift' => false,
                'is_microneedling' => false,
                'is_chemical_peels' => false,
                'is_custom_facials' => false,
                'is_bodytite' => false,
                'is_facetite' => false,
                'is_accutite' => false,
                'is_dyevl' => false,
                'is_hormone_therapy' => false,
                'is_laser_hair_removal' => false,
                'is_laser_tattoo_removal' => false,
                'is_nail_fungus_laser_treatment' => false,
                'is_hormone_replacement_therapy' => false,
                'is_iv_drip_therapy' => false,
                'is_skin_tag_removal' => false,
                 'is_alma_duo' => true,'is_prp_hair_restoration' => false,
                'is_semaglutide' => false,
                'created_at' => now(),
            ],
            [
                'condition_treat_id' => 6,
                'title' => 'Vaginal Laxity',
                'name' => 'Vaginal Laxity',
                'slug' => 'vaginal-laxity',
                'description' => 'Smooth, Firm, and Restore Your Skin’s Youthful Glow',
                'banner_text' => 'Everything You Need to Know About Safe and Effective Skin Tag Removal Options From In-Clinic Treatments to At-Home Solutions',
                'banner_image' => 'backend/images/sun_damage.jpg',
                'is_botox' => false,
                'is_dysport' => false,
                'is_dermal_fillers' => false,
                'is_morpheus' => false,
                'is_opus_plasma' => false,
                'is_tetra_co2' => false,
                'is_clear_lift' => false,
                'is_microneedling' => false,
                'is_chemical_peels' => false,
                'is_custom_facials' => false,
                'is_bodytite' => false,
                'is_facetite' => false,
                'is_accutite' => false,
                'is_dyevl' => false,
                'is_hormone_therapy' => false,
                'is_laser_hair_removal' => false,
                'is_laser_tattoo_removal' => false,
                'is_nail_fungus_laser_treatment' => false,
                'is_hormone_replacement_therapy' => false,
                'is_iv_drip_therapy' => false,
                'is_skin_tag_removal' => false,
                 'is_alma_duo' => true,'is_prp_hair_restoration' => false,
                'is_semaglutide' => false,
                'created_at' => now(),
            ],
            [
                'condition_treat_id' => 6,
                'title' => 'Weight Gain',
                'name' => 'Weight Gain',
                'slug' => 'weight-gain',
                'description' => 'Smooth, Firm, and Restore Your Skin’s Youthful Glow',
                'banner_text' => 'Everything You Need to Know About Safe and Effective Skin Tag Removal Options From In-Clinic Treatments to At-Home Solutions',
                'banner_image' => 'backend/images/sun_damage.jpg',
                'is_botox' => false,
                'is_dysport' => false,
                'is_dermal_fillers' => false,
                'is_morpheus' => false,
                'is_opus_plasma' => false,
                'is_tetra_co2' => false,
                'is_clear_lift' => false,
                'is_microneedling' => false,
                'is_chemical_peels' => false,
                'is_custom_facials' => false,
                'is_bodytite' => false,
                'is_facetite' => false,
                'is_accutite' => false,
                'is_dyevl' => false,
                'is_hormone_therapy' => false,
                'is_laser_hair_removal' => false,
                'is_laser_tattoo_removal' => false,
                'is_nail_fungus_laser_treatment' => false,
                'is_hormone_replacement_therapy' => false,
                'is_iv_drip_therapy' => false,
                'is_skin_tag_removal' => false,
                'is_alma_duo' => false, 'is_prp_hair_restoration' => false,
                'is_semaglutide' => true,
                'created_at' => now(),
            ],
            [
                'condition_treat_id' => 6,
                'title' => ' Slow Metabolism',
                'name' => ' Slow Metabolism',
                'slug' => 'slow-metabolism',
                'description' => 'Smooth, Firm, and Restore Your Skin’s Youthful Glow',
                'banner_text' => 'Everything You Need to Know About Safe and Effective Skin Tag Removal Options From In-Clinic Treatments to At-Home Solutions',
                'banner_image' => 'backend/images/sun_damage.jpg',
                'is_botox' => false,
                'is_dysport' => false,
                'is_dermal_fillers' => false,
                'is_morpheus' => false,
                'is_opus_plasma' => false,
                'is_tetra_co2' => false,
                'is_clear_lift' => false,
                'is_microneedling' => false,
                'is_chemical_peels' => false,
                'is_custom_facials' => false,
                'is_bodytite' => false,
                'is_facetite' => false,
                'is_accutite' => false,
                'is_dyevl' => false,
                'is_hormone_therapy' => true,
                'is_laser_hair_removal' => false,
                'is_laser_tattoo_removal' => false,
                'is_nail_fungus_laser_treatment' => false,
                'is_hormone_replacement_therapy' => false,
                'is_iv_drip_therapy' => false,
                'is_skin_tag_removal' => false,
                'is_alma_duo' => false, 'is_prp_hair_restoration' => false,
                'is_semaglutide' => true,
                'created_at' => now(),
            ],

            [
                'condition_treat_id' => 3,
                'title' => 'Thinning Hair',
                'name' => 'Thinning Hair',
                'slug' => 'thinning-hair',
                'description' => 'Smooth, Firm, and Restore Your Skin’s Youthful Glow',
                'banner_text' => 'Everything You Need to Know About Safe and Effective Skin Tag Removal Options From In-Clinic Treatments to At-Home Solutions',
                'banner_image' => 'backend/images/sun_damage.jpg',
                'is_botox' => false,
                'is_dysport' => false,
                'is_dermal_fillers' => false,
                'is_morpheus' => false,
                'is_opus_plasma' => false,
                'is_tetra_co2' => false,
                'is_clear_lift' => false,
                'is_microneedling' => false,
                'is_chemical_peels' => false,
                'is_custom_facials' => false,
                'is_bodytite' => false,
                'is_facetite' => false,
                'is_accutite' => false,
                'is_dyevl' => false,
                'is_hormone_therapy' => false,
                'is_laser_hair_removal' => false,
                'is_laser_tattoo_removal' => false,
                'is_nail_fungus_laser_treatment' => false,
                'is_hormone_replacement_therapy' => false,
                'is_iv_drip_therapy' => false,
                'is_skin_tag_removal' => false,
                'is_alma_duo' => false, 'is_prp_hair_restoration' => true,
                'is_semaglutide' => false,
                'created_at' => now(),
            ],
            [
                'condition_treat_id' => 3,
                'title' => 'Early Hair Loss',
                'name' => 'Early Hair Loss',
                'slug' => 'early-hair-loss',
                'description' => 'Smooth, Firm, and Restore Your Skin’s Youthful Glow',
                'banner_text' => 'Everything You Need to Know About Safe and Effective Skin Tag Removal Options From In-Clinic Treatments to At-Home Solutions',
                'banner_image' => 'backend/images/sun_damage.jpg',
                'is_botox' => false,
                'is_dysport' => false,
                'is_dermal_fillers' => false,
                'is_morpheus' => false,
                'is_opus_plasma' => false,
                'is_tetra_co2' => false,
                'is_clear_lift' => false,
                'is_microneedling' => false,
                'is_chemical_peels' => false,
                'is_custom_facials' => false,
                'is_bodytite' => false,
                'is_facetite' => false,
                'is_accutite' => false,
                'is_dyevl' => false,
                'is_hormone_therapy' => false,
                'is_laser_hair_removal' => false,
                'is_laser_tattoo_removal' => false,
                'is_nail_fungus_laser_treatment' => false,
                'is_hormone_replacement_therapy' => false,
                'is_iv_drip_therapy' => false,
                'is_skin_tag_removal' => false,
                'is_alma_duo' => false, 'is_prp_hair_restoration' => true,
                'is_semaglutide' => false,
                'created_at' => now(),
            ],
            [
                'condition_treat_id' => 3,
                'title' => 'Receding Hairline',
                'name' => 'Receding Hairline',
                'slug' => 'receding-hairline',
                'description' => 'Smooth, Firm, and Restore Your Skin’s Youthful Glow',
                'banner_text' => 'Everything You Need to Know About Safe and Effective Skin Tag Removal Options From In-Clinic Treatments to At-Home Solutions',
                'banner_image' => 'backend/images/sun_damage.jpg',
                'is_botox' => false,
                'is_dysport' => false,
                'is_dermal_fillers' => false,
                'is_morpheus' => false,
                'is_opus_plasma' => false,
                'is_tetra_co2' => false,
                'is_clear_lift' => false,
                'is_microneedling' => false,
                'is_chemical_peels' => false,
                'is_custom_facials' => false,
                'is_bodytite' => false,
                'is_facetite' => false,
                'is_accutite' => false,
                'is_dyevl' => false,
                'is_hormone_therapy' => false,
                'is_laser_hair_removal' => false,
                'is_laser_tattoo_removal' => false,
                'is_nail_fungus_laser_treatment' => false,
                'is_hormone_replacement_therapy' => false,
                'is_iv_drip_therapy' => false,
                'is_skin_tag_removal' => false,
                'is_alma_duo' => false,
                'is_prp_hair_restoration' => true,
                'is_semaglutide' => false,
                'created_at' => now(),
            ],
        ]);



        SubConditionTreatDetails::insert([



            [
                'sub_condition_treat_id' => 1,

                'botox_title' => "Botox Treatments for a Refreshed, Youthful Look",
                'botox_description' => "Botox is an injectable treatment to temporarily relax muscles in the face, thereby reducing fine lines and wrinkles. By blocking nerve signals, it prevents muscles to contract, smoothing the skin and giving it a more youthful appearance. Commonly treated areas include forehead lines, crow’s feet, and frown lines. Botox is popular for those seeking a more refreshed and youthful look without surgery.",
                'botox_image' => 'backend/images/con_botox.png',

                'dysport_title' => "nullTarget & Smooth Lines with Dysport",
                'dysport_description' => "Botox is an injectable treatment to temporarily relax muscles in the face, thereby reducing fine lines and wrinkles. By blocking nerve signals, it prevents muscles to contract, smoothing the skin and giving it a more youthful appearance. Commonly treated areas include forehead lines, crow’s feet, and frown lines. Botox is popular for those seeking a more refreshed and youthful look without surgery.",
                'dysport_image' => 'backend/images/con_botox.png',

                'dermal_fillers_title' => "Enhance Your Natural Beauty with Dermal Fillers",
                'dermal_fillers_description' => "Fillers are injectable treatments designed to restore volume, smooth wrinkles, and enhance facial contours. At Estevez Aesthetics Medical Spa in Las Vegas, NV, we offer a range of fillers, including Restylane Contour, Restylane Defyne, and Restylane Lyft. These fillers work by injecting hyaluronic acid...",
                'dermal_fillers_image' => "backend/images/con_dermal.png",

                'morpheus_title' => "Revive Your Skin with Morpheus8 Technology",
                'morpheus_description' => "Morpheus8 is a cutting-edge, minimally invasive skin treatment that combines microneedling with radiofrequency energy to repair and tighten the skin. Available at Estevez Aesthetics Medical Spa in Las Vegas, NV, this innovative procedure penetrates deep into the skin and fat to remodel and contour the face and body...",
                'morpheus_image' => "backend/images/con_morpo.png",

                'opus_plasma_title' => "Opus Plasma",
                'opus_plasma_description' => "Plasma Skin Tightening is a revolutionary treatment that leverages the power of Alma’s Opus Plasma® technology to rejuvenate and tighten your skin. At Estevez Aesthetics in Las Vegas, NV, we specialize in this cutting-edge procedure that targets sagging skin, fine lines, and wrinkles by converting electrical...",
                'opus_plasma_image' => "backend/images/con_opus_plasma.png",

                'tetra_co2_title' => "Transform Your Skin with Tetra CO2 Technology",
                'tetra_co2_description' => "Tetra CO2 is an advanced, minimally invasive skin therapy that utilizes carbon dioxide laser technology to rejuvenate and tighten the skin. Offered at Radiant Glow Aesthetic Clinic in Miami, FL, this state-of-the-art procedure effectively targets the deeper layers of the skin, promoting collagen production and enhancing the overall contour of the face and body.",
                'tetra_co2_image' => "backend/images/tetra_co2.png",


                'co2_treatment_title'=> "CO2 Treatment & Technology at Estevez Aesthetics",
                'co2_treatment_description'=> "At Estevez Aesthetics, we understand that today’s patients want transformative skin rejuvenation without the extended downtime. That’s why we offer the Tetra PRO CO2 laser, an advanced device delivering powerful 40W fractional resurfacing with precision and versatility. Featuring the award-winning CoolPeel® treatment and the innovative Moveo technology for smooth, in-motion application",
                'co2_treatment_image'=> null,

                'clear_lift_title' => null,
                'clear_lift_description' => null,
                'clear_lift_image' => null,

                'microneedling_title' => null,
                'microneedling_description' => null,
                'microneedling_image' => null,

                'chemical_peels_title' => null,
                'chemical_peels_description' => null,
                'chemical_peels_image' => null,

                'custom_facials_title' => null,
                'custom_facials_description' => null,
                'custom_facials_image' => null,

                'bodytite_title' => null,
                'bodytite_description' => null,
                'bodytite_image' => null,

                'facetite_title' => null,
                'facetite_description' => null,
                'facetite_image' => null,

                'accutite_title' => null,
                'accutite_description' => null,
                'accutite_image' => null,

                'dyevl_title' => null,
                'dyevl_description' => null,
                'dyevl_image' => null,

                'iv_drip_therapy_title' => null,
                'iv_drip_therapy_description' => null,
                'iv_drip_therapy_image' => null,

                'hormone_therapy_title' => null,
                'hormone_therapy_description' => null,
                'hormone_therapy_image' => null,

                'semaglutide_title' => null,
                'semaglutide_description' => null,
                'semaglutide_image' => null,

                'laser_hair_removal_title' => null,
                'laser_hair_removal_description' => null,
                'laser_hair_removal_image' => null,

                'laser_tattoo_removal_title' => null,
                'laser_tattoo_removal_description' => null,
                'laser_tattoo_removal_image' => null,

                'nail_fungus_laser_treatment_title' => null,
                'nail_fungus_laser_treatment_description' => null,
                'nail_fungus_laser_treatment_image' => null,

                'hormone_replacement_therapy_title' => null,
                'hormone_replacement_therapy_description' => null,
                'hormone_replacement_therapy_image' => null,

                'skin_tag_removal_title' => null,
                'skin_tag_removal_description' => null,
                'skin_tag_removal_image' => null,

                'alma_duo_title' => null,
                'alma_duo_description' => null,
                'alma_duo_image' => null,

                'prp_hair_restoration_title' => null,
                'prp_hair_restoration_description' => null,
                'prp_hair_restoration_image' => null,
            ],
            [
                'sub_condition_treat_id' => 3,

                'botox_title' => null,
                'botox_description' => null,
                'botox_image' => null,

                'dysport_title' => null,
                'dysport_description' => null,
                'dysport_image' => null,

                'dermal_fillers_title' => null,
                'dermal_fillers_description' => null,
                'dermal_fillers_image' => null,

                'morpheus_title' => null,
                'morpheus_description' => null,
                'morpheus_image' => null,

                'opus_plasma_title' => "Opus Plasma",
                'opus_plasma_description' => "Plasma Skin Tightening is a revolutionary treatment that leverages the power of Alma’s Opus Plasma® technology to rejuvenate and tighten your skin. At Estevez Aesthetics in Las Vegas, NV, we specialize in this cutting-edge procedure that targets sagging skin, fine lines, and wrinkles by converting electrical.",
                'opus_plasma_image' => "backend/images/con_opus_plasma.png",

                'tetra_co2_title' => null,
                'tetra_co2_description' => null,
                'tetra_co2_image' => null,

                'clear_lift_title' => null,
                'clear_lift_description' => null,
                'clear_lift_image' => null,

                'microneedling_title' => "Microneedling improves skin texture for a flawless look.",
                'microneedling_description' => "Microneedling is an innovative skincare treatment that addresses various skin concerns, including enlarged pores. This procedure involves using tiny needles to create micro-injuries in the skin, stimulating collagen production and promoting skin renewal. Factors like genetics, sun exposure, and aging can lead to enlarged pores, but microneedling can help minimize their appearance. Regular sessions can enhance skin texture and firmness, making it a popular choice for those seeking smoother, more radiant skin.",
                'microneedling_image' => "backend/images/con_micro.png",

                'chemical_peels_title' => "Revitalize Your Skin with Chemical Peels",
                'chemical_peels_description' => "Botox is a cosmetic procedure that injects a purified protein into facial muscles for a smoother, youthful look. It temporarily blocks nerve signals, preventing muscle contractions, which diminishes fine lines and wrinkles around the forehead, eyes, and mouth. Many opt for Botox as a non-surgical way to enhance their appearance.",
                'chemical_peels_image' => "backend/images/con_micro.png",

                'custom_facials_title' => "Revitalize Your Skin with Tailored Facials",
                'custom_facials_description' => "Custom facials are tailored skincare treatments aimed at rejuvenating your skin, addressing specific concerns, and enhancing your natural glow. At Radiant Skin Spa in Miami, FL, we provide a variety of custom facials, including hydrating, anti-aging, and deep-cleansing options. These facials utilize high-quality ingredients and techniques to nourish your skin and promote a healthy complexion.",
                'custom_facials_image' => null,

                'bodytite_title' => null,
                'bodytite_description' => null,
                'bodytite_image' => null,

                'facetite_title' => null,
                'facetite_description' => null,
                'facetite_image' => null,

                'accutite_title' => null,
                'accutite_description' => null,
                'accutite_image' => null,

                'dyevl_title' => null,
                'dyevl_description' => null,
                'dyevl_image' => null,

                'iv_drip_therapy_title' => null,
                'iv_drip_therapy_description' => null,
                'iv_drip_therapy_image' => null,

                'hormone_therapy_title' => null,
                'hormone_therapy_description' => null,
                'hormone_therapy_image' => null,

                'semaglutide_title' => null,
                'semaglutide_description' => null,
                'semaglutide_image' => null,

                'laser_hair_removal_title' => null,
                'laser_hair_removal_description' => null,
                'laser_hair_removal_image' => null,

                'laser_tattoo_removal_title' => null,
                'laser_tattoo_removal_description' => null,
                'laser_tattoo_removal_image' => null,

                'nail_fungus_laser_treatment_title' => null,
                'nail_fungus_laser_treatment_description' => null,
                'nail_fungus_laser_treatment_image' => null,

                'hormone_replacement_therapy_title' => null,
                'hormone_replacement_therapy_description' => null,
                'hormone_replacement_therapy_image' => null,

                'skin_tag_removal_title' => null,
                'skin_tag_removal_description' => null,
                'skin_tag_removal_image' => null,

                'alma_duo_title' => null,
                'alma_duo_description' => null,
                'alma_duo_image' => null,

                'co2_treatment_title'=> "CO2 Treatment & Technology at Estevez Aesthetics",
                'co2_treatment_description'=> "At Estevez Aesthetics, we understand that today’s patients want transformative   skin rejuvenation without the extended downtime. That’s why we offer the Tetra PRO CO2 laser, an advanced device delivering powerful 40W fractional resurfacing with precision and versatility. Featuring the award-winning CoolPeel® treatment and the innovative Moveo technology for smooth, in-motion application",
                'co2_treatment_image'=> null,

                'prp_hair_restoration_title' => null,
                'prp_hair_restoration_description' => null,
                'prp_hair_restoration_image' => null,
            ],
            [
                'sub_condition_treat_id' => 4,

                'botox_title' => null,
                'botox_description' => null,
                'botox_image' => null,

                'dysport_title' => null,
                'dysport_description' => null,
                'dysport_image' => null,

                'dermal_fillers_title' => null,
                'dermal_fillers_description' => null,
                'dermal_fillers_image' => null,

                'morpheus_title' => "Revive Your Skin with Morpheus8 Technology",
                'morpheus_description' => "Morpheus8 is a cutting-edge, minimally invasive skin treatment that combines microneedling with radiofrequency energy to repair and tighten the skin. Available at Estevez Aesthetics Medical Spa in Las Vegas, NV, this innovative procedure penetrates deep into the skin and fat to remodel and contour the face and body...",
                'morpheus_image' =>"backend/images/con_morpo.png",

                'opus_plasma_title' => "Opus Plasma",
                'opus_plasma_description' => "Plasma Skin Tightening is a revolutionary treatment that leverages the power of Alma’s Opus Plasma® technology to rejuvenate and tighten your skin. At Estevez Aesthetics in Las Vegas, NV, we specialize in this cutting-edge procedure that targets sagging skin, fine lines, and wrinkles by converting electrical.",
                'opus_plasma_image' => "backend/images/con_opus_plasma.png",

                'tetra_co2_title' => null,
                'tetra_co2_description' => null,
                'tetra_co2_image' => null,

                'clear_lift_title' => null,
                'clear_lift_description' => null,
                'clear_lift_image' => null,

                'microneedling_title' =>null,
                'microneedling_description' => null,
                'microneedling_image' => null,

                'chemical_peels_title' => null,
                'chemical_peels_description' => null,
                'chemical_peels_image' => null,

                'custom_facials_title' => null,
                'custom_facials_description' => null,
                'custom_facials_image' => null,

                'bodytite_title' => "Body Tite",
                'bodytite_description' => "BodyTite is a minimally invasive body contouring procedure using RFAL technology to tighten skin and remove fat. It targets areas like the abdomen, arms, and thighs. At Estevez Aesthetics Medical Spa in Las Vegas, we provide BodyTite treatments for a sculpted physique without extensive surgery. Results are visible within weeks and can last years, depending on lifestyle. Book an appointment online to explore BodyTite's benefits.",
                'bodytite_image' => "backend/images/con_body.png",

                'facetite_title' => "Face Tite",
                'facetite_description' => "FaceTite is a minimally invasive treatment that tightens and rejuvenates skin without surgery. Using RFAL technology, it melts fat while tightening skin. Estevez Aesthetics Medical Spa in Las Vegas offers FaceTite for a youthful appearance. Results are visible within three to eight weeks and can last up to five years. For a non-surgical lift, book an appointment online with Estevez Aesthetics.",
                'facetite_image' => "backend/images/con_body.png",

                'accutite_title' => "Accutite",
                'accutite_description' => "AccuTite is a minimally invasive procedure for fat reduction and skin tightening. Using RFAL technology, it targets specific body areas often hard to treat. Ideal for smaller areas like brows and neck, it offers a less invasive alternative to surgery with visible results in weeks. Book an appointment with Estevez Aesthetics to start your journey to a more confident you!",
                'accutite_image' => "backend/images/con_body.png",

                'dyevl_title' => null,
                'dyevl_description' => null,
                'dyevl_image' => null,

                'iv_drip_therapy_title' => null,
                'iv_drip_therapy_description' => null,
                'iv_drip_therapy_image' => null,

                'hormone_therapy_title' => null,
                'hormone_therapy_description' => null,
                'hormone_therapy_image' => null,

                'semaglutide_title' => null,
                'semaglutide_description' => null,
                'semaglutide_image' => null,

                'laser_hair_removal_title' => null,
                'laser_hair_removal_description' => null,
                'laser_hair_removal_image' => null,

                'laser_tattoo_removal_title' => null,
                'laser_tattoo_removal_description' => null,
                'laser_tattoo_removal_image' => null,

                'nail_fungus_laser_treatment_title' => null,
                'nail_fungus_laser_treatment_description' => null,
                'nail_fungus_laser_treatment_image' => null,

                'hormone_replacement_therapy_title' => null,
                'hormone_replacement_therapy_description' => null,
                'hormone_replacement_therapy_image' => null,

                'skin_tag_removal_title' => null,
                'skin_tag_removal_description' => null,
                'skin_tag_removal_image' => null,

                'alma_duo_title' => null,
                'alma_duo_description' => null,
                'alma_duo_image' => null,

                'co2_treatment_title'=> "CO2 Treatment & Technology at Estevez Aesthetics",
                'co2_treatment_description'=> "At Estevez Aesthetics, we understand that today’s patients want transformative   skin rejuvenation without the extended downtime. That’s why we offer the Tetra PRO CO2 laser, an advanced device delivering powerful 40W fractional resurfacing with precision and versatility. Featuring the award-winning CoolPeel® treatment and the innovative Moveo technology for smooth, in-motion application",
                'co2_treatment_image'=> null,

                'prp_hair_restoration_title' => null,
                'prp_hair_restoration_description' => null,
                'prp_hair_restoration_image' => null,
            ],
            [
                'sub_condition_treat_id' => 5,

                'botox_title' => null,
                'botox_description' => null,
                'botox_image' => null,

                'dysport_title' => null,
                'dysport_description' => null,
                'dysport_image' => null,

                'dermal_fillers_title' => null,
                'dermal_fillers_description' => null,
                'dermal_fillers_image' => null,

                'morpheus_title' => null,
                'morpheus_description' => null,
                'morpheus_image' =>null,

                'opus_plasma_title' => null,
                'opus_plasma_description' => null,
                'opus_plasma_image' => null,

                'tetra_co2_title' => "Transform Your Skin with Tetra CO2 Technology",
                'tetra_co2_description' => "Tetra CO2 is an advanced, minimally invasive skin therapy that utilizes carbon dioxide laser technology to rejuvenate and tighten the skin. Offered at Radiant Glow Aesthetic Clinic in Miami, FL, this state-of-the-art procedure effectively targets the deeper layers of the skin, promoting collagen production and enhancing the overall contour of the face and body.",
                'tetra_co2_image' => "backend/images/tetra_co2.png",

                'clear_lift_title' => "Clear Lift",
                'clear_lift_description' => "ClearLift is a skin rejuvenation treatment using advanced laser technology to improve texture and reduce aging signs. It targets the face, neck, and décolletage. At Estevez Aesthetics Medical Spa in Las Vegas, we offer ClearLift sessions to enhance your beauty without invasive procedures. Clients often see improvements shortly after treatment, with lasting results depending on skin care routines. Schedule your appointment online to discover ClearLift's effects.",
                'clear_lift_image' => "backend/images/clear_lift.png",

                'microneedling_title' =>null,
                'microneedling_description' => null,
                'microneedling_image' => null,

                'chemical_peels_title' => "Revitalize Your Skin with Chemical Peels",
                'chemical_peels_description' => "Botox is a cosmetic procedure that injects a purified protein into facial muscles for a smoother, youthful look. It temporarily blocks nerve signals, preventing muscle contractions, which diminishes fine lines and wrinkles around the forehead, eyes, and mouth. Many opt for Botox as a non-surgical way to enhance their appearance.",
                'chemical_peels_image' => "backend/images/con_micro.png",

                'custom_facials_title' => "Revitalize Your Skin with Tailored Facials",
                'custom_facials_description' => "Custom facials are tailored skincare treatments aimed at rejuvenating your skin, addressing specific concerns, and enhancing your natural glow. At Radiant Skin Spa in Miami, FL, we provide a variety of custom facials, including hydrating, anti-aging, and deep-cleansing options. These facials utilize high-quality ingredients and techniques to nourish your skin and promote a healthy complexion.",
                'custom_facials_image' => "backend/images/custom_facials.png",

                'bodytite_title' => null,
                'bodytite_description' => null,
                'bodytite_image' => null,

                'facetite_title' => null,
                'facetite_description' => null,
                'facetite_image' => null,

                'accutite_title' => null,
                'accutite_description' => null,
                'accutite_image' => null,

                'dyevl_title' => "Transform Your Look with Dye-VL's Hair Treatments",
                'dyevl_description' => "Dye-VL offers personalized skincare treatments designed to revitalize your complexion, tackle specific skin issues, and boost your natural radiance. Located in the heart of Miami, FL, we specialize in a range of custom facials, such as hydrating, anti-aging, and deep-cleansing therapies. Our facials incorporate premium ingredients and expert techniques to nourish your skin and ensure a vibrant, healthy glow.",
                'dyevl_image' => "backend/images/dye_vl.png",

                'iv_drip_therapy_title' => null,
                'iv_drip_therapy_description' => null,
                'iv_drip_therapy_image' => null,

                'hormone_therapy_title' => null,
                'hormone_therapy_description' => null,
                'hormone_therapy_image' => null,

                'semaglutide_title' => null,
                'semaglutide_description' => null,
                'semaglutide_image' => null,

                'laser_hair_removal_title' => null,
                'laser_hair_removal_description' => null,
                'laser_hair_removal_image' => null,

                'laser_tattoo_removal_title' => null,
                'laser_tattoo_removal_description' => null,
                'laser_tattoo_removal_image' => null,

                'nail_fungus_laser_treatment_title' => null,
                'nail_fungus_laser_treatment_description' => null,
                'nail_fungus_laser_treatment_image' => null,

                'hormone_replacement_therapy_title' => null,
                'hormone_replacement_therapy_description' => null,
                'hormone_replacement_therapy_image' => null,

                'skin_tag_removal_title' => null,
                'skin_tag_removal_description' => null,
                'skin_tag_removal_image' => null,

                'alma_duo_title' => null,
                'alma_duo_description' => null,
                'alma_duo_image' => null,

                'co2_treatment_title'=> "CO2 Treatment & Technology at Estevez Aesthetics",
                'co2_treatment_description'=> "At Estevez Aesthetics, we understand that today’s patients want transformative   skin rejuvenation without the extended downtime. That’s why we offer the Tetra PRO CO2 laser, an advanced device delivering powerful 40W fractional resurfacing with precision and versatility. Featuring the award-winning CoolPeel® treatment and the innovative Moveo technology for smooth, in-motion application",
                'co2_treatment_image'=> null,


                'prp_hair_restoration_title' => null,
                'prp_hair_restoration_description' => null,
                'prp_hair_restoration_image' => null,
            ],
            [
                'sub_condition_treat_id' => 6,

                'botox_title' => null,
                'botox_description' => null,
                'botox_image' => null,

                'dysport_title' => null,
                'dysport_description' => null,
                'dysport_image' => null,

                'dermal_fillers_title' => null,
                'dermal_fillers_description' => null,
                'dermal_fillers_image' => null,

                'morpheus_title' => null,
                'morpheus_description' => null,
                'morpheus_image' =>null,

                'opus_plasma_title' => "Opus Plasma",
                'opus_plasma_description' => "Plasma Skin Tightening is a revolutionary treatment that leverages the power of Alma’s Opus Plasma® technology to rejuvenate and tighten your skin. At Estevez Aesthetics in Las Vegas, NV, we specialize in this cutting-edge procedure that targets sagging skin, fine lines, and wrinkles by converting electrical.",
                'opus_plasma_image' => "backend/images/con_opus_plasma.png",

                'tetra_co2_title' => "Transform Your Skin with Tetra CO2 Technology",
                'tetra_co2_description' => "Tetra CO2 is an advanced, minimally invasive skin therapy that utilizes carbon dioxide laser technology to rejuvenate and tighten the skin. Offered at Radiant Glow Aesthetic Clinic in Miami, FL, this state-of-the-art procedure effectively targets the deeper layers of the skin, promoting collagen production and enhancing the overall contour of the face and body.",
                'tetra_co2_image' => "backend/images/tetra_co2.png",

                'clear_lift_title' => "Clear Lift",
                'clear_lift_description' => "ClearLift is a skin rejuvenation treatment using advanced laser technology to improve texture and reduce aging signs. It targets the face, neck, and décolletage. At Estevez Aesthetics Medical Spa in Las Vegas, we offer ClearLift sessions to enhance your beauty without invasive procedures. Clients often see improvements shortly after treatment, with lasting results depending on skin care routines. Schedule your appointment online to discover ClearLift's effects.",
                'clear_lift_image' => "backend/images/clear_lift.png",

                'microneedling_title' =>null,
                'microneedling_description' => null,
                'microneedling_image' => null,

                'chemical_peels_title' => null,
                'chemical_peels_description' => null,
                'chemical_peels_image' => null,

                'custom_facials_title' => "Revitalize Your Skin with Tailored Facials",
                'custom_facials_description' => "Custom facials are tailored skincare treatments aimed at rejuvenating your skin, addressing specific concerns, and enhancing your natural glow. At Radiant Skin Spa in Miami, FL, we provide a variety of custom facials, including hydrating, anti-aging, and deep-cleansing options. These facials utilize high-quality ingredients and techniques to nourish your skin and promote a healthy complexion.",
                'custom_facials_image' => "backend/images/custom_facials.png",

                'bodytite_title' => null,
                'bodytite_description' => null,
                'bodytite_image' => null,

                'facetite_title' => null,
                'facetite_description' => null,
                'facetite_image' => null,

                'accutite_title' => null,
                'accutite_description' => null,
                'accutite_image' => null,

                'dyevl_title' => "Transform Your Look with Dye-VL's Hair Treatments",
                'dyevl_description' => "Dye-VL offers personalized skincare treatments designed to revitalize your complexion, tackle specific skin issues, and boost your natural radiance. Located in the heart of Miami, FL, we specialize in a range of custom facials, such as hydrating, anti-aging, and deep-cleansing therapies. Our facials incorporate premium ingredients and expert techniques to nourish your skin and ensure a vibrant, healthy glow.",
                'dyevl_image' => "backend/images/dye_vl.png",

                'iv_drip_therapy_title' => null,
                'iv_drip_therapy_description' => null,
                'iv_drip_therapy_image' => null,

                'hormone_therapy_title' => null,
                'hormone_therapy_description' => null,
                'hormone_therapy_image' => null,

                'semaglutide_title' => null,
                'semaglutide_description' => null,
                'semaglutide_image' => null,

                'laser_hair_removal_title' => null,
                'laser_hair_removal_description' => null,
                'laser_hair_removal_image' => null,

                'laser_tattoo_removal_title' => null,
                'laser_tattoo_removal_description' => null,
                'laser_tattoo_removal_image' => null,

                'nail_fungus_laser_treatment_title' => null,
                'nail_fungus_laser_treatment_description' => null,
                'nail_fungus_laser_treatment_image' => null,

                'hormone_replacement_therapy_title' => null,
                'hormone_replacement_therapy_description' => null,
                'hormone_replacement_therapy_image' => null,

                'skin_tag_removal_title' => null,
                'skin_tag_removal_description' => null,
                'skin_tag_removal_image' => null,

                'alma_duo_title' => null,
                'alma_duo_description' => null,
                'alma_duo_image' => null,

                'co2_treatment_title'=> "CO2 Treatment & Technology at Estevez Aesthetics",
                'co2_treatment_description'=> "At Estevez Aesthetics, we understand that today’s patients want transformative   skin rejuvenation without the extended downtime. That’s why we offer the Tetra PRO CO2 laser, an advanced device delivering powerful 40W fractional resurfacing with precision and versatility. Featuring the award-winning CoolPeel® treatment and the innovative Moveo technology for smooth, in-motion application",
                'co2_treatment_image'=> null,

                'prp_hair_restoration_title' => null,
                'prp_hair_restoration_description' => null,
                'prp_hair_restoration_image' => null,
            ],
            [
                'sub_condition_treat_id' => 2,

                'botox_title' => null,
                'botox_description' => null,
                'botox_image' => null,

                'dysport_title' => null,
                'dysport_description' => null,
                'dysport_image' => null,

                'dermal_fillers_title' => null,
                'dermal_fillers_description' => null,
                'dermal_fillers_image' => null,

                'morpheus_title' => null,
                'morpheus_description' => null,
                'morpheus_image' =>null,

                'opus_plasma_title' => null,
                'opus_plasma_description' => null,
                'opus_plasma_image' => null,

                'tetra_co2_title' => "Transform Your Skin with Tetra CO2 Technology",
                'tetra_co2_description' => "Tetra CO2 is an advanced, minimally invasive skin therapy that utilizes carbon dioxide laser technology to rejuvenate and tighten the skin. Offered at Radiant Glow Aesthetic Clinic in Miami, FL, this state-of-the-art procedure effectively targets the deeper layers of the skin, promoting collagen production and enhancing the overall contour of the face and body.",
                'tetra_co2_image' => "backend/images/tetra_co2.png",

                'clear_lift_title' =>null,
                'clear_lift_description' => null,
                'clear_lift_image' =>null,

                'microneedling_title' =>null,
                'microneedling_description' => null,
                'microneedling_image' => null,

               'chemical_peels_title' => "Revitalize Your Skin with Chemical Peels",
                'chemical_peels_description' => "Botox is a cosmetic procedure that injects a purified protein into facial muscles for a smoother, youthful look. It temporarily blocks nerve signals, preventing muscle contractions, which diminishes fine lines and wrinkles around the forehead, eyes, and mouth. Many opt for Botox as a non-surgical way to enhance their appearance.",
                'chemical_peels_image' => "backend/images/con_micro.png",

                'custom_facials_title' => "Revitalize Your Skin with Tailored Facials",
                'custom_facials_description' => "Custom facials are tailored skincare treatments aimed at rejuvenating your skin, addressing specific concerns, and enhancing your natural glow. At Radiant Skin Spa in Miami, FL, we provide a variety of custom facials, including hydrating, anti-aging, and deep-cleansing options. These facials utilize high-quality ingredients and techniques to nourish your skin and promote a healthy complexion.",
                'custom_facials_image' => "backend/images/custom_facials.png",

                'bodytite_title' => null,
                'bodytite_description' => null,
                'bodytite_image' => null,

                'facetite_title' => null,
                'facetite_description' => null,
                'facetite_image' => null,

                'accutite_title' => null,
                'accutite_description' => null,
                'accutite_image' => null,

                'dyevl_title' => "Transform Your Look with Dye-VL's Hair Treatments",
                'dyevl_description' => "Dye-VL offers personalized skincare treatments designed to revitalize your complexion, tackle specific skin issues, and boost your natural radiance. Located in the heart of Miami, FL, we specialize in a range of custom facials, such as hydrating, anti-aging, and deep-cleansing therapies. Our facials incorporate premium ingredients and expert techniques to nourish your skin and ensure a vibrant, healthy glow.",
                'dyevl_image' => "backend/images/dye_vl.png",

                'iv_drip_therapy_title' => null,
                'iv_drip_therapy_description' => null,
                'iv_drip_therapy_image' => null,

                'hormone_therapy_title' => null,
                'hormone_therapy_description' => null,
                'hormone_therapy_image' => null,

                'semaglutide_title' => null,
                'semaglutide_description' => null,
                'semaglutide_image' => null,

                'laser_hair_removal_title' => null,
                'laser_hair_removal_description' => null,
                'laser_hair_removal_image' => null,

                'laser_tattoo_removal_title' => null,
                'laser_tattoo_removal_description' => null,
                'laser_tattoo_removal_image' => null,

                'nail_fungus_laser_treatment_title' => null,
                'nail_fungus_laser_treatment_description' => null,
                'nail_fungus_laser_treatment_image' => null,

                'hormone_replacement_therapy_title' => null,
                'hormone_replacement_therapy_description' => null,
                'hormone_replacement_therapy_image' => null,

                'skin_tag_removal_title' => null,
                'skin_tag_removal_description' => null,
                'skin_tag_removal_image' => null,

                'alma_duo_title' => null,
                'alma_duo_description' => null,
                'alma_duo_image' => null,

                'co2_treatment_title'=> "CO2 Treatment & Technology at Estevez Aesthetics",
                'co2_treatment_description'=> "At Estevez Aesthetics, we understand that today’s patients want transformative   skin rejuvenation without the extended downtime. That’s why we offer the Tetra PRO CO2 laser, an advanced device delivering powerful 40W fractional resurfacing with precision and versatility. Featuring the award-winning CoolPeel® treatment and the innovative Moveo technology for smooth, in-motion application",
                'co2_treatment_image'=> null,

                'prp_hair_restoration_title' => null,
                'prp_hair_restoration_description' => null,
                'prp_hair_restoration_image' => null,
            ],
            [
                'sub_condition_treat_id' => 7,

                'botox_title' => null,
                'botox_description' => null,
                'botox_image' => null,

                'dysport_title' => null,
                'dysport_description' => null,
                'dysport_image' => null,

                'dermal_fillers_title' => null,
                'dermal_fillers_description' => null,
                'dermal_fillers_image' => null,

                'morpheus_title' => null,
                'morpheus_description' => null,
                'morpheus_image' =>null,

                'opus_plasma_title' => null,
                'opus_plasma_description' => null,
                'opus_plasma_image' => null,

                'tetra_co2_title' => null,
                'tetra_co2_description' => null,
                'tetra_co2_image' => null,

                'clear_lift_title' =>null,
                'clear_lift_description' => null,
                'clear_lift_image' =>null,

                'microneedling_title' =>null,
                'microneedling_description' => null,
                'microneedling_image' => null,

               'chemical_peels_title' => "Revitalize Your Skin with Chemical Peels",
                'chemical_peels_description' => "Botox is a cosmetic procedure that injects a purified protein into facial muscles for a smoother, youthful look. It temporarily blocks nerve signals, preventing muscle contractions, which diminishes fine lines and wrinkles around the forehead, eyes, and mouth. Many opt for Botox as a non-surgical way to enhance their appearance.",
                'chemical_peels_image' => "backend/images/con_micro.png",

                'custom_facials_title' => "Revitalize Your Skin with Tailored Facials",
                'custom_facials_description' => "Custom facials are tailored skincare treatments aimed at rejuvenating your skin, addressing specific concerns, and enhancing your natural glow. At Radiant Skin Spa in Miami, FL, we provide a variety of custom facials, including hydrating, anti-aging, and deep-cleansing options. These facials utilize high-quality ingredients and techniques to nourish your skin and promote a healthy complexion.",
                'custom_facials_image' => "backend/images/custom_facials.png",

                'bodytite_title' => null,
                'bodytite_description' => null,
                'bodytite_image' => null,

                'facetite_title' => null,
                'facetite_description' => null,
                'facetite_image' => null,

                'accutite_title' => null,
                'accutite_description' => null,
                'accutite_image' => null,

                'dyevl_title' => "Transform Your Look with Dye-VL's Hair Treatments",
                'dyevl_description' => "Dye-VL offers personalized skincare treatments designed to revitalize your complexion, tackle specific skin issues, and boost your natural radiance. Located in the heart of Miami, FL, we specialize in a range of custom facials, such as hydrating, anti-aging, and deep-cleansing therapies. Our facials incorporate premium ingredients and expert techniques to nourish your skin and ensure a vibrant, healthy glow.",
                'dyevl_image' => "backend/images/dye_vl.png",

                'iv_drip_therapy_title' => null,
                'iv_drip_therapy_description' => null,
                'iv_drip_therapy_image' => null,

                'hormone_therapy_title' => null,
                'hormone_therapy_description' => null,
                'hormone_therapy_image' => null,

                'semaglutide_title' => null,
                'semaglutide_description' => null,
                'semaglutide_image' => null,

                'laser_hair_removal_title' => null,
                'laser_hair_removal_description' => null,
                'laser_hair_removal_image' => null,

                'laser_tattoo_removal_title' => null,
                'laser_tattoo_removal_description' => null,
                'laser_tattoo_removal_image' => null,

                'nail_fungus_laser_treatment_title' => null,
                'nail_fungus_laser_treatment_description' => null,
                'nail_fungus_laser_treatment_image' => null,

                'hormone_replacement_therapy_title' => null,
                'hormone_replacement_therapy_description' => null,
                'hormone_replacement_therapy_image' => null,

                'skin_tag_removal_title' => null,
                'skin_tag_removal_description' => null,
                'skin_tag_removal_image' => null,

                'alma_duo_title' => null,
                'alma_duo_description' => null,
                'alma_duo_image' => null,

                'co2_treatment_title'=> "CO2 Treatment & Technology at Estevez Aesthetics",
                'co2_treatment_description'=> "At Estevez Aesthetics, we understand that today’s patients want transformative   skin rejuvenation without the extended downtime. That’s why we offer the Tetra PRO CO2 laser, an advanced device delivering powerful 40W fractional resurfacing with precision and versatility. Featuring the award-winning CoolPeel® treatment and the innovative Moveo technology for smooth, in-motion application",
                'co2_treatment_image'=> null,

                'prp_hair_restoration_title' => null,
                'prp_hair_restoration_description' => null,
                'prp_hair_restoration_image' => null,
            ],
            [
                'sub_condition_treat_id' => 8,

                'botox_title' => null,
                'botox_description' => null,
                'botox_image' => null,

                'dysport_title' => null,
                'dysport_description' => null,
                'dysport_image' => null,

                'dermal_fillers_title' => null,
                'dermal_fillers_description' => null,
                'dermal_fillers_image' => null,

                'morpheus_title' => null,
                'morpheus_description' => null,
                'morpheus_image' =>null,

                'opus_plasma_title' => null,
                'opus_plasma_description' => null,
                'opus_plasma_image' => null,

                'tetra_co2_title' => "Transform Your Skin with Tetra CO2 Technology",
                'tetra_co2_description' => "Tetra CO2 is an advanced, minimally invasive skin therapy that utilizes carbon dioxide laser technology to rejuvenate and tighten the skin. Offered at Radiant Glow Aesthetic Clinic in Miami, FL, this state-of-the-art procedure effectively targets the deeper layers of the skin, promoting collagen production and enhancing the overall contour of the face and body.",
                'tetra_co2_image' => "backend/images/tetra_co2.png",

                'clear_lift_title' =>null,
                'clear_lift_description' => null,
                'clear_lift_image' =>null,

                'microneedling_title' => "Microneedling improves skin texture for a flawless look.",
                'microneedling_description' => "Microneedling is an innovative skincare treatment that addresses various skin concerns, including enlarged pores. This procedure involves using tiny needles to create micro-injuries in the skin, stimulating collagen production and promoting skin renewal. Factors like genetics, sun exposure, and aging can lead to enlarged pores, but microneedling can help minimize their appearance. Regular sessions can enhance skin texture and firmness, making it a popular choice for those seeking smoother, more radiant skin.",
                'microneedling_image' => "backend/images/con_micro.png",

               'chemical_peels_title' => null,
                'chemical_peels_description' => null,
                'chemical_peels_image' => null,

                'custom_facials_title' => "Revitalize Your Skin with Tailored Facials",
                'custom_facials_description' => "Custom facials are tailored skincare treatments aimed at rejuvenating your skin, addressing specific concerns, and enhancing your natural glow. At Radiant Skin Spa in Miami, FL, we provide a variety of custom facials, including hydrating, anti-aging, and deep-cleansing options. These facials utilize high-quality ingredients and techniques to nourish your skin and promote a healthy complexion.",
                'custom_facials_image' => "backend/images/custom_facials.png",

                'bodytite_title' => null,
                'bodytite_description' => null,
                'bodytite_image' => null,

                'facetite_title' => null,
                'facetite_description' => null,
                'facetite_image' => null,

                'accutite_title' => null,
                'accutite_description' => null,
                'accutite_image' => null,

                'dyevl_title' => "Transform Your Look with Dye-VL's Hair Treatments",
                'dyevl_description' => "Dye-VL offers personalized skincare treatments designed to revitalize your complexion, tackle specific skin issues, and boost your natural radiance. Located in the heart of Miami, FL, we specialize in a range of custom facials, such as hydrating, anti-aging, and deep-cleansing therapies. Our facials incorporate premium ingredients and expert techniques to nourish your skin and ensure a vibrant, healthy glow.",
                'dyevl_image' => "backend/images/custom_facials.png",

                'iv_drip_therapy_title' => null,
                'iv_drip_therapy_description' => null,
                'iv_drip_therapy_image' => null,

                'hormone_therapy_title' => null,
                'hormone_therapy_description' => null,
                'hormone_therapy_image' => null,

                'semaglutide_title' => null,
                'semaglutide_description' => null,
                'semaglutide_image' => null,

                'laser_hair_removal_title' => null,
                'laser_hair_removal_description' => null,
                'laser_hair_removal_image' => null,

                'laser_tattoo_removal_title' => null,
                'laser_tattoo_removal_description' => null,
                'laser_tattoo_removal_image' => null,

                'nail_fungus_laser_treatment_title' => null,
                'nail_fungus_laser_treatment_description' => null,
                'nail_fungus_laser_treatment_image' => null,

                'hormone_replacement_therapy_title' => null,
                'hormone_replacement_therapy_description' => null,
                'hormone_replacement_therapy_image' => null,

                'skin_tag_removal_title' => null,
                'skin_tag_removal_description' => null,
                'skin_tag_removal_image' => null,

                'alma_duo_title' => null,
                'alma_duo_description' => null,
                'alma_duo_image' => null,

                'co2_treatment_title'=> "CO2 Treatment & Technology at Estevez Aesthetics",
                'co2_treatment_description'=> "At Estevez Aesthetics, we understand that today’s patients want transformative   skin rejuvenation without the extended downtime. That’s why we offer the Tetra PRO CO2 laser, an advanced device delivering powerful 40W fractional resurfacing with precision and versatility. Featuring the award-winning CoolPeel® treatment and the innovative Moveo technology for smooth, in-motion application",
                'co2_treatment_image'=> null,

                'prp_hair_restoration_title' => null,
                'prp_hair_restoration_description' => null,
                'prp_hair_restoration_image' => null,
            ],
            [
                'sub_condition_treat_id' => 9,

                'botox_title' => null,
                'botox_description' => null,
                'botox_image' => null,

                'dysport_title' => null,
                'dysport_description' => null,
                'dysport_image' => null,

                'dermal_fillers_title' => null,
                'dermal_fillers_description' => null,
                'dermal_fillers_image' => null,

                'morpheus_title' => "Revive Your Skin with Morpheus8 Technology",
                'morpheus_description' => "Morpheus8 is a cutting-edge, minimally invasive skin treatment that combines microneedling with radiofrequency energy to repair and tighten the skin. Available at Estevez Aesthetics Medical Spa in Las Vegas, NV, this innovative procedure penetrates deep into the skin and fat to remodel and contour the face and body...",
                'morpheus_image' =>"backend/images/con_morpo.png",

                'opus_plasma_title' => null,
                'opus_plasma_description' => null,
                'opus_plasma_image' => null,

                'tetra_co2_title' => "Transform Your Skin with Tetra CO2 Technology",
                'tetra_co2_description' => "Tetra CO2 is an advanced, minimally invasive skin therapy that utilizes carbon dioxide laser technology to rejuvenate and tighten the skin. Offered at Radiant Glow Aesthetic Clinic in Miami, FL, this state-of-the-art procedure effectively targets the deeper layers of the skin, promoting collagen production and enhancing the overall contour of the face and body.",
                'tetra_co2_image' => "backend/images/tetra_co2.png",


                'clear_lift_title' =>null,
                'clear_lift_description' => null,
                'clear_lift_image' =>null,

                'microneedling_title' => "Microneedling improves skin texture for a flawless look.",
                'microneedling_description' => "Microneedling is an innovative skincare treatment that addresses various skin concerns, including enlarged pores. This procedure involves using tiny needles to create micro-injuries in the skin, stimulating collagen production and promoting skin renewal. Factors like genetics, sun exposure, and aging can lead to enlarged pores, but microneedling can help minimize their appearance. Regular sessions can enhance skin texture and firmness, making it a popular choice for those seeking smoother, more radiant skin.",
                'microneedling_image' => "backend/images/con_micro.png",

                'chemical_peels_title' => "Revitalize Your Skin with Chemical Peels",
                'chemical_peels_description' => "Botox is a cosmetic procedure that injects a purified protein into facial muscles for a smoother, youthful look. It temporarily blocks nerve signals, preventing muscle contractions, which diminishes fine lines and wrinkles around the forehead, eyes, and mouth. Many opt for Botox as a non-surgical way to enhance their appearance.",
                'chemical_peels_image' => "backend/images/con_micro.png",

                'custom_facials_title' => "Revitalize Your Skin with Tailored Facials",
                'custom_facials_description' => "Custom facials are tailored skincare treatments aimed at rejuvenating your skin, addressing specific concerns, and enhancing your natural glow. At Radiant Skin Spa in Miami, FL, we provide a variety of custom facials, including hydrating, anti-aging, and deep-cleansing options. These facials utilize high-quality ingredients and techniques to nourish your skin and promote a healthy complexion.",
                'custom_facials_image' => "backend/images/custom_facials.png",

                'bodytite_title' => null,
                'bodytite_description' => null,
                'bodytite_image' => null,

                'facetite_title' => null,
                'facetite_description' => null,
                'facetite_image' => null,

                'accutite_title' => null,
                'accutite_description' => null,
                'accutite_image' => null,

                'dyevl_title' => "Transform Your Look with Dye-VL's Hair Treatments",
                'dyevl_description' => "Dye-VL offers personalized skincare treatments designed to revitalize your complexion, tackle specific skin issues, and boost your natural radiance. Located in the heart of Miami, FL, we specialize in a range of custom facials, such as hydrating, anti-aging, and deep-cleansing therapies. Our facials incorporate premium ingredients and expert techniques to nourish your skin and ensure a vibrant, healthy glow.",
                'dyevl_image' => "backend/images/custom_facials.png",

                'iv_drip_therapy_title' => null,
                'iv_drip_therapy_description' => null,
                'iv_drip_therapy_image' => null,

                'hormone_therapy_title' => null,
                'hormone_therapy_description' => null,
                'hormone_therapy_image' => null,

                'semaglutide_title' => null,
                'semaglutide_description' => null,
                'semaglutide_image' => null,

                'laser_hair_removal_title' => null,
                'laser_hair_removal_description' => null,
                'laser_hair_removal_image' => null,

                'laser_tattoo_removal_title' => null,
                'laser_tattoo_removal_description' => null,
                'laser_tattoo_removal_image' => null,

                'nail_fungus_laser_treatment_title' => null,
                'nail_fungus_laser_treatment_description' => null,
                'nail_fungus_laser_treatment_image' => null,

                'hormone_replacement_therapy_title' => null,
                'hormone_replacement_therapy_description' => null,
                'hormone_replacement_therapy_image' => null,

                'skin_tag_removal_title' => null,
                'skin_tag_removal_description' => null,
                'skin_tag_removal_image' => null,

                'alma_duo_title' => null,
                'alma_duo_description' => null,
                'alma_duo_image' => null,

                'co2_treatment_title'=> "CO2 Treatment & Technology at Estevez Aesthetics",
                'co2_treatment_description'=> "At Estevez Aesthetics, we understand that today’s patients want transformative   skin rejuvenation without the extended downtime. That’s why we offer the Tetra PRO CO2 laser, an advanced device delivering powerful 40W fractional resurfacing with precision and versatility. Featuring the award-winning CoolPeel® treatment and the innovative Moveo technology for smooth, in-motion application",
                'co2_treatment_image'=> null,
                'prp_hair_restoration_title' => null,
                'prp_hair_restoration_description' => null,
                'prp_hair_restoration_image' => null,
            ],
            [
                'sub_condition_treat_id' => 10,

                'botox_title' => null,
                'botox_description' => null,
                'botox_image' => null,

                'dysport_title' => null,
                'dysport_description' => null,
                'dysport_image' => null,

                'dermal_fillers_title' => null,
                'dermal_fillers_description' => null,
                'dermal_fillers_image' => null,

                'morpheus_title' => "Revive Your Skin with Morpheus8 Technology",
                'morpheus_description' => "Morpheus8 is a cutting-edge, minimally invasive skin treatment that combines microneedling with radiofrequency energy to repair and tighten the skin. Available at Estevez Aesthetics Medical Spa in Las Vegas, NV, this innovative procedure penetrates deep into the skin and fat to remodel and contour the face and body...",
                'morpheus_image' =>"backend/images/con_morpo.png",

                'tetra_co2_title' => "Transform Your Skin with Tetra CO2 Technology",
                'tetra_co2_description' => "Tetra CO2 is an advanced, minimally invasive skin therapy that utilizes carbon dioxide laser technology to rejuvenate and tighten the skin. Offered at Radiant Glow Aesthetic Clinic in Miami, FL, this state-of-the-art procedure effectively targets the deeper layers of the skin, promoting collagen production and enhancing the overall contour of the face and body.",
                'tetra_co2_image' => "backend/images/tetra_co2.png",


                'clear_lift_title' =>null,
                'clear_lift_description' => null,
                'clear_lift_image' =>null,

                'microneedling_title' => "Microneedling improves skin texture for a flawless look.",
                'microneedling_description' => "Microneedling is an innovative skincare treatment that addresses various skin concerns, including enlarged pores. This procedure involves using tiny needles to create micro-injuries in the skin, stimulating collagen production and promoting skin renewal. Factors like genetics, sun exposure, and aging can lead to enlarged pores, but microneedling can help minimize their appearance. Regular sessions can enhance skin texture and firmness, making it a popular choice for those seeking smoother, more radiant skin.",
                'microneedling_image' => "backend/images/con_micro.png",


                'opus_plasma_title' => "Opus Plasma",
                'opus_plasma_description' => "Plasma Skin Tightening is a revolutionary treatment that leverages the power of Alma’s Opus Plasma® technology to rejuvenate and tighten your skin. At Estevez Aesthetics in Las Vegas, NV, we specialize in this cutting-edge procedure that targets sagging skin, fine lines, and wrinkles by converting electrical.",
                'opus_plasma_image' => "backend/images/con_opus_plasma.png",

                'chemical_peels_title' =>null,
                'chemical_peels_description' =>null ,
                'chemical_peels_image' =>null,

                'custom_facials_title' => "Revitalize Your Skin with Tailored Facials",
                'custom_facials_description' => "Custom facials are tailored skincare treatments aimed at rejuvenating your skin, addressing specific concerns, and enhancing your natural glow. At Radiant Skin Spa in Miami, FL, we provide a variety of custom facials, including hydrating, anti-aging, and deep-cleansing options. These facials utilize high-quality ingredients and techniques to nourish your skin and promote a healthy complexion.",
                'custom_facials_image' => "backend/images/custom_facials.png",

                'bodytite_title' => null,
                'bodytite_description' => null,
                'bodytite_image' => null,

                'facetite_title' => null,
                'facetite_description' => null,
                'facetite_image' => null,

                'accutite_title' => null,
                'accutite_description' => null,
                'accutite_image' => null,

                'dyevl_title' => null,
                'dyevl_description' => null,
                'dyevl_image' => null,

                'iv_drip_therapy_title' => null,
                'iv_drip_therapy_description' => null,
                'iv_drip_therapy_image' => null,

                'hormone_therapy_title' => null,
                'hormone_therapy_description' => null,
                'hormone_therapy_image' => null,

                'semaglutide_title' => null,
                'semaglutide_description' => null,
                'semaglutide_image' => null,

                'laser_hair_removal_title' => null,
                'laser_hair_removal_description' => null,
                'laser_hair_removal_image' => null,

                'laser_tattoo_removal_title' => null,
                'laser_tattoo_removal_description' => null,
                'laser_tattoo_removal_image' => null,

                'nail_fungus_laser_treatment_title' => null,
                'nail_fungus_laser_treatment_description' => null,
                'nail_fungus_laser_treatment_image' => null,

                'hormone_replacement_therapy_title' => null,
                'hormone_replacement_therapy_description' => null,
                'hormone_replacement_therapy_image' => null,

                'skin_tag_removal_title' => null,
                'skin_tag_removal_description' => null,
                'skin_tag_removal_image' => null,

                'alma_duo_title' => null,
                'alma_duo_description' => null,
                'alma_duo_image' => null,

                'co2_treatment_title'=> "CO2 Treatment & Technology at Estevez Aesthetics",
                'co2_treatment_description'=> "At Estevez Aesthetics, we understand that today’s patients want transformative   skin rejuvenation without the extended downtime. That’s why we offer the Tetra PRO CO2 laser, an advanced device delivering powerful 40W fractional resurfacing with precision and versatility. Featuring the award-winning CoolPeel® treatment and the innovative Moveo technology for smooth, in-motion application",
                'co2_treatment_image'=> null,

                'prp_hair_restoration_title' => null,
                'prp_hair_restoration_description' => null,
                'prp_hair_restoration_image' => null,
            ],
            [
                'sub_condition_treat_id' => 11,

                'botox_title' => null,
                'botox_description' => null,
                'botox_image' => null,

                'dysport_title' => null,
                'dysport_description' => null,
                'dysport_image' => null,

                'dermal_fillers_title' => null,
                'dermal_fillers_description' => null,
                'dermal_fillers_image' => null,

                'morpheus_title' => "Revive Your Skin with Morpheus8 Technology",
                'morpheus_description' => "Morpheus8 is a cutting-edge, minimally invasive skin treatment that combines microneedling with radiofrequency energy to repair and tighten the skin. Available at Estevez Aesthetics Medical Spa in Las Vegas, NV, this innovative procedure penetrates deep into the skin and fat to remodel and contour the face and body...",
                'morpheus_image' =>"backend/images/con_morpo.png",

                'tetra_co2_title' => "Transform Your Skin with Tetra CO2 Technology",
                'tetra_co2_description' => "Tetra CO2 is an advanced, minimally invasive skin therapy that utilizes carbon dioxide laser technology to rejuvenate and tighten the skin. Offered at Radiant Glow Aesthetic Clinic in Miami, FL, this state-of-the-art procedure effectively targets the deeper layers of the skin, promoting collagen production and enhancing the overall contour of the face and body.",
                'tetra_co2_image' => "backend/images/tetra_co2.png",


                'clear_lift_title' =>null,
                'clear_lift_description' => null,
                'clear_lift_image' =>null,

                'microneedling_title' => "Microneedling improves skin texture for a flawless look.",
                'microneedling_description' => "Microneedling is an innovative skincare treatment that addresses various skin concerns, including enlarged pores. This procedure involves using tiny needles to create micro-injuries in the skin, stimulating collagen production and promoting skin renewal. Factors like genetics, sun exposure, and aging can lead to enlarged pores, but microneedling can help minimize their appearance. Regular sessions can enhance skin texture and firmness, making it a popular choice for those seeking smoother, more radiant skin.",
                'microneedling_image' => "backend/images/con_micro.png",


                'opus_plasma_title' => "Opus Plasma",
                'opus_plasma_description' => "Plasma Skin Tightening is a revolutionary treatment that leverages the power of Alma’s Opus Plasma® technology to rejuvenate and tighten your skin. At Estevez Aesthetics in Las Vegas, NV, we specialize in this cutting-edge procedure that targets sagging skin, fine lines, and wrinkles by converting electrical.",
                'opus_plasma_image' => "backend/images/con_opus_plasma.png",

                'chemical_peels_title' =>null,
                'chemical_peels_description' =>null ,
                'chemical_peels_image' =>null,

                'custom_facials_title' => "Revitalize Your Skin with Tailored Facials",
                'custom_facials_description' => "Custom facials are tailored skincare treatments aimed at rejuvenating your skin, addressing specific concerns, and enhancing your natural glow. At Radiant Skin Spa in Miami, FL, we provide a variety of custom facials, including hydrating, anti-aging, and deep-cleansing options. These facials utilize high-quality ingredients and techniques to nourish your skin and promote a healthy complexion.",
                'custom_facials_image' => "backend/images/custom_facials.png",

                'bodytite_title' => null,
                'bodytite_description' => null,
                'bodytite_image' => null,

                'facetite_title' => null,
                'facetite_description' => null,
                'facetite_image' => null,

                'accutite_title' => null,
                'accutite_description' => null,
                'accutite_image' => null,

                'dyevl_title' => null,
                'dyevl_description' => null,
                'dyevl_image' => null,

                'iv_drip_therapy_title' => null,
                'iv_drip_therapy_description' => null,
                'iv_drip_therapy_image' => null,

                'hormone_therapy_title' => null,
                'hormone_therapy_description' => null,
                'hormone_therapy_image' => null,

                'semaglutide_title' => null,
                'semaglutide_description' => null,
                'semaglutide_image' => null,

                'laser_hair_removal_title' => null,
                'laser_hair_removal_description' => null,
                'laser_hair_removal_image' => null,

                'laser_tattoo_removal_title' => null,
                'laser_tattoo_removal_description' => null,
                'laser_tattoo_removal_image' => null,

                'nail_fungus_laser_treatment_title' => null,
                'nail_fungus_laser_treatment_description' => null,
                'nail_fungus_laser_treatment_image' => null,

                'hormone_replacement_therapy_title' => null,
                'hormone_replacement_therapy_description' => null,
                'hormone_replacement_therapy_image' => null,

                'skin_tag_removal_title' => null,
                'skin_tag_removal_description' => null,
                'skin_tag_removal_image' => null,

                'alma_duo_title' => null,
                'alma_duo_description' => null,
                'alma_duo_image' => null,

                'co2_treatment_title'=> "CO2 Treatment & Technology at Estevez Aesthetics",
                'co2_treatment_description'=> "At Estevez Aesthetics, we understand that today’s patients want transformative   skin rejuvenation without the extended downtime. That’s why we offer the Tetra PRO CO2 laser, an advanced device delivering powerful 40W fractional resurfacing with precision and versatility. Featuring the award-winning CoolPeel® treatment and the innovative Moveo technology for smooth, in-motion application",
                'co2_treatment_image'=> null,

                'prp_hair_restoration_title' => null,
                'prp_hair_restoration_description' => null,
                'prp_hair_restoration_image' => null,
            ],
            [
                'sub_condition_treat_id' => 12,

                'botox_title' => null,
                'botox_description' => null,
                'botox_image' => null,

                'dysport_title' => null,
                'dysport_description' => null,
                'dysport_image' => null,

                'dermal_fillers_title' => null,
                'dermal_fillers_description' => null,
                'dermal_fillers_image' => null,

                'morpheus_title' => "Revive Your Skin with Morpheus8 Technology",
                'morpheus_description' => "Morpheus8 is a cutting-edge, minimally invasive skin treatment that combines microneedling with radiofrequency energy to repair and tighten the skin. Available at Estevez Aesthetics Medical Spa in Las Vegas, NV, this innovative procedure penetrates deep into the skin and fat to remodel and contour the face and body...",
                'morpheus_image' =>"backend/images/con_morpo.png",

                'tetra_co2_title' => null,
                'tetra_co2_description' => null,
                'tetra_co2_image' => null,


                'clear_lift_title' =>null,
                'clear_lift_description' => null,
                'clear_lift_image' =>null,

                'microneedling_title' => "Microneedling improves skin texture for a flawless look.",
                'microneedling_description' => "Microneedling is an innovative skincare treatment that addresses various skin concerns, including enlarged pores. This procedure involves using tiny needles to create micro-injuries in the skin, stimulating collagen production and promoting skin renewal. Factors like genetics, sun exposure, and aging can lead to enlarged pores, but microneedling can help minimize their appearance. Regular sessions can enhance skin texture and firmness, making it a popular choice for those seeking smoother, more radiant skin.",
                'microneedling_image' => "backend/images/con_micro.png",


                'opus_plasma_title' => "Opus Plasma",
                'opus_plasma_description' => "Plasma Skin Tightening is a revolutionary treatment that leverages the power of Alma’s Opus Plasma® technology to rejuvenate and tighten your skin. At Estevez Aesthetics in Las Vegas, NV, we specialize in this cutting-edge procedure that targets sagging skin, fine lines, and wrinkles by converting electrical.",
                'opus_plasma_image' => "backend/images/con_opus_plasma.png",

                'chemical_peels_title' =>null,
                'chemical_peels_description' =>null ,
                'chemical_peels_image' =>null,

                'custom_facials_title' => null,
                'custom_facials_description' => null,
                'custom_facials_image' => null,

                'bodytite_title' => null,
                'bodytite_description' => null,
                'bodytite_image' => null,

                'facetite_title' => null,
                'facetite_description' => null,
                'facetite_image' => null,

                'accutite_title' => null,
                'accutite_description' => null,
                'accutite_image' => null,

                'dyevl_title' => null,
                'dyevl_description' => null,
                'dyevl_image' => null,

                'iv_drip_therapy_title' => null,
                'iv_drip_therapy_description' => null,
                'iv_drip_therapy_image' => null,

                'hormone_therapy_title' => null,
                'hormone_therapy_description' => null,
                'hormone_therapy_image' => null,

                'semaglutide_title' => null,
                'semaglutide_description' => null,
                'semaglutide_image' => null,

                'laser_hair_removal_title' => null,
                'laser_hair_removal_description' => null,
                'laser_hair_removal_image' => null,

                'laser_tattoo_removal_title' => null,
                'laser_tattoo_removal_description' => null,
                'laser_tattoo_removal_image' => null,

                'nail_fungus_laser_treatment_title' => null,
                'nail_fungus_laser_treatment_description' => null,
                'nail_fungus_laser_treatment_image' => null,

                'hormone_replacement_therapy_title' => null,
                'hormone_replacement_therapy_description' => null,
                'hormone_replacement_therapy_image' => null,

                'skin_tag_removal_title' => null,
                'skin_tag_removal_description' => null,
                'skin_tag_removal_image' => null,

                'alma_duo_title' => null,
                'alma_duo_description' => null,
                'alma_duo_image' => null,

                'co2_treatment_title'=> "CO2 Treatment & Technology at Estevez Aesthetics",
                'co2_treatment_description'=> "At Estevez Aesthetics, we understand that today’s patients want transformative   skin rejuvenation without the extended downtime. That’s why we offer the Tetra PRO CO2 laser, an advanced device delivering powerful 40W fractional resurfacing with precision and versatility. Featuring the award-winning CoolPeel® treatment and the innovative Moveo technology for smooth, in-motion application",
                'co2_treatment_image'=> null,

                'prp_hair_restoration_title' => null,
                'prp_hair_restoration_description' => null,
                'prp_hair_restoration_image' => null,
            ],


            [
                'sub_condition_treat_id' => 13,

                'botox_title' => null,
                'botox_description' => null,
                'botox_image' => null,

                'dysport_title' => null,
                'dysport_description' => null,
                'dysport_image' => null,

                'dermal_fillers_title' => null,
                'dermal_fillers_description' => null,
                'dermal_fillers_image' => null,

                'morpheus_title' => null,
                'morpheus_description' => null,
                'morpheus_image' =>null,

                'tetra_co2_title' => null,
                'tetra_co2_description' => null,
                'tetra_co2_image' => null,


                'clear_lift_title' =>null,
                'clear_lift_description' => null,
                'clear_lift_image' =>null,

                'microneedling_title' => null,
                'microneedling_description' => null,
                'microneedling_image' =>null,


                'opus_plasma_title' => null,
                'opus_plasma_description' => null,
                'opus_plasma_image' => null,

                'chemical_peels_title' =>null,
                'chemical_peels_description' =>null ,
                'chemical_peels_image' =>null,

                'custom_facials_title' => null,
                'custom_facials_description' => null,
                'custom_facials_image' => null,

                'bodytite_title' => null,
                'bodytite_description' => null,
                'bodytite_image' => null,

                'facetite_title' => null,
                'facetite_description' => null,
                'facetite_image' => null,

                'accutite_title' => null,
                'accutite_description' => null,
                'accutite_image' => null,

                'dyevl_title' => null,
                'dyevl_description' => null,
                'dyevl_image' => null,

                'iv_drip_therapy_title' => null,
                'iv_drip_therapy_description' => null,
                'iv_drip_therapy_image' => null,

                'hormone_therapy_title' => null,
                'hormone_therapy_description' => null,
                'hormone_therapy_image' => null,

                'semaglutide_title' => null,
                'semaglutide_description' => null,
                'semaglutide_image' => null,

                'laser_hair_removal_title' => null,
                'laser_hair_removal_description' => null,
                'laser_hair_removal_image' => null,

                'laser_tattoo_removal_title' => null,
                'laser_tattoo_removal_description' => null,
                'laser_tattoo_removal_image' => null,

                'nail_fungus_laser_treatment_title' => null,
                'nail_fungus_laser_treatment_description' => null,
                'nail_fungus_laser_treatment_image' => null,

                'hormone_replacement_therapy_title' => null,
                'hormone_replacement_therapy_description' => null,
                'hormone_replacement_therapy_image' => null,

                'skin_tag_removal_title' => "Say Goodbye to Skin Tags with Advanced Treatments",
                'skin_tag_removal_description' => "Skin tags are benign growths on the skin, often where skin rubs together. They can be removed through methods like cryotherapy or laser treatment. For safe removal, visit a local dermatology clinic for advice.",
                'skin_tag_removal_image' => "backend/images/skin_tag_removal.png",

                'alma_duo_title' => null,
                'alma_duo_description' => null,
                'alma_duo_image' => null,

                'co2_treatment_title'=> "CO2 Treatment & Technology at Estevez Aesthetics",
                'co2_treatment_description'=> "At Estevez Aesthetics, we understand that today’s patients want transformative   skin rejuvenation without the extended downtime. That’s why we offer the Tetra PRO CO2 laser, an advanced device delivering powerful 40W fractional resurfacing with precision and versatility. Featuring the award-winning CoolPeel® treatment and the innovative Moveo technology for smooth, in-motion application",
                'co2_treatment_image'=> null,

                'prp_hair_restoration_title' => null,
                'prp_hair_restoration_description' => null,
                'prp_hair_restoration_image' => null,
            ],
            [
                'sub_condition_treat_id' => 14,

                'botox_title' => null,
                'botox_description' => null,
                'botox_image' => null,

                'dysport_title' => null,
                'dysport_description' => null,
                'dysport_image' => null,

                'dermal_fillers_title' => null,
                'dermal_fillers_description' => null,
                'dermal_fillers_image' => null,

                'morpheus_title' => "Understanding Stubborn Body Fat",
                'morpheus_description' => "Stubborn body fat is often characterized by a higher density of alpha-2 adrenergic receptors, which inhibit fat release, and a lower density of beta-adrenergic receptors, which promote fat release.",
                'morpheus_image' =>"backend/images/body_tite.png",

                'tetra_co2_title' => null,
                'tetra_co2_description' => null,
                'tetra_co2_image' => null,


                'clear_lift_title' =>null,
                'clear_lift_description' => null,
                'clear_lift_image' =>null,

                'microneedling_title' => null,
                'microneedling_description' => null,
                'microneedling_image' =>null,


                'opus_plasma_title' => null,
                'opus_plasma_description' => null,
                'opus_plasma_image' => null,

                'chemical_peels_title' =>null,
                'chemical_peels_description' =>null ,
                'chemical_peels_image' =>null,

                'custom_facials_title' => null,
                'custom_facials_description' => null,
                'custom_facials_image' => null,

                'bodytite_title' => "BodyTite",
                'bodytite_description' => "BodyTite is a revolutionary, minimally invasive body contouring procedure that uses radiofrequency-assisted lipolysis (RFAL) technology to tighten loose skin and remove stubborn fat. The treatment is designed to target various areas of the body, including the abdomen, arms, thighs, and flanks. At Estevez Aesthetics Medical Spa, we offer BodyTite treatments in Las Vegas, NV, to help you",
                'bodytite_image' => "backend/images/body_tite.png",

                'facetite_title' => null,
                'facetite_description' => null,
                'facetite_image' => null,

                'accutite_title' => null,
                'accutite_description' => null,
                'accutite_image' => null,

                'dyevl_title' => null,
                'dyevl_description' => null,
                'dyevl_image' => null,

                'iv_drip_therapy_title' => null,
                'iv_drip_therapy_description' => null,
                'iv_drip_therapy_image' => null,

                'hormone_therapy_title' => null,
                'hormone_therapy_description' => null,
                'hormone_therapy_image' => null,

                'semaglutide_title' => null,
                'semaglutide_description' => null,
                'semaglutide_image' => null,

                'laser_hair_removal_title' => null,
                'laser_hair_removal_description' => null,
                'laser_hair_removal_image' => null,

                'laser_tattoo_removal_title' => null,
                'laser_tattoo_removal_description' => null,
                'laser_tattoo_removal_image' => null,

                'nail_fungus_laser_treatment_title' => null,
                'nail_fungus_laser_treatment_description' => null,
                'nail_fungus_laser_treatment_image' => null,

                'hormone_replacement_therapy_title' => null,
                'hormone_replacement_therapy_description' => null,
                'hormone_replacement_therapy_image' => null,

                'skin_tag_removal_title' => null,
                'skin_tag_removal_description' => null,
                'skin_tag_removal_image' => null,

                'alma_duo_title' => null,
                'alma_duo_description' => null,
                'alma_duo_image' => null,

                'co2_treatment_title'=> "CO2 Treatment & Technology at Estevez Aesthetics",
                'co2_treatment_description'=> "At Estevez Aesthetics, we understand that today’s patients want transformative   skin rejuvenation without the extended downtime. That’s why we offer the Tetra PRO CO2 laser, an advanced device delivering powerful 40W fractional resurfacing with precision and versatility. Featuring the award-winning CoolPeel® treatment and the innovative Moveo technology for smooth, in-motion application",
                'co2_treatment_image'=> null,

                'prp_hair_restoration_title' => null,
                'prp_hair_restoration_description' => null,
                'prp_hair_restoration_image' => null,

            ],
            [
                'sub_condition_treat_id' => 15,

                'botox_title' => null,
                'botox_description' => null,
                'botox_image' => null,

                'dysport_title' => null,
                'dysport_description' => null,
                'dysport_image' => null,

                'dermal_fillers_title' => null,
                'dermal_fillers_description' => null,
                'dermal_fillers_image' => null,

                'morpheus_title' => "Revive Your Skin with Morpheus8 Technology",
                'morpheus_description' => "Morpheus8 is a cutting-edge, minimally invasive skin treatment that combines microneedling with radiofrequency energy to repair and tighten the skin. Available at Estevez Aesthetics Medical Spa in Las Vegas, NV, this innovative procedure penetrates deep into the skin and fat to remodel and contour the face and body...",
                'morpheus_image' =>"backend/images/body_tite.png",

                'tetra_co2_title' => null,
                'tetra_co2_description' => null,
                'tetra_co2_image' => null,


                'clear_lift_title' =>null,
                'clear_lift_description' => null,
                'clear_lift_image' =>null,

                'microneedling_title' => null,
                'microneedling_description' => null,
                'microneedling_image' =>null,


                'opus_plasma_title' => null,
                'opus_plasma_description' => null,
                'opus_plasma_image' => null,

                'chemical_peels_title' =>null,
                'chemical_peels_description' =>null ,
                'chemical_peels_image' =>null,

                'custom_facials_title' => null,
                'custom_facials_description' => null,
                'custom_facials_image' => null,

                'bodytite_title' => "BodyTite",
                'bodytite_description' => "BodyTite is a revolutionary, minimally invasive body contouring procedure that uses radiofrequency-assisted lipolysis (RFAL) technology to tighten loose skin and remove stubborn fat. The treatment is designed to target various areas of the body, including the abdomen, arms, thighs, and flanks. At Estevez Aesthetics Medical Spa, we offer BodyTite treatments in Las Vegas, NV, to help you",
                'bodytite_image' => "backend/images/body_tite.png",

                'facetite_title' => null,
                'facetite_description' => null,
                'facetite_image' => null,

                'accutite_title' => null,
                'accutite_description' => null,
                'accutite_image' => null,

                'dyevl_title' => null,
                'dyevl_description' => null,
                'dyevl_image' => null,

                'iv_drip_therapy_title' => null,
                'iv_drip_therapy_description' => null,
                'iv_drip_therapy_image' => null,

                'hormone_therapy_title' => null,
                'hormone_therapy_description' => null,
                'hormone_therapy_image' => null,

                'semaglutide_title' => null,
                'semaglutide_description' => null,
                'semaglutide_image' => null,

                'laser_hair_removal_title' => null,
                'laser_hair_removal_description' => null,
                'laser_hair_removal_image' => null,

                'laser_tattoo_removal_title' => null,
                'laser_tattoo_removal_description' => null,
                'laser_tattoo_removal_image' => null,

                'nail_fungus_laser_treatment_title' => null,
                'nail_fungus_laser_treatment_description' => null,
                'nail_fungus_laser_treatment_image' => null,

                'hormone_replacement_therapy_title' => null,
                'hormone_replacement_therapy_description' => null,
                'hormone_replacement_therapy_image' => null,

                'skin_tag_removal_title' => null,
                'skin_tag_removal_description' => null,
                'skin_tag_removal_image' => null,

                'alma_duo_title' => null,
                'alma_duo_description' => null,
                'alma_duo_image' => null,

                'co2_treatment_title'=> "CO2 Treatment & Technology at Estevez Aesthetics",
                'co2_treatment_description'=> "At Estevez Aesthetics, we understand that today’s patients want transformative   skin rejuvenation without the extended downtime. That’s why we offer the Tetra PRO CO2 laser, an advanced device delivering powerful 40W fractional resurfacing with precision and versatility. Featuring the award-winning CoolPeel® treatment and the innovative Moveo technology for smooth, in-motion application",
                'co2_treatment_image'=> null,

                'prp_hair_restoration_title' => null,
                'prp_hair_restoration_description' => null,
                'prp_hair_restoration_image' => null,
            ],
            [
                'sub_condition_treat_id' => 16,

                'botox_title' => null,
                'botox_description' => null,
                'botox_image' => null,

                'dysport_title' => null,
                'dysport_description' => null,
                'dysport_image' => null,

                'dermal_fillers_title' => null,
                'dermal_fillers_description' => null,
                'dermal_fillers_image' => null,

                'morpheus_title' => "Revive Your Skin with Morpheus8 Technology",
                'morpheus_description' => "Morpheus8 is a cutting-edge, minimally invasive skin treatment that combines microneedling with radiofrequency energy to repair and tighten the skin. Available at Estevez Aesthetics Medical Spa in Las Vegas, NV, this innovative procedure penetrates deep into the skin and fat to remodel and contour the face and body...",
                'morpheus_image' =>"backend/images/body_tite.png",

                'tetra_co2_title' => null,
                'tetra_co2_description' => null,
                'tetra_co2_image' => null,


                'clear_lift_title' =>null,
                'clear_lift_description' => null,
                'clear_lift_image' =>null,

                'microneedling_title' => null,
                'microneedling_description' => null,
                'microneedling_image' =>null,


                'opus_plasma_title' => null,
                'opus_plasma_description' => null,
                'opus_plasma_image' => null,

                'chemical_peels_title' =>null,
                'chemical_peels_description' =>null ,
                'chemical_peels_image' =>null,

                'custom_facials_title' => null,
                'custom_facials_description' => null,
                'custom_facials_image' => null,

                'bodytite_title' => null,
                'bodytite_description' => null,
                'bodytite_image' => null,

                'facetite_title' => "Face Tite",
                'facetite_description' => "FaceTite is a revolutionary, minimally invasive treatment designed to tighten and rejuvenate the skin without extensive surgery. Using radiofrequency-assisted lipolysis (RFAL) technology, FaceTite delivers targeted energy to melt away fat and simultaneously tighten the skin. Estevez Aesthetics Medical Spa in Las Vegas, NV, is proud to offer FaceTite as a cutting-edge solution for those desiring a more youthful appearance.",
                'facetite_image' => "backend/images/face_tite.png",

                'accutite_title' => null,
                'accutite_description' => null,
                'accutite_image' => null,

                'dyevl_title' => null,
                'dyevl_description' => null,
                'dyevl_image' => null,

                'iv_drip_therapy_title' => null,
                'iv_drip_therapy_description' => null,
                'iv_drip_therapy_image' => null,

                'hormone_therapy_title' => null,
                'hormone_therapy_description' => null,
                'hormone_therapy_image' => null,

                'semaglutide_title' => null,
                'semaglutide_description' => null,
                'semaglutide_image' => null,

                'laser_hair_removal_title' => null,
                'laser_hair_removal_description' => null,
                'laser_hair_removal_image' => null,

                'laser_tattoo_removal_title' => null,
                'laser_tattoo_removal_description' => null,
                'laser_tattoo_removal_image' => null,

                'nail_fungus_laser_treatment_title' => null,
                'nail_fungus_laser_treatment_description' => null,
                'nail_fungus_laser_treatment_image' => null,

                'hormone_replacement_therapy_title' => null,
                'hormone_replacement_therapy_description' => null,
                'hormone_replacement_therapy_image' => null,

                'skin_tag_removal_title' => null,
                'skin_tag_removal_description' => null,
                'skin_tag_removal_image' => null,

                'alma_duo_title' => null,
                'alma_duo_description' => null,
                'alma_duo_image' => null,

                'co2_treatment_title'=> "CO2 Treatment & Technology at Estevez Aesthetics",
                'co2_treatment_description'=> "At Estevez Aesthetics, we understand that today’s patients want transformative   skin rejuvenation without the extended downtime. That’s why we offer the Tetra PRO CO2 laser, an advanced device delivering powerful 40W fractional resurfacing with precision and versatility. Featuring the award-winning CoolPeel® treatment and the innovative Moveo technology for smooth, in-motion application",
                'co2_treatment_image'=> null,

                'prp_hair_restoration_title' => null,
                'prp_hair_restoration_description' => null,
                'prp_hair_restoration_image' => null,
            ],
            [
                'sub_condition_treat_id' => 17,

                'botox_title' => null,
                'botox_description' => null,
                'botox_image' => null,

                'dysport_title' => null,
                'dysport_description' => null,
                'dysport_image' => null,

                'dermal_fillers_title' => "Enhance Your Natural Beauty with Dermal Fillers",
                'dermal_fillers_description' => "Fillers are injectable treatments designed to restore volume, smooth wrinkles, and enhance facial contours. At Estevez Aesthetics Medical Spa in Las Vegas, NV, we offer a range of fillers, including Restylane Contour, Restylane Defyne, and Restylane Lyft. These fillers work by injecting hyaluronic acid...",
                'dermal_fillers_image' => "backend/images/con_dermal.png",

                'morpheus_title' => "Revive Your Skin with Morpheus8 Technology",
                'morpheus_description' => "Morpheus8 is a cutting-edge, minimally invasive skin treatment that combines microneedling with radiofrequency energy to repair and tighten the skin. Available at Estevez Aesthetics Medical Spa in Las Vegas, NV, this innovative procedure penetrates deep into the skin and fat to remodel and contour the face and body...",
                'morpheus_image' =>"backend/images/body_tite.png",

                'tetra_co2_title' => null,
                'tetra_co2_description' => null,
                'tetra_co2_image' => null,


                'clear_lift_title' =>null,
                'clear_lift_description' => null,
                'clear_lift_image' =>null,

                'microneedling_title' => null,
                'microneedling_description' => null,
                'microneedling_image' =>null,


                'opus_plasma_title' => null,
                'opus_plasma_description' => null,
                'opus_plasma_image' => null,

                'chemical_peels_title' =>null,
                'chemical_peels_description' =>null ,
                'chemical_peels_image' =>null,

                'custom_facials_title' => null,
                'custom_facials_description' => null,
                'custom_facials_image' => null,

                'bodytite_title' => null,
                'bodytite_description' => null,
                'bodytite_image' => null,

                'facetite_title' => "Face Tite",
                'facetite_description' => "FaceTite is a revolutionary, minimally invasive treatment designed to tighten and rejuvenate the skin without extensive surgery. Using radiofrequency-assisted lipolysis (RFAL) technology, FaceTite delivers targeted energy to melt away fat and simultaneously tighten the skin. Estevez Aesthetics Medical Spa in Las Vegas, NV, is proud to offer FaceTite as a cutting-edge solution for those desiring a more youthful appearance.",
                'facetite_image' => "backend/images/face_tite.png",

                'accutite_title' => null,
                'accutite_description' => null,
                'accutite_image' => null,

                'dyevl_title' => null,
                'dyevl_description' => null,
                'dyevl_image' => null,

                'iv_drip_therapy_title' => null,
                'iv_drip_therapy_description' => null,
                'iv_drip_therapy_image' => null,

                'hormone_therapy_title' => null,
                'hormone_therapy_description' => null,
                'hormone_therapy_image' => null,

                'semaglutide_title' => null,
                'semaglutide_description' => null,
                'semaglutide_image' => null,

                'laser_hair_removal_title' => null,
                'laser_hair_removal_description' => null,
                'laser_hair_removal_image' => null,

                'laser_tattoo_removal_title' => null,
                'laser_tattoo_removal_description' => null,
                'laser_tattoo_removal_image' => null,

                'nail_fungus_laser_treatment_title' => null,
                'nail_fungus_laser_treatment_description' => null,
                'nail_fungus_laser_treatment_image' => null,

                'hormone_replacement_therapy_title' => null,
                'hormone_replacement_therapy_description' => null,
                'hormone_replacement_therapy_image' => null,

                'skin_tag_removal_title' => null,
                'skin_tag_removal_description' => null,
                'skin_tag_removal_image' => null,

                'alma_duo_title' => null,
                'alma_duo_description' => null,
                'alma_duo_image' => null,

                'co2_treatment_title'=> "CO2 Treatment & Technology at Estevez Aesthetics",
                'co2_treatment_description'=> "At Estevez Aesthetics, we understand that today’s patients want transformative   skin rejuvenation without the extended downtime. That’s why we offer the Tetra PRO CO2 laser, an advanced device delivering powerful 40W fractional resurfacing with precision and versatility. Featuring the award-winning CoolPeel® treatment and the innovative Moveo technology for smooth, in-motion application",
                'co2_treatment_image'=> null,

                'prp_hair_restoration_title' => null,
                'prp_hair_restoration_description' => null,
                'prp_hair_restoration_image' => null,
            ],
            [
                'sub_condition_treat_id' => 18,

                'botox_title' => null,
                'botox_description' => null,
                'botox_image' => null,

                'dysport_title' => null,
                'dysport_description' => null,
                'dysport_image' => null,

                'dermal_fillers_title' => null,
                'dermal_fillers_description' => null,
                'dermal_fillers_image' => null,

                'morpheus_title' => null,
                'morpheus_description' => null,
                'morpheus_image' =>null,

                'tetra_co2_title' => null,
                'tetra_co2_description' => null,
                'tetra_co2_image' => null,


                'clear_lift_title' =>"Clear Lift",
                'clear_lift_description' => "ClearLift is a skin rejuvenation treatment using advanced laser technology to improve texture and reduce aging signs. It targets the face, neck, and décolletage. At Estevez Aesthetics Medical Spa in Las Vegas, we offer ClearLift sessions to enhance your beauty without invasive procedures. Clients often see improvements shortly after treatment, with lasting results depending on skin care routines. Schedule your appointment online to discover ClearLift's effects.",
                'clear_lift_image' =>"backend/images/clear_lift.png",

                'microneedling_title' => null,
                'microneedling_description' => null,
                'microneedling_image' =>null,


                'opus_plasma_title' => null,
                'opus_plasma_description' => null,
                'opus_plasma_image' => null,

                'chemical_peels_title' =>null,
                'chemical_peels_description' =>null ,
                'chemical_peels_image' =>null,

                'custom_facials_title' => null,
                'custom_facials_description' => null,
                'custom_facials_image' => null,

                'bodytite_title' => null,
                'bodytite_description' => null,
                'bodytite_image' => null,

                'facetite_title' => null,
                'facetite_description' => null,
                'facetite_image' => null,

                'accutite_title' => null,
                'accutite_description' => null,
                'accutite_image' => null,

                'dyevl_title' => "Transform Your Look with Dye-VL's Hair Treatments",
                'dyevl_description' => "Dye-VL offers personalized skincare treatments designed to revitalize your complexion, tackle specific skin issues, and boost your natural radiance. Located in the heart of Miami, FL, we specialize in a range of custom facials, such as hydrating, anti-aging, and deep-cleansing therapies. Our facials incorporate premium ingredients and expert techniques to nourish your skin and ensure a vibrant, healthy glow.",
                'dyevl_image' => "backend/images/dye_vl.png",

                'iv_drip_therapy_title' => null,
                'iv_drip_therapy_description' => null,
                'iv_drip_therapy_image' => null,

                'hormone_therapy_title' => null,
                'hormone_therapy_description' => null,
                'hormone_therapy_image' => null,

                'semaglutide_title' => null,
                'semaglutide_description' => null,
                'semaglutide_image' => null,

                'laser_hair_removal_title' => null,
                'laser_hair_removal_description' => null,
                'laser_hair_removal_image' => null,

                'laser_tattoo_removal_title' => null,
                'laser_tattoo_removal_description' => null,
                'laser_tattoo_removal_image' => null,

                'nail_fungus_laser_treatment_title' => null,
                'nail_fungus_laser_treatment_description' => null,
                'nail_fungus_laser_treatment_image' => null,

                'hormone_replacement_therapy_title' => null,
                'hormone_replacement_therapy_description' => null,
                'hormone_replacement_therapy_image' => null,

                'skin_tag_removal_title' => null,
                'skin_tag_removal_description' => null,
                'skin_tag_removal_image' => null,

                'alma_duo_title' => null,
                'alma_duo_description' => null,
                'alma_duo_image' => null,

                'co2_treatment_title'=> "CO2 Treatment & Technology at Estevez Aesthetics",
                'co2_treatment_description'=> "At Estevez Aesthetics, we understand that today’s patients want transformative   skin rejuvenation without the extended downtime. That’s why we offer the Tetra PRO CO2 laser, an advanced device delivering powerful 40W fractional resurfacing with precision and versatility. Featuring the award-winning CoolPeel® treatment and the innovative Moveo technology for smooth, in-motion application",
                'co2_treatment_image'=> null,

                'prp_hair_restoration_title' => null,
                'prp_hair_restoration_description' => null,
                'prp_hair_restoration_image' => null,
            ],
            [
                'sub_condition_treat_id' => 19,

                'botox_title' => null,
                'botox_description' => null,
                'botox_image' => null,

                'dysport_title' => null,
                'dysport_description' => null,
                'dysport_image' => null,

                'dermal_fillers_title' => null,
                'dermal_fillers_description' => null,
                'dermal_fillers_image' => null,

                'morpheus_title' => null,
                'morpheus_description' => null,
                'morpheus_image' =>null,

                'tetra_co2_title' => "Transform Your Skin with Tetra CO2 Technology",
                'tetra_co2_description' => "Tetra CO2 is an advanced, minimally invasive skin therapy that utilizes carbon dioxide laser technology to rejuvenate and tighten the skin. Offered at Radiant Glow Aesthetic Clinic in Miami, FL, this state-of-the-art procedure effectively targets the deeper layers of the skin, promoting collagen production and enhancing the overall contour of the face and body.",
                'tetra_co2_image' => "backend/images/tetra_co2.png",


                'clear_lift_title' =>"Clear Lift",
                'clear_lift_description' => "ClearLift is a skin rejuvenation treatment using advanced laser technology to improve texture and reduce aging signs. It targets the face, neck, and décolletage. At Estevez Aesthetics Medical Spa in Las Vegas, we offer ClearLift sessions to enhance your beauty without invasive procedures. Clients often see improvements shortly after treatment, with lasting results depending on skin care routines. Schedule your appointment online to discover ClearLift's effects.",
                'clear_lift_image' =>"backend/images/clear_lift.png",

                'microneedling_title' => null,
                'microneedling_description' => null,
                'microneedling_image' =>null,


                'opus_plasma_title' => null,
                'opus_plasma_description' => null,
                'opus_plasma_image' => null,

                'chemical_peels_title' =>null,
                'chemical_peels_description' =>null ,
                'chemical_peels_image' =>null,

                'custom_facials_title' => null,
                'custom_facials_description' => null,
                'custom_facials_image' => null,

                'bodytite_title' => null,
                'bodytite_description' => null,
                'bodytite_image' => null,

                'facetite_title' => null,
                'facetite_description' => null,
                'facetite_image' => null,

                'accutite_title' => null,
                'accutite_description' => null,
                'accutite_image' => null,

                'dyevl_title' => "Transform Your Look with Dye-VL's Hair Treatments",
                'dyevl_description' => "Dye-VL offers personalized skincare treatments designed to revitalize your complexion, tackle specific skin issues, and boost your natural radiance. Located in the heart of Miami, FL, we specialize in a range of custom facials, such as hydrating, anti-aging, and deep-cleansing therapies. Our facials incorporate premium ingredients and expert techniques to nourish your skin and ensure a vibrant, healthy glow.",
                'dyevl_image' => "backend/images/dye_vl.png",

                'iv_drip_therapy_title' => null,
                'iv_drip_therapy_description' => null,
                'iv_drip_therapy_image' => null,

                'hormone_therapy_title' => null,
                'hormone_therapy_description' => null,
                'hormone_therapy_image' => null,

                'semaglutide_title' => null,
                'semaglutide_description' => null,
                'semaglutide_image' => null,

                'laser_hair_removal_title' => null,
                'laser_hair_removal_description' => null,
                'laser_hair_removal_image' => null,

                'laser_tattoo_removal_title' => null,
                'laser_tattoo_removal_description' => null,
                'laser_tattoo_removal_image' => null,

                'nail_fungus_laser_treatment_title' => null,
                'nail_fungus_laser_treatment_description' => null,
                'nail_fungus_laser_treatment_image' => null,

                'hormone_replacement_therapy_title' => null,
                'hormone_replacement_therapy_description' => null,
                'hormone_replacement_therapy_image' => null,

                'skin_tag_removal_title' => null,
                'skin_tag_removal_description' => null,
                'skin_tag_removal_image' => null,

                'alma_duo_title' => null,
                'alma_duo_description' => null,
                'alma_duo_image' => null,

                'co2_treatment_title'=> "CO2 Treatment & Technology at Estevez Aesthetics",
                'co2_treatment_description'=> "At Estevez Aesthetics, we understand that today’s patients want transformative   skin rejuvenation without the extended downtime. That’s why we offer the Tetra PRO CO2 laser, an advanced device delivering powerful 40W fractional resurfacing with precision and versatility. Featuring the award-winning CoolPeel® treatment and the innovative Moveo technology for smooth, in-motion application",
                'co2_treatment_image'=> null,


                'prp_hair_restoration_title' => null,
                'prp_hair_restoration_description' => null,
                'prp_hair_restoration_image' => null,
            ],
            [
                'sub_condition_treat_id' => 20,

                'botox_title' => null,
                'botox_description' => null,
                'botox_image' => null,

                'dysport_title' => null,
                'dysport_description' => null,
                'dysport_image' => null,

                'dermal_fillers_title' => null,
                'dermal_fillers_description' => null,
                'dermal_fillers_image' => null,

                'morpheus_title' => null,
                'morpheus_description' => null,
                'morpheus_image' =>null,

                'tetra_co2_title' => null,
                'tetra_co2_description' =>null,
                'tetra_co2_image' => null,


                'clear_lift_title' =>"Clear Lift",
                'clear_lift_description' => "ClearLift is a skin rejuvenation treatment using advanced laser technology to improve texture and reduce aging signs. It targets the face, neck, and décolletage. At Estevez Aesthetics Medical Spa in Las Vegas, we offer ClearLift sessions to enhance your beauty without invasive procedures. Clients often see improvements shortly after treatment, with lasting results depending on skin care routines. Schedule your appointment online to discover ClearLift's effects.",
                'clear_lift_image' =>"backend/images/clear_lift.png",

                'microneedling_title' => "Microneedling improves skin texture for a flawless look.",
                'microneedling_description' => "Microneedling is an innovative skincare treatment that addresses various skin concerns, including enlarged pores. This procedure involves using tiny needles to create micro-injuries in the skin, stimulating collagen production and promoting skin renewal. Factors like genetics, sun exposure, and aging can lead to enlarged pores, but microneedling can help minimize their appearance. Regular sessions can enhance skin texture and firmness, making it a popular choice for those seeking smoother, more radiant skin.",
                'microneedling_image' => "backend/images/con_micro.png",

                'opus_plasma_title' => "Opus Plasma",
                'opus_plasma_description' => "Plasma Skin Tightening is a revolutionary treatment that leverages the power of Alma’s Opus Plasma® technology to rejuvenate and tighten your skin. At Estevez Aesthetics in Las Vegas, NV, we specialize in this cutting-edge procedure that targets sagging skin, fine lines, and wrinkles by converting electrical...",
                'opus_plasma_image' => "backend/images/con_opus_plasma.png",

                'chemical_peels_title' =>"Revitalize Your Skin with Chemical Peels",
                'chemical_peels_description' =>"Botox is a cosmetic procedure that injects a purified protein into facial muscles for a smoother, youthful look. It temporarily blocks nerve signals, preventing muscle contractions, which diminishes fine lines and wrinkles around the forehead, eyes, and mouth. Many opt for Botox as a non-surgical way to enhance their appearance." ,
                'chemical_peels_image' =>"backend/images/clear_lift.png",

                'custom_facials_title' => null,
                'custom_facials_description' => null,
                'custom_facials_image' => null,

                'bodytite_title' => null,
                'bodytite_description' => null,
                'bodytite_image' => null,

                'facetite_title' => null,
                'facetite_description' => null,
                'facetite_image' => null,

                'accutite_title' => null,
                'accutite_description' => null,
                'accutite_image' => null,

                'dyevl_title' => null,
                'dyevl_description' => null,
                'dyevl_image' => null,

                'iv_drip_therapy_title' => null,
                'iv_drip_therapy_description' => null,
                'iv_drip_therapy_image' => null,

                'hormone_therapy_title' => null,
                'hormone_therapy_description' => null,
                'hormone_therapy_image' => null,

                'semaglutide_title' => null,
                'semaglutide_description' => null,
                'semaglutide_image' => null,

                'laser_hair_removal_title' => null,
                'laser_hair_removal_description' => null,
                'laser_hair_removal_image' => null,

                'laser_tattoo_removal_title' => null,
                'laser_tattoo_removal_description' => null,
                'laser_tattoo_removal_image' => null,

                'nail_fungus_laser_treatment_title' => null,
                'nail_fungus_laser_treatment_description' => null,
                'nail_fungus_laser_treatment_image' => null,

                'hormone_replacement_therapy_title' => null,
                'hormone_replacement_therapy_description' => null,
                'hormone_replacement_therapy_image' => null,

                'skin_tag_removal_title' => null,
                'skin_tag_removal_description' => null,
                'skin_tag_removal_image' => null,

                'alma_duo_title' => null,
                'alma_duo_description' => null,
                'alma_duo_image' => null,

                'co2_treatment_title'=> "CO2 Treatment & Technology at Estevez Aesthetics",
                'co2_treatment_description'=> "At Estevez Aesthetics, we understand that today’s patients want transformative   skin rejuvenation without the extended downtime. That’s why we offer the Tetra PRO CO2 laser, an advanced device delivering powerful 40W fractional resurfacing with precision and versatility. Featuring the award-winning CoolPeel® treatment and the innovative Moveo technology for smooth, in-motion application",
                'co2_treatment_image'=> null,

                'prp_hair_restoration_title' => null,
                'prp_hair_restoration_description' => null,
                'prp_hair_restoration_image' => null,
            ],

             [
                'sub_condition_treat_id' => 21,

                'botox_title' => null,
                'botox_description' => null,
                'botox_image' => null,

                'dysport_title' => null,
                'dysport_description' => null,
                'dysport_image' => null,

                'dermal_fillers_title' => null,
                'dermal_fillers_description' => null,
                'dermal_fillers_image' => null,

                'morpheus_title' => null,
                'morpheus_description' => null,
                'morpheus_image' =>null,

                'tetra_co2_title' => null,
                'tetra_co2_description' => null,
                'tetra_co2_image' => null,


                'clear_lift_title' =>null,
                'clear_lift_description' =>null,
                'clear_lift_image' =>null,

                'microneedling_title' => null,
                'microneedling_description' => null,
                'microneedling_image' =>null,


                'opus_plasma_title' => null,
                'opus_plasma_description' => null,
                'opus_plasma_image' => null,

                'chemical_peels_title' =>null,
                'chemical_peels_description' =>null ,
                'chemical_peels_image' =>null,

                'custom_facials_title' => null,
                'custom_facials_description' => null,
                'custom_facials_image' => null,

                'bodytite_title' => null,
                'bodytite_description' => null,
                'bodytite_image' => null,

                'facetite_title' => null,
                'facetite_description' => null,
                'facetite_image' => null,

                'accutite_title' => null,
                'accutite_description' => null,
                'accutite_image' => null,

                'dyevl_title' => "Transform Your Look with Dye-VL's Hair Treatments",
                'dyevl_description' => "Dye-VL offers personalized skincare treatments designed to revitalize your complexion, tackle specific skin issues, and boost your natural radiance. Located in the heart of Miami, FL, we specialize in a range of custom facials, such as hydrating, anti-aging, and deep-cleansing therapies. Our facials incorporate premium ingredients and expert techniques to nourish your skin and ensure a vibrant, healthy glow.",
                'dyevl_image' => "backend/images/dye_vl.png",

                'iv_drip_therapy_title' => null,
                'iv_drip_therapy_description' => null,
                'iv_drip_therapy_image' => null,

                'hormone_therapy_title' => null,
                'hormone_therapy_description' => null,
                'hormone_therapy_image' => null,

                'semaglutide_title' => null,
                'semaglutide_description' => null,
                'semaglutide_image' => null,

                'laser_hair_removal_title' => null,
                'laser_hair_removal_description' => null,
                'laser_hair_removal_image' => null,

                'laser_tattoo_removal_title' => null,
                'laser_tattoo_removal_description' => null,
                'laser_tattoo_removal_image' => null,

                'nail_fungus_laser_treatment_title' => null,
                'nail_fungus_laser_treatment_description' => null,
                'nail_fungus_laser_treatment_image' => null,

                'hormone_replacement_therapy_title' => null,
                'hormone_replacement_therapy_description' => null,
                'hormone_replacement_therapy_image' => null,

                'skin_tag_removal_title' => null,
                'skin_tag_removal_description' => null,
                'skin_tag_removal_image' => null,

                'alma_duo_title' => null,
                'alma_duo_description' => null,
                'alma_duo_image' => null,

                'co2_treatment_title'=> "CO2 Treatment & Technology at Estevez Aesthetics",
                'co2_treatment_description'=> "At Estevez Aesthetics, we understand that today’s patients want transformative   skin rejuvenation without the extended downtime. That’s why we offer the Tetra PRO CO2 laser, an advanced device delivering powerful 40W fractional resurfacing with precision and versatility. Featuring the award-winning CoolPeel® treatment and the innovative Moveo technology for smooth, in-motion application",
                'co2_treatment_image'=> null,

                'prp_hair_restoration_title' => null,
                'prp_hair_restoration_description' => null,
                'prp_hair_restoration_image' => null,
            ],
             [
                'sub_condition_treat_id' => 22,

                'botox_title' => null,
                'botox_description' => null,
                'botox_image' => null,

                'dysport_title' => null,
                'dysport_description' => null,
                'dysport_image' => null,

                'dermal_fillers_title' => null,
                'dermal_fillers_description' => null,
                'dermal_fillers_image' => null,

                'morpheus_title' => null,
                'morpheus_description' => null,
                'morpheus_image' =>null,

                'tetra_co2_title' => null,
                'tetra_co2_description' => null,
                'tetra_co2_image' => null,


                'clear_lift_title' =>null,
                'clear_lift_description' =>null,
                'clear_lift_image' =>null,

                'microneedling_title' => null,
                'microneedling_description' => null,
                'microneedling_image' =>null,


                'opus_plasma_title' => null,
                'opus_plasma_description' => null,
                'opus_plasma_image' => null,

                'chemical_peels_title' =>null,
                'chemical_peels_description' =>null ,
                'chemical_peels_image' =>null,

                'custom_facials_title' => null,
                'custom_facials_description' => null,
                'custom_facials_image' => null,

                'bodytite_title' => null,
                'bodytite_description' => null,
                'bodytite_image' => null,

                'facetite_title' => null,
                'facetite_description' => null,
                'facetite_image' => null,

                'accutite_title' => null,
                'accutite_description' => null,
                'accutite_image' => null,

                'dyevl_title' => "Transform Your Look with Dye-VL's Hair Treatments",
                'dyevl_description' => "Dye-VL offers personalized skincare treatments designed to revitalize your complexion, tackle specific skin issues, and boost your natural radiance. Located in the heart of Miami, FL, we specialize in a range of custom facials, such as hydrating, anti-aging, and deep-cleansing therapies. Our facials incorporate premium ingredients and expert techniques to nourish your skin and ensure a vibrant, healthy glow.",
                'dyevl_image' => "backend/images/dye_vl.png",

                'iv_drip_therapy_title' => null,
                'iv_drip_therapy_description' => null,
                'iv_drip_therapy_image' => null,

                'hormone_therapy_title' => null,
                'hormone_therapy_description' => null,
                'hormone_therapy_image' => null,

                'semaglutide_title' => null,
                'semaglutide_description' => null,
                'semaglutide_image' => null,

                'laser_hair_removal_title' => null,
                'laser_hair_removal_description' => null,
                'laser_hair_removal_image' => null,

                'laser_tattoo_removal_title' => null,
                'laser_tattoo_removal_description' => null,
                'laser_tattoo_removal_image' => null,

                'nail_fungus_laser_treatment_title' => null,
                'nail_fungus_laser_treatment_description' => null,
                'nail_fungus_laser_treatment_image' => null,

                'hormone_replacement_therapy_title' => null,
                'hormone_replacement_therapy_description' => null,
                'hormone_replacement_therapy_image' => null,

                'skin_tag_removal_title' => null,
                'skin_tag_removal_description' => null,
                'skin_tag_removal_image' => null,

                'alma_duo_title' => null,
                'alma_duo_description' => null,
                'alma_duo_image' => null,

                'co2_treatment_title'=> "CO2 Treatment & Technology at Estevez Aesthetics",
                'co2_treatment_description'=> "At Estevez Aesthetics, we understand that today’s patients want transformative   skin rejuvenation without the extended downtime. That’s why we offer the Tetra PRO CO2 laser, an advanced device delivering powerful 40W fractional resurfacing with precision and versatility. Featuring the award-winning CoolPeel® treatment and the innovative Moveo technology for smooth, in-motion application",
                'co2_treatment_image'=> null,

                'prp_hair_restoration_title' => null,
                'prp_hair_restoration_description' => null,
                'prp_hair_restoration_image' => null,
            ],
            [
                'sub_condition_treat_id' => 23,

                'botox_title' => null,
                'botox_description' => null,
                'botox_image' => null,

                'dysport_title' => null,
                'dysport_description' => null,
                'dysport_image' => null,

                'dermal_fillers_title' => null,
                'dermal_fillers_description' => null,
                'dermal_fillers_image' => null,

                'morpheus_title' => null,
                'morpheus_description' => null,
                'morpheus_image' =>null,

                'tetra_co2_title' => null,
                'tetra_co2_description' => null,
                'tetra_co2_image' => null,

                'clear_lift_title' =>null,
                'clear_lift_description' =>null,
                'clear_lift_image' =>null,

                'microneedling_title' => null,
                'microneedling_description' => null,
                'microneedling_image' =>null,

                'opus_plasma_title' => null,
                'opus_plasma_description' => null,
                'opus_plasma_image' => null,

                'chemical_peels_title' =>null,
                'chemical_peels_description' =>null ,
                'chemical_peels_image' =>null,

                'custom_facials_title' => null,
                'custom_facials_description' => null,
                'custom_facials_image' => null,

                'bodytite_title' => null,
                'bodytite_description' => null,
                'bodytite_image' => null,

                'facetite_title' => null,
                'facetite_description' => null,
                'facetite_image' => null,

                'accutite_title' => null,
                'accutite_description' => null,
                'accutite_image' => null,

                'dyevl_title' => null,
                'dyevl_description' => null,
                'dyevl_image' => null,

                'iv_drip_therapy_title' => null,
                'iv_drip_therapy_description' => null,
                'iv_drip_therapy_image' => null,

                'hormone_therapy_title' => null,
                'hormone_therapy_description' => null,
                'hormone_therapy_image' => null,

                'semaglutide_title' => null,
                'semaglutide_description' => null,
                'semaglutide_image' => null,

                'laser_hair_removal_title' => null,
                'laser_hair_removal_description' => null,
                'laser_hair_removal_image' => null,

                'laser_tattoo_removal_title' => null,
                'laser_tattoo_removal_description' => null,
                'laser_tattoo_removal_image' => null,

                'nail_fungus_laser_treatment_title' => null,
                'nail_fungus_laser_treatment_description' => null,
                'nail_fungus_laser_treatment_image' => null,

                'hormone_replacement_therapy_title' => null,
                'hormone_replacement_therapy_description' => null,
                'hormone_replacement_therapy_image' => null,

                'skin_tag_removal_title' => "Say Goodbye to Skin Tags with Advanced Treatments",
                'skin_tag_removal_description' => "Skin tags are benign growths on the skin, often where skin rubs together. They can be removed through methods like cryotherapy or laser treatment. For safe removal, visit a local dermatology clinic for advice.",
                'skin_tag_removal_image' => "backend/images/tag_removal.png",

                'alma_duo_title' => null,
                'alma_duo_description' => null,
                'alma_duo_image' => null,

                'co2_treatment_title'=> "CO2 Treatment & Technology at Estevez Aesthetics",
                'co2_treatment_description'=> "At Estevez Aesthetics, we understand that today’s patients want transformative   skin rejuvenation without the extended downtime. That’s why we offer the Tetra PRO CO2 laser, an advanced device delivering powerful 40W fractional resurfacing with precision and versatility. Featuring the award-winning CoolPeel® treatment and the innovative Moveo technology for smooth, in-motion application",
                'co2_treatment_image'=> null,

                'prp_hair_restoration_title' => null,
                'prp_hair_restoration_description' => null,
                'prp_hair_restoration_image' => null,
            ],
            [
                'sub_condition_treat_id' => 24,

                'botox_title' => null,
                'botox_description' => null,
                'botox_image' => null,

                'dysport_title' => null,
                'dysport_description' => null,
                'dysport_image' => null,

                'dermal_fillers_title' => null,
                'dermal_fillers_description' => null,
                'dermal_fillers_image' => null,

                'morpheus_title' => null,
                'morpheus_description' => null,
                'morpheus_image' =>null,

                'tetra_co2_title' => null,
                'tetra_co2_description' => null,
                'tetra_co2_image' => null,

                'clear_lift_title' =>null,
                'clear_lift_description' =>null,
                'clear_lift_image' =>null,

                'microneedling_title' => null,
                'microneedling_description' => null,
                'microneedling_image' =>null,

                'opus_plasma_title' => null,
                'opus_plasma_description' => null,
                'opus_plasma_image' => null,

                'chemical_peels_title' =>null,
                'chemical_peels_description' =>null ,
                'chemical_peels_image' =>null,

                'custom_facials_title' => null,
                'custom_facials_description' => null,
                'custom_facials_image' => null,

                'bodytite_title' => null,
                'bodytite_description' => null,
                'bodytite_image' => null,

                'facetite_title' => null,
                'facetite_description' => null,
                'facetite_image' => null,

                'accutite_title' => null,
                'accutite_description' => null,
                'accutite_image' => null,

                'dyevl_title' => null,
                'dyevl_description' => null,
                'dyevl_image' => null,

                'iv_drip_therapy_title' => null,
                'iv_drip_therapy_description' => null,
                'iv_drip_therapy_image' => null,

                'hormone_therapy_title' => null,
                'hormone_therapy_description' => null,
                'hormone_therapy_image' => null,

                'semaglutide_title' => null,
                'semaglutide_description' => null,
                'semaglutide_image' => null,

                'laser_hair_removal_title' => null,
                'laser_hair_removal_description' => null,
                'laser_hair_removal_image' => null,

                'laser_tattoo_removal_title' => null,
                'laser_tattoo_removal_description' => null,
                'laser_tattoo_removal_image' => null,

                'nail_fungus_laser_treatment_title' => null,
                'nail_fungus_laser_treatment_description' => null,
                'nail_fungus_laser_treatment_image' => null,

                'hormone_replacement_therapy_title' => null,
                'hormone_replacement_therapy_description' => null,
                'hormone_replacement_therapy_image' => null,

                'skin_tag_removal_title' => "Say Goodbye to Skin Tags with Advanced Treatments",
                'skin_tag_removal_description' => "Skin tags are benign growths on the skin, often where skin rubs together. They can be removed through methods like cryotherapy or laser treatment. For safe removal, visit a local dermatology clinic for advice.",
                'skin_tag_removal_image' => "backend/images/tag_removal.png",

                'alma_duo_title' => null,
                'alma_duo_description' => null,
                'alma_duo_image' => null,

                'co2_treatment_title'=> "CO2 Treatment & Technology at Estevez Aesthetics",
                'co2_treatment_description'=> "At Estevez Aesthetics, we understand that today’s patients want transformative   skin rejuvenation without the extended downtime. That’s why we offer the Tetra PRO CO2 laser, an advanced device delivering powerful 40W fractional resurfacing with precision and versatility. Featuring the award-winning CoolPeel® treatment and the innovative Moveo technology for smooth, in-motion application",
                'co2_treatment_image'=> null,

                'prp_hair_restoration_title' => null,
                'prp_hair_restoration_description' => null,
                'prp_hair_restoration_image' => null,
            ],
            [
                'sub_condition_treat_id' => 25,

                'botox_title' => null,
                'botox_description' => null,
                'botox_image' => null,

                'dysport_title' => null,
                'dysport_description' => null,
                'dysport_image' => null,

                'dermal_fillers_title' => null,
                'dermal_fillers_description' => null,
                'dermal_fillers_image' => null,

                'morpheus_title' => null,
                'morpheus_description' => null,
                'morpheus_image' =>null,

                'clear_lift_title' =>null,
                'clear_lift_description' =>null,
                'clear_lift_image' =>null,

                'microneedling_title' => null,
                'microneedling_description' => null,
                'microneedling_image' =>null,

                'opus_plasma_title' => "Opus Plasma",
                'opus_plasma_description' => "Plasma Skin Tightening is a revolutionary treatment that leverages the power of Alma’s Opus Plasma® technology to rejuvenate and tighten your skin. At Estevez Aesthetics in Las Vegas, NV, we specialize in this cutting-edge procedure that targets sagging skin, fine lines, and wrinkles by converting electrical...",
                'opus_plasma_image' => "backend/images/con_opus_plasma.png",

                'tetra_co2_title' => "Transform Your Skin with Tetra CO2 Technology",
                'tetra_co2_description' => "Tetra CO2 is an advanced, minimally invasive skin therapy that utilizes carbon dioxide laser technology to rejuvenate and tighten the skin. Offered at Radiant Glow Aesthetic Clinic in Miami, FL, this state-of-the-art procedure effectively targets the deeper layers of the skin, promoting collagen production and enhancing the overall contour of the face and body.",
                'tetra_co2_image' => "backend/images/tetra_co2.png",

                'chemical_peels_title' =>null,
                'chemical_peels_description' =>null ,
                'chemical_peels_image' =>null,

                'custom_facials_title' => null,
                'custom_facials_description' => null,
                'custom_facials_image' => null,

                'bodytite_title' => null,
                'bodytite_description' => null,
                'bodytite_image' => null,

                'facetite_title' => null,
                'facetite_description' => null,
                'facetite_image' => null,

                'accutite_title' => null,
                'accutite_description' => null,
                'accutite_image' => null,

                'dyevl_title' => null,
                'dyevl_description' => null,
                'dyevl_image' => null,

                'iv_drip_therapy_title' => null,
                'iv_drip_therapy_description' => null,
                'iv_drip_therapy_image' => null,

                'hormone_therapy_title' => null,
                'hormone_therapy_description' => null,
                'hormone_therapy_image' => null,

                'semaglutide_title' => null,
                'semaglutide_description' => null,
                'semaglutide_image' => null,

                'laser_hair_removal_title' => null,
                'laser_hair_removal_description' => null,
                'laser_hair_removal_image' => null,

                'laser_tattoo_removal_title' => null,
                'laser_tattoo_removal_description' => null,
                'laser_tattoo_removal_image' => null,

                'nail_fungus_laser_treatment_title' => null,
                'nail_fungus_laser_treatment_description' => null,
                'nail_fungus_laser_treatment_image' => null,

                'hormone_replacement_therapy_title' => null,
                'hormone_replacement_therapy_description' => null,
                'hormone_replacement_therapy_image' => null,

                'skin_tag_removal_title' => null,
                'skin_tag_removal_description' => null,
                'skin_tag_removal_image' => null,

                'alma_duo_title' => null,
                'alma_duo_description' => null,
                'alma_duo_image' => null,

                'co2_treatment_title'=> "CO2 Treatment & Technology at Estevez Aesthetics",
                'co2_treatment_description'=> "At Estevez Aesthetics, we understand that today’s patients want transformative   skin rejuvenation without the extended downtime. That’s why we offer the Tetra PRO CO2 laser, an advanced device delivering powerful 40W fractional resurfacing with precision and versatility. Featuring the award-winning CoolPeel® treatment and the innovative Moveo technology for smooth, in-motion application",
                'co2_treatment_image'=> null,

                'prp_hair_restoration_title' => null,
                'prp_hair_restoration_description' => null,
                'prp_hair_restoration_image' => null,
            ],
            [
                'sub_condition_treat_id' => 26,

                'botox_title' => null,
                'botox_description' => null,
                'botox_image' => null,

                'dysport_title' => null,
                'dysport_description' => null,
                'dysport_image' => null,

                'dermal_fillers_title' => null,
                'dermal_fillers_description' => null,
                'dermal_fillers_image' => null,

                'morpheus_title' => null,
                'morpheus_description' => null,
                'morpheus_image' =>null,

                'clear_lift_title' =>null,
                'clear_lift_description' =>null,
                'clear_lift_image' =>null,

                'microneedling_title' => null,
                'microneedling_description' => null,
                'microneedling_image' =>null,

                'opus_plasma_title' => null,
                'opus_plasma_description' => null,
                'opus_plasma_image' => null,

                'tetra_co2_title' => null,
                'tetra_co2_description' => null,
                'tetra_co2_image' => null,

                'chemical_peels_title' =>null,
                'chemical_peels_description' =>null ,
                'chemical_peels_image' =>null,

                'custom_facials_title' => null,
                'custom_facials_description' => null,
                'custom_facials_image' => null,

                'bodytite_title' => null,
                'bodytite_description' => null,
                'bodytite_image' => null,

                'facetite_title' => null,
                'facetite_description' => null,
                'facetite_image' => null,

                'accutite_title' => null,
                'accutite_description' => null,
                'accutite_image' => null,

                'dyevl_title' => null,
                'dyevl_description' => null,
                'dyevl_image' => null,

                'iv_drip_therapy_title' => null,
                'iv_drip_therapy_description' => null,
                'iv_drip_therapy_image' => null,

                'hormone_therapy_title' => null,
                'hormone_therapy_description' => null,
                'hormone_therapy_image' => null,

                'semaglutide_title' => null,
                'semaglutide_description' => null,
                'semaglutide_image' => null,

                'laser_hair_removal_title' => "Get Smooth Skin with Laser Hair Removal",
                'laser_hair_removal_description' => "Laser hair removal is a cutting-edge, non-invasive treatment designed to eliminate unwanted hair with precision. Available at Radiant Glow Aesthetic Clinic in Miami, FL, this innovative procedure uses advanced laser technology to target hair follicles, ensuring long-lasting smoothness while minimizing discomfort. Experience the benefits of reduced hair growth and enjoy a more confident you!",
                'laser_hair_removal_image' => "backend/images/hair_removal.png",

                'laser_tattoo_removal_title' => null,
                'laser_tattoo_removal_description' => null,
                'laser_tattoo_removal_image' => null,

                'nail_fungus_laser_treatment_title' => null,
                'nail_fungus_laser_treatment_description' => null,
                'nail_fungus_laser_treatment_image' => null,

                'hormone_replacement_therapy_title' => null,
                'hormone_replacement_therapy_description' => null,
                'hormone_replacement_therapy_image' => null,

                'skin_tag_removal_title' => null,
                'skin_tag_removal_description' => null,
                'skin_tag_removal_image' => null,

                'alma_duo_title' => null,
                'alma_duo_description' => null,
                'alma_duo_image' => null,

                'co2_treatment_title'=> "CO2 Treatment & Technology at Estevez Aesthetics",
                'co2_treatment_description'=> "At Estevez Aesthetics, we understand that today’s patients want transformative   skin rejuvenation without the extended downtime. That’s why we offer the Tetra PRO CO2 laser, an advanced device delivering powerful 40W fractional resurfacing with precision and versatility. Featuring the award-winning CoolPeel® treatment and the innovative Moveo technology for smooth, in-motion application",
                'co2_treatment_image'=> null,

                'prp_hair_restoration_title' => null,
                'prp_hair_restoration_description' => null,
                'prp_hair_restoration_image' => null,
            ],
            [
                'sub_condition_treat_id' => 27,

                'botox_title' => null,
                'botox_description' => null,
                'botox_image' => null,

                'dysport_title' => null,
                'dysport_description' => null,
                'dysport_image' => null,

                'dermal_fillers_title' => null,
                'dermal_fillers_description' => null,
                'dermal_fillers_image' => null,

                'morpheus_title' => null,
                'morpheus_description' => null,
                'morpheus_image' =>null,

                'clear_lift_title' =>null,
                'clear_lift_description' =>null,
                'clear_lift_image' =>null,

                'microneedling_title' => null,
                'microneedling_description' => null,
                'microneedling_image' =>null,

                'opus_plasma_title' => null,
                'opus_plasma_description' => null,
                'opus_plasma_image' => null,

                'tetra_co2_title' => null,
                'tetra_co2_description' => null,
                'tetra_co2_image' => null,

                'chemical_peels_title' =>null,
                'chemical_peels_description' =>null ,
                'chemical_peels_image' =>null,

                'custom_facials_title' => null,
                'custom_facials_description' => null,
                'custom_facials_image' => null,

                'bodytite_title' => null,
                'bodytite_description' => null,
                'bodytite_image' => null,

                'facetite_title' => null,
                'facetite_description' => null,
                'facetite_image' => null,

                'accutite_title' => null,
                'accutite_description' => null,
                'accutite_image' => null,

                'dyevl_title' => null,
                'dyevl_description' => null,
                'dyevl_image' => null,

                'iv_drip_therapy_title' => null,
                'iv_drip_therapy_description' => null,
                'iv_drip_therapy_image' => null,

                'hormone_therapy_title' => null,
                'hormone_therapy_description' => null,
                'hormone_therapy_image' => null,

                'semaglutide_title' => null,
                'semaglutide_description' => null,
                'semaglutide_image' => null,

                'laser_hair_removal_title' => null,
                'laser_hair_removal_description' => null,
                'laser_hair_removal_image' => null,

                'laser_tattoo_removal_title' => "Achieve Flawless Skin with Laser Tattoo Removal",
                'laser_tattoo_removal_description' => "Laser tattoo removal is a non-invasive procedure that effectively erases unwanted tattoos. At Radiant Glow Aesthetic Clinic in Miami, FL, advanced laser technology breaks down ink particles, minimizing discomfort and promoting fading. Embrace a fresh start and regain your skin's natural look!",
                'laser_tattoo_removal_image' => "backend/images/tatto_removal.png",

                'nail_fungus_laser_treatment_title' => null,
                'nail_fungus_laser_treatment_description' => null,
                'nail_fungus_laser_treatment_image' => null,

                'hormone_replacement_therapy_title' => null,
                'hormone_replacement_therapy_description' => null,
                'hormone_replacement_therapy_image' => null,

                'skin_tag_removal_title' => null,
                'skin_tag_removal_description' => null,
                'skin_tag_removal_image' => null,

                'alma_duo_title' => null,
                'alma_duo_description' => null,
                'alma_duo_image' => null,

                'co2_treatment_title'=> "CO2 Treatment & Technology at Estevez Aesthetics",
                'co2_treatment_description'=> "At Estevez Aesthetics, we understand that today’s patients want transformative   skin rejuvenation without the extended downtime. That’s why we offer the Tetra PRO CO2 laser, an advanced device delivering powerful 40W fractional resurfacing with precision and versatility. Featuring the award-winning CoolPeel® treatment and the innovative Moveo technology for smooth, in-motion application",
                'co2_treatment_image'=> null,

                'prp_hair_restoration_title' => null,
                'prp_hair_restoration_description' => null,
                'prp_hair_restoration_image' => null,
            ],
            [
                'sub_condition_treat_id' => 28,

                'botox_title' => null,
                'botox_description' => null,
                'botox_image' => null,

                'dysport_title' => null,
                'dysport_description' => null,
                'dysport_image' => null,

                'dermal_fillers_title' => null,
                'dermal_fillers_description' => null,
                'dermal_fillers_image' => null,

                'morpheus_title' => null,
                'morpheus_description' => null,
                'morpheus_image' =>null,

                'clear_lift_title' =>null,
                'clear_lift_description' =>null,
                'clear_lift_image' =>null,

                'microneedling_title' => null,
                'microneedling_description' => null,
                'microneedling_image' =>null,

                'opus_plasma_title' => null,
                'opus_plasma_description' => null,
                'opus_plasma_image' => null,

                'tetra_co2_title' => null,
                'tetra_co2_description' => null,
                'tetra_co2_image' => null,

                'chemical_peels_title' =>null,
                'chemical_peels_description' =>null ,
                'chemical_peels_image' =>null,

                'custom_facials_title' => null,
                'custom_facials_description' => null,
                'custom_facials_image' => null,

                'bodytite_title' => null,
                'bodytite_description' => null,
                'bodytite_image' => null,

                'facetite_title' => null,
                'facetite_description' => null,
                'facetite_image' => null,

                'accutite_title' => null,
                'accutite_description' => null,
                'accutite_image' => null,

                'dyevl_title' => null,
                'dyevl_description' => null,
                'dyevl_image' => null,

                'iv_drip_therapy_title' => null,
                'iv_drip_therapy_description' => null,
                'iv_drip_therapy_image' => null,

                'hormone_therapy_title' => null,
                'hormone_therapy_description' => null,
                'hormone_therapy_image' => null,

                'semaglutide_title' => null,
                'semaglutide_description' => null,
                'semaglutide_image' => null,

                'laser_hair_removal_title' => null,
                'laser_hair_removal_description' => null,
                'laser_hair_removal_image' => null,

                'laser_tattoo_removal_title' => null,
                'laser_tattoo_removal_description' => null,
                'laser_tattoo_removal_image' => null,

                'nail_fungus_laser_treatment_title' => "Achieve Healthy Nails with Laser Fungus Treatment",
                'nail_fungus_laser_treatment_description' => "Laser fungus treatment is a non-invasive solution that effectively eliminates stubborn nail fungus. At Pure Nail Wellness Center in Orlando, FL, cutting-edge laser technology targets and destroys fungal infections, reducing discomfort and promoting healthy nail regrowth. Embrace a new beginning and restore your nails' natural beauty!",
                'nail_fungus_laser_treatment_image' => "backend/images/nail_fungus.png",

                'hormone_replacement_therapy_title' => null,
                'hormone_replacement_therapy_description' => null,
                'hormone_replacement_therapy_image' => null,

                'skin_tag_removal_title' => null,
                'skin_tag_removal_description' => null,
                'skin_tag_removal_image' => null,

                'alma_duo_title' => null,
                'alma_duo_description' => null,
                'alma_duo_image' => null,

                'co2_treatment_title'=> "CO2 Treatment & Technology at Estevez Aesthetics",
                'co2_treatment_description'=> "At Estevez Aesthetics, we understand that today’s patients want transformative   skin rejuvenation without the extended downtime. That’s why we offer the Tetra PRO CO2 laser, an advanced device delivering powerful 40W fractional resurfacing with precision and versatility. Featuring the award-winning CoolPeel® treatment and the innovative Moveo technology for smooth, in-motion application",
                'co2_treatment_image'=> null,

                'prp_hair_restoration_title' => null,
                'prp_hair_restoration_description' => null,
                'prp_hair_restoration_image' => null,
            ],
            [
                'sub_condition_treat_id' => 29,

                'botox_title' => null,
                'botox_description' => null,
                'botox_image' => null,

                'dysport_title' => null,
                'dysport_description' => null,
                'dysport_image' => null,

                'dermal_fillers_title' => null,
                'dermal_fillers_description' => null,
                'dermal_fillers_image' => null,

                'morpheus_title' => null,
                'morpheus_description' => null,
                'morpheus_image' =>null,

                'clear_lift_title' =>null,
                'clear_lift_description' =>null,
                'clear_lift_image' =>null,

                'microneedling_title' => null,
                'microneedling_description' => null,
                'microneedling_image' =>null,

                'opus_plasma_title' => null,
                'opus_plasma_description' => null,
                'opus_plasma_image' => null,

                'tetra_co2_title' => null,
                'tetra_co2_description' => null,
                'tetra_co2_image' => null,

                'chemical_peels_title' =>null,
                'chemical_peels_description' =>null ,
                'chemical_peels_image' =>null,

                'custom_facials_title' => null,
                'custom_facials_description' => null,
                'custom_facials_image' => null,

                'bodytite_title' => null,
                'bodytite_description' => null,
                'bodytite_image' => null,

                'facetite_title' => null,
                'facetite_description' => null,
                'facetite_image' => null,

                'accutite_title' => null,
                'accutite_description' => null,
                'accutite_image' => null,

                'dyevl_title' => null,
                'dyevl_description' => null,
                'dyevl_image' => null,

                'iv_drip_therapy_title' => "Revitalize Your Health with IV Drip Therapy",
                'iv_drip_therapy_description' => "IV Drip Therapy is a revolutionary, non-invasive treatment designed to enhance your wellness with precision. Offered at Vitality Wellness Center in San Diego, CA, this cutting-edge procedure utilizes advanced infusion technology to deliver essential nutrients directly into your bloodstream, promoting hydration and overall vitality. Discover the advantages of improved energy levels and embrace a healthier, more vibrant you!",
                'iv_drip_therapy_image' => "backend/images/iv_dip_therapy.png",

                'hormone_therapy_title' => "Revitalize Your Health with Hormone Therapy",
                'hormone_therapy_description' => "Hormone Therapy is a groundbreaking, non-invasive treatment aimed at enhancing your wellness with precision. Available at Vitality Wellness Center in San Diego, CA, this innovative procedure employs advanced techniques to restore hormonal balance, promoting vitality and overall well-being. Experience the benefits of increased energy levels and embrace a healthier, more vibrant version of yourself!",
                'hormone_therapy_image' => "backend/images/hormone_therapy.png",

                'semaglutide_title' => null,
                'semaglutide_description' => null,
                'semaglutide_image' => null,

                'laser_hair_removal_title' => null,
                'laser_hair_removal_description' => null,
                'laser_hair_removal_image' => null,

                'laser_tattoo_removal_title' => null,
                'laser_tattoo_removal_description' => null,
                'laser_tattoo_removal_image' => null,

                'nail_fungus_laser_treatment_title' => null,
                'nail_fungus_laser_treatment_description' => null,
                'nail_fungus_laser_treatment_image' => null,

                'hormone_replacement_therapy_title' => null,
                'hormone_replacement_therapy_description' => null,
                'hormone_replacement_therapy_image' => null,

                'skin_tag_removal_title' => null,
                'skin_tag_removal_description' => null,
                'skin_tag_removal_image' => null,

                'alma_duo_title' => null,
                'alma_duo_description' => null,
                'alma_duo_image' => null,

                'co2_treatment_title'=> "CO2 Treatment & Technology at Estevez Aesthetics",
                'co2_treatment_description'=> "At Estevez Aesthetics, we understand that today’s patients want transformative   skin rejuvenation without the extended downtime. That’s why we offer the Tetra PRO CO2 laser, an advanced device delivering powerful 40W fractional resurfacing with precision and versatility. Featuring the award-winning CoolPeel® treatment and the innovative Moveo technology for smooth, in-motion application",
                'co2_treatment_image'=> null,

                'prp_hair_restoration_title' => null,
                'prp_hair_restoration_description' => null,
                'prp_hair_restoration_image' => null,
            ],
            [
                'sub_condition_treat_id' => 30,

                'botox_title' => null,
                'botox_description' => null,
                'botox_image' => null,

                'dysport_title' => null,
                'dysport_description' => null,
                'dysport_image' => null,

                'dermal_fillers_title' => null,
                'dermal_fillers_description' => null,
                'dermal_fillers_image' => null,

                'morpheus_title' => null,
                'morpheus_description' => null,
                'morpheus_image' =>null,

                'clear_lift_title' =>null,
                'clear_lift_description' =>null,
                'clear_lift_image' =>null,

                'microneedling_title' => null,
                'microneedling_description' => null,
                'microneedling_image' =>null,

                'opus_plasma_title' => null,
                'opus_plasma_description' => null,
                'opus_plasma_image' => null,

                'tetra_co2_title' => null,
                'tetra_co2_description' => null,
                'tetra_co2_image' => null,

                'chemical_peels_title' =>null,
                'chemical_peels_description' =>null ,
                'chemical_peels_image' =>null,

                'custom_facials_title' => null,
                'custom_facials_description' => null,
                'custom_facials_image' => null,

                'bodytite_title' => null,
                'bodytite_description' => null,
                'bodytite_image' => null,

                'facetite_title' => null,
                'facetite_description' => null,
                'facetite_image' => null,

                'accutite_title' => null,
                'accutite_description' => null,
                'accutite_image' => null,

                'dyevl_title' => null,
                'dyevl_description' => null,
                'dyevl_image' => null,

                'iv_drip_therapy_title' => null,
                'iv_drip_therapy_description' => null,
                'iv_drip_therapy_image' => null,

                'hormone_therapy_title' => null,
                'hormone_therapy_description' => null,
                'hormone_therapy_image' => null,

                'semaglutide_title' => null,
                'semaglutide_description' => null,
                'semaglutide_image' => null,

                'laser_hair_removal_title' => null,
                'laser_hair_removal_description' => null,
                'laser_hair_removal_image' => null,

                'laser_tattoo_removal_title' => null,
                'laser_tattoo_removal_description' => null,
                'laser_tattoo_removal_image' => null,

                'nail_fungus_laser_treatment_title' => null,
                'nail_fungus_laser_treatment_description' => null,
                'nail_fungus_laser_treatment_image' => null,

                'hormone_replacement_therapy_title' => "Revitalize health with hormone therapy.",
                'hormone_replacement_therapy_description' => "Hormone Replacement Therapy is a groundbreaking, non-invasive treatment aimed at restoring your hormonal balance with precision. Available at Vitality Wellness Center in San Diego, CA, this innovative procedure employs advanced techniques to deliver essential hormones directly into your system, enhancing mood, energy, and overall well-being. Experience the benefits of renewed vitality and embrace a healthier, more vibrant you!",
                'hormone_replacement_therapy_image' => "backend/images/hormone_replace.png",

                'skin_tag_removal_title' => null,
                'skin_tag_removal_description' => null,
                'skin_tag_removal_image' => null,

                'alma_duo_title' => null,
                'alma_duo_description' => null,
                'alma_duo_image' => null,

                'co2_treatment_title'=> "CO2 Treatment & Technology at Estevez Aesthetics",
                'co2_treatment_description'=> "At Estevez Aesthetics, we understand that today’s patients want transformative   skin rejuvenation without the extended downtime. That’s why we offer the Tetra PRO CO2 laser, an advanced device delivering powerful 40W fractional resurfacing with precision and versatility. Featuring the award-winning CoolPeel® treatment and the innovative Moveo technology for smooth, in-motion application",
                'co2_treatment_image'=> null,

                'prp_hair_restoration_title' => null,
                'prp_hair_restoration_description' => null,
                'prp_hair_restoration_image' => null,
            ],
            [
                'sub_condition_treat_id' => 31,

                'botox_title' => null,
                'botox_description' => null,
                'botox_image' => null,

                'dysport_title' => null,
                'dysport_description' => null,
                'dysport_image' => null,

                'dermal_fillers_title' => null,
                'dermal_fillers_description' => null,
                'dermal_fillers_image' => null,

                'morpheus_title' => null,
                'morpheus_description' => null,
                'morpheus_image' =>null,

                'clear_lift_title' =>null,
                'clear_lift_description' =>null,
                'clear_lift_image' =>null,

                'microneedling_title' => null,
                'microneedling_description' => null,
                'microneedling_image' =>null,

                'opus_plasma_title' => null,
                'opus_plasma_description' => null,
                'opus_plasma_image' => null,

                'tetra_co2_title' => null,
                'tetra_co2_description' => null,
                'tetra_co2_image' => null,

                'chemical_peels_title' =>null,
                'chemical_peels_description' =>null ,
                'chemical_peels_image' =>null,

                'custom_facials_title' => null,
                'custom_facials_description' => null,
                'custom_facials_image' => null,

                'bodytite_title' => null,
                'bodytite_description' => null,
                'bodytite_image' => null,

                'facetite_title' => null,
                'facetite_description' => null,
                'facetite_image' => null,

                'accutite_title' => null,
                'accutite_description' => null,
                'accutite_image' => null,

                'dyevl_title' => null,
                'dyevl_description' => null,
                'dyevl_image' => null,

                'iv_drip_therapy_title' => null,
                'iv_drip_therapy_description' => null,
                'iv_drip_therapy_image' => null,

                'hormone_therapy_title' => null,
                'hormone_therapy_description' => null,
                'hormone_therapy_image' => null,

                'semaglutide_title' => null,
                'semaglutide_description' => null,
                'semaglutide_image' => null,

                'laser_hair_removal_title' => null,
                'laser_hair_removal_description' => null,
                'laser_hair_removal_image' => null,

                'laser_tattoo_removal_title' => null,
                'laser_tattoo_removal_description' => null,
                'laser_tattoo_removal_image' => null,

                'nail_fungus_laser_treatment_title' => null,
                'nail_fungus_laser_treatment_description' => null,
                'nail_fungus_laser_treatment_image' => null,

                'hormone_replacement_therapy_title' => "Revitalize health with hormone therapy.",
                'hormone_replacement_therapy_description' => "Hormone Replacement Therapy is a groundbreaking, non-invasive treatment aimed at restoring your hormonal balance with precision. Available at Vitality Wellness Center in San Diego, CA, this innovative procedure employs advanced techniques to deliver essential hormones directly into your system, enhancing mood, energy, and overall well-being. Experience the benefits of renewed vitality and embrace a healthier, more vibrant you!",
                'hormone_replacement_therapy_image' => "backend/images/hormone_replace.png",

                'skin_tag_removal_title' => null,
                'skin_tag_removal_description' => null,
                'skin_tag_removal_image' => null,

                'alma_duo_title' => null,
                'alma_duo_description' => null,
                'alma_duo_image' => null,

                'co2_treatment_title'=> "CO2 Treatment & Technology at Estevez Aesthetics",
                'co2_treatment_description'=> "At Estevez Aesthetics, we understand that today’s patients want transformative   skin rejuvenation without the extended downtime. That’s why we offer the Tetra PRO CO2 laser, an advanced device delivering powerful 40W fractional resurfacing with precision and versatility. Featuring the award-winning CoolPeel® treatment and the innovative Moveo technology for smooth, in-motion application",
                'co2_treatment_image'=> null,

                'prp_hair_restoration_title' => null,
                'prp_hair_restoration_description' => null,
                'prp_hair_restoration_image' => null,
            ],
            [
                'sub_condition_treat_id' => 32,

                'botox_title' => null,
                'botox_description' => null,
                'botox_image' => null,

                'dysport_title' => null,
                'dysport_description' => null,
                'dysport_image' => null,

                'dermal_fillers_title' => null,
                'dermal_fillers_description' => null,
                'dermal_fillers_image' => null,

                'morpheus_title' => null,
                'morpheus_description' => null,
                'morpheus_image' =>null,

                'clear_lift_title' =>null,
                'clear_lift_description' =>null,
                'clear_lift_image' =>null,

                'microneedling_title' => null,
                'microneedling_description' => null,
                'microneedling_image' =>null,

                'opus_plasma_title' => null,
                'opus_plasma_description' => null,
                'opus_plasma_image' => null,

                'tetra_co2_title' => null,
                'tetra_co2_description' => null,
                'tetra_co2_image' => null,

                'chemical_peels_title' =>null,
                'chemical_peels_description' =>null ,
                'chemical_peels_image' =>null,

                'custom_facials_title' => null,
                'custom_facials_description' => null,
                'custom_facials_image' => null,

                'bodytite_title' => null,
                'bodytite_description' => null,
                'bodytite_image' => null,

                'facetite_title' => null,
                'facetite_description' => null,
                'facetite_image' => null,

                'accutite_title' => null,
                'accutite_description' => null,
                'accutite_image' => null,

                'dyevl_title' => null,
                'dyevl_description' => null,
                'dyevl_image' => null,

                'iv_drip_therapy_title' => null,
                'iv_drip_therapy_description' => null,
                'iv_drip_therapy_image' => null,

               'hormone_therapy_title' => "Revitalize Your Health with Hormone Therapy",
                'hormone_therapy_description' => "Hormone Therapy is a groundbreaking, non-invasive treatment aimed at enhancing your wellness with precision. Available at Vitality Wellness Center in San Diego, CA, this innovative procedure employs advanced techniques to restore hormonal balance, promoting vitality and overall well-being. Experience the benefits of increased energy levels and embrace a healthier, more vibrant version of yourself!",
                'hormone_therapy_image' => "backend/images/hormone_therapy.png",

                'semaglutide_title' => null,
                'semaglutide_description' => null,
                'semaglutide_image' => null,

                'laser_hair_removal_title' => null,
                'laser_hair_removal_description' => null,
                'laser_hair_removal_image' => null,

                'laser_tattoo_removal_title' => null,
                'laser_tattoo_removal_description' => null,
                'laser_tattoo_removal_image' => null,

                'nail_fungus_laser_treatment_title' => null,
                'nail_fungus_laser_treatment_description' => null,
                'nail_fungus_laser_treatment_image' => null,

                'hormone_replacement_therapy_title' => null,
                'hormone_replacement_therapy_description' => null,
                'hormone_replacement_therapy_image' => null,

                'skin_tag_removal_title' => null,
                'skin_tag_removal_description' => null,
                'skin_tag_removal_image' => null,

                'alma_duo_title' => "Transform your wellness with Alma Duo.",
                'alma_duo_description' => "Alma Duo is a revolutionary, non-invasive treatment designed to enhance your hormonal balance with accuracy. Offered at Vitality Wellness Center in San Diego, CA, this cutting-edge procedure utilizes state-of-the-art techniques to deliver vital hormones directly into your body, boosting mood, energy, and overall health. Discover the advantages of revitalized energy and welcome a healthier, more dynamic version of yourself!",
                'alma_duo_image' => "backend/images/alma.png",

                'co2_treatment_title'=> "CO2 Treatment & Technology at Estevez Aesthetics",
                'co2_treatment_description'=> "At Estevez Aesthetics, we understand that today’s patients want transformative   skin rejuvenation without the extended downtime. That’s why we offer the Tetra PRO CO2 laser, an advanced device delivering powerful 40W fractional resurfacing with precision and versatility. Featuring the award-winning CoolPeel® treatment and the innovative Moveo technology for smooth, in-motion application",
                'co2_treatment_image'=> null,

                'prp_hair_restoration_title' => null,
                'prp_hair_restoration_description' => null,
                'prp_hair_restoration_image' => null,
            ],
            [
                'sub_condition_treat_id' => 33,

                'botox_title' => null,
                'botox_description' => null,
                'botox_image' => null,

                'dysport_title' => null,
                'dysport_description' => null,
                'dysport_image' => null,

                'dermal_fillers_title' => null,
                'dermal_fillers_description' => null,
                'dermal_fillers_image' => null,

                'morpheus_title' => null,
                'morpheus_description' => null,
                'morpheus_image' =>null,

                'clear_lift_title' =>null,
                'clear_lift_description' =>null,
                'clear_lift_image' =>null,

                'microneedling_title' => null,
                'microneedling_description' => null,
                'microneedling_image' =>null,

                'opus_plasma_title' => null,
                'opus_plasma_description' => null,
                'opus_plasma_image' => null,

                'tetra_co2_title' => null,
                'tetra_co2_description' => null,
                'tetra_co2_image' => null,

                'chemical_peels_title' =>null,
                'chemical_peels_description' =>null ,
                'chemical_peels_image' =>null,

                'custom_facials_title' => null,
                'custom_facials_description' => null,
                'custom_facials_image' => null,

                'bodytite_title' => null,
                'bodytite_description' => null,
                'bodytite_image' => null,

                'facetite_title' => null,
                'facetite_description' => null,
                'facetite_image' => null,

                'accutite_title' => null,
                'accutite_description' => null,
                'accutite_image' => null,

                'dyevl_title' => null,
                'dyevl_description' => null,
                'dyevl_image' => null,

                'iv_drip_therapy_title' => null,
                'iv_drip_therapy_description' => null,
                'iv_drip_therapy_image' => null,

               'hormone_therapy_title' => "Revitalize Your Health with Hormone Therapy",
                'hormone_therapy_description' => "Hormone Therapy is a groundbreaking, non-invasive treatment aimed at enhancing your wellness with precision. Available at Vitality Wellness Center in San Diego, CA, this innovative procedure employs advanced techniques to restore hormonal balance, promoting vitality and overall well-being. Experience the benefits of increased energy levels and embrace a healthier, more vibrant version of yourself!",
                'hormone_therapy_image' => "backend/images/hormone_therapy.png",

                'semaglutide_title' => null,
                'semaglutide_description' => null,
                'semaglutide_image' => null,

                'laser_hair_removal_title' => null,
                'laser_hair_removal_description' => null,
                'laser_hair_removal_image' => null,

                'laser_tattoo_removal_title' => null,
                'laser_tattoo_removal_description' => null,
                'laser_tattoo_removal_image' => null,

                'nail_fungus_laser_treatment_title' => null,
                'nail_fungus_laser_treatment_description' => null,
                'nail_fungus_laser_treatment_image' => null,

                'hormone_replacement_therapy_title' => null,
                'hormone_replacement_therapy_description' => null,
                'hormone_replacement_therapy_image' => null,

                'skin_tag_removal_title' => null,
                'skin_tag_removal_description' => null,
                'skin_tag_removal_image' => null,

                'alma_duo_title' => "Transform your wellness with Alma Duo.",
                'alma_duo_description' => "Alma Duo is a revolutionary, non-invasive treatment designed to enhance your hormonal balance with accuracy. Offered at Vitality Wellness Center in San Diego, CA, this cutting-edge procedure utilizes state-of-the-art techniques to deliver vital hormones directly into your body, boosting mood, energy, and overall health. Discover the advantages of revitalized energy and welcome a healthier, more dynamic version of yourself!",
                'alma_duo_image' => "backend/images/alma.png",

                'co2_treatment_title'=> "CO2 Treatment & Technology at Estevez Aesthetics",
                'co2_treatment_description'=> "At Estevez Aesthetics, we understand that today’s patients want transformative   skin rejuvenation without the extended downtime. That’s why we offer the Tetra PRO CO2 laser, an advanced device delivering powerful 40W fractional resurfacing with precision and versatility. Featuring the award-winning CoolPeel® treatment and the innovative Moveo technology for smooth, in-motion application",
                'co2_treatment_image'=> null,

                'prp_hair_restoration_title' => null,
                'prp_hair_restoration_description' => null,
                'prp_hair_restoration_image' => null,
            ],
            [
                'sub_condition_treat_id' => 34,

                'botox_title' => null,
                'botox_description' => null,
                'botox_image' => null,

                'dysport_title' => null,
                'dysport_description' => null,
                'dysport_image' => null,

                'dermal_fillers_title' => null,
                'dermal_fillers_description' => null,
                'dermal_fillers_image' => null,

                'morpheus_title' => null,
                'morpheus_description' => null,
                'morpheus_image' =>null,

                'clear_lift_title' =>null,
                'clear_lift_description' =>null,
                'clear_lift_image' =>null,

                'microneedling_title' => null,
                'microneedling_description' => null,
                'microneedling_image' =>null,

                'opus_plasma_title' => null,
                'opus_plasma_description' => null,
                'opus_plasma_image' => null,

                'tetra_co2_title' => null,
                'tetra_co2_description' => null,
                'tetra_co2_image' => null,

                'chemical_peels_title' =>null,
                'chemical_peels_description' =>null ,
                'chemical_peels_image' =>null,

                'custom_facials_title' => null,
                'custom_facials_description' => null,
                'custom_facials_image' => null,

                'bodytite_title' => null,
                'bodytite_description' => null,
                'bodytite_image' => null,

                'facetite_title' => null,
                'facetite_description' => null,
                'facetite_image' => null,

                'accutite_title' => null,
                'accutite_description' => null,
                'accutite_image' => null,

                'dyevl_title' => null,
                'dyevl_description' => null,
                'dyevl_image' => null,

                'iv_drip_therapy_title' => null,
                'iv_drip_therapy_description' => null,
                'iv_drip_therapy_image' => null,

               'hormone_therapy_title' => "Revitalize Your Health with Hormone Therapy",
                'hormone_therapy_description' => "Hormone Therapy is a groundbreaking, non-invasive treatment aimed at enhancing your wellness with precision. Available at Vitality Wellness Center in San Diego, CA, this innovative procedure employs advanced techniques to restore hormonal balance, promoting vitality and overall well-being. Experience the benefits of increased energy levels and embrace a healthier, more vibrant version of yourself!",
                'hormone_therapy_image' => "backend/images/hormone_therapy.png",

                'semaglutide_title' => null,
                'semaglutide_description' => null,
                'semaglutide_image' => null,

                'laser_hair_removal_title' => null,
                'laser_hair_removal_description' => null,
                'laser_hair_removal_image' => null,

                'laser_tattoo_removal_title' => null,
                'laser_tattoo_removal_description' => null,
                'laser_tattoo_removal_image' => null,

                'nail_fungus_laser_treatment_title' => null,
                'nail_fungus_laser_treatment_description' => null,
                'nail_fungus_laser_treatment_image' => null,

                'hormone_replacement_therapy_title' => null,
                'hormone_replacement_therapy_description' => null,
                'hormone_replacement_therapy_image' => null,

                'skin_tag_removal_title' => null,
                'skin_tag_removal_description' => null,
                'skin_tag_removal_image' => null,

                'alma_duo_title' => "Transform your wellness with Alma Duo.",
                'alma_duo_description' => "Alma Duo is a revolutionary, non-invasive treatment designed to enhance your hormonal balance with accuracy. Offered at Vitality Wellness Center in San Diego, CA, this cutting-edge procedure utilizes state-of-the-art techniques to deliver vital hormones directly into your body, boosting mood, energy, and overall health. Discover the advantages of revitalized energy and welcome a healthier, more dynamic version of yourself!",
                'alma_duo_image' => "backend/images/alma.png",

                'co2_treatment_title'=> "CO2 Treatment & Technology at Estevez Aesthetics",
                'co2_treatment_description'=> "At Estevez Aesthetics, we understand that today’s patients want transformative   skin rejuvenation without the extended downtime. That’s why we offer the Tetra PRO CO2 laser, an advanced device delivering powerful 40W fractional resurfacing with precision and versatility. Featuring the award-winning CoolPeel® treatment and the innovative Moveo technology for smooth, in-motion application",
                'co2_treatment_image'=> null,

                'prp_hair_restoration_title' => null,
                'prp_hair_restoration_description' => null,
                'prp_hair_restoration_image' => null,
            ],
            [
                'sub_condition_treat_id' => 35,

                'botox_title' => null,
                'botox_description' => null,
                'botox_image' => null,

                'dysport_title' => null,
                'dysport_description' => null,
                'dysport_image' => null,

                'dermal_fillers_title' => null,
                'dermal_fillers_description' => null,
                'dermal_fillers_image' => null,

                'morpheus_title' => null,
                'morpheus_description' => null,
                'morpheus_image' =>null,

                'clear_lift_title' =>null,
                'clear_lift_description' =>null,
                'clear_lift_image' =>null,

                'microneedling_title' => null,
                'microneedling_description' => null,
                'microneedling_image' =>null,

                'opus_plasma_title' => null,
                'opus_plasma_description' => null,
                'opus_plasma_image' => null,

                'tetra_co2_title' => null,
                'tetra_co2_description' => null,
                'tetra_co2_image' => null,

                'chemical_peels_title' =>null,
                'chemical_peels_description' =>null ,
                'chemical_peels_image' =>null,

                'custom_facials_title' => null,
                'custom_facials_description' => null,
                'custom_facials_image' => null,

                'bodytite_title' => null,
                'bodytite_description' => null,
                'bodytite_image' => null,

                'facetite_title' => null,
                'facetite_description' => null,
                'facetite_image' => null,

                'accutite_title' => null,
                'accutite_description' => null,
                'accutite_image' => null,

                'dyevl_title' => null,
                'dyevl_description' => null,
                'dyevl_image' => null,

                'iv_drip_therapy_title' => null,
                'iv_drip_therapy_description' => null,
                'iv_drip_therapy_image' => null,

               'hormone_therapy_title' => null,
                'hormone_therapy_description' => null,
                'hormone_therapy_image' => null,

                'semaglutide_title' => "Transform your health journey with Semaglutide.",
                'semaglutide_description' => "Semaglutide is an innovative, non-invasive treatment aimed at improving your metabolic balance with precision. Available at Wellness Hub in Austin, TX, this advanced procedure employs cutting-edge methods to deliver essential hormones directly into your system, enhancing mood, energy levels, and overall well-being. Experience the benefits of renewed vitality and embrace a healthier, more vibrant you!",
                'semaglutide_image' => "backend/images/semaglutide.png",

                'laser_hair_removal_title' => null,
                'laser_hair_removal_description' => null,
                'laser_hair_removal_image' => null,

                'laser_tattoo_removal_title' => null,
                'laser_tattoo_removal_description' => null,
                'laser_tattoo_removal_image' => null,

                'nail_fungus_laser_treatment_title' => null,
                'nail_fungus_laser_treatment_description' => null,
                'nail_fungus_laser_treatment_image' => null,

                'hormone_replacement_therapy_title' => null,
                'hormone_replacement_therapy_description' => null,
                'hormone_replacement_therapy_image' => null,

                'skin_tag_removal_title' => null,
                'skin_tag_removal_description' => null,
                'skin_tag_removal_image' => null,

                'alma_duo_title' => null,
                'alma_duo_description' => null,
                'alma_duo_image' => null,

                'co2_treatment_title'=> "CO2 Treatment & Technology at Estevez Aesthetics",
                'co2_treatment_description'=> "At Estevez Aesthetics, we understand that today’s patients want transformative   skin rejuvenation without the extended downtime. That’s why we offer the Tetra PRO CO2 laser, an advanced device delivering powerful 40W fractional resurfacing with precision and versatility. Featuring the award-winning CoolPeel® treatment and the innovative Moveo technology for smooth, in-motion application",
                'co2_treatment_image'=> null,

                'prp_hair_restoration_title' => null,
                'prp_hair_restoration_description' => null,
                'prp_hair_restoration_image' => null,
            ],
            [
                'sub_condition_treat_id' => 36,

                'botox_title' => null,
                'botox_description' => null,
                'botox_image' => null,

                'dysport_title' => null,
                'dysport_description' => null,
                'dysport_image' => null,

                'dermal_fillers_title' => null,
                'dermal_fillers_description' => null,
                'dermal_fillers_image' => null,

                'morpheus_title' => null,
                'morpheus_description' => null,
                'morpheus_image' =>null,

                'clear_lift_title' =>null,
                'clear_lift_description' =>null,
                'clear_lift_image' =>null,

                'microneedling_title' => null,
                'microneedling_description' => null,
                'microneedling_image' =>null,

                'opus_plasma_title' => null,
                'opus_plasma_description' => null,
                'opus_plasma_image' => null,

                'tetra_co2_title' => null,
                'tetra_co2_description' => null,
                'tetra_co2_image' => null,

                'chemical_peels_title' =>null,
                'chemical_peels_description' =>null ,
                'chemical_peels_image' =>null,

                'custom_facials_title' => null,
                'custom_facials_description' => null,
                'custom_facials_image' => null,

                'bodytite_title' => null,
                'bodytite_description' => null,
                'bodytite_image' => null,

                'facetite_title' => null,
                'facetite_description' => null,
                'facetite_image' => null,

                'accutite_title' => null,
                'accutite_description' => null,
                'accutite_image' => null,

                'dyevl_title' => null,
                'dyevl_description' => null,
                'dyevl_image' => null,

                'iv_drip_therapy_title' => null,
                'iv_drip_therapy_description' => null,
                'iv_drip_therapy_image' => null,

               'hormone_therapy_title' => null,
                'hormone_therapy_description' => null,
                'hormone_therapy_image' => null,

                'semaglutide_title' => "Transform your health journey with Semaglutide.",
                'semaglutide_description' => "Semaglutide is an innovative, non-invasive treatment aimed at improving your metabolic balance with precision. Available at Wellness Hub in Austin, TX, this advanced procedure employs cutting-edge methods to deliver essential hormones directly into your system, enhancing mood, energy levels, and overall well-being. Experience the benefits of renewed vitality and embrace a healthier, more vibrant you!",
                'semaglutide_image' => "backend/images/semaglutide.png",

                'laser_hair_removal_title' => null,
                'laser_hair_removal_description' => null,
                'laser_hair_removal_image' => null,

                'laser_tattoo_removal_title' => null,
                'laser_tattoo_removal_description' => null,
                'laser_tattoo_removal_image' => null,

                'nail_fungus_laser_treatment_title' => null,
                'nail_fungus_laser_treatment_description' => null,
                'nail_fungus_laser_treatment_image' => null,

                'hormone_replacement_therapy_title' => null,
                'hormone_replacement_therapy_description' => null,
                'hormone_replacement_therapy_image' => null,

                'skin_tag_removal_title' => null,
                'skin_tag_removal_description' => null,
                'skin_tag_removal_image' => null,

                'alma_duo_title' => "Transform your wellness with Alma Duo.",
                'alma_duo_description' => "Alma Duo is a revolutionary, non-invasive treatment designed to enhance your hormonal balance with accuracy. Offered at Vitality Wellness Center in San Diego, CA, this cutting-edge procedure utilizes state-of-the-art techniques to deliver vital hormones directly into your body, boosting mood, energy, and overall health. Discover the advantages of revitalized energy and welcome a healthier, more dynamic version of yourself!",
                'alma_duo_image' => "backend/images/alma.png",

                'co2_treatment_title'=> "CO2 Treatment & Technology at Estevez Aesthetics",
                'co2_treatment_description'=> "At Estevez Aesthetics, we understand that today’s patients want transformative   skin rejuvenation without the extended downtime. That’s why we offer the Tetra PRO CO2 laser, an advanced device delivering powerful 40W fractional resurfacing with precision and versatility. Featuring the award-winning CoolPeel® treatment and the innovative Moveo technology for smooth, in-motion application",
                'co2_treatment_image'=> null,


                'prp_hair_restoration_title' => null,
                'prp_hair_restoration_description' => null,
                'prp_hair_restoration_image' => null,
            ],
            [
                'sub_condition_treat_id' => 37,

                'botox_title' => null,
                'botox_description' => null,
                'botox_image' => null,

                'dysport_title' => null,
                'dysport_description' => null,
                'dysport_image' => null,

                'dermal_fillers_title' => null,
                'dermal_fillers_description' => null,
                'dermal_fillers_image' => null,

                'morpheus_title' => null,
                'morpheus_description' => null,
                'morpheus_image' =>null,

                'clear_lift_title' =>null,
                'clear_lift_description' =>null,
                'clear_lift_image' =>null,

                'microneedling_title' => null,
                'microneedling_description' => null,
                'microneedling_image' =>null,

                'opus_plasma_title' => null,
                'opus_plasma_description' => null,
                'opus_plasma_image' => null,

                'tetra_co2_title' => null,
                'tetra_co2_description' => null,
                'tetra_co2_image' => null,

                'chemical_peels_title' =>null,
                'chemical_peels_description' =>null ,
                'chemical_peels_image' =>null,

                'custom_facials_title' => null,
                'custom_facials_description' => null,
                'custom_facials_image' => null,

                'bodytite_title' => null,
                'bodytite_description' => null,
                'bodytite_image' => null,

                'facetite_title' => null,
                'facetite_description' => null,
                'facetite_image' => null,

                'accutite_title' => null,
                'accutite_description' => null,
                'accutite_image' => null,

                'dyevl_title' => null,
                'dyevl_description' => null,
                'dyevl_image' => null,

                'iv_drip_therapy_title' => null,
                'iv_drip_therapy_description' => null,
                'iv_drip_therapy_image' => null,

               'hormone_therapy_title' => null,
                'hormone_therapy_description' => null,
                'hormone_therapy_image' => null,

                'semaglutide_title' => null,
                'semaglutide_description' => null,
                'semaglutide_image' => null,

                'laser_hair_removal_title' => null,
                'laser_hair_removal_description' => null,
                'laser_hair_removal_image' => null,

                'laser_tattoo_removal_title' => null,
                'laser_tattoo_removal_description' => null,
                'laser_tattoo_removal_image' => null,

                'nail_fungus_laser_treatment_title' => null,
                'nail_fungus_laser_treatment_description' => null,
                'nail_fungus_laser_treatment_image' => null,

                'hormone_replacement_therapy_title' => null,
                'hormone_replacement_therapy_description' => null,
                'hormone_replacement_therapy_image' => null,

                'skin_tag_removal_title' => null,
                'skin_tag_removal_description' => null,
                'skin_tag_removal_image' => null,

                'alma_duo_title' => "Transform your wellness with Alma Duo.",
                'alma_duo_description' => "Alma Duo is a revolutionary, non-invasive treatment designed to enhance your hormonal balance with accuracy. Offered at Vitality Wellness Center in San Diego, CA, this cutting-edge procedure utilizes state-of-the-art techniques to deliver vital hormones directly into your body, boosting mood, energy, and overall health. Discover the advantages of revitalized energy and welcome a healthier, more dynamic version of yourself!",
                'alma_duo_image' => "backend/images/alma.png",

                'co2_treatment_title'=> "CO2 Treatment & Technology at Estevez Aesthetics",
                'co2_treatment_description'=> "At Estevez Aesthetics, we understand that today’s patients want transformative   skin rejuvenation without the extended downtime. That’s why we offer the Tetra PRO CO2 laser, an advanced device delivering powerful 40W fractional resurfacing with precision and versatility. Featuring the award-winning CoolPeel® treatment and the innovative Moveo technology for smooth, in-motion application",
                'co2_treatment_image'=> null,


                'prp_hair_restoration_title' => "PRP Hair Restoration",
                'prp_hair_restoration_description' => "PRP Hair Restoration is a non-surgical procedure that leverages your body's own regenerative capabilities to combat hair loss and thinning. By using a concentrated solution of your own platelet-rich plasma, this innovative treatment stimulates hair follicles, promotes natural ",
                'prp_hair_restoration_image' => "backend/images/prp.png",
            ],
            [
                'sub_condition_treat_id' => 38,

                'botox_title' => null,
                'botox_description' => null,
                'botox_image' => null,

                'dysport_title' => null,
                'dysport_description' => null,
                'dysport_image' => null,

                'dermal_fillers_title' => null,
                'dermal_fillers_description' => null,
                'dermal_fillers_image' => null,

                'morpheus_title' => null,
                'morpheus_description' => null,
                'morpheus_image' =>null,

                'clear_lift_title' =>null,
                'clear_lift_description' =>null,
                'clear_lift_image' =>null,

                'microneedling_title' => null,
                'microneedling_description' => null,
                'microneedling_image' =>null,

                'opus_plasma_title' => null,
                'opus_plasma_description' => null,
                'opus_plasma_image' => null,

                'tetra_co2_title' => null,
                'tetra_co2_description' => null,
                'tetra_co2_image' => null,

                'chemical_peels_title' =>null,
                'chemical_peels_description' =>null ,
                'chemical_peels_image' =>null,

                'custom_facials_title' => null,
                'custom_facials_description' => null,
                'custom_facials_image' => null,

                'bodytite_title' => null,
                'bodytite_description' => null,
                'bodytite_image' => null,

                'facetite_title' => null,
                'facetite_description' => null,
                'facetite_image' => null,

                'accutite_title' => null,
                'accutite_description' => null,
                'accutite_image' => null,

                'dyevl_title' => null,
                'dyevl_description' => null,
                'dyevl_image' => null,

                'iv_drip_therapy_title' => null,
                'iv_drip_therapy_description' => null,
                'iv_drip_therapy_image' => null,

               'hormone_therapy_title' => null,
                'hormone_therapy_description' => null,
                'hormone_therapy_image' => null,

                'semaglutide_title' => null,
                'semaglutide_description' => null,
                'semaglutide_image' => null,

                'laser_hair_removal_title' => null,
                'laser_hair_removal_description' => null,
                'laser_hair_removal_image' => null,

                'laser_tattoo_removal_title' => null,
                'laser_tattoo_removal_description' => null,
                'laser_tattoo_removal_image' => null,

                'nail_fungus_laser_treatment_title' => null,
                'nail_fungus_laser_treatment_description' => null,
                'nail_fungus_laser_treatment_image' => null,

                'hormone_replacement_therapy_title' => null,
                'hormone_replacement_therapy_description' => null,
                'hormone_replacement_therapy_image' => null,

                'skin_tag_removal_title' => null,
                'skin_tag_removal_description' => null,
                'skin_tag_removal_image' => null,

                'alma_duo_title' => "Transform your wellness with Alma Duo.",
                'alma_duo_description' => "Alma Duo is a revolutionary, non-invasive treatment designed to enhance your hormonal balance with accuracy. Offered at Vitality Wellness Center in San Diego, CA, this cutting-edge procedure utilizes state-of-the-art techniques to deliver vital hormones directly into your body, boosting mood, energy, and overall health. Discover the advantages of revitalized energy and welcome a healthier, more dynamic version of yourself!",
                'alma_duo_image' => "backend/images/alma.png",

                'co2_treatment_title'=> "CO2 Treatment & Technology at Estevez Aesthetics",
                'co2_treatment_description'=> "At Estevez Aesthetics, we understand that today’s patients want transformative   skin rejuvenation without the extended downtime. That’s why we offer the Tetra PRO CO2 laser, an advanced device delivering powerful 40W fractional resurfacing with precision and versatility. Featuring the award-winning CoolPeel® treatment and the innovative Moveo technology for smooth, in-motion application",
                'co2_treatment_image'=> null,


                'prp_hair_restoration_title' => "PRP Hair Restoration",
                'prp_hair_restoration_description' => "PRP Hair Restoration is a non-surgical procedure that leverages your body's own regenerative capabilities to combat hair loss and thinning. By using a concentrated solution of your own platelet-rich plasma, this innovative treatment stimulates hair follicles, promotes natural ",
                'prp_hair_restoration_image' => "backend/images/prp.png",
            ],
            [
                'sub_condition_treat_id' => 39,

                'botox_title' => null,
                'botox_description' => null,
                'botox_image' => null,

                'dysport_title' => null,
                'dysport_description' => null,
                'dysport_image' => null,

                'dermal_fillers_title' => null,
                'dermal_fillers_description' => null,
                'dermal_fillers_image' => null,

                'morpheus_title' => null,
                'morpheus_description' => null,
                'morpheus_image' =>null,

                'clear_lift_title' =>null,
                'clear_lift_description' =>null,
                'clear_lift_image' =>null,

                'microneedling_title' => null,
                'microneedling_description' => null,
                'microneedling_image' =>null,

                'opus_plasma_title' => null,
                'opus_plasma_description' => null,
                'opus_plasma_image' => null,

                'tetra_co2_title' => null,
                'tetra_co2_description' => null,
                'tetra_co2_image' => null,

                'chemical_peels_title' =>null,
                'chemical_peels_description' =>null ,
                'chemical_peels_image' =>null,

                'custom_facials_title' => null,
                'custom_facials_description' => null,
                'custom_facials_image' => null,

                'bodytite_title' => null,
                'bodytite_description' => null,
                'bodytite_image' => null,

                'facetite_title' => null,
                'facetite_description' => null,
                'facetite_image' => null,

                'accutite_title' => null,
                'accutite_description' => null,
                'accutite_image' => null,

                'dyevl_title' => null,
                'dyevl_description' => null,
                'dyevl_image' => null,

                'iv_drip_therapy_title' => null,
                'iv_drip_therapy_description' => null,
                'iv_drip_therapy_image' => null,

               'hormone_therapy_title' => null,
                'hormone_therapy_description' => null,
                'hormone_therapy_image' => null,

                'semaglutide_title' => null,
                'semaglutide_description' => null,
                'semaglutide_image' => null,

                'laser_hair_removal_title' => null,
                'laser_hair_removal_description' => null,
                'laser_hair_removal_image' => null,

                'laser_tattoo_removal_title' => null,
                'laser_tattoo_removal_description' => null,
                'laser_tattoo_removal_image' => null,

                'nail_fungus_laser_treatment_title' => null,
                'nail_fungus_laser_treatment_description' => null,
                'nail_fungus_laser_treatment_image' => null,

                'hormone_replacement_therapy_title' => null,
                'hormone_replacement_therapy_description' => null,
                'hormone_replacement_therapy_image' => null,

                'skin_tag_removal_title' => null,
                'skin_tag_removal_description' => null,
                'skin_tag_removal_image' => null,

                'alma_duo_title' => "Transform your wellness with Alma Duo.",
                'alma_duo_description' => "Alma Duo is a revolutionary, non-invasive treatment designed to enhance your hormonal balance with accuracy. Offered at Vitality Wellness Center in San Diego, CA, this cutting-edge procedure utilizes state-of-the-art techniques to deliver vital hormones directly into your body, boosting mood, energy, and overall health. Discover the advantages of revitalized energy and welcome a healthier, more dynamic version of yourself!",
                'alma_duo_image' => "backend/images/alma.png",

                'co2_treatment_title'=> "CO2 Treatment & Technology at Estevez Aesthetics",
                'co2_treatment_description'=> "At Estevez Aesthetics, we understand that today’s patients want transformative   skin rejuvenation without the extended downtime. That’s why we offer the Tetra PRO CO2 laser, an advanced device delivering powerful 40W fractional resurfacing with precision and versatility. Featuring the award-winning CoolPeel® treatment and the innovative Moveo technology for smooth, in-motion application",
                'co2_treatment_image'=> null,


                'prp_hair_restoration_title' => "PRP Hair Restoration",
                'prp_hair_restoration_description' => "PRP Hair Restoration is a non-surgical procedure that leverages your body's own regenerative capabilities to combat hair loss and thinning. By using a concentrated solution of your own platelet-rich plasma, this innovative treatment stimulates hair follicles, promotes natural ",
                'prp_hair_restoration_image' => "backend/images/prp.png",
            ],
        ]);

    }
}