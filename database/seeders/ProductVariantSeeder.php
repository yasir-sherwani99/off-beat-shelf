<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Support\Str;

class ProductVariantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        /*
         * One sample variant per product shown in the supplied images.
         * Prices and stock are dummy development values in PKR, not market prices.
         * Where a package size is unclear, weight/volume is left NULL.
         */

        $variants = [
        // CeraVe — Cleansers
        ['cerave-hydrating-facial-cleanser', 'Hydrating Facial Cleanser', 355, 'ml', null, null, 3200],
        ['cerave-foaming-facial-cleanser', 'Foaming Facial Cleanser', 355, 'ml', null, null, 3200],
        ['cerave-acne-control-cleanser', 'Acne Control Cleanser', 237, 'ml', null, null, 3500],
        ['cerave-sa-cleanser', 'Sa Cleanser', 237, 'ml', null, null, 3500],
        ['cerave-renewing-sa-cleanser', 'Renewing Sa Cleanser', 237, 'ml', null, null, 3500],

        // CeraVe — Moisturizers
        ['cerave-daily-moisturizing-lotion', 'Daily Moisturizing Lotion', 355, 'ml', null, null, 3800],
        ['cerave-moisturizing-cream', 'Moisturizing Cream', null, null, 453, 'g', 4200],
        ['cerave-facial-moisturizing-lotion-am-spf-30', 'Facial Moisturizing Lotion Am Spf 30', 89, 'ml', null, null, 3900],
        ['cerave-facial-moisturizing-lotion-pm', 'Facial Moisturizing Lotion Pm', 89, 'ml', null, null, 3900],
        ['cerave-ultra-light-moisturizing-lotion-spf-30', 'Ultra Light Moisturizing Lotion Spf 30', 50, 'ml', null, null, 3600],
        ['cerave-skin-renewing-night-cream', 'Skin Renewing Night Cream', 50, 'ml', null, null, 4200],

        // CeraVe — Serums
        ['cerave-resurfacing-retinol-serum', 'Resurfacing Retinol Serum', 30, 'ml', null, null, 4500],
        ['cerave-skin-renewing-retinol-serum', 'Skin Renewing Retinol Serum', 30, 'ml', null, null, 4500],
        ['cerave-hydrating-hyaluronic-acid-serum', 'Hydrating Hyaluronic Acid Serum', 30, 'ml', null, null, 4500],
        ['cerave-vitamin-c-serum', 'Vitamin C Serum', 30, 'ml', null, null, 4700],
        ['cerave-blemish-control-serum', 'Blemish Control Serum', 30, 'ml', null, null, 4500],

        // CeraVe — Sunscreens
        ['cerave-hydrating-mineral-sunscreen-spf-50', 'Hydrating Mineral Sunscreen Spf 50', 75, 'ml', null, null, 3900],
        ['cerave-hydrating-sheer-sunscreen-spf-30', 'Hydrating Sheer Sunscreen Spf 30', 75, 'ml', null, null, 3900],

        // CeraVe — Eye Care
        ['cerave-eye-repair-cream', 'Eye Repair Cream', 14, 'ml', null, null, 3500],

        // CeraVe — Body Care
        ['cerave-daily-moisturizing-body-lotion', 'Daily Moisturizing Body Lotion', 355, 'ml', null, null, 3800],
        ['cerave-body-wash', 'Body Wash', 296, 'ml', null, null, 3300],
        ['cerave-healing-ointment', 'Healing Ointment', null, null, null, null, 3000],
        ['cerave-sa-smoothing-cream', 'Sa Smoothing Cream', null, null, 227, 'g', 4300],

        // Neutrogena — Cleansers
        ['neutrogena-oil-free-acne-wash', 'Oil Free Acne Wash', 269, 'ml', null, null, 2800],
        ['neutrogena-oil-free-pink-grapefruit-facial-cleanser', 'Oil Free Pink Grapefruit Facial Cleanser', 188, 'ml', null, null, 2800],
        ['neutrogena-hydro-boost-water-gel-cleanser', 'Hydro Boost Water Gel Cleanser', 230, 'ml', null, null, 3200],
        ['neutrogena-ultra-gentle-daily-cleanser', 'Ultra Gentle Daily Cleanser', 354, 'ml', null, null, 3000],
        ['neutrogena-deep-clean-facial-cleanser', 'Deep Clean Facial Cleanser', 200, 'ml', null, null, 2800],
        ['neutrogena-makeup-remover-micellar-water', 'Makeup Remover Micellar Water', 400, 'ml', null, null, 3300],
        ['neutrogena-oil-free-eye-makeup-remover', 'Oil Free Eye Makeup Remover', 162, 'ml', null, null, 3000],
        ['neutrogena-makeup-remover-cleansing-wipes', 'Makeup Remover Cleansing Wipes', null, null, null, null, 2200],

        // Neutrogena — Moisturizers
        ['neutrogena-hydro-boost-water-gel', 'Hydro Boost Water Gel', null, null, 48, 'g', 3800],
        ['neutrogena-hydro-boost-gel-cream', 'Hydro Boost Gel Cream', null, null, 48, 'g', 3800],
        ['neutrogena-hydro-boost-night-pressed-serum', 'Hydro Boost Night Pressed Serum', null, null, 48, 'g', 4200],
        ['neutrogena-rapid-wrinkle-repair-regenerating-cream', 'Rapid Wrinkle Repair Regenerating Cream', null, null, null, null, 4500],
        ['neutrogena-bright-boost-gel-cream', 'Bright Boost Gel Cream', null, null, 48, 'g', 4200],
        ['neutrogena-triple-age-repair-moisturizer-spf-25', 'Triple Age Repair Moisturizer Spf 25', null, null, null, null, 4500],

        // Neutrogena — Sunscreens
        ['neutrogena-ultra-sheer-dry-touch-sunscreen-spf-50', 'Ultra Sheer Dry Touch Sunscreen Spf 50', 88, 'ml', null, null, 3500],
        ['neutrogena-ultra-sheer-dry-touch-sunscreen-spf-70', 'Ultra Sheer Dry Touch Sunscreen Spf 70', 88, 'ml', null, null, 3700],
        ['neutrogena-clear-face-oil-free-sunscreen-spf-50', 'Clear Face Oil Free Sunscreen Spf 50', 88, 'ml', null, null, 3500],
        ['neutrogena-beach-defense-water-sun-sunscreen-spf-50', 'Beach Defense Water Sun Sunscreen Spf 50', 198, 'ml', null, null, 3800],

        // Neutrogena — Serums
        ['neutrogena-hydro-boost-hyaluronic-acid-serum', 'Hydro Boost Hyaluronic Acid Serum', null, null, null, null, 4200],
        ['neutrogena-rapid-wrinkle-repair-retinol-serum', 'Rapid Wrinkle Repair Retinol Serum', null, null, null, null, 4500],
        ['neutrogena-bright-boost-illuminating-serum', 'Bright Boost Illuminating Serum', null, null, null, null, 4200],
        ['neutrogena-skin-perfecting-serum-10-niacinamide', 'Skin Perfecting Serum 10 Niacinamide', null, null, null, null, 4200],
        ['neutrogena-clear-defend-2-salicylic-acid-serum', 'Clear Defend 2 Salicylic Acid Serum', null, null, null, null, 4200],

        // Neutrogena — Eye Care
        ['neutrogena-rapid-wrinkle-repair-eye-cream', 'Rapid Wrinkle Repair Eye Cream', 14, 'ml', null, null, 3500],

        // Neutrogena — Body Care / Lip Treatment
        ['neutrogena-hydro-boost-lip-treatment', 'Hydro Boost Lip Treatment', null, null, null, null, 1800],

        // The Ordinary
        ['the-ordinary-squalane-cleanser', 'Squalane Cleanser', 150, 'ml', null, null, 2600],
        ['the-ordinary-glycolic-acid-7-toning-solution', 'Glycolic Acid 7 Toning Solution', 240, 'ml', null, null, 3200],
        ['the-ordinary-caffeine-solution-5-egcg', 'Caffeine Solution 5 Egcg', 30, 'ml', null, null, 2800],
        ['the-ordinary-niacinamide-10-zinc-1', 'Niacinamide 10 Zinc 1', 30, 'ml', null, null, 2800],
        ['the-ordinary-alpha-arbutin-2-ha', 'Alpha Arbutin 2 Ha', 30, 'ml', null, null, 3200],
        ['the-ordinary-hyaluronic-acid-2-b5', 'Hyaluronic Acid 2 B5', 30, 'ml', null, null, 2800],
        ['the-ordinary-retinol-05-in-squalane', 'Retinol 05 In Squalane', 30, 'ml', null, null, 3200],
        ['the-ordinary-granactive-retinoid-2-emulsion', 'Granactive Retinoid 2 Emulsion', 30, 'ml', null, null, 3400],
        ['the-ordinary-aha-30-bha-2-peeling-solution', 'Aha 30 Bha 2 Peeling Solution', 30, 'ml', null, null, 3200],
        ['the-ordinary-natural-moisturizing-factors-ha', 'Natural Moisturizing Factors Ha', 100, 'ml', null, null, 3000],
        ['the-ordinary-salicylic-acid-2-solution', 'Salicylic Acid 2 Solution', 30, 'ml', null, null, 2800],
        ['the-ordinary-mandelic-acid-10-ha', 'Mandelic Acid 10 Ha', 30, 'ml', null, null, 3000],
        ['the-ordinary-lactic-acid-10-ha', 'Lactic Acid 10 Ha', 30, 'ml', null, null, 3000],
        ['the-ordinary-azelaic-acid-suspension-10', 'Azelaic Acid Suspension 10', 30, 'ml', null, null, 3400],
        ['the-ordinary-vitamin-c-suspension-23-ha-spheres-2', 'Vitamin C Suspension 23 Ha Spheres 2', 30, 'ml', null, null, 3400],
        ['the-ordinary-vitamin-c-suspension-30-in-silicone', 'Vitamin C Suspension 30 In Silicone', 30, 'ml', null, null, 3400],
        ['the-ordinary-buffet-copper-peptides-1', 'Buffet Copper Peptides 1', 30, 'ml', null, null, 4200],
        ['the-ordinary-argireline-solution-10', 'Argireline Solution 10', 30, 'ml', null, null, 3000],

        // Cetaphil
        ['cetaphil-gentle-skin-cleanser', 'Gentle Skin Cleanser', 500, 'ml', null, null, 2800],
        ['cetaphil-oily-skin-cleanser', 'Oily Skin Cleanser', 236, 'ml', null, null, 2200],
        ['cetaphil-daily-facial-cleanser', 'Daily Facial Cleanser', 236, 'ml', null, null, 2200],
        ['cetaphil-hydrating-foaming-cleanser', 'Hydrating Foaming Cleanser', 236, 'ml', null, null, 2400],
        ['cetaphil-moisturizing-lotion', 'Moisturizing Lotion', 473, 'ml', null, null, 3200],
        ['cetaphil-moisturizing-cream', 'Moisturizing Cream', null, null, 453, 'g', 3200],
        ['cetaphil-moisturizing-cream', 'Moisturizing Cream', null, null, 566, 'g', 3700],
        ['cetaphil-sun-spf-50-light-gel', 'Sun Spf 50 Light Gel', 50, 'ml', null, null, 3500],
        ['cetaphil-sun-spf-50-sheer-mineral', 'Sun Spf 50 Sheer Mineral', 50, 'ml', null, null, 3500],
        ['cetaphil-sun-spf-30-daily-facial-sunscreen', 'Sun Spf 30 Daily Facial Sunscreen', 50, 'ml', null, null, 3300],
        ['cetaphil-daily-hydrating-lotion', 'Daily Hydrating Lotion', 88, 'ml', null, null, 2600],
        ['cetaphil-gentle-makeup-remover', 'Gentle Makeup Remover', 125, 'ml', null, null, 2200],
        ['cetaphil-pro-acne-prone-skin-foam-wash', 'Pro Acne Prone Skin Foam Wash', 236, 'ml', null, null, 2800],
        ['cetaphil-pro-acne-control-moisturizer', 'Pro Acne Control Moisturizer', 236, 'ml', null, null, 3200],
        ['cetaphil-pro-restoraderm-skin-restoring-moisturizer', 'Pro Restoraderm Skin Restoring Moisturizer', 296, 'ml', null, null, 3800],
        ['cetaphil-baby-wash-shampoo', 'Baby Wash Shampoo', 400, 'ml', null, null, 2500],
    ];

        foreach ($variants as [$productSlug, $productName, $volume, $volumeUnit, $weight, $weightUnit, $price]) {
            $product = Product::where('slug', $productSlug)->first();

            $sku = strtoupper(Str::slug($productSlug)) . '-DEFAULT';

            ProductVariant::updateOrCreate(
                ['sku' => $sku],
                [
                    'product_id' => $product?->id ?? null,
                    'variant_name' => $product?->name ?? $productName,
                    'weight' => $weight,
                    'weight_unit' => $weightUnit,
                    'volume' => $volume,
                    'volume_unit' => $volumeUnit,
                    'price' => $price,
                    'sales_price' => null,
                    'stock_qty' => 25,
                    'is_default' => true,
                    'is_active' => true,
                ]
            );
        }
    }
}
