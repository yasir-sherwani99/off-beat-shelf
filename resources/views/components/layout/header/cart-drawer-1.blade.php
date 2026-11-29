<!-- Cart Drawer Overlay -->
<div class="fixed inset-0 z-[110]" style="display: none" x-show="cartOpen">
  <!-- Backdrop -->
  <div
    @click="cartOpen = false"
    class="fixed inset-0 bg-black/50 backdrop-blur-sm"
    x-show="cartOpen"
    x-transition:enter="transition-opacity ease-linear duration-300"
    x-transition:enter-end="opacity-100"
    x-transition:enter-start="opacity-0"
    x-transition:leave="transition-opacity ease-linear duration-300"
    x-transition:leave-end="opacity-0"
    x-transition:leave-start="opacity-100"
  ></div>
  <!-- Drawer Content -->
  <div
    @click.stop=""
    class="fixed inset-y-0 right-0 flex w-full max-w-[520px] flex-col bg-white shadow-2xl"
    x-show="cartOpen"
    x-transition:enter="transition ease-in-out duration-300 transform"
    x-transition:enter-end="translate-x-0"
    x-transition:enter-start="translate-x-full"
    x-transition:leave="transition ease-in-out duration-300 transform"
    x-transition:leave-end="translate-x-full"
    x-transition:leave-start="translate-x-0"
  >
    <!-- Top Image/Promo Section -->
    <div
      class="relative h-[250] w-full shrink-0 overflow-hidden bg-gray-100 2xl:h-[385px]"
    >
      <img
        alt="Promo Background"
        class="h-full w-full object-cover"
        src="./images/cart/drawer/cart-img.jpg"
      />
      <!-- Close button top right -->
      <button
        @click="cartOpen = false"
        class="absolute top-4 right-4 z-10 flex size-10 items-center justify-center rounded-full bg-white text-gray-800 shadow-md transition-colors hover:bg-gray-50"
      >
        <svg
          fill="none"
          height="24"
          viewbox="0 0 24 24"
          width="24"
          xmlns="http://www.w3.org/2000/svg"
        >
          <path
            d="M19 5L5 19M5 5L19 19"
            stroke="currentColor"
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="1.5"
          ></path>
        </svg>
      </button>
      <!-- Promo Card -->
      <div
        class="absolute top-1/2 left-1/2 w-[404px] -translate-x-1/2 -translate-y-1/2 p-6"
      >
        <div class="w-full rounded-2xl bg-white p-6 text-center">
          <span
            class="bg-error-dark mb-4 inline-block rounded-md px-2 py-1 text-xs font-normal tracking-wider text-white uppercase"
          >
            Exclusive Offer
          </span>
          <h3 class="text-gray-primary mb-2 text-2xl font-bold">
            10% OFF YOUR NEXT VISIT
          </h3>
          <p class="text-gray-secondary mb-4 text-base">
            Expires in 30 days. One use per customer.
          </p>
          <button
            class="bg-primary-main hover:bg-primary-main-dark text-success-light mx-auto flex items-center justify-center gap-2 rounded-lg px-5 py-3 text-base font-medium transition-colors hover:text-white"
          >
            SALES50
            <svg
              fill="none"
              height="22"
              viewbox="0 0 22 22"
              width="22"
              xmlns="http://www.w3.org/2000/svg"
            >
              <path
                d="M8.25 13.75C8.25 11.1573 8.25 9.86091 9.05546 9.05546C9.86091 8.25 11.1573 8.25 13.75 8.25L14.6667 8.25C17.2594 8.25 18.5558 8.25 19.3612 9.05546C20.1667 9.86091 20.1667 11.1573 20.1667 13.75V14.6667C20.1667 17.2594 20.1667 18.5558 19.3612 19.3612C18.5558 20.1667 17.2594 20.1667 14.6667 20.1667H13.75C11.1573 20.1667 9.86091 20.1667 9.05546 19.3612C8.25 18.5558 8.25 17.2594 8.25 14.6667L8.25 13.75Z"
                stroke="currentColor"
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="1.5"
              ></path>
              <path
                d="M15.5858 8.25065C15.5837 5.53998 15.5426 4.13593 14.7536 3.17454C14.6013 2.98888 14.431 2.81865 14.2454 2.66628C13.2312 1.83398 11.7245 1.83398 8.71094 1.83398C5.69741 1.83398 4.19065 1.83398 3.1765 2.66628C2.99084 2.81864 2.8206 2.98888 2.66823 3.17454C1.83594 4.1887 1.83594 5.69546 1.83594 8.70898C1.83594 11.7225 1.83594 13.2293 2.66823 14.2434C2.8206 14.4291 2.99084 14.5993 3.1765 14.7517C4.13788 15.5407 5.54194 15.5817 8.2526 15.5839"
                stroke="currentColor"
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="1.5"
              ></path>
            </svg>
          </button>
        </div>
      </div>
    </div>
    <!-- Product List Section -->
    <div
      class="flex-1 divide-y divide-dashed divide-gray-300 overflow-y-auto p-6"
    >
      <div class="py-6 first:pt-0 last:pb-0">
        <article
          class="flex flex-col gap-4 rounded-xl border border-gray-300 bg-white p-4 sm:flex-row"
        >
          <a
            class="flex w-full shrink-0 items-center justify-center rounded-xl sm:size-32"
            href="product-details-6.html"
          >
            <img
              alt=""
              class="h-full w-full rounded-xl transition-transform duration-300 hover:scale-110"
              src="./images/full-width/1-col/product-1.webp"
            />
          </a>
          <div class="flex flex-1 flex-col justify-between">
            <div class="space-y-2">
              <h4>
                <a
                  class="text-gray-primary hover:text-primary-main line-clamp-1 text-base leading-6 font-medium"
                  href="product-details-6.html"
                  >Crisp Red Apples – Sweet, Juicy &amp; Fresh Seasonal Import
                </a>
              </h4>
              <a
                class="text-gray-secondary block text-xs leading-4.5"
                href="top-banner-with-1-col.html"
              >
                Store Name/Category
              </a>
              <div class="flex items-center gap-1">
                <div class="flex items-center">
                  <svg
                    fill="none"
                    height="18"
                    viewbox="0 0 18 18"
                    width="18"
                    xmlns="http://www.w3.org/2000/svg"
                  >
                    <path
                      d="M13.1701 15.7502C13.0501 15.7506 12.9318 15.7222 12.8251 15.6677L9.00009 13.6652L5.17509 15.6677C4.92169 15.8009 4.61453 15.7783 4.38341 15.6093C4.15228 15.4402 4.03751 15.1545 4.08759 14.8727L4.83759 10.6502L1.74759 7.65015C1.55113 7.45398 1.479 7.16559 1.56009 6.90015C1.64877 6.62822 1.8844 6.4304 2.16759 6.39015L6.44259 5.76765L8.32509 1.92015C8.4504 1.66141 8.71259 1.49707 9.00009 1.49707C9.28758 1.49707 9.54977 1.66141 9.67509 1.92015L11.5801 5.76015L15.8551 6.38265C16.1383 6.4229 16.3739 6.62072 16.4626 6.89265C16.5437 7.15809 16.4715 7.4466 16.2751 7.64265L13.1851 10.6427L13.9351 14.8652C13.9898 15.1523 13.8727 15.445 13.6351 15.6152C13.4993 15.7103 13.3357 15.7578 13.1701 15.7502Z"
                      fill="#FFC107"
                    ></path>
                  </svg>
                  <svg
                    fill="none"
                    height="18"
                    viewbox="0 0 18 18"
                    width="18"
                    xmlns="http://www.w3.org/2000/svg"
                  >
                    <path
                      d="M13.1701 15.7502C13.0501 15.7506 12.9318 15.7222 12.8251 15.6677L9.00009 13.6652L5.17509 15.6677C4.92169 15.8009 4.61453 15.7783 4.38341 15.6093C4.15228 15.4402 4.03751 15.1545 4.08759 14.8727L4.83759 10.6502L1.74759 7.65015C1.55113 7.45398 1.479 7.16559 1.56009 6.90015C1.64877 6.62822 1.8844 6.4304 2.16759 6.39015L6.44259 5.76765L8.32509 1.92015C8.4504 1.66141 8.71259 1.49707 9.00009 1.49707C9.28758 1.49707 9.54977 1.66141 9.67509 1.92015L11.5801 5.76015L15.8551 6.38265C16.1383 6.4229 16.3739 6.62072 16.4626 6.89265C16.5437 7.15809 16.4715 7.4466 16.2751 7.64265L13.1851 10.6427L13.9351 14.8652C13.9898 15.1523 13.8727 15.445 13.6351 15.6152C13.4993 15.7103 13.3357 15.7578 13.1701 15.7502Z"
                      fill="#FFC107"
                    ></path>
                  </svg>
                  <svg
                    fill="none"
                    height="18"
                    viewbox="0 0 18 18"
                    width="18"
                    xmlns="http://www.w3.org/2000/svg"
                  >
                    <path
                      d="M13.1701 15.7502C13.0501 15.7506 12.9318 15.7222 12.8251 15.6677L9.00009 13.6652L5.17509 15.6677C4.92169 15.8009 4.61453 15.7783 4.38341 15.6093C4.15228 15.4402 4.03751 15.1545 4.08759 14.8727L4.83759 10.6502L1.74759 7.65015C1.55113 7.45398 1.479 7.16559 1.56009 6.90015C1.64877 6.62822 1.8844 6.4304 2.16759 6.39015L6.44259 5.76765L8.32509 1.92015C8.4504 1.66141 8.71259 1.49707 9.00009 1.49707C9.28758 1.49707 9.54977 1.66141 9.67509 1.92015L11.5801 5.76015L15.8551 6.38265C16.1383 6.4229 16.3739 6.62072 16.4626 6.89265C16.5437 7.15809 16.4715 7.4466 16.2751 7.64265L13.1851 10.6427L13.9351 14.8652C13.9898 15.1523 13.8727 15.445 13.6351 15.6152C13.4993 15.7103 13.3357 15.7578 13.1701 15.7502Z"
                      fill="#FFC107"
                    ></path>
                  </svg>
                  <svg
                    fill="none"
                    height="18"
                    viewbox="0 0 18 18"
                    width="18"
                    xmlns="http://www.w3.org/2000/svg"
                  >
                    <path
                      d="M13.1701 15.7502C13.0501 15.7506 12.9318 15.7222 12.8251 15.6677L9.00009 13.6652L5.17509 15.6677C4.92169 15.8009 4.61453 15.7783 4.38341 15.6093C4.15228 15.4402 4.03751 15.1545 4.08759 14.8727L4.83759 10.6502L1.74759 7.65015C1.55113 7.45398 1.479 7.16559 1.56009 6.90015C1.64877 6.62822 1.8844 6.4304 2.16759 6.39015L6.44259 5.76765L8.32509 1.92015C8.4504 1.66141 8.71259 1.49707 9.00009 1.49707C9.28758 1.49707 9.54977 1.66141 9.67509 1.92015L11.5801 5.76015L15.8551 6.38265C16.1383 6.4229 16.3739 6.62072 16.4626 6.89265C16.5437 7.15809 16.4715 7.4466 16.2751 7.64265L13.1851 10.6427L13.9351 14.8652C13.9898 15.1523 13.8727 15.445 13.6351 15.6152C13.4993 15.7103 13.3357 15.7578 13.1701 15.7502Z"
                      fill="#FFC107"
                    ></path>
                  </svg>
                  <svg
                    fill="none"
                    height="18"
                    viewbox="0 0 18 18"
                    width="18"
                    xmlns="http://www.w3.org/2000/svg"
                  >
                    <g opacity="0.48">
                      <path
                        d="M13.1701 15.7502C13.0501 15.7506 12.9318 15.7222 12.8251 15.6677L9.00009 13.6652L5.17509 15.6677C4.92169 15.8009 4.61453 15.7781 4.38341 15.6093C4.15228 15.4402 4.03751 15.1545 4.08759 14.8727L4.83759 10.6502L1.74759 7.65015C1.55113 7.45398 1.479 7.16559 1.56009 6.90015C1.64877 6.62822 1.8844 6.4304 2.16759 6.39015L6.44259 5.76765L8.32509 1.92015C8.4504 1.66141 8.71259 1.49707 9.00009 1.49707C9.28758 1.49707 9.54977 1.66141 9.67509 1.92015L11.5801 5.76015L15.8551 6.38265C16.1383 6.4229 16.3739 6.62072 16.4626 6.89265C16.5437 7.15809 16.4715 7.4466 16.2751 7.64265L13.1851 10.6427L13.9351 14.8652C13.9898 15.1523 13.8727 15.445 13.6351 15.6152C13.4993 15.7103 13.3357 15.7578 13.1701 15.7502Z"
                        fill="#919EAB"
                      ></path>
                    </g>
                  </svg>
                </div>
                <span class="text-gray-secondary text-sm"> (118)</span>
              </div>
            </div>
            <div class="mt-3 flex items-end justify-between">
              <div class="flex items-center gap-2">
                <span class="text-primary-main text-base font-medium"
                  >$28.56</span
                >
                <span class="text-gray-tertiary text-base line-through"
                  >$29.56</span
                >
              </div>
              <button
                class="group bg-primary-main hover:bg-primary-main-dark text-success-light inline-flex h-10 items-center justify-center gap-2 rounded-lg px-6.5 py-2.5 text-sm font-medium transition-all hover:text-white"
              >
                <svg
                  fill="none"
                  height="20"
                  viewbox="0 0 20 20"
                  width="20"
                  xmlns="http://www.w3.org/2000/svg"
                >
                  <path
                    d="M6.6665 13.3333L13.9333 12.7278C16.207 12.5383 16.7174 12.0417 16.9694 9.77406L17.4998 5"
                    stroke="currentColor"
                    stroke-linecap="round"
                    stroke-width="1.5"
                  ></path>
                  <path
                    d="M5 5L18.3333 5"
                    stroke="currentColor"
                    stroke-linecap="round"
                    stroke-width="1.5"
                  ></path>
                  <circle
                    cx="4.99967"
                    cy="16.6667"
                    r="1.66667"
                    stroke="currentColor"
                    stroke-width="1.5"
                  ></circle>
                  <circle
                    cx="14.1667"
                    cy="16.6667"
                    r="1.66667"
                    stroke="currentColor"
                    stroke-width="1.5"
                  ></circle>
                  <path
                    d="M6.66667 16.6667L12.5 16.6667"
                    stroke="currentColor"
                    stroke-linecap="round"
                    stroke-width="1.5"
                  ></path>
                  <path
                    d="M1.6665 1.66675L2.47151 1.66675C3.25874 1.66675 3.94495 2.18724 4.13589 2.92919L6.61527 12.5638C6.74057 13.0507 6.63334 13.5665 6.32337 13.968L5.52661 15.0001"
                    stroke="currentColor"
                    stroke-linecap="round"
                    stroke-width="1.5"
                  ></path>
                </svg>
                Add
              </button>
            </div>
          </div>
        </article>
      </div>
      <div class="py-6 first:pt-0 last:pb-0">
        <article
          class="flex flex-col gap-4 rounded-xl border border-gray-300 bg-white p-4 sm:flex-row"
        >
          <a
            class="flex w-full shrink-0 items-center justify-center rounded-xl sm:size-32"
            href="product-details-6.html"
          >
            <img
              alt=""
              class="h-full w-full rounded-xl transition-transform duration-300 hover:scale-110"
              src="./images/full-width/1-col/product-2.webp"
            />
          </a>
          <div class="flex flex-1 flex-col justify-between">
            <div class="space-y-2">
              <h4>
                <a
                  class="text-gray-primary hover:text-primary-main line-clamp-1 text-base leading-6 font-medium"
                  href="product-details-6.html"
                  >Crisp Red Apples – Sweet, Juicy &amp; Fresh Seasonal Import
                </a>
              </h4>
              <a
                class="text-gray-secondary block text-xs leading-4.5"
                href="top-banner-with-1-col.html"
              >
                Store Name/Category
              </a>
              <div class="flex items-center gap-1">
                <div class="flex items-center">
                  <svg
                    fill="none"
                    height="18"
                    viewbox="0 0 18 18"
                    width="18"
                    xmlns="http://www.w3.org/2000/svg"
                  >
                    <path
                      d="M13.1701 15.7502C13.0501 15.7506 12.9318 15.7222 12.8251 15.6677L9.00009 13.6652L5.17509 15.6677C4.92169 15.8009 4.61453 15.7783 4.38341 15.6093C4.15228 15.4402 4.03751 15.1545 4.08759 14.8727L4.83759 10.6502L1.74759 7.65015C1.55113 7.45398 1.479 7.16559 1.56009 6.90015C1.64877 6.62822 1.8844 6.4304 2.16759 6.39015L6.44259 5.76765L8.32509 1.92015C8.4504 1.66141 8.71259 1.49707 9.00009 1.49707C9.28758 1.49707 9.54977 1.66141 9.67509 1.92015L11.5801 5.76015L15.8551 6.38265C16.1383 6.4229 16.3739 6.62072 16.4626 6.89265C16.5437 7.15809 16.4715 7.4466 16.2751 7.64265L13.1851 10.6427L13.9351 14.8652C13.9898 15.1523 13.8727 15.445 13.6351 15.6152C13.4993 15.7103 13.3357 15.7578 13.1701 15.7502Z"
                      fill="#FFC107"
                    ></path>
                  </svg>
                  <svg
                    fill="none"
                    height="18"
                    viewbox="0 0 18 18"
                    width="18"
                    xmlns="http://www.w3.org/2000/svg"
                  >
                    <path
                      d="M13.1701 15.7502C13.0501 15.7506 12.9318 15.7222 12.8251 15.6677L9.00009 13.6652L5.17509 15.6677C4.92169 15.8009 4.61453 15.7783 4.38341 15.6093C4.15228 15.4402 4.03751 15.1545 4.08759 14.8727L4.83759 10.6502L1.74759 7.65015C1.55113 7.45398 1.479 7.16559 1.56009 6.90015C1.64877 6.62822 1.8844 6.4304 2.16759 6.39015L6.44259 5.76765L8.32509 1.92015C8.4504 1.66141 8.71259 1.49707 9.00009 1.49707C9.28758 1.49707 9.54977 1.66141 9.67509 1.92015L11.5801 5.76015L15.8551 6.38265C16.1383 6.4229 16.3739 6.62072 16.4626 6.89265C16.5437 7.15809 16.4715 7.4466 16.2751 7.64265L13.1851 10.6427L13.9351 14.8652C13.9898 15.1523 13.8727 15.445 13.6351 15.6152C13.4993 15.7103 13.3357 15.7578 13.1701 15.7502Z"
                      fill="#FFC107"
                    ></path>
                  </svg>
                  <svg
                    fill="none"
                    height="18"
                    viewbox="0 0 18 18"
                    width="18"
                    xmlns="http://www.w3.org/2000/svg"
                  >
                    <path
                      d="M13.1701 15.7502C13.0501 15.7506 12.9318 15.7222 12.8251 15.6677L9.00009 13.6652L5.17509 15.6677C4.92169 15.8009 4.61453 15.7783 4.38341 15.6093C4.15228 15.4402 4.03751 15.1545 4.08759 14.8727L4.83759 10.6502L1.74759 7.65015C1.55113 7.45398 1.479 7.16559 1.56009 6.90015C1.64877 6.62822 1.8844 6.4304 2.16759 6.39015L6.44259 5.76765L8.32509 1.92015C8.4504 1.66141 8.71259 1.49707 9.00009 1.49707C9.28758 1.49707 9.54977 1.66141 9.67509 1.92015L11.5801 5.76015L15.8551 6.38265C16.1383 6.4229 16.3739 6.62072 16.4626 6.89265C16.5437 7.15809 16.4715 7.4466 16.2751 7.64265L13.1851 10.6427L13.9351 14.8652C13.9898 15.1523 13.8727 15.445 13.6351 15.6152C13.4993 15.7103 13.3357 15.7578 13.1701 15.7502Z"
                      fill="#FFC107"
                    ></path>
                  </svg>
                  <svg
                    fill="none"
                    height="18"
                    viewbox="0 0 18 18"
                    width="18"
                    xmlns="http://www.w3.org/2000/svg"
                  >
                    <path
                      d="M13.1701 15.7502C13.0501 15.7506 12.9318 15.7222 12.8251 15.6677L9.00009 13.6652L5.17509 15.6677C4.92169 15.8009 4.61453 15.7783 4.38341 15.6093C4.15228 15.4402 4.03751 15.1545 4.08759 14.8727L4.83759 10.6502L1.74759 7.65015C1.55113 7.45398 1.479 7.16559 1.56009 6.90015C1.64877 6.62822 1.8844 6.4304 2.16759 6.39015L6.44259 5.76765L8.32509 1.92015C8.4504 1.66141 8.71259 1.49707 9.00009 1.49707C9.28758 1.49707 9.54977 1.66141 9.67509 1.92015L11.5801 5.76015L15.8551 6.38265C16.1383 6.4229 16.3739 6.62072 16.4626 6.89265C16.5437 7.15809 16.4715 7.4466 16.2751 7.64265L13.1851 10.6427L13.9351 14.8652C13.9898 15.1523 13.8727 15.445 13.6351 15.6152C13.4993 15.7103 13.3357 15.7578 13.1701 15.7502Z"
                      fill="#FFC107"
                    ></path>
                  </svg>
                  <svg
                    fill="none"
                    height="18"
                    viewbox="0 0 18 18"
                    width="18"
                    xmlns="http://www.w3.org/2000/svg"
                  >
                    <g opacity="0.48">
                      <path
                        d="M13.1701 15.7502C13.0501 15.7506 12.9318 15.7222 12.8251 15.6677L9.00009 13.6652L5.17509 15.6677C4.92169 15.8009 4.61453 15.7781 4.38341 15.6093C4.15228 15.4402 4.03751 15.1545 4.08759 14.8727L4.83759 10.6502L1.74759 7.65015C1.55113 7.45398 1.479 7.16559 1.56009 6.90015C1.64877 6.62822 1.8844 6.4304 2.16759 6.39015L6.44259 5.76765L8.32509 1.92015C8.4504 1.66141 8.71259 1.49707 9.00009 1.49707C9.28758 1.49707 9.54977 1.66141 9.67509 1.92015L11.5801 5.76015L15.8551 6.38265C16.1383 6.4229 16.3739 6.62072 16.4626 6.89265C16.5437 7.15809 16.4715 7.4466 16.2751 7.64265L13.1851 10.6427L13.9351 14.8652C13.9898 15.1523 13.8727 15.445 13.6351 15.6152C13.4993 15.7103 13.3357 15.7578 13.1701 15.7502Z"
                        fill="#919EAB"
                      ></path>
                    </g>
                  </svg>
                </div>
                <span class="text-gray-secondary text-sm"> (118)</span>
              </div>
            </div>
            <div class="mt-3 flex items-end justify-between">
              <div class="flex items-center gap-2">
                <span class="text-primary-main text-base font-medium"
                  >$28.56</span
                >
                <span class="text-gray-tertiary text-base line-through"
                  >$29.56</span
                >
              </div>
              <button
                class="group bg-primary-main hover:bg-primary-main-dark text-success-light inline-flex h-10 items-center justify-center gap-2 rounded-lg px-6.5 py-2.5 text-sm font-medium transition-all hover:text-white"
              >
                <svg
                  fill="none"
                  height="20"
                  viewbox="0 0 20 20"
                  width="20"
                  xmlns="http://www.w3.org/2000/svg"
                >
                  <path
                    d="M6.6665 13.3333L13.9333 12.7278C16.207 12.5383 16.7174 12.0417 16.9694 9.77406L17.4998 5"
                    stroke="currentColor"
                    stroke-linecap="round"
                    stroke-width="1.5"
                  ></path>
                  <path
                    d="M5 5L18.3333 5"
                    stroke="currentColor"
                    stroke-linecap="round"
                    stroke-width="1.5"
                  ></path>
                  <circle
                    cx="4.99967"
                    cy="16.6667"
                    r="1.66667"
                    stroke="currentColor"
                    stroke-width="1.5"
                  ></circle>
                  <circle
                    cx="14.1667"
                    cy="16.6667"
                    r="1.66667"
                    stroke="currentColor"
                    stroke-width="1.5"
                  ></circle>
                  <path
                    d="M6.66667 16.6667L12.5 16.6667"
                    stroke="currentColor"
                    stroke-linecap="round"
                    stroke-width="1.5"
                  ></path>
                  <path
                    d="M1.6665 1.66675L2.47151 1.66675C3.25874 1.66675 3.94495 2.18724 4.13589 2.92919L6.61527 12.5638C6.74057 13.0507 6.63334 13.5665 6.32337 13.968L5.52661 15.0001"
                    stroke="currentColor"
                    stroke-linecap="round"
                    stroke-width="1.5"
                  ></path>
                </svg>
                Add
              </button>
            </div>
          </div>
        </article>
      </div>
      <div class="py-6 first:pt-0 last:pb-0">
        <article
          class="flex flex-col gap-4 rounded-xl border border-gray-300 bg-white p-4 sm:flex-row"
        >
          <a
            class="flex w-full shrink-0 items-center justify-center rounded-xl sm:size-32"
            href="product-details-6.html"
          >
            <img
              alt=""
              class="h-full w-full rounded-xl transition-transform duration-300 hover:scale-110"
              src="./images/full-width/1-col/product-3.webp"
            />
          </a>
          <div class="flex flex-1 flex-col justify-between">
            <div class="space-y-2">
              <h4>
                <a
                  class="text-gray-primary hover:text-primary-main line-clamp-1 text-base leading-6 font-medium"
                  href="product-details-6.html"
                  >Crisp Red Apples – Sweet, Juicy &amp; Fresh Seasonal Import
                </a>
              </h4>
              <a
                class="text-gray-secondary block text-xs leading-4.5"
                href="top-banner-with-1-col.html"
              >
                Store Name/Category
              </a>
              <div class="flex items-center gap-1">
                <div class="flex items-center">
                  <svg
                    fill="none"
                    height="18"
                    viewbox="0 0 18 18"
                    width="18"
                    xmlns="http://www.w3.org/2000/svg"
                  >
                    <path
                      d="M13.1701 15.7502C13.0501 15.7506 12.9318 15.7222 12.8251 15.6677L9.00009 13.6652L5.17509 15.6677C4.92169 15.8009 4.61453 15.7783 4.38341 15.6093C4.15228 15.4402 4.03751 15.1545 4.08759 14.8727L4.83759 10.6502L1.74759 7.65015C1.55113 7.45398 1.479 7.16559 1.56009 6.90015C1.64877 6.62822 1.8844 6.4304 2.16759 6.39015L6.44259 5.76765L8.32509 1.92015C8.4504 1.66141 8.71259 1.49707 9.00009 1.49707C9.28758 1.49707 9.54977 1.66141 9.67509 1.92015L11.5801 5.76015L15.8551 6.38265C16.1383 6.4229 16.3739 6.62072 16.4626 6.89265C16.5437 7.15809 16.4715 7.4466 16.2751 7.64265L13.1851 10.6427L13.9351 14.8652C13.9898 15.1523 13.8727 15.445 13.6351 15.6152C13.4993 15.7103 13.3357 15.7578 13.1701 15.7502Z"
                      fill="#FFC107"
                    ></path>
                  </svg>
                  <svg
                    fill="none"
                    height="18"
                    viewbox="0 0 18 18"
                    width="18"
                    xmlns="http://www.w3.org/2000/svg"
                  >
                    <path
                      d="M13.1701 15.7502C13.0501 15.7506 12.9318 15.7222 12.8251 15.6677L9.00009 13.6652L5.17509 15.6677C4.92169 15.8009 4.61453 15.7783 4.38341 15.6093C4.15228 15.4402 4.03751 15.1545 4.08759 14.8727L4.83759 10.6502L1.74759 7.65015C1.55113 7.45398 1.479 7.16559 1.56009 6.90015C1.64877 6.62822 1.8844 6.4304 2.16759 6.39015L6.44259 5.76765L8.32509 1.92015C8.4504 1.66141 8.71259 1.49707 9.00009 1.49707C9.28758 1.49707 9.54977 1.66141 9.67509 1.92015L11.5801 5.76015L15.8551 6.38265C16.1383 6.4229 16.3739 6.62072 16.4626 6.89265C16.5437 7.15809 16.4715 7.4466 16.2751 7.64265L13.1851 10.6427L13.9351 14.8652C13.9898 15.1523 13.8727 15.445 13.6351 15.6152C13.4993 15.7103 13.3357 15.7578 13.1701 15.7502Z"
                      fill="#FFC107"
                    ></path>
                  </svg>
                  <svg
                    fill="none"
                    height="18"
                    viewbox="0 0 18 18"
                    width="18"
                    xmlns="http://www.w3.org/2000/svg"
                  >
                    <path
                      d="M13.1701 15.7502C13.0501 15.7506 12.9318 15.7222 12.8251 15.6677L9.00009 13.6652L5.17509 15.6677C4.92169 15.8009 4.61453 15.7783 4.38341 15.6093C4.15228 15.4402 4.03751 15.1545 4.08759 14.8727L4.83759 10.6502L1.74759 7.65015C1.55113 7.45398 1.479 7.16559 1.56009 6.90015C1.64877 6.62822 1.8844 6.4304 2.16759 6.39015L6.44259 5.76765L8.32509 1.92015C8.4504 1.66141 8.71259 1.49707 9.00009 1.49707C9.28758 1.49707 9.54977 1.66141 9.67509 1.92015L11.5801 5.76015L15.8551 6.38265C16.1383 6.4229 16.3739 6.62072 16.4626 6.89265C16.5437 7.15809 16.4715 7.4466 16.2751 7.64265L13.1851 10.6427L13.9351 14.8652C13.9898 15.1523 13.8727 15.445 13.6351 15.6152C13.4993 15.7103 13.3357 15.7578 13.1701 15.7502Z"
                      fill="#FFC107"
                    ></path>
                  </svg>
                  <svg
                    fill="none"
                    height="18"
                    viewbox="0 0 18 18"
                    width="18"
                    xmlns="http://www.w3.org/2000/svg"
                  >
                    <path
                      d="M13.1701 15.7502C13.0501 15.7506 12.9318 15.7222 12.8251 15.6677L9.00009 13.6652L5.17509 15.6677C4.92169 15.8009 4.61453 15.7783 4.38341 15.6093C4.15228 15.4402 4.03751 15.1545 4.08759 14.8727L4.83759 10.6502L1.74759 7.65015C1.55113 7.45398 1.479 7.16559 1.56009 6.90015C1.64877 6.62822 1.8844 6.4304 2.16759 6.39015L6.44259 5.76765L8.32509 1.92015C8.4504 1.66141 8.71259 1.49707 9.00009 1.49707C9.28758 1.49707 9.54977 1.66141 9.67509 1.92015L11.5801 5.76015L15.8551 6.38265C16.1383 6.4229 16.3739 6.62072 16.4626 6.89265C16.5437 7.15809 16.4715 7.4466 16.2751 7.64265L13.1851 10.6427L13.9351 14.8652C13.9898 15.1523 13.8727 15.445 13.6351 15.6152C13.4993 15.7103 13.3357 15.7578 13.1701 15.7502Z"
                      fill="#FFC107"
                    ></path>
                  </svg>
                  <svg
                    fill="none"
                    height="18"
                    viewbox="0 0 18 18"
                    width="18"
                    xmlns="http://www.w3.org/2000/svg"
                  >
                    <g opacity="0.48">
                      <path
                        d="M13.1701 15.7502C13.0501 15.7506 12.9318 15.7222 12.8251 15.6677L9.00009 13.6652L5.17509 15.6677C4.92169 15.8009 4.61453 15.7781 4.38341 15.6093C4.15228 15.4402 4.03751 15.1545 4.08759 14.8727L4.83759 10.6502L1.74759 7.65015C1.55113 7.45398 1.479 7.16559 1.56009 6.90015C1.64877 6.62822 1.8844 6.4304 2.16759 6.39015L6.44259 5.76765L8.32509 1.92015C8.4504 1.66141 8.71259 1.49707 9.00009 1.49707C9.28758 1.49707 9.54977 1.66141 9.67509 1.92015L11.5801 5.76015L15.8551 6.38265C16.1383 6.4229 16.3739 6.62072 16.4626 6.89265C16.5437 7.15809 16.4715 7.4466 16.2751 7.64265L13.1851 10.6427L13.9351 14.8652C13.9898 15.1523 13.8727 15.445 13.6351 15.6152C13.4993 15.7103 13.3357 15.7578 13.1701 15.7502Z"
                        fill="#919EAB"
                      ></path>
                    </g>
                  </svg>
                </div>
                <span class="text-gray-secondary text-sm"> (118)</span>
              </div>
            </div>
            <div class="mt-3 flex items-end justify-between">
              <div class="flex items-center gap-2">
                <span class="text-primary-main text-base font-medium"
                  >$28.56</span
                >
                <span class="text-gray-tertiary text-base line-through"
                  >$29.56</span
                >
              </div>
              <button
                class="group bg-primary-main hover:bg-primary-main-dark text-success-light inline-flex h-10 items-center justify-center gap-2 rounded-lg px-6.5 py-2.5 text-sm font-medium transition-all hover:text-white"
              >
                <svg
                  fill="none"
                  height="20"
                  viewbox="0 0 20 20"
                  width="20"
                  xmlns="http://www.w3.org/2000/svg"
                >
                  <path
                    d="M6.6665 13.3333L13.9333 12.7278C16.207 12.5383 16.7174 12.0417 16.9694 9.77406L17.4998 5"
                    stroke="currentColor"
                    stroke-linecap="round"
                    stroke-width="1.5"
                  ></path>
                  <path
                    d="M5 5L18.3333 5"
                    stroke="currentColor"
                    stroke-linecap="round"
                    stroke-width="1.5"
                  ></path>
                  <circle
                    cx="4.99967"
                    cy="16.6667"
                    r="1.66667"
                    stroke="currentColor"
                    stroke-width="1.5"
                  ></circle>
                  <circle
                    cx="14.1667"
                    cy="16.6667"
                    r="1.66667"
                    stroke="currentColor"
                    stroke-width="1.5"
                  ></circle>
                  <path
                    d="M6.66667 16.6667L12.5 16.6667"
                    stroke="currentColor"
                    stroke-linecap="round"
                    stroke-width="1.5"
                  ></path>
                  <path
                    d="M1.6665 1.66675L2.47151 1.66675C3.25874 1.66675 3.94495 2.18724 4.13589 2.92919L6.61527 12.5638C6.74057 13.0507 6.63334 13.5665 6.32337 13.968L5.52661 15.0001"
                    stroke="currentColor"
                    stroke-linecap="round"
                    stroke-width="1.5"
                  ></path>
                </svg>
                Add
              </button>
            </div>
          </div>
        </article>
      </div>
    </div>
    <!-- Fixed Bottom Section -->
    <div class="mt-auto border-t border-gray-300 bg-white p-6">
      <button
        @click="cartOpen = false"
        class="bg-primary-main hover:bg-primary-main-dark text-success-light flex w-full items-center justify-center rounded-xl px-5 py-3 text-base font-medium transition-colors hover:text-white"
      >
        Continue Shopping
      </button>
    </div>
  </div>
</div>
