<div
  x-data="{ showFixedCart: false }"
  @scroll.window="showFixedCart = (window.pageYOffset > 600)"
  class="shadow-light fixed bottom-0 left-0 z-50 hidden w-full border-t border-gray-300 bg-white py-8 transition-transform duration-300 xl:block"
  :class="showFixedCart ? 'translate-y-0' : 'translate-y-full'"
>
  <div class="custom-container">
    <div class="flex items-center justify-between gap-4">
      <div>
        <div
          class="flex w-full flex-col items-center gap-4 bg-white sm:flex-row"
        >
          <a
            class="flex w-full shrink-0 items-center justify-center overflow-hidden rounded-xl sm:size-29"
            href="product-details-6.html"
          >
            <img
              src="{{ asset('theme/images/full-width/1-col/product-1.webp') }}"
              alt=""
              class="h-full w-full rounded-xl transition-transform duration-300 hover:scale-110"
            />
          </a>
          <div class="space-y-3">
            <h4>
              <a
                class="text-gray-primary hover:text-primary-main line-clamp-2 text-base leading-6 font-medium"
                href="product-details-6.html"
                >Bohemian Linen Lounge Set
              </a>
            </h4>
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
            <div class="flex items-center gap-2">
              <span class="text-primary-main text-base font-medium"
                >$28.56</span
              >
              <span class="text-gray-tertiary text-base line-through"
                >$29.56</span
              >
            </div>
          </div>
        </div>
      </div>
      <div class="flex items-center">
        <!-- Size -->
        <div x-data="{ selectedSize: '250 ML' }" class="pr-8">
          <div class="mb-4">
            <p class="text-gray-primary text-base font-medium">
              Pack Size:
              <span class="ml-2 font-normal" x-text="selectedSize"></span>
            </p>
          </div>

          <div class="flex flex-wrap gap-3">
            <!-- 60 ML -->
            <button
              @click="selectedSize = '60 ML'"
              :class="selectedSize === '60 ML'
        ? 'bg-primary-main text-success-light border-primary-main'
        : 'border-gray-tertiary/32 text-gray-primary'"
              class="hover:bg-primary-main hover:text-success-light hover:border-primary-main flex h-10 min-w-22 items-center justify-center rounded-lg border px-4 py-1.5 text-sm leading-6 font-medium uppercase transition-all duration-200"
            >
              60 ML
            </button>

            <!-- 120 ML -->
            <button
              @click="selectedSize = '120 ML'"
              :class="selectedSize === '120 ML'
        ? 'bg-primary-main text-success-light border-primary-main'
        : 'border-gray-tertiary/32 text-gray-primary'"
              class="hover:bg-primary-main hover:text-success-light hover:border-primary-main flex h-10 min-w-22 items-center justify-center rounded-lg border px-4 py-1.5 text-sm leading-6 font-medium uppercase transition-all duration-200"
            >
              120 ML
            </button>

            <!-- 220 ML -->
            <button
              @click="selectedSize = '220 ML'"
              :class="selectedSize === '220 ML'
        ? 'bg-primary-main text-success-light border-primary-main'
        : 'border-gray-tertiary/32 text-gray-primary'"
              class="hover:bg-primary-main hover:text-success-light hover:border-primary-main flex h-10 min-w-22 items-center justify-center rounded-lg border px-4 py-1.5 text-sm leading-6 font-medium uppercase transition-all duration-200"
            >
              220 ML
            </button>

            <!-- 250 ML -->
            <button
              @click="selectedSize = '250 ML'"
              :class="selectedSize === '250 ML'
        ? 'bg-primary-main text-success-light border-primary-main'
        : 'border-gray-tertiary/32 text-gray-primary'"
              class="hover:bg-primary-main hover:text-success-light hover:border-primary-main flex h-10 min-w-22 items-center justify-center rounded-lg border px-4 py-1.5 text-sm leading-6 font-medium uppercase transition-all duration-200"
            >
              250 ML
            </button>

            <!-- 300 ML -->
            <button
              @click="selectedSize = '300 ML'"
              :class="selectedSize === '300 ML'
        ? 'bg-primary-main text-success-light border-primary-main'
        : 'border-gray-tertiary/32 text-gray-primary'"
              class="hover:bg-primary-main hover:text-success-light hover:border-primary-main flex h-10 min-w-22 items-center justify-center rounded-lg border px-4 py-1.5 text-sm leading-6 font-medium uppercase transition-all duration-200"
            >
              300 ML
            </button>

            <!-- 500 ML -->
            <button
              @click="selectedSize = '500 ML'"
              :class="selectedSize === '500 ML'
        ? 'bg-primary-main text-success-light border-primary-main'
        : 'border-gray-tertiary/32 text-gray-primary'"
              class="hover:bg-primary-main hover:text-success-light hover:border-primary-main flex h-10 min-w-22 items-center justify-center rounded-lg border px-4 py-1.5 text-sm leading-6 font-medium uppercase transition-all duration-200"
            >
              500 ML
            </button>
          </div>
        </div>

        <div class="border-gray-tertiary/24 space-y-5 border-l pl-8">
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
          <button
            class="shadow-error-dark hover:bg-error-light bg-error-dark flex h-12 w-full shrink-0 cursor-pointer items-center justify-center rounded-lg px-5 py-3 text-base leading-6 font-medium text-white transition-all duration-200 sm:flex-1"
          >
            Buy Now
          </button>
        </div>
      </div>
    </div>
  </div>
</div>
