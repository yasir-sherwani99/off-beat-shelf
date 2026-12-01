<?php

namespace Database\Factories;

use App\Models\ProductVariant;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<ProductVariant>
 */
class ProductVariantFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $weight = fake()->randomElement([50, 100, 250, 500, 1000]);
        $price = fake()->randomFloat(2, 5, 200);

        return [
            'product_id' => null,
            'variant_name' => "{$weight} g",
            'sku' => Str::upper(Str::random(12)),
            'weight' => $weight,
            'weight_unit' => 'g',
            'volume' => null,
            'volume_unit' => null,
            'price' => $price,
            'sales_price' => fake()->boolean(25) ? round($price * 0.9, 2) : null,
            'stock_qty' => fake()->numberBetween(0, 200),
            'is_default' => false,
            'is_active' => true,
        ];
    }
}
