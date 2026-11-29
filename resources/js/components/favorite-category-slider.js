import { Navigation } from "swiper/modules";

export const initFavoriteCategorySlider = () => {
  const container = document.querySelector(".favorite-category-slider");
  if (!container) return;

  new window.Swiper(container, {
    modules: [Navigation],
    slidesPerView: 1,
    spaceBetween: 16,
    loop: false,
    navigation: {
      nextEl: ".favorite-category-next",
      prevEl: ".favorite-category-prev",
    },
    breakpoints: {
      480: {
        slidesPerView: 1.5,
        spaceBetween: 16,
      },
      768: {
        slidesPerView: 2,
        spaceBetween: 20,
      },
      1024: {
        slidesPerView: 2.5,
        spaceBetween: 24,
      },
      1280: {
        slidesPerView: 4,
        spaceBetween: 24,
      },
    },
  });
};

document.addEventListener("DOMContentLoaded", initFavoriteCategorySlider);
