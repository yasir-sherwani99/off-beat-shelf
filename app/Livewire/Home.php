<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;
use App\Models\Category;

class Home extends Component
{
    public function render()
    {
        $products = Product::with([
            'category',
            'variants' => fn ($query) => $query->where('is_default', true),
        ])
            ->active()
            ->latest()
            ->take(8)
            ->get();

        $categories = Category::active()
            ->latest()
            ->take(8)
            ->get();

        // dd($products);

        return view('livewire.home', [
            'products' => $products,
            'categories' => $categories 
        ])->layout('layouts.app');
    }
}
