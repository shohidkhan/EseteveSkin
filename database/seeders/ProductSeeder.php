<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductBenefit;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::insert([
            [
                'product_name' => 'CO2Lift® Carboxy Gel Treatment Mask Double Set Pack at Estevez Aesthetics',
                'image' => 'backend/images/product.jpg',
                'short_description' => 'Reveal radiant, hydrated skin in under an hour with the CO2Lift® Carboxy Gel Treatment at Estevez Aesthetics. This no-downtime, gel-based mask visibly lifts, firms, and brightens—even around the eyes—making it the perfect glow-up before any event or as part of your weekly routine.',
                'long_description' => 'Revitalize your natural glow in under an hour with the gentle yet powerful CO2Lift® Carboxy Gel Treatment at Estevez Aesthetics. This innovative, non-invasive gel-mask deeply hydrates and improves skin elasticity, making it safe for delicate areas like the eyelids and under-eye. Perfect as a pre-event boost or part of your regular skincare routine, it enhances radiance, tightens skin, and smooths texture—all with zero downtime.',
                'price' => 143,
                'created_at' => now(),
            ]
        ]);

        $benefits =[
            'Reduce dark circles and puffiness',
            'Minimize fine lines and wrinkles',
            'Increase hydration for a youthful glow',
            'Calm inflammation and speed healing after laser or chemical treatments',
            'Tighten and lift skin while refining pores',
            'Brighten skin tone and improve texture',
            'Experience a fresh, radiant complexion with this must-have treatment suitable for all skin types, only at Estevez Aesthetics.'
        ];


        foreach ($benefits as $benefit) {
            ProductBenefit::insert([
                'product_id' => 1,
                'benefit_name' => $benefit,
                'created_at' => now(),
            ]);
        }
    }
}