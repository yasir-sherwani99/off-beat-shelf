<div
  class="border-gray-tertiary/24 overflow-hidden rounded-2xl border bg-white"
  x-data="{
    items: [
      { id: 1, vendor: 1, name: 'GreenLeaf Organic Spinach', color: 'Black', size: '250 ML', available: 0,  price: 27.49, original: 29.99, qty: 1, img: './images/cart/multi-vendor/product-1.webp', checked: true },
      { id: 2, vendor: 1, name: 'GreenLeaf Organic Spinach', color: 'Black', size: '250 ML', available: 2,  price: 27.49, original: 29.99, qty: 1, img: './images/cart/multi-vendor/product-2.webp', checked: true },
      { id: 3, vendor: 2, name: 'GreenLeaf Organic Spinach', color: 'Black', size: '250 ML', available: 2,  price: 27.49, original: 29.99, qty: 1, img: './images/cart/multi-vendor/product-3.webp', checked: true }
    ],
    vendors: [
      { id: 1, name: 'Brand Name' },
      { id: 2, name: 'Brand Name' }
    ],
    vendorItems(vid) { return this.items.filter(i => i.vendor === vid); },
    get totalCount() { return this.items.length; },
    increase(item) { item.qty++; },
    decrease(item) { if (item.qty > 1) item.qty--; },
    removeAll() { this.items = []; }
  }"
>
  <!-- Table Header -->
  <div
    class="flex items-center justify-between border-b border-gray-200 px-6 py-5"
  >
    <h3 class="text-gray-primary text-xl font-bold">
      Cart
      <span
        class="text-gray-secondary text-base font-normal"
        x-text="'(' + totalCount + ' item)'"
      ></span>
    </h3>
    <button
      @click="removeAll()"
      class="text-error-dark flex items-center gap-1.5 text-sm font-medium transition-opacity hover:opacity-75"
    >
      <svg
        xmlns="http://www.w3.org/2000/svg"
        width="16"
        height="16"
        viewBox="0 0 20 20"
        fill="none"
      >
        <path
          d="M15.8337 4.16797L4.16699 15.8346M4.16699 4.16797L15.8337 15.8346"
          stroke="currentColor"
          stroke-width="1.5"
          stroke-linecap="round"
          stroke-linejoin="round"
        />
      </svg>
      Remove All
    </button>
  </div>

  <!-- Column Labels -->
  <div
    class="hidden bg-gray-100 p-4 sm:grid sm:grid-cols-[1fr_120px_148px_88px]"
  >
    <span class="text-gray-secondary text-base font-medium">Product</span>
    <span class="text-gray-secondary text-base font-medium">Price</span>
    <span class="text-gray-secondary text-center text-base font-medium"
      >Quantity</span
    >
    <span class="text-gray-secondary text-right text-base font-medium"
      >Total Price</span
    >
  </div>

  <!-- Vendor Groups -->
  <div class="flex flex-col gap-6 pt-6 pb-6">
    <template x-for="vendor in vendors" :key="vendor.id">
      <div x-show="vendorItems(vendor.id).length > 0">
        <!-- Vendor Brand Row -->
        <div class="mb-6 flex items-center gap-3 px-6">
          <!-- Vendor select-all checkbox -->
          <label class="relative flex cursor-pointer items-center">
            <input
              type="checkbox"
              class="peer sr-only"
              :checked="vendorItems(vendor.id).every(i => i.checked)"
              @change="e => vendorItems(vendor.id).forEach(i => i.checked = e.target.checked)"
            />
            <div
              class="border-gray-tertiary/32 peer-checked:bg-primary-main peer-checked:border-primary-main peer-checked:text-success-light flex size-5 shrink-0 items-center justify-center rounded border bg-white text-transparent transition-all duration-200"
            >
              <svg
                class="size-3.5 fill-current"
                xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 20 20"
              >
                <path
                  fill-rule="evenodd"
                  d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z"
                  clip-rule="evenodd"
                />
              </svg>
            </div>
          </label>
          <!-- Shop icon -->
          <svg
            xmlns="http://www.w3.org/2000/svg"
            width="24"
            height="24"
            viewBox="0 0 24 24"
            fill="none"
          >
            <path
              d="M3 11L3 15.5C3 18.3284 3 19.7426 3.87868 20.6213C4.75736 21.5 6.17157 21.5 9 21.5H15C17.8284 21.5 19.2426 21.5 20.1213 20.6213C21 19.7426 21 18.3284 21 15.5V11"
              stroke="#212529"
              stroke-width="1.5"
            />
            <path
              d="M7.97071 9L8.6952 8.80605C8.59787 8.44245 8.2461 8.20732 7.87291 8.2564C7.49971 8.30549 7.22071 8.62359 7.22071 9H7.97071ZM2.11347 10.0405L2.8163 9.77865L2.8163 9.77865L2.11347 10.0405ZM21.8865 10.0405L21.1837 9.77865L21.1837 9.77866L21.8865 10.0405ZM16.0293 9H16.7793C16.7793 8.62359 16.5003 8.30549 16.1271 8.2564C15.7539 8.20732 15.4021 8.44245 15.3048 8.80605L16.0293 9ZM2.45767 8.0777L3.10768 8.45185L3.10768 8.45185L2.45767 8.0777ZM3.42134 6.40355L2.77133 6.02939H2.77133L3.42134 6.40355ZM21.5423 8.0777L20.8923 8.45185V8.45185L21.5423 8.0777ZM20.5787 6.40355L21.2287 6.02939V6.02939L20.5787 6.40355ZM21.9873 9.22893L21.2398 9.29116V9.29117L21.9873 9.22893ZM2.01274 9.22893L1.26533 9.16669V9.16669L2.01274 9.22893ZM7.97071 9H7.22071C7.22071 10.2375 6.20869 11.25 4.94875 11.25V12V12.75C7.02678 12.75 8.72071 11.0762 8.72071 9H7.97071ZM4.94875 12V11.25C3.96882 11.25 3.13568 10.6361 2.8163 9.77865L2.11347 10.0405L1.41065 10.3022C1.94354 11.7329 3.32767 12.75 4.94875 12.75V12ZM21.8865 10.0405L21.1837 9.77866C20.8643 10.6361 20.0312 11.25 19.0513 11.25V12V12.75C20.6723 12.75 22.0565 11.7329 22.5894 10.3022L21.8865 10.0405ZM19.0513 12V11.25C17.7913 11.25 16.7793 10.2375 16.7793 9H16.0293H15.2793C15.2793 11.0762 16.9732 12.75 19.0513 12.75V12ZM12 12V11.25C10.3913 11.25 9.06678 10.1941 8.6952 8.80605L7.97071 9L7.24623 9.19395C7.79833 11.2564 9.73155 12.75 12 12.75V12ZM16.0293 9L15.3048 8.80605C14.9332 10.1941 13.6087 11.25 12 11.25V12V12.75C14.2685 12.75 16.2017 11.2564 16.7538 9.19395L16.0293 9ZM2.45767 8.0777L3.10768 8.45185L4.07134 6.7777L3.42134 6.40355L2.77133 6.02939L1.80766 7.70355L2.45767 8.0777ZM21.5423 8.0777L22.1923 7.70355L21.2287 6.02939L20.5787 6.40355L19.9287 6.7777L20.8923 8.45185L21.5423 8.0777ZM5.91511 2.5V3.25H18.0849V2.5V1.75H5.91511V2.5ZM20.0586 4.45934H20.8086C20.8086 2.95786 19.584 1.75 18.0849 1.75V2.5V3.25C18.7659 3.25 19.3086 3.79659 19.3086 4.45934H20.0586ZM20.5787 6.40355L21.2287 6.02939C20.9532 5.55089 20.8086 5.00972 20.8086 4.45934H20.0586H19.3086C19.3086 5.27286 19.5224 6.072 19.9287 6.7777L20.5787 6.40355ZM3.94143 4.45934H4.69143C4.69143 3.79659 5.23412 3.25 5.91511 3.25V2.5V1.75C4.41603 1.75 3.19143 2.95786 3.19143 4.45934H3.94143ZM21.8865 10.0405L22.5893 10.3023C22.6322 10.1872 22.6943 10.0269 22.726 9.82441C22.7576 9.62312 22.7553 9.41456 22.7347 9.16669L21.9873 9.22893L21.2398 9.29117C21.256 9.48553 21.2492 9.55963 21.2442 9.592C21.2393 9.62315 21.2325 9.64756 21.1837 9.77865L21.8865 10.0405ZM21.5423 8.0777L20.8923 8.45185C21.1674 8.92967 21.2185 9.03434 21.2398 9.29116L21.9873 9.22893L22.7347 9.16669C22.6824 8.53904 22.4614 8.17106 22.1923 7.70355L21.5423 8.0777ZM3.42134 6.40355L4.07134 6.7777C4.47755 6.072 4.69143 5.27286 4.69143 4.45934H3.94143H3.19143C3.19143 5.00972 3.04676 5.55089 2.77133 6.02939L3.42134 6.40355ZM2.11347 10.0405L2.8163 9.77865C2.76747 9.64756 2.76074 9.62315 2.75585 9.592C2.75078 9.55963 2.74397 9.48552 2.76016 9.29116L2.01274 9.22893L1.26533 9.16669C1.24469 9.41457 1.2424 9.62312 1.27397 9.82441C1.30573 10.0269 1.36778 10.1872 1.41065 10.3022L2.11347 10.0405ZM2.45767 8.0777L1.80766 7.70355C1.53856 8.17106 1.31759 8.53904 1.26533 9.16669L2.01274 9.22893L2.76016 9.29116C2.78154 9.03434 2.83264 8.92967 3.10768 8.45185L2.45767 8.0777Z"
              fill="#212529"
            />
            <path
              d="M7 18H11"
              stroke="#212529"
              stroke-width="1.5"
              stroke-linecap="round"
            />
          </svg>
          <a
            href="#"
            class="text-gray-primary flex items-center gap-1 text-sm font-semibold hover:underline"
          >
            <span x-text="vendor.name"></span>
            <svg
              xmlns="http://www.w3.org/2000/svg"
              width="22"
              height="22"
              viewBox="0 0 22 22"
              fill="none"
            >
              <path
                d="M8.25004 5.5C8.25004 5.5 13.75 9.55069 13.75 11C13.75 12.4494 8.25 16.5 8.25 16.5"
                stroke="#212529"
                stroke-width="1.5"
                stroke-linecap="round"
                stroke-linejoin="round"
              />
            </svg>
          </a>
        </div>

        <!-- Product rows — wishlist-style: overflow-x-auto + table with border-separate -->
        <div class="-mx-0 overflow-x-auto px-6">
          <table
            class="w-full min-w-[600px] border-separate"
            style="border-spacing: 0"
          >
            <template
              x-for="(item, index) in vendorItems(vendor.id)"
              :key="item.id"
            >
              <tbody>
                <tr x-show="index > 0" class="h-6">
                  <td colspan="5" class="border-0 p-0"></td>
                </tr>
                <tr>
                  <!-- Product info cell -->
                  <td
                    class="rounded-l-2xl border-y border-l border-gray-300 bg-white p-4 whitespace-nowrap"
                  >
                    <div class="flex items-center gap-4">
                      <!-- Checkbox -->
                      <label class="flex cursor-pointer items-center">
                        <input
                          type="checkbox"
                          class="peer sr-only"
                          x-model="item.checked"
                        />
                        <div
                          class="border-gray-tertiary/32 peer-checked:bg-primary-main peer-checked:border-primary-main peer-checked:text-success-light flex size-5 shrink-0 items-center justify-center rounded border bg-white text-transparent transition-all duration-200"
                        >
                          <svg
                            class="size-3.5 fill-current"
                            xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 20 20"
                          >
                            <path
                              fill-rule="evenodd"
                              d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z"
                              clip-rule="evenodd"
                            />
                          </svg>
                        </div>
                      </label>
                      <!-- Product image -->
                      <div
                        class="size-30 shrink-0 overflow-hidden rounded-xl bg-gray-50"
                      >
                        <img
                          :src="item.img"
                          :alt="item.name"
                          class="h-full w-full object-cover"
                        />
                      </div>
                      <!-- Product details -->
                      <div class="space-y-2">
                        <h4
                          class="text-gray-primary text-base font-medium"
                          x-text="item.name"
                        ></h4>
                        <div class="flex items-center gap-2.5">
                          <span
                            class="text-gray-secondary text-sm"
                            x-text="'Color: ' + item.color + ', Size: ' + item.size"
                          ></span>
                          <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="16"
                            height="16"
                            viewBox="0 0 16 16"
                            fill="none"
                          >
                            <g clip-path="url(#clip0_38052_7499)">
                              <path
                                d="M9.38312 2.589C9.87991 2.05075 10.1283 1.78163 10.3923 1.62465C11.0291 1.24587 11.8134 1.23409 12.4609 1.59358C12.7292 1.74256 12.9853 2.00411 13.4973 2.52721C14.0094 3.0503 14.2654 3.31185 14.4113 3.58598C14.7632 4.24744 14.7517 5.04856 14.3809 5.69917C14.2272 5.9688 13.9638 6.22255 13.4369 6.73004L7.16774 12.7682C6.16924 13.7299 5.66998 14.2108 5.04603 14.4545C4.42207 14.6982 3.73612 14.6803 2.36423 14.6444L2.17757 14.6395C1.75992 14.6286 1.5511 14.6232 1.42971 14.4854C1.30832 14.3476 1.32489 14.1349 1.35804 13.7095L1.37604 13.4785C1.46932 12.2811 1.51597 11.6824 1.74979 11.1442C1.98361 10.606 2.38694 10.169 3.1936 9.29503L9.38312 2.589Z"
                                stroke="#495057"
                                stroke-width="1.5"
                                stroke-linejoin="round"
                              />
                              <path
                                d="M8.66699 2.66406L13.3337 7.33073"
                                stroke="#495057"
                                stroke-width="1.5"
                                stroke-linejoin="round"
                              />
                              <path
                                d="M9.33398 14.6641L14.6673 14.6641"
                                stroke="#495057"
                                stroke-width="1.5"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                              />
                            </g>
                            <defs>
                              <clipPath id="clip0_38052_7499">
                                <rect width="16" height="16" fill="white" />
                              </clipPath>
                            </defs>
                          </svg>
                        </div>
                        <p
                          class="text-sm"
                          :class="item.available === 0 ? 'text-error-light' : 'text-gray-secondary'"
                          x-text="item.available === 0 ? 'Available: 0' : 'Available: ' + item.available"
                        ></p>
                        <!-- Stars -->
                        <div class="flex items-center gap-0.5">
                          <template x-for="s in 4" :key="s">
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
                          </template>
                          <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="18"
                            height="18"
                            viewBox="0 0 18 18"
                            fill="none"
                          >
                            <g opacity="0.48">
                              <path
                                d="M13.1701 15.7492C13.0501 15.7497 12.9318 15.7214 12.8251 15.6667L9.00009 13.6642L5.17509 15.6667C4.92169 15.7999 4.61453 15.7773 4.38341 15.6083C4.15228 15.4394 4.03751 15.1536 4.08759 14.8717L4.83759 10.6492L1.74759 7.64918C1.55113 7.45313 1.479 7.16461 1.56009 6.89918C1.64877 6.62724 1.8844 6.42943 2.16759 6.38918L6.44259 5.76668L8.32509 1.91918C8.4504 1.66043 8.71259 1.49609 9.00009 1.49609C9.28758 1.49609 9.54977 1.66043 9.67509 1.91918L11.5801 5.75918L15.8551 6.38168C16.1383 6.42193 16.3739 6.61974 16.4626 6.89168C16.5437 7.15711 16.4715 7.44563 16.2751 7.64168L13.1851 10.6417L13.9351 14.8642C13.9898 15.1513 13.8727 15.444 13.6351 15.6142C13.4993 15.7093 13.3357 15.7568 13.1701 15.7492Z"
                                fill="#919EAB"
                              />
                            </g>
                          </svg>
                          <span class="text-gray-secondary ml-1 text-xs"
                            >(189)</span
                          >
                        </div>
                      </div>
                    </div>
                  </td>

                  <!-- Price cell -->
                  <td
                    class="border-y border-gray-300 bg-white p-4 whitespace-nowrap"
                  >
                    <div class="flex items-center gap-2">
                      <span
                        class="text-gray-primary text-base font-medium"
                        x-text="'$' + item.price.toFixed(2)"
                      ></span>
                      <span
                        class="text-gray-secondary text-base line-through"
                        x-text="'$' + item.original.toFixed(2)"
                      ></span>
                    </div>
                  </td>

                  <!-- Quantity cell -->
                  <td
                    class="border-y border-gray-300 bg-white p-4 whitespace-nowrap"
                  >
                    <div
                      class="border-gray-tertiary/32 flex h-10 w-28 items-center justify-between gap-2 rounded-lg border px-3"
                    >
                      <button
                        @click="decrease(item)"
                        class="hover:text-primary-main text-gray-500 transition-colors disabled:pointer-events-none disabled:opacity-30"
                        :disabled="item.qty <= 1"
                      >
                        <svg
                          class="size-5"
                          xmlns="http://www.w3.org/2000/svg"
                          viewBox="0 0 20 20"
                          fill="none"
                        >
                          <path
                            d="M13.3335 10L6.66683 10"
                            stroke="currentColor"
                            stroke-width="1.5"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                          />
                          <path
                            d="M18.3332 9.9987C18.3332 5.39632 14.6022 1.66536 9.99984 1.66536C5.39746 1.66536 1.6665 5.39632 1.6665 9.9987C1.6665 14.6011 5.39746 18.332 9.99984 18.332C14.6022 18.332 18.3332 14.6011 18.3332 9.9987Z"
                            stroke="currentColor"
                            stroke-width="1.5"
                          />
                        </svg>
                      </button>
                      <span
                        class="text-gray-primary min-w-[1.25rem] text-center text-base font-medium"
                        x-text="item.qty"
                      ></span>
                      <button
                        @click="increase(item)"
                        class="hover:text-primary-main text-gray-500 transition-colors"
                      >
                        <svg
                          class="size-5"
                          xmlns="http://www.w3.org/2000/svg"
                          viewBox="0 0 20 20"
                          fill="none"
                        >
                          <path
                            d="M9.99984 6.66797V13.3346M13.3332 10.0013L6.6665 10.0013"
                            stroke="currentColor"
                            stroke-width="1.5"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                          />
                          <path
                            d="M18.3332 9.9987C18.3332 5.39632 14.6022 1.66536 9.99984 1.66536C5.39746 1.66536 1.6665 5.39632 1.6665 9.9987C1.6665 14.6011 5.39746 18.332 9.99984 18.332C14.6022 18.332 18.3332 14.6011 18.3332 9.9987Z"
                            stroke="currentColor"
                            stroke-width="1.5"
                          />
                        </svg>
                      </button>
                    </div>
                  </td>

                  <!-- Total price cell -->
                  <td
                    class="rounded-r-2xl border-y border-r border-gray-300 bg-white p-4 text-right whitespace-nowrap"
                  >
                    <span
                      class="text-gray-primary text-base font-medium"
                      x-text="'$' + (item.price * item.qty).toFixed(2)"
                    ></span>
                  </td>
                </tr>
              </tbody>
            </template>
          </table>
        </div>
      </div>
    </template>

    <!-- Empty State -->
    <div x-show="items.length === 0" class="py-16 text-center">
      <svg
        class="text-gray-tertiary mx-auto mb-4"
        xmlns="http://www.w3.org/2000/svg"
        width="48"
        height="48"
        viewBox="0 0 24 24"
        fill="none"
      >
        <path
          d="M2 3H4.5L6.5 14H17.5L19.5 6H6"
          stroke="currentColor"
          stroke-width="1.5"
          stroke-linecap="round"
          stroke-linejoin="round"
        />
        <circle
          cx="9"
          cy="18"
          r="1.5"
          stroke="currentColor"
          stroke-width="1.5"
        />
        <circle
          cx="16"
          cy="18"
          r="1.5"
          stroke="currentColor"
          stroke-width="1.5"
        />
      </svg>
      <p class="text-gray-secondary text-base">Your cart is empty</p>
    </div>
  </div>

  <div class="h-1"></div>
</div>
