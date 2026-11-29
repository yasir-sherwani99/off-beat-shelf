<section class="py-6 lg:py-12">
  <div class="custom-container" x-data="{ filter: 'All Products' }">
    <div class="wow animate__fadeInUp mx-auto mb-6 max-w-md text-center lg:mb-12" data-wow-duration="1.2s">
      <h2 class="text-gray-primary md:text-32 text-2xl font-bold md:leading-12">
        The Beauty Archive
      </h2>
      <p class="text-gray-secondary text-base font-medium">
        The icons of modern skincare
      </p>
    </div>
    <div class="wow animate__fadeInUp mx-auto mb-6 max-w-[760px] lg:mb-12" data-wow-duration="1.2s" data-wow-delay="0.1s">
      <nav class="flex gap-4 flex-nowrap overflow-x-auto sm:flex-wrap sm:justify-center [&::-webkit-scrollbar]:hidden">
        <button
          @click="filter = 'All Products'"
          :class="filter === 'All Products' ? 'bg-primary-main text-success-light border-transparent' : 'text-gray-primary border-gray-tertiary/32 hover:bg-primary-main hover:border-primary-main hover:text-success-light bg-transparent'"
          class="inline-flex items-center justify-center rounded-full border px-5 py-2.5 text-base leading-6.5 font-medium transition-all duration-300 shrink-0"
        >
          All Products
        </button>
        <button
          @click="filter = 'Beverages'"
          :class="filter === 'Beverages' ? 'bg-primary-main text-success-light border-transparent' : 'text-gray-primary border-gray-tertiary/32 hover:bg-primary-main hover:border-primary-main hover:text-success-light bg-transparent'"
          class="inline-flex items-center justify-center rounded-full border px-5 py-2.5 text-base leading-6.5 font-medium transition-all duration-300 shrink-0"
        >
          Beverages
        </button>
        <button
          @click="filter = 'Frozen Foods'"
          :class="filter === 'Frozen Foods' ? 'bg-primary-main text-success-light border-transparent' : 'text-gray-primary border-gray-tertiary/32 hover:bg-primary-main hover:border-primary-main hover:text-success-light bg-transparent'"
          class="inline-flex items-center justify-center rounded-full border px-5 py-2.5 text-base leading-6.5 font-medium transition-all duration-300 shrink-0"
        >
          Frozen Foods
        </button>
        <button
          @click="filter = 'Vegetables'"
          :class="filter === 'Vegetables' ? 'bg-primary-main text-success-light border-transparent' : 'text-gray-primary border-gray-tertiary/32 hover:bg-primary-main hover:border-primary-main hover:text-success-light bg-transparent'"
          class="inline-flex items-center justify-center rounded-full border px-5 py-2.5 text-base leading-6.5 font-medium transition-all duration-300 shrink-0"
        >
          Vegetables
        </button>
        <button
          @click="filter = 'Meat & Seafood'"
          :class="filter === 'Meat & Seafood' ? 'bg-primary-main text-success-light border-transparent' : 'text-gray-primary border-gray-tertiary/32 hover:bg-primary-main hover:border-primary-main hover:text-success-light bg-transparent'"
          class="inline-flex items-center justify-center rounded-full border px-5 py-2.5 text-base leading-6.5 font-medium transition-all duration-300 shrink-0"
        >
          Meat & Seafood
        </button>
      </nav>
    </div>
    <div
      class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-2 xl:grid-cols-4 xl:gap-6"
    >
      <article
        x-show="filter === 'All Products' || filter === 'Beverages'"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 transform scale-90"
        x-transition:enter-end="opacity-100 transform scale-100"
      >
        <div class="flex flex-col gap-3 rounded-2xl border border-gray-300 p-4">
          <a
            href="product-details-6.html"
            class="relative block overflow-hidden rounded-2xl"
          >
            <img
              src="{{ asset('theme/images/home-21/beauty-tab/product-1.webp') }}"  
              class="h-full w-full rounded-2xl object-cover transition-transform duration-300 hover:scale-110"
              alt="product"
            />

            <div class="absolute top-4 left-0 inline-block">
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
                class="text-warning-lighter absolute inset-0 z-10 flex items-center justify-center text-xs font-medium uppercase"
              >
                15% off
              </span>
            </div>
          </a>
          <h3
            class="text-gray-primary hover:text-primary-main line-clamp-2 text-lg leading-7 font-medium"
          >
            <a href="product-details-6.html">
              Hydrating Face Wash – Deep Clean & Fresh Glow</a
            >
          </h3>
          <div class="flex items-center gap-px">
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
              width="18"
              height="18"
              viewBox="0 0 18 18"
              fill="none"
            >
              <g opacity="0.48">
                <path
                  d="M13.1701 15.7502C13.0501 15.7506 12.9318 15.7223 12.8251 15.6677L9.00009 13.6652L5.17509 15.6677C4.92169 15.8009 4.61453 15.7783 4.38341 15.6093C4.15228 15.4403 4.03751 15.1545 4.08759 14.8727L4.83759 10.6502L1.74759 7.65015C1.55113 7.4541 1.479 7.16559 1.56009 6.90015C1.64877 6.62822 1.8844 6.4304 2.16759 6.39015L6.44259 5.76765L8.32509 1.92015C8.4504 1.66141 8.71259 1.49707 9.00009 1.49707C9.28758 1.49707 9.54977 1.66141 9.67509 1.92015L11.5801 5.76015L15.8551 6.38265C16.1383 6.4229 16.3739 6.62072 16.4626 6.89265C16.5437 7.15809 16.4715 7.4466 16.2751 7.64265L13.1851 10.6427L13.9351 14.8652C13.9898 15.1523 13.8727 15.445 13.6351 15.6152C13.4993 15.7103 13.3357 15.7578 13.1701 15.7502Z"
                  fill="#919EAB"
                />
              </g>
            </svg>
            <span class="text-gray-secondary text-sm"> (189) </span>
          </div>
          <!-- Color -->
          <div
            class="flex items-center gap-2.5"
            x-data="{ selectedColor: 'purple' }"
          >
            <button
              type="button"
              @click="selectedColor = 'purple'"
              class="flex size-8 items-center justify-center rounded-full border transition-all"
              :class="selectedColor === 'purple' ? 'border-[#D0AEFF]' : 'border-gray-tertiary/24'"
            >
              <span class="size-6 rounded-full bg-[#D0AEFF]"></span>
            </button>
            <button
              type="button"
              @click="selectedColor = 'blue'"
              class="flex size-8 items-center justify-center rounded-full border transition-all"
              :class="selectedColor === 'blue' ? 'border-[#84A9FF]' : 'border-gray-tertiary/24'"
            >
              <span class="size-6 rounded-full bg-[#84A9FF]"></span>
            </button>
            <button
              type="button"
              @click="selectedColor = 'red'"
              class="flex size-8 items-center justify-center rounded-full border transition-all"
              :class="selectedColor === 'red' ? 'border-[#EF6168]' : 'border-gray-tertiary/24'"
            >
              <span class="size-6 rounded-full bg-[#EF6168]"></span>
            </button>
            <button
              type="button"
              @click="selectedColor = 'yellow'"
              class="flex size-8 items-center justify-center rounded-full border transition-all"
              :class="selectedColor === 'yellow' ? 'border-[#FFE16A]' : 'border-gray-tertiary/24'"
            >
              <span class="size-6 rounded-full bg-[#FFE16A]"></span>
            </button>
          </div>
          <div class="flex items-center gap-3 text-base">
            <span class="text-gray-primary font-medium">$27.49</span>
            <span class="text-gray-tertiary line-through">$29.99</span>
            <span class="text-error-dark">10% OFF</span>
          </div>
          <div class="flex gap-3">
            <button
              class="hover:bg-primary-main hover:text-success-light text-gray-secondary hover:border-primary-main flex size-12 shrink-0 items-center justify-center rounded-lg border border-gray-300 bg-gray-100 transition-all duration-300"
            >
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="20"
                height="20"
                viewBox="0 0 20 20"
                fill="none"
              >
                <path
                  d="M16.2201 3.32846C13.9854 1.95769 12.035 2.51009 10.8633 3.39001C10.3828 3.7508 10.1426 3.93119 10.0013 3.93119C9.85997 3.93119 9.61976 3.7508 9.13935 3.39002L9.13934 3.39001C7.96765 2.51009 6.01721 1.95769 3.7825 3.32846C0.849693 5.12745 0.186069 11.0624 6.95091 16.0695C8.2394 17.0232 8.88365 17.5 10.0013 17.5C11.119 17.5 11.7632 17.0232 13.0517 16.0695C19.8165 11.0624 19.1529 5.12745 16.2201 3.32846Z"
                  stroke="currentColor"
                  stroke-width="1.5"
                  stroke-linecap="round"
                />
              </svg>
            </button>
            <button
              class="bg-primary-main hover:bg-primary-main-dark text-success-light flex h-12 w-full flex-1 shrink-0 items-center justify-center gap-2 rounded-lg px-4 py-3 text-sm font-medium transition-all duration-300"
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
              </svg>
              Add to Cart
            </button>
          </div>
        </div>
      </article>
      <article
        x-show="filter === 'All Products' || filter === 'Beverages'"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 transform scale-90"
        x-transition:enter-end="opacity-100 transform scale-100"
      >
        <div class="flex flex-col gap-3 rounded-2xl border border-gray-300 p-4">
          <a
            href="product-details-6.html"
            class="relative block overflow-hidden rounded-2xl"
          >
            <img
              src="{{ asset('theme/images/home-21/beauty-tab/product-2.webp') }}"
              class="h-full w-full rounded-2xl object-cover transition-transform duration-300 hover:scale-110"
              alt="product"
            />

            <div class="absolute top-4 left-0 inline-block">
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
                class="text-warning-lighter absolute inset-0 z-10 flex items-center justify-center text-xs font-medium uppercase"
              >
                15% off
              </span>
            </div>
          </a>
          <h3
            class="text-gray-primary hover:text-primary-main line-clamp-2 text-lg leading-7 font-medium"
          >
            <a href="product-details-6.html">
              Vitamin C Face Serum – Brightening & Radiance Boost</a
            >
          </h3>
          <div class="flex items-center gap-px">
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
              width="18"
              height="18"
              viewBox="0 0 18 18"
              fill="none"
            >
              <g opacity="0.48">
                <path
                  d="M13.1701 15.7502C13.0501 15.7506 12.9318 15.7223 12.8251 15.6677L9.00009 13.6652L5.17509 15.6677C4.92169 15.8009 4.61453 15.7783 4.38341 15.6093C4.15228 15.4403 4.03751 15.1545 4.08759 14.8727L4.83759 10.6502L1.74759 7.65015C1.55113 7.4541 1.479 7.16559 1.56009 6.90015C1.64877 6.62822 1.8844 6.4304 2.16759 6.39015L6.44259 5.76765L8.32509 1.92015C8.4504 1.66141 8.71259 1.49707 9.00009 1.49707C9.28758 1.49707 9.54977 1.66141 9.67509 1.92015L11.5801 5.76015L15.8551 6.38265C16.1383 6.4229 16.3739 6.62072 16.4626 6.89265C16.5437 7.15809 16.4715 7.4466 16.2751 7.64265L13.1851 10.6427L13.9351 14.8652C13.9898 15.1523 13.8727 15.445 13.6351 15.6152C13.4993 15.7103 13.3357 15.7578 13.1701 15.7502Z"
                  fill="#919EAB"
                />
              </g>
            </svg>
            <span class="text-gray-secondary text-sm"> (189) </span>
          </div>
          <!-- Color -->
          <div
            class="flex items-center gap-2.5"
            x-data="{ selectedColor: 'purple' }"
          >
            <button
              type="button"
              @click="selectedColor = 'purple'"
              class="flex size-8 items-center justify-center rounded-full border transition-all"
              :class="selectedColor === 'purple' ? 'border-[#D0AEFF]' : 'border-gray-tertiary/24'"
            >
              <span class="size-6 rounded-full bg-[#D0AEFF]"></span>
            </button>
            <button
              type="button"
              @click="selectedColor = 'blue'"
              class="flex size-8 items-center justify-center rounded-full border transition-all"
              :class="selectedColor === 'blue' ? 'border-[#84A9FF]' : 'border-gray-tertiary/24'"
            >
              <span class="size-6 rounded-full bg-[#84A9FF]"></span>
            </button>
            <button
              type="button"
              @click="selectedColor = 'red'"
              class="flex size-8 items-center justify-center rounded-full border transition-all"
              :class="selectedColor === 'red' ? 'border-[#EF6168]' : 'border-gray-tertiary/24'"
            >
              <span class="size-6 rounded-full bg-[#EF6168]"></span>
            </button>
            <button
              type="button"
              @click="selectedColor = 'yellow'"
              class="flex size-8 items-center justify-center rounded-full border transition-all"
              :class="selectedColor === 'yellow' ? 'border-[#FFE16A]' : 'border-gray-tertiary/24'"
            >
              <span class="size-6 rounded-full bg-[#FFE16A]"></span>
            </button>
          </div>
          <div class="flex items-center gap-3 text-base">
            <span class="text-gray-primary font-medium">$27.49</span>
            <span class="text-gray-tertiary line-through">$29.99</span>
            <span class="text-error-dark">10% OFF</span>
          </div>
          <div class="flex gap-3">
            <button
              class="hover:bg-primary-main hover:text-success-light text-gray-secondary hover:border-primary-main flex size-12 shrink-0 items-center justify-center rounded-lg border border-gray-300 bg-gray-100 transition-all duration-300"
            >
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="20"
                height="20"
                viewBox="0 0 20 20"
                fill="none"
              >
                <path
                  d="M16.2201 3.32846C13.9854 1.95769 12.035 2.51009 10.8633 3.39001C10.3828 3.7508 10.1426 3.93119 10.0013 3.93119C9.85997 3.93119 9.61976 3.7508 9.13935 3.39002L9.13934 3.39001C7.96765 2.51009 6.01721 1.95769 3.7825 3.32846C0.849693 5.12745 0.186069 11.0624 6.95091 16.0695C8.2394 17.0232 8.88365 17.5 10.0013 17.5C11.119 17.5 11.7632 17.0232 13.0517 16.0695C19.8165 11.0624 19.1529 5.12745 16.2201 3.32846Z"
                  stroke="currentColor"
                  stroke-width="1.5"
                  stroke-linecap="round"
                />
              </svg>
            </button>
            <button
              class="bg-primary-main hover:bg-primary-main-dark text-success-light flex h-12 w-full flex-1 shrink-0 items-center justify-center gap-2 rounded-lg px-4 py-3 text-sm font-medium transition-all duration-300"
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
              </svg>
              Add to Cart
            </button>
          </div>
        </div>
      </article>
      <article
        x-show="filter === 'All Products' || filter === 'Frozen Foods'"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 transform scale-90"
        x-transition:enter-end="opacity-100 transform scale-100"
      >
        <div class="flex flex-col gap-3 rounded-2xl border border-gray-300 p-4">
          <a
            href="product-details-6.html"
            class="relative block overflow-hidden rounded-2xl"
          >
            <img
              src="{{ asset('theme/images/home-21/beauty-tab/product-3.webp') }}"
              class="h-full w-full rounded-2xl object-cover transition-transform duration-300 hover:scale-110"
              alt="product"
            />

            <div class="absolute top-4 left-0 inline-block">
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
                class="text-warning-lighter absolute inset-0 z-10 flex items-center justify-center text-xs font-medium uppercase"
              >
                15% off
              </span>
            </div>
          </a>
          <h3
            class="text-gray-primary hover:text-primary-main line-clamp-2 text-lg leading-7 font-medium"
          >
            <a href="product-details-6.html">
              Moisturizing Cream – Soft Skin & Long Lasting Hydration</a
            >
          </h3>
          <div class="flex items-center gap-px">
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
              width="18"
              height="18"
              viewBox="0 0 18 18"
              fill="none"
            >
              <g opacity="0.48">
                <path
                  d="M13.1701 15.7502C13.0501 15.7506 12.9318 15.7223 12.8251 15.6677L9.00009 13.6652L5.17509 15.6677C4.92169 15.8009 4.61453 15.7783 4.38341 15.6093C4.15228 15.4403 4.03751 15.1545 4.08759 14.8727L4.83759 10.6502L1.74759 7.65015C1.55113 7.4541 1.479 7.16559 1.56009 6.90015C1.64877 6.62822 1.8844 6.4304 2.16759 6.39015L6.44259 5.76765L8.32509 1.92015C8.4504 1.66141 8.71259 1.49707 9.00009 1.49707C9.28758 1.49707 9.54977 1.66141 9.67509 1.92015L11.5801 5.76015L15.8551 6.38265C16.1383 6.4229 16.3739 6.62072 16.4626 6.89265C16.5437 7.15809 16.4715 7.4466 16.2751 7.64265L13.1851 10.6427L13.9351 14.8652C13.9898 15.1523 13.8727 15.445 13.6351 15.6152C13.4993 15.7103 13.3357 15.7578 13.1701 15.7502Z"
                  fill="#919EAB"
                />
              </g>
            </svg>
            <span class="text-gray-secondary text-sm"> (189) </span>
          </div>
          <!-- Color -->
          <div
            class="flex items-center gap-2.5"
            x-data="{ selectedColor: 'purple' }"
          >
            <button
              type="button"
              @click="selectedColor = 'purple'"
              class="flex size-8 items-center justify-center rounded-full border transition-all"
              :class="selectedColor === 'purple' ? 'border-[#D0AEFF]' : 'border-gray-tertiary/24'"
            >
              <span class="size-6 rounded-full bg-[#D0AEFF]"></span>
            </button>
            <button
              type="button"
              @click="selectedColor = 'blue'"
              class="flex size-8 items-center justify-center rounded-full border transition-all"
              :class="selectedColor === 'blue' ? 'border-[#84A9FF]' : 'border-gray-tertiary/24'"
            >
              <span class="size-6 rounded-full bg-[#84A9FF]"></span>
            </button>
            <button
              type="button"
              @click="selectedColor = 'red'"
              class="flex size-8 items-center justify-center rounded-full border transition-all"
              :class="selectedColor === 'red' ? 'border-[#EF6168]' : 'border-gray-tertiary/24'"
            >
              <span class="size-6 rounded-full bg-[#EF6168]"></span>
            </button>
            <button
              type="button"
              @click="selectedColor = 'yellow'"
              class="flex size-8 items-center justify-center rounded-full border transition-all"
              :class="selectedColor === 'yellow' ? 'border-[#FFE16A]' : 'border-gray-tertiary/24'"
            >
              <span class="size-6 rounded-full bg-[#FFE16A]"></span>
            </button>
          </div>
          <div class="flex items-center gap-3 text-base">
            <span class="text-gray-primary font-medium">$27.49</span>
            <span class="text-gray-tertiary line-through">$29.99</span>
            <span class="text-error-dark">10% OFF</span>
          </div>
          <div class="flex gap-3">
            <button
              class="hover:bg-primary-main hover:text-success-light text-gray-secondary hover:border-primary-main flex size-12 shrink-0 items-center justify-center rounded-lg border border-gray-300 bg-gray-100 transition-all duration-300"
            >
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="20"
                height="20"
                viewBox="0 0 20 20"
                fill="none"
              >
                <path
                  d="M16.2201 3.32846C13.9854 1.95769 12.035 2.51009 10.8633 3.39001C10.3828 3.7508 10.1426 3.93119 10.0013 3.93119C9.85997 3.93119 9.61976 3.7508 9.13935 3.39002L9.13934 3.39001C7.96765 2.51009 6.01721 1.95769 3.7825 3.32846C0.849693 5.12745 0.186069 11.0624 6.95091 16.0695C8.2394 17.0232 8.88365 17.5 10.0013 17.5C11.119 17.5 11.7632 17.0232 13.0517 16.0695C19.8165 11.0624 19.1529 5.12745 16.2201 3.32846Z"
                  stroke="currentColor"
                  stroke-width="1.5"
                  stroke-linecap="round"
                />
              </svg>
            </button>
            <button
              class="bg-primary-main hover:bg-primary-main-dark text-success-light flex h-12 w-full flex-1 shrink-0 items-center justify-center gap-2 rounded-lg px-4 py-3 text-sm font-medium transition-all duration-300"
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
              </svg>
              Add to Cart
            </button>
          </div>
        </div>
      </article>
      <article
        x-show="filter === 'All Products' || filter === 'Frozen Foods'"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 transform scale-90"
        x-transition:enter-end="opacity-100 transform scale-100"
      >
        <div class="flex flex-col gap-3 rounded-2xl border border-gray-300 p-4">
          <a
            href="product-details-6.html"
            class="relative block overflow-hidden rounded-2xl"
          >
            <img
              src="{{ asset('theme/images/home-21/beauty-tab/product-4.webp') }}"
              class="h-full w-full rounded-2xl object-cover transition-transform duration-300 hover:scale-110"
              alt="product"
            />

            <div class="absolute top-4 left-0 inline-block">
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
                class="text-warning-lighter absolute inset-0 z-10 flex items-center justify-center text-xs font-medium uppercase"
              >
                15% off
              </span>
            </div>
          </a>
          <h3
            class="text-gray-primary hover:text-primary-main line-clamp-2 text-lg leading-7 font-medium"
          >
            <a href="product-details-6.html">
              BB Cream – Light Coverage & Natural Finish</a
            >
          </h3>
          <div class="flex items-center gap-px">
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
              width="18"
              height="18"
              viewBox="0 0 18 18"
              fill="none"
            >
              <g opacity="0.48">
                <path
                  d="M13.1701 15.7502C13.0501 15.7506 12.9318 15.7223 12.8251 15.6677L9.00009 13.6652L5.17509 15.6677C4.92169 15.8009 4.61453 15.7783 4.38341 15.6093C4.15228 15.4403 4.03751 15.1545 4.08759 14.8727L4.83759 10.6502L1.74759 7.65015C1.55113 7.4541 1.479 7.16559 1.56009 6.90015C1.64877 6.62822 1.8844 6.4304 2.16759 6.39015L6.44259 5.76765L8.32509 1.92015C8.4504 1.66141 8.71259 1.49707 9.00009 1.49707C9.28758 1.49707 9.54977 1.66141 9.67509 1.92015L11.5801 5.76015L15.8551 6.38265C16.1383 6.4229 16.3739 6.62072 16.4626 6.89265C16.5437 7.15809 16.4715 7.4466 16.2751 7.64265L13.1851 10.6427L13.9351 14.8652C13.9898 15.1523 13.8727 15.445 13.6351 15.6152C13.4993 15.7103 13.3357 15.7578 13.1701 15.7502Z"
                  fill="#919EAB"
                />
              </g>
            </svg>
            <span class="text-gray-secondary text-sm"> (189) </span>
          </div>
          <!-- Color -->
          <div
            class="flex items-center gap-2.5"
            x-data="{ selectedColor: 'purple' }"
          >
            <button
              type="button"
              @click="selectedColor = 'purple'"
              class="flex size-8 items-center justify-center rounded-full border transition-all"
              :class="selectedColor === 'purple' ? 'border-[#D0AEFF]' : 'border-gray-tertiary/24'"
            >
              <span class="size-6 rounded-full bg-[#D0AEFF]"></span>
            </button>
            <button
              type="button"
              @click="selectedColor = 'blue'"
              class="flex size-8 items-center justify-center rounded-full border transition-all"
              :class="selectedColor === 'blue' ? 'border-[#84A9FF]' : 'border-gray-tertiary/24'"
            >
              <span class="size-6 rounded-full bg-[#84A9FF]"></span>
            </button>
            <button
              type="button"
              @click="selectedColor = 'red'"
              class="flex size-8 items-center justify-center rounded-full border transition-all"
              :class="selectedColor === 'red' ? 'border-[#EF6168]' : 'border-gray-tertiary/24'"
            >
              <span class="size-6 rounded-full bg-[#EF6168]"></span>
            </button>
            <button
              type="button"
              @click="selectedColor = 'yellow'"
              class="flex size-8 items-center justify-center rounded-full border transition-all"
              :class="selectedColor === 'yellow' ? 'border-[#FFE16A]' : 'border-gray-tertiary/24'"
            >
              <span class="size-6 rounded-full bg-[#FFE16A]"></span>
            </button>
          </div>
          <div class="flex items-center gap-3 text-base">
            <span class="text-gray-primary font-medium">$27.49</span>
            <span class="text-gray-tertiary line-through">$29.99</span>
            <span class="text-error-dark">10% OFF</span>
          </div>
          <div class="flex gap-3">
            <button
              class="hover:bg-primary-main hover:text-success-light text-gray-secondary hover:border-primary-main flex size-12 shrink-0 items-center justify-center rounded-lg border border-gray-300 bg-gray-100 transition-all duration-300"
            >
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="20"
                height="20"
                viewBox="0 0 20 20"
                fill="none"
              >
                <path
                  d="M16.2201 3.32846C13.9854 1.95769 12.035 2.51009 10.8633 3.39001C10.3828 3.7508 10.1426 3.93119 10.0013 3.93119C9.85997 3.93119 9.61976 3.7508 9.13935 3.39002L9.13934 3.39001C7.96765 2.51009 6.01721 1.95769 3.7825 3.32846C0.849693 5.12745 0.186069 11.0624 6.95091 16.0695C8.2394 17.0232 8.88365 17.5 10.0013 17.5C11.119 17.5 11.7632 17.0232 13.0517 16.0695C19.8165 11.0624 19.1529 5.12745 16.2201 3.32846Z"
                  stroke="currentColor"
                  stroke-width="1.5"
                  stroke-linecap="round"
                />
              </svg>
            </button>
            <button
              class="bg-primary-main hover:bg-primary-main-dark text-success-light flex h-12 w-full flex-1 shrink-0 items-center justify-center gap-2 rounded-lg px-4 py-3 text-sm font-medium transition-all duration-300"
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
              </svg>
              Add to Cart
            </button>
          </div>
        </div>
      </article>
      <article
        x-show="filter === 'All Products' || filter === 'Vegetables'"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 transform scale-90"
        x-transition:enter-end="opacity-100 transform scale-100"
      >
        <div class="flex flex-col gap-3 rounded-2xl border border-gray-300 p-4">
          <a
            href="product-details-6.html"
            class="relative block overflow-hidden rounded-2xl"
          >
            <img
              src="{{ asset('theme/images/home-21/beauty-tab/product-5.webp') }}"
              class="h-full w-full rounded-2xl object-cover transition-transform duration-300 hover:scale-110"
              alt="product"
            />

            <div class="absolute top-4 left-0 inline-block">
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
                class="text-warning-lighter absolute inset-0 z-10 flex items-center justify-center text-xs font-medium uppercase"
              >
                15% off
              </span>
            </div>
          </a>
          <h3
            class="text-gray-primary hover:text-primary-main line-clamp-2 text-lg leading-7 font-medium"
          >
            <a href="product-details-6.html">
              Moisturizing Cream – Soft Skin & Long Lasting Hydration</a
            >
          </h3>
          <div class="flex items-center gap-px">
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
              width="18"
              height="18"
              viewBox="0 0 18 18"
              fill="none"
            >
              <g opacity="0.48">
                <path
                  d="M13.1701 15.7502C13.0501 15.7506 12.9318 15.7223 12.8251 15.6677L9.00009 13.6652L5.17509 15.6677C4.92169 15.8009 4.61453 15.7783 4.38341 15.6093C4.15228 15.4403 4.03751 15.1545 4.08759 14.8727L4.83759 10.6502L1.74759 7.65015C1.55113 7.4541 1.479 7.16559 1.56009 6.90015C1.64877 6.62822 1.8844 6.4304 2.16759 6.39015L6.44259 5.76765L8.32509 1.92015C8.4504 1.66141 8.71259 1.49707 9.00009 1.49707C9.28758 1.49707 9.54977 1.66141 9.67509 1.92015L11.5801 5.76015L15.8551 6.38265C16.1383 6.4229 16.3739 6.62072 16.4626 6.89265C16.5437 7.15809 16.4715 7.4466 16.2751 7.64265L13.1851 10.6427L13.9351 14.8652C13.9898 15.1523 13.8727 15.445 13.6351 15.6152C13.4993 15.7103 13.3357 15.7578 13.1701 15.7502Z"
                  fill="#919EAB"
                />
              </g>
            </svg>
            <span class="text-gray-secondary text-sm"> (189) </span>
          </div>
          <!-- Color -->
          <div
            class="flex items-center gap-2.5"
            x-data="{ selectedColor: 'purple' }"
          >
            <button
              type="button"
              @click="selectedColor = 'purple'"
              class="flex size-8 items-center justify-center rounded-full border transition-all"
              :class="selectedColor === 'purple' ? 'border-[#D0AEFF]' : 'border-gray-tertiary/24'"
            >
              <span class="size-6 rounded-full bg-[#D0AEFF]"></span>
            </button>
            <button
              type="button"
              @click="selectedColor = 'blue'"
              class="flex size-8 items-center justify-center rounded-full border transition-all"
              :class="selectedColor === 'blue' ? 'border-[#84A9FF]' : 'border-gray-tertiary/24'"
            >
              <span class="size-6 rounded-full bg-[#84A9FF]"></span>
            </button>
            <button
              type="button"
              @click="selectedColor = 'red'"
              class="flex size-8 items-center justify-center rounded-full border transition-all"
              :class="selectedColor === 'red' ? 'border-[#EF6168]' : 'border-gray-tertiary/24'"
            >
              <span class="size-6 rounded-full bg-[#EF6168]"></span>
            </button>
            <button
              type="button"
              @click="selectedColor = 'yellow'"
              class="flex size-8 items-center justify-center rounded-full border transition-all"
              :class="selectedColor === 'yellow' ? 'border-[#FFE16A]' : 'border-gray-tertiary/24'"
            >
              <span class="size-6 rounded-full bg-[#FFE16A]"></span>
            </button>
          </div>
          <div class="flex items-center gap-3 text-base">
            <span class="text-gray-primary font-medium">$27.49</span>
            <span class="text-gray-tertiary line-through">$29.99</span>
            <span class="text-error-dark">10% OFF</span>
          </div>
          <div class="flex gap-3">
            <button
              class="hover:bg-primary-main hover:text-success-light text-gray-secondary hover:border-primary-main flex size-12 shrink-0 items-center justify-center rounded-lg border border-gray-300 bg-gray-100 transition-all duration-300"
            >
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="20"
                height="20"
                viewBox="0 0 20 20"
                fill="none"
              >
                <path
                  d="M16.2201 3.32846C13.9854 1.95769 12.035 2.51009 10.8633 3.39001C10.3828 3.7508 10.1426 3.93119 10.0013 3.93119C9.85997 3.93119 9.61976 3.7508 9.13935 3.39002L9.13934 3.39001C7.96765 2.51009 6.01721 1.95769 3.7825 3.32846C0.849693 5.12745 0.186069 11.0624 6.95091 16.0695C8.2394 17.0232 8.88365 17.5 10.0013 17.5C11.119 17.5 11.7632 17.0232 13.0517 16.0695C19.8165 11.0624 19.1529 5.12745 16.2201 3.32846Z"
                  stroke="currentColor"
                  stroke-width="1.5"
                  stroke-linecap="round"
                />
              </svg>
            </button>
            <button
              class="bg-primary-main hover:bg-primary-main-dark text-success-light flex h-12 w-full flex-1 shrink-0 items-center justify-center gap-2 rounded-lg px-4 py-3 text-sm font-medium transition-all duration-300"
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
              </svg>
              Add to Cart
            </button>
          </div>
        </div>
      </article>
      <article
        x-show="filter === 'All Products' || filter === 'Vegetables'"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 transform scale-90"
        x-transition:enter-end="opacity-100 transform scale-100"
      >
        <div class="flex flex-col gap-3 rounded-2xl border border-gray-300 p-4">
          <a
            href="product-details-6.html"
            class="relative block overflow-hidden rounded-2xl"
          >
            <img
              src="{{ asset('theme/images/home-21/beauty-tab/product-6.webp') }}"
              class="h-full w-full rounded-2xl object-cover transition-transform duration-300 hover:scale-110"
              alt="product"
            />

            <div class="absolute top-4 left-0 inline-block">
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
                class="text-warning-lighter absolute inset-0 z-10 flex items-center justify-center text-xs font-medium uppercase"
              >
                15% off
              </span>
            </div>
          </a>
          <h3
            class="text-gray-primary hover:text-primary-main line-clamp-2 text-lg leading-7 font-medium"
          >
            <a href="product-details-6.html">
              Body Lotion – Soft Skin & All-Day Moisture</a
            >
          </h3>
          <div class="flex items-center gap-px">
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
              width="18"
              height="18"
              viewBox="0 0 18 18"
              fill="none"
            >
              <g opacity="0.48">
                <path
                  d="M13.1701 15.7502C13.0501 15.7506 12.9318 15.7223 12.8251 15.6677L9.00009 13.6652L5.17509 15.6677C4.92169 15.8009 4.61453 15.7783 4.38341 15.6093C4.15228 15.4403 4.03751 15.1545 4.08759 14.8727L4.83759 10.6502L1.74759 7.65015C1.55113 7.4541 1.479 7.16559 1.56009 6.90015C1.64877 6.62822 1.8844 6.4304 2.16759 6.39015L6.44259 5.76765L8.32509 1.92015C8.4504 1.66141 8.71259 1.49707 9.00009 1.49707C9.28758 1.49707 9.54977 1.66141 9.67509 1.92015L11.5801 5.76015L15.8551 6.38265C16.1383 6.4229 16.3739 6.62072 16.4626 6.89265C16.5437 7.15809 16.4715 7.4466 16.2751 7.64265L13.1851 10.6427L13.9351 14.8652C13.9898 15.1523 13.8727 15.445 13.6351 15.6152C13.4993 15.7103 13.3357 15.7578 13.1701 15.7502Z"
                  fill="#919EAB"
                />
              </g>
            </svg>
            <span class="text-gray-secondary text-sm"> (189) </span>
          </div>
          <!-- Color -->
          <div
            class="flex items-center gap-2.5"
            x-data="{ selectedColor: 'purple' }"
          >
            <button
              type="button"
              @click="selectedColor = 'purple'"
              class="flex size-8 items-center justify-center rounded-full border transition-all"
              :class="selectedColor === 'purple' ? 'border-[#D0AEFF]' : 'border-gray-tertiary/24'"
            >
              <span class="size-6 rounded-full bg-[#D0AEFF]"></span>
            </button>
            <button
              type="button"
              @click="selectedColor = 'blue'"
              class="flex size-8 items-center justify-center rounded-full border transition-all"
              :class="selectedColor === 'blue' ? 'border-[#84A9FF]' : 'border-gray-tertiary/24'"
            >
              <span class="size-6 rounded-full bg-[#84A9FF]"></span>
            </button>
            <button
              type="button"
              @click="selectedColor = 'red'"
              class="flex size-8 items-center justify-center rounded-full border transition-all"
              :class="selectedColor === 'red' ? 'border-[#EF6168]' : 'border-gray-tertiary/24'"
            >
              <span class="size-6 rounded-full bg-[#EF6168]"></span>
            </button>
            <button
              type="button"
              @click="selectedColor = 'yellow'"
              class="flex size-8 items-center justify-center rounded-full border transition-all"
              :class="selectedColor === 'yellow' ? 'border-[#FFE16A]' : 'border-gray-tertiary/24'"
            >
              <span class="size-6 rounded-full bg-[#FFE16A]"></span>
            </button>
          </div>
          <div class="flex items-center gap-3 text-base">
            <span class="text-gray-primary font-medium">$27.49</span>
            <span class="text-gray-tertiary line-through">$29.99</span>
            <span class="text-error-dark">10% OFF</span>
          </div>
          <div class="flex gap-3">
            <button
              class="hover:bg-primary-main hover:text-success-light text-gray-secondary hover:border-primary-main flex size-12 shrink-0 items-center justify-center rounded-lg border border-gray-300 bg-gray-100 transition-all duration-300"
            >
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="20"
                height="20"
                viewBox="0 0 20 20"
                fill="none"
              >
                <path
                  d="M16.2201 3.32846C13.9854 1.95769 12.035 2.51009 10.8633 3.39001C10.3828 3.7508 10.1426 3.93119 10.0013 3.93119C9.85997 3.93119 9.61976 3.7508 9.13935 3.39002L9.13934 3.39001C7.96765 2.51009 6.01721 1.95769 3.7825 3.32846C0.849693 5.12745 0.186069 11.0624 6.95091 16.0695C8.2394 17.0232 8.88365 17.5 10.0013 17.5C11.119 17.5 11.7632 17.0232 13.0517 16.0695C19.8165 11.0624 19.1529 5.12745 16.2201 3.32846Z"
                  stroke="currentColor"
                  stroke-width="1.5"
                  stroke-linecap="round"
                />
              </svg>
            </button>
            <button
              class="bg-primary-main hover:bg-primary-main-dark text-success-light flex h-12 w-full flex-1 shrink-0 items-center justify-center gap-2 rounded-lg px-4 py-3 text-sm font-medium transition-all duration-300"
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
              </svg>
              Add to Cart
            </button>
          </div>
        </div>
      </article>
      <article
        x-show="filter === 'All Products' || filter === 'Meat & Seafood'"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 transform scale-90"
        x-transition:enter-end="opacity-100 transform scale-100"
      >
        <div class="flex flex-col gap-3 rounded-2xl border border-gray-300 p-4">
          <a
            href="product-details-6.html"
            class="relative block overflow-hidden rounded-2xl"
          >
            <img
              src="{{ asset('theme/images/home-21/beauty-tab/product-7.webp') }}"
              class="h-full w-full rounded-2xl object-cover transition-transform duration-300 hover:scale-110"
              alt="product"
            />

            <div class="absolute top-4 left-0 inline-block">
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
                class="text-warning-lighter absolute inset-0 z-10 flex items-center justify-center text-xs font-medium uppercase"
              >
                15% off
              </span>
            </div>
          </a>
          <h3
            class="text-gray-primary hover:text-primary-main line-clamp-2 text-lg leading-7 font-medium"
          >
            <a href="product-details-6.html">
              Face Toner – Tightens Pores & Refreshes Skin</a
            >
          </h3>
          <div class="flex items-center gap-px">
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
              width="18"
              height="18"
              viewBox="0 0 18 18"
              fill="none"
            >
              <g opacity="0.48">
                <path
                  d="M13.1701 15.7502C13.0501 15.7506 12.9318 15.7223 12.8251 15.6677L9.00009 13.6652L5.17509 15.6677C4.92169 15.8009 4.61453 15.7783 4.38341 15.6093C4.15228 15.4403 4.03751 15.1545 4.08759 14.8727L4.83759 10.6502L1.74759 7.65015C1.55113 7.4541 1.479 7.16559 1.56009 6.90015C1.64877 6.62822 1.8844 6.4304 2.16759 6.39015L6.44259 5.76765L8.32509 1.92015C8.4504 1.66141 8.71259 1.49707 9.00009 1.49707C9.28758 1.49707 9.54977 1.66141 9.67509 1.92015L11.5801 5.76015L15.8551 6.38265C16.1383 6.4229 16.3739 6.62072 16.4626 6.89265C16.5437 7.15809 16.4715 7.4466 16.2751 7.64265L13.1851 10.6427L13.9351 14.8652C13.9898 15.1523 13.8727 15.445 13.6351 15.6152C13.4993 15.7103 13.3357 15.7578 13.1701 15.7502Z"
                  fill="#919EAB"
                />
              </g>
            </svg>
            <span class="text-gray-secondary text-sm"> (189) </span>
          </div>
          <!-- Color -->
          <div
            class="flex items-center gap-2.5"
            x-data="{ selectedColor: 'purple' }"
          >
            <button
              type="button"
              @click="selectedColor = 'purple'"
              class="flex size-8 items-center justify-center rounded-full border transition-all"
              :class="selectedColor === 'purple' ? 'border-[#D0AEFF]' : 'border-gray-tertiary/24'"
            >
              <span class="size-6 rounded-full bg-[#D0AEFF]"></span>
            </button>
            <button
              type="button"
              @click="selectedColor = 'blue'"
              class="flex size-8 items-center justify-center rounded-full border transition-all"
              :class="selectedColor === 'blue' ? 'border-[#84A9FF]' : 'border-gray-tertiary/24'"
            >
              <span class="size-6 rounded-full bg-[#84A9FF]"></span>
            </button>
            <button
              type="button"
              @click="selectedColor = 'red'"
              class="flex size-8 items-center justify-center rounded-full border transition-all"
              :class="selectedColor === 'red' ? 'border-[#EF6168]' : 'border-gray-tertiary/24'"
            >
              <span class="size-6 rounded-full bg-[#EF6168]"></span>
            </button>
            <button
              type="button"
              @click="selectedColor = 'yellow'"
              class="flex size-8 items-center justify-center rounded-full border transition-all"
              :class="selectedColor === 'yellow' ? 'border-[#FFE16A]' : 'border-gray-tertiary/24'"
            >
              <span class="size-6 rounded-full bg-[#FFE16A]"></span>
            </button>
          </div>
          <div class="flex items-center gap-3 text-base">
            <span class="text-gray-primary font-medium">$27.49</span>
            <span class="text-gray-tertiary line-through">$29.99</span>
            <span class="text-error-dark">10% OFF</span>
          </div>
          <div class="flex gap-3">
            <button
              class="hover:bg-primary-main hover:text-success-light text-gray-secondary hover:border-primary-main flex size-12 shrink-0 items-center justify-center rounded-lg border border-gray-300 bg-gray-100 transition-all duration-300"
            >
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="20"
                height="20"
                viewBox="0 0 20 20"
                fill="none"
              >
                <path
                  d="M16.2201 3.32846C13.9854 1.95769 12.035 2.51009 10.8633 3.39001C10.3828 3.7508 10.1426 3.93119 10.0013 3.93119C9.85997 3.93119 9.61976 3.7508 9.13935 3.39002L9.13934 3.39001C7.96765 2.51009 6.01721 1.95769 3.7825 3.32846C0.849693 5.12745 0.186069 11.0624 6.95091 16.0695C8.2394 17.0232 8.88365 17.5 10.0013 17.5C11.119 17.5 11.7632 17.0232 13.0517 16.0695C19.8165 11.0624 19.1529 5.12745 16.2201 3.32846Z"
                  stroke="currentColor"
                  stroke-width="1.5"
                  stroke-linecap="round"
                />
              </svg>
            </button>
            <button
              class="bg-primary-main hover:bg-primary-main-dark text-success-light flex h-12 w-full flex-1 shrink-0 items-center justify-center gap-2 rounded-lg px-4 py-3 text-sm font-medium transition-all duration-300"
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
              </svg>
              Add to Cart
            </button>
          </div>
        </div>
      </article>
      <article
        x-show="filter === 'All Products' || filter === 'Meat & Seafood'"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 transform scale-90"
        x-transition:enter-end="opacity-100 transform scale-100"
      >
        <div class="flex flex-col gap-3 rounded-2xl border border-gray-300 p-4">
          <a
            href="product-details-6.html"
            class="relative block overflow-hidden rounded-2xl"
          >
            <img
              src="{{ asset('theme/images/home-21/beauty-tab/product-8.webp') }}"
              class="h-full w-full rounded-2xl object-cover transition-transform duration-300 hover:scale-110"
              alt="product"
            />

            <div class="absolute top-4 left-0 inline-block">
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
                class="text-warning-lighter absolute inset-0 z-10 flex items-center justify-center text-xs font-medium uppercase"
              >
                15% off
              </span>
            </div>
          </a>
          <h3
            class="text-gray-primary hover:text-primary-main line-clamp-2 text-lg leading-7 font-medium"
          >
            <a href="product-details-6.html">
              Matte Lipstick – Bold Color & Long Lasting Wear</a
            >
          </h3>
          <div class="flex items-center gap-px">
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
              width="18"
              height="18"
              viewBox="0 0 18 18"
              fill="none"
            >
              <g opacity="0.48">
                <path
                  d="M13.1701 15.7502C13.0501 15.7506 12.9318 15.7223 12.8251 15.6677L9.00009 13.6652L5.17509 15.6677C4.92169 15.8009 4.61453 15.7783 4.38341 15.6093C4.15228 15.4403 4.03751 15.1545 4.08759 14.8727L4.83759 10.6502L1.74759 7.65015C1.55113 7.4541 1.479 7.16559 1.56009 6.90015C1.64877 6.62822 1.8844 6.4304 2.16759 6.39015L6.44259 5.76765L8.32509 1.92015C8.4504 1.66141 8.71259 1.49707 9.00009 1.49707C9.28758 1.49707 9.54977 1.66141 9.67509 1.92015L11.5801 5.76015L15.8551 6.38265C16.1383 6.4229 16.3739 6.62072 16.4626 6.89265C16.5437 7.15809 16.4715 7.4466 16.2751 7.64265L13.1851 10.6427L13.9351 14.8652C13.9898 15.1523 13.8727 15.445 13.6351 15.6152C13.4993 15.7103 13.3357 15.7578 13.1701 15.7502Z"
                  fill="#919EAB"
                />
              </g>
            </svg>
            <span class="text-gray-secondary text-sm"> (189) </span>
          </div>
          <!-- Color -->
          <div
            class="flex items-center gap-2.5"
            x-data="{ selectedColor: 'purple' }"
          >
            <button
              type="button"
              @click="selectedColor = 'purple'"
              class="flex size-8 items-center justify-center rounded-full border transition-all"
              :class="selectedColor === 'purple' ? 'border-[#D0AEFF]' : 'border-gray-tertiary/24'"
            >
              <span class="size-6 rounded-full bg-[#D0AEFF]"></span>
            </button>
            <button
              type="button"
              @click="selectedColor = 'blue'"
              class="flex size-8 items-center justify-center rounded-full border transition-all"
              :class="selectedColor === 'blue' ? 'border-[#84A9FF]' : 'border-gray-tertiary/24'"
            >
              <span class="size-6 rounded-full bg-[#84A9FF]"></span>
            </button>
            <button
              type="button"
              @click="selectedColor = 'red'"
              class="flex size-8 items-center justify-center rounded-full border transition-all"
              :class="selectedColor === 'red' ? 'border-[#EF6168]' : 'border-gray-tertiary/24'"
            >
              <span class="size-6 rounded-full bg-[#EF6168]"></span>
            </button>
            <button
              type="button"
              @click="selectedColor = 'yellow'"
              class="flex size-8 items-center justify-center rounded-full border transition-all"
              :class="selectedColor === 'yellow' ? 'border-[#FFE16A]' : 'border-gray-tertiary/24'"
            >
              <span class="size-6 rounded-full bg-[#FFE16A]"></span>
            </button>
          </div>
          <div class="flex items-center gap-3 text-base">
            <span class="text-gray-primary font-medium">$27.49</span>
            <span class="text-gray-tertiary line-through">$29.99</span>
            <span class="text-error-dark">10% OFF</span>
          </div>
          <div class="flex gap-3">
            <button
              class="hover:bg-primary-main hover:text-success-light text-gray-secondary hover:border-primary-main flex size-12 shrink-0 items-center justify-center rounded-lg border border-gray-300 bg-gray-100 transition-all duration-300"
            >
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="20"
                height="20"
                viewBox="0 0 20 20"
                fill="none"
              >
                <path
                  d="M16.2201 3.32846C13.9854 1.95769 12.035 2.51009 10.8633 3.39001C10.3828 3.7508 10.1426 3.93119 10.0013 3.93119C9.85997 3.93119 9.61976 3.7508 9.13935 3.39002L9.13934 3.39001C7.96765 2.51009 6.01721 1.95769 3.7825 3.32846C0.849693 5.12745 0.186069 11.0624 6.95091 16.0695C8.2394 17.0232 8.88365 17.5 10.0013 17.5C11.119 17.5 11.7632 17.0232 13.0517 16.0695C19.8165 11.0624 19.1529 5.12745 16.2201 3.32846Z"
                  stroke="currentColor"
                  stroke-width="1.5"
                  stroke-linecap="round"
                />
              </svg>
            </button>
            <button
              class="bg-primary-main hover:bg-primary-main-dark text-success-light flex h-12 w-full flex-1 shrink-0 items-center justify-center gap-2 rounded-lg px-4 py-3 text-sm font-medium transition-all duration-300"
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
              </svg>
              Add to Cart
            </button>
          </div>
        </div>
      </article>
    </div>
  </div>
</section>
