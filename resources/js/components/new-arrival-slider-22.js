import { Navigation } from "swiper/modules";

export const initNewArrival22Slider = () => {
  const container = document.querySelector(".new-arrival-22-slider");
  if (!container) return;

  new window.Swiper(container, {
    modules: [Navigation],
    slidesPerView: 1,
    spaceBetween: 16,
    loop: false,
    navigation: {
      nextEl: ".new-arrival-22-next",
      prevEl: ".new-arrival-22-prev",
    },
    breakpoints: {
      480: {
        slidesPerView: 1,
        spaceBetween: 16,
      },
      768: {
        slidesPerView: 2,
        spaceBetween: 20,
      },
      1024: {
        slidesPerView: 4,
        spaceBetween: 24,
      },
      1280: {
        slidesPerView: 4,
        spaceBetween: 24,
      },
    },
  });
};

document.addEventListener("DOMContentLoaded", initNewArrival22Slider);
