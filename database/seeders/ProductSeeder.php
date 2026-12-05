<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Brand;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        /*
         * Product names and readable package sizes are transcribed from the
         * two supplied product-range images. This seeder creates products only.
         * Variants, prices and stock are handled by ProductVariantSeeder.
         */

        $products = [
            // CeraVe — Cleansers
            ['CeraVe', 'cerave', 'Cleansers', 'cleansers', 'Hydrating Facial Cleanser', '12 fl oz / 355 ml'],
            ['CeraVe', 'cerave', 'Cleansers', 'cleansers', 'Foaming Facial Cleanser', '12 fl oz / 355 ml'],
            ['CeraVe', 'cerave', 'Cleansers', 'cleansers', 'Acne Control Cleanser', '8 fl oz / 237 ml'],
            ['CeraVe', 'cerave', 'Cleansers', 'cleansers', 'SA Cleanser', '8 fl oz / 237 ml'],
            ['CeraVe', 'cerave', 'Cleansers', 'cleansers', 'Renewing SA Cleanser', '8 fl oz / 237 ml'],

            // CeraVe — Moisturizers
            ['CeraVe', 'cerave', 'Moisturizers', 'moisturizers', 'Daily Moisturizing Lotion', '12 fl oz / 355 ml'],
            ['CeraVe', 'cerave', 'Moisturizers', 'moisturizers', 'Moisturizing Cream', '16 oz / 453 g'],
            ['CeraVe', 'cerave', 'Moisturizers', 'moisturizers', 'Facial Moisturizing Lotion AM SPF 30', '3 fl oz / 89 ml'],
            ['CeraVe', 'cerave', 'Moisturizers', 'moisturizers', 'Facial Moisturizing Lotion PM', '3 fl oz / 89 ml'],
            ['CeraVe', 'cerave', 'Moisturizers', 'moisturizers', 'Ultra-Light Moisturizing Lotion SPF 30', '1.7 fl oz / 50 ml'],
            ['CeraVe', 'cerave', 'Moisturizers', 'moisturizers', 'Skin Renewing Night Cream', '1.7 oz / 50 ml'],

            // CeraVe — Serums
            ['CeraVe', 'cerave', 'Serums', 'serums', 'Resurfacing Retinol Serum', '1 fl oz / 30 ml'],
            ['CeraVe', 'cerave', 'Serums', 'serums', 'Skin Renewing Retinol Serum', '1 fl oz / 30 ml'],
            ['CeraVe', 'cerave', 'Serums', 'serums', 'Hydrating Hyaluronic Acid Serum', '1 fl oz / 30 ml'],
            ['CeraVe', 'cerave', 'Serums', 'serums', 'Vitamin C Serum', '1 fl oz / 30 ml'],
            ['CeraVe', 'cerave', 'Serums', 'serums', 'Blemish Control Serum', '1 fl oz / 30 ml'],

            // CeraVe — Sunscreens
            ['CeraVe', 'cerave', 'Sunscreens', 'sunscreens', 'Hydrating Mineral Sunscreen SPF 50', '2.5 fl oz / 75 ml'],
            ['CeraVe', 'cerave', 'Sunscreens', 'sunscreens', 'Hydrating Sheer Sunscreen SPF 30', '2.5 fl oz / 75 ml'],

            // CeraVe — Eye Care
            ['CeraVe', 'cerave', 'Eye Care', 'eye-care', 'Eye Repair Cream', '0.5 fl oz / 14 ml'],

            // CeraVe — Body Care
            ['CeraVe', 'cerave', 'Body Care', 'body-care', 'Daily Moisturizing Body Lotion', '12 fl oz / 355 ml'],
            ['CeraVe', 'cerave', 'Body Care', 'body-care', 'Body Wash', '10 fl oz / 296 ml'],
            ['CeraVe', 'cerave', 'Body Care', 'body-care', 'Healing Ointment', '12 oz (label size is unclear)'],
            ['CeraVe', 'cerave', 'Body Care', 'body-care', 'SA Smoothing Cream', '8 oz / 227 g'],

            // Neutrogena — Cleansers
            ['Neutrogena', 'neutrogena', 'Cleansers', 'cleansers', 'Oil-Free Acne Wash', '9.1 fl oz / 269 ml'],
            ['Neutrogena', 'neutrogena', 'Cleansers', 'cleansers', 'Oil-Free Pink Grapefruit Facial Cleanser', '6.7 fl oz / 188 ml'],
            ['Neutrogena', 'neutrogena', 'Cleansers', 'cleansers', 'Hydro Boost Water Gel Cleanser', '7.8 fl oz / 230 ml'],
            ['Neutrogena', 'neutrogena', 'Cleansers', 'cleansers', 'Ultra Gentle Daily Cleanser', '12 fl oz / 354 ml'],
            ['Neutrogena', 'neutrogena', 'Cleansers', 'cleansers', 'Deep Clean Facial Cleanser', '6.7 fl oz / 200 ml'],
            ['Neutrogena', 'neutrogena', 'Cleansers', 'cleansers', 'Makeup Remover Micellar Water', '13.5 fl oz / 400 ml'],
            ['Neutrogena', 'neutrogena', 'Cleansers', 'cleansers', 'Oil-Free Eye Makeup Remover', '5.5 fl oz / 162 ml'],
            ['Neutrogena', 'neutrogena', 'Cleansers', 'cleansers', 'Makeup Remover Cleansing Wipes', '25 wipes'],

            // Neutrogena — Moisturizers
            ['Neutrogena', 'neutrogena', 'Moisturizers', 'moisturizers', 'Hydro Boost Water Gel', '1.7 oz / 48 g'],
            ['Neutrogena', 'neutrogena', 'Moisturizers', 'moisturizers', 'Hydro Boost Gel-Cream', '1.7 oz / 48 g'],
            ['Neutrogena', 'neutrogena', 'Moisturizers', 'moisturizers', 'Hydro Boost Night Pressed Serum', '1.7 oz / 48 g'],
            ['Neutrogena', 'neutrogena', 'Moisturizers', 'moisturizers', 'Rapid Wrinkle Repair Regenerating Cream', 'Size not legible in image'],
            ['Neutrogena', 'neutrogena', 'Moisturizers', 'moisturizers', 'Bright Boost Gel Cream', '1.7 oz / 48 g'],
            ['Neutrogena', 'neutrogena', 'Moisturizers', 'moisturizers', 'Triple Age Repair Moisturizer SPF 25', 'Size not legible in image'],

            // Neutrogena — Sunscreens
            ['Neutrogena', 'neutrogena', 'Sunscreens', 'sunscreens', 'Ultra Sheer Dry-Touch Sunscreen SPF 50', '3 fl oz / 88 ml'],
            ['Neutrogena', 'neutrogena', 'Sunscreens', 'sunscreens', 'Ultra Sheer Dry-Touch Sunscreen SPF 70', '3 fl oz / 88 ml'],
            ['Neutrogena', 'neutrogena', 'Sunscreens', 'sunscreens', 'Clear Face Oil-Free Sunscreen SPF 50', '3 fl oz / 88 ml'],
            ['Neutrogena', 'neutrogena', 'Sunscreens', 'sunscreens', 'Beach Defense Water + Sun Sunscreen SPF 50', '6.7 fl oz / 198 ml'],

            // Neutrogena — Serums / treatments
            ['Neutrogena', 'neutrogena', 'Serums', 'serums', 'Hydro Boost Hyaluronic Acid Serum', 'Size not legible in image'],
            ['Neutrogena', 'neutrogena', 'Serums', 'serums', 'Rapid Wrinkle Repair Retinol Serum', 'Size not legible in image'],
            ['Neutrogena', 'neutrogena', 'Serums', 'serums', 'Bright Boost Illuminating Serum', 'Size not legible in image'],
            ['Neutrogena', 'neutrogena', 'Serums', 'serums', 'Skin Perfecting Serum 10% Niacinamide', 'Size not legible in image'],
            ['Neutrogena', 'neutrogena', 'Serums', 'serums', 'Clear & Defend 2% Salicylic Acid Serum', 'Size not legible in image'],

            // Neutrogena — Eye Care
            ['Neutrogena', 'neutrogena', 'Eye Care', 'eye-care', 'Rapid Wrinkle Repair Eye Cream', '0.5 fl oz / 14 ml'],

            // Neutrogena — Body Care (lip treatment shown in the image)
            ['Neutrogena', 'neutrogena', 'Body Care', 'body-care', 'Hydro Boost Lip Treatment', 'Size not legible in image'],

            ['The Ordinary', 'the-ordinary', 'Cleansers', 'cleansers', 'Squalane Cleanser', 'Size not legible in image'],
            ['The Ordinary', 'the-ordinary', 'Serums', 'serums', 'Glycolic Acid 7% Toning Solution', 'Size not legible in image'],
            ['The Ordinary', 'the-ordinary', 'Eye Care', 'eye-care', 'Caffeine Solution 5% + EGCG', 'Size not legible in image'],
            ['The Ordinary', 'the-ordinary', 'Serums', 'serums', 'Niacinamide 10% + Zinc 1%', 'Size not legible in image'],
            ['The Ordinary', 'the-ordinary', 'Serums', 'serums', 'Alpha Arbutin 2% + HA', 'Size not legible in image'],
            ['The Ordinary', 'the-ordinary', 'Serums', 'serums', 'Hyaluronic Acid 2% + B5', 'Size not legible in image'],
            ['The Ordinary', 'the-ordinary', 'Serums', 'serums', 'Retinol 0.5% in Squalane', 'Size not legible in image'],
            ['The Ordinary', 'the-ordinary', 'Serums', 'serums', 'Granactive Retinoid 2% Emulsion', 'Size not legible in image'],
            ['The Ordinary', 'the-ordinary', 'Serums', 'serums', 'AHA 30% + BHA 2% Peeling Solution', 'Size not legible in image'],
            ['The Ordinary', 'the-ordinary', 'Moisturizers', 'moisturizers', 'Natural Moisturizing Factors + HA', 'Size not legible in image'],
            ['The Ordinary', 'the-ordinary', 'Serums', 'serums', 'Salicylic Acid 2% Solution', 'Size not legible in image'],
            ['The Ordinary', 'the-ordinary', 'Serums', 'serums', 'Mandelic Acid 10% + HA', 'Size not legible in image'],
            ['The Ordinary', 'the-ordinary', 'Serums', 'serums', 'Lactic Acid 10% + HA', 'Size not legible in image'],
            ['The Ordinary', 'the-ordinary', 'Serums', 'serums', 'Azelaic Acid Suspension 10%', 'Size not legible in image'],
            ['The Ordinary', 'the-ordinary', 'Serums', 'serums', 'Vitamin C Suspension 23% + HA Spheres 2%', 'Size not legible in image'],
            ['The Ordinary', 'the-ordinary', 'Serums', 'serums', 'Vitamin C Suspension 30% in Silicone', 'Size not legible in image'],
            ['The Ordinary', 'the-ordinary', 'Serums', 'serums', 'Buffet + Copper Peptides 1%', 'Size not legible in image'],
            ['The Ordinary', 'the-ordinary', 'Serums', 'serums', 'Argireline Solution 10%', 'Size not legible in image'],
            ['Cetaphil', 'cetaphil', 'Cleansers', 'cleansers', 'Gentle Skin Cleanser', 'Size not legible in image'],
            ['Cetaphil', 'cetaphil', 'Cleansers', 'cleansers', 'Oily Skin Cleanser', 'Size not legible in image'],
            ['Cetaphil', 'cetaphil', 'Cleansers', 'cleansers', 'Daily Facial Cleanser', 'Size not legible in image'],
            ['Cetaphil', 'cetaphil', 'Cleansers', 'cleansers', 'Hydrating Foaming Cleanser', 'Size not legible in image'],
            ['Cetaphil', 'cetaphil', 'Moisturizers', 'moisturizers', 'Moisturizing Lotion', 'Size not legible in image'],
            ['Cetaphil', 'cetaphil', 'Moisturizers', 'moisturizers', 'Moisturizing Cream', 'Size not legible in image'],
            ['Cetaphil', 'cetaphil', 'Sunscreens', 'sunscreens', 'Sun SPF 50+ Light Gel', 'Size not legible in image'],
            ['Cetaphil', 'cetaphil', 'Sunscreens', 'sunscreens', 'Sun SPF 50+ Sheer Mineral', 'Size not legible in image'],
            ['Cetaphil', 'cetaphil', 'Sunscreens', 'sunscreens', 'Sun SPF 30+ Daily Facial Sunscreen', 'Size not legible in image'],
            ['Cetaphil', 'cetaphil', 'Moisturizers', 'moisturizers', 'Daily Hydrating Lotion', 'Size not legible in image'],
            ['Cetaphil', 'cetaphil', 'Cleansers', 'cleansers', 'Gentle Makeup Remover', 'Size not legible in image'],
            ['Cetaphil', 'cetaphil', 'Cleansers', 'cleansers', 'PRO Acne-Prone Skin Foam Wash', 'Size not legible in image'],
            ['Cetaphil', 'cetaphil', 'Moisturizers', 'moisturizers', 'PRO Acne-Control Moisturizer', 'Size not legible in image'],
            ['Cetaphil', 'cetaphil', 'Moisturizers', 'moisturizers', 'PRO Restoraderm Skin Restoring Moisturizer', 'Size not legible in image'],
            ['Cetaphil', 'cetaphil', 'Body Care', 'body-care', 'Baby Wash & Shampoo', 'Size not legible in image'],
        ];

        foreach ($products as [$brandName, $brandSlug, $categoryName, $categorySlug, $productName, $sizeNote]) {
            $brand = Brand::where('slug', $brandSlug)->firstOrFail();
            $category = Category::where('slug', $categorySlug)->firstOrFail();

            $fullName = $brandName . ' ' . $productName;
            $slug = Str::slug($fullName);

            Product::updateOrCreate(
                ['slug' => $slug],
                [
                    'brand_id' => $brand->id,
                    'category_id' => $category->id,
                    'name' => $productName,
                    'short_description' => $sizeNote,
                    'description' => $fullName . '. Package information: ' . $sizeNote .
                        '. Product entry transcribed from the supplied product-range image; verify packaging details before publishing.',
                    'is_featured' => false,
                    'is_active' => true,
                ]
            );
        }
    }
}
