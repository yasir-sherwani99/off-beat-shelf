<!-- Quick View Drawer -->
<div
  x-data="{
    open: false,
    init() {
      window.addEventListener('open-quick-view', () => { this.open = true; });
    }
  }"
  @keydown.escape.window="open = false"
>
  <!-- Backdrop -->
  <div
    x-show="open"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-250"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    class="fixed inset-0 z-[120] bg-black/40 backdrop-blur-sm"
    @click="open = false"
    style="display: none"
  ></div>

  <!-- Drawer Panel — slides in from right, 30px margin on all sides -->
  <div
    x-show="open"
    x-transition:enter="transition ease-out duration-350"
    x-transition:enter-start="opacity-0 translate-x-full"
    x-transition:enter-end="opacity-100 translate-x-0"
    x-transition:leave="transition ease-in duration-250"
    x-transition:leave-start="opacity-100 translate-x-0"
    x-transition:leave-end="opacity-0 translate-x-full"
    class="fixed inset-y-0 right-0 z-[121] flex w-full flex-col overflow-hidden bg-white shadow-2xl md:inset-y-[30px] md:right-[30px] md:w-[calc(100vw-60px)] md:max-w-[950px] md:rounded-2xl"
    style="display: none"
  >
    <!-- Drawer Header -->
    <div
      class="flex shrink-0 items-center justify-between border-b border-gray-300 px-6 py-3"
    >
      <h2 class="text-gray-primary text-xl font-bold">Quick View</h2>
      <button
        @click="open = false"
        class="bg-gray-tertiary/8 text-gray-primary flex size-9 items-center justify-center rounded-full transition-all duration-200 hover:bg-gray-200 hover:text-gray-800"
        aria-label="Close Quick View"
      >
        <svg
          xmlns="http://www.w3.org/2000/svg"
          width="20"
          height="20"
          viewBox="0 0 20 20"
          fill="none"
        >
          <path
            d="M15.8307 4.16602L4.16406 15.8327M4.16406 4.16602L15.8307 15.8327"
            stroke="#212529"
            stroke-width="1.5"
            stroke-linecap="round"
            stroke-linejoin="round"
          />
        </svg>
      </button>
    </div>

    <!-- Drawer Body -->
    <div class="flex flex-1 flex-col overflow-hidden p-4 lg:flex-row lg:p-6">
      <!-- Left: Image Gallery -->
      <div
        class="custom-scrollbar flex shrink-0 overflow-x-auto border-b border-gray-300 pb-4 lg:w-5/12 lg:flex-col lg:overflow-x-hidden lg:overflow-y-auto lg:border-r lg:border-b-0 lg:pb-0"
      >
        <div class="flex shrink-0 gap-4 lg:block lg:space-y-4 lg:pr-4">
          <img
            src="./images/quick-view/product-1.jpg"
            class="aspect-square w-[80vw] shrink-0 rounded-xl sm:w-96 lg:w-full lg:shrink"
            alt=""
          />
          <img
            src="./images/quick-view/product-2.jpg"
            class="aspect-square w-[80vw] shrink-0 rounded-xl sm:w-96 lg:w-full lg:shrink"
            alt=""
          />
          <img
            src="./images/quick-view/product-3.jpg"
            class="aspect-square w-[80vw] shrink-0 rounded-xl sm:w-96 lg:w-full lg:shrink"
            alt=""
          />
        </div>
      </div>

      <!-- Right: Product Details (scrollable) -->
      <div
        class="custom-scrollbar flex flex-1 flex-col gap-5 overflow-y-auto pt-6 lg:w-7/12 lg:pt-0 lg:pl-6"
      >
        <!-- product details content goes here -->
        <div class="divide-y divide-dashed divide-gray-300">
          <!-- Top -->
          <div class="flex pb-4 sm:pb-6">
            <div class="flex-1 space-y-4">
              <div class="relative inline-block">
                <svg
                  xmlns="http://www.w3.org/2000/svg"
                  width="53"
                  height="22"
                  viewBox="0 0 53 22"
                  fill="none"
                >
                  <path
                    d="M53 0L51.6016 1.86426L53 3.54199L51.6016 5.59277L53 7.27148L51.6016 9.13574L53 11L51.6016 12.8643L53 14.7285L51.6016 16.5928L53 18.458L51.6016 20.1357L53 22H0V0H53Z"
                    fill="#CB0233"
                  />
                </svg>
                <span
                  class="absolute inset-0 z-10 flex items-center justify-center text-sm font-medium text-white uppercase"
                >
                  Sales
                </span>
              </div>
              <h3
                class="text-gray-primary relative line-clamp-1 flex-1 text-2xl leading-9 font-bold"
              >
                Zesty Lemons – Fresh, Tangy & Full
              </h3>
              <!-- Rating -->
              <div class="flex flex-wrap items-center gap-6">
                <div class="flex items-center gap-px">
                  <svg
                    xmlns="http://www.w3.org/2000/svg"
                    width="18"
                    height="18"
                    viewBox="0 0 18 18"
                    fill="none"
                  >
                    <path
                      d="M13.1701 15.7502C13.0501 15.7506 12.9318 15.7223 12.8251 15.6677L9.00009 13.6652L5.17509 15.6677C4.92169 15.8009 4.61453 15.7783 4.38341 15.6093C4.15228 15.4403 4.03751 15.1545 4.08759 14.8727L4.83759 10.6502L1.74759 7.65015C1.55113 7.4541 1.479 7.16559 1.56009 6.90015C1.64877 6.62822 1.8844 6.4304 2.16759 6.39015L6.44259 5.76765L8.32509 1.92015C8.4504 1.66141 8.71259 1.49707 9.00009 1.49707C9.28758 1.49707 9.54977 1.66141 9.67509 1.92015L11.5801 5.76015L15.8551 6.38265C16.1383 6.4229 16.3739 6.62072 16.4626 6.89265C16.5437 7.15809 16.4715 7.4466 16.2751 7.64265L13.1851 10.6427L13.9351 14.8652C13.9898 15.1523 13.8727 15.445 13.6351 15.6152C13.4993 15.7103 13.3357 15.7578 13.1701 15.7502Z"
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
                      d="M13.1701 15.7502C13.0501 15.7506 12.9318 15.7223 12.8251 15.6677L9.00009 13.6652L5.17509 15.6677C4.92169 15.8009 4.61453 15.7783 4.38341 15.6093C4.15228 15.4403 4.03751 15.1545 4.08759 14.8727L4.83759 10.6502L1.74759 7.65015C1.55113 7.4541 1.479 7.16559 1.56009 6.90015C1.64877 6.62822 1.8844 6.4304 2.16759 6.39015L6.44259 5.76765L8.32509 1.92015C8.4504 1.66141 8.71259 1.49707 9.00009 1.49707C9.28758 1.49707 9.54977 1.66141 9.67509 1.92015L11.5801 5.76015L15.8551 6.38265C16.1383 6.4229 16.3739 6.62072 16.4626 6.89265C16.5437 7.15809 16.4715 7.4466 16.2751 7.64265L13.1851 10.6427L13.9351 14.8652C13.9898 15.1523 13.8727 15.445 13.6351 15.6152C13.4993 15.7103 13.3357 15.7578 13.1701 15.7502Z"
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
                      d="M13.1701 15.7502C13.0501 15.7506 12.9318 15.7223 12.8251 15.6677L9.00009 13.6652L5.17509 15.6677C4.92169 15.8009 4.61453 15.7783 4.38341 15.6093C4.15228 15.4403 4.03751 15.1545 4.08759 14.8727L4.83759 10.6502L1.74759 7.65015C1.55113 7.4541 1.479 7.16559 1.56009 6.90015C1.64877 6.62822 1.8844 6.4304 2.16759 6.39015L6.44259 5.76765L8.32509 1.92015C8.4504 1.66141 8.71259 1.49707 9.00009 1.49707C9.28758 1.49707 9.54977 1.66141 9.67509 1.92015L11.5801 5.76015L15.8551 6.38265C16.1383 6.4229 16.3739 6.62072 16.4626 6.89265C16.5437 7.15809 16.4715 7.4466 16.2751 7.64265L13.1851 10.6427L13.9351 14.8652C13.9898 15.1523 13.8727 15.445 13.6351 15.6152C13.4993 15.7103 13.3357 15.7578 13.1701 15.7502Z"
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
                      d="M13.1701 15.7502C13.0501 15.7506 12.9318 15.7223 12.8251 15.6677L9.00009 13.6652L5.17509 15.6677C4.92169 15.8009 4.61453 15.7783 4.38341 15.6093C4.15228 15.4403 4.03751 15.1545 4.08759 14.8727L4.83759 10.6502L1.74759 7.65015C1.55113 7.4541 1.479 7.16559 1.56009 6.90015C1.64877 6.62822 1.8844 6.4304 2.16759 6.39015L6.44259 5.76765L8.32509 1.92015C8.4504 1.66141 8.71259 1.49707 9.00009 1.49707C9.28758 1.49707 9.54977 1.66141 9.67509 1.92015L11.5801 5.76015L15.8551 6.38265C16.1383 6.4229 16.3739 6.62072 16.4626 6.89265C16.5437 7.15809 16.4715 7.4466 16.2751 7.64265L13.1851 10.6427L13.9351 14.8652C13.9898 15.1523 13.8727 15.445 13.6351 15.6152C13.4993 15.7103 13.3357 15.7578 13.1701 15.7502Z"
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
                  <span class="text-gray-secondary ml-1 inline-block text-base">
                    (11.78kreviews)
                  </span>
                </div>
              </div>
              <div class="flex items-center">
                <h1 class="text-gray-primary pr-3 text-2xl font-bold">
                  $62.97
                </h1>
                <span class="bg-gray-tertiary/24 h-6 w-px"></span>
                <div class="flex items-center gap-3 pl-3">
                  <span class="text-gray-tertiary text-2xl font-normal"
                    >$62.97</span
                  >
                  <div class="relative inline-block">
                    <svg
                      xmlns="http://www.w3.org/2000/svg"
                      width="67"
                      height="22"
                      viewBox="0 0 67 22"
                      fill="none"
                    >
                      <path
                        d="M67 0L65.2314 1.86426L67 3.54199L65.2314 5.59277L67 7.27148L65.2314 9.13574L67 11L65.2314 12.8643L67 14.7285L65.2314 16.5928L67 18.458L65.2314 20.1357L67 22H0V0H67Z"
                        fill="#FFC107"
                      />
                    </svg>
                    <span
                      class="absolute inset-0 z-10 flex items-center justify-center text-sm font-medium text-black uppercase"
                    >
                      15% Off
                    </span>
                  </div>
                </div>
              </div>
            </div>
            <div class="mt-9">
              <button
                class="bg-gray-tertiary/8 hover:bg-primary-main hover:text-success-light flex size-12 items-center justify-center rounded-full transition-all duration-300"
              >
                <svg
                  xmlns="http://www.w3.org/2000/svg"
                  width="24"
                  height="24"
                  viewBox="0 0 24 24"
                  fill="none"
                >
                  <path
                    d="M19.4626 3.99415C16.7809 2.34923 14.4404 3.01211 13.0344 4.06801C12.4578 4.50096 12.1696 4.71743 12 4.71743C11.8304 4.71743 11.5422 4.50096 10.9656 4.06801C9.55962 3.01211 7.21909 2.34923 4.53744 3.99415C1.01807 6.15294 0.221721 13.2749 8.33953 19.2834C9.88572 20.4278 10.6588 21 12 21C13.3412 21 14.1143 20.4278 15.6605 19.2834C23.7783 13.2749 22.9819 6.15294 19.4626 3.99415Z"
                    stroke="currentColor"
                    stroke-width="1.5"
                    stroke-linecap="round"
                  />
                </svg>
              </button>
            </div>
          </div>
          <!-- Middle -->
          <div class="space-y-4 py-4 sm:space-y-6 sm:py-6">
            <!-- Color -->
            <div x-data="{ selectedColor: 'Green' }">
              <p class="text-gray-primary mb-4 text-base font-medium">
                Color:
                <span x-text="selectedColor" class="font-normal"></span>
              </p>

              <div class="flex gap-2">
                <!-- Green -->
                <button
                  @click="selectedColor = 'Green'"
                  :class="selectedColor === 'Green'
        ? 'border-primary-main'
        : 'border-gray-tertiary/32'"
                  class="relative inline-flex size-10 shrink-0 items-center justify-center overflow-hidden rounded-full border transition-all"
                >
                  <img
                    src="./images/product-details-1/color-img-1.webp"
                    alt="Green"
                  />
                </button>

                <!-- Blue -->
                <button
                  @click="selectedColor = 'Blue'"
                  :class="selectedColor === 'Blue'
        ? 'border-secondary-main'
        : 'border-gray-tertiary/32'"
                  class="relative inline-flex size-10 shrink-0 items-center justify-center overflow-hidden rounded-full border transition-all"
                >
                  <img
                    src="./images/product-details-1/color-img-2.webp"
                    alt="Blue"
                  />
                </button>

                <!-- Red -->
                <button
                  @click="selectedColor = 'Yellow'"
                  :class="selectedColor === 'Yellow'
        ? 'border-warning-dark'
        : 'border-gray-tertiary/32'"
                  class="relative inline-flex size-10 shrink-0 items-center justify-center overflow-hidden rounded-full border transition-all"
                >
                  <img
                    src="./images/product-details-1/color-img-3.webp"
                    alt="Yellow"
                  />
                </button>

                <!-- error -->
                <button
                  @click="selectedColor = 'Red'"
                  :class="selectedColor === 'Red'
        ? 'border-error-dark'
        : 'border-gray-tertiary/32'"
                  class="relative inline-flex size-10 shrink-0 items-center justify-center overflow-hidden rounded-full border transition-all"
                >
                  <img
                    src="./images/product-details-1/color-img-4.webp"
                    alt="Red"
                  />
                </button>
              </div>
            </div>
            <!-- Size -->
            <div x-data="{ selectedSize: 'XL' }">
              <div class="mb-4 flex items-center justify-between">
                <p class="text-gray-primary text-base font-medium">
                  Size:
                  <span class="ml-2 font-normal" x-text="selectedSize"></span>
                </p>
                <button
                  @click="$dispatch('open-size-guide')"
                  class="hover:text-gray-primary text-gray-secondary text-sm underline"
                >
                  See Size Chart
                </button>
              </div>

              <div class="flex flex-wrap gap-3">
                <button
                  @click="selectedSize = 'S'"
                  :class="selectedSize === 'S'
        ? 'bg-primary-main text-success-light border-primary-main'
        : 'border-gray-tertiary/32 text-gray-primary'"
                  class="hover:bg-primary-main hover:text-success-light hover:border-primary-main flex h-10 min-w-18 items-center justify-center rounded-lg border px-4 py-1.5 text-sm leading-6 font-medium uppercase transition-all duration-200"
                >
                  S
                </button>

                <button
                  @click="selectedSize = 'M'"
                  :class="selectedSize === 'M'
        ? 'bg-primary-main text-success-light border-primary-main'
        : 'border-gray-tertiary/32 text-gray-primary'"
                  class="hover:bg-primary-main hover:text-success-light hover:border-primary-main flex h-10 min-w-18 items-center justify-center rounded-lg border px-4 py-1.5 text-sm leading-6 font-medium uppercase transition-all duration-200"
                >
                  M
                </button>

                <button
                  @click="selectedSize = 'L'"
                  :class="selectedSize === 'L'
        ? 'bg-primary-main text-success-light border-primary-main'
        : 'border-gray-tertiary/32 text-gray-primary'"
                  class="hover:bg-primary-main hover:text-success-light hover:border-primary-main flex h-10 min-w-18 items-center justify-center rounded-lg border px-4 py-1.5 text-sm leading-6 font-medium uppercase transition-all duration-200"
                >
                  L
                </button>

                <!-- XL  -->
                <button
                  @click="selectedSize = 'XL'"
                  :class="selectedSize === 'XL'
        ? 'bg-primary-main text-success-light border-primary-main'
        : 'border-gray-tertiary/32 text-gray-primary'"
                  class="hover:bg-primary-main hover:text-success-light hover:border-primary-main flex h-10 min-w-18 items-center justify-center rounded-lg border px-4 py-1.5 text-sm leading-6 font-medium uppercase transition-all duration-200"
                >
                  XL
                </button>

                <!-- XXL -->
                <button
                  @click="selectedSize = 'XXL'"
                  :class="selectedSize === 'XXL'
        ? 'bg-primary-main text-success-light border-primary-main'
        : 'border-gray-tertiary/32 text-gray-primary'"
                  class="hover:bg-primary-main hover:text-success-light hover:border-primary-main flex h-10 min-w-18 items-center justify-center rounded-lg border px-4 py-1.5 text-sm leading-6 font-medium uppercase transition-all duration-200"
                >
                  XXL
                </button>

                <!-- XXXL -->
                <button
                  @click="selectedSize = 'XXXL'"
                  :class="selectedSize === 'XXXL'
        ? 'bg-primary-main text-success-light border-primary-main'
        : 'border-gray-tertiary/32 text-gray-primary'"
                  class="hover:bg-primary-main hover:text-success-light hover:border-primary-main flex h-10 min-w-18 items-center justify-center rounded-lg border px-4 py-1.5 text-sm leading-6 font-medium uppercase transition-all duration-200"
                >
                  XXXL
                </button>
              </div>
            </div>
            <!-- Quantity -->
            <div>
              <p class="text-gray-primary mb-4 font-medium">Quantity</p>
              <div class="flex flex-wrap gap-4">
                <div
                  data-quantity
                  data-quantity-min="1"
                  class="border-gray-tertiary/32 flex h-12 w-32 shrink-0 items-center justify-between gap-4 rounded-lg border px-4 py-3"
                >
                  <button
                    data-quantity-btn="decrease"
                    class="size-6 cursor-pointer"
                  >
                    <svg
                      xmlns="http://www.w3.org/2000/svg"
                      width="15"
                      height="2"
                      viewBox="0 0 15 2"
                      fill="none"
                    >
                      <path
                        d="M14.0833 0.75L0.75 0.75"
                        stroke="#637381"
                        stroke-width="1.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                      />
                    </svg>
                  </button>
                  <span
                    data-quantity-value
                    class="text-gray-primary text-base font-medium"
                  >
                    1
                  </span>
                  <button data-quantity-btn="increase" class="size-6">
                    <svg
                      xmlns="http://www.w3.org/2000/svg"
                      width="20"
                      height="20"
                      viewBox="0 0 20 20"
                      fill="none"
                    >
                      <path
                        d="M10 3.33301V16.6663"
                        stroke="#212529"
                        stroke-width="1.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                      />
                      <path
                        d="M3.33398 10H16.6673"
                        stroke="#212529"
                        stroke-width="1.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                      />
                    </svg>
                  </button>
                </div>
                <button
                  class="shadow-warning bg-warning-dark flex h-12 shrink-0 items-center justify-center rounded-lg px-5 py-3 text-base leading-6 font-medium text-gray-800 sm:flex-1"
                >
                  Buy Now
                </button>
                <button
                  class="text-success-light hover:bg-primary-main-dark bg-primary-main flex h-12 shrink-0 items-center justify-center gap-2 rounded-lg px-5 py-3 text-base leading-6 font-medium transition-all duration-200 sm:flex-1"
                >
                  <svg
                    xmlns="http://www.w3.org/2000/svg"
                    width="24"
                    height="24"
                    viewBox="0 0 24 24"
                    fill="none"
                  >
                    <path
                      d="M8 16L16.7201 15.2733C19.4486 15.046 20.0611 14.45 20.3635 11.7289L21 6"
                      stroke="#AAF27F"
                      stroke-width="1.5"
                      stroke-linecap="round"
                    />
                    <path
                      d="M6 6H6.5M22 6H19.5"
                      stroke="#AAF27F"
                      stroke-width="1.5"
                      stroke-linecap="round"
                    />
                    <path
                      d="M9.5 6L16.5 6M13 9.5L13 2.5"
                      stroke="#AAF27F"
                      stroke-width="1.5"
                      stroke-linecap="round"
                    />
                    <circle
                      cx="6"
                      cy="20"
                      r="2"
                      stroke="#AAF27F"
                      stroke-width="1.5"
                    />
                    <circle
                      cx="17"
                      cy="20"
                      r="2"
                      stroke="#AAF27F"
                      stroke-width="1.5"
                    />
                    <path
                      d="M8 20L15 20"
                      stroke="#AAF27F"
                      stroke-width="1.5"
                      stroke-linecap="round"
                    />
                    <path
                      d="M2 2L2.966 2C3.91068 2 4.73414 2.62459 4.96326 3.51493L7.93852 15.0765C8.08887 15.6608 7.9602 16.2797 7.58824 16.7616L6.63213 18"
                      stroke="#AAF27F"
                      stroke-width="1.5"
                      stroke-linecap="round"
                    />
                  </svg>
                  Add to Cart
                </button>
              </div>
            </div>
          </div>
          <!-- Bottom -->
          <div class="space-y-4 py-4 sm:space-y-6 sm:py-6">
            <ul class="space-y-4">
              <li class="flex gap-4">
                <span
                  class="text-gray-primary flex min-w-40 justify-between text-base font-medium"
                  >Free Shipping <span>:</span></span
                >
                <span class="text-gray-secondary text-base font-normal">
                  Estimated Delivery Time 5-7 Days
                </span>
              </li>
              <li class="flex gap-4">
                <span
                  class="text-gray-primary flex min-w-40 justify-between text-base font-medium"
                  >SKU <span>:</span></span
                >
                <span class="text-gray-secondary text-base font-normal">
                  456
                </span>
              </li>
              <li class="flex gap-4">
                <span
                  class="text-gray-primary flex min-w-40 justify-between text-base font-medium"
                  >Categories <span>:</span></span
                >
                <span class="text-gray-secondary text-base font-normal">
                  Clothing, Laptop
                </span>
              </li>
            </ul>
          </div>
          <!-- Accordion -->
          <div class="pt-6" x-data="{ activeAccordion: 1 }">
            <div
              class="border-gray-tertiary/24 overflow-hidden rounded-2xl border"
            >
              <!-- Header -->
              <button
                @click="activeAccordion = activeAccordion === 1 ? null : 1"
                class="flex w-full items-center justify-between bg-gray-200 px-6 py-4"
              >
                <h4 class="text-gray-primary text-lg font-bold">
                  Descriptions
                </h4>

                <svg
                  xmlns="http://www.w3.org/2000/svg"
                  width="24"
                  height="24"
                  viewBox="0 0 24 24"
                  fill="none"
                  class="transition-transform duration-300"
                  :class="{ 'rotate-180': activeAccordion === 1 }"
                >
                  <path
                    d="M18 9.00005C18 9.00005 13.5811 15 12 15C10.4188 15 6 9 6 9"
                    stroke="currentColor"
                    stroke-width="1.5"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                  />
                </svg>
              </button>

              <!-- Content -->
              <div
                x-show="activeAccordion === 1"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 max-h-0"
                x-transition:enter-end="opacity-100 max-h-screen"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 max-h-screen"
                x-transition:leave-end="opacity-0 max-h-0"
                class="overflow-hidden px-6 py-4"
              >
                <p
                  class="text-gray-secondary mb-6 text-base leading-6 font-normal"
                >
                  To begin, carefully unpack the product and ensure all
                  necessary components are included. Place the product on a
                  clean, flat surface before use. If the device requires power,
                  insert the batteries or connect it to a power source as
                  indicated in the manual. Press the power button to activate
                  the product, and refer to the control panel or app interface
                  to adjust the settings according to your preference. Use the
                  product as recommended, following all safety guidelines
                  provided. After use, turn off the device and disconnect it
                  from the power source. Clean and store the product in a cool,
                  dry place to maintain its condition for future use.
                </p>
                <p
                  class="text-gray-secondary mb-6 text-base leading-6 font-normal"
                >
                  To begin, carefully unpack the product and ensure all
                  necessary components are included. Place the product on a
                  clean, flat surface before use. If the device requires power,
                  insert the batteries or connect it to a power source as
                  indicated in the manual. Press the power button to activate
                  the product, and refer to the control panel or app interface
                  to adjust the settings according to your preference. Use the
                  product as recommended, following all safety guidelines
                  provided. After use, turn off the device and disconnect it
                  from the power source. Clean and store the product in a cool,
                  dry place to maintain its condition for future use.
                </p>
                <ul class="mb-6 space-y-6">
                  <li class="flex items-center gap-4 text-base">
                    <svg
                      xmlns="http://www.w3.org/2000/svg"
                      width="24"
                      height="24"
                      viewBox="0 0 24 24"
                      fill="none"
                    >
                      <path
                        d="M22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22C17.5228 22 22 17.5228 22 12Z"
                        stroke="#04535C"
                        stroke-width="1.5"
                      />
                      <path
                        d="M8 12.75C8 12.75 9.6 13.6625 10.4 15C10.4 15 12.8 9.75 16 8"
                        stroke="#04535C"
                        stroke-width="1.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                      />
                    </svg>
                    Real-time shipping rates, tracking, and deliver
                  </li>
                  <li class="flex items-center gap-4 text-base">
                    <svg
                      xmlns="http://www.w3.org/2000/svg"
                      width="24"
                      height="24"
                      viewBox="0 0 24 24"
                      fill="none"
                    >
                      <path
                        d="M22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22C17.5228 22 22 17.5228 22 12Z"
                        stroke="#04535C"
                        stroke-width="1.5"
                      />
                      <path
                        d="M8 12.75C8 12.75 9.6 13.6625 10.4 15C10.4 15 12.8 9.75 16 8"
                        stroke="#04535C"
                        stroke-width="1.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                      />
                    </svg>
                    Real-time stock tracking and alerts for low inventory
                  </li>
                  <li class="flex items-center gap-4 text-base">
                    <svg
                      xmlns="http://www.w3.org/2000/svg"
                      width="24"
                      height="24"
                      viewBox="0 0 24 24"
                      fill="none"
                    >
                      <path
                        d="M22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22C17.5228 22 22 17.5228 22 12Z"
                        stroke="#04535C"
                        stroke-width="1.5"
                      />
                      <path
                        d="M8 12.75C8 12.75 9.6 13.6625 10.4 15C10.4 15 12.8 9.75 16 8"
                        stroke="#04535C"
                        stroke-width="1.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                      />
                    </svg>
                    Support for multiple payment options like credit cards
                  </li>
                  <li class="flex items-center gap-4 text-base">
                    <svg
                      xmlns="http://www.w3.org/2000/svg"
                      width="24"
                      height="24"
                      viewBox="0 0 24 24"
                      fill="none"
                    >
                      <path
                        d="M22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22C17.5228 22 22 17.5228 22 12Z"
                        stroke="#04535C"
                        stroke-width="1.5"
                      />
                      <path
                        d="M8 12.75C8 12.75 9.6 13.6625 10.4 15C10.4 15 12.8 9.75 16 8"
                        stroke="#04535C"
                        stroke-width="1.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                      />
                    </svg>
                    Real-time shipping rates, tracking, and delivery
                  </li>
                  <li class="flex items-center gap-4 text-base">
                    <svg
                      xmlns="http://www.w3.org/2000/svg"
                      width="24"
                      height="24"
                      viewBox="0 0 24 24"
                      fill="none"
                    >
                      <path
                        d="M22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22C17.5228 22 22 17.5228 22 12Z"
                        stroke="#04535C"
                        stroke-width="1.5"
                      />
                      <path
                        d="M8 12.75C8 12.75 9.6 13.6625 10.4 15C10.4 15 12.8 9.75 16 8"
                        stroke="#04535C"
                        stroke-width="1.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                      />
                    </svg>
                    Real-time stock tracking and alerts for low inventory
                  </li>
                  <li class="flex items-center gap-4 text-base">
                    <svg
                      xmlns="http://www.w3.org/2000/svg"
                      width="24"
                      height="24"
                      viewBox="0 0 24 24"
                      fill="none"
                    >
                      <path
                        d="M22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22C17.5228 22 22 17.5228 22 12Z"
                        stroke="#04535C"
                        stroke-width="1.5"
                      />
                      <path
                        d="M8 12.75C8 12.75 9.6 13.6625 10.4 15C10.4 15 12.8 9.75 16 8"
                        stroke="#04535C"
                        stroke-width="1.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                      />
                    </svg>
                    Support for multiple payment options like credit
                  </li>
                </ul>
                <img
                  src="./images/quick-view/product-2.jpg"
                  class="w-full rounded-lg"
                  alt=""
                />
                <h3 class="text-gray-primary mb-6 text-2xl font-bold">
                  🛒 eCommerce Platform Features
                </h3>
                <p
                  class="text-gray-secondary mb-6 text-base leading-6 font-normal"
                >
                  Launch, manage, and grow your online store with our all-in-one
                  eCommerce solution. Whether you're a small business or a
                  growing brand, our platform is designed to simplify the
                  selling process and enhance your customers’ shopping
                  experience. From product listings to secure payments and
                  seamless shipping, everything you need is built right in.
                </p>
                <ul class="mb-6 space-y-6">
                  <li class="flex items-center gap-4 text-base">
                    <svg
                      xmlns="http://www.w3.org/2000/svg"
                      width="24"
                      height="24"
                      viewBox="0 0 24 24"
                      fill="none"
                    >
                      <path
                        d="M22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22C17.5228 22 22 17.5228 22 12Z"
                        stroke="#04535C"
                        stroke-width="1.5"
                      />
                      <path
                        d="M8 12.75C8 12.75 9.6 13.6625 10.4 15C10.4 15 12.8 9.75 16 8"
                        stroke="#04535C"
                        stroke-width="1.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                      />
                    </svg>
                    Real-time shipping rates, tracking, and deliver
                  </li>
                  <li class="flex items-center gap-4 text-base">
                    <svg
                      xmlns="http://www.w3.org/2000/svg"
                      width="24"
                      height="24"
                      viewBox="0 0 24 24"
                      fill="none"
                    >
                      <path
                        d="M22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22C17.5228 22 22 17.5228 22 12Z"
                        stroke="#04535C"
                        stroke-width="1.5"
                      />
                      <path
                        d="M8 12.75C8 12.75 9.6 13.6625 10.4 15C10.4 15 12.8 9.75 16 8"
                        stroke="#04535C"
                        stroke-width="1.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                      />
                    </svg>
                    Real-time stock tracking and alerts for low inventory
                  </li>
                  <li class="flex items-center gap-4 text-base">
                    <svg
                      xmlns="http://www.w3.org/2000/svg"
                      width="24"
                      height="24"
                      viewBox="0 0 24 24"
                      fill="none"
                    >
                      <path
                        d="M22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22C17.5228 22 22 17.5228 22 12Z"
                        stroke="#04535C"
                        stroke-width="1.5"
                      />
                      <path
                        d="M8 12.75C8 12.75 9.6 13.6625 10.4 15C10.4 15 12.8 9.75 16 8"
                        stroke="#04535C"
                        stroke-width="1.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                      />
                    </svg>
                    Support for multiple payment options like credit cards
                  </li>
                  <li class="flex items-center gap-4 text-base">
                    <svg
                      xmlns="http://www.w3.org/2000/svg"
                      width="24"
                      height="24"
                      viewBox="0 0 24 24"
                      fill="none"
                    >
                      <path
                        d="M22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22C17.5228 22 22 17.5228 22 12Z"
                        stroke="#04535C"
                        stroke-width="1.5"
                      />
                      <path
                        d="M8 12.75C8 12.75 9.6 13.6625 10.4 15C10.4 15 12.8 9.75 16 8"
                        stroke="#04535C"
                        stroke-width="1.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                      />
                    </svg>
                    Real-time shipping rates, tracking, and delivery
                  </li>
                  <li class="flex items-center gap-4 text-base">
                    <svg
                      xmlns="http://www.w3.org/2000/svg"
                      width="24"
                      height="24"
                      viewBox="0 0 24 24"
                      fill="none"
                    >
                      <path
                        d="M22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22C17.5228 22 22 17.5228 22 12Z"
                        stroke="#04535C"
                        stroke-width="1.5"
                      />
                      <path
                        d="M8 12.75C8 12.75 9.6 13.6625 10.4 15C10.4 15 12.8 9.75 16 8"
                        stroke="#04535C"
                        stroke-width="1.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                      />
                    </svg>
                    Real-time stock tracking and alerts for low inventory
                  </li>
                  <li class="flex items-center gap-4 text-base">
                    <svg
                      xmlns="http://www.w3.org/2000/svg"
                      width="24"
                      height="24"
                      viewBox="0 0 24 24"
                      fill="none"
                    >
                      <path
                        d="M22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22C17.5228 22 22 17.5228 22 12Z"
                        stroke="#04535C"
                        stroke-width="1.5"
                      />
                      <path
                        d="M8 12.75C8 12.75 9.6 13.6625 10.4 15C10.4 15 12.8 9.75 16 8"
                        stroke="#04535C"
                        stroke-width="1.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                      />
                    </svg>
                    Support for multiple payment options like credit
                  </li>
                </ul>
                <h3 class="text-gray-primary mb-6 text-2xl font-bold">
                  Easy to Customization
                </h3>
                <p
                  class="text-gray-secondary mb-6 text-base leading-6 font-normal"
                >
                  Launch, manage, and grow your online store with our all-in-one
                  eCommerce solution. Whether you're a small business or a
                  growing brand, our platform is designed to simplify the
                  selling process and enhance your customers’ shopping
                  experience. From product listings to secure payments and
                  seamless shipping, everything you need is built right in.
                </p>
                <ul class="mb-6 space-y-6">
                  <li class="flex items-center gap-4 text-base">
                    <svg
                      xmlns="http://www.w3.org/2000/svg"
                      width="24"
                      height="24"
                      viewBox="0 0 24 24"
                      fill="none"
                    >
                      <path
                        d="M22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22C17.5228 22 22 17.5228 22 12Z"
                        stroke="#04535C"
                        stroke-width="1.5"
                      />
                      <path
                        d="M8 12.75C8 12.75 9.6 13.6625 10.4 15C10.4 15 12.8 9.75 16 8"
                        stroke="#04535C"
                        stroke-width="1.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                      />
                    </svg>
                    Real-time shipping rates, tracking, and deliver
                  </li>
                  <li class="flex items-center gap-4 text-base">
                    <svg
                      xmlns="http://www.w3.org/2000/svg"
                      width="24"
                      height="24"
                      viewBox="0 0 24 24"
                      fill="none"
                    >
                      <path
                        d="M22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22C17.5228 22 22 17.5228 22 12Z"
                        stroke="#04535C"
                        stroke-width="1.5"
                      />
                      <path
                        d="M8 12.75C8 12.75 9.6 13.6625 10.4 15C10.4 15 12.8 9.75 16 8"
                        stroke="#04535C"
                        stroke-width="1.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                      />
                    </svg>
                    Real-time stock tracking and alerts for low inventory
                  </li>
                  <li class="flex items-center gap-4 text-base">
                    <svg
                      xmlns="http://www.w3.org/2000/svg"
                      width="24"
                      height="24"
                      viewBox="0 0 24 24"
                      fill="none"
                    >
                      <path
                        d="M22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22C17.5228 22 22 17.5228 22 12Z"
                        stroke="#04535C"
                        stroke-width="1.5"
                      />
                      <path
                        d="M8 12.75C8 12.75 9.6 13.6625 10.4 15C10.4 15 12.8 9.75 16 8"
                        stroke="#04535C"
                        stroke-width="1.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                      />
                    </svg>
                    Support for multiple payment options like credit cards
                  </li>
                  <li class="flex items-center gap-4 text-base">
                    <svg
                      xmlns="http://www.w3.org/2000/svg"
                      width="24"
                      height="24"
                      viewBox="0 0 24 24"
                      fill="none"
                    >
                      <path
                        d="M22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22C17.5228 22 22 17.5228 22 12Z"
                        stroke="#04535C"
                        stroke-width="1.5"
                      />
                      <path
                        d="M8 12.75C8 12.75 9.6 13.6625 10.4 15C10.4 15 12.8 9.75 16 8"
                        stroke="#04535C"
                        stroke-width="1.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                      />
                    </svg>
                    Real-time shipping rates, tracking, and delivery
                  </li>
                  <li class="flex items-center gap-4 text-base">
                    <svg
                      xmlns="http://www.w3.org/2000/svg"
                      width="24"
                      height="24"
                      viewBox="0 0 24 24"
                      fill="none"
                    >
                      <path
                        d="M22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22C17.5228 22 22 17.5228 22 12Z"
                        stroke="#04535C"
                        stroke-width="1.5"
                      />
                      <path
                        d="M8 12.75C8 12.75 9.6 13.6625 10.4 15C10.4 15 12.8 9.75 16 8"
                        stroke="#04535C"
                        stroke-width="1.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                      />
                    </svg>
                    Real-time stock tracking and alerts for low inventory
                  </li>
                  <li class="flex items-center gap-4 text-base">
                    <svg
                      xmlns="http://www.w3.org/2000/svg"
                      width="24"
                      height="24"
                      viewBox="0 0 24 24"
                      fill="none"
                    >
                      <path
                        d="M22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22C17.5228 22 22 17.5228 22 12Z"
                        stroke="#04535C"
                        stroke-width="1.5"
                      />
                      <path
                        d="M8 12.75C8 12.75 9.6 13.6625 10.4 15C10.4 15 12.8 9.75 16 8"
                        stroke="#04535C"
                        stroke-width="1.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                      />
                    </svg>
                    Support for multiple payment options like credit
                  </li>
                </ul>
                <img
                  src="./images/quick-view/product-3.jpg"
                  class="w-full rounded-lg"
                  alt=""
                />
                <div class="mt-6 mb-6 grid grid-cols-1 gap-6 sm:grid-cols-2">
                  <div class="rounded-xl border border-gray-300 p-6">
                    <div
                      class="bg-gray-tertiary/8 mb-3 flex size-14 items-center justify-center rounded-full"
                    >
                      <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="32"
                        height="32"
                        viewBox="0 0 32 32"
                        fill="none"
                      >
                        <path
                          d="M2.66406 12.0007L2.66406 17.334C2.66406 20.4767 2.66406 22.048 3.64037 23.0243C4.28953 23.6735 5.20176 23.891 6.66406 23.9639L11.9974 24.0007H19.9974L25.3307 23.9639C26.793 23.891 27.7053 23.6735 28.3544 23.0243C29.3307 22.048 29.3307 20.4767 29.3307 17.334V14.6673L23.0641 14.6673C22.0714 14.6673 21.575 14.6673 21.1733 14.5368C20.3615 14.273 19.725 13.6365 19.4612 12.8247C19.3307 12.423 19.3307 11.9267 19.3307 10.934C19.3307 9.44496 19.3307 8.70045 19.135 8.09792C18.7393 6.88016 17.7845 5.92543 16.5668 5.52976C15.9643 5.33398 15.2198 5.33398 13.7307 5.33398L9.33073 5.33398C6.18803 5.33398 4.61668 5.33398 3.64037 6.3103C2.66406 7.28661 2.66406 8.85795 2.66406 12.0007Z"
                          fill="#DFE3E8"
                        />
                        <circle
                          cx="22.6667"
                          cy="24.0007"
                          r="2.66667"
                          fill="white"
                        />
                        <circle
                          cx="22.6667"
                          cy="24.0007"
                          r="2.66667"
                          stroke="#212529"
                          stroke-width="1.5"
                        />
                        <circle
                          cx="9.33073"
                          cy="24.0007"
                          r="2.66667"
                          fill="white"
                        />
                        <circle
                          cx="9.33073"
                          cy="24.0007"
                          r="2.66667"
                          stroke="#212529"
                          stroke-width="1.5"
                        />
                        <path
                          d="M29.3303 14.6667L23.0637 14.6667C22.071 14.6667 21.5746 14.6667 21.1729 14.5362C20.3611 14.2724 19.7246 13.6359 19.4608 12.824C19.3303 12.4224 19.3303 11.926 19.3303 10.9333C19.3303 9.44431 19.3303 8.6998 19.1345 8.09727C19.124 8.06465 19.113 8.03223 19.1016 8H19.3303H21.7586C23.6991 8 24.6693 8 25.4589 8.47161C26.2485 8.94323 26.7085 9.79748 27.6284 11.506L29.3303 14.6667Z"
                          fill="white"
                        />
                        <path
                          d="M6.66406 23.9639C5.20176 23.891 4.28953 23.6735 3.64037 23.0243C2.66406 22.048 2.66406 20.4767 2.66406 17.334L2.66406 12.0007C2.66406 8.85795 2.66406 7.28661 3.64037 6.3103C4.61668 5.33398 6.18803 5.33398 9.33073 5.33398L13.7307 5.33398C15.2198 5.33398 15.9643 5.33398 16.5668 5.52976C17.7845 5.92543 18.7393 6.88016 19.135 8.09792C19.3307 8.70045 19.3307 9.44496 19.3307 10.934C19.3307 11.9267 19.3307 12.423 19.4612 12.8247C19.725 13.6365 20.3615 14.273 21.1733 14.5368C21.575 14.6673 22.0714 14.6673 23.0641 14.6673L29.3307 14.6673V17.334C29.3307 20.4767 29.3307 22.048 28.3544 23.0243C27.7053 23.6735 26.793 23.891 25.3307 23.9639M11.9974 24.0006H19.9974"
                          stroke="#212529"
                          stroke-width="1.5"
                          stroke-linecap="round"
                          stroke-linejoin="round"
                        />
                        <path
                          d="M19.3281 8H21.7564C23.6969 8 24.6671 8 25.4567 8.47161C26.2463 8.94323 26.7063 9.79748 27.6262 11.506L29.3281 14.6667"
                          stroke="#212529"
                          stroke-width="1.5"
                          stroke-linecap="round"
                          stroke-linejoin="round"
                        />
                        <path
                          d="M13.3281 12V14.6667"
                          stroke="#212529"
                          stroke-width="1.5"
                          stroke-linecap="round"
                        />
                        <path
                          d="M8 12L8 14.6667"
                          stroke="#212529"
                          stroke-width="1.5"
                          stroke-linecap="round"
                        />
                      </svg>
                    </div>
                    <h4 class="text-gray-primary mb-1 text-base font-bold">
                      Free Shipping
                    </h4>
                    <p class="text-gray-secondary text-base">
                      Enjoy the Convenience of Free Shipping on Every Order
                    </p>
                  </div>
                  <div class="rounded-xl border border-gray-300 p-6">
                    <div
                      class="bg-gray-tertiary/8 mb-3 flex size-14 items-center justify-center rounded-full"
                    >
                      <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="32"
                        height="32"
                        viewBox="0 0 32 32"
                        fill="none"
                      >
                        <path
                          d="M22.6719 14.4059C22.6719 13.9451 22.6719 13.7147 22.7413 13.5093C22.9429 12.9126 23.4743 12.681 24.0067 12.4385C24.6052 12.1659 24.9045 12.0296 25.201 12.0056C25.5376 11.9784 25.8748 12.0509 26.1625 12.2124C26.544 12.4265 26.81 12.8332 27.0824 13.164C28.3402 14.6918 28.9691 15.4557 29.1993 16.2981C29.385 16.9779 29.385 17.6888 29.1993 18.3686C28.8636 19.5972 27.8032 20.6271 27.0183 21.5805C26.6168 22.0682 26.416 22.312 26.1625 22.4543C25.8748 22.6158 25.5376 22.6883 25.201 22.6611C24.9045 22.6371 24.6052 22.5008 24.0067 22.2282C23.4743 21.9857 22.9429 21.7541 22.7413 21.1574C22.6719 20.952 22.6719 20.7216 22.6719 20.2607V14.4059Z"
                          fill="#DFE3E8"
                        />
                        <path
                          d="M9.33594 14.4062C9.33594 13.8258 9.31964 13.3043 8.85049 12.8963C8.67984 12.7479 8.45361 12.6448 8.00115 12.4387C7.40261 12.1661 7.10335 12.0298 6.80682 12.0058C5.91716 11.9339 5.4385 12.5411 4.92544 13.1642C3.6676 14.692 3.03869 15.4559 2.80856 16.2983C2.62284 16.9781 2.62284 17.689 2.80856 18.3688C3.14421 19.5975 4.20463 20.6274 4.98955 21.5807C5.48432 22.1817 5.95696 22.73 6.80682 22.6613C7.10335 22.6373 7.40261 22.501 8.00115 22.2284C8.45361 22.0223 8.67984 21.9192 8.85049 21.7708C9.31964 21.3628 9.33594 20.8413 9.33594 20.261V14.4062Z"
                          fill="#DFE3E8"
                        />
                        <path
                          d="M22.6719 14.4059C22.6719 13.9451 22.6719 13.7147 22.7413 13.5093C22.9429 12.9126 23.4743 12.681 24.0067 12.4385C24.6052 12.1659 24.9045 12.0296 25.201 12.0056C25.5376 11.9784 25.8748 12.0509 26.1625 12.2124C26.544 12.4265 26.81 12.8332 27.0824 13.164C28.3402 14.6918 28.9691 15.4557 29.1993 16.2981C29.385 16.9779 29.385 17.6888 29.1993 18.3686C28.8636 19.5972 27.8032 20.6271 27.0183 21.5805C26.6168 22.0682 26.416 22.312 26.1625 22.4543C25.8748 22.6158 25.5376 22.6883 25.201 22.6611C24.9045 22.6371 24.6052 22.5008 24.0067 22.2282C23.4743 21.9857 22.9429 21.7541 22.7413 21.1574C22.6719 20.952 22.6719 20.7216 22.6719 20.2607V14.4059Z"
                          stroke="#212529"
                          stroke-width="1.5"
                        />
                        <path
                          d="M9.33594 14.4062C9.33594 13.8258 9.31964 13.3043 8.85049 12.8963C8.67984 12.7479 8.45361 12.6448 8.00115 12.4387C7.40261 12.1661 7.10335 12.0298 6.80682 12.0058C5.91716 11.9339 5.4385 12.5411 4.92544 13.1642C3.6676 14.692 3.03869 15.4559 2.80856 16.2983C2.62284 16.9781 2.62284 17.689 2.80856 18.3688C3.14421 19.5975 4.20463 20.6274 4.98955 21.5807C5.48432 22.1817 5.95696 22.73 6.80682 22.6613C7.10335 22.6373 7.40261 22.501 8.00115 22.2284C8.45361 22.0223 8.67984 21.9192 8.85049 21.7708C9.31964 21.3628 9.33594 20.8413 9.33594 20.261V14.4062Z"
                          stroke="#212529"
                          stroke-width="1.5"
                        />
                        <path
                          d="M6.67188 12C6.67188 7.58172 10.8506 4 16.0052 4C21.1599 4 25.3385 7.58172 25.3385 12"
                          stroke="#212529"
                          stroke-width="1.5"
                          stroke-linecap="square"
                          stroke-linejoin="round"
                        />
                        <path
                          d="M25.3359 22.666V23.7327C25.3359 26.0891 22.9481 27.9993 20.0026 27.9993H17.3359"
                          stroke="#212529"
                          stroke-width="1.5"
                          stroke-linecap="round"
                          stroke-linejoin="round"
                        />
                      </svg>
                    </div>
                    <h4 class="text-gray-primary mb-1 text-base font-bold">
                      24x7 Support
                    </h4>
                    <p class="text-gray-secondary text-base">
                      Enjoy the Convenience of Free Shipping on Every Order
                    </p>
                  </div>
                  <div class="rounded-xl border border-gray-300 p-6">
                    <div
                      class="bg-gray-tertiary/8 mb-3 flex size-14 items-center justify-center rounded-full"
                    >
                      <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="32"
                        height="32"
                        viewBox="0 0 32 32"
                        fill="none"
                      >
                        <path
                          d="M4 17.3871L4 10.666L28 10.666V17.3871C28 22.3898 28 24.8911 26.4379 26.4452C24.8758 27.9993 22.3617 27.9993 17.3333 27.9993H14.6667C9.63835 27.9993 7.12419 27.9993 5.5621 26.4452C4 24.8911 4 22.3898 4 17.3871Z"
                          fill="#D4D7E0"
                        />
                        <path
                          d="M26.9281 4L5.06673 4C4.06602 4 3.56566 4 3.21922 4.23634C3.04763 4.3534 2.90584 4.50812 2.80495 4.68836C2.60127 5.05227 2.65106 5.5439 2.75063 6.52716C2.91683 8.16832 2.99993 8.9889 3.43503 9.57558C3.65185 9.86793 3.92674 10.1136 4.24292 10.2975C4.87739 10.6667 5.71253 10.6667 7.38283 10.6667L24.612 10.6667C26.2823 10.6667 27.1174 10.6667 27.7519 10.2975C28.068 10.1136 28.3429 9.86793 28.5598 9.57558C28.9949 8.9889 29.078 8.16832 29.2442 6.52716C29.3437 5.5439 29.3935 5.05227 29.1898 4.68836C29.089 4.50812 28.9472 4.3534 28.7756 4.23634C28.4291 4 27.9288 4 26.9281 4Z"
                          fill="white"
                        />
                        <path
                          d="M26.9281 4L5.06673 4C4.06602 4 3.56566 4 3.21922 4.23634C3.04763 4.3534 2.90584 4.50812 2.80495 4.68836C2.60127 5.05227 2.65106 5.5439 2.75063 6.52716C2.91683 8.16832 2.99993 8.9889 3.43503 9.57558C3.65185 9.86793 3.92674 10.1136 4.24292 10.2975C4.87739 10.6667 5.71253 10.6667 7.38283 10.6667L24.612 10.6667C26.2823 10.6667 27.1174 10.6667 27.7519 10.2975C28.068 10.1136 28.3429 9.86793 28.5598 9.57558C28.9949 8.9889 29.078 8.16832 29.2442 6.52716C29.3437 5.5439 29.3935 5.05227 29.1898 4.68836C29.089 4.50812 28.9472 4.3534 28.7756 4.23634C28.4291 4 27.9288 4 26.9281 4Z"
                          stroke="#212529"
                          stroke-width="1.5"
                          stroke-linecap="round"
                          stroke-linejoin="round"
                        />
                        <path
                          d="M4.75 10.666C4.75 10.2518 4.41421 9.91602 4 9.91602C3.58579 9.91602 3.25 10.2518 3.25 10.666H4H4.75ZM27.25 17.3871C27.25 17.8013 27.5858 18.1371 28 18.1371C28.4142 18.1371 28.75 17.8013 28.75 17.3871H28H27.25ZM28.75 10.666C28.75 10.2518 28.4142 9.91602 28 9.91602C27.5858 9.91602 27.25 10.2518 27.25 10.666H28H28.75ZM5.5621 26.4452L6.09107 25.9135L6.09107 25.9135L5.5621 26.4452ZM20.7149 19.6259L21.2005 20.1975V20.1975L20.7149 19.6259ZM22.4264 19.2834C22.7674 19.0482 22.8531 18.5812 22.618 18.2402C22.3828 17.8992 21.9157 17.8134 21.5748 18.0486L22.0006 18.666L22.4264 19.2834ZM20.7149 23.0394L21.2005 22.4679V22.4679L20.7149 23.0394ZM21.5748 24.6167C21.9157 24.8519 22.3828 24.7661 22.618 24.4252C22.8531 24.0842 22.7674 23.6171 22.4264 23.3819L22.0006 23.9993L21.5748 24.6167ZM4 10.666H3.25L3.25 17.3871H4H4.75L4.75 10.666H4ZM28 17.3871H28.75V10.666H28H27.25V17.3871H28ZM4 17.3871H3.25C3.25 19.8671 3.24839 21.803 3.45202 23.3098C3.65861 24.8386 4.08882 26.0374 5.03313 26.9769L5.5621 26.4452L6.09107 25.9135C5.47328 25.2989 5.12244 24.47 4.93851 23.1089C4.75161 21.7259 4.75 19.9097 4.75 17.3871H4ZM14.6667 27.9993V27.2493C12.1314 27.2493 10.305 27.2478 8.91399 27.0617C7.54411 26.8785 6.70939 26.5287 6.09107 25.9135L5.5621 26.4452L5.03313 26.9769C5.9769 27.9159 7.18031 28.3432 8.71512 28.5485C10.2287 28.7509 12.1736 28.7493 14.6667 28.7493V27.9993ZM19.3339 21.3327L19.3339 22.0827L24.0006 22.0827V21.3327V20.5827L19.3339 20.5827V21.3327ZM27.3339 24.666H26.5839C26.5839 26.0928 25.4273 27.2493 24.0006 27.2493V27.9993V28.7493C26.2557 28.7493 28.0839 26.9212 28.0839 24.666H27.3339ZM24.0006 21.3327V22.0827C25.4273 22.0827 26.5839 23.2393 26.5839 24.666H27.3339H28.0839C28.0839 22.4109 26.2557 20.5827 24.0006 20.5827V21.3327ZM20.7149 19.6259L20.2293 19.0544C19.7869 19.4303 19.3906 19.7645 19.1155 20.0779C18.823 20.4112 18.5839 20.8122 18.5839 21.3327H19.3339H20.0839C20.0839 21.3198 20.075 21.2586 20.2428 21.0674C20.4281 20.8563 20.7223 20.6039 21.2005 20.1975L20.7149 19.6259ZM22.0006 18.666C21.5748 18.0486 21.5747 18.0486 21.5747 18.0486C21.5747 18.0487 21.5747 18.0487 21.5746 18.0487C21.5746 18.0487 21.5745 18.0488 21.5745 18.0488C21.5743 18.0489 21.5741 18.0491 21.5739 18.0492C21.5734 18.0496 21.5727 18.0501 21.5718 18.0507C21.57 18.0519 21.5674 18.0537 21.5641 18.056C21.5575 18.0605 21.548 18.0672 21.5358 18.0757C21.5113 18.0927 21.4762 18.1172 21.4327 18.1478C21.3458 18.2089 21.2251 18.2945 21.0895 18.3927C20.8234 18.5854 20.4819 18.8398 20.2293 19.0544L20.7149 19.6259L21.2005 20.1975C21.4059 20.023 21.7072 19.7974 21.9695 19.6075C22.0981 19.5143 22.2129 19.4329 22.2955 19.3748C22.3368 19.3458 22.3698 19.3227 22.3925 19.3069C22.4038 19.2991 22.4124 19.2931 22.4182 19.2891C22.4211 19.2871 22.4232 19.2856 22.4246 19.2847C22.4253 19.2842 22.4258 19.2838 22.4261 19.2836C22.4262 19.2835 22.4263 19.2835 22.4264 19.2834C22.4264 19.2834 22.4264 19.2834 22.4264 19.2834C22.4264 19.2834 22.4264 19.2834 22.4264 19.2834C22.4264 19.2834 22.4264 19.2834 22.0006 18.666ZM20.7149 23.0394L21.2005 22.4679C20.7223 22.0615 20.4281 21.8091 20.2428 21.598C20.075 21.4068 20.0839 21.3455 20.0839 21.3327H19.3339H18.5839C18.5839 21.8532 18.823 22.2542 19.1155 22.5875C19.3906 22.9009 19.7869 23.2351 20.2293 23.611L20.7149 23.0394ZM22.0006 23.9993C22.4264 23.3819 22.4264 23.382 22.4264 23.382C22.4264 23.382 22.4264 23.382 22.4264 23.382C22.4264 23.382 22.4264 23.382 22.4264 23.3819C22.4263 23.3819 22.4262 23.3818 22.4261 23.3817C22.4258 23.3815 22.4253 23.3812 22.4246 23.3807C22.4232 23.3798 22.4211 23.3783 22.4182 23.3763C22.4124 23.3723 22.4038 23.3663 22.3925 23.3584C22.3698 23.3427 22.3368 23.3196 22.2955 23.2906C22.2129 23.2325 22.0981 23.1511 21.9694 23.0579C21.7072 22.868 21.4059 22.6423 21.2005 22.4679L20.7149 23.0394L20.2293 23.611C20.4819 23.8256 20.8234 24.0799 21.0895 24.2727C21.2251 24.3709 21.3458 24.4565 21.4327 24.5176C21.4762 24.5482 21.5113 24.5727 21.5358 24.5897C21.548 24.5982 21.5575 24.6048 21.5641 24.6094C21.5674 24.6117 21.57 24.6135 21.5718 24.6147C21.5727 24.6153 21.5734 24.6158 21.5739 24.6161C21.5741 24.6163 21.5743 24.6164 21.5745 24.6165C21.5745 24.6166 21.5746 24.6166 21.5746 24.6167C21.5747 24.6167 21.5747 24.6167 21.5747 24.6167C21.5747 24.6167 21.5748 24.6167 22.0006 23.9993ZM14.6667 27.9993V28.7493H24.0006V27.9993V27.2493H14.6667V27.9993Z"
                          fill="#212529"
                        />
                        <path
                          d="M13.3281 14.666L18.6615 14.666"
                          stroke="#212529"
                          stroke-width="1.5"
                          stroke-linecap="round"
                        />
                      </svg>
                    </div>
                    <h4 class="text-gray-primary mb-1 text-base font-bold">
                      30 Days Return
                    </h4>
                    <p class="text-gray-secondary text-base">
                      Your Satisfaction is Our Priority: Return Any Product
                      Within 30 Days
                    </p>
                  </div>
                  <div class="rounded-xl border border-gray-300 p-6">
                    <div
                      class="bg-gray-tertiary/8 mb-3 flex size-14 items-center justify-center rounded-full"
                    >
                      <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="32"
                        height="32"
                        viewBox="0 0 32 32"
                        fill="none"
                      >
                        <path
                          d="M15.9974 29.3327C23.3612 29.3327 29.3307 23.3631 29.3307 15.9993C29.3307 11.1993 27.0673 8.07342 25.9356 7.11046C23.4942 4.38268 19.9463 2.66602 15.9974 2.66602C8.6336 2.66602 2.66406 8.63555 2.66406 15.9993C2.66406 23.3631 8.6336 29.3327 15.9974 29.3327Z"
                          fill="#D4D7E0"
                        />
                        <path
                          d="M16.6288 10.666C16.6288 10.2518 16.2931 9.91602 15.8788 9.91602C15.4646 9.91602 15.1288 10.2518 15.1288 10.666L15.8788 10.666L16.6288 10.666ZM15.1288 21.3327C15.1288 21.7469 15.4646 22.0827 15.8788 22.0827C16.2931 22.0827 16.6288 21.7469 16.6288 21.3327H15.8788H15.1288ZM17.4806 13.3671C17.71 13.712 18.1756 13.8056 18.5205 13.5762C18.8654 13.3468 18.959 12.8813 18.7296 12.5364L18.1051 12.9517L17.4806 13.3671ZM14.1938 18.7681C13.9042 18.4719 13.4294 18.4666 13.1332 18.7562C12.837 19.0457 12.8317 19.5206 13.1212 19.8168L13.6575 19.2924L14.1938 18.7681ZM15.8788 15.8459V15.0959C15.0128 15.0959 14.5764 14.9378 14.3654 14.7753C14.1986 14.6469 14.0781 14.4424 14.0781 14.0023H13.3281H12.5781C12.5781 14.7501 12.8055 15.4674 13.4503 15.9639C14.0509 16.4263 14.8898 16.5959 15.8788 16.5959V15.8459ZM13.3281 14.0023H14.0781C14.0781 13.3434 14.7594 12.6014 15.8788 12.6014V11.8514V11.1014C14.1808 11.1014 12.5781 12.2855 12.5781 14.0023H13.3281ZM18.6615 17.9968H17.9115C17.9115 18.5286 17.7131 18.8302 17.422 19.0301C17.0904 19.2577 16.565 19.3977 15.8788 19.3977V20.1477V20.8977C16.7295 20.8977 17.5954 20.7305 18.2709 20.2667C18.9869 19.7752 19.4115 19.0015 19.4115 17.9968L18.6615 17.9968ZM15.8788 15.8459V16.5959C16.7521 16.5959 17.2488 16.7462 17.5176 16.9466C17.7374 17.1105 17.9115 17.3889 17.9115 17.9968H18.6615L19.4115 17.9968C19.4115 17.0684 19.1217 16.2714 18.414 15.7439C17.7553 15.2529 16.8606 15.0959 15.8788 15.0959V15.8459ZM15.8788 11.8514L16.6288 11.8514L16.6288 10.666L15.8788 10.666L15.1288 10.666L15.1288 11.8514L15.8788 11.8514ZM15.8788 20.1477H15.1288V21.3327H15.8788H16.6288V20.1477H15.8788ZM15.8788 11.8514V12.6014C16.6126 12.6014 17.1981 12.9422 17.4806 13.3671L18.1051 12.9517L18.7296 12.5364C18.1388 11.6481 17.0576 11.1014 15.8788 11.1014V11.8514ZM15.8788 20.1477V19.3977C15.1471 19.3977 14.5433 19.1256 14.1938 18.7681L13.6575 19.2924L13.1212 19.8168C13.7876 20.4984 14.7958 20.8977 15.8788 20.8977V20.1477Z"
                          fill="#212529"
                        />
                        <path
                          d="M6.10079 11.4753L2.66146 11.2716C5.12679 4.93919 12.205 1.33248 19.106 3.1257C26.4562 5.03564 30.8221 12.3481 28.8575 19.4584C27.2326 25.3395 21.7858 29.2403 15.792 29.3327"
                          stroke="#212529"
                          stroke-width="1.5"
                          stroke-linecap="round"
                          stroke-linejoin="round"
                        />
                        <path
                          d="M15.9974 29.3327C8.66406 29.3327 2.66406 22.666 2.66406 14.666"
                          stroke="#212529"
                          stroke-width="1.5"
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-dasharray="0.5 3"
                        />
                      </svg>
                    </div>
                    <h4 class="text-gray-primary mb-1 text-base font-bold">
                      Secure Payment
                    </h4>
                    <p class="text-gray-secondary text-base">
                      Seamless Shopping Backed by Safe and Secure Payment
                      Options
                    </p>
                  </div>
                </div>
                <p
                  class="text-gray-secondary mb-6 text-base leading-6 font-normal"
                >
                  To begin, carefully unpack the product and ensure all
                  necessary components are included. Place the product on a
                  clean, flat surface before use. If the device requires power,
                  insert the batteries or connect it to a power source as
                  indicated in the manual. Press the power button to activate
                  the product, and refer to the control panel or app interface
                  to adjust the settings according to your preference. Use the
                  product as recommended, following all safety guidelines
                  provided. After use, turn off the device and disconnect it
                  from the power source. Clean and store the product in a cool,
                  dry place to maintain its condition for future use.
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
