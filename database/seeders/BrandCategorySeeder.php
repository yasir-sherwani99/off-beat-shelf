<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Brand;
use App\Models\Category;

class BrandCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $skincare = Category::where('slug', 'skincare')->firstOrFail();

        $brands = Brand::whereIn('slug', [
            'cerave',
            'the-ordinary',
            'cetaphil',
            'neutrogena',
        ])->get();

        foreach ($brands as $brand) {
            $brand->categories()->syncWithoutDetaching([
                $skincare->id,
            ]);
        }
    }
}
