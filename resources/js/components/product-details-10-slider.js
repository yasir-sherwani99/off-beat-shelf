import { Navigation, Thumbs } from "swiper/modules";

// export const initProductDetails10Slider = () => {
//   document.querySelectorAll(".product-main-slider").forEach((mainElement) => {
//     const gallery = mainElement.closest(".flex.flex-col-reverse");
//     const thumbsElement = gallery?.querySelector(".product-thumbs-slider");

//     if (!gallery || !thumbsElement) return;

//     const thumbs = new window.Swiper(thumbsElement, {
//       modules: [Thumbs],
//       spaceBetween: 8,
//       slidesPerView: 6,
//       watchSlidesProgress: true,
//       breakpoints: {
//         768: {
//           direction: "vertical",
//           spaceBetween: 16,
//         },
//       },
//     });

//     new window.Swiper(mainElement, {
//       modules: [Navigation, Thumbs],
//       slidesPerView: 1,
//       navigation: {
//         nextEl: gallery.querySelector(".product-main-next"),
//         prevEl: gallery.querySelector(".product-main-prev"),
//       },
//       thumbs: {
//         swiper: thumbs,
//       },
//     });
//   });
// };

// document.addEventListener("DOMContentLoaded", initProductDetails10Slider);

import GLightbox from "glightbox";

export const initProductSliders = () => {
  const thumbsContainer = document.querySelector(".product-thumbs-slider");
  const mainContainer = document.querySelector(".product-main-slider");

  if (thumbsContainer && mainContainer) {
    const thumbsSwiper = new window.Swiper(thumbsContainer, {
      modules: [Thumbs],
      spaceBetween: 12,
      slidesPerView: 5,
      freeMode: true,
      watchSlidesProgress: true,
      direction: "vertical",
      breakpoints: {
        320: {
          direction: "horizontal",
          slidesPerView: 4,
          spaceBetween: 16,
        },
        768: {
          direction: "vertical",
          slidesPerView: 6,
          spaceBetween: 20,
        },
      },
    });

    new window.Swiper(mainContainer, {
      modules: [Navigation, Thumbs],
      spaceBetween: 10,
      navigation: {
        nextEl: ".product-main-next",
        prevEl: ".product-main-prev",
      },
      thumbs: {
        swiper: thumbsSwiper,
      },
    });

    GLightbox({
      selector: ".glightbox-gallery",
      touchNavigation: true,
      loop: true,
    });
  }

  const thumbsContainer3 = document.querySelector(".product-thumbs-slider-3");
  const mainContainer3 = document.querySelector(".product-main-slider-3");

  if (thumbsContainer3 && mainContainer3) {
    const thumbsSwiper3 = new window.Swiper(".product-thumbs-slider-3", {
      spaceBetween: 12,
      slidesPerView: 4,
      freeMode: true,
      watchSlidesProgress: true,
      direction: "horizontal",
      breakpoints: {
        768: {
          slidesPerView: 6,
          spaceBetween: 16,
        },
      },
    });

    new window.Swiper(".product-main-slider-3", {
      spaceBetween: 10,
      navigation: {
        nextEl: ".product-main-next-3",
        prevEl: ".product-main-prev-3",
      },
      thumbs: {
        swiper: thumbsSwiper3,
      },
    });

    GLightbox({
      selector: ".glightbox-gallery-3",
      touchNavigation: true,
      loop: true,
    });
  }

  const couponContainer = document.querySelector(".coupon-slider");
  if (couponContainer) {
    new window.Swiper(".coupon-slider", {
      slidesPerView: 1.3,
      spaceBetween: 12,
      loop: false,
      breakpoints: {
        576: {
          slidesPerView: 1.8,
          spaceBetween: 16,
        },
        1024: {
          slidesPerView: 2.3,
          spaceBetween: 16,
        },
      },
    });
  }

  const bundleContainer = document.querySelector(".bundle-buy-slider");
  if (bundleContainer) {
    new window.Swiper(".bundle-buy-slider", {
      slidesPerView: 1,
      spaceBetween: 16,
      loop: false,
      pagination: {
        el: ".bundle-buy-pagination",
        type: "progressbar",
      },
      breakpoints: {
        576: {
          slidesPerView: 1,
          spaceBetween: 20,
        },
        768: {
          slidesPerView: 2,
          spaceBetween: 24,
        },
        1024: {
          slidesPerView: 2.5,
          spaceBetween: 24,
        },
        1200: {
          slidesPerView: 2,
          spaceBetween: 24,
        },
      },
    });
  }
};

document.addEventListener("DOMContentLoaded", initProductSliders);

