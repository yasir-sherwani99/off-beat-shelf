// import './bootstrap';


import './bootstrap';

// Alpine plugins
import collapse from '@alpinejs/collapse';
// import persist from '@alpinejs/persist';

// Register plugins with Livewire's Alpine instance
document.addEventListener('alpine:init', () => {
    window.Alpine.plugin(collapse);
    // window.Alpine.plugin(persist);
});

// Template libraries
import Swiper from 'swiper/bundle';
import "swiper/css/bundle";
import ApexCharts from 'apexcharts';
import GLightbox from 'glightbox';
import Isotope from 'isotope-layout';
import imagesLoaded from 'imagesloaded';
import lightGallery from 'lightgallery';
import noUiSlider from 'nouislider';
import wowScriptUrl from 'wowjs/dist/wow.js?url';

// Make libraries available to template scripts if needed
window.Swiper = Swiper;
window.ApexCharts = ApexCharts;
window.GLightbox = GLightbox;
window.Isotope = Isotope;
window.imagesLoaded = imagesLoaded;
window.lightGallery = lightGallery;
window.noUiSlider = noUiSlider;
const wowScript = document.createElement('script');
wowScript.src = wowScriptUrl;
wowScript.onload = () => {
    if (typeof window.WOW !== 'function') {
        console.error('WOW.js loaded but did not expose its constructor.');
        return;
    }

    new window.WOW({
        animateClass: 'animate__animated',
        offset: 0,
        mobile: true,
        live: true,
    }).init();
};
wowScript.onerror = () => {
    console.error('Failed to load WOW.js.');
};
document.head.append(wowScript);

import "./components/category-slider-21";
import "./components/beauty-22-slider";
import "./components/best-selling-slider-22";
import "./components/new-arrival-slider-22";
// import "./components/new-launch-item-slider";
import "./components/favorite-category-slider";
import "./components/beauty-care-products-slider";
import "./components/product-details-10-slider";
import "./components/related-product-slider";
import "./components/scroll-to-top";

