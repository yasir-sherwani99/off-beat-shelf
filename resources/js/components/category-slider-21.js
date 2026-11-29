import { Navigation } from "swiper/modules";

export const initCategory21Slider = () => {
  const container = document.querySelector(".category-21-slider");
  if (!container) return;

  new window.Swiper(container, {
    modules: [Navigation],
    slidesPerView: 2,
    spaceBetween: 20,
    loop: true,
    navigation: {
      nextEl: ".category-21-next",
      prevEl: ".category-21-prev",
    },
    breakpoints: {
      640: {
        slidesPerView: 3,
        spaceBetween: 20,
      },
      768: {
        slidesPerView: 4,
        spaceBetween: 24,
      },
      1024: {
        slidesPerView: 5,
        spaceBetween: 30,
      },
      1280: {
        slidesPerView: 6,
        spaceBetween: 30,
      },
      1400: {
        slidesPerView: 7,
        spaceBetween: 30,
      },
    },
  });
};

document.addEventListener("DOMContentLoaded", initCategory21Slider);
