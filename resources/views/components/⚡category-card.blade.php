<?php

use Livewire\Component;

new class extends Component
{
    public $category;
    public $image;

    public function mount($category)
    {
        $this->category = $category;
        $this->image = $category->image
            ? asset($category->image)
            : asset('theme/images/home-22/category/cat-1.webp');
    }
};
?>

<div class="wow animate__fadeInUp swiper-slide" data-wow-duration="1.2s">
    <a class="group/slide flex flex-col items-center justify-center gap-4 text-center"
        href="{{ route('shop', ['category' => $category->slug]) }}">
        <div class="rounded-xl transition-all duration-300 group-hover/slide:scale-105">
            <img 
                alt="{{ $category->name }}" 
                class="transition-transform duration-500"
                src="{{ $image }}" />
        </div>
        <span
            class="group-hover/slide:text-primary-main text-gray-primary flex items-center gap-1 text-base font-medium transition-colors duration-300">
            {{ $category->name }}
        </span>
    </a>
</div>