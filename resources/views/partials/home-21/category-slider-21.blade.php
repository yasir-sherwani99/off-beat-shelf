<section class="py-12">
    <div class="custom-container">
        <div class="mb-8 flex flex-col items-center justify-between gap-5 sm:mb-12 sm:flex-row">
            <div class="wow animate__fadeInUp text-center sm:text-left" data-wow-duration="1.2s">
                <h2 class="text-gray-primary text-32 leading-12 font-bold">
                    Shop By Category
                </h2>
                <p class="text-gray-secondary text-base font-medium">
                    Explore the formulations our community can’t live without
                </p>
            </div>
            <div class="flex items-center gap-4 sm:gap-6">
                <button aria-label="Previous slide"
                    class="category-21-prev bg-gray-tertiary/8 hover:bg-primary-main hover:text-success-light flex size-12 items-center justify-center rounded-full transition-all duration-300 [&amp;.swiper-button-disabled]:pointer-events-none [&amp;.swiper-button-disabled]:opacity-40">
                    <svg fill="none" height="24" viewbox="0 0 24 24" width="24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M15 6L9.70711 11.2929C9.37377 11.6262 9.20711 11.7929 9.20711 12C9.20711 12.2071 9.37377 12.3738 9.70711 12.7071L15 18"
                            stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5">
                        </path>
                    </svg>
                </button>
                <button aria-label="Next slide"
                    class="category-21-next bg-gray-tertiary/8 hover:bg-primary-main hover:text-success-light flex size-12 items-center justify-center rounded-full transition-all duration-300 [&amp;.swiper-button-disabled]:pointer-events-none [&amp;.swiper-button-disabled]:opacity-40">
                    <svg fill="none" height="24" viewbox="0 0 24 24" width="24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M9 18L14.2929 12.7071C14.6262 12.3738 14.7929 12.2071 14.7929 12C14.7929 11.7929 14.6262 11.6262 14.2929 11.2929L9 6"
                            stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5">
                        </path>
                    </svg>
                </button>
            </div>
        </div>
        <div class="relative">
            <!-- Slider Container -->
            <div class="swiper category-21-slider">
                <div class="swiper-wrapper pb-1">
                    @foreach ($categories as $category)
                        <livewire:category-card :category="$category" />
                    @endforeach
                    <!-- Slide 1 -->
                    {{-- <div class="wow animate__fadeInUp swiper-slide" data-wow-duration="1.2s">
                        <a class="group/slide flex flex-col items-center justify-center gap-4 text-center"
                            href="product-details-6.html">
                            <div class="rounded-xl transition-all duration-300 group-hover/slide:scale-105">
                                <img alt="Urban Backpacks" class="transition-transform duration-500"
                                    src="{{ asset('theme/images/home-22/category/cat-1.webp') }}" />
                            </div>
                            <span
                                class="group-hover/slide:text-primary-main text-gray-primary flex items-center gap-1 text-base font-medium transition-colors duration-300">
                                Urban Backpacks
                            </span>
                        </a>
                    </div> --}}
                    <!-- Slide 2 -->
                    {{-- <div class="wow animate__fadeInUp swiper-slide" data-wow-duration="1.2s" data-wow-delay="0.1s">
                        <a class="group/slide flex flex-col items-center justify-center gap-4 text-center"
                            href="product-details-6.html">
                            <div class="rounded-xl transition-all duration-300 group-hover/slide:scale-105">
                                <img alt="Travel Bags" class="max-h-full max-w-full transition-transform duration-500"
                                    src={{ asset('theme/images/home-22/category/cat-2.webp') }} />
                            </div>
                            <span
                                class="group-hover/slide:text-primary-main text-gray-primary flex items-center gap-1 text-base font-medium transition-colors duration-300">
                                Travel Bags
                            </span>
                        </a>
                    </div> --}}
                    <!-- Slide 3 -->
                    {{-- <div class="wow animate__fadeInUp swiper-slide" data-wow-duration="1.2s" data-wow-delay="0.2s">
                        <a class="group/slide flex flex-col items-center justify-center gap-4 text-center"
                            href="product-details-6.html">
                            <div class="rounded-xl transition-all duration-300 group-hover/slide:scale-105">
                                <img alt="Briefcases" class="max-h-full max-w-full transition-transform duration-500"
                                    src="{{ asset('theme/images/home-22/category/cat-3.webp') }}" />
                            </div>
                            <span
                                class="group-hover/slide:text-primary-main text-gray-primary flex items-center gap-1 text-base font-medium transition-colors duration-300">
                                Briefcases
                            </span>
                        </a>
                    </div> --}}
                    <!-- Slide 4 -->
                    {{-- <div class="wow animate__fadeInUp swiper-slide" data-wow-duration="1.2s"
                        data-wow-delay="0.30000000000000004s">
                        <a class="group/slide flex flex-col items-center justify-center gap-4 text-center"
                            href="product-details-6.html">
                            <div class="rounded-xl transition-all duration-300 group-hover/slide:scale-105">
                                <img alt="Totes &amp; Shoppers"
                                    class="max-h-full max-w-full transition-transform duration-500"
                                    src="{{ asset('theme/images/home-22/category/cat-4.webp') }}" />
                            </div>
                            <span
                                class="group-hover/slide:text-primary-main text-gray-primary flex items-center gap-1 text-base font-medium transition-colors duration-300">
                                Totes &amp; Shoppers
                            </span>
                        </a>
                    </div> --}}
                    <!-- Slide 5 -->
                    {{-- <div class="wow animate__fadeInUp swiper-slide" data-wow-duration="1.2s" data-wow-delay="0.4s">
                        <a class="group/slide flex flex-col items-center justify-center gap-4 text-center"
                            href="product-details-6.html">
                            <div class="rounded-xl transition-all duration-300 group-hover/slide:scale-105">
                                <img alt="Messenger Bags"
                                    class="max-h-full max-w-full transition-transform duration-500"
                                    src="{{ asset('theme/images/home-22/category/cat-5.webp') }}" />
                            </div>
                            <span
                                class="group-hover/slide:text-primary-main text-gray-primary flex items-center gap-1 text-base font-medium transition-colors duration-300">
                                Messenger Bags
                            </span>
                        </a>
                    </div> --}}
                    <!-- Slide 6 -->
                    {{-- <div class="wow animate__fadeInUp swiper-slide" data-wow-duration="1.2s" data-wow-delay="0.5s">
                        <a class="group/slide flex flex-col items-center justify-center gap-4 text-center"
                            href="product-details-6.html">
                            <div class="rounded-xl transition-all duration-300 group-hover/slide:scale-105">
                                <img alt="Crossbody Bags"
                                    class="max-h-full max-w-full transition-transform duration-500"
                                    src="{{ asset('theme/images/home-22/category/cat-6.webp') }}" />
                            </div>
                            <span
                                class="group-hover/slide:text-primary-main text-gray-primary flex items-center gap-1 text-base font-medium transition-colors duration-300">
                                Crossbody Bags
                            </span>
                        </a>
                    </div> --}}
                    <!-- Slide 7 -->
                    {{-- <div class="wow animate__fadeInUp swiper-slide" data-wow-duration="1.2s"
                        data-wow-delay="0.6000000000000001s">
                        <a class="group/slide flex flex-col items-center justify-center gap-4 text-center"
                            href="product-details-6.html">
                            <div class="rounded-xl transition-all duration-300 group-hover/slide:scale-105">
                                <img alt="Duffel Bags" class="max-h-full max-w-full transition-transform duration-500"
                                    src="{{ asset('theme/images/home-22/category/cat-7.webp') }}" />
                            </div>
                            <span
                                class="group-hover/slide:text-primary-main text-gray-primary flex items-center gap-1 text-base font-medium transition-colors duration-300">
                                Duffel Bags
                            </span>
                        </a>
                    </div> --}}
                    <!-- Slide 3 -->
                    {{-- <div class="wow animate__fadeInUp swiper-slide" data-wow-duration="1.2s"
                        data-wow-delay="0.7000000000000001s">
                        <a class="group/slide flex flex-col items-center justify-center gap-4 text-center"
                            href="product-details-6.html">
                            <div class="rounded-xl transition-all duration-300 group-hover/slide:scale-105">
                                <img alt="Briefcases" class="max-h-full max-w-full transition-transform duration-500"
                                    src="{{ asset('theme/images/home-22/category/cat-3.webp') }}" />
                            </div>
                            <span
                                class="group-hover/slide:text-primary-main text-gray-primary flex items-center gap-1 text-base font-medium transition-colors duration-300">
                                Briefcases
                            </span>
                        </a>
                    </div> --}}
                </div>
            </div>
        </div>
    </div>
</section>
