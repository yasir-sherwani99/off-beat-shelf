<div
  class="hidden w-full border-b border-dashed border-gray-300 bg-white py-4 xl:block"
  x-data=""
>
  <div class="custom-container">
    <div class="flex items-center justify-between gap-5">
      <a class="shrink-0" href="index.html">
        <img alt="" src="./images/logo/logo-green.svg" />
      </a>
      <div class="hidden xl:flex">
        <div
          @click.outside="showDropdown = false"
          class="relative w-[647px]"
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
            <p class="text-gray-primary mb-4 text-base font-medium">
              Recommended
            </p>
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
      <div class="hidden gap-6 sm:flex" x-data="{ cartOpen: false }">
        <!-- Account Submenu -->
        <div class="group relative">
          <button
            class="flex cursor-pointer items-center gap-4 text-left focus:outline-none"
          >
            <div
              class="inline-flex size-12 shrink-0 items-center justify-center rounded-full"
            >
              <img
                alt=""
                class="size-12 rounded-full"
                src="./images/avatar.png"
              />
            </div>
            <div>
              <span
                class="text-gray-secondary flex items-center justify-between text-sm"
              >
                Hello
                <svg
                  class="transition-transform duration-200 group-hover:rotate-180"
                  fill="none"
                  height="20"
                  viewbox="0 0 20 20"
                  width="20"
                  xmlns="http://www.w3.org/2000/svg"
                >
                  <path
                    d="M5 7.5L9.29289 11.7929C9.62623 12.1262 9.79289 12.2929 10 12.2929C10.2071 12.2929 10.3738 12.1262 10.7071 11.7929L15 7.5"
                    stroke="currentColor"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                  ></path>
                </svg>
              </span>
              <span class="text-gray-primary block text-base">Alexa Smith</span>
            </div>
          </button>
          <!-- Dropdown Submenu -->
          <div
            class="shadow-light invisible absolute top-full right-0 z-50 mt-2 w-52 rounded-2xl border border-gray-300 bg-white p-3 opacity-0 transition-all duration-300 group-hover:visible group-hover:opacity-100"
          >
            <ul class="space-y-1">
              <li>
                <a
                  class="hover:bg-primary-main/10 hover:text-primary-main text-gray-secondary block w-full cursor-pointer rounded-lg px-4 py-2 text-left text-sm font-medium transition"
                  href="top-banner-with-1-col.html"
                >
                  User Dashboard
                </a>
              </li>
              <li>
                <a
                  class="hover:bg-primary-main/10 hover:text-primary-main text-gray-secondary block w-full cursor-pointer rounded-lg px-4 py-2 text-left text-sm font-medium transition"
                  href="top-banner-with-1-col.html"
                >
                  Vendor Dashboard
                </a>
              </li>
            </ul>
          </div>
        </div>
        <div @click="cartOpen = true" class="flex items-center gap-4 cursor-pointer">
          <div
            class="bg-warning-light text-gray-secondary inline-flex size-12 shrink-0 items-center justify-center rounded-full"
          >
            <svg
              fill="none"
              height="24"
              viewbox="0 0 24 24"
              width="24"
              xmlns="http://www.w3.org/2000/svg"
            >
              <path
                d="M8 16L16.7201 15.2733C19.4486 15.046 20.0611 14.45 20.3635 11.7289L21 6"
                stroke="currentColor"
                stroke-linecap="round"
                stroke-width="1.5"
              ></path>
              <path
                d="M6 6L22 6"
                stroke="currentColor"
                stroke-linecap="round"
                stroke-width="1.5"
              ></path>
              <circle
                cx="6"
                cy="20"
                r="2"
                stroke="currentColor"
                stroke-width="1.5"
              ></circle>
              <circle
                cx="17"
                cy="20"
                r="2"
                stroke="currentColor"
                stroke-width="1.5"
              ></circle>
              <path
                d="M8 20L15 20"
                stroke="currentColor"
                stroke-linecap="round"
                stroke-width="1.5"
              ></path>
              <path
                d="M2 2L2.966 2C3.91068 2 4.73414 2.62459 4.96326 3.51493L7.93852 15.0765C8.08887 15.6608 7.9602 16.2797 7.58824 16.7616L6.63213 18"
                stroke="currentColor"
                stroke-linecap="round"
                stroke-width="1.5"
              ></path>
            </svg>
          </div>
          <div>
            <span class="text-gray-secondary block text-sm">Cart</span>
            <span class="text-gray-primary block text-base">0- Items</span>
          </div>
        </div>
        <include src="./cart-drawer-4.html"></include>
      </div>
    </div>
  </div>
</div>
