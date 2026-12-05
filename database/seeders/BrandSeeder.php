<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Brand;

class BrandSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $brands = [
            'CeraVe',
            'The Ordinary',
            'Cetaphil',
            'Neutrogena',
            'OBS',
        ];

        foreach ($brands as $index => $name) {
            Brand::updateOrCreate(
                ['slug' => str()->slug($name)],
                [
                    'name' => $name,
                    'is_active' => true
                ]
            );
        }
    }
}
