<div x-data="{ filterTab: 'All' }">
  <h1 class="text-32 text-gray-primary mb-6 font-bold">Orders History</h1>
  <div class="mb-6 flex flex-col justify-between gap-5 sm:flex-row">
    <!-- Tab -->
    <nav
      class="flex flex-1 gap-4 overflow-x-auto whitespace-nowrap [-ms-overflow-style:none] [scrollbar-width:none] [&::-webkit-scrollbar]:hidden"
    >
      <!-- All -->
      <button
        @click="filterTab = 'All'"
        :class="filterTab === 'All'
      ? 'bg-primary-main/8 text-primary-main'
      : 'bg-transparent text-gray-primary'"
        class="hover:bg-primary-main/8 hover:text-primary-main rounded-lg p-2 text-sm font-medium transition-all"
      >
        All
      </button>

      <!-- Processing -->
      <button
        @click="filterTab = 'Processing'"
        :class="filterTab === 'Processing'
      ? 'bg-primary-main/8 text-primary-main'
      : 'bg-transparent text-gray-primary'"
        class="hover:bg-primary-main/8 hover:text-primary-main rounded-lg p-2 text-sm font-medium transition-all"
      >
        Processing
      </button>

      <!-- Delivered -->
      <button
        @click="filterTab = 'Delivered'"
        :class="filterTab === 'Delivered'
      ? 'bg-primary-main/8 text-primary-main'
      : 'bg-transparent text-gray-primary'"
        class="hover:bg-primary-main/8 hover:text-primary-main rounded-lg p-2 text-sm font-medium transition-all"
      >
        Delivered
      </button>

      <!-- Completed -->
      <button
        @click="filterTab = 'Completed'"
        :class="filterTab === 'Completed'
      ? 'bg-primary-main/8 text-primary-main'
      : 'bg-transparent text-gray-primary'"
        class="hover:bg-primary-main/8 hover:text-primary-main rounded-lg p-2 text-sm font-medium transition-all"
      >
        Completed
      </button>

      <!-- Canceled -->
      <button
        @click="filterTab = 'Canceled'"
        :class="filterTab === 'Canceled'
      ? 'bg-primary-main/8 text-primary-main'
      : 'bg-transparent text-gray-primary'"
        class="hover:bg-primary-main/8 hover:text-primary-main rounded-lg p-2 text-sm font-medium transition-all"
      >
        Canceled
      </button>
    </nav>
    <div
      @click.outside="openShort = false"
      class="relative hidden sm:block"
      x-data="{ openShort: false, selectedOption: 'Last 3 Month' }"
    >
      <button
        @click="openShort = !openShort"
        class="border-gray-tertiary/24 text-gray-secondary flex items-center justify-between gap-3 rounded-lg border px-2 py-2 pl-3.5 text-base leading-6 focus:outline-none"
      >
        <span x-text="selectedOption"></span>
        <svg
          :class="openShort ? 'rotate-180' : ''"
          class="transition-transform duration-200"
          fill="none"
          height="24"
          viewbox="0 0 24 24"
          width="24"
          xmlns="http://www.w3.org/2000/svg"
        >
          <path
            d="M6 9L11.2929 14.2929C11.6262 14.6262 11.7929 14.7929 12 14.7929C12.2071 14.7929 12.3738 14.6262 12.7071 14.2929L18 9"
            stroke="currentColor"
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="1.5"
          ></path>
        </svg>
      </button>
      <!-- Dropdown options -->
      <div
        class="border-gray-tertiary/24 absolute right-0 z-50 mt-2 w-52 origin-top-right rounded-xl border bg-white p-2"
        style="display: none"
        x-show="openShort"
        x-transition:enter="transition ease-out duration-100"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-end="opacity-0 scale-95"
        x-transition:leave-start="opacity-100 scale-100"
      >
        <ul class="space-y-1">
          <template
            :key="option"
            x-for="option in ['Last 7 Days', 'Last Month', 'This Month']"
          >
            <li>
              <button
                :class="selectedOption === option
                              ? 'bg-primary-main/10 text-primary-main font-semibold'
                              : 'text-gray-primary hover:bg-gray-50 hover:text-gray-primary'"
                @click="selectedOption = option; openShort = false"
                class="w-full rounded-lg px-4 py-2 text-left text-base leading-6 transition-all duration-200"
                type="button"
                x-text="option"
              ></button>
            </li>
          </template>
        </ul>
      </div>
    </div>
  </div>
  <div class="space-y-6">
    <div
      x-show="filterTab === 'All' || filterTab === 'Processing'"
      class="divide-gray-tertiary/24 divide-y divide-dashed rounded-2xl border border-gray-300 p-4 sm:p-6"
    >
      <div class="flex flex-col justify-between gap-4 pb-4 sm:flex-row">
        <div class="space-y-1">
          <div class="flex items-center justify-between gap-2">
            <span class="text-primary-main text-base leading-6"
              >#LX-91288-TR</span
            >
            <span
              class="bg-error-light/8 text-error-dark flex h-6 items-center gap-1 rounded-full px-3 py-1 text-xs"
            >
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="16"
                height="16"
                viewBox="0 0 16 16"
                fill="none"
              >
                <circle
                  cx="11.3333"
                  cy="12.0013"
                  r="1.33333"
                  stroke="#CB0233"
                />
                <circle
                  cx="4.66634"
                  cy="12.0013"
                  r="1.33333"
                  stroke="#CB0233"
                />
                <path
                  d="M7.33301 11.3346H9.99967M8.99967 4.66797H9.62828C10.5019 4.66797 10.9387 4.66797 11.3091 4.87765C11.6794 5.08733 11.9263 5.47445 12.4202 6.24868C12.7665 6.79158 13.13 7.18564 13.6411 7.53623C14.1558 7.8892 14.4005 8.06169 14.5363 8.33863C14.6663 8.60386 14.6663 8.91797 14.6663 9.54618C14.6663 10.3744 14.6663 10.7885 14.4337 11.0516C14.4237 11.0629 14.4135 11.0739 14.4029 11.0847C14.158 11.3346 13.7726 11.3346 13.0017 11.3346H12.6663"
                  stroke="#CB0233"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                />
                <path
                  d="M8.6665 4.66797L9.32932 6.32501C9.65407 7.13688 9.81644 7.54281 10.155 7.77206C10.4936 8.0013 10.9308 8.0013 11.8053 8.0013H13.9998"
                  stroke="#CB0233"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                />
                <path
                  d="M3.24605 11.3346C2.34423 11.3346 1.89333 11.3346 1.61317 11.0417C1.33301 10.7488 1.33301 10.2774 1.33301 9.33464V4.66797C1.33301 3.72516 1.33301 3.25376 1.61317 2.96086C1.89333 2.66797 2.34423 2.66797 3.24605 2.66797H6.7533C7.65512 2.66797 8.10602 2.66797 8.38618 2.96086C8.66634 3.25376 8.66634 3.72516 8.66634 4.66797V11.3346H5.79678"
                  stroke="#CB0233"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                />
              </svg>
              In Transit
            </span>
          </div>
          <div class="text-gray-secondary flex items-center gap-2 text-xs">
            <span>Ordered Oct 28, 2027</span>
            <span class="size-1 rounded-full bg-gray-400"></span>
            <span> Total 5 items </span>
          </div>
        </div>
        <div class="divide-gray-tertiary/24 flex justify-between text-right">
          <div class="pr-4 sm:pr-6">
            <p class="text-gray-secondary mb-1 text-sm uppercase">
              Payment Status
            </p>
            <p class="text-primary-main text-base font-medium">Paid</p>
          </div>
          <div class="bg-gray-tertiary/24 h-12 w-px shrink-0"></div>
          <div class="pl-4 sm:pl-6">
            <p class="text-gray-secondary mb-1 text-sm uppercase">
              Total Ammount
            </p>
            <p class="text-primary-main text-base font-medium">$1,249.00</p>
          </div>
        </div>
      </div>
      <div class="flex flex-col justify-between gap-5 pt-4 sm:flex-row">
        <div class="flex -space-x-4">
          <img
            src="./images/user-dashboard/order-history/product-1.webp"
            class="shadow-regular size-12 rounded-full"
            alt="product-1"
          />
          <img
            src="./images/user-dashboard/order-history/product-2.webp"
            class="shadow-regular size-12 rounded-full"
            alt="product-2"
          />
          <img
            src="./images/user-dashboard/order-history/product-3.webp"
            class="shadow-regular size-12 rounded-full"
            alt="product-3"
          /><img
            src="./images/user-dashboard/order-history/product-4.webp"
            class="shadow-regular size-12 rounded-full"
            alt="product-4"
          />
          <span
            class="bg-primary-main text-success-light flex size-12 items-center justify-center rounded-full text-base font-medium"
            >+2</span
          >
        </div>
        <div class="flex gap-4">
          <button
            @click="activeTab = 'order-details'"
            class="ring-gray-tertiary/32 text-gray-primary flex w-full cursor-pointer items-center justify-center rounded-lg px-5 py-3 text-base font-medium ring transition-all hover:bg-gray-100 sm:w-auto"
          >
            View Details
          </button>
          <a
            href="#"
            class="bg-primary-main hover:bg-primary-main-dark text-success-light flex w-full items-center justify-center rounded-lg px-5 py-3 text-base font-medium transition-all sm:w-auto"
            >Order Again</a
          >
        </div>
      </div>
    </div>
    <div
      x-show="filterTab === 'All' || filterTab === 'Processing'"
      class="divide-gray-tertiary/24 divide-y divide-dashed rounded-2xl border border-gray-300 p-4 sm:p-6"
    >
      <div class="flex flex-col justify-between gap-4 pb-4 sm:flex-row">
        <div class="space-y-1">
          <div class="flex items-center justify-between gap-2">
            <span class="text-primary-main text-base leading-6"
              >#LX-91288-TR</span
            >
            <span
              class="bg-warning-dark/8 text-warning-dark flex h-6 items-center gap-1 rounded-full px-3 py-1 text-xs"
            >
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="16"
                height="16"
                viewBox="0 0 16 16"
                fill="none"
              >
                <circle
                  cx="11.3333"
                  cy="12.0013"
                  r="1.33333"
                  stroke="currentColor"
                />
                <circle
                  cx="4.66634"
                  cy="12.0013"
                  r="1.33333"
                  stroke="currentColor"
                />
                <path
                  d="M7.33301 11.3346H9.99967M8.99967 4.66797H9.62828C10.5019 4.66797 10.9387 4.66797 11.3091 4.87765C11.6794 5.08733 11.9263 5.47445 12.4202 6.24868C12.7665 6.79158 13.13 7.18564 13.6411 7.53623C14.1558 7.8892 14.4005 8.06169 14.5363 8.33863C14.6663 8.60386 14.6663 8.91797 14.6663 9.54618C14.6663 10.3744 14.6663 10.7885 14.4337 11.0516C14.4237 11.0629 14.4135 11.0739 14.4029 11.0847C14.158 11.3346 13.7726 11.3346 13.0017 11.3346H12.6663"
                  stroke="currentColor"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                />
                <path
                  d="M8.6665 4.66797L9.32932 6.32501C9.65407 7.13688 9.81644 7.54281 10.155 7.77206C10.4936 8.0013 10.9308 8.0013 11.8053 8.0013H13.9998"
                  stroke="currentColor"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                />
                <path
                  d="M3.24605 11.3346C2.34423 11.3346 1.89333 11.3346 1.61317 11.0417C1.33301 10.7488 1.33301 10.2774 1.33301 9.33464V4.66797C1.33301 3.72516 1.33301 3.25376 1.61317 2.96086C1.89333 2.66797 2.34423 2.66797 3.24605 2.66797H6.7533C7.65512 2.66797 8.10602 2.66797 8.38618 2.96086C8.66634 3.25376 8.66634 3.72516 8.66634 4.66797V11.3346H5.79678"
                  stroke="currentColor"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                />
              </svg>
              Processing
            </span>
          </div>
          <div class="text-gray-secondary flex items-center gap-2 text-xs">
            <span>Ordered Oct 28, 2027</span>
            <span class="size-1 rounded-full bg-gray-400"></span>
            <span> Total 5 items </span>
          </div>
        </div>
        <div class="flex justify-between text-right">
          <div class="pr-4 sm:pr-6">
            <p class="text-gray-secondary mb-1 text-sm uppercase">
              Payment Status
            </p>
            <p class="text-primary-main text-base font-medium">Paid</p>
          </div>
          <div class="bg-gray-tertiary/24 h-12 w-px shrink-0"></div>
          <div class="pl-4 sm:pl-6">
            <p class="text-gray-secondary mb-1 text-sm uppercase">
              Total Ammount
            </p>
            <p class="text-primary-main text-base font-medium">$1,249.00</p>
          </div>
        </div>
      </div>
      <div class="flex flex-col justify-between gap-5 pt-4 sm:flex-row">
        <div class="flex -space-x-4">
          <img
            src="./images/user-dashboard/order-history/product-1.webp"
            class="shadow-regular size-12 rounded-full"
            alt="product-1"
          />
          <img
            src="./images/user-dashboard/order-history/product-2.webp"
            class="shadow-regular size-12 rounded-full"
            alt="product-2"
          />
          <img
            src="./images/user-dashboard/order-history/product-3.webp"
            class="shadow-regular size-12 rounded-full"
            alt="product-3"
          /><img
            src="./images/user-dashboard/order-history/product-4.webp"
            class="shadow-regular size-12 rounded-full"
            alt="product-4"
          />
          <span
            class="bg-primary-main text-success-light flex size-12 items-center justify-center rounded-full text-base font-medium"
            >+2</span
          >
        </div>
        <div class="flex gap-4">
          <button
            @click="activeTab = 'order-details'"
            class="ring-gray-tertiary/32 text-gray-primary flex w-full cursor-pointer items-center justify-center rounded-lg px-5 py-3 text-base font-medium ring transition-all hover:bg-gray-100 sm:w-auto"
          >
            View Details
          </button>
          <a
            href="#"
            class="bg-primary-main hover:bg-primary-main-dark text-success-light flex w-full items-center justify-center rounded-lg px-5 py-3 text-base font-medium transition-all sm:w-auto"
            >Order Again</a
          >
        </div>
      </div>
    </div>
    <div
      x-show="filterTab === 'All' || filterTab === 'Canceled'"
      class="divide-gray-tertiary/24 divide-y divide-dashed rounded-2xl border border-gray-300 p-4 sm:p-6"
    >
      <div class="flex flex-col justify-between gap-4 pb-4 sm:flex-row">
        <div class="space-y-1">
          <div class="flex items-center justify-between gap-2">
            <span class="text-primary-main text-base leading-6"
              >#LX-91288-TR</span
            >
            <span
              class="bg-error-light/8 text-error-dark flex h-6 items-center gap-1 rounded-full px-3 py-1 text-xs"
            >
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="16"
                height="16"
                viewBox="0 0 16 16"
                fill="none"
              >
                <path
                  d="M12.6668 3.33203L3.3335 12.6654M3.3335 3.33203L12.6668 12.6654"
                  stroke="currentColor"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                />
              </svg>
              Canceled
            </span>
          </div>
          <div class="text-gray-secondary flex items-center gap-2 text-xs">
            <span>Ordered Oct 28, 2027</span>
            <span class="size-1 rounded-full bg-gray-400"></span>
            <span> Total 5 items </span>
          </div>
        </div>
        <div class="flex justify-between text-right">
          <div class="pr-4 sm:pr-6">
            <p class="text-gray-secondary mb-1 text-sm uppercase">
              Payment Status
            </p>
            <p class="text-primary-main text-base font-medium">Paid</p>
          </div>
          <div class="bg-gray-tertiary/24 h-12 w-px shrink-0"></div>
          <div class="pl-4 sm:pl-6">
            <p class="text-gray-secondary mb-1 text-sm uppercase">
              Total Ammount
            </p>
            <p class="text-primary-main text-base font-medium">$1,249.00</p>
          </div>
        </div>
      </div>
      <div class="flex flex-col justify-between gap-5 pt-4 sm:flex-row">
        <div class="flex -space-x-4">
          <img
            src="./images/user-dashboard/order-history/product-1.webp"
            class="shadow-regular size-12 rounded-full"
            alt="product-1"
          />
          <img
            src="./images/user-dashboard/order-history/product-2.webp"
            class="shadow-regular size-12 rounded-full"
            alt="product-2"
          />
          <img
            src="./images/user-dashboard/order-history/product-3.webp"
            class="shadow-regular size-12 rounded-full"
            alt="product-3"
          /><img
            src="./images/user-dashboard/order-history/product-4.webp"
            class="shadow-regular size-12 rounded-full"
            alt="product-4"
          />
          <span
            class="bg-primary-main text-success-light flex size-12 items-center justify-center rounded-full text-base font-medium"
            >+2</span
          >
        </div>
        <div class="flex gap-4">
          <button
            @click="activeTab = 'order-details'"
            class="ring-gray-tertiary/32 text-gray-primary flex w-full cursor-pointer items-center justify-center rounded-lg px-5 py-3 text-base font-medium ring transition-all hover:bg-gray-100 sm:w-auto"
          >
            View Details
          </button>
          <a
            href="#"
            class="bg-primary-main hover:bg-primary-main-dark text-success-light flex w-full items-center justify-center rounded-lg px-5 py-3 text-base font-medium transition-all sm:w-auto"
            >Order Again</a
          >
        </div>
      </div>
    </div>
    <div
      x-show="filterTab === 'All' || filterTab === 'Completed'"
      class="divide-gray-tertiary/24 divide-y divide-dashed rounded-2xl border border-gray-300 p-4 sm:p-6"
    >
      <div class="flex flex-col justify-between gap-4 pb-4 sm:flex-row">
        <div class="space-y-1">
          <div class="flex items-center justify-between gap-2">
            <span class="text-primary-main text-base leading-6"
              >#LX-91288-TR</span
            >
            <span
              class="bg-primary-main/8 text-primary-main flex h-6 items-center gap-1 rounded-full px-3 py-1 text-xs"
            >
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="16"
                height="16"
                viewBox="0 0 16 16"
                fill="none"
              >
                <path
                  d="M14.6663 8.0013C14.6663 4.3194 11.6816 1.33464 7.99967 1.33464C4.31778 1.33464 1.33301 4.3194 1.33301 8.0013C1.33301 11.6832 4.31778 14.668 7.99967 14.668C11.6816 14.668 14.6663 11.6832 14.6663 8.0013Z"
                  stroke="currentColor"
                />
                <path
                  d="M5.33301 8.4987C5.33301 8.4987 6.39967 9.10705 6.93301 9.9987C6.93301 9.9987 8.53301 6.4987 10.6663 5.33203"
                  stroke="currentColor"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                />
              </svg>
              Completed
            </span>
          </div>
          <div class="text-gray-secondary flex items-center gap-2 text-xs">
            <span>Ordered Oct 28, 2027</span>
            <span class="size-1 rounded-full bg-gray-400"></span>
            <span> Total 5 items </span>
          </div>
        </div>
        <div class="flex justify-between text-right">
          <div class="pr-4 sm:pr-6">
            <p class="text-gray-secondary mb-1 text-sm uppercase">
              Payment Status
            </p>
            <p class="text-primary-main text-base font-medium">Paid</p>
          </div>
          <div class="bg-gray-tertiary/24 h-12 w-px shrink-0"></div>
          <div class="pl-4 sm:pl-6">
            <p class="text-gray-secondary mb-1 text-sm uppercase">
              Total Ammount
            </p>
            <p class="text-primary-main text-base font-medium">$1,249.00</p>
          </div>
        </div>
      </div>
      <div class="flex flex-col justify-between gap-5 pt-4 sm:flex-row">
        <div class="flex -space-x-4">
          <img
            src="./images/user-dashboard/order-history/product-1.webp"
            class="shadow-regular size-12 rounded-full"
            alt="product-1"
          />
          <img
            src="./images/user-dashboard/order-history/product-2.webp"
            class="shadow-regular size-12 rounded-full"
            alt="product-2"
          />
          <img
            src="./images/user-dashboard/order-history/product-3.webp"
            class="shadow-regular size-12 rounded-full"
            alt="product-3"
          /><img
            src="./images/user-dashboard/order-history/product-4.webp"
            class="shadow-regular size-12 rounded-full"
            alt="product-4"
          />
          <span
            class="bg-primary-main text-success-light flex size-12 items-center justify-center rounded-full text-base font-medium"
            >+2</span
          >
        </div>
        <div class="flex gap-4">
          <button
            @click="activeTab = 'order-details'"
            class="ring-gray-tertiary/32 text-gray-primary flex w-full cursor-pointer items-center justify-center rounded-lg px-5 py-3 text-base font-medium ring transition-all hover:bg-gray-100 sm:w-auto"
          >
            View Details
          </button>
          <a
            href="#"
            class="bg-primary-main hover:bg-primary-main-dark text-success-light flex w-full items-center justify-center rounded-lg px-5 py-3 text-base font-medium transition-all sm:w-auto"
            >Order Again</a
          >
        </div>
      </div>
    </div>
    <div
      x-show="filterTab === 'All' || filterTab === 'Delivered'"
      class="divide-gray-tertiary/24 divide-y divide-dashed rounded-2xl border border-gray-300 p-4 sm:p-6"
    >
      <div class="flex flex-col justify-between gap-4 pb-4 sm:flex-row">
        <div class="space-y-1">
          <div class="flex items-center justify-between gap-2">
            <span class="text-primary-main text-base leading-6"
              >#LX-91288-TR</span
            >
            <span
              class="bg-secondary-main/8 text-secondary-main flex h-6 items-center gap-1 rounded-full px-3 py-1 text-xs"
            >
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="16"
                height="16"
                viewBox="0 0 16 16"
                fill="none"
              >
                <path
                  d="M1.33301 14.6654V5.33203H14.6663V14.6654H1.33301Z"
                  stroke="currentColor"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                />
                <path
                  d="M1.33301 5.33203L3.33301 1.33203L12.6663 1.33203L14.6663 5.33203"
                  stroke="currentColor"
                />
                <path d="M8 5.33203L8 1.33203" stroke="currentColor" />
                <path d="M6 8H10" stroke="currentColor" />
              </svg>
              Delivered
            </span>
          </div>
          <div class="text-gray-secondary flex items-center gap-2 text-xs">
            <span>Ordered Oct 28, 2027</span>
            <span class="size-1 rounded-full bg-gray-400"></span>
            <span> Total 5 items </span>
          </div>
        </div>
        <div class="flex justify-between text-right">
          <div class="pr-4 sm:pr-6">
            <p class="text-gray-secondary mb-1 text-sm uppercase">
              Payment Status
            </p>
            <p class="text-primary-main text-base font-medium">Paid</p>
          </div>
          <div class="bg-gray-tertiary/24 h-12 w-px shrink-0"></div>
          <div class="pl-4 sm:pl-6">
            <p class="text-gray-secondary mb-1 text-sm uppercase">
              Total Ammount
            </p>
            <p class="text-primary-main text-base font-medium">$1,249.00</p>
          </div>
        </div>
      </div>
      <div class="flex flex-col justify-between gap-5 pt-4 sm:flex-row">
        <div class="flex -space-x-4">
          <img
            src="./images/user-dashboard/order-history/product-1.webp"
            class="shadow-regular size-12 rounded-full"
            alt="product-1"
          />
          <img
            src="./images/user-dashboard/order-history/product-2.webp"
            class="shadow-regular size-12 rounded-full"
            alt="product-2"
          />
          <img
            src="./images/user-dashboard/order-history/product-3.webp"
            class="shadow-regular size-12 rounded-full"
            alt="product-3"
          /><img
            src="./images/user-dashboard/order-history/product-4.webp"
            class="shadow-regular size-12 rounded-full"
            alt="product-4"
          />
          <span
            class="bg-primary-main text-success-light flex size-12 items-center justify-center rounded-full text-base font-medium"
            >+2</span
          >
        </div>
        <div class="flex gap-4">
          <button
            @click="activeTab = 'order-details'"
            class="ring-gray-tertiary/32 text-gray-primary flex w-full cursor-pointer items-center justify-center rounded-lg px-5 py-3 text-base font-medium ring transition-all hover:bg-gray-100 sm:w-auto"
          >
            View Details
          </button>
          <a
            href="#"
            class="bg-primary-main hover:bg-primary-main-dark text-success-light flex w-full items-center justify-center rounded-lg px-5 py-3 text-base font-medium transition-all sm:w-auto"
            >Order Again</a
          >
        </div>
      </div>
    </div>
    <div
      x-show="filterTab === 'All' || filterTab === 'Processing'"
      class="divide-gray-tertiary/24 divide-y divide-dashed rounded-2xl border border-gray-300 p-4 sm:p-6"
    >
      <div class="flex flex-col justify-between gap-4 pb-4 sm:flex-row">
        <div class="space-y-1">
          <div class="flex items-center justify-between gap-2">
            <span class="text-primary-main text-base leading-6"
              >#LX-91288-TR</span
            >
            <span
              class="bg-error-light/8 text-error-dark flex h-6 items-center gap-1 rounded-full px-3 py-1 text-xs"
            >
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="16"
                height="16"
                viewBox="0 0 16 16"
                fill="none"
              >
                <circle
                  cx="11.3333"
                  cy="12.0013"
                  r="1.33333"
                  stroke="#CB0233"
                />
                <circle
                  cx="4.66634"
                  cy="12.0013"
                  r="1.33333"
                  stroke="#CB0233"
                />
                <path
                  d="M7.33301 11.3346H9.99967M8.99967 4.66797H9.62828C10.5019 4.66797 10.9387 4.66797 11.3091 4.87765C11.6794 5.08733 11.9263 5.47445 12.4202 6.24868C12.7665 6.79158 13.13 7.18564 13.6411 7.53623C14.1558 7.8892 14.4005 8.06169 14.5363 8.33863C14.6663 8.60386 14.6663 8.91797 14.6663 9.54618C14.6663 10.3744 14.6663 10.7885 14.4337 11.0516C14.4237 11.0629 14.4135 11.0739 14.4029 11.0847C14.158 11.3346 13.7726 11.3346 13.0017 11.3346H12.6663"
                  stroke="#CB0233"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                />
                <path
                  d="M8.6665 4.66797L9.32932 6.32501C9.65407 7.13688 9.81644 7.54281 10.155 7.77206C10.4936 8.0013 10.9308 8.0013 11.8053 8.0013H13.9998"
                  stroke="#CB0233"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                />
                <path
                  d="M3.24605 11.3346C2.34423 11.3346 1.89333 11.3346 1.61317 11.0417C1.33301 10.7488 1.33301 10.2774 1.33301 9.33464V4.66797C1.33301 3.72516 1.33301 3.25376 1.61317 2.96086C1.89333 2.66797 2.34423 2.66797 3.24605 2.66797H6.7533C7.65512 2.66797 8.10602 2.66797 8.38618 2.96086C8.66634 3.25376 8.66634 3.72516 8.66634 4.66797V11.3346H5.79678"
                  stroke="#CB0233"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                />
              </svg>
              In Transit
            </span>
          </div>
          <div class="text-gray-secondary flex items-center gap-2 text-xs">
            <span>Ordered Oct 28, 2027</span>
            <span class="size-1 rounded-full bg-gray-400"></span>
            <span> Total 5 items </span>
          </div>
        </div>
        <div class="flex justify-between text-right">
          <div class="pr-4 sm:pr-6">
            <p class="text-gray-secondary mb-1 text-sm uppercase">
              Payment Status
            </p>
            <p class="text-primary-main text-base font-medium">Paid</p>
          </div>
          <div class="bg-gray-tertiary/24 h-12 w-px shrink-0"></div>
          <div class="pl-4 sm:pl-6">
            <p class="text-gray-secondary mb-1 text-sm uppercase">
              Total Ammount
            </p>
            <p class="text-primary-main text-base font-medium">$1,249.00</p>
          </div>
        </div>
      </div>
      <div class="flex flex-col justify-between gap-5 pt-4 sm:flex-row">
        <div class="flex -space-x-4">
          <img
            src="./images/user-dashboard/order-history/product-1.webp"
            class="shadow-regular size-12 rounded-full"
            alt="product-1"
          />
          <img
            src="./images/user-dashboard/order-history/product-2.webp"
            class="shadow-regular size-12 rounded-full"
            alt="product-2"
          />
          <img
            src="./images/user-dashboard/order-history/product-3.webp"
            class="shadow-regular size-12 rounded-full"
            alt="product-3"
          /><img
            src="./images/user-dashboard/order-history/product-4.webp"
            class="shadow-regular size-12 rounded-full"
            alt="product-4"
          />
          <span
            class="bg-primary-main text-success-light flex size-12 items-center justify-center rounded-full text-base font-medium"
            >+2</span
          >
        </div>
        <div class="flex gap-4">
          <button
            @click="activeTab = 'order-details'"
            class="ring-gray-tertiary/32 text-gray-primary flex w-full cursor-pointer items-center justify-center rounded-lg px-5 py-3 text-base font-medium ring transition-all hover:bg-gray-100 sm:w-auto"
          >
            View Details
          </button>
          <a
            href="#"
            class="bg-primary-main hover:bg-primary-main-dark text-success-light flex w-full items-center justify-center rounded-lg px-5 py-3 text-base font-medium transition-all sm:w-auto"
            >Order Again</a
          >
        </div>
      </div>
    </div>
  </div>
</div>
