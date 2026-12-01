<?php

namespace Database\Factories;

use App\Models\ProductImage;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<ProductImage>
 */
class ProductImageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'product_id' => null,
            'image' => 'products/'.Str::uuid().'.jpg',
            'alt_text' => fake()->sentence(),
            'is_primary' => false,
            'sort_order' => fake()->numberBetween(0, 5),
        ];
    }
}
