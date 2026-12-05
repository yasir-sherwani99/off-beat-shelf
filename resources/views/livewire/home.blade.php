<main>
    @include('partials.home-21.hero-21')

    @include('partials.home-21.category-slider-21', ['categories' => $categories])

    @include('partials.home-21.todays-offer-slider', ['products' => $products])

    @include('partials.common.discount-cta')

    @include('partials.home-21.best-selling-21')

    @include('partials.home-21.3-col-cta')

    @include('partials.home-21.brand-logo-21')

    @include('partials.home-21.new-arrival-21')

    @include('partials.home-21.favorites-21')

    @include('partials.home-21.2-col-cta')

    @include('partials.home-21.beauty-tab')

    @include('partials.home-21.shop-by-brand')

    @include('partials.home-21.limited-time-deals-slider')

    @include('partials.home-21.favorites-category-slider')

    @include('partials.home-21.beauty-care-products-slider')

    @include('partials.layout.footer-top-1')
</main>
