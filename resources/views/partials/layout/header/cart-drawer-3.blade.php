<!-- Cart Modal 3 -->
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
    class="fixed inset-y-0 right-0 z-10 flex w-full max-w-[1100px] flex-col overflow-hidden bg-white shadow-2xl lg:flex-row"
    id="cart-drawer-panel-3"
    style="display: none"
    x-show="cartOpen"
    x-transition:enter="transition ease-in-out duration-300 transform"
    x-transition:enter-end="translate-x-0"
    x-transition:enter-start="translate-x-full"
    x-transition:leave="transition ease-in-out duration-300 transform"
    x-transition:leave-end="translate-x-full"
    x-transition:leave-start="translate-x-0"
  >
    <!-- Close Button -->
    <button
      @click="cartOpen = false"
      class="text-gray-secondary hover:text-gray-primary absolute top-5 right-5 z-20 flex size-8 items-center justify-center rounded-full bg-white transition-colors hover:bg-gray-100"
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
    <!-- Right Column: Shopping Card -->
    <div
      class="relative flex flex-1 flex-col overflow-hidden border-l border-gray-300"
    >
      <div class="border-gray-tertiary/24 shrink-0 border-b p-6 pb-4">
        <h2 class="text-gray-primary text-xl font-bold">Shopping Card</h2>
        <p class="text-gray-secondary text-base">1 items</p>
      </div>
      <div class="custom-scrollbar flex-1 space-y-4 overflow-y-auto p-6">
        <article
          class="flex flex-col gap-4 rounded-xl border border-gray-300 bg-white p-4 sm:flex-row"
        >
          <a
            class="relative flex w-full shrink-0 items-center justify-center rounded-xl sm:size-25"
            href="product-details-6.html"
          >
            <img
              alt=""
              class="h-full w-full rounded-xl transition-transform duration-300 hover:scale-110"
              src="./images/top-banner/1-col/product-1.webp"
            />
          </a>
          <div class="flex flex-1 flex-col justify-between">
            <div class="mb-2 space-y-2">
              <div class="flex items-center justify-between">
                <h4>
                  <a
                    class="text-gray-primary hover:text-primary-main line-clamp-1 text-base leading-6 font-medium"
                    href="product-details-6.html"
                    >Fresh Bask Basket Fruits
                  </a>
                </h4>
                <div class="flex items-center gap-2">
                  <button class="hover:text-primary-main text-gray-primary">
                    <svg
                      fill="none"
                      height="20"
                      viewbox="0 0 20 20"
                      width="20"
                      xmlns="http://www.w3.org/2000/svg"
                    >
                      <g clip-path="url(#clip0_38052_115022)">
                        <path
                          d="M11.7279 3.23918C12.3489 2.56637 12.6594 2.22997 12.9893 2.03374C13.7855 1.56027 14.7657 1.54554 15.5751 1.9949C15.9106 2.18114 16.2306 2.50807 16.8707 3.16194C17.5108 3.8158 17.8308 4.14274 18.0131 4.48541C18.453 5.31223 18.4386 6.31363 17.9751 7.12689C17.783 7.46393 17.4537 7.78111 16.7951 8.41548L8.95869 15.9632C7.71057 17.1654 7.0865 17.7664 6.30655 18.0711C5.5266 18.3757 4.66917 18.3533 2.95431 18.3085L2.72099 18.3024C2.19893 18.2887 1.9379 18.2819 1.78616 18.1097C1.63442 17.9375 1.65514 17.6716 1.69657 17.1398L1.71907 16.851C1.83568 15.3543 1.89398 14.6059 2.18626 13.9332C2.47854 13.2604 2.9827 12.7142 3.99103 11.6217L11.7279 3.23918Z"
                          stroke="currentColor"
                          stroke-linejoin="round"
                          stroke-width="1.5"
                        ></path>
                        <path
                          d="M10.833 3.33594L16.6663 9.16927"
                          stroke="currentColor"
                          stroke-linejoin="round"
                          stroke-width="1.5"
                        ></path>
                        <path
                          d="M11.667 18.3359L18.3337 18.3359"
                          stroke="currentColor"
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="1.5"
                        ></path>
                      </g>
                      <defs>
                        <clippath id="clip0_38052_115022">
                          <rect fill="white" height="20" width="20"></rect>
                        </clippath>
                      </defs>
                    </svg>
                  </button>
                  <button class="hover:text-error-dark text-gray-primary">
                    <svg
                      fill="none"
                      height="20"
                      viewbox="0 0 20 20"
                      width="20"
                      xmlns="http://www.w3.org/2000/svg"
                    >
                      <path
                        d="M16.25 4.58594L15.7336 12.9402C15.6016 15.0746 15.5356 16.1419 15.0006 16.9092C14.7361 17.2885 14.3955 17.6087 14.0006 17.8493C13.2018 18.3359 12.1325 18.3359 9.99395 18.3359C7.8526 18.3359 6.78192 18.3359 5.98254 17.8484C5.58733 17.6073 5.24666 17.2866 4.98224 16.9066C4.4474 16.1381 4.38288 15.0694 4.25384 12.9319L3.75 4.58594"
                        stroke="currentColor"
                        stroke-linecap="round"
                        stroke-width="1.5"
                      ></path>
                      <path
                        d="M2.5 4.58464H17.5M13.3798 4.58464L12.8109 3.41107C12.433 2.63152 12.244 2.24174 11.9181 1.99864C11.8458 1.94472 11.7692 1.89675 11.6892 1.85522C11.3283 1.66797 10.8951 1.66797 10.0288 1.66797C9.14069 1.66797 8.69665 1.66797 8.32974 1.86307C8.24842 1.90631 8.17082 1.95622 8.09774 2.01228C7.76803 2.26522 7.58386 2.66926 7.2155 3.47735L6.71077 4.58464"
                        stroke="currentColor"
                        stroke-linecap="round"
                        stroke-width="1.5"
                      ></path>
                    </svg>
                  </button>
                </div>
              </div>
              <span class="text-gray-secondary text-sm"
                >Color: Black, Size: 250 ML</span
              >
            </div>
            <div class="flex items-end justify-between">
              <div class="flex items-center gap-2">
                <span class="text-gray-primary text-base font-medium"
                  >$28.56</span
                >
                <span class="text-gray-tertiary text-base line-through"
                  >$29.56</span
                >
              </div>
              <div
                class="border-gray-tertiary/32 flex h-10 w-28 items-center justify-between gap-3 rounded-lg border bg-white px-3 py-2"
                x-data="{ qty: 1 }"
              >
                <button
                  :disabled="qty &lt;= 1"
                  @click="if (qty &gt; 1) qty--"
                  class="hover:text-primary-main text-gray-500 transition-colors disabled:pointer-events-none disabled:opacity-30"
                >
                  <svg
                    class="size-5"
                    fill="none"
                    height="18"
                    viewbox="0 0 20 20"
                    width="18"
                    xmlns="http://www.w3.org/2000/svg"
                  >
                    <path
                      d="M13.3335 10L6.66683 10"
                      stroke="currentColor"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="1.5"
                    ></path>
                    <path
                      d="M18.3332 9.9987C18.3332 5.39632 14.6022 1.66536 9.99984 1.66536C5.39746 1.66536 1.6665 5.39632 1.6665 9.9987C1.6665 14.6011 5.39746 18.332 9.99984 18.332C14.6022 18.332 18.3332 14.6011 18.3332 9.9987Z"
                      stroke="currentColor"
                      stroke-width="1.5"
                    ></path>
                  </svg>
                </button>
                <span
                  class="text-gray-primary text-base font-semibold"
                  x-text="qty"
                ></span>
                <button
                  @click="qty++"
                  class="hover:text-primary-main text-gray-500 transition-colors"
                >
                  <svg
                    class="size-5"
                    fill="none"
                    height="18"
                    viewbox="0 0 20 20"
                    width="18"
                    xmlns="http://www.w3.org/2000/svg"
                  >
                    <path
                      d="M9.99984 6.66797V13.3346M13.3332 10.0013L6.6665 10.0013"
                      stroke="currentColor"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="1.5"
                    ></path>
                    <path
                      d="M18.3332 9.9987C18.3332 5.39632 14.6022 1.66536 9.99984 1.66536C5.39746 1.66536 1.6665 5.39632 1.6665 9.9987C1.6665 14.6011 5.39746 18.332 9.99984 18.332C14.6022 18.332 18.3332 14.6011 18.3332 9.9987Z"
                      stroke="currentColor"
                      stroke-width="1.5"
                    ></path>
                  </svg>
                </button>
              </div>
            </div>
          </div>
        </article>
        <article
          class="flex flex-col gap-4 rounded-xl border border-gray-300 bg-white p-4 sm:flex-row"
        >
          <a
            class="relative flex w-full shrink-0 items-center justify-center rounded-xl sm:size-25"
            href="product-details-6.html"
          >
            <img
              alt=""
              class="h-full w-full rounded-xl transition-transform duration-300 hover:scale-110"
              src="./images/top-banner/1-col/product-2.webp"
            />
          </a>
          <div class="flex flex-1 flex-col justify-between">
            <div class="mb-2 space-y-2">
              <div class="flex items-center justify-between">
                <h4>
                  <a
                    class="text-gray-primary hover:text-primary-main line-clamp-1 text-base leading-6 font-medium"
                    href="product-details-6.html"
                    >Fresh Bask Basket Fruits
                  </a>
                </h4>
                <div class="flex items-center gap-2">
                  <button class="hover:text-primary-main text-gray-primary">
                    <svg
                      fill="none"
                      height="20"
                      viewbox="0 0 20 20"
                      width="20"
                      xmlns="http://www.w3.org/2000/svg"
                    >
                      <g clip-path="url(#clip0_38052_115022)">
                        <path
                          d="M11.7279 3.23918C12.3489 2.56637 12.6594 2.22997 12.9893 2.03374C13.7855 1.56027 14.7657 1.54554 15.5751 1.9949C15.9106 2.18114 16.2306 2.50807 16.8707 3.16194C17.5108 3.8158 17.8308 4.14274 18.0131 4.48541C18.453 5.31223 18.4386 6.31363 17.9751 7.12689C17.783 7.46393 17.4537 7.78111 16.7951 8.41548L8.95869 15.9632C7.71057 17.1654 7.0865 17.7664 6.30655 18.0711C5.5266 18.3757 4.66917 18.3533 2.95431 18.3085L2.72099 18.3024C2.19893 18.2887 1.9379 18.2819 1.78616 18.1097C1.63442 17.9375 1.65514 17.6716 1.69657 17.1398L1.71907 16.851C1.83568 15.3543 1.89398 14.6059 2.18626 13.9332C2.47854 13.2604 2.9827 12.7142 3.99103 11.6217L11.7279 3.23918Z"
                          stroke="currentColor"
                          stroke-linejoin="round"
                          stroke-width="1.5"
                        ></path>
                        <path
                          d="M10.833 3.33594L16.6663 9.16927"
                          stroke="currentColor"
                          stroke-linejoin="round"
                          stroke-width="1.5"
                        ></path>
                        <path
                          d="M11.667 18.3359L18.3337 18.3359"
                          stroke="currentColor"
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="1.5"
                        ></path>
                      </g>
                      <defs>
                        <clippath id="clip0_38052_115022">
                          <rect fill="white" height="20" width="20"></rect>
                        </clippath>
                      </defs>
                    </svg>
                  </button>
                  <button class="hover:text-error-dark text-gray-primary">
                    <svg
                      fill="none"
                      height="20"
                      viewbox="0 0 20 20"
                      width="20"
                      xmlns="http://www.w3.org/2000/svg"
                    >
                      <path
                        d="M16.25 4.58594L15.7336 12.9402C15.6016 15.0746 15.5356 16.1419 15.0006 16.9092C14.7361 17.2885 14.3955 17.6087 14.0006 17.8493C13.2018 18.3359 12.1325 18.3359 9.99395 18.3359C7.8526 18.3359 6.78192 18.3359 5.98254 17.8484C5.58733 17.6073 5.24666 17.2866 4.98224 16.9066C4.4474 16.1381 4.38288 15.0694 4.25384 12.9319L3.75 4.58594"
                        stroke="currentColor"
                        stroke-linecap="round"
                        stroke-width="1.5"
                      ></path>
                      <path
                        d="M2.5 4.58464H17.5M13.3798 4.58464L12.8109 3.41107C12.433 2.63152 12.244 2.24174 11.9181 1.99864C11.8458 1.94472 11.7692 1.89675 11.6892 1.85522C11.3283 1.66797 10.8951 1.66797 10.0288 1.66797C9.14069 1.66797 8.69665 1.66797 8.32974 1.86307C8.24842 1.90631 8.17082 1.95622 8.09774 2.01228C7.76803 2.26522 7.58386 2.66926 7.2155 3.47735L6.71077 4.58464"
                        stroke="currentColor"
                        stroke-linecap="round"
                        stroke-width="1.5"
                      ></path>
                    </svg>
                  </button>
                </div>
              </div>
              <span class="text-gray-secondary text-sm"
                >Color: Black, Size: 250 ML</span
              >
            </div>
            <div class="flex items-end justify-between">
              <div class="flex items-center gap-2">
                <span class="text-gray-primary text-base font-medium"
                  >$28.56</span
                >
                <span class="text-gray-tertiary text-base line-through"
                  >$29.56</span
                >
              </div>
              <div
                class="border-gray-tertiary/32 flex h-10 w-28 items-center justify-between gap-3 rounded-lg border bg-white px-3 py-2"
                x-data="{ qty: 1 }"
              >
                <button
                  :disabled="qty &lt;= 1"
                  @click="if (qty &gt; 1) qty--"
                  class="hover:text-primary-main text-gray-500 transition-colors disabled:pointer-events-none disabled:opacity-30"
                >
                  <svg
                    class="size-5"
                    fill="none"
                    height="18"
                    viewbox="0 0 20 20"
                    width="18"
                    xmlns="http://www.w3.org/2000/svg"
                  >
                    <path
                      d="M13.3335 10L6.66683 10"
                      stroke="currentColor"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="1.5"
                    ></path>
                    <path
                      d="M18.3332 9.9987C18.3332 5.39632 14.6022 1.66536 9.99984 1.66536C5.39746 1.66536 1.6665 5.39632 1.6665 9.9987C1.6665 14.6011 5.39746 18.332 9.99984 18.332C14.6022 18.332 18.3332 14.6011 18.3332 9.9987Z"
                      stroke="currentColor"
                      stroke-width="1.5"
                    ></path>
                  </svg>
                </button>
                <span
                  class="text-gray-primary text-base font-semibold"
                  x-text="qty"
                ></span>
                <button
                  @click="qty++"
                  class="hover:text-primary-main text-gray-500 transition-colors"
                >
                  <svg
                    class="size-5"
                    fill="none"
                    height="18"
                    viewbox="0 0 20 20"
                    width="18"
                    xmlns="http://www.w3.org/2000/svg"
                  >
                    <path
                      d="M9.99984 6.66797V13.3346M13.3332 10.0013L6.6665 10.0013"
                      stroke="currentColor"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="1.5"
                    ></path>
                    <path
                      d="M18.3332 9.9987C18.3332 5.39632 14.6022 1.66536 9.99984 1.66536C5.39746 1.66536 1.6665 5.39632 1.6665 9.9987C1.6665 14.6011 5.39746 18.332 9.99984 18.332C14.6022 18.332 18.3332 14.6011 18.3332 9.9987Z"
                      stroke="currentColor"
                      stroke-width="1.5"
                    ></path>
                  </svg>
                </button>
              </div>
            </div>
          </div>
        </article>
        <article
          class="flex flex-col gap-4 rounded-xl border border-gray-300 bg-white p-4 sm:flex-row"
        >
          <a
            class="relative flex w-full shrink-0 items-center justify-center rounded-xl sm:size-25"
            href="product-details-6.html"
          >
            <img
              alt=""
              class="h-full w-full rounded-xl transition-transform duration-300 hover:scale-110"
              src="./images/top-banner/1-col/product-3.webp"
            />
          </a>
          <div class="flex flex-1 flex-col justify-between">
            <div class="mb-2 space-y-2">
              <div class="flex items-center justify-between">
                <h4>
                  <a
                    class="text-gray-primary hover:text-primary-main line-clamp-1 text-base leading-6 font-medium"
                    href="product-details-6.html"
                    >Fresh Bask Basket Fruits
                  </a>
                </h4>
                <div class="flex items-center gap-2">
                  <button class="hover:text-primary-main text-gray-primary">
                    <svg
                      fill="none"
                      height="20"
                      viewbox="0 0 20 20"
                      width="20"
                      xmlns="http://www.w3.org/2000/svg"
                    >
                      <g clip-path="url(#clip0_38052_115022)">
                        <path
                          d="M11.7279 3.23918C12.3489 2.56637 12.6594 2.22997 12.9893 2.03374C13.7855 1.56027 14.7657 1.54554 15.5751 1.9949C15.9106 2.18114 16.2306 2.50807 16.8707 3.16194C17.5108 3.8158 17.8308 4.14274 18.0131 4.48541C18.453 5.31223 18.4386 6.31363 17.9751 7.12689C17.783 7.46393 17.4537 7.78111 16.7951 8.41548L8.95869 15.9632C7.71057 17.1654 7.0865 17.7664 6.30655 18.0711C5.5266 18.3757 4.66917 18.3533 2.95431 18.3085L2.72099 18.3024C2.19893 18.2887 1.9379 18.2819 1.78616 18.1097C1.63442 17.9375 1.65514 17.6716 1.69657 17.1398L1.71907 16.851C1.83568 15.3543 1.89398 14.6059 2.18626 13.9332C2.47854 13.2604 2.9827 12.7142 3.99103 11.6217L11.7279 3.23918Z"
                          stroke="currentColor"
                          stroke-linejoin="round"
                          stroke-width="1.5"
                        ></path>
                        <path
                          d="M10.833 3.33594L16.6663 9.16927"
                          stroke="currentColor"
                          stroke-linejoin="round"
                          stroke-width="1.5"
                        ></path>
                        <path
                          d="M11.667 18.3359L18.3337 18.3359"
                          stroke="currentColor"
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="1.5"
                        ></path>
                      </g>
                      <defs>
                        <clippath id="clip0_38052_115022">
                          <rect fill="white" height="20" width="20"></rect>
                        </clippath>
                      </defs>
                    </svg>
                  </button>
                  <button class="hover:text-error-dark text-gray-primary">
                    <svg
                      fill="none"
                      height="20"
                      viewbox="0 0 20 20"
                      width="20"
                      xmlns="http://www.w3.org/2000/svg"
                    >
                      <path
                        d="M16.25 4.58594L15.7336 12.9402C15.6016 15.0746 15.5356 16.1419 15.0006 16.9092C14.7361 17.2885 14.3955 17.6087 14.0006 17.8493C13.2018 18.3359 12.1325 18.3359 9.99395 18.3359C7.8526 18.3359 6.78192 18.3359 5.98254 17.8484C5.58733 17.6073 5.24666 17.2866 4.98224 16.9066C4.4474 16.1381 4.38288 15.0694 4.25384 12.9319L3.75 4.58594"
                        stroke="currentColor"
                        stroke-linecap="round"
                        stroke-width="1.5"
                      ></path>
                      <path
                        d="M2.5 4.58464H17.5M13.3798 4.58464L12.8109 3.41107C12.433 2.63152 12.244 2.24174 11.9181 1.99864C11.8458 1.94472 11.7692 1.89675 11.6892 1.85522C11.3283 1.66797 10.8951 1.66797 10.0288 1.66797C9.14069 1.66797 8.69665 1.66797 8.32974 1.86307C8.24842 1.90631 8.17082 1.95622 8.09774 2.01228C7.76803 2.26522 7.58386 2.66926 7.2155 3.47735L6.71077 4.58464"
                        stroke="currentColor"
                        stroke-linecap="round"
                        stroke-width="1.5"
                      ></path>
                    </svg>
                  </button>
                </div>
              </div>
              <span class="text-gray-secondary text-sm"
                >Color: Black, Size: 250 ML</span
              >
            </div>
            <div class="flex items-end justify-between">
              <div class="flex items-center gap-2">
                <span class="text-gray-primary text-base font-medium"
                  >$28.56</span
                >
                <span class="text-gray-tertiary text-base line-through"
                  >$29.56</span
                >
              </div>
              <div
                class="border-gray-tertiary/32 flex h-10 w-28 items-center justify-between gap-3 rounded-lg border bg-white px-3 py-2"
                x-data="{ qty: 1 }"
              >
                <button
                  :disabled="qty &lt;= 1"
                  @click="if (qty &gt; 1) qty--"
                  class="hover:text-primary-main text-gray-500 transition-colors disabled:pointer-events-none disabled:opacity-30"
                >
                  <svg
                    class="size-5"
                    fill="none"
                    height="18"
                    viewbox="0 0 20 20"
                    width="18"
                    xmlns="http://www.w3.org/2000/svg"
                  >
                    <path
                      d="M13.3335 10L6.66683 10"
                      stroke="currentColor"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="1.5"
                    ></path>
                    <path
                      d="M18.3332 9.9987C18.3332 5.39632 14.6022 1.66536 9.99984 1.66536C5.39746 1.66536 1.6665 5.39632 1.6665 9.9987C1.6665 14.6011 5.39746 18.332 9.99984 18.332C14.6022 18.332 18.3332 14.6011 18.3332 9.9987Z"
                      stroke="currentColor"
                      stroke-width="1.5"
                    ></path>
                  </svg>
                </button>
                <span
                  class="text-gray-primary text-base font-semibold"
                  x-text="qty"
                ></span>
                <button
                  @click="qty++"
                  class="hover:text-primary-main text-gray-500 transition-colors"
                >
                  <svg
                    class="size-5"
                    fill="none"
                    height="18"
                    viewbox="0 0 20 20"
                    width="18"
                    xmlns="http://www.w3.org/2000/svg"
                  >
                    <path
                      d="M9.99984 6.66797V13.3346M13.3332 10.0013L6.6665 10.0013"
                      stroke="currentColor"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="1.5"
                    ></path>
                    <path
                      d="M18.3332 9.9987C18.3332 5.39632 14.6022 1.66536 9.99984 1.66536C5.39746 1.66536 1.6665 5.39632 1.6665 9.9987C1.6665 14.6011 5.39746 18.332 9.99984 18.332C14.6022 18.332 18.3332 14.6011 18.3332 9.9987Z"
                      stroke="currentColor"
                      stroke-width="1.5"
                    ></path>
                  </svg>
                </button>
              </div>
            </div>
          </div>
        </article>
        <article
          class="flex flex-col gap-4 rounded-xl border border-gray-300 bg-white p-4 sm:flex-row"
        >
          <a
            class="relative flex w-full shrink-0 items-center justify-center rounded-xl sm:size-25"
            href="product-details-6.html"
          >
            <img
              alt=""
              class="h-full w-full rounded-xl transition-transform duration-300 hover:scale-110"
              src="./images/top-banner/1-col/product-4.webp"
            />
          </a>
          <div class="flex flex-1 flex-col justify-between">
            <div class="mb-2 space-y-2">
              <div class="flex items-center justify-between">
                <h4>
                  <a
                    class="text-gray-primary hover:text-primary-main line-clamp-1 text-base leading-6 font-medium"
                    href="product-details-6.html"
                    >Fresh Bask Basket Fruits
                  </a>
                </h4>
                <div class="flex items-center gap-2">
                  <button class="hover:text-primary-main text-gray-primary">
                    <svg
                      fill="none"
                      height="20"
                      viewbox="0 0 20 20"
                      width="20"
                      xmlns="http://www.w3.org/2000/svg"
                    >
                      <g clip-path="url(#clip0_38052_115022)">
                        <path
                          d="M11.7279 3.23918C12.3489 2.56637 12.6594 2.22997 12.9893 2.03374C13.7855 1.56027 14.7657 1.54554 15.5751 1.9949C15.9106 2.18114 16.2306 2.50807 16.8707 3.16194C17.5108 3.8158 17.8308 4.14274 18.0131 4.48541C18.453 5.31223 18.4386 6.31363 17.9751 7.12689C17.783 7.46393 17.4537 7.78111 16.7951 8.41548L8.95869 15.9632C7.71057 17.1654 7.0865 17.7664 6.30655 18.0711C5.5266 18.3757 4.66917 18.3533 2.95431 18.3085L2.72099 18.3024C2.19893 18.2887 1.9379 18.2819 1.78616 18.1097C1.63442 17.9375 1.65514 17.6716 1.69657 17.1398L1.71907 16.851C1.83568 15.3543 1.89398 14.6059 2.18626 13.9332C2.47854 13.2604 2.9827 12.7142 3.99103 11.6217L11.7279 3.23918Z"
                          stroke="currentColor"
                          stroke-linejoin="round"
                          stroke-width="1.5"
                        ></path>
                        <path
                          d="M10.833 3.33594L16.6663 9.16927"
                          stroke="currentColor"
                          stroke-linejoin="round"
                          stroke-width="1.5"
                        ></path>
                        <path
                          d="M11.667 18.3359L18.3337 18.3359"
                          stroke="currentColor"
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="1.5"
                        ></path>
                      </g>
                      <defs>
                        <clippath id="clip0_38052_115022">
                          <rect fill="white" height="20" width="20"></rect>
                        </clippath>
                      </defs>
                    </svg>
                  </button>
                  <button class="hover:text-error-dark text-gray-primary">
                    <svg
                      fill="none"
                      height="20"
                      viewbox="0 0 20 20"
                      width="20"
                      xmlns="http://www.w3.org/2000/svg"
                    >
                      <path
                        d="M16.25 4.58594L15.7336 12.9402C15.6016 15.0746 15.5356 16.1419 15.0006 16.9092C14.7361 17.2885 14.3955 17.6087 14.0006 17.8493C13.2018 18.3359 12.1325 18.3359 9.99395 18.3359C7.8526 18.3359 6.78192 18.3359 5.98254 17.8484C5.58733 17.6073 5.24666 17.2866 4.98224 16.9066C4.4474 16.1381 4.38288 15.0694 4.25384 12.9319L3.75 4.58594"
                        stroke="currentColor"
                        stroke-linecap="round"
                        stroke-width="1.5"
                      ></path>
                      <path
                        d="M2.5 4.58464H17.5M13.3798 4.58464L12.8109 3.41107C12.433 2.63152 12.244 2.24174 11.9181 1.99864C11.8458 1.94472 11.7692 1.89675 11.6892 1.85522C11.3283 1.66797 10.8951 1.66797 10.0288 1.66797C9.14069 1.66797 8.69665 1.66797 8.32974 1.86307C8.24842 1.90631 8.17082 1.95622 8.09774 2.01228C7.76803 2.26522 7.58386 2.66926 7.2155 3.47735L6.71077 4.58464"
                        stroke="currentColor"
                        stroke-linecap="round"
                        stroke-width="1.5"
                      ></path>
                    </svg>
                  </button>
                </div>
              </div>
              <span class="text-gray-secondary text-sm"
                >Color: Black, Size: 250 ML</span
              >
            </div>
            <div class="flex items-end justify-between">
              <div class="flex items-center gap-2">
                <span class="text-gray-primary text-base font-medium"
                  >$28.56</span
                >
                <span class="text-gray-tertiary text-base line-through"
                  >$29.56</span
                >
              </div>
              <div
                class="border-gray-tertiary/32 flex h-10 w-28 items-center justify-between gap-3 rounded-lg border bg-white px-3 py-2"
                x-data="{ qty: 1 }"
              >
                <button
                  :disabled="qty &lt;= 1"
                  @click="if (qty &gt; 1) qty--"
                  class="hover:text-primary-main text-gray-500 transition-colors disabled:pointer-events-none disabled:opacity-30"
                >
                  <svg
                    class="size-5"
                    fill="none"
                    height="18"
                    viewbox="0 0 20 20"
                    width="18"
                    xmlns="http://www.w3.org/2000/svg"
                  >
                    <path
                      d="M13.3335 10L6.66683 10"
                      stroke="currentColor"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="1.5"
                    ></path>
                    <path
                      d="M18.3332 9.9987C18.3332 5.39632 14.6022 1.66536 9.99984 1.66536C5.39746 1.66536 1.6665 5.39632 1.6665 9.9987C1.6665 14.6011 5.39746 18.332 9.99984 18.332C14.6022 18.332 18.3332 14.6011 18.3332 9.9987Z"
                      stroke="currentColor"
                      stroke-width="1.5"
                    ></path>
                  </svg>
                </button>
                <span
                  class="text-gray-primary text-base font-semibold"
                  x-text="qty"
                ></span>
                <button
                  @click="qty++"
                  class="hover:text-primary-main text-gray-500 transition-colors"
                >
                  <svg
                    class="size-5"
                    fill="none"
                    height="18"
                    viewbox="0 0 20 20"
                    width="18"
                    xmlns="http://www.w3.org/2000/svg"
                  >
                    <path
                      d="M9.99984 6.66797V13.3346M13.3332 10.0013L6.6665 10.0013"
                      stroke="currentColor"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="1.5"
                    ></path>
                    <path
                      d="M18.3332 9.9987C18.3332 5.39632 14.6022 1.66536 9.99984 1.66536C5.39746 1.66536 1.6665 5.39632 1.6665 9.9987C1.6665 14.6011 5.39746 18.332 9.99984 18.332C14.6022 18.332 18.3332 14.6011 18.3332 9.9987Z"
                      stroke="currentColor"
                      stroke-width="1.5"
                    ></path>
                  </svg>
                </button>
              </div>
            </div>
          </div>
        </article>
        <article
          class="flex flex-col gap-4 rounded-xl border border-gray-300 bg-white p-4 sm:flex-row"
        >
          <a
            class="relative flex w-full shrink-0 items-center justify-center rounded-xl sm:size-25"
            href="product-details-6.html"
          >
            <img
              alt=""
              class="h-full w-full rounded-xl transition-transform duration-300 hover:scale-110"
              src="./images/top-banner/1-col/product-5.webp"
            />
          </a>
          <div class="flex flex-1 flex-col justify-between">
            <div class="mb-2 space-y-2">
              <div class="flex items-center justify-between">
                <h4>
                  <a
                    class="text-gray-primary hover:text-primary-main line-clamp-1 text-base leading-6 font-medium"
                    href="product-details-6.html"
                    >Fresh Bask Basket Fruits
                  </a>
                </h4>
                <div class="flex items-center gap-2">
                  <button class="hover:text-primary-main text-gray-primary">
                    <svg
                      fill="none"
                      height="20"
                      viewbox="0 0 20 20"
                      width="20"
                      xmlns="http://www.w3.org/2000/svg"
                    >
                      <g clip-path="url(#clip0_38052_115022)">
                        <path
                          d="M11.7279 3.23918C12.3489 2.56637 12.6594 2.22997 12.9893 2.03374C13.7855 1.56027 14.7657 1.54554 15.5751 1.9949C15.9106 2.18114 16.2306 2.50807 16.8707 3.16194C17.5108 3.8158 17.8308 4.14274 18.0131 4.48541C18.453 5.31223 18.4386 6.31363 17.9751 7.12689C17.783 7.46393 17.4537 7.78111 16.7951 8.41548L8.95869 15.9632C7.71057 17.1654 7.0865 17.7664 6.30655 18.0711C5.5266 18.3757 4.66917 18.3533 2.95431 18.3085L2.72099 18.3024C2.19893 18.2887 1.9379 18.2819 1.78616 18.1097C1.63442 17.9375 1.65514 17.6716 1.69657 17.1398L1.71907 16.851C1.83568 15.3543 1.89398 14.6059 2.18626 13.9332C2.47854 13.2604 2.9827 12.7142 3.99103 11.6217L11.7279 3.23918Z"
                          stroke="currentColor"
                          stroke-linejoin="round"
                          stroke-width="1.5"
                        ></path>
                        <path
                          d="M10.833 3.33594L16.6663 9.16927"
                          stroke="currentColor"
                          stroke-linejoin="round"
                          stroke-width="1.5"
                        ></path>
                        <path
                          d="M11.667 18.3359L18.3337 18.3359"
                          stroke="currentColor"
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="1.5"
                        ></path>
                      </g>
                      <defs>
                        <clippath id="clip0_38052_115022">
                          <rect fill="white" height="20" width="20"></rect>
                        </clippath>
                      </defs>
                    </svg>
                  </button>
                  <button class="hover:text-error-dark text-gray-primary">
                    <svg
                      fill="none"
                      height="20"
                      viewbox="0 0 20 20"
                      width="20"
                      xmlns="http://www.w3.org/2000/svg"
                    >
                      <path
                        d="M16.25 4.58594L15.7336 12.9402C15.6016 15.0746 15.5356 16.1419 15.0006 16.9092C14.7361 17.2885 14.3955 17.6087 14.0006 17.8493C13.2018 18.3359 12.1325 18.3359 9.99395 18.3359C7.8526 18.3359 6.78192 18.3359 5.98254 17.8484C5.58733 17.6073 5.24666 17.2866 4.98224 16.9066C4.4474 16.1381 4.38288 15.0694 4.25384 12.9319L3.75 4.58594"
                        stroke="currentColor"
                        stroke-linecap="round"
                        stroke-width="1.5"
                      ></path>
                      <path
                        d="M2.5 4.58464H17.5M13.3798 4.58464L12.8109 3.41107C12.433 2.63152 12.244 2.24174 11.9181 1.99864C11.8458 1.94472 11.7692 1.89675 11.6892 1.85522C11.3283 1.66797 10.8951 1.66797 10.0288 1.66797C9.14069 1.66797 8.69665 1.66797 8.32974 1.86307C8.24842 1.90631 8.17082 1.95622 8.09774 2.01228C7.76803 2.26522 7.58386 2.66926 7.2155 3.47735L6.71077 4.58464"
                        stroke="currentColor"
                        stroke-linecap="round"
                        stroke-width="1.5"
                      ></path>
                    </svg>
                  </button>
                </div>
              </div>
              <span class="text-gray-secondary text-sm"
                >Color: Black, Size: 250 ML</span
              >
            </div>
            <div class="flex items-end justify-between">
              <div class="flex items-center gap-2">
                <span class="text-gray-primary text-base font-medium"
                  >$28.56</span
                >
                <span class="text-gray-tertiary text-base line-through"
                  >$29.56</span
                >
              </div>
              <div
                class="border-gray-tertiary/32 flex h-10 w-28 items-center justify-between gap-3 rounded-lg border bg-white px-3 py-2"
                x-data="{ qty: 1 }"
              >
                <button
                  :disabled="qty &lt;= 1"
                  @click="if (qty &gt; 1) qty--"
                  class="hover:text-primary-main text-gray-500 transition-colors disabled:pointer-events-none disabled:opacity-30"
                >
                  <svg
                    class="size-5"
                    fill="none"
                    height="18"
                    viewbox="0 0 20 20"
                    width="18"
                    xmlns="http://www.w3.org/2000/svg"
                  >
                    <path
                      d="M13.3335 10L6.66683 10"
                      stroke="currentColor"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="1.5"
                    ></path>
                    <path
                      d="M18.3332 9.9987C18.3332 5.39632 14.6022 1.66536 9.99984 1.66536C5.39746 1.66536 1.6665 5.39632 1.6665 9.9987C1.6665 14.6011 5.39746 18.332 9.99984 18.332C14.6022 18.332 18.3332 14.6011 18.3332 9.9987Z"
                      stroke="currentColor"
                      stroke-width="1.5"
                    ></path>
                  </svg>
                </button>
                <span
                  class="text-gray-primary text-base font-semibold"
                  x-text="qty"
                ></span>
                <button
                  @click="qty++"
                  class="hover:text-primary-main text-gray-500 transition-colors"
                >
                  <svg
                    class="size-5"
                    fill="none"
                    height="18"
                    viewbox="0 0 20 20"
                    width="18"
                    xmlns="http://www.w3.org/2000/svg"
                  >
                    <path
                      d="M9.99984 6.66797V13.3346M13.3332 10.0013L6.6665 10.0013"
                      stroke="currentColor"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="1.5"
                    ></path>
                    <path
                      d="M18.3332 9.9987C18.3332 5.39632 14.6022 1.66536 9.99984 1.66536C5.39746 1.66536 1.6665 5.39632 1.6665 9.9987C1.6665 14.6011 5.39746 18.332 9.99984 18.332C14.6022 18.332 18.3332 14.6011 18.3332 9.9987Z"
                      stroke="currentColor"
                      stroke-width="1.5"
                    ></path>
                  </svg>
                </button>
              </div>
            </div>
          </div>
        </article>
        <article
          class="flex flex-col gap-4 rounded-xl border border-gray-300 bg-white p-4 sm:flex-row"
        >
          <a
            class="relative flex w-full shrink-0 items-center justify-center rounded-xl sm:size-25"
            href="product-details-6.html"
          >
            <img
              alt=""
              class="h-full w-full rounded-xl transition-transform duration-300 hover:scale-110"
              src="./images/top-banner/1-col/product-6.webp"
            />
          </a>
          <div class="flex flex-1 flex-col justify-between">
            <div class="mb-2 space-y-2">
              <div class="flex items-center justify-between">
                <h4>
                  <a
                    class="text-gray-primary hover:text-primary-main line-clamp-1 text-base leading-6 font-medium"
                    href="product-details-6.html"
                    >Fresh Bask Basket Fruits
                  </a>
                </h4>
                <div class="flex items-center gap-2">
                  <button class="hover:text-primary-main text-gray-primary">
                    <svg
                      fill="none"
                      height="20"
                      viewbox="0 0 20 20"
                      width="20"
                      xmlns="http://www.w3.org/2000/svg"
                    >
                      <g clip-path="url(#clip0_38052_115022)">
                        <path
                          d="M11.7279 3.23918C12.3489 2.56637 12.6594 2.22997 12.9893 2.03374C13.7855 1.56027 14.7657 1.54554 15.5751 1.9949C15.9106 2.18114 16.2306 2.50807 16.8707 3.16194C17.5108 3.8158 17.8308 4.14274 18.0131 4.48541C18.453 5.31223 18.4386 6.31363 17.9751 7.12689C17.783 7.46393 17.4537 7.78111 16.7951 8.41548L8.95869 15.9632C7.71057 17.1654 7.0865 17.7664 6.30655 18.0711C5.5266 18.3757 4.66917 18.3533 2.95431 18.3085L2.72099 18.3024C2.19893 18.2887 1.9379 18.2819 1.78616 18.1097C1.63442 17.9375 1.65514 17.6716 1.69657 17.1398L1.71907 16.851C1.83568 15.3543 1.89398 14.6059 2.18626 13.9332C2.47854 13.2604 2.9827 12.7142 3.99103 11.6217L11.7279 3.23918Z"
                          stroke="currentColor"
                          stroke-linejoin="round"
                          stroke-width="1.5"
                        ></path>
                        <path
                          d="M10.833 3.33594L16.6663 9.16927"
                          stroke="currentColor"
                          stroke-linejoin="round"
                          stroke-width="1.5"
                        ></path>
                        <path
                          d="M11.667 18.3359L18.3337 18.3359"
                          stroke="currentColor"
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="1.5"
                        ></path>
                      </g>
                      <defs>
                        <clippath id="clip0_38052_115022">
                          <rect fill="white" height="20" width="20"></rect>
                        </clippath>
                      </defs>
                    </svg>
                  </button>
                  <button class="hover:text-error-dark text-gray-primary">
                    <svg
                      fill="none"
                      height="20"
                      viewbox="0 0 20 20"
                      width="20"
                      xmlns="http://www.w3.org/2000/svg"
                    >
                      <path
                        d="M16.25 4.58594L15.7336 12.9402C15.6016 15.0746 15.5356 16.1419 15.0006 16.9092C14.7361 17.2885 14.3955 17.6087 14.0006 17.8493C13.2018 18.3359 12.1325 18.3359 9.99395 18.3359C7.8526 18.3359 6.78192 18.3359 5.98254 17.8484C5.58733 17.6073 5.24666 17.2866 4.98224 16.9066C4.4474 16.1381 4.38288 15.0694 4.25384 12.9319L3.75 4.58594"
                        stroke="currentColor"
                        stroke-linecap="round"
                        stroke-width="1.5"
                      ></path>
                      <path
                        d="M2.5 4.58464H17.5M13.3798 4.58464L12.8109 3.41107C12.433 2.63152 12.244 2.24174 11.9181 1.99864C11.8458 1.94472 11.7692 1.89675 11.6892 1.85522C11.3283 1.66797 10.8951 1.66797 10.0288 1.66797C9.14069 1.66797 8.69665 1.66797 8.32974 1.86307C8.24842 1.90631 8.17082 1.95622 8.09774 2.01228C7.76803 2.26522 7.58386 2.66926 7.2155 3.47735L6.71077 4.58464"
                        stroke="currentColor"
                        stroke-linecap="round"
                        stroke-width="1.5"
                      ></path>
                    </svg>
                  </button>
                </div>
              </div>
              <span class="text-gray-secondary text-sm"
                >Color: Black, Size: 250 ML</span
              >
            </div>
            <div class="flex items-end justify-between">
              <div class="flex items-center gap-2">
                <span class="text-gray-primary text-base font-medium"
                  >$28.56</span
                >
                <span class="text-gray-tertiary text-base line-through"
                  >$29.56</span
                >
              </div>
              <div
                class="border-gray-tertiary/32 flex h-10 w-28 items-center justify-between gap-3 rounded-lg border bg-white px-3 py-2"
                x-data="{ qty: 1 }"
              >
                <button
                  :disabled="qty &lt;= 1"
                  @click="if (qty &gt; 1) qty--"
                  class="hover:text-primary-main text-gray-500 transition-colors disabled:pointer-events-none disabled:opacity-30"
                >
                  <svg
                    class="size-5"
                    fill="none"
                    height="18"
                    viewbox="0 0 20 20"
                    width="18"
                    xmlns="http://www.w3.org/2000/svg"
                  >
                    <path
                      d="M13.3335 10L6.66683 10"
                      stroke="currentColor"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="1.5"
                    ></path>
                    <path
                      d="M18.3332 9.9987C18.3332 5.39632 14.6022 1.66536 9.99984 1.66536C5.39746 1.66536 1.6665 5.39632 1.6665 9.9987C1.6665 14.6011 5.39746 18.332 9.99984 18.332C14.6022 18.332 18.3332 14.6011 18.3332 9.9987Z"
                      stroke="currentColor"
                      stroke-width="1.5"
                    ></path>
                  </svg>
                </button>
                <span
                  class="text-gray-primary text-base font-semibold"
                  x-text="qty"
                ></span>
                <button
                  @click="qty++"
                  class="hover:text-primary-main text-gray-500 transition-colors"
                >
                  <svg
                    class="size-5"
                    fill="none"
                    height="18"
                    viewbox="0 0 20 20"
                    width="18"
                    xmlns="http://www.w3.org/2000/svg"
                  >
                    <path
                      d="M9.99984 6.66797V13.3346M13.3332 10.0013L6.6665 10.0013"
                      stroke="currentColor"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="1.5"
                    ></path>
                    <path
                      d="M18.3332 9.9987C18.3332 5.39632 14.6022 1.66536 9.99984 1.66536C5.39746 1.66536 1.6665 5.39632 1.6665 9.9987C1.6665 14.6011 5.39746 18.332 9.99984 18.332C14.6022 18.332 18.3332 14.6011 18.3332 9.9987Z"
                      stroke="currentColor"
                      stroke-width="1.5"
                    ></path>
                  </svg>
                </button>
              </div>
            </div>
          </div>
        </article>
      </div>
      <!-- Right Column Footer -->
      <div class="shrink-0 border-t border-gray-300 bg-white p-6">
        <div class="mb-4 flex items-center justify-between">
          <span class="text-sl text-gray-primary font-bold">Sub Total</span>
          <span class="text-gray-primary text-xl font-bold">$24.00</span>
        </div>
        <div class="flex items-center gap-4">
          <a
            class="text-gray-primary border-gray-tertiary/32 rounded-lg border px-5 py-3 text-center text-base font-medium transition-colors hover:bg-gray-50 sm:flex-1"
            href="cart-single-vendor.html"
          >
            View Cart
          </a>
          <a
            class="bg-primary-main hover:bg-primary-main-dark text-success-light flex-1 rounded-lg px-5 py-3 text-center text-base font-medium transition-colors hover:text-white"
            href="checkout-1.html"
          >
            Proceed to checkout
          </a>
        </div>
      </div>
    </div>
  </div>
</div>
