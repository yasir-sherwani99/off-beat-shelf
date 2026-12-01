<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->words(3, true);

        return [
            'brand_id' => null,
            'category_id' => null,
            'name' => $name,
            'slug' => Str::slug($name),
            'sku' => Str::upper(Str::random(12)),
            'short_description' => fake()->sentence(),
            'description' => fake()->paragraphs(2, true),
            'meta_title' => $name,
            'meta_description' => fake()->sentence(),
            'is_featured' => fake()->boolean(20),
            'is_active' => true,
        ];
    }
}
