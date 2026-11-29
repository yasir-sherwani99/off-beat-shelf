<div class="border-b border-gray-300">
  <div
    class="mx-auto hidden w-full max-w-[1920px] px-5 py-4 xl:block xl:px-7.5"
  >
    <div class="flex items-center justify-between gap-5">
      <a class="shrink-0" href="index.html">
        <img alt="Off Beat Shelf" src="{{ asset('theme/images/logo/logo-1-green.svg') }}" />
      </a>
      <div class="hidden xl:flex">
        <div
          @click.outside="showDropdown = false"
          class="relative xl:w-[500px] 2xl:w-[647px]"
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
      <div class="hidden gap-6 sm:flex">
        <div class="flex items-center gap-4">
          <div
            class="bg-primary-main text-success-light inline-flex size-12 shrink-0 items-center justify-center rounded-full"
          >
            <svg
              fill="none"
              height="24"
              viewbox="0 0 24 24"
              width="24"
              xmlns="http://www.w3.org/2000/svg"
            >
              <path
                d="M19.4626 3.99415C16.7809 2.34923 14.4404 3.01211 13.0344 4.06801C12.4578 4.50096 12.1696 4.71743 12 4.71743C11.8304 4.71743 11.5422 4.50096 10.9656 4.06801C9.55962 3.01211 7.21909 2.34923 4.53744 3.99415C1.01807 6.15294 0.221721 13.2749 8.33953 19.2834C9.88572 20.4278 10.6588 21 12 21C13.3412 21 14.1143 20.4278 15.6605 19.2834C23.7783 13.2749 22.9819 6.15294 19.4626 3.99415Z"
                stroke="currentColor"
                stroke-linecap="round"
                stroke-width="1.5"
              ></path>
            </svg>
          </div>
          <div>
            <span class="text-gray-secondary block text-sm">Wishlist</span>
            <span class="text-gray-primary block text-base">0- Items</span>
          </div>
        </div>
        <!-- Account Submenu -->
        <div class="group relative">
          <button
            class="flex cursor-pointer items-center gap-4 text-left focus:outline-none"
          >
            <div
              class="bg-primary-main inline-flex size-12 shrink-0 items-center justify-center rounded-full"
            >
              <svg
                fill="none"
                height="24"
                viewbox="0 0 24 24"
                width="24"
                xmlns="http://www.w3.org/2000/svg"
              >
                <path
                  d="M19.5433 10.5002L22 11.0002C21.497 5.94692 17.2229 2.00024 12.0247 2.00024C6.48823 2.00024 2 6.4774 2 12.0002C2 17.5231 6.48823 22.0002 12.0247 22.0002C16.1355 22.0002 19.6684 19.5321 21.2154 16.0002"
                  stroke="#AAF27F"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="1.5"
                ></path>
                <path
                  d="M9.5803 16.3575L9.27607 17.043L9.27607 17.043L9.5803 16.3575ZM8.63321 15.3428L7.93367 15.6132L7.93367 15.6132L8.63321 15.3428ZM15.3668 15.3428L16.0663 15.6132L16.0663 15.6132L15.3668 15.3428ZM14.4197 16.3575L14.7239 17.043L14.7239 17.043L14.4197 16.3575ZM14.4197 11.018L14.7239 10.3324V10.3324L14.4197 11.018ZM15.3668 12.0327L16.0663 11.7623L16.0663 11.7623L15.3668 12.0327ZM9.5803 11.018L9.27607 10.3324H9.27607L9.5803 11.018ZM8.63321 12.0327L7.93367 11.7623V11.7623L8.63321 12.0327ZM9.5 10.8752C9.5 11.2895 9.83579 11.6252 10.25 11.6252C10.6642 11.6252 11 11.2895 11 10.8752H10.25H9.5ZM13 10.8752C13 11.2895 13.3358 11.6252 13.75 11.6252C14.1642 11.6252 14.5 11.2895 14.5 10.8752H13.75H13ZM11.125 10.8752V11.6252H12.875V10.8752V10.1252H11.125V10.8752ZM12.875 16.5002V15.7502H11.125V16.5002L11.125 17.2502H12.875V16.5002ZM11.125 16.5002V15.7502C10.7063 15.7502 10.4325 15.7498 10.2222 15.7344C10.0196 15.7196 9.93381 15.6939 9.88454 15.672L9.5803 16.3575L9.27607 17.043C9.5484 17.1639 9.82724 17.2095 10.1128 17.2304C10.3905 17.2507 10.7283 17.2502 11.125 17.2502L11.125 16.5002ZM8.5 13.6877H7.75C7.75 14.115 7.74965 14.4705 7.76817 14.7613C7.78706 15.058 7.82777 15.3393 7.93367 15.6132L8.63321 15.3428L9.33275 15.0723C9.30544 15.0017 9.27955 14.8923 9.26514 14.666C9.25035 14.4339 9.25 14.1341 9.25 13.6877H8.5ZM9.5803 16.3575L9.88454 15.672C9.64711 15.5666 9.44273 15.3568 9.33275 15.0723L8.63321 15.3428L7.93367 15.6132C8.17892 16.2476 8.6559 16.7678 9.27607 17.043L9.5803 16.3575ZM15.5 13.6877H14.75C14.75 14.1341 14.7496 14.4339 14.7349 14.666C14.7205 14.8923 14.6946 15.0017 14.6672 15.0723L15.3668 15.3428L16.0663 15.6132C16.1722 15.3393 16.2129 15.058 16.2318 14.7613C16.2504 14.4705 16.25 14.115 16.25 13.6877H15.5ZM12.875 16.5002V17.2502C13.2717 17.2502 13.6095 17.2507 13.8872 17.2304C14.1728 17.2095 14.4516 17.1639 14.7239 17.043L14.4197 16.3575L14.1155 15.672C14.0662 15.6939 13.9804 15.7196 13.7778 15.7344C13.5675 15.7498 13.2937 15.7502 12.875 15.7502V16.5002ZM15.3668 15.3428L14.6672 15.0723C14.5573 15.3568 14.3529 15.5666 14.1155 15.672L14.4197 16.3575L14.7239 17.043C15.3441 16.7678 15.8211 16.2476 16.0663 15.6132L15.3668 15.3428ZM12.875 10.8752V11.6252C13.2937 11.6252 13.5675 11.6257 13.7778 11.6411C13.9804 11.6559 14.0662 11.6816 14.1155 11.7035L14.4197 11.018L14.7239 10.3324C14.4516 10.2116 14.1728 10.166 13.8872 10.1451C13.6095 10.1248 13.2717 10.1252 12.875 10.1252V10.8752ZM15.5 13.6877H16.25C16.25 13.2605 16.2504 12.905 16.2318 12.6142C16.2129 12.3175 16.2129 11.7623 16.0663 11.7623L15.3668 12.0327L14.6672 12.3032C14.6946 12.3738 14.7205 12.4832 14.7349 12.7095C14.7496 12.9416 14.75 13.2413 14.75 13.6877H15.5ZM14.4197 11.018L14.1155 11.7035C14.3529 11.8089 14.5573 12.0187 14.6672 12.3032L15.3668 12.0327L16.0663 11.7623C15.8211 11.1279 15.3441 10.6077 14.7239 10.3324L14.4197 11.018ZM11.125 10.8752V10.1252C10.7283 10.1252 10.3905 10.1248 10.1128 10.1451C9.82724 10.166 9.5484 10.2116 9.27607 10.3324L9.5803 11.018L9.88454 11.7035C9.93381 11.6816 10.0196 11.6559 10.2222 11.6411C10.4325 11.6257 10.7063 11.6252 11.125 11.6252V10.8752ZM8.5 13.6877H9.25C9.25 13.2413 9.25035 12.9416 9.26514 12.7095C9.27955 12.4832 9.30544 12.3738 9.33275 12.3032L8.63321 12.0327L7.93367 11.7623C7.82777 12.0362 7.78706 12.3175 7.76817 12.6142C7.74965 12.905 7.75 13.2605 7.75 13.6877H8.5ZM9.5803 11.018L9.27607 10.3324C8.6559 10.6077 8.17892 11.1279 7.93367 11.7623L8.63321 12.0327L9.33275 12.3032C9.44273 12.0187 9.64711 11.8089 9.88454 11.7035L9.5803 11.018ZM10.25 10.8752H11V9.18774H10.25H9.5V10.8752H10.25ZM13.75 9.18774H13V10.8752H13.75H14.5V9.18774H13.75ZM12 7.50024V8.25024C12.5782 8.25024 13 8.69545 13 9.18774H13.75H14.5C14.5 7.81608 13.3548 6.75024 12 6.75024V7.50024ZM10.25 9.18774H11C11 8.69545 11.4218 8.25024 12 8.25024V7.50024V6.75024C10.6452 6.75024 9.5 7.81608 9.5 9.18774H10.25Z"
                  fill="#AAF27F"
                ></path>
              </svg>
            </div>
            <div>
              <span
                class="text-gray-secondary flex items-center justify-between text-base"
              >
                Account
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
              <span class="text-gray-primary block text-base"
                >Sign in/ Sign up</span
              >
            </div>
          </button>
          <!-- Dropdown Submenu -->
          <div
            class="shadow-light invisible absolute top-full right-0 z-50 mt-2 w-52 rounded-2xl border border-gray-300 bg-white p-3 opacity-0 transition-all duration-300 group-hover:visible group-hover:opacity-100"
          >
            <ul class="space-y-1">
              <li>
                <button
                  @click="$dispatch('open-signin')"
                  class="hover:bg-primary-main/10 hover:text-primary-main text-gray-secondary block w-full cursor-pointer rounded-lg px-4 py-2 text-left text-sm font-medium transition"
                >
                  Login
                </button>
              </li>
              <li>
                <a
                  class="hover:bg-primary-main/10 hover:text-primary-main text-gray-secondary block rounded-lg px-4 py-2 text-sm font-medium transition"
                  href="signup.html"
                  >Register</a
                >
              </li>
              <li>
                <a
                  class="hover:bg-primary-main/10 hover:text-primary-main text-gray-secondary block rounded-lg px-4 py-2 text-sm font-medium transition"
                  href="forgot-password.html"
                  >Forget Password</a
                >
              </li>
              <li>
                <a
                  class="hover:bg-primary-main/10 hover:text-primary-main text-gray-secondary block rounded-lg px-4 py-2 text-sm font-medium transition"
                  href="password-reset.html"
                  >Set Password</a
                >
              </li>
              <li>
                <a
                  class="hover:bg-primary-main/10 hover:text-primary-main text-gray-secondary block rounded-lg px-4 py-2 text-sm font-medium transition"
                  href="otp-verification.html"
                  >OTP Verification</a
                >
              </li>
            </ul>
          </div>
        </div>
        <!-- Cart -->
        <div class="flex items-center gap-4" x-data="{ cartOpen: false }">
          <div
            @click="cartOpen = true"
            class="bg-primary-main hover:bg-primary-main-dark inline-flex size-12 shrink-0 cursor-pointer items-center justify-center rounded-full transition-colors"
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
                stroke="#AAF27F"
                stroke-linecap="round"
                stroke-width="1.5"
              ></path>
              <path
                d="M6 6L22 6"
                stroke="#AAF27F"
                stroke-linecap="round"
                stroke-width="1.5"
              ></path>
              <circle
                cx="6"
                cy="20"
                r="2"
                stroke="#AAF27F"
                stroke-width="1.5"
              ></circle>
              <circle
                cx="17"
                cy="20"
                r="2"
                stroke="#AAF27F"
                stroke-width="1.5"
              ></circle>
              <path
                d="M8 20L15 20"
                stroke="#AAF27F"
                stroke-linecap="round"
                stroke-width="1.5"
              ></path>
              <path
                d="M2 2L2.966 2C3.91068 2 4.73414 2.62459 4.96326 3.51493L7.93852 15.0765C8.08887 15.6608 7.9602 16.2797 7.58824 16.7616L6.63213 18"
                stroke="#AAF27F"
                stroke-linecap="round"
                stroke-width="1.5"
              ></path>
            </svg>
          </div>
          <div @click="cartOpen = true" class="cursor-pointer">
            <span
              class="text-gray-secondary hover:text-primary-main block text-base transition-colors"
              >Cart</span
            >
            <span class="text-gray-primary block text-base font-medium"
              >0- Items</span
            >
          </div>
          <include src="./cart-drawer-2.html"></include>
        </div>
      </div>
    </div>
  </div>
</div>
