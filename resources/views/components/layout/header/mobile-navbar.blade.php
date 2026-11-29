<div
  class="px-5 py-4"
  x-data="{ isDrawerOpen: false, activeMenu: null,cartOpen: false }"
  x-effect="if (isDrawerOpen) { document.body.classList.add('overflow-hidden'); document.documentElement.classList.add('overflow-hidden'); } else { document.body.classList.remove('overflow-hidden'); document.documentElement.classList.remove('overflow-hidden'); }"
>
  <div class="flex items-center justify-between">
    <div>
      <button
        @click="isDrawerOpen = true"
        class="text-gray-primary hover:text-primary-main flex size-12 items-center justify-center rounded-full border border-gray-300 focus:outline-none"
      >
        <svg
          class="size-6"
          fill="none"
          stroke="currentColor"
          stroke-width="1.5"
          viewbox="0 0 24 24"
          xmlns="http://www.w3.org/2000/svg"
        >
          <path
            d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"
            stroke-linecap="round"
            stroke-linejoin="round"
          ></path>
        </svg>
      </button>
    </div>
    <a class="shrink-0" href="index.html">
      <img alt="OffbeatShelf Logo" class="w-40" src="{{ asset('theme/images/logo/logo-1-green.svg') }}" />
    </a>
    <div>
      <button
        @click="cartOpen = true"
        class="bg-primary-main text-success-light flex size-12 items-center justify-center rounded-full focus:outline-none"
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
      </button>
    </div>
  </div>
  <div class="mt-4">
    <div
      @click.outside="showDropdown = false"
      class="relative"
      x-data="{ showDropdown: false, searchQuery: '' }"
    >
      <input
        @focus="showDropdown = true"
        class="border-gray-tertiary/32 focus:ring-primary-main h-12 w-full rounded-full border px-4 py-3 pl-12 focus:outline-0"
        placeholder="Search for the items"
        type="text"
        x-model="searchQuery"
      />
      <span class="absolute top-1/2 left-4 -translate-y-1/2">
        <svg
          fill="none"
          height="24"
          viewbox="0 0 24 24"
          width="24"
          xmlns="http://www.w3.org/2000/svg"
        >
          <path
            d="M17.5 17.5L22 22"
            stroke="#919EAB"
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="1.5"
          ></path>
          <path
            d="M20 11C20 6.02944 15.9706 2 11 2C6.02944 2 2 6.02944 2 11C2 15.9706 6.02944 20 11 20C15.9706 20 20 15.9706 20 11Z"
            stroke="#919EAB"
            stroke-linejoin="round"
            stroke-width="1.5"
          ></path>
        </svg>
      </span>
      <!-- Search Dropdown -->
      <div
        class="search-dropdown-scrollbar border-gray-tertiary/24 shadow-light-2 absolute top-full right-0 left-0 z-50 mt-2 max-h-[380px] overflow-y-auto rounded-2xl border bg-white p-4"
        style="display: none"
        x-show="showDropdown"
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:enter-start="opacity-0 translate-y-1"
        x-transition:leave="transition ease-in duration-100"
        x-transition:leave-end="opacity-0 translate-y-1"
        x-transition:leave-start="opacity-100 translate-y-0"
      >
        <div class="mb-4 flex items-center justify-between">
          <span class="text-gray-primary text-base font-medium"
            >Recent Search</span
          >
          <button class="text-primary-main text-basee font-medium">
            Reset History
          </button>
        </div>
        <div class="mb-4 flex flex-wrap gap-2">
          <div
            class="border-gray-tertiary/32 hover:border-primary-main flex cursor-pointer items-center gap-1.5 rounded-full border py-1 pr-1.5 pl-3 text-sm transition-all duration-300"
          >
            Vitamin D supplements
            <button>
              <svg
                fill="none"
                height="18"
                viewbox="0 0 18 18"
                width="18"
                xmlns="http://www.w3.org/2000/svg"
              >
                <g opacity="0.24">
                  <path
                    clip-rule="evenodd"
                    d="M1.5 9C1.5 4.85786 4.85786 1.5 9 1.5C10.9891 1.5 12.8968 2.29018 14.3033 3.6967C15.7098 5.10322 16.5 7.01088 16.5 9C16.5 13.1421 13.1421 16.5 9 16.5C4.85786 16.5 1.5 13.1421 1.5 9ZM11.2544 10.5C11.2544 10.3 11.1745 10.1083 11.0325 9.96751L10.0575 9.00002L11.0325 8.03251C11.3266 7.73842 11.3266 7.26161 11.0325 6.96751C10.7384 6.67342 10.2616 6.67342 9.96751 6.96751L9.00002 7.94251L8.03252 6.96751C7.73842 6.67342 7.26161 6.67342 6.96752 6.96751C6.67342 7.26161 6.67342 7.73842 6.96752 8.03251L7.94252 9.00002L6.96752 9.96751C6.82553 10.1083 6.74567 10.3 6.74567 10.5C6.74567 10.7 6.82553 10.8917 6.96752 11.0325C7.10834 11.1745 7.30004 11.2544 7.50002 11.2544C7.69999 11.2544 7.89169 11.1745 8.03252 11.0325L9.00002 10.0575L9.96751 11.0325C10.1083 11.1745 10.3 11.2544 10.5 11.2544C10.7 11.2544 10.8917 11.1745 11.0325 11.0325C11.1745 10.8917 11.2544 10.7 11.2544 10.5Z"
                    fill="#212529"
                    fill-rule="evenodd"
                  ></path>
                </g>
              </svg>
            </button>
          </div>
          <div
            class="border-gray-tertiary/32 hover:border-primary-main flex cursor-pointer items-center gap-1.5 rounded-full border py-1 pr-1.5 pl-3 text-sm transition-all duration-300"
          >
            Pain relief spray
            <button>
              <svg
                fill="none"
                height="18"
                viewbox="0 0 18 18"
                width="18"
                xmlns="http://www.w3.org/2000/svg"
              >
                <g opacity="0.24">
                  <path
                    clip-rule="evenodd"
                    d="M1.5 9C1.5 4.85786 4.85786 1.5 9 1.5C10.9891 1.5 12.8968 2.29018 14.3033 3.6967C15.7098 5.10322 16.5 7.01088 16.5 9C16.5 13.1421 13.1421 16.5 9 16.5C4.85786 16.5 1.5 13.1421 1.5 9ZM11.2544 10.5C11.2544 10.3 11.1745 10.1083 11.0325 9.96751L10.0575 9.00002L11.0325 8.03251C11.3266 7.73842 11.3266 7.26161 11.0325 6.96751C10.7384 6.67342 10.2616 6.67342 9.96751 6.96751L9.00002 7.94251L8.03252 6.96751C7.73842 6.67342 7.26161 6.67342 6.96752 6.96751C6.67342 7.26161 6.67342 7.73842 6.96752 8.03251L7.94252 9.00002L6.96752 9.96751C6.82553 10.1083 6.74567 10.3 6.74567 10.5C6.74567 10.7 6.82553 10.8917 6.96752 11.0325C7.10834 11.1745 7.30004 11.2544 7.50002 11.2544C7.69999 11.2544 7.89169 11.1745 8.03252 11.0325L9.00002 10.0575L9.96751 11.0325C10.1083 11.1745 10.3 11.2544 10.5 11.2544C10.7 11.2544 10.8917 11.1745 11.0325 11.0325C11.1745 10.8917 11.2544 10.7 11.2544 10.5Z"
                    fill="#212529"
                    fill-rule="evenodd"
                  ></path>
                </g>
              </svg>
            </button>
          </div>
          <div
            class="border-gray-tertiary/32 hover:border-primary-main flex cursor-pointer items-center gap-1.5 rounded-full border py-1 pr-1.5 pl-3 text-sm transition-all duration-300"
          >
            Baby thermometer
            <button>
              <svg
                fill="none"
                height="18"
                viewbox="0 0 18 18"
                width="18"
                xmlns="http://www.w3.org/2000/svg"
              >
                <g opacity="0.24">
                  <path
                    clip-rule="evenodd"
                    d="M1.5 9C1.5 4.85786 4.85786 1.5 9 1.5C10.9891 1.5 12.8968 2.29018 14.3033 3.6967C15.7098 5.10322 16.5 7.01088 16.5 9C16.5 13.1421 13.1421 16.5 9 16.5C4.85786 16.5 1.5 13.1421 1.5 9ZM11.2544 10.5C11.2544 10.3 11.1745 10.1083 11.0325 9.96751L10.0575 9.00002L11.0325 8.03251C11.3266 7.73842 11.3266 7.26161 11.0325 6.96751C10.7384 6.67342 10.2616 6.67342 9.96751 6.96751L9.00002 7.94251L8.03252 6.96751C7.73842 6.67342 7.26161 6.67342 6.96752 6.96751C6.67342 7.26161 6.67342 7.73842 6.96752 8.03251L7.94252 9.00002L6.96752 9.96751C6.82553 10.1083 6.74567 10.3 6.74567 10.5C6.74567 10.7 6.82553 10.8917 6.96752 11.0325C7.10834 11.1745 7.30004 11.2544 7.50002 11.2544C7.69999 11.2544 7.89169 11.1745 8.03252 11.0325L9.00002 10.0575L9.96751 11.0325C10.1083 11.1745 10.3 11.2544 10.5 11.2544C10.7 11.2544 10.8917 11.1745 11.0325 11.0325C11.1745 10.8917 11.2544 10.7 11.2544 10.5Z"
                    fill="#212529"
                    fill-rule="evenodd"
                  ></path>
                </g>
              </svg>
            </button>
          </div>
        </div>
        <p class="text-gray-primary mb-4 text-base font-medium">Recommended</p>
        <div class="divide-gray-tertiary/24 flex flex-col divide-y">
          <!-- Item 1 -->
          <a
            @click="searchQuery = 'Nebulizer Ultracare'; showDropdown = false;"
            class="flex cursor-pointer items-center gap-4 py-2 transition-colors duration-150 first:pt-0 last:pb-0"
            href="product-details-6.html"
          >
            <div class="size-10 shrink-0">
              <img
                alt="Nebulizer Ultracare"
                class="h-full max-h-full rounded-lg object-contain"
                src="./images/search/product-1.jpg"
              />
            </div>
            <span
              class="hover:text-primary-main flex-1 text-left text-base font-medium text-gray-800 transition-colors"
            >
              Immunity booster
            </span>
          </a>
          <!-- Item 2 -->
          <a
            @click="searchQuery = 'Nebulizer Ultracare'; showDropdown = false;"
            class="flex cursor-pointer items-center gap-4 py-2 transition-colors duration-150 first:pt-0 last:pb-0"
            href="product-details-6.html"
          >
            <div class="size-10 shrink-0">
              <img
                alt="Nebulizer Ultracare"
                class="h-full max-h-full rounded-lg object-contain"
                src="./images/search/product-2.jpg"
              />
            </div>
            <span
              class="hover:text-primary-main flex-1 text-left text-base font-medium text-gray-800 transition-colors"
            >
              Immunity booster
            </span>
          </a>
          <!-- Item 3 -->
          <a
            @click="searchQuery = 'Nebulizer Ultracare'; showDropdown = false;"
            class="flex cursor-pointer items-center gap-4 py-2 transition-colors duration-150 first:pt-0 last:pb-0"
            href="product-details-6.html"
          >
            <div class="size-10 shrink-0">
              <img
                alt="Nebulizer Ultracare"
                class="h-full max-h-full rounded-lg object-contain"
                src="./images/search/product-3.jpg"
              />
            </div>
            <span
              class="hover:text-primary-main flex-1 text-left text-base font-medium text-gray-800 transition-colors"
            >
              Heart health supplements
            </span>
          </a>
          <!-- Item 4-->
          <a
            @click="searchQuery = 'Nebulizer Ultracare'; showDropdown = false;"
            class="flex cursor-pointer items-center gap-4 py-2 transition-colors duration-150 first:pt-0 last:pb-0"
            href="product-details-6.html"
          >
            <div class="size-10 shrink-0">
              <img
                alt="Nebulizer Ultracare"
                class="h-full max-h-full rounded-lg object-contain"
                src="./images/search/product-4.jpg"
              />
            </div>
            <span
              class="hover:text-primary-main flex-1 text-left text-base font-medium text-gray-800 transition-colors"
            >
              Protein powder for women
            </span>
          </a>
        </div>
      </div>
    </div>
  </div>
  <x-layout.header.cart-drawer-3 />
  <!-- Drawer overlay & container -->
  <div
    class="fixed inset-0 z-50 overflow-hidden"
    style="display: none"
    x-show="isDrawerOpen"
  >
    <!-- Backdrop Overlay -->
    <div
      @click="isDrawerOpen = false"
      class="absolute inset-0 bg-gray-900/50 backdrop-blur-sm transition-opacity"
      x-show="isDrawerOpen"
      x-transition:enter="transition ease-out duration-300"
      x-transition:enter-end="opacity-100"
      x-transition:enter-start="opacity-0"
      x-transition:leave="transition ease-in duration-200"
      x-transition:leave-end="opacity-0"
      x-transition:leave-start="opacity-100"
    ></div>
    <!-- Drawer Panel -->
    <div
      class="absolute inset-y-0 left-0 flex w-full max-w-[320px] flex-col bg-white"
      x-show="isDrawerOpen"
      x-transition:enter="transition ease-out duration-300 transform"
      x-transition:enter-end="translate-x-0"
      x-transition:enter-start="-translate-x-full"
      x-transition:leave="transition ease-in duration-200 transform"
      x-transition:leave-end="-translate-x-full"
      x-transition:leave-start="translate-x-0"
    >
      <!-- Header -->
      <div
        class="flex items-center justify-between border-b border-gray-300 px-5 py-4"
      >
        <a href="index.html">
          <img alt="Logo" class="w-32" src="./images/logo/logo-1-green.svg" />
        </a>
        <button
          @click="isDrawerOpen = false"
          class="flex size-9 items-center justify-center rounded-full bg-gray-100 text-gray-500 transition hover:bg-gray-200 hover:text-gray-900 focus:outline-none"
        >
          <svg
            class="size-5"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            viewbox="0 0 24 24"
            xmlns="http://www.w3.org/2000/svg"
          >
            <path
              d="M6 18L18 6M6 6l12 12"
              stroke-linecap="round"
              stroke-linejoin="round"
            ></path>
          </svg>
        </button>
      </div>
      <!-- Navigation Content -->
      <div
        class="flex-1 space-y-6 overflow-y-auto overscroll-contain px-5 py-4"
      >
        <nav class="space-y-1">
          <!-- Accordion 1: Home -->
          <div>
            <button
              :class="activeMenu === 'home' ? 'text-primary-main' : ''"
              @click="activeMenu = activeMenu === 'home' ? null : 'home'"
              class="text-gray-primary hover:text-primary-main flex w-full items-center justify-between border-b border-gray-300 py-3 text-base font-medium transition focus:outline-none"
            >
              <span>Home</span>
              <svg
                :class="activeMenu === 'home' ? 'rotate-180' : ''"
                class="size-4 transition-transform duration-200"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                viewbox="0 0 24 24"
                xmlns="http://www.w3.org/2000/svg"
              >
                <path
                  d="M19 9l-7 7-7-7"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                ></path>
              </svg>
            </button>
            <div
              class="grid grid-cols-2 gap-x-4 gap-y-2 border-b border-gray-300 py-2 pl-4"
              x-show="activeMenu === 'home'"
            >
              <a
                class="hover:text-primary-main block py-1 text-sm text-gray-600 transition"
                href="index.html"
                >Grocery V1</a
              >
              <a
                class="hover:text-primary-main block py-1 text-sm text-gray-600 transition"
                href="index-2.html"
                >Grocery V2</a
              >
              <a
                class="hover:text-primary-main block py-1 text-sm text-gray-600 transition"
                href="index-3.html"
                >Grocery V3</a
              >
              <a
                class="hover:text-primary-main block py-1 text-sm text-gray-600 transition"
                href="index-4.html"
                >Grocery V4</a
              >
              <a
                class="hover:text-primary-main block py-1 text-sm text-gray-600 transition"
                href="index-5.html"
                >Grocery V5</a
              >
              <a
                class="hover:text-primary-main block py-1 text-sm text-gray-600 transition"
                href="index-6.html"
                >Grocery V6</a
              >
              <a
                class="hover:text-primary-main block py-1 text-sm text-gray-600 transition"
                href="index-7.html"
                >Chocolate</a
              >
              <a
                class="hover:text-primary-main block py-1 text-sm text-gray-600 transition"
                href="index-8.html"
                >Bakery V1</a
              >
              <a
                class="hover:text-primary-main block py-1 text-sm text-gray-600 transition"
                href="index-9.html"
                >Bakery V2</a
              >
              <a
                class="hover:text-primary-main block py-1 text-sm text-gray-600 transition"
                href="index-10.html"
                >Grocery V7</a
              >
              <a
                class="hover:text-primary-main block py-1 text-sm text-gray-600 transition"
                href="index-11.html"
                >Coffee &amp; Tea</a
              >
              <a
                class="hover:text-primary-main block py-1 text-sm text-gray-600 transition"
                href="index-12.html"
                >Ice Cream</a
              >
              <a
                class="hover:text-primary-main block py-1 text-sm text-gray-600 transition"
                href="index-13.html"
                >Frozen Food</a
              >
              <a
                class="hover:text-primary-main block py-1 text-sm text-gray-600 transition"
                href="index-14.html"
                >Juice</a
              >
              <a
                class="hover:text-primary-main block py-1 text-sm text-gray-600 transition"
                href="index-15.html"
                >Sweets</a
              >
              <a
                class="hover:text-primary-main block py-1 text-sm text-gray-600 transition"
                href="index-16.html"
                >Energy Drink</a
              >
              <a
                class="hover:text-primary-main block py-1 text-sm text-gray-600 transition"
                href="index-17.html"
                >Honey</a
              >
              <a
                class="hover:text-primary-main block py-1 text-sm text-gray-600 transition"
                href="index-18.html"
                >Healthcare</a
              >
              <a
                class="hover:text-primary-main block py-1 text-sm text-gray-600 transition"
                href="index-19.html"
                >Fashion</a
              >
              <a
                class="hover:text-primary-main block py-1 text-sm text-gray-600 transition"
                href="index-20.html"
                >Electronic</a
              >
              <a
                class="hover:text-primary-main block py-1 text-sm text-gray-600 transition"
                href="index-21.html"
                >Beauty</a
              >
              <a
                class="hover:text-primary-main block py-1 text-sm text-gray-600 transition"
                href="index-22.html"
                >Leather Bag</a
              >
            </div>
          </div>
          <!-- Link: About Us -->
          <a
            class="text-gray-primary hover:text-primary-main block w-full border-b border-gray-300 py-3 text-base font-medium transition"
            href="about.html"
          >
            About Us
          </a>
          <!-- Accordion 2: Shop -->
          <div x-data="{ activeSub: null }">
            <button
              :class="activeMenu === 'shop' ? 'text-primary-main' : ''"
              @click="activeMenu = activeMenu === 'shop' ? null : 'shop'"
              class="text-gray-primary hover:text-primary-main flex w-full items-center justify-between border-b border-gray-300 py-3 text-base font-medium transition focus:outline-none"
            >
              <span>Shop</span>
              <svg
                :class="activeMenu === 'shop' ? 'rotate-180' : ''"
                class="size-4 transition-transform duration-200"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                viewbox="0 0 24 24"
                xmlns="http://www.w3.org/2000/svg"
              >
                <path
                  d="M19 9l-7 7-7-7"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                ></path>
              </svg>
            </button>
            <div
              class="space-y-3 border-b border-gray-300 py-2 pl-4"
              x-show="activeMenu === 'shop'"
            >
              <!-- Sub 1: Product Details -->
              <div>
                <button
                  :class="activeSub === 'prod' ? 'text-primary-main' : ''"
                  @click="activeSub = activeSub === 'prod' ? null : 'prod'"
                  class="hover:text-primary-main flex w-full items-center justify-between py-2 text-sm font-medium text-gray-700 focus:outline-none"
                >
                  <span>Product Details</span>
                  <svg
                    :class="activeSub === 'prod' ? 'rotate-180' : ''"
                    class="size-4 transition-transform duration-200"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    viewbox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg"
                  >
                    <path
                      d="M19 9l-7 7-7-7"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                    ></path>
                  </svg>
                </button>
                <div
                  class="ml-1 space-y-3 border-l border-gray-300 py-1 pl-3"
                  x-show="activeSub === 'prod'"
                >
                  <a
                    class="hover:text-primary-main block text-sm text-gray-600 transition"
                    href="product-details-6.html"
                    >Product Details V1</a
                  >
                  <a
                    class="hover:text-primary-main block text-sm text-gray-600 transition"
                    href="product-details-2.html"
                    >Product Details V2</a
                  >
                  <a
                    class="hover:text-primary-main block text-sm text-gray-600 transition"
                    href="product-details-3.html"
                    >Product Details V3</a
                  >
                  <a
                    class="hover:text-primary-main block text-sm text-gray-600 transition"
                    href="product-details-4.html"
                    >Product Details V4</a
                  >
                  <a
                    class="hover:text-primary-main block text-sm text-gray-600 transition"
                    href="product-details-5.html"
                    >Product Details V5</a
                  >
                  <a
                    class="hover:text-primary-main block text-sm text-gray-600 transition"
                    href="product-details-6.html"
                    >Product Details V6</a
                  >
                  <a
                    class="hover:text-primary-main block text-sm text-gray-600 transition"
                    href="product-details-7.html"
                    >Product Details V7</a
                  >
                  <a
                    class="hover:text-primary-main block text-sm text-gray-600 transition"
                    href="product-details-8.html"
                    >Product Details V8</a
                  >
                  <a
                    class="hover:text-primary-main block text-sm text-gray-600 transition"
                    href="product-details-9.html"
                    >Product Details V9</a
                  >
                  <a
                    class="hover:text-primary-main block text-sm text-gray-600 transition"
                    href="product-details-10.html"
                    >Product Details V10</a
                  >
                </div>
              </div>
              <!-- Sub 2: Wishlist -->
              <div>
                <button
                  :class="activeSub === 'wish' ? 'text-primary-main' : ''"
                  @click="activeSub = activeSub === 'wish' ? null : 'wish'"
                  class="hover:text-primary-main flex w-full items-center justify-between py-2 text-sm font-medium text-gray-700 focus:outline-none"
                >
                  <span>Shop - Wishlist</span>
                  <svg
                    :class="activeSub === 'wish' ? 'rotate-180' : ''"
                    class="size-4 transition-transform duration-200"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    viewbox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg"
                  >
                    <path
                      d="M19 9l-7 7-7-7"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                    ></path>
                  </svg>
                </button>
                <div
                  class="ml-1 space-y-3 border-l border-gray-300 py-1 pl-3"
                  x-show="activeSub === 'wish'"
                >
                  <a
                    class="hover:text-primary-main block text-sm text-gray-600 transition"
                    href="empty-wishlist-screen.html"
                    >Empty Wishlist Screen</a
                  >
                </div>
              </div>
              <!-- Sub 3: Cart -->
              <div>
                <button
                  :class="activeSub === 'cart' ? 'text-primary-main' : ''"
                  @click="activeSub = activeSub === 'cart' ? null : 'cart'"
                  class="hover:text-primary-main flex w-full items-center justify-between py-2 text-sm font-medium text-gray-700 focus:outline-none"
                >
                  <span>Shop - Cart</span>
                  <svg
                    :class="activeSub === 'cart' ? 'rotate-180' : ''"
                    class="size-4 transition-transform duration-200"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    viewbox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg"
                  >
                    <path
                      d="M19 9l-7 7-7-7"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                    ></path>
                  </svg>
                </button>
                <div
                  class="ml-1 space-y-3 border-l border-gray-300 py-1 pl-3"
                  x-show="activeSub === 'cart'"
                >
                  <a
                    class="hover:text-primary-main block text-sm text-gray-600 transition"
                    href="cart-multi-vendor.html"
                    >Cart Multi Vendor</a
                  >
                  <a
                    class="hover:text-primary-main block text-sm text-gray-600 transition"
                    href="cart-single-vendor.html"
                    >Cart Single Vendor</a
                  >
                  <a
                    class="hover:text-primary-main block text-sm text-gray-600 transition"
                    href="empty-cart-screen.html"
                    >Empty Cart Screen</a
                  >
                </div>
              </div>
              <!-- Sub 4: Checkout -->
              <div>
                <button
                  :class="activeSub === 'check' ? 'text-primary-main' : ''"
                  @click="activeSub = activeSub === 'check' ? null : 'check'"
                  class="hover:text-primary-main flex w-full items-center justify-between py-2 text-sm font-medium text-gray-700 focus:outline-none"
                >
                  <span>Shop - Checkout</span>
                  <svg
                    :class="activeSub === 'check' ? 'rotate-180' : ''"
                    class="size-4 transition-transform duration-200"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    viewbox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg"
                  >
                    <path
                      d="M19 9l-7 7-7-7"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                    ></path>
                  </svg>
                </button>
                <div
                  class="ml-1 space-y-3 border-l border-gray-300 py-1 pl-3"
                  x-show="activeSub === 'check'"
                >
                  <a
                    class="hover:text-primary-main block text-sm text-gray-600 transition"
                    href="checkout-1.html"
                    >Checkout V1</a
                  >
                  <a
                    class="hover:text-primary-main block text-sm text-gray-600 transition"
                    href="checkout-2.html"
                    >Checkout V2</a
                  >
                </div>
              </div>
              <!-- Direct: Order Success -->
              <a
                class="hover:text-primary-main block py-2 text-sm font-medium text-gray-700 transition"
                href="order-success.html"
                >Shop - Order Success</a
              >
              <!-- Direct: Compare -->
              <a
                class="hover:text-primary-main block py-2 text-sm font-medium text-gray-700 transition"
                href="compare-list.html"
                >Shop - Compare</a
              >
              <!-- Sub 5: Vendor -->
              <div>
                <button
                  @click="activeSub = activeSub === 'vend' ? null : 'vend'"
                  class="hover:text-primary-main text-primary-main text-primary flex w-full items-center justify-between py-2 text-sm font-medium focus:outline-none"
                >
                  <span>Shop - Vendor</span>
                  <svg
                    :class="activeSub === 'vend' ? 'rotate-180' : ''"
                    class="size-4 transition-transform duration-200"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    viewbox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg"
                  >
                    <path
                      d="M19 9l-7 7-7-7"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                    ></path>
                  </svg>
                </button>
                <div
                  class="ml-1 space-y-3 border-l border-gray-300 py-1 pl-3"
                  x-show="activeSub === 'vend'"
                >
                  <a
                    class="hover:text-primary-main block text-sm text-gray-600 transition"
                    href="vendor-account.html"
                    >Vendor Account</a
                  >
                  <a
                    class="hover:text-primary-main block text-sm text-gray-600 transition"
                    href="vendor-dashboard.html"
                    >Vendor Dashboard</a
                  >
                  <a
                    class="hover:text-primary-main block text-sm text-gray-600 transition"
                    href="vendor-grid.html"
                    >Vendor Grid</a
                  >
                  <a
                    class="hover:text-primary-main block text-sm text-gray-600 transition"
                    href="vendor-list.html"
                    >Vendor List</a
                  >
                  <a
                    class="hover:text-primary-main block text-sm text-gray-600 transition"
                    href="vendor-profile.html"
                    >Vendor Profile</a
                  >
                  <a
                    class="hover:text-primary-main block text-sm text-gray-600 transition"
                    href="vendor-left-sidebar-banner.html"
                    >Vendor Left Sidebar Banner</a
                  >
                  <a
                    class="hover:text-primary-main block text-sm text-gray-600 transition"
                    href="vendor-left-sidebar-top-banner.html"
                    >Vendor Left Sidebar Top Banner</a
                  >
                </div>
              </div>
            </div>
          </div>
          <!-- Accordion 3: Sellers -->
          <div>
            <button
              :class="activeMenu === 'sellers' ? 'text-primary-main' : ''"
              @click="activeMenu = activeMenu === 'sellers' ? null : 'sellers'"
              class="text-gray-primary hover:text-primary-main flex w-full items-center justify-between border-b border-gray-300 py-3 text-base font-medium transition focus:outline-none"
            >
              <span>Sellers</span>
              <svg
                :class="activeMenu === 'sellers' ? 'rotate-180' : ''"
                class="size-4 transition-transform duration-200"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                viewbox="0 0 24 24"
                xmlns="http://www.w3.org/2000/svg"
              >
                <path
                  d="M19 9l-7 7-7-7"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                ></path>
              </svg>
            </button>
            <div
              class="space-y-3 border-b border-gray-300 py-2 pl-4"
              x-show="activeMenu === 'sellers'"
            >
              <a
                class="hover:text-primary-main block py-1 text-sm text-gray-600 transition"
                href="seller-grid.html"
                >Seller Grid</a
              >
              <a
                class="hover:text-primary-main block py-1 text-sm text-gray-600 transition"
                href="seller-list.html"
                >Seller List</a
              >
            </div>
          </div>
          <!-- Accordion 4: Mega Menu -->
          <div x-data="{ activeSub: null }">
            <button
              :class="activeMenu === 'mega' ? 'text-primary-main' : ''"
              @click="activeMenu = activeMenu === 'mega' ? null : 'mega'"
              class="text-gray-primary hover:text-primary-main flex w-full items-center justify-between border-b border-gray-300 py-3 text-base font-medium transition focus:outline-none"
            >
              <span>Mega Menu</span>
              <svg
                :class="activeMenu === 'mega' ? 'rotate-180' : ''"
                class="size-4 transition-transform duration-200"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                viewbox="0 0 24 24"
                xmlns="http://www.w3.org/2000/svg"
              >
                <path
                  d="M19 9l-7 7-7-7"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                ></path>
              </svg>
            </button>
            <div
              class="space-y-3 border-b border-gray-300 py-2 pl-4"
              x-show="activeMenu === 'mega'"
            >
              <!-- Sub 1: Grid -->
              <div>
                <button
                  :class="activeSub === 'grid' ? 'text-primary-main' : ''"
                  @click="activeSub = activeSub === 'grid' ? null : 'grid'"
                  class="hover:text-primary-main flex w-full items-center justify-between py-2 text-sm font-medium text-gray-700 focus:outline-none"
                >
                  <span>Grid</span>
                  <svg
                    :class="activeSub === 'grid' ? 'rotate-180' : ''"
                    class="size-4 transition-transform duration-200"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    viewbox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg"
                  >
                    <path
                      d="M19 9l-7 7-7-7"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                    ></path>
                  </svg>
                </button>
                <div
                  class="ml-1 space-y-3 border-l border-gray-300 py-1 pl-3"
                  x-show="activeSub === 'grid'"
                >
                  <a
                    class="hover:text-primary-main block text-sm text-gray-600 transition"
                    href="left-sidebar-1-column.html"
                    >1 Column (Left Filter)</a
                  >
                  <a
                    class="hover:text-primary-main block text-sm text-gray-600 transition"
                    href="left-sidebar-2-column.html"
                    >2 Columns (Left Filter)</a
                  >
                  <a
                    class="hover:text-primary-main block text-sm text-gray-600 transition"
                    href="left-sidebar-3-column.html"
                    >3 Columns (Left Filter)</a
                  >
                  <a
                    class="hover:text-primary-main block text-sm text-gray-600 transition"
                    href="left-sidebar-4-column.html"
                    >4 Columns (Left Filter)</a
                  >
                </div>
              </div>
              <!-- Sub 2: Grid With Banner -->
              <div>
                <button
                  :class="activeSub === 'banner' ? 'text-primary-main' : ''"
                  @click="activeSub = activeSub === 'banner' ? null : 'banner'"
                  class="hover:text-primary-main flex w-full items-center justify-between py-2 text-sm font-medium text-gray-700 focus:outline-none"
                >
                  <span>Grid With Banner</span>
                  <svg
                    :class="activeSub === 'banner' ? 'rotate-180' : ''"
                    class="size-4 transition-transform duration-200"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    viewbox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg"
                  >
                    <path
                      d="M19 9l-7 7-7-7"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                    ></path>
                  </svg>
                </button>
                <div
                  class="ml-1 space-y-3 border-l border-gray-300 py-1 pl-3"
                  x-show="activeSub === 'banner'"
                >
                  <a
                    class="hover:text-primary-main block text-sm text-gray-600 transition"
                    href="banner-with-left-sidebar-1-column.html"
                    >1 Column (Left Filter)</a
                  >
                  <a
                    class="hover:text-primary-main block text-sm text-gray-600 transition"
                    href="banner-with-left-sidebar-2-column.html"
                    >2 Columns (Left Filter)</a
                  >
                  <a
                    class="hover:text-primary-main block text-sm text-gray-600 transition"
                    href="banner-with-left-sidebar-3-column.html"
                    >3 Columns (Left Filter)</a
                  >
                  <a
                    class="hover:text-primary-main block text-sm text-gray-600 transition"
                    href="banner-with-left-sidebar-4-column.html"
                    >4 Columns (Left Filter)</a
                  >
                </div>
              </div>
              <!-- Sub 3: Full Width -->
              <div>
                <button
                  :class="activeSub === 'full' ? 'text-primary-main' : ''"
                  @click="activeSub = activeSub === 'full' ? null : 'full'"
                  class="hover:text-primary-main flex w-full items-center justify-between py-2 text-sm font-medium text-gray-700 focus:outline-none"
                >
                  <span>Full Width Layout</span>
                  <svg
                    :class="activeSub === 'full' ? 'rotate-180' : ''"
                    class="size-4 transition-transform duration-200"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    viewbox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg"
                  >
                    <path
                      d="M19 9l-7 7-7-7"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                    ></path>
                  </svg>
                </button>
                <div
                  class="ml-1 space-y-3 border-l border-gray-300 py-1 pl-3"
                  x-show="activeSub === 'full'"
                >
                  <a
                    class="hover:text-primary-main block text-sm text-gray-600 transition"
                    href="full-width-banner-with-1-col.html"
                    >Grid - 1 Column (Banner)</a
                  >
                  <a
                    class="hover:text-primary-main block text-sm text-gray-600 transition"
                    href="full-width-banner-with-2-col.html"
                    >Grid - 2 Columns (Banner)</a
                  >
                  <a
                    class="hover:text-primary-main block text-sm text-gray-600 transition"
                    href="full-width-banner-with-3-col.html"
                    >Grid - 3 Columns (Banner)</a
                  >
                  <a
                    class="hover:text-primary-main block text-sm text-gray-600 transition"
                    href="full-width-banner-with-4-col.html"
                    >Grid - 4 Columns (Banner)</a
                  >
                  <a
                    class="hover:text-primary-main block text-sm text-gray-600 transition"
                    href="full-width-banner-with-5-col.html"
                    >Grid - 5 Columns (Banner)</a
                  >
                </div>
              </div>
              <!-- Sub 4: Horizontal Filter -->
              <div>
                <button
                  :class="activeSub === 'horiz' ? 'text-primary-main' : ''"
                  @click="activeSub = activeSub === 'horiz' ? null : 'horiz'"
                  class="hover:text-primary-main flex w-full items-center justify-between py-2 text-sm font-medium text-gray-700 focus:outline-none"
                >
                  <span>Horizontal Filter</span>
                  <svg
                    :class="activeSub === 'horiz' ? 'rotate-180' : ''"
                    class="size-4 transition-transform duration-200"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    viewbox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg"
                  >
                    <path
                      d="M19 9l-7 7-7-7"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                    ></path>
                  </svg>
                </button>
                <div
                  class="ml-1 space-y-3 border-l border-gray-300 py-1 pl-3"
                  x-show="activeSub === 'horiz'"
                >
                  <a
                    class="hover:text-primary-main block text-sm text-gray-600 transition"
                    href="horizontal-filter-col-1.html"
                    >Grid - 1 Column</a
                  >
                  <a
                    class="hover:text-primary-main block text-sm text-gray-600 transition"
                    href="horizontal-filter-col-3.html"
                    >Grid - 3 Columns</a
                  >
                  <a
                    class="hover:text-primary-main block text-sm text-gray-600 transition"
                    href="horizontal-filter-col-4.html"
                    >Grid - 4 Columns</a
                  >
                  <a
                    class="hover:text-primary-main block text-sm text-gray-600 transition"
                    href="horizontal-filter-col-5.html"
                    >Grid - 5 Columns</a
                  >
                </div>
              </div>
              <!-- Sub 5: Top Banner -->
              <div>
                <button
                  :class="activeSub === 'top' ? 'text-primary-main' : ''"
                  @click="activeSub = activeSub === 'top' ? null : 'top'"
                  class="hover:text-primary-main flex w-full items-center justify-between py-2 text-sm font-medium text-gray-700 focus:outline-none"
                >
                  <span>Top Banner</span>
                  <svg
                    :class="activeSub === 'top' ? 'rotate-180' : ''"
                    class="size-4 transition-transform duration-200"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    viewbox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg"
                  >
                    <path
                      d="M19 9l-7 7-7-7"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                    ></path>
                  </svg>
                </button>
                <div
                  class="ml-1 space-y-3 border-l border-gray-300 py-1 pl-3"
                  x-show="activeSub === 'top'"
                >
                  <a
                    class="hover:text-primary-main block text-sm text-gray-600 transition"
                    href="top-banner-with-1-col.html"
                    >Grid - 1 Column</a
                  >
                  <a
                    class="hover:text-primary-main block text-sm text-gray-600 transition"
                    href="top-banner-with-2-col.html"
                    >Grid - 2 Columns</a
                  >
                  <a
                    class="hover:text-primary-main block text-sm text-gray-600 transition"
                    href="top-banner-with-3-col.html"
                    >Grid - 3 Columns</a
                  >
                  <a
                    class="hover:text-primary-main block text-sm text-gray-600 transition"
                    href="top-banner-with-4-col.html"
                    >Grid - 4 Columns</a
                  >
                </div>
              </div>
            </div>
          </div>
          <!-- Accordion 5: Pages -->
          <div x-data="{ activeSub: null }">
            <button
              :class="activeMenu === 'pages' ? 'text-primary-main' : ''"
              @click="activeMenu = activeMenu === 'pages' ? null : 'pages'"
              class="text-gray-primary hover:text-primary-main flex w-full items-center justify-between border-b border-gray-300 py-3 text-base font-medium transition focus:outline-none"
            >
              <span>Pages</span>
              <svg
                :class="activeMenu === 'pages' ? 'rotate-180' : ''"
                class="size-4 transition-transform duration-200"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                viewbox="0 0 24 24"
                xmlns="http://www.w3.org/2000/svg"
              >
                <path
                  d="M19 9l-7 7-7-7"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                ></path>
              </svg>
            </button>
            <div
              class="space-y-3 border-b border-gray-300 py-2 pl-4"
              x-show="activeMenu === 'pages'"
            >
              <!-- Direct: About Us -->
              <a
                class="hover:text-primary-main block py-2 text-sm font-medium text-gray-700 transition"
                href="about.html"
                >About Us</a
              >
              <!-- Direct: Contact Us -->
              <a
                class="hover:text-primary-main block py-2 text-sm font-medium text-gray-700 transition"
                href="contact.html"
                >Contact Us</a
              >
              <!-- Direct: FAQ -->
              <a
                class="hover:text-primary-main block py-2 text-sm font-medium text-gray-700 transition"
                href="faq.html"
                >FAQ</a
              >
              <!-- Sub 1: Authentication -->
              <div>
                <button
                  :class="activeSub === 'auth' ? 'text-primary-main' : ''"
                  @click="activeSub = activeSub === 'auth' ? null : 'auth'"
                  class="hover:text-primary-main flex w-full items-center justify-between py-2 text-sm font-medium text-gray-700 focus:outline-none"
                >
                  <span>Authentication</span>
                  <svg
                    :class="activeSub === 'auth' ? 'rotate-180' : ''"
                    class="size-4 transition-transform duration-200"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    viewbox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg"
                  >
                    <path
                      d="M19 9l-7 7-7-7"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                    ></path>
                  </svg>
                </button>
                <div
                  class="ml-1 space-y-3 border-l border-gray-300 py-1 pl-3"
                  x-show="activeSub === 'auth'"
                >
                  <button
                    @click="isDrawerOpen = false; $dispatch('open-signin')"
                    class="hover:text-primary-main block w-full cursor-pointer text-left text-sm text-gray-600 transition"
                  >
                    Sign In
                  </button>
                  <a
                    class="hover:text-primary-main block text-sm text-gray-600 transition"
                    href="signup.html"
                    >Sign Up</a
                  >
                  <a
                    class="hover:text-primary-main block text-sm text-gray-600 transition"
                    href="forgot-password.html"
                    >Forgot Password</a
                  >
                  <a
                    class="hover:text-primary-main block text-sm text-gray-600 transition"
                    href="otp-verification.html"
                    >OTP Verification</a
                  >
                  <a
                    class="hover:text-primary-main block text-sm text-gray-600 transition"
                    href="password-lost.html"
                    >Password Lost</a
                  >
                  <a
                    class="hover:text-primary-main block text-sm text-gray-600 transition"
                    href="password-reset.html"
                    >Password Reset</a
                  >
                  <a
                    class="hover:text-primary-main block text-sm text-gray-600 transition"
                    href="password-reset-success.html"
                    >Password Reset Success</a
                  >
                </div>
              </div>
              <!-- Sub 2: User Dashboard -->
              <div>
                <button
                  :class="activeSub === 'dash' ? 'text-primary-main' : ''"
                  @click="activeSub = activeSub === 'dash' ? null : 'dash'"
                  class="hover:text-primary-main flex w-full items-center justify-between py-2 text-sm font-medium text-gray-700 focus:outline-none"
                >
                  <span>User Dashboard</span>
                  <svg
                    :class="activeSub === 'dash' ? 'rotate-180' : ''"
                    class="size-4 transition-transform duration-200"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    viewbox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg"
                  >
                    <path
                      d="M19 9l-7 7-7-7"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                    ></path>
                  </svg>
                </button>
                <div
                  class="ml-1 space-y-3 border-l border-gray-300 py-1 pl-3"
                  x-show="activeSub === 'dash'"
                >
                  <a
                    class="hover:text-primary-main block text-sm text-gray-600 transition"
                    href="user-dashboard.html"
                    >User Dashboard</a
                  >
                  <a
                    class="hover:text-primary-main block text-sm text-gray-600 transition"
                    href="empty-address-screen.html"
                    >Empty Address Screen</a
                  >
                  <a
                    class="hover:text-primary-main block text-sm text-gray-600 transition"
                    href="empty-order-history-screen.html"
                    >Empty Order History</a
                  >
                </div>
              </div>
              <!-- Sub 3: Policies -->
              <div>
                <button
                  :class="activeSub === 'policy' ? 'text-primary-main' : ''"
                  @click="activeSub = activeSub === 'policy' ? null : 'policy'"
                  class="hover:text-primary-main flex w-full items-center justify-between py-2 text-sm font-medium text-gray-700 focus:outline-none"
                >
                  <span>Policies</span>
                  <svg
                    :class="activeSub === 'policy' ? 'rotate-180' : ''"
                    class="size-4 transition-transform duration-200"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    viewbox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg"
                  >
                    <path
                      d="M19 9l-7 7-7-7"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                    ></path>
                  </svg>
                </button>
                <div
                  class="ml-1 space-y-3 border-l border-gray-300 py-1 pl-3"
                  x-show="activeSub === 'policy'"
                >
                  <a
                    class="hover:text-primary-main block text-sm text-gray-600 transition"
                    href="privacy-policy.html"
                    >Privacy Policy</a
                  >
                  <a
                    class="hover:text-primary-main block text-sm text-gray-600 transition"
                    href="return-policy.html"
                    >Return Policy</a
                  >
                  <a
                    class="hover:text-primary-main block text-sm text-gray-600 transition"
                    href="term-and-conditions.html"
                    >Terms &amp; Conditions</a
                  >
                </div>
              </div>
              <!-- Sub 4: Utility -->
              <div>
                <button
                  :class="activeSub === 'util' ? 'text-primary-main' : ''"
                  @click="activeSub = activeSub === 'util' ? null : 'util'"
                  class="hover:text-primary-main flex w-full items-center justify-between py-2 text-sm font-medium text-gray-700 focus:outline-none"
                >
                  <span>Utility Pages</span>
                  <svg
                    :class="activeSub === 'util' ? 'rotate-180' : ''"
                    class="size-4 transition-transform duration-200"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    viewbox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg"
                  >
                    <path
                      d="M19 9l-7 7-7-7"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                    ></path>
                  </svg>
                </button>
                <div
                  class="ml-1 space-y-3 border-l border-gray-300 py-1 pl-3"
                  x-show="activeSub === 'util'"
                >
                  <a
                    class="hover:text-primary-main block text-sm text-gray-600 transition"
                    href="404.html"
                    >404 Error</a
                  >
                  <a
                    class="hover:text-primary-main block text-sm text-gray-600 transition"
                    href="coming-soon.html"
                    >Coming Soon</a
                  >
                </div>
              </div>
            </div>
          </div>
          <!-- Accordion 6: Blog -->
          <div>
            <button
              :class="activeMenu === 'blog' ? 'text-primary-main' : ''"
              @click="activeMenu = activeMenu === 'blog' ? null : 'blog'"
              class="text-gray-primary hover:text-primary-main flex w-full items-center justify-between border-b border-gray-300 py-3 text-base font-medium transition focus:outline-none"
            >
              <span>Blog</span>
              <svg
                :class="activeMenu === 'blog' ? 'rotate-180' : ''"
                class="size-4 transition-transform duration-200"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                viewbox="0 0 24 24"
                xmlns="http://www.w3.org/2000/svg"
              >
                <path
                  d="M19 9l-7 7-7-7"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                ></path>
              </svg>
            </button>
            <div
              class="space-y-1.5 border-b border-gray-300 py-2 pl-4"
              x-show="activeMenu === 'blog'"
            >
              <a
                class="hover:text-primary-main block py-1 text-sm text-gray-600 transition"
                href="blog-grid.html"
                >Blog Grid</a
              >
              <a
                class="hover:text-primary-main block py-1 text-sm text-gray-600 transition"
                href="blog-list.html"
                >Blog List</a
              >
              <a
                class="hover:text-primary-main block py-1 text-sm text-gray-600 transition"
                href="blog-details.html"
                >Blog Details</a
              >
            </div>
          </div>
          <!-- Link: Contact -->
          <a
            class="text-gray-primary hover:text-primary-main block w-full border-b border-gray-300 py-3.5 text-base font-medium transition"
            href="contact.html"
          >
            Contact
          </a>
        </nav>
        <!-- Log In / Contact Details Card -->
        <div
          class="shadow-light space-y-4 rounded-2xl border border-gray-300 bg-white p-5"
        >
          <!-- Log In -->
          <button
            @click="isDrawerOpen = false; $dispatch('open-signin')"
            class="group flex w-full cursor-pointer items-center gap-4 text-left focus:outline-none"
          >
            <span
              class="bg-primary-main text-success-light flex size-11 shrink-0 items-center justify-center rounded-full"
            >
              <svg
                class="size-5"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
                viewbox="0 0 24 24"
                xmlns="http://www.w3.org/2000/svg"
              >
                <path
                  d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                ></path>
              </svg>
            </span>
            <span
              class="group-hover:text-primary-main text-base font-medium text-gray-700 transition"
              >Log in / Sign Up</span
            >
          </button>
          <!-- Hotline -->
          <div class="flex items-center gap-4">
            <span
              class="bg-primary-main text-success-light flex size-11 shrink-0 items-center justify-center rounded-full"
            >
              <svg
                fill="none"
                height="24"
                viewbox="0 0 24 24"
                width="24"
                xmlns="http://www.w3.org/2000/svg"
              >
                <path
                  d="M17 10.8045C17 10.4588 17 10.286 17.052 10.132C17.2032 9.68444 17.6018 9.51076 18.0011 9.32888C18.45 9.12442 18.6744 9.02219 18.8968 9.0042C19.1493 8.98378 19.4022 9.03818 19.618 9.15929C19.9041 9.31984 20.1036 9.62493 20.3079 9.87302C21.2513 11.0188 21.7229 11.5918 21.8955 12.2236C22.0348 12.7334 22.0348 13.2666 21.8955 13.7764C21.6438 14.6979 20.8485 15.4704 20.2598 16.1854C19.9587 16.5511 19.8081 16.734 19.618 16.8407C19.4022 16.9618 19.1493 17.0162 18.8968 16.9958C18.6744 16.9778 18.45 16.8756 18.0011 16.6711C17.6018 16.4892 17.2032 16.3156 17.052 15.868C17 15.714 17 15.5412 17 15.1955V10.8045Z"
                  stroke="currentColor"
                  stroke-width="1.5"
                ></path>
                <path
                  d="M7 10.8044C7 10.3691 6.98778 9.97796 6.63591 9.67196C6.50793 9.56065 6.33825 9.48337 5.99891 9.3288C5.55001 9.12434 5.32556 9.02211 5.10316 9.00412C4.43591 8.95016 4.07692 9.40556 3.69213 9.87294C2.74875 11.0188 2.27706 11.5917 2.10446 12.2235C1.96518 12.7333 1.96518 13.2665 2.10446 13.7764C2.3562 14.6979 3.15152 15.4703 3.74021 16.1853C4.11129 16.636 4.46577 17.0473 5.10316 16.9957C5.32556 16.9777 5.55001 16.8755 5.99891 16.671C6.33825 16.5165 6.50793 16.4392 6.63591 16.3279C6.98778 16.0219 7 15.6307 7 15.1955V10.8044Z"
                  stroke="currentColor"
                  stroke-width="1.5"
                ></path>
                <path
                  d="M5 9C5 5.68629 8.13401 3 12 3C15.866 3 19 5.68629 19 9"
                  stroke="currentColor"
                  stroke-linecap="square"
                  stroke-linejoin="round"
                  stroke-width="1.5"
                ></path>
                <path
                  d="M19 17V17.8C19 19.5673 17.2091 21 15 21H13"
                  stroke="currentColor"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="1.5"
                ></path>
              </svg>
            </span>
            <span class="text-base font-medium text-gray-700">888-777-999</span>
          </div>
        </div>
        <!-- Follow Us Section -->
        <div class="space-y-3 pb-6">
          <h4 class="text-gray-primary text-base font-bold">Follow us</h4>
          <div class="flex items-center gap-4">
            <a href="#">
              <svg
                fill="none"
                height="24"
                viewbox="0 0 24 24"
                width="24"
                xmlns="http://www.w3.org/2000/svg"
              >
                <path
                  d="M2.5 12C2.5 7.52166 2.5 5.28249 3.89124 3.89124C5.28249 2.5 7.52166 2.5 12 2.5C16.4783 2.5 18.7175 2.5 20.1088 3.89124C21.5 5.28249 21.5 7.52166 21.5 12C21.5 16.4783 21.5 18.7175 20.1088 20.1088C18.7175 21.5 16.4783 21.5 12 21.5C7.52166 21.5 5.28249 21.5 3.89124 20.1088C2.5 18.7175 2.5 16.4783 2.5 12Z"
                  stroke="#212529"
                  stroke-linejoin="round"
                  stroke-width="1.5"
                ></path>
                <path
                  d="M17 8.75C17.4142 8.75 17.75 8.41421 17.75 8C17.75 7.58579 17.4142 7.25 17 7.25V8V8.75ZM16 8V8.75V8ZM11.25 21.5C11.25 21.9142 11.5858 22.25 12 22.25C12.4142 22.25 12.75 21.9142 12.75 21.5H12H11.25ZM10 13.25C9.58579 13.25 9.25 13.5858 9.25 14C9.25 14.4142 9.58579 14.75 10 14.75V14V13.25ZM15 14.75C15.4142 14.75 15.75 14.4142 15.75 14C15.75 13.5858 15.4142 13.25 15 13.25V14V14.75ZM17 8V7.25H16V8V8.75H17V8ZM12 12H11.25V21.5H12H12.75V12H12ZM16 8V7.25C15.0784 7.25 14.3117 7.24841 13.7055 7.32991C13.0777 7.41432 12.5109 7.59999 12.0555 8.05546L12.5858 8.58579L13.1161 9.11612C13.2464 8.9858 13.4439 8.87858 13.9054 8.81654C14.3884 8.75159 15.036 8.75 16 8.75V8ZM12 12H12.75C12.75 11.036 12.7516 10.3884 12.8165 9.90539C12.8786 9.44393 12.9858 9.24643 13.1161 9.11612L12.5858 8.58579L12.0555 8.05546C11.6 8.51093 11.4143 9.07773 11.3299 9.70552C11.2484 10.3117 11.25 11.0784 11.25 12H12ZM10 14V14.75H15V14V13.25H10V14Z"
                  fill="#212529"
                ></path>
              </svg>
            </a>
            <a href="#">
              <svg
                fill="none"
                height="24"
                viewbox="0 0 24 24"
                width="24"
                xmlns="http://www.w3.org/2000/svg"
              >
                <path
                  d="M3 21L10.5484 13.4516M10.5484 13.4516L3 3H8L13.4516 10.5484M10.5484 13.4516L16 21H21L13.4516 10.5484M21 3L13.4516 10.5484"
                  stroke="#212529"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="1.5"
                ></path>
              </svg>
            </a>
            <a href="#">
              <svg
                fill="none"
                height="24"
                viewbox="0 0 24 24"
                width="24"
                xmlns="http://www.w3.org/2000/svg"
              >
                <path
                  d="M2.5 12C2.5 7.52166 2.5 5.28249 3.89124 3.89124C5.28249 2.5 7.52166 2.5 12 2.5C16.4783 2.5 18.7175 2.5 20.1088 3.89124C21.5 5.28249 21.5 7.52166 21.5 12C21.5 16.4783 21.5 18.7175 20.1088 20.1088C18.7175 21.5 16.4783 21.5 12 21.5C7.52166 21.5 5.28249 21.5 3.89124 20.1088C2.5 18.7175 2.5 16.4783 2.5 12Z"
                  stroke="#212529"
                  stroke-linejoin="round"
                  stroke-width="1.5"
                ></path>
                <path
                  d="M16.5 12C16.5 14.4853 14.4853 16.5 12 16.5C9.51472 16.5 7.5 14.4853 7.5 12C7.5 9.51472 9.51472 7.5 12 7.5C14.4853 7.5 16.5 9.51472 16.5 12Z"
                  stroke="#212529"
                  stroke-width="1.5"
                ></path>
                <path
                  d="M17.5078 6.5L17.4988 6.5"
                  stroke="#212529"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                ></path>
              </svg>
            </a>
            <a href="#">
              <svg
                fill="none"
                height="24"
                viewbox="0 0 24 24"
                width="24"
                xmlns="http://www.w3.org/2000/svg"
              >
                <path
                  d="M7 10V17"
                  stroke="#212529"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="1.5"
                ></path>
                <path
                  d="M11 13V17M11 13C11 11.3431 12.3431 10 14 10C15.6569 10 17 11.3431 17 13V17M11 13V10"
                  stroke="#212529"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="1.5"
                ></path>
                <path
                  d="M7.00801 7L6.99902 7"
                  stroke="#212529"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                ></path>
                <path
                  d="M2.5 12C2.5 7.52166 2.5 5.28249 3.89124 3.89124C5.28249 2.5 7.52166 2.5 12 2.5C16.4783 2.5 18.7175 2.5 20.1088 3.89124C21.5 5.28249 21.5 7.52166 21.5 12C21.5 16.4783 21.5 18.7175 20.1088 20.1088C18.7175 21.5 16.4783 21.5 12 21.5C7.52166 21.5 5.28249 21.5 3.89124 20.1088C2.5 18.7175 2.5 16.4783 2.5 12Z"
                  stroke="#212529"
                  stroke-linejoin="round"
                  stroke-width="1.5"
                ></path>
              </svg>
            </a>
            <a href="#">
              <svg
                fill="none"
                height="24"
                viewbox="0 0 24 24"
                width="24"
                xmlns="http://www.w3.org/2000/svg"
              >
                <path
                  d="M12 11L8 21"
                  stroke="#212529"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="1.5"
                ></path>
                <path
                  d="M9.97368 16.5724C10.5931 16.8473 11.2787 17 12 17C14.7614 17 17 14.7614 17 12C17 9.23858 14.7614 7 12 7C9.23858 7 7 9.23858 7 12C7 12.9108 7.24367 13.7646 7.66921 14.5"
                  stroke="#212529"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="1.5"
                ></path>
                <circle
                  cx="12"
                  cy="12"
                  r="10"
                  stroke="#212529"
                  stroke-width="1.5"
                ></circle>
              </svg>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
