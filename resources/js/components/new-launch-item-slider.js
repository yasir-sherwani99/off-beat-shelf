import { Navigation } from "swiper/modules";

export const initNewLaunchSlider = () => {
  const container = document.querySelector(".new-item-product-slider");
  if (!container) return;

  new window.Swiper(container, {
    modules: [Navigation],
    slidesPerView: 1,
    spaceBetween: 16,
    loop: false,
    navigation: {
      nextEl: ".new-launch-item-next",
      prevEl: ".new-launch-item-prev",
    },
    pagination: {
      el: ".new-launch-item-pagination",
      type: "progressbar",
    },
    breakpoints: {
      480: {
        slidesPerView: 2,
        spaceBetween: 16,
      },
      768: {
        slidesPerView: 2.5,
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

document.addEventListener("DOMContentLoaded", initNewLaunchSlider);
