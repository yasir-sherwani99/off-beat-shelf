<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $categories = [
            [
                'name' => 'Cosmetics',
                'slug' => 'cosmetics',
                'description' => 'Cosmetics and beauty products',
                'image' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Herbal Products',
                'slug' => 'herbal-products',
                'description' => 'Natural and herbal products',
                'image' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Organic Products',
                'slug' => 'organic-products',
                'description' => 'Organic and eco-friendly products',
                'image' => null,
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
