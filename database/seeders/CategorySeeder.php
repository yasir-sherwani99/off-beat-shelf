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
        // Main Categories
        $skincare = Category::create([
            'name' => 'Skincare',
            'slug' => 'skincare',
            'parent_id' => null,
            'description' => 'Skincare products for healthy skin',
            'is_active' => true
        ]);

        $makeup = Category::create([
            'name' => 'Makeup',
            'slug' => 'makeup',
            'parent_id' => null,
            'description' => 'Makeup and beauty products',
            'is_active' => true
        ]);

        $organic = Category::create([
            'name' => 'Organic Products',
            'slug' => 'organic-products',
            'parent_id' => null,
            'description' => 'Organic and eco-friendly products',
            'is_active' => true
        ]);

        // Skincare Subcategories
        $skincareSubcategories = [
            'Cleansers',
            'Moisturizers',
            'Serums',
            'Sunscreens',
            'Eye Care',
            'Body Care',
        ];

        foreach ($skincareSubcategories as $index => $name) {
            Category::create([
                'name' => $name,
                'slug' => str()->slug($name),
                'parent_id' => $skincare->id,
                'is_active' => true
            ]);
        }

        // Makeup Subcategories
        $makeupSubcategories = [
            'Foundation',
            'Lipstick',
            'Concealer',
            'Mascara',
            'Blush',
        ];

        foreach ($makeupSubcategories as $index => $name) {
            Category::create([
                'name' => $name,
                'slug' => str()->slug($name),
                'parent_id' => $makeup->id,
                'is_active' => true
            ]);
        }

        // Organic Products Subcategories
        $organicSubcategories = [
            'Honey',
            'Olive Oil',
        ];

        foreach ($organicSubcategories as $index => $name) {
            Category::create([
                'name' => $name,
                'slug' => str()->slug($name),
                'parent_id' => $organic->id,
                'is_active' => true
            ]);
        }
    }
}
