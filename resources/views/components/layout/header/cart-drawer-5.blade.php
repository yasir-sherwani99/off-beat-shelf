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
    class="fixed inset-y-0 right-0 z-10 flex w-full max-w-[600px] flex-col overflow-hidden bg-white shadow-2xl lg:top-5 lg:right-5 lg:bottom-5 lg:flex-row lg:rounded-2xl"
    id="cart-drawer-panel-5"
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
        <div class="border-gray-tertiary/24 overflow-hidden rounded-xl border">
          <div class="border-gray-tertiary/24 border-b p-4">
            <div class="flex items-center gap-3">
              <!-- Vendor select-all checkbox -->
              <label
                class="mr-2 flex cursor-pointer items-center justify-between gap-2"
                x-data="{ checked: false }"
              >
                <div class="flex items-center gap-2">
                  <!-- Checkbox -->
                  <div class="relative flex size-5 items-center justify-center">
                    <input class="sr-only" type="checkbox" x-model="checked" />
                    <span
                      :class="checked
            ? 'border-2 border-primary-main bg-primary-main'
            : 'border-2 border-action-active bg-white'"
                      class="flex size-5 items-center justify-center rounded transition-all duration-200"
                    >
                      <svg
                        class="text-white"
                        fill="none"
                        height="12"
                        viewbox="0 0 12 12"
                        width="12"
                        x-show="checked"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M2 6L4.8 9L10 3"
                          stroke="currentColor"
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="1.8"
                        ></path>
                      </svg>
                    </span>
                  </div>
                </div>
              </label>
              <!-- Shop icon -->
              <svg
                fill="none"
                height="24"
                viewbox="0 0 24 24"
                width="24"
                xmlns="http://www.w3.org/2000/svg"
              >
                <path
                  d="M3 11L3 15.5C3 18.3284 3 19.7426 3.87868 20.6213C4.75736 21.5 6.17157 21.5 9 21.5H15C17.8284 21.5 19.2426 21.5 20.1213 20.6213C21 19.7426 21 18.3284 21 15.5V11"
                  stroke="#212529"
                  stroke-width="1.5"
                ></path>
                <path
                  d="M7.97071 9L8.6952 8.80605C8.59787 8.44245 8.2461 8.20732 7.87291 8.2564C7.49971 8.30549 7.22071 8.62359 7.22071 9H7.97071ZM2.11347 10.0405L2.8163 9.77865L2.8163 9.77865L2.11347 10.0405ZM21.8865 10.0405L21.1837 9.77865L21.1837 9.77866L21.8865 10.0405ZM16.0293 9H16.7793C16.7793 8.62359 16.5003 8.30549 16.1271 8.2564C15.7539 8.20732 15.4021 8.44245 15.3048 8.80605L16.0293 9ZM2.45767 8.0777L3.10768 8.45185L3.10768 8.45185L2.45767 8.0777ZM3.42134 6.40355L2.77133 6.02939H2.77133L3.42134 6.40355ZM21.5423 8.0777L20.8923 8.45185V8.45185L21.5423 8.0777ZM20.5787 6.40355L21.2287 6.02939V6.02939L20.5787 6.40355ZM21.9873 9.22893L21.2398 9.29116V9.29117L21.9873 9.22893ZM2.01274 9.22893L1.26533 9.16669V9.16669L2.01274 9.22893ZM7.97071 9H7.22071C7.22071 10.2375 6.20869 11.25 4.94875 11.25V12V12.75C7.02678 12.75 8.72071 11.0762 8.72071 9H7.97071ZM4.94875 12V11.25C3.96882 11.25 3.13568 10.6361 2.8163 9.77865L2.11347 10.0405L1.41065 10.3022C1.94354 11.7329 3.32767 12.75 4.94875 12.75V12ZM21.8865 10.0405L21.1837 9.77866C20.8643 10.6361 20.0312 11.25 19.0513 11.25V12V12.75C20.6723 12.75 22.0565 11.7329 22.5894 10.3022L21.8865 10.0405ZM19.0513 12V11.25C17.7913 11.25 16.7793 10.2375 16.7793 9H16.0293H15.2793C15.2793 11.0762 16.9732 12.75 19.0513 12.75V12ZM12 12V11.25C10.3913 11.25 9.06678 10.1941 8.6952 8.80605L7.97071 9L7.24623 9.19395C7.79833 11.2564 9.73155 12.75 12 12.75V12ZM16.0293 9L15.3048 8.80605C14.9332 10.1941 13.6087 11.25 12 11.25V12V12.75C14.2685 12.75 16.2017 11.2564 16.7538 9.19395L16.0293 9ZM2.45767 8.0777L3.10768 8.45185L4.07134 6.7777L3.42134 6.40355L2.77133 6.02939L1.80766 7.70355L2.45767 8.0777ZM21.5423 8.0777L22.1923 7.70355L21.2287 6.02939L20.5787 6.40355L19.9287 6.7777L20.8923 8.45185L21.5423 8.0777ZM5.91511 2.5V3.25H18.0849V2.5V1.75H5.91511V2.5ZM20.0586 4.45934H20.8086C20.8086 2.95786 19.584 1.75 18.0849 1.75V2.5V3.25C18.7659 3.25 19.3086 3.79659 19.3086 4.45934H20.0586ZM20.5787 6.40355L21.2287 6.02939C20.9532 5.55089 20.8086 5.00972 20.8086 4.45934H20.0586H19.3086C19.3086 5.27286 19.5224 6.072 19.9287 6.7777L20.5787 6.40355ZM3.94143 4.45934H4.69143C4.69143 3.79659 5.23412 3.25 5.91511 3.25V2.5V1.75C4.41603 1.75 3.19143 2.95786 3.19143 4.45934H3.94143ZM21.8865 10.0405L22.5893 10.3023C22.6322 10.1872 22.6943 10.0269 22.726 9.82441C22.7576 9.62312 22.7553 9.41456 22.7347 9.16669L21.9873 9.22893L21.2398 9.29117C21.256 9.48553 21.2492 9.55963 21.2442 9.592C21.2393 9.62315 21.2325 9.64756 21.1837 9.77865L21.8865 10.0405ZM21.5423 8.0777L20.8923 8.45185C21.1674 8.92967 21.2185 9.03434 21.2398 9.29116L21.9873 9.22893L22.7347 9.16669C22.6824 8.53904 22.4614 8.17106 22.1923 7.70355L21.5423 8.0777ZM3.42134 6.40355L4.07134 6.7777C4.47755 6.072 4.69143 5.27286 4.69143 4.45934H3.94143H3.19143C3.19143 5.00972 3.04676 5.55089 2.77133 6.02939L3.42134 6.40355ZM2.11347 10.0405L2.8163 9.77865C2.76747 9.64756 2.76074 9.62315 2.75585 9.592C2.75078 9.55963 2.74397 9.48552 2.76016 9.29116L2.01274 9.22893L1.26533 9.16669C1.24469 9.41457 1.2424 9.62312 1.27397 9.82441C1.30573 10.0269 1.36778 10.1872 1.41065 10.3022L2.11347 10.0405ZM2.45767 8.0777L1.80766 7.70355C1.53856 8.17106 1.31759 8.53904 1.26533 9.16669L2.01274 9.22893L2.76016 9.29116C2.78154 9.03434 2.83264 8.92967 3.10768 8.45185L2.45767 8.0777Z"
                  fill="#212529"
                ></path>
                <path
                  d="M7 18H11"
                  stroke="#212529"
                  stroke-linecap="round"
                  stroke-width="1.5"
                ></path>
              </svg>
              <span class="text-gray-primary text-base font-medium">
                Brand Name</span
              >
            </div>
          </div>
          <div class="space-y-4 p-6">
            <div class="flex items-center gap-4">
              <label
                class="mr-2 flex cursor-pointer items-center justify-between gap-2"
                x-data="{ checked: false }"
              >
                <div class="flex items-center gap-2">
                  <!-- Checkbox -->
                  <div class="relative flex size-5 items-center justify-center">
                    <input class="sr-only" type="checkbox" x-model="checked" />
                    <span
                      :class="checked
            ? 'border-2 border-primary-main bg-primary-main'
            : 'border-2 border-action-active bg-white'"
                      class="flex size-5 items-center justify-center rounded transition-all duration-200"
                    >
                      <svg
                        class="text-white"
                        fill="none"
                        height="12"
                        viewbox="0 0 12 12"
                        width="12"
                        x-show="checked"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M2 6L4.8 9L10 3"
                          stroke="currentColor"
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="1.8"
                        ></path>
                      </svg>
                    </span>
                  </div>
                </div>
              </label>
              <div
                class="flex flex-1 flex-col gap-4 rounded-xl border border-gray-300 bg-white p-4 sm:flex-row"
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
                  <div class="absolute top-2 left-0 inline-block">
                    <svg
                      fill="none"
                      height="22"
                      viewbox="0 0 67 22"
                      width="67"
                      xmlns="http://www.w3.org/2000/svg"
                    >
                      <path
                        d="M67 0L65.2314 1.86426L67 3.54199L65.2314 5.59277L67 7.27148L65.2314 9.13574L67 11L65.2314 12.8643L67 14.7285L65.2314 16.5928L67 18.458L65.2314 20.1357L67 22H0V0H67Z"
                        fill="#CB0233"
                      ></path>
                    </svg>
                    <span
                      class="absolute inset-0 z-10 flex items-center justify-center text-xs font-medium text-white uppercase"
                    >
                      15% off
                    </span>
                  </div>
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
                        <button
                          class="hover:text-primary-main text-gray-primary"
                        >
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
                                <rect
                                  fill="white"
                                  height="20"
                                  width="20"
                                ></rect>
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
              </div>
            </div>
            <div class="flex items-center gap-4">
              <label
                class="mr-2 flex cursor-pointer items-center justify-between gap-2"
                x-data="{ checked: false }"
              >
                <div class="flex items-center gap-2">
                  <!-- Checkbox -->
                  <div class="relative flex size-5 items-center justify-center">
                    <input class="sr-only" type="checkbox" x-model="checked" />
                    <span
                      :class="checked
            ? 'border-2 border-primary-main bg-primary-main'
            : 'border-2 border-action-active bg-white'"
                      class="flex size-5 items-center justify-center rounded transition-all duration-200"
                    >
                      <svg
                        class="text-white"
                        fill="none"
                        height="12"
                        viewbox="0 0 12 12"
                        width="12"
                        x-show="checked"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M2 6L4.8 9L10 3"
                          stroke="currentColor"
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="1.8"
                        ></path>
                      </svg>
                    </span>
                  </div>
                </div>
              </label>
              <div
                class="flex flex-1 flex-col gap-4 rounded-xl border border-gray-300 bg-white p-4 sm:flex-row"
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
                  <div class="absolute top-2 left-0 inline-block">
                    <svg
                      fill="none"
                      height="22"
                      viewbox="0 0 67 22"
                      width="67"
                      xmlns="http://www.w3.org/2000/svg"
                    >
                      <path
                        d="M67 0L65.2314 1.86426L67 3.54199L65.2314 5.59277L67 7.27148L65.2314 9.13574L67 11L65.2314 12.8643L67 14.7285L65.2314 16.5928L67 18.458L65.2314 20.1357L67 22H0V0H67Z"
                        fill="#CB0233"
                      ></path>
                    </svg>
                    <span
                      class="absolute inset-0 z-10 flex items-center justify-center text-xs font-medium text-white uppercase"
                    >
                      15% off
                    </span>
                  </div>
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
                        <button
                          class="hover:text-primary-main text-gray-primary"
                        >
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
                                <rect
                                  fill="white"
                                  height="20"
                                  width="20"
                                ></rect>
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
              </div>
            </div>
          </div>
        </div>
        <div class="border-gray-tertiary/24 overflow-hidden rounded-xl border">
          <div class="border-gray-tertiary/24 border-b p-4">
            <div class="flex items-center gap-3">
              <!-- Vendor select-all checkbox -->
              <label
                class="mr-2 flex cursor-pointer items-center justify-between gap-2"
                x-data="{ checked: false }"
              >
                <div class="flex items-center gap-2">
                  <!-- Checkbox -->
                  <div class="relative flex size-5 items-center justify-center">
                    <input class="sr-only" type="checkbox" x-model="checked" />
                    <span
                      :class="checked
            ? 'border-2 border-primary-main bg-primary-main'
            : 'border-2 border-action-active bg-white'"
                      class="flex size-5 items-center justify-center rounded transition-all duration-200"
                    >
                      <svg
                        class="text-white"
                        fill="none"
                        height="12"
                        viewbox="0 0 12 12"
                        width="12"
                        x-show="checked"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M2 6L4.8 9L10 3"
                          stroke="currentColor"
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="1.8"
                        ></path>
                      </svg>
                    </span>
                  </div>
                </div>
              </label>
              <!-- Shop icon -->
              <svg
                fill="none"
                height="24"
                viewbox="0 0 24 24"
                width="24"
                xmlns="http://www.w3.org/2000/svg"
              >
                <path
                  d="M3 11L3 15.5C3 18.3284 3 19.7426 3.87868 20.6213C4.75736 21.5 6.17157 21.5 9 21.5H15C17.8284 21.5 19.2426 21.5 20.1213 20.6213C21 19.7426 21 18.3284 21 15.5V11"
                  stroke="#212529"
                  stroke-width="1.5"
                ></path>
                <path
                  d="M7.97071 9L8.6952 8.80605C8.59787 8.44245 8.2461 8.20732 7.87291 8.2564C7.49971 8.30549 7.22071 8.62359 7.22071 9H7.97071ZM2.11347 10.0405L2.8163 9.77865L2.8163 9.77865L2.11347 10.0405ZM21.8865 10.0405L21.1837 9.77865L21.1837 9.77866L21.8865 10.0405ZM16.0293 9H16.7793C16.7793 8.62359 16.5003 8.30549 16.1271 8.2564C15.7539 8.20732 15.4021 8.44245 15.3048 8.80605L16.0293 9ZM2.45767 8.0777L3.10768 8.45185L3.10768 8.45185L2.45767 8.0777ZM3.42134 6.40355L2.77133 6.02939H2.77133L3.42134 6.40355ZM21.5423 8.0777L20.8923 8.45185V8.45185L21.5423 8.0777ZM20.5787 6.40355L21.2287 6.02939V6.02939L20.5787 6.40355ZM21.9873 9.22893L21.2398 9.29116V9.29117L21.9873 9.22893ZM2.01274 9.22893L1.26533 9.16669V9.16669L2.01274 9.22893ZM7.97071 9H7.22071C7.22071 10.2375 6.20869 11.25 4.94875 11.25V12V12.75C7.02678 12.75 8.72071 11.0762 8.72071 9H7.97071ZM4.94875 12V11.25C3.96882 11.25 3.13568 10.6361 2.8163 9.77865L2.11347 10.0405L1.41065 10.3022C1.94354 11.7329 3.32767 12.75 4.94875 12.75V12ZM21.8865 10.0405L21.1837 9.77866C20.8643 10.6361 20.0312 11.25 19.0513 11.25V12V12.75C20.6723 12.75 22.0565 11.7329 22.5894 10.3022L21.8865 10.0405ZM19.0513 12V11.25C17.7913 11.25 16.7793 10.2375 16.7793 9H16.0293H15.2793C15.2793 11.0762 16.9732 12.75 19.0513 12.75V12ZM12 12V11.25C10.3913 11.25 9.06678 10.1941 8.6952 8.80605L7.97071 9L7.24623 9.19395C7.79833 11.2564 9.73155 12.75 12 12.75V12ZM16.0293 9L15.3048 8.80605C14.9332 10.1941 13.6087 11.25 12 11.25V12V12.75C14.2685 12.75 16.2017 11.2564 16.7538 9.19395L16.0293 9ZM2.45767 8.0777L3.10768 8.45185L4.07134 6.7777L3.42134 6.40355L2.77133 6.02939L1.80766 7.70355L2.45767 8.0777ZM21.5423 8.0777L22.1923 7.70355L21.2287 6.02939L20.5787 6.40355L19.9287 6.7777L20.8923 8.45185L21.5423 8.0777ZM5.91511 2.5V3.25H18.0849V2.5V1.75H5.91511V2.5ZM20.0586 4.45934H20.8086C20.8086 2.95786 19.584 1.75 18.0849 1.75V2.5V3.25C18.7659 3.25 19.3086 3.79659 19.3086 4.45934H20.0586ZM20.5787 6.40355L21.2287 6.02939C20.9532 5.55089 20.8086 5.00972 20.8086 4.45934H20.0586H19.3086C19.3086 5.27286 19.5224 6.072 19.9287 6.7777L20.5787 6.40355ZM3.94143 4.45934H4.69143C4.69143 3.79659 5.23412 3.25 5.91511 3.25V2.5V1.75C4.41603 1.75 3.19143 2.95786 3.19143 4.45934H3.94143ZM21.8865 10.0405L22.5893 10.3023C22.6322 10.1872 22.6943 10.0269 22.726 9.82441C22.7576 9.62312 22.7553 9.41456 22.7347 9.16669L21.9873 9.22893L21.2398 9.29117C21.256 9.48553 21.2492 9.55963 21.2442 9.592C21.2393 9.62315 21.2325 9.64756 21.1837 9.77865L21.8865 10.0405ZM21.5423 8.0777L20.8923 8.45185C21.1674 8.92967 21.2185 9.03434 21.2398 9.29116L21.9873 9.22893L22.7347 9.16669C22.6824 8.53904 22.4614 8.17106 22.1923 7.70355L21.5423 8.0777ZM3.42134 6.40355L4.07134 6.7777C4.47755 6.072 4.69143 5.27286 4.69143 4.45934H3.94143H3.19143C3.19143 5.00972 3.04676 5.55089 2.77133 6.02939L3.42134 6.40355ZM2.11347 10.0405L2.8163 9.77865C2.76747 9.64756 2.76074 9.62315 2.75585 9.592C2.75078 9.55963 2.74397 9.48552 2.76016 9.29116L2.01274 9.22893L1.26533 9.16669C1.24469 9.41457 1.2424 9.62312 1.27397 9.82441C1.30573 10.0269 1.36778 10.1872 1.41065 10.3022L2.11347 10.0405ZM2.45767 8.0777L1.80766 7.70355C1.53856 8.17106 1.31759 8.53904 1.26533 9.16669L2.01274 9.22893L2.76016 9.29116C2.78154 9.03434 2.83264 8.92967 3.10768 8.45185L2.45767 8.0777Z"
                  fill="#212529"
                ></path>
                <path
                  d="M7 18H11"
                  stroke="#212529"
                  stroke-linecap="round"
                  stroke-width="1.5"
                ></path>
              </svg>
              <span class="text-gray-primary text-base font-medium">
                Brand Name</span
              >
            </div>
          </div>
          <div class="space-y-4 p-6">
            <div class="flex items-center gap-4">
              <label
                class="mr-2 flex cursor-pointer items-center justify-between gap-2"
                x-data="{ checked: false }"
              >
                <div class="flex items-center gap-2">
                  <!-- Checkbox -->
                  <div class="relative flex size-5 items-center justify-center">
                    <input class="sr-only" type="checkbox" x-model="checked" />
                    <span
                      :class="checked
            ? 'border-2 border-primary-main bg-primary-main'
            : 'border-2 border-action-active bg-white'"
                      class="flex size-5 items-center justify-center rounded transition-all duration-200"
                    >
                      <svg
                        class="text-white"
                        fill="none"
                        height="12"
                        viewbox="0 0 12 12"
                        width="12"
                        x-show="checked"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M2 6L4.8 9L10 3"
                          stroke="currentColor"
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="1.8"
                        ></path>
                      </svg>
                    </span>
                  </div>
                </div>
              </label>
              <div
                class="flex flex-1 flex-col gap-4 rounded-xl border border-gray-300 bg-white p-4 sm:flex-row"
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
                  <div class="absolute top-2 left-0 inline-block">
                    <svg
                      fill="none"
                      height="22"
                      viewbox="0 0 67 22"
                      width="67"
                      xmlns="http://www.w3.org/2000/svg"
                    >
                      <path
                        d="M67 0L65.2314 1.86426L67 3.54199L65.2314 5.59277L67 7.27148L65.2314 9.13574L67 11L65.2314 12.8643L67 14.7285L65.2314 16.5928L67 18.458L65.2314 20.1357L67 22H0V0H67Z"
                        fill="#CB0233"
                      ></path>
                    </svg>
                    <span
                      class="absolute inset-0 z-10 flex items-center justify-center text-xs font-medium text-white uppercase"
                    >
                      15% off
                    </span>
                  </div>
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
                        <button
                          class="hover:text-primary-main text-gray-primary"
                        >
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
                                <rect
                                  fill="white"
                                  height="20"
                                  width="20"
                                ></rect>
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
              </div>
            </div>
            <div class="flex items-center gap-4">
              <label
                class="mr-2 flex cursor-pointer items-center justify-between gap-2"
                x-data="{ checked: false }"
              >
                <div class="flex items-center gap-2">
                  <!-- Checkbox -->
                  <div class="relative flex size-5 items-center justify-center">
                    <input class="sr-only" type="checkbox" x-model="checked" />
                    <span
                      :class="checked
            ? 'border-2 border-primary-main bg-primary-main'
            : 'border-2 border-action-active bg-white'"
                      class="flex size-5 items-center justify-center rounded transition-all duration-200"
                    >
                      <svg
                        class="text-white"
                        fill="none"
                        height="12"
                        viewbox="0 0 12 12"
                        width="12"
                        x-show="checked"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M2 6L4.8 9L10 3"
                          stroke="currentColor"
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="1.8"
                        ></path>
                      </svg>
                    </span>
                  </div>
                </div>
              </label>
              <div
                class="flex flex-1 flex-col gap-4 rounded-xl border border-gray-300 bg-white p-4 sm:flex-row"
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
                  <div class="absolute top-2 left-0 inline-block">
                    <svg
                      fill="none"
                      height="22"
                      viewbox="0 0 67 22"
                      width="67"
                      xmlns="http://www.w3.org/2000/svg"
                    >
                      <path
                        d="M67 0L65.2314 1.86426L67 3.54199L65.2314 5.59277L67 7.27148L65.2314 9.13574L67 11L65.2314 12.8643L67 14.7285L65.2314 16.5928L67 18.458L65.2314 20.1357L67 22H0V0H67Z"
                        fill="#CB0233"
                      ></path>
                    </svg>
                    <span
                      class="absolute inset-0 z-10 flex items-center justify-center text-xs font-medium text-white uppercase"
                    >
                      15% off
                    </span>
                  </div>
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
                        <button
                          class="hover:text-primary-main text-gray-primary"
                        >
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
                                <rect
                                  fill="white"
                                  height="20"
                                  width="20"
                                ></rect>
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
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- Right Column Footer -->
      <div class="shrink-0 border-t border-gray-300 bg-white p-6">
        <div class="mb-4 flex items-center justify-between">
          <span class="text-sl text-gray-primary font-bold">Sub Total</span>
          <span class="text-gray-primary text-xl font-bold">$24.00</span>
        </div>
        <div class="flex items-center gap-4">
          <a
            class="text-gray-primary border-gray-tertiary/32 w-full rounded-lg border px-5 py-3 text-center text-base font-medium transition-colors hover:bg-gray-50 sm:flex-1"
            href="cart-single-vendor.html"
          >
            View Cart
          </a>
          <a
            class="bg-primary-main hover:bg-primary-main-dark text-success-light w-full shrink-0 rounded-lg px-5 py-3 text-center text-base font-medium transition-colors hover:text-white sm:flex-1"
            href="checkout-1.html"
          >
            Proceed to checkout
          </a>
        </div>
      </div>
    </div>
  </div>
</div>
