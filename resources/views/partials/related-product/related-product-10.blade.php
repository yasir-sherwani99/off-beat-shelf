<section class="pt-12 pb-12 lg:pb-24">
  <div class="custom-container">
    <div
      class="mb-8 flex flex-col items-center justify-between gap-5 sm:mb-12 sm:flex-row"
    >
      <div class="text-center sm:text-left">
        <h2 class="text-gray-primary text-32 leading-12 font-bold">
          Relevance Products
        </h2>
      </div>
      <div class="flex items-center gap-4 sm:gap-6">
        <button
          class="related-product-prev bg-gray-tertiary/8 hover:bg-primary-main hover:text-success-light flex size-12 items-center justify-center rounded-full transition-all duration-300 [&.swiper-button-disabled]:pointer-events-none [&.swiper-button-disabled]:opacity-40"
        >
          <svg
            xmlns="http://www.w3.org/2000/svg"
            width="24"
            height="24"
            viewBox="0 0 24 24"
            fill="none"
          >
            <path
              d="M15 6L9.70711 11.2929C9.37377 11.6262 9.20711 11.7929 9.20711 12C9.20711 12.2071 9.37377 12.3738 9.70711 12.7071L15 18"
              stroke="currentColor"
              stroke-width="1.5"
              stroke-linecap="round"
              stroke-linejoin="round"
            />
          </svg>
        </button>
        <button
          class="related-product-next bg-gray-tertiary/8 hover:bg-primary-main hover:text-success-light flex size-12 items-center justify-center rounded-full transition-all duration-300 [&.swiper-button-disabled]:pointer-events-none [&.swiper-button-disabled]:opacity-40"
        >
          <svg
            xmlns="http://www.w3.org/2000/svg"
            width="24"
            height="24"
            viewBox="0 0 24 24"
            fill="none"
          >
            <path
              d="M9 18L14.2929 12.7071C14.6262 12.3738 14.7929 12.2071 14.7929 12C14.7929 11.7929 14.6262 11.6262 14.2929 11.2929L9 6"
              stroke="currentColor"
              stroke-width="1.5"
              stroke-linecap="round"
              stroke-linejoin="round"
            />
          </svg>
        </button>
      </div>
    </div>
    <div class="swiper related-product-slider overflow-hidden">
      <div class="swiper-wrapper">
        <article class="swiper-slide">
          <div
            class="flex flex-col gap-3.5 rounded-xl border border-gray-300 p-4"
          >
            <div class="relative">
              <a
                href="product-details-6.html"
                class="relative block overflow-hidden rounded-lg"
              >
                <img
                  src="{{ asset('theme/images/related-product-10/product-1.webp') }}"
                  class="w-full rounded-lg transition-transform duration-300 hover:scale-110"
                  alt="product"
                />
              </a>

              <div class="absolute top-2 left-0 inline-block">
                <svg
                  xmlns="http://www.w3.org/2000/svg"
                  width="67"
                  height="22"
                  viewBox="0 0 67 22"
                  fill="none"
                >
                  <path
                    d="M67 0L65.2314 1.86426L67 3.54199L65.2314 5.59277L67 7.27148L65.2314 9.13574L67 11L65.2314 12.8643L67 14.7285L65.2314 16.5928L67 18.458L65.2314 20.1357L67 22H0V0H67Z"
                    fill="#CB0233"
                  />
                </svg>
                <span
                  class="absolute inset-0 z-10 flex items-center justify-center text-xs font-medium text-white uppercase"
                >
                  15% off
                </span>
              </div>
              <!-- Wishlist -->
              <div x-data="{ liked: false }">
                <button
                  @click="liked = !liked"
                  :class="liked
      ? 'bg-error-dark text-white'
      : 'bg-white text-gray-secondary'"
                  class="absolute top-3 right-3 flex size-8 items-center justify-center rounded-full transition-all duration-300"
                >
                  <svg
                    xmlns="http://www.w3.org/2000/svg"
                    width="18"
                    height="18"
                    viewBox="0 0 18 18"
                    fill="none"
                  >
                    <path
                      d="M14.5969 2.99561C12.5857 1.76192 10.8303 2.25909 9.77576 3.05101C9.34339 3.37572 9.1272 3.53807 9 3.53807C8.8728 3.53807 8.65661 3.37572 8.22424 3.05101C7.16971 2.25909 5.41431 1.76192 3.40308 2.99561C0.763551 4.6147 0.166291 9.95614 6.25465 14.4625C7.41429 15.3208 7.99411 15.75 9 15.75C10.0059 15.75 10.5857 15.3208 11.7454 14.4625C17.8337 9.95614 17.2364 4.6147 14.5969 2.99561Z"
                      stroke="currentColor"
                      stroke-linecap="round"
                    />
                  </svg>
                </button>
              </div>
            </div>
            <h3
              class="text-gray-primary hover:text-primary-main line-clamp-2 text-base leading-6 font-medium"
            >
              <a href="product-details-6.html">
                Farm Fresh Milk – Pure Pasteurized Daily Nutrition
              </a>
            </h3>
            <div class="flex items-center gap-1">
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="18"
                height="18"
                viewBox="0 0 18 18"
                fill="none"
              >
                <path
                  d="M13.1701 15.75C13.0501 15.7505 12.9318 15.7222 12.8251 15.6675L9.00009 13.665L5.17509 15.6675C4.92169 15.8008 4.61453 15.7781 4.38341 15.6092C4.15228 15.4402 4.03751 15.1544 4.08759 14.8725L4.83759 10.65L1.74759 7.65003C1.55113 7.45398 1.479 7.16547 1.56009 6.90003C1.64877 6.6281 1.8844 6.43028 2.16759 6.39003L6.44259 5.76753L8.32509 1.92003C8.4504 1.66129 8.71259 1.49695 9.00009 1.49695C9.28758 1.49695 9.54977 1.66129 9.67509 1.92003L11.5801 5.76003L15.8551 6.38253C16.1383 6.42278 16.3739 6.6206 16.4626 6.89253C16.5437 7.15797 16.4715 7.44648 16.2751 7.64253L13.1851 10.6425L13.9351 14.865C13.9898 15.1521 13.8727 15.4448 13.6351 15.615C13.4993 15.7102 13.3357 15.7577 13.1701 15.75Z"
                  fill="#FFC107"
                />
              </svg>
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="15"
                height="15"
                viewBox="0 0 15 15"
                fill="none"
              >
                <path
                  d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                  fill="#FFC107"
                />
              </svg>
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="15"
                height="15"
                viewBox="0 0 15 15"
                fill="none"
              >
                <path
                  d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                  fill="#FFC107"
                />
              </svg>
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="15"
                height="15"
                viewBox="0 0 15 15"
                fill="none"
              >
                <path
                  d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                  fill="#FFC107"
                />
              </svg>
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="15"
                height="15"
                viewBox="0 0 15 15"
                fill="none"
              >
                <path
                  d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                  fill="#919EAB"
                />
              </svg>
              <span class="text-gray-secondary text-sm"> (189) </span>
            </div>
            <div class="flex items-center gap-3">
              <span class="text-gray-primary text-base font-medium"
                >$27.49</span
              >
              <span class="text-gray-tertiary text-sm line-through"
                >$29.99</span
              >
            </div>
            <button
              class="bg-primary-main hover:bg-primary-main-dark text-success-light flex w-full items-center justify-center gap-2 rounded-lg px-4 py-3 text-sm font-medium transition-all duration-300 hover:text-white"
            >
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="20"
                height="20"
                viewBox="0 0 20 20"
                fill="none"
              >
                <g clip-path="url(#clip0_37995_40602)">
                  <path
                    d="M6.6665 13.3333L13.9333 12.7278C16.207 12.5383 16.7174 12.0417 16.9694 9.77406L17.4998 5"
                    stroke="currentColor"
                    stroke-width="1.5"
                    stroke-linecap="round"
                  />
                  <path
                    d="M5 5L18.3333 5"
                    stroke="currentColor"
                    stroke-width="1.5"
                    stroke-linecap="round"
                  />
                  <circle
                    cx="4.99967"
                    cy="16.6667"
                    r="1.66667"
                    stroke="currentColor"
                    stroke-width="1.5"
                  />
                  <circle
                    cx="14.1667"
                    cy="16.6667"
                    r="1.66667"
                    stroke="currentColor"
                    stroke-width="1.5"
                  />
                  <path
                    d="M6.66667 16.6666L12.5 16.6666"
                    stroke="currentColor"
                    stroke-width="1.5"
                    stroke-linecap="round"
                  />
                  <path
                    d="M1.6665 1.66663L2.47151 1.66663C3.25874 1.66663 3.94495 2.18712 4.13589 2.92907L6.61527 12.5637C6.74057 13.0506 6.63334 13.5664 6.32337 13.9679L5.52661 15"
                    stroke="currentColor"
                    stroke-width="1.5"
                    stroke-linecap="round"
                  />
                </g>
                <defs>
                  <clipPath id="clip0_37995_40602">
                    <rect width="20" height="20" fill="white" />
                  </clipPath>
                </defs>
              </svg>
              Add to Cart
            </button>
          </div>
        </article>
        <article class="swiper-slide">
          <div
            class="flex flex-col gap-3.5 rounded-xl border border-gray-300 p-4"
          >
            <div class="relative">
              <a
                href="product-details-6.html"
                class="relative block overflow-hidden rounded-lg"
              >
                <img
                  src="{{ asset('theme/images/related-product-10/product-2.webp') }}"
                  class="w-full rounded-lg transition-transform duration-300 hover:scale-110"
                  alt="product"
                />
              </a>

              <div class="absolute top-2 left-0 inline-block">
                <svg
                  xmlns="http://www.w3.org/2000/svg"
                  width="67"
                  height="22"
                  viewBox="0 0 67 22"
                  fill="none"
                >
                  <path
                    d="M67 0L65.2314 1.86426L67 3.54199L65.2314 5.59277L67 7.27148L65.2314 9.13574L67 11L65.2314 12.8643L67 14.7285L65.2314 16.5928L67 18.458L65.2314 20.1357L67 22H0V0H67Z"
                    fill="#CB0233"
                  />
                </svg>
                <span
                  class="absolute inset-0 z-10 flex items-center justify-center text-xs font-medium text-white uppercase"
                >
                  15% off
                </span>
              </div>
              <!-- Wishlist -->
              <div x-data="{ liked: false }">
                <button
                  @click="liked = !liked"
                  :class="liked
      ? 'bg-error-dark text-white'
      : 'bg-white text-gray-secondary'"
                  class="absolute top-3 right-3 flex size-8 items-center justify-center rounded-full transition-all duration-300"
                >
                  <svg
                    xmlns="http://www.w3.org/2000/svg"
                    width="18"
                    height="18"
                    viewBox="0 0 18 18"
                    fill="none"
                  >
                    <path
                      d="M14.5969 2.99561C12.5857 1.76192 10.8303 2.25909 9.77576 3.05101C9.34339 3.37572 9.1272 3.53807 9 3.53807C8.8728 3.53807 8.65661 3.37572 8.22424 3.05101C7.16971 2.25909 5.41431 1.76192 3.40308 2.99561C0.763551 4.6147 0.166291 9.95614 6.25465 14.4625C7.41429 15.3208 7.99411 15.75 9 15.75C10.0059 15.75 10.5857 15.3208 11.7454 14.4625C17.8337 9.95614 17.2364 4.6147 14.5969 2.99561Z"
                      stroke="currentColor"
                      stroke-linecap="round"
                    />
                  </svg>
                </button>
              </div>
            </div>
            <h3
              class="text-gray-primary hover:text-primary-main line-clamp-2 text-base leading-6 font-medium"
            >
              <a href="product-details-6.html">
                Farm Fresh Milk – Pure Pasteurized Daily Nutrition
              </a>
            </h3>
            <div class="flex items-center gap-1">
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="18"
                height="18"
                viewBox="0 0 18 18"
                fill="none"
              >
                <path
                  d="M13.1701 15.75C13.0501 15.7505 12.9318 15.7222 12.8251 15.6675L9.00009 13.665L5.17509 15.6675C4.92169 15.8008 4.61453 15.7781 4.38341 15.6092C4.15228 15.4402 4.03751 15.1544 4.08759 14.8725L4.83759 10.65L1.74759 7.65003C1.55113 7.45398 1.479 7.16547 1.56009 6.90003C1.64877 6.6281 1.8844 6.43028 2.16759 6.39003L6.44259 5.76753L8.32509 1.92003C8.4504 1.66129 8.71259 1.49695 9.00009 1.49695C9.28758 1.49695 9.54977 1.66129 9.67509 1.92003L11.5801 5.76003L15.8551 6.38253C16.1383 6.42278 16.3739 6.6206 16.4626 6.89253C16.5437 7.15797 16.4715 7.44648 16.2751 7.64253L13.1851 10.6425L13.9351 14.865C13.9898 15.1521 13.8727 15.4448 13.6351 15.615C13.4993 15.7102 13.3357 15.7577 13.1701 15.75Z"
                  fill="#FFC107"
                />
              </svg>
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="15"
                height="15"
                viewBox="0 0 15 15"
                fill="none"
              >
                <path
                  d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                  fill="#FFC107"
                />
              </svg>
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="15"
                height="15"
                viewBox="0 0 15 15"
                fill="none"
              >
                <path
                  d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                  fill="#FFC107"
                />
              </svg>
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="15"
                height="15"
                viewBox="0 0 15 15"
                fill="none"
              >
                <path
                  d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                  fill="#FFC107"
                />
              </svg>
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="15"
                height="15"
                viewBox="0 0 15 15"
                fill="none"
              >
                <path
                  d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                  fill="#919EAB"
                />
              </svg>
              <span class="text-gray-secondary text-sm"> (189) </span>
            </div>
            <div class="flex items-center gap-3">
              <span class="text-gray-primary text-base font-medium"
                >$27.49</span
              >
              <span class="text-gray-tertiary text-sm line-through"
                >$29.99</span
              >
            </div>
            <button
              class="bg-primary-main hover:bg-primary-main-dark text-success-light flex w-full items-center justify-center gap-2 rounded-lg px-4 py-3 text-sm font-medium transition-all duration-300 hover:text-white"
            >
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="20"
                height="20"
                viewBox="0 0 20 20"
                fill="none"
              >
                <g clip-path="url(#clip0_37995_40602)">
                  <path
                    d="M6.6665 13.3333L13.9333 12.7278C16.207 12.5383 16.7174 12.0417 16.9694 9.77406L17.4998 5"
                    stroke="currentColor"
                    stroke-width="1.5"
                    stroke-linecap="round"
                  />
                  <path
                    d="M5 5L18.3333 5"
                    stroke="currentColor"
                    stroke-width="1.5"
                    stroke-linecap="round"
                  />
                  <circle
                    cx="4.99967"
                    cy="16.6667"
                    r="1.66667"
                    stroke="currentColor"
                    stroke-width="1.5"
                  />
                  <circle
                    cx="14.1667"
                    cy="16.6667"
                    r="1.66667"
                    stroke="currentColor"
                    stroke-width="1.5"
                  />
                  <path
                    d="M6.66667 16.6666L12.5 16.6666"
                    stroke="currentColor"
                    stroke-width="1.5"
                    stroke-linecap="round"
                  />
                  <path
                    d="M1.6665 1.66663L2.47151 1.66663C3.25874 1.66663 3.94495 2.18712 4.13589 2.92907L6.61527 12.5637C6.74057 13.0506 6.63334 13.5664 6.32337 13.9679L5.52661 15"
                    stroke="currentColor"
                    stroke-width="1.5"
                    stroke-linecap="round"
                  />
                </g>
                <defs>
                  <clipPath id="clip0_37995_40602">
                    <rect width="20" height="20" fill="white" />
                  </clipPath>
                </defs>
              </svg>
              Add to Cart
            </button>
          </div>
        </article>
        <article class="swiper-slide">
          <div
            class="flex flex-col gap-3.5 rounded-xl border border-gray-300 p-4"
          >
            <div class="relative">
              <a
                href="product-details-6.html"
                class="relative block overflow-hidden rounded-lg"
              >
                <img
                  src="{{ asset('theme/images/related-product-10/product-3.webp') }}"
                  class="w-full rounded-lg transition-transform duration-300 hover:scale-110"
                  alt="product"
                />
              </a>

              <div class="absolute top-2 left-0 inline-block">
                <svg
                  xmlns="http://www.w3.org/2000/svg"
                  width="67"
                  height="22"
                  viewBox="0 0 67 22"
                  fill="none"
                >
                  <path
                    d="M67 0L65.2314 1.86426L67 3.54199L65.2314 5.59277L67 7.27148L65.2314 9.13574L67 11L65.2314 12.8643L67 14.7285L65.2314 16.5928L67 18.458L65.2314 20.1357L67 22H0V0H67Z"
                    fill="#CB0233"
                  />
                </svg>
                <span
                  class="absolute inset-0 z-10 flex items-center justify-center text-xs font-medium text-white uppercase"
                >
                  15% off
                </span>
              </div>
              <!-- Wishlist -->
              <div x-data="{ liked: false }">
                <button
                  @click="liked = !liked"
                  :class="liked
      ? 'bg-error-dark text-white'
      : 'bg-white text-gray-secondary'"
                  class="absolute top-3 right-3 flex size-8 items-center justify-center rounded-full transition-all duration-300"
                >
                  <svg
                    xmlns="http://www.w3.org/2000/svg"
                    width="18"
                    height="18"
                    viewBox="0 0 18 18"
                    fill="none"
                  >
                    <path
                      d="M14.5969 2.99561C12.5857 1.76192 10.8303 2.25909 9.77576 3.05101C9.34339 3.37572 9.1272 3.53807 9 3.53807C8.8728 3.53807 8.65661 3.37572 8.22424 3.05101C7.16971 2.25909 5.41431 1.76192 3.40308 2.99561C0.763551 4.6147 0.166291 9.95614 6.25465 14.4625C7.41429 15.3208 7.99411 15.75 9 15.75C10.0059 15.75 10.5857 15.3208 11.7454 14.4625C17.8337 9.95614 17.2364 4.6147 14.5969 2.99561Z"
                      stroke="currentColor"
                      stroke-linecap="round"
                    />
                  </svg>
                </button>
              </div>
            </div>
            <h3
              class="text-gray-primary hover:text-primary-main line-clamp-2 text-base leading-6 font-medium"
            >
              <a href="product-details-6.html">
                Farm Fresh Milk – Pure Pasteurized Daily Nutrition
              </a>
            </h3>
            <div class="flex items-center gap-1">
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="18"
                height="18"
                viewBox="0 0 18 18"
                fill="none"
              >
                <path
                  d="M13.1701 15.75C13.0501 15.7505 12.9318 15.7222 12.8251 15.6675L9.00009 13.665L5.17509 15.6675C4.92169 15.8008 4.61453 15.7781 4.38341 15.6092C4.15228 15.4402 4.03751 15.1544 4.08759 14.8725L4.83759 10.65L1.74759 7.65003C1.55113 7.45398 1.479 7.16547 1.56009 6.90003C1.64877 6.6281 1.8844 6.43028 2.16759 6.39003L6.44259 5.76753L8.32509 1.92003C8.4504 1.66129 8.71259 1.49695 9.00009 1.49695C9.28758 1.49695 9.54977 1.66129 9.67509 1.92003L11.5801 5.76003L15.8551 6.38253C16.1383 6.42278 16.3739 6.6206 16.4626 6.89253C16.5437 7.15797 16.4715 7.44648 16.2751 7.64253L13.1851 10.6425L13.9351 14.865C13.9898 15.1521 13.8727 15.4448 13.6351 15.615C13.4993 15.7102 13.3357 15.7577 13.1701 15.75Z"
                  fill="#FFC107"
                />
              </svg>
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="15"
                height="15"
                viewBox="0 0 15 15"
                fill="none"
              >
                <path
                  d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                  fill="#FFC107"
                />
              </svg>
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="15"
                height="15"
                viewBox="0 0 15 15"
                fill="none"
              >
                <path
                  d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                  fill="#FFC107"
                />
              </svg>
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="15"
                height="15"
                viewBox="0 0 15 15"
                fill="none"
              >
                <path
                  d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                  fill="#FFC107"
                />
              </svg>
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="15"
                height="15"
                viewBox="0 0 15 15"
                fill="none"
              >
                <path
                  d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                  fill="#919EAB"
                />
              </svg>
              <span class="text-gray-secondary text-sm"> (189) </span>
            </div>
            <div class="flex items-center gap-3">
              <span class="text-gray-primary text-base font-medium"
                >$27.49</span
              >
              <span class="text-gray-tertiary text-sm line-through"
                >$29.99</span
              >
            </div>
            <button
              class="bg-primary-main hover:bg-primary-main-dark text-success-light flex w-full items-center justify-center gap-2 rounded-lg px-4 py-3 text-sm font-medium transition-all duration-300 hover:text-white"
            >
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="20"
                height="20"
                viewBox="0 0 20 20"
                fill="none"
              >
                <g clip-path="url(#clip0_37995_40602)">
                  <path
                    d="M6.6665 13.3333L13.9333 12.7278C16.207 12.5383 16.7174 12.0417 16.9694 9.77406L17.4998 5"
                    stroke="currentColor"
                    stroke-width="1.5"
                    stroke-linecap="round"
                  />
                  <path
                    d="M5 5L18.3333 5"
                    stroke="currentColor"
                    stroke-width="1.5"
                    stroke-linecap="round"
                  />
                  <circle
                    cx="4.99967"
                    cy="16.6667"
                    r="1.66667"
                    stroke="currentColor"
                    stroke-width="1.5"
                  />
                  <circle
                    cx="14.1667"
                    cy="16.6667"
                    r="1.66667"
                    stroke="currentColor"
                    stroke-width="1.5"
                  />
                  <path
                    d="M6.66667 16.6666L12.5 16.6666"
                    stroke="currentColor"
                    stroke-width="1.5"
                    stroke-linecap="round"
                  />
                  <path
                    d="M1.6665 1.66663L2.47151 1.66663C3.25874 1.66663 3.94495 2.18712 4.13589 2.92907L6.61527 12.5637C6.74057 13.0506 6.63334 13.5664 6.32337 13.9679L5.52661 15"
                    stroke="currentColor"
                    stroke-width="1.5"
                    stroke-linecap="round"
                  />
                </g>
                <defs>
                  <clipPath id="clip0_37995_40602">
                    <rect width="20" height="20" fill="white" />
                  </clipPath>
                </defs>
              </svg>
              Add to Cart
            </button>
          </div>
        </article>
        <article class="swiper-slide">
          <div
            class="flex flex-col gap-3.5 rounded-xl border border-gray-300 p-4"
          >
            <div class="relative">
              <a
                href="product-details-6.html"
                class="relative block overflow-hidden rounded-lg"
              >
                <img
                  src="{{ asset('theme/images/related-product-10/product-4.webp') }}"
                  class="w-full rounded-lg transition-transform duration-300 hover:scale-110"
                  alt="product"
                />
              </a>

              <div class="absolute top-2 left-0 inline-block">
                <svg
                  xmlns="http://www.w3.org/2000/svg"
                  width="67"
                  height="22"
                  viewBox="0 0 67 22"
                  fill="none"
                >
                  <path
                    d="M67 0L65.2314 1.86426L67 3.54199L65.2314 5.59277L67 7.27148L65.2314 9.13574L67 11L65.2314 12.8643L67 14.7285L65.2314 16.5928L67 18.458L65.2314 20.1357L67 22H0V0H67Z"
                    fill="#CB0233"
                  />
                </svg>
                <span
                  class="absolute inset-0 z-10 flex items-center justify-center text-xs font-medium text-white uppercase"
                >
                  15% off
                </span>
              </div>
              <!-- Wishlist -->
              <div x-data="{ liked: false }">
                <button
                  @click="liked = !liked"
                  :class="liked
      ? 'bg-error-dark text-white'
      : 'bg-white text-gray-secondary'"
                  class="absolute top-3 right-3 flex size-8 items-center justify-center rounded-full transition-all duration-300"
                >
                  <svg
                    xmlns="http://www.w3.org/2000/svg"
                    width="18"
                    height="18"
                    viewBox="0 0 18 18"
                    fill="none"
                  >
                    <path
                      d="M14.5969 2.99561C12.5857 1.76192 10.8303 2.25909 9.77576 3.05101C9.34339 3.37572 9.1272 3.53807 9 3.53807C8.8728 3.53807 8.65661 3.37572 8.22424 3.05101C7.16971 2.25909 5.41431 1.76192 3.40308 2.99561C0.763551 4.6147 0.166291 9.95614 6.25465 14.4625C7.41429 15.3208 7.99411 15.75 9 15.75C10.0059 15.75 10.5857 15.3208 11.7454 14.4625C17.8337 9.95614 17.2364 4.6147 14.5969 2.99561Z"
                      stroke="currentColor"
                      stroke-linecap="round"
                    />
                  </svg>
                </button>
              </div>
            </div>
            <h3
              class="text-gray-primary hover:text-primary-main line-clamp-2 text-base leading-6 font-medium"
            >
              <a href="product-details-6.html">
                Farm Fresh Milk – Pure Pasteurized Daily Nutrition
              </a>
            </h3>
            <div class="flex items-center gap-1">
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="18"
                height="18"
                viewBox="0 0 18 18"
                fill="none"
              >
                <path
                  d="M13.1701 15.75C13.0501 15.7505 12.9318 15.7222 12.8251 15.6675L9.00009 13.665L5.17509 15.6675C4.92169 15.8008 4.61453 15.7781 4.38341 15.6092C4.15228 15.4402 4.03751 15.1544 4.08759 14.8725L4.83759 10.65L1.74759 7.65003C1.55113 7.45398 1.479 7.16547 1.56009 6.90003C1.64877 6.6281 1.8844 6.43028 2.16759 6.39003L6.44259 5.76753L8.32509 1.92003C8.4504 1.66129 8.71259 1.49695 9.00009 1.49695C9.28758 1.49695 9.54977 1.66129 9.67509 1.92003L11.5801 5.76003L15.8551 6.38253C16.1383 6.42278 16.3739 6.6206 16.4626 6.89253C16.5437 7.15797 16.4715 7.44648 16.2751 7.64253L13.1851 10.6425L13.9351 14.865C13.9898 15.1521 13.8727 15.4448 13.6351 15.615C13.4993 15.7102 13.3357 15.7577 13.1701 15.75Z"
                  fill="#FFC107"
                />
              </svg>
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="15"
                height="15"
                viewBox="0 0 15 15"
                fill="none"
              >
                <path
                  d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                  fill="#FFC107"
                />
              </svg>
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="15"
                height="15"
                viewBox="0 0 15 15"
                fill="none"
              >
                <path
                  d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                  fill="#FFC107"
                />
              </svg>
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="15"
                height="15"
                viewBox="0 0 15 15"
                fill="none"
              >
                <path
                  d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                  fill="#FFC107"
                />
              </svg>
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="15"
                height="15"
                viewBox="0 0 15 15"
                fill="none"
              >
                <path
                  d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                  fill="#919EAB"
                />
              </svg>
              <span class="text-gray-secondary text-sm"> (189) </span>
            </div>
            <div class="flex items-center gap-3">
              <span class="text-gray-primary text-base font-medium"
                >$27.49</span
              >
              <span class="text-gray-tertiary text-sm line-through"
                >$29.99</span
              >
            </div>
            <button
              class="bg-primary-main hover:bg-primary-main-dark text-success-light flex w-full items-center justify-center gap-2 rounded-lg px-4 py-3 text-sm font-medium transition-all duration-300 hover:text-white"
            >
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="20"
                height="20"
                viewBox="0 0 20 20"
                fill="none"
              >
                <g clip-path="url(#clip0_37995_40602)">
                  <path
                    d="M6.6665 13.3333L13.9333 12.7278C16.207 12.5383 16.7174 12.0417 16.9694 9.77406L17.4998 5"
                    stroke="currentColor"
                    stroke-width="1.5"
                    stroke-linecap="round"
                  />
                  <path
                    d="M5 5L18.3333 5"
                    stroke="currentColor"
                    stroke-width="1.5"
                    stroke-linecap="round"
                  />
                  <circle
                    cx="4.99967"
                    cy="16.6667"
                    r="1.66667"
                    stroke="currentColor"
                    stroke-width="1.5"
                  />
                  <circle
                    cx="14.1667"
                    cy="16.6667"
                    r="1.66667"
                    stroke="currentColor"
                    stroke-width="1.5"
                  />
                  <path
                    d="M6.66667 16.6666L12.5 16.6666"
                    stroke="currentColor"
                    stroke-width="1.5"
                    stroke-linecap="round"
                  />
                  <path
                    d="M1.6665 1.66663L2.47151 1.66663C3.25874 1.66663 3.94495 2.18712 4.13589 2.92907L6.61527 12.5637C6.74057 13.0506 6.63334 13.5664 6.32337 13.9679L5.52661 15"
                    stroke="currentColor"
                    stroke-width="1.5"
                    stroke-linecap="round"
                  />
                </g>
                <defs>
                  <clipPath id="clip0_37995_40602">
                    <rect width="20" height="20" fill="white" />
                  </clipPath>
                </defs>
              </svg>
              Add to Cart
            </button>
          </div>
        </article>
        <article class="swiper-slide">
          <div
            class="flex flex-col gap-3.5 rounded-xl border border-gray-300 p-4"
          >
            <div class="relative">
              <a
                href="product-details-6.html"
                class="relative block overflow-hidden rounded-lg"
              >
                <img
                  src="{{ asset('theme/images/related-product-10/product-5.webp') }}"
                  class="w-full rounded-lg transition-transform duration-300 hover:scale-110"
                  alt="product"
                />
              </a>

              <div class="absolute top-2 left-0 inline-block">
                <svg
                  xmlns="http://www.w3.org/2000/svg"
                  width="67"
                  height="22"
                  viewBox="0 0 67 22"
                  fill="none"
                >
                  <path
                    d="M67 0L65.2314 1.86426L67 3.54199L65.2314 5.59277L67 7.27148L65.2314 9.13574L67 11L65.2314 12.8643L67 14.7285L65.2314 16.5928L67 18.458L65.2314 20.1357L67 22H0V0H67Z"
                    fill="#CB0233"
                  />
                </svg>
                <span
                  class="absolute inset-0 z-10 flex items-center justify-center text-xs font-medium text-white uppercase"
                >
                  15% off
                </span>
              </div>
              <!-- Wishlist -->
              <div x-data="{ liked: false }">
                <button
                  @click="liked = !liked"
                  :class="liked
      ? 'bg-error-dark text-white'
      : 'bg-white text-gray-secondary'"
                  class="absolute top-3 right-3 flex size-8 items-center justify-center rounded-full transition-all duration-300"
                >
                  <svg
                    xmlns="http://www.w3.org/2000/svg"
                    width="18"
                    height="18"
                    viewBox="0 0 18 18"
                    fill="none"
                  >
                    <path
                      d="M14.5969 2.99561C12.5857 1.76192 10.8303 2.25909 9.77576 3.05101C9.34339 3.37572 9.1272 3.53807 9 3.53807C8.8728 3.53807 8.65661 3.37572 8.22424 3.05101C7.16971 2.25909 5.41431 1.76192 3.40308 2.99561C0.763551 4.6147 0.166291 9.95614 6.25465 14.4625C7.41429 15.3208 7.99411 15.75 9 15.75C10.0059 15.75 10.5857 15.3208 11.7454 14.4625C17.8337 9.95614 17.2364 4.6147 14.5969 2.99561Z"
                      stroke="currentColor"
                      stroke-linecap="round"
                    />
                  </svg>
                </button>
              </div>
            </div>
            <h3
              class="text-gray-primary hover:text-primary-main line-clamp-2 text-base leading-6 font-medium"
            >
              <a href="product-details-6.html">
                Farm Fresh Milk – Pure Pasteurized Daily Nutrition
              </a>
            </h3>
            <div class="flex items-center gap-1">
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="18"
                height="18"
                viewBox="0 0 18 18"
                fill="none"
              >
                <path
                  d="M13.1701 15.75C13.0501 15.7505 12.9318 15.7222 12.8251 15.6675L9.00009 13.665L5.17509 15.6675C4.92169 15.8008 4.61453 15.7781 4.38341 15.6092C4.15228 15.4402 4.03751 15.1544 4.08759 14.8725L4.83759 10.65L1.74759 7.65003C1.55113 7.45398 1.479 7.16547 1.56009 6.90003C1.64877 6.6281 1.8844 6.43028 2.16759 6.39003L6.44259 5.76753L8.32509 1.92003C8.4504 1.66129 8.71259 1.49695 9.00009 1.49695C9.28758 1.49695 9.54977 1.66129 9.67509 1.92003L11.5801 5.76003L15.8551 6.38253C16.1383 6.42278 16.3739 6.6206 16.4626 6.89253C16.5437 7.15797 16.4715 7.44648 16.2751 7.64253L13.1851 10.6425L13.9351 14.865C13.9898 15.1521 13.8727 15.4448 13.6351 15.615C13.4993 15.7102 13.3357 15.7577 13.1701 15.75Z"
                  fill="#FFC107"
                />
              </svg>
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="15"
                height="15"
                viewBox="0 0 15 15"
                fill="none"
              >
                <path
                  d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                  fill="#FFC107"
                />
              </svg>
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="15"
                height="15"
                viewBox="0 0 15 15"
                fill="none"
              >
                <path
                  d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                  fill="#FFC107"
                />
              </svg>
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="15"
                height="15"
                viewBox="0 0 15 15"
                fill="none"
              >
                <path
                  d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                  fill="#FFC107"
                />
              </svg>
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="15"
                height="15"
                viewBox="0 0 15 15"
                fill="none"
              >
                <path
                  d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                  fill="#919EAB"
                />
              </svg>
              <span class="text-gray-secondary text-sm"> (189) </span>
            </div>
            <div class="flex items-center gap-3">
              <span class="text-gray-primary text-base font-medium"
                >$27.49</span
              >
              <span class="text-gray-tertiary text-sm line-through"
                >$29.99</span
              >
            </div>
            <button
              class="bg-primary-main hover:bg-primary-main-dark text-success-light flex w-full items-center justify-center gap-2 rounded-lg px-4 py-3 text-sm font-medium transition-all duration-300 hover:text-white"
            >
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="20"
                height="20"
                viewBox="0 0 20 20"
                fill="none"
              >
                <g clip-path="url(#clip0_37995_40602)">
                  <path
                    d="M6.6665 13.3333L13.9333 12.7278C16.207 12.5383 16.7174 12.0417 16.9694 9.77406L17.4998 5"
                    stroke="currentColor"
                    stroke-width="1.5"
                    stroke-linecap="round"
                  />
                  <path
                    d="M5 5L18.3333 5"
                    stroke="currentColor"
                    stroke-width="1.5"
                    stroke-linecap="round"
                  />
                  <circle
                    cx="4.99967"
                    cy="16.6667"
                    r="1.66667"
                    stroke="currentColor"
                    stroke-width="1.5"
                  />
                  <circle
                    cx="14.1667"
                    cy="16.6667"
                    r="1.66667"
                    stroke="currentColor"
                    stroke-width="1.5"
                  />
                  <path
                    d="M6.66667 16.6666L12.5 16.6666"
                    stroke="currentColor"
                    stroke-width="1.5"
                    stroke-linecap="round"
                  />
                  <path
                    d="M1.6665 1.66663L2.47151 1.66663C3.25874 1.66663 3.94495 2.18712 4.13589 2.92907L6.61527 12.5637C6.74057 13.0506 6.63334 13.5664 6.32337 13.9679L5.52661 15"
                    stroke="currentColor"
                    stroke-width="1.5"
                    stroke-linecap="round"
                  />
                </g>
                <defs>
                  <clipPath id="clip0_37995_40602">
                    <rect width="20" height="20" fill="white" />
                  </clipPath>
                </defs>
              </svg>
              Add to Cart
            </button>
          </div>
        </article>
        <article class="swiper-slide">
          <div
            class="flex flex-col gap-3.5 rounded-xl border border-gray-300 p-4"
          >
            <div class="relative">
              <a
                href="product-details-6.html"
                class="relative block overflow-hidden rounded-lg"
              >
                <img
                  src="{{ asset('theme/images/related-product-10/product-2.webp') }}"
                  class="w-full rounded-lg transition-transform duration-300 hover:scale-110"
                  alt="product"
                />
              </a>

              <div class="absolute top-2 left-0 inline-block">
                <svg
                  xmlns="http://www.w3.org/2000/svg"
                  width="67"
                  height="22"
                  viewBox="0 0 67 22"
                  fill="none"
                >
                  <path
                    d="M67 0L65.2314 1.86426L67 3.54199L65.2314 5.59277L67 7.27148L65.2314 9.13574L67 11L65.2314 12.8643L67 14.7285L65.2314 16.5928L67 18.458L65.2314 20.1357L67 22H0V0H67Z"
                    fill="#CB0233"
                  />
                </svg>
                <span
                  class="absolute inset-0 z-10 flex items-center justify-center text-xs font-medium text-white uppercase"
                >
                  15% off
                </span>
              </div>
              <!-- Wishlist -->
              <div x-data="{ liked: false }">
                <button
                  @click="liked = !liked"
                  :class="liked
      ? 'bg-error-dark text-white'
      : 'bg-white text-gray-secondary'"
                  class="absolute top-3 right-3 flex size-8 items-center justify-center rounded-full transition-all duration-300"
                >
                  <svg
                    xmlns="http://www.w3.org/2000/svg"
                    width="18"
                    height="18"
                    viewBox="0 0 18 18"
                    fill="none"
                  >
                    <path
                      d="M14.5969 2.99561C12.5857 1.76192 10.8303 2.25909 9.77576 3.05101C9.34339 3.37572 9.1272 3.53807 9 3.53807C8.8728 3.53807 8.65661 3.37572 8.22424 3.05101C7.16971 2.25909 5.41431 1.76192 3.40308 2.99561C0.763551 4.6147 0.166291 9.95614 6.25465 14.4625C7.41429 15.3208 7.99411 15.75 9 15.75C10.0059 15.75 10.5857 15.3208 11.7454 14.4625C17.8337 9.95614 17.2364 4.6147 14.5969 2.99561Z"
                      stroke="currentColor"
                      stroke-linecap="round"
                    />
                  </svg>
                </button>
              </div>
            </div>
            <h3
              class="text-gray-primary hover:text-primary-main line-clamp-2 text-base leading-6 font-medium"
            >
              <a href="product-details-6.html">
                Farm Fresh Milk – Pure Pasteurized Daily Nutrition
              </a>
            </h3>
            <div class="flex items-center gap-1">
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="18"
                height="18"
                viewBox="0 0 18 18"
                fill="none"
              >
                <path
                  d="M13.1701 15.75C13.0501 15.7505 12.9318 15.7222 12.8251 15.6675L9.00009 13.665L5.17509 15.6675C4.92169 15.8008 4.61453 15.7781 4.38341 15.6092C4.15228 15.4402 4.03751 15.1544 4.08759 14.8725L4.83759 10.65L1.74759 7.65003C1.55113 7.45398 1.479 7.16547 1.56009 6.90003C1.64877 6.6281 1.8844 6.43028 2.16759 6.39003L6.44259 5.76753L8.32509 1.92003C8.4504 1.66129 8.71259 1.49695 9.00009 1.49695C9.28758 1.49695 9.54977 1.66129 9.67509 1.92003L11.5801 5.76003L15.8551 6.38253C16.1383 6.42278 16.3739 6.6206 16.4626 6.89253C16.5437 7.15797 16.4715 7.44648 16.2751 7.64253L13.1851 10.6425L13.9351 14.865C13.9898 15.1521 13.8727 15.4448 13.6351 15.615C13.4993 15.7102 13.3357 15.7577 13.1701 15.75Z"
                  fill="#FFC107"
                />
              </svg>
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="15"
                height="15"
                viewBox="0 0 15 15"
                fill="none"
              >
                <path
                  d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                  fill="#FFC107"
                />
              </svg>
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="15"
                height="15"
                viewBox="0 0 15 15"
                fill="none"
              >
                <path
                  d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                  fill="#FFC107"
                />
              </svg>
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="15"
                height="15"
                viewBox="0 0 15 15"
                fill="none"
              >
                <path
                  d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                  fill="#FFC107"
                />
              </svg>
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="15"
                height="15"
                viewBox="0 0 15 15"
                fill="none"
              >
                <path
                  d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                  fill="#919EAB"
                />
              </svg>
              <span class="text-gray-secondary text-sm"> (189) </span>
            </div>
            <div class="flex items-center gap-3">
              <span class="text-gray-primary text-base font-medium"
                >$27.49</span
              >
              <span class="text-gray-tertiary text-sm line-through"
                >$29.99</span
              >
            </div>
            <button
              class="bg-primary-main hover:bg-primary-main-dark text-success-light flex w-full items-center justify-center gap-2 rounded-lg px-4 py-3 text-sm font-medium transition-all duration-300 hover:text-white"
            >
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="20"
                height="20"
                viewBox="0 0 20 20"
                fill="none"
              >
                <g clip-path="url(#clip0_37995_40602)">
                  <path
                    d="M6.6665 13.3333L13.9333 12.7278C16.207 12.5383 16.7174 12.0417 16.9694 9.77406L17.4998 5"
                    stroke="currentColor"
                    stroke-width="1.5"
                    stroke-linecap="round"
                  />
                  <path
                    d="M5 5L18.3333 5"
                    stroke="currentColor"
                    stroke-width="1.5"
                    stroke-linecap="round"
                  />
                  <circle
                    cx="4.99967"
                    cy="16.6667"
                    r="1.66667"
                    stroke="currentColor"
                    stroke-width="1.5"
                  />
                  <circle
                    cx="14.1667"
                    cy="16.6667"
                    r="1.66667"
                    stroke="currentColor"
                    stroke-width="1.5"
                  />
                  <path
                    d="M6.66667 16.6666L12.5 16.6666"
                    stroke="currentColor"
                    stroke-width="1.5"
                    stroke-linecap="round"
                  />
                  <path
                    d="M1.6665 1.66663L2.47151 1.66663C3.25874 1.66663 3.94495 2.18712 4.13589 2.92907L6.61527 12.5637C6.74057 13.0506 6.63334 13.5664 6.32337 13.9679L5.52661 15"
                    stroke="currentColor"
                    stroke-width="1.5"
                    stroke-linecap="round"
                  />
                </g>
                <defs>
                  <clipPath id="clip0_37995_40602">
                    <rect width="20" height="20" fill="white" />
                  </clipPath>
                </defs>
              </svg>
              Add to Cart
            </button>
          </div>
        </article>
      </div>
    </div>
  </div>
</section>
