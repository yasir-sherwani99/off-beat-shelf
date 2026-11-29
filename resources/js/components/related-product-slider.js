import { Navigation } from "swiper/modules";

export const initRelatedProductSlider = () => {
  const container = document.querySelector(".related-product-slider");
  if (!container) return;

  new window.Swiper(container, {
    modules: [Navigation],
    slidesPerView: 1,
    spaceBetween: 16,
    loop: true,
    navigation: {
      nextEl: ".related-product-next",
      prevEl: ".related-product-prev",
    },
    breakpoints: {
      480: {
        slidesPerView: 2,
        spaceBetween: 16,
      },
      768: {
        slidesPerView: 2,
        spaceBetween: 20,
      },
      1024: {
        slidesPerView: 3,
        spaceBetween: 24,
      },
      1280: {
        slidesPerView: 5,
        spaceBetween: 24,
      },
    },
  });
};

document.addEventListener("DOMContentLoaded", initRelatedProductSlider);
