<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::factory()->count(50)->create()->each(function (Product $product): void {
            ProductImage::factory()->count(3)->sequence(
                ['is_primary' => true, 'sort_order' => 0],
                ['is_primary' => false, 'sort_order' => 1],
                ['is_primary' => false, 'sort_order' => 2],
            )->create(['product_id' => $product->id]);

            ProductVariant::factory()->count(3)->sequence(
                ['variant_name' => '50 g', 'weight' => 50, 'is_default' => true],
                ['variant_name' => '100 g', 'weight' => 100, 'is_default' => false],
                ['variant_name' => '250 g', 'weight' => 250, 'is_default' => false],
            )->create(['product_id' => $product->id]);
        });
    }
}
