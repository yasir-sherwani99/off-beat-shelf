<div>
    <!-- Breadcrumb -->
    <nav class="py-6 lg:py-12">
      <div class="custom-container">
        <ul class="flex items-center gap-4 text-sm font-normal">
          <li>
            <a
              class="text-gray-primary flex items-center gap-2"
              href="top-banner-with-1-col.html"
            >
              <svg
                fill="none"
                height="20"
                viewbox="0 0 20 20"
                width="20"
                xmlns="http://www.w3.org/2000/svg"
              >
                <g clip-path="url(#clip0_37906_134696)">
                  <path
                    d="M12.5 14.1641C11.8337 14.6827 10.9585 14.9974 10 14.9974C9.04146 14.9974 8.16627 14.6827 7.5 14.1641"
                    stroke="currentColor"
                    stroke-linecap="round"
                    stroke-width="1.5"
                  ></path>
                  <path
                    d="M1.95933 11.0086C1.66515 9.09426 1.51805 8.13709 1.87997 7.28854C2.24189 6.43999 3.04486 5.85942 4.65079 4.69828L5.85066 3.83073C7.84841 2.38628 8.84729 1.66406 9.99984 1.66406C11.1524 1.66406 12.1513 2.38628 14.149 3.83073L15.3489 4.69828C16.9548 5.85942 17.7578 6.43999 18.1197 7.28854C18.4816 8.13709 18.3345 9.09426 18.0403 11.0086L17.7895 12.6411C17.3724 15.3548 17.1639 16.7117 16.1907 17.5212C15.2174 18.3307 13.7946 18.3307 10.9488 18.3307H9.05082C6.20511 18.3307 4.78226 18.3307 3.809 17.5212C2.83575 16.7117 2.62723 15.3548 2.21019 12.6411L1.95933 11.0086Z"
                    stroke="#212529"
                    stroke-linejoin="round"
                    stroke-width="1.5"
                  ></path>
                </g>
                <defs>
                  <clippath id="clip0_37906_134696">
                    <rect fill="white" height="20" width="20"></rect>
                  </clippath>
                </defs>
              </svg>
              Home
            </a>
          </li>
          <li class="flex items-center justify-center">
            <span class="bg-gray-tertiary inline-block size-1 rounded-full">
            </span>
          </li>
          <li class="text-gray-tertiary">Categories</li>
        </ul>
      </div>
    </nav>
    <!-- Breadcrumb End -->
    <main>
      <section
        class="pb-12 lg:pb-24"
        x-data="{ currentTab: 'grid', openMobileFilter: false }"
      >
        <div class="custom-container">
          <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
            <aside
              class="col-span-full hidden self-start xl:col-span-3 xl:block"
            >
              @include('partials.common.categories-sidebar')
            </aside>
            <div class="col-span-full xl:col-span-9">
              <div class="flex items-center justify-between">
                <!-- Tab Area -->
                <div class="flex items-center gap-4">
                  <!-- Filter -->
                  <button
                    @click="openMobileFilter = true"
                    class="border-gray-tertiary/24 text-gray-secondary hover:text-primary-main flex h-10 shrink-0 items-center justify-center gap-2 rounded-lg border bg-white px-4 py-2 transition-colors focus:outline-none xl:hidden"
                  >
                    <svg
                      fill="none"
                      height="24"
                      viewbox="0 0 24 24"
                      width="24"
                      xmlns="http://www.w3.org/2000/svg"
                    >
                      <path
                        d="M8.85746 12.5061C6.36901 10.6456 4.59564 8.59915 3.62734 7.44867C3.3276 7.09253 3.22938 6.8319 3.17033 6.3728C2.96811 4.8008 2.86701 4.0148 3.32795 3.5074C3.7889 3 4.60404 3 6.23433 3H17.7657C19.396 3 20.2111 3 20.672 3.5074C21.133 4.0148 21.0319 4.8008 20.8297 6.37281C20.7706 6.83191 20.6724 7.09254 20.3726 7.44867C19.403 8.60062 17.6261 10.6507 15.1326 12.5135C14.907 12.6821 14.7583 12.9567 14.7307 13.2614C14.4837 15.992 14.2559 17.4876 14.1141 18.2442C13.8853 19.4657 12.1532 20.2006 11.226 20.8563C10.6741 21.2466 10.0043 20.782 9.93278 20.1778C9.79643 19.0261 9.53961 16.6864 9.25927 13.2614C9.23409 12.9539 9.08486 12.6761 8.85746 12.5061Z"
                        stroke="currentColor"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="1.5"
                      ></path>
                    </svg>
                    Filter
                  </button>
                  <!-- List View Tab Button -->
                  <button
                    :class="currentTab === 'list' ? 'bg-primary-main text-white' : 'border-gray-tertiary/24 text-gray-secondary border bg-white hover:text-primary-main'"
                    @click="currentTab = 'list'"
                    class="flex size-10 shrink-0 items-center justify-center rounded-lg transition-colors focus:outline-none"
                  >
                    <svg
                      fill="none"
                      height="24"
                      viewbox="0 0 24 24"
                      width="24"
                      xmlns="http://www.w3.org/2000/svg"
                    >
                      <path
                        d="M8 5L20 5"
                        stroke="currentColor"
                        stroke-linecap="round"
                        stroke-width="1.5"
                      ></path>
                      <path
                        d="M4 5H4.00898"
                        stroke="currentColor"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                      ></path>
                      <path
                        d="M4 12H4.00898"
                        stroke="currentColor"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                      ></path>
                      <path
                        d="M4 19H4.00898"
                        stroke="currentColor"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                      ></path>
                      <path
                        d="M8 12L20 12"
                        stroke="currentColor"
                        stroke-linecap="round"
                        stroke-width="1.5"
                      ></path>
                      <path
                        d="M8 19L20 19"
                        stroke="currentColor"
                        stroke-linecap="round"
                        stroke-width="1.5"
                      ></path>
                    </svg>
                  </button>
                  <!-- Grid View Tab Button -->
                  <button
                    :class="currentTab === 'grid' ? 'bg-primary-main text-white' : 'border-gray-tertiary/24 text-gray-secondary border bg-white hover:text-primary-main'"
                    @click="currentTab = 'grid'"
                    class="flex size-10 shrink-0 items-center justify-center rounded-lg transition-colors focus:outline-none"
                  >
                    <svg
                      fill="none"
                      height="24"
                      viewbox="0 0 24 24"
                      width="24"
                      xmlns="http://www.w3.org/2000/svg"
                    >
                      <path
                        d="M11.9959 18H12.0049"
                        stroke="currentColor"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2.5"
                      ></path>
                      <path
                        d="M17.9998 18H18.0088"
                        stroke="currentColor"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2.5"
                      ></path>
                      <path
                        d="M5.99981 18H6.00879"
                        stroke="currentColor"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2.5"
                      ></path>
                      <path
                        d="M11.9959 12H12.0049"
                        stroke="currentColor"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2.5"
                      ></path>
                      <path
                        d="M11.9998 6H12.0088"
                        stroke="currentColor"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2.5"
                      ></path>
                      <path
                        d="M17.9998 12H18.0088"
                        stroke="currentColor"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2.5"
                      ></path>
                      <path
                        d="M17.9998 6H18.0088"
                        stroke="currentColor"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2.5"
                      ></path>
                      <path
                        d="M5.99981 12H6.00879"
                        stroke="currentColor"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2.5"
                      ></path>
                      <path
                        d="M5.99981 6H6.00879"
                        stroke="currentColor"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2.5"
                      ></path>
                    </svg>
                  </button>
                  <p class="text-gray-secondary hidden text-base sm:block">
                    Showing 1--12 of 16 results
                  </p>
                </div>
                <!-- Short Menu -->
                <div
                  @click.outside="openShort = false"
                  class="relative hidden sm:block"
                  x-data="{ openShort: false, selectedOption: 'Popularity' }"
                >
                  <button
                    @click="openShort = !openShort"
                    class="border-gray-tertiary/24 text-gray-secondary flex items-center justify-between gap-3 rounded-lg border px-2 py-2 pl-3.5 text-base leading-6 focus:outline-none"
                  >
                    Short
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
                        x-for="option in ['Popularity', 'Low-High Price', 'High-Low Price', 'Average Rating', 'A - Z Order', 'Z - A Order', '%Off - Hight To Low']"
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
              <!-- Product List View -->
              <div
                class="mt-8"
                style="display: none"
                x-show="currentTab === 'list'"
              >
                <div class="space-y-6">
                  <article
                    class="wow animate__fadeInUp flex flex-col gap-4 rounded-xl border border-gray-300 bg-white p-4 sm:flex-row"
                    data-wow-duration="1.2s"
                  >
                    <a
                      class="flex w-full shrink-0 items-center justify-center overflow-hidden rounded-xl sm:size-32"
                      href="product-details-6.html"
                    >
                      <img
                        alt=""
                        class="h-full w-full rounded-xl transition-transform duration-300 hover:scale-110"
                        src="{{ asset('theme/images/left-sidebar/1-col/product-1.webp') }}"
                      />
                    </a>
                    <div class="flex flex-1 flex-col justify-between">
                      <div class="space-y-2.5">
                        <h4>
                          <a
                            class="text-gray-primary hover:text-primary-main line-clamp-2 text-base leading-6 font-medium"
                            href="product-details-6.html"
                            >Crisp Red Apples – Sweet, Juicy &amp; Fresh
                            Seasonal Import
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
                          <span class="text-gray-secondary text-sm">
                            (118)</span
                          >
                        </div>
                      </div>
                      <div class="mt-3 flex items-end justify-between">
                        <div class="flex items-center gap-2">
                          <span class="text-primary-main text-base font-medium"
                            >$28.56</span
                          >
                          <span
                            class="text-gray-tertiary text-base line-through"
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
                  <article
                    class="wow animate__fadeInUp flex flex-col gap-4 rounded-xl border border-gray-300 bg-white p-4 sm:flex-row"
                    data-wow-duration="1.2s"
                    data-wow-delay="0.0s"
                  >
                    <a
                      class="flex w-full shrink-0 items-center justify-center overflow-hidden rounded-xl sm:size-32"
                      href="product-details-6.html"
                    >
                      <img
                        alt=""
                        class="h-full w-full rounded-xl transition-transform duration-300 hover:scale-110"
                        src="{{ asset('theme/images/left-sidebar/1-col/product-2.webp') }}"
                      />
                    </a>
                    <div class="flex flex-1 flex-col justify-between">
                      <div class="space-y-2.5">
                        <h4>
                          <a
                            class="text-gray-primary hover:text-primary-main line-clamp-2 text-base leading-6 font-medium"
                            href="product-details-6.html"
                            >Juicy Valencia Oranges – Refreshing Citrus Burst
                            &amp; Vitamin Rich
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
                          <span class="text-gray-secondary text-sm">
                            (118)</span
                          >
                        </div>
                      </div>
                      <div class="mt-3 flex items-end justify-between">
                        <div class="flex items-center gap-2">
                          <span class="text-primary-main text-base font-medium"
                            >$28.56</span
                          >
                          <span
                            class="text-gray-tertiary text-base line-through"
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
                  <article
                    class="wow animate__fadeInUp flex flex-col gap-4 rounded-xl border border-gray-300 bg-white p-4 sm:flex-row"
                    data-wow-duration="1.2s"
                    data-wow-delay="0.1s"
                  >
                    <a
                      class="flex w-full shrink-0 items-center justify-center overflow-hidden rounded-xl sm:size-32"
                      href="product-details-6.html"
                    >
                      <img
                        alt=""
                        class="h-full w-full rounded-xl transition-transform duration-300 hover:scale-110"
                        src="{{ asset('theme/images/left-sidebar/1-col/product-3.webp') }}"
                      />
                    </a>
                    <div class="flex flex-1 flex-col justify-between">
                      <div class="space-y-2.5">
                        <h4>
                          <a
                            class="text-gray-primary hover:text-primary-main line-clamp-2 text-base leading-6 font-medium"
                            href="product-details-6.html"
                            >Tropical Mangoes – Sweet, Fragrant &amp; Summer
                            Fresh Delight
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
                          <span class="text-gray-secondary text-sm">
                            (118)</span
                          >
                        </div>
                      </div>
                      <div class="mt-3 flex items-end justify-between">
                        <div class="flex items-center gap-2">
                          <span class="text-primary-main text-base font-medium"
                            >$28.56</span
                          >
                          <span
                            class="text-gray-tertiary text-base line-through"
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
                  <article
                    class="wow animate__fadeInUp flex flex-col gap-4 rounded-xl border border-gray-300 bg-white p-4 sm:flex-row"
                    data-wow-duration="1.2s"
                    data-wow-delay="0.2s"
                  >
                    <a
                      class="flex w-full shrink-0 items-center justify-center overflow-hidden rounded-xl sm:size-32"
                      href="product-details-6.html"
                    >
                      <img
                        alt=""
                        class="h-full w-full rounded-xl transition-transform duration-300 hover:scale-110"
                        src="{{ asset('theme/images/left-sidebar/1-col/product-4.webp') }}"
                      />
                    </a>
                    <div class="flex flex-1 flex-col justify-between">
                      <div class="space-y-2.5">
                        <h4>
                          <a
                            class="text-gray-primary hover:text-primary-main line-clamp-2 text-base leading-6 font-medium"
                            href="product-details-6.html"
                            >Sun-Ripened Pineapple – Tangy, Juicy &amp;
                            Perfectly Fresh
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
                          <span class="text-gray-secondary text-sm">
                            (118)</span
                          >
                        </div>
                      </div>
                      <div class="mt-3 flex items-end justify-between">
                        <div class="flex items-center gap-2">
                          <span class="text-primary-main text-base font-medium"
                            >$28.56</span
                          >
                          <span
                            class="text-gray-tertiary text-base line-through"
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
                  <article
                    class="wow animate__fadeInUp flex flex-col gap-4 rounded-xl border border-gray-300 bg-white p-4 sm:flex-row"
                    data-wow-duration="1.2s"
                    data-wow-delay="0.3s"
                  >
                    <a
                      class="flex w-full shrink-0 items-center justify-center overflow-hidden rounded-xl sm:size-32"
                      href="product-details-6.html"
                    >
                      <img
                        alt=""
                        class="h-full w-full rounded-xl transition-transform duration-300 hover:scale-110"
                        src="{{ asset('theme/images/left-sidebar/1-col/product-5.webp') }}"
                      />
                    </a>
                    <div class="flex flex-1 flex-col justify-between">
                      <div class="space-y-2.5">
                        <h4>
                          <a
                            class="text-gray-primary hover:text-primary-main line-clamp-2 text-base leading-6 font-medium"
                            href="product-details-6.html"
                            >Fresh Papaya – Soft, Sweet &amp; Nutrient Rich
                            Goodness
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
                          <span class="text-gray-secondary text-sm">
                            (118)</span
                          >
                        </div>
                      </div>
                      <div class="mt-3 flex items-end justify-between">
                        <div class="flex items-center gap-2">
                          <span class="text-primary-main text-base font-medium"
                            >$28.56</span
                          >
                          <span
                            class="text-gray-tertiary text-base line-through"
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
                  <article
                    class="wow animate__fadeInUp flex flex-col gap-4 rounded-xl border border-gray-300 bg-white p-4 sm:flex-row"
                    data-wow-duration="1.2s"
                    data-wow-delay="0.4s"
                  >
                    <a
                      class="flex w-full shrink-0 items-center justify-center overflow-hidden rounded-xl sm:size-32"
                      href="product-details-6.html"
                    >
                      <img
                        alt=""
                        class="h-full w-full rounded-xl transition-transform duration-300 hover:scale-110"
                        src="{{ asset('theme/images/left-sidebar/1-col/product-6.webp') }}"
                      />
                    </a>
                    <div class="flex flex-1 flex-col justify-between">
                      <div class="space-y-2.5">
                        <h4>
                          <a
                            class="text-gray-primary hover:text-primary-main line-clamp-2 text-base leading-6 font-medium"
                            href="product-details-6.html"
                            >Crisp Red Apples – Sweet, Juicy &amp; Fresh
                            Seasonal Import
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
                          <span class="text-gray-secondary text-sm">
                            (118)</span
                          >
                        </div>
                      </div>
                      <div class="mt-3 flex items-end justify-between">
                        <div class="flex items-center gap-2">
                          <span class="text-primary-main text-base font-medium"
                            >$28.56</span
                          >
                          <span
                            class="text-gray-tertiary text-base line-through"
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
                  <article
                    class="wow animate__fadeInUp flex flex-col gap-4 rounded-xl border border-gray-300 bg-white p-4 sm:flex-row"
                    data-wow-duration="1.2s"
                    data-wow-delay="0.5s"
                  >
                    <a
                      class="flex w-full shrink-0 items-center justify-center overflow-hidden rounded-xl sm:size-32"
                      href="product-details-6.html"
                    >
                      <img
                        alt=""
                        class="h-full w-full rounded-xl transition-transform duration-300 hover:scale-110"
                        src="{{ asset('theme/images/left-sidebar/1-col/product-7.webp') }}"
                      />
                    </a>
                    <div class="flex flex-1 flex-col justify-between">
                      <div class="space-y-2.5">
                        <h4>
                          <a
                            class="text-gray-primary hover:text-primary-main line-clamp-2 text-base leading-6 font-medium"
                            href="product-details-6.html"
                            >Juicy Valencia Oranges – Refreshing Citrus Burst
                            &amp; Vitamin Rich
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
                          <span class="text-gray-secondary text-sm">
                            (118)</span
                          >
                        </div>
                      </div>
                      <div class="mt-3 flex items-end justify-between">
                        <div class="flex items-center gap-2">
                          <span class="text-primary-main text-base font-medium"
                            >$28.56</span
                          >
                          <span
                            class="text-gray-tertiary text-base line-through"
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
                  <article
                    class="wow animate__fadeInUp flex flex-col gap-4 rounded-xl border border-gray-300 bg-white p-4 sm:flex-row"
                    data-wow-duration="1.2s"
                    data-wow-delay="0.6s"
                  >
                    <a
                      class="flex w-full shrink-0 items-center justify-center overflow-hidden rounded-xl sm:size-32"
                      href="product-details-6.html"
                    >
                      <img
                        alt=""
                        class="h-full w-full rounded-xl transition-transform duration-300 hover:scale-110"
                        src="{{ asset('theme/images/left-sidebar/1-col/product-8.webp') }}"
                      />
                    </a>
                    <div class="flex flex-1 flex-col justify-between">
                      <div class="space-y-2.5">
                        <h4>
                          <a
                            class="text-gray-primary hover:text-primary-main line-clamp-2 text-base leading-6 font-medium"
                            href="product-details-6.html"
                            >Tropical Mangoes – Sweet, Fragrant &amp; Summer
                            Fresh Delight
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
                          <span class="text-gray-secondary text-sm">
                            (118)</span
                          >
                        </div>
                      </div>
                      <div class="mt-3 flex items-end justify-between">
                        <div class="flex items-center gap-2">
                          <span class="text-primary-main text-base font-medium"
                            >$28.56</span
                          >
                          <span
                            class="text-gray-tertiary text-base line-through"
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
                  <article
                    class="wow animate__fadeInUp flex flex-col gap-4 rounded-xl border border-gray-300 bg-white p-4 sm:flex-row"
                    data-wow-duration="1.2s"
                    data-wow-delay="0.7s"
                  >
                    <a
                      class="flex w-full shrink-0 items-center justify-center overflow-hidden rounded-xl sm:size-32"
                      href="product-details-6.html"
                    >
                      <img
                        alt=""
                        class="h-full w-full rounded-xl transition-transform duration-300 hover:scale-110"
                        src="{{ asset('theme/images/left-sidebar/1-col/product-9.webp') }}"
                      />
                    </a>
                    <div class="flex flex-1 flex-col justify-between">
                      <div class="space-y-2.5">
                        <h4>
                          <a
                            class="text-gray-primary hover:text-primary-main line-clamp-2 text-base leading-6 font-medium"
                            href="product-details-6.html"
                            >Sun-Ripened Pineapple – Tangy, Juicy &amp;
                            Perfectly Fresh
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
                          <span class="text-gray-secondary text-sm">
                            (118)</span
                          >
                        </div>
                      </div>
                      <div class="mt-3 flex items-end justify-between">
                        <div class="flex items-center gap-2">
                          <span class="text-primary-main text-base font-medium"
                            >$28.56</span
                          >
                          <span
                            class="text-gray-tertiary text-base line-through"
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
                  <article
                    class="wow animate__fadeInUp flex flex-col gap-4 rounded-xl border border-gray-300 bg-white p-4 sm:flex-row"
                    data-wow-duration="1.2s"
                    data-wow-delay="0.8s"
                  >
                    <a
                      class="flex w-full shrink-0 items-center justify-center overflow-hidden rounded-xl sm:size-32"
                      href="product-details-6.html"
                    >
                      <img
                        alt=""
                        class="h-full w-full rounded-xl transition-transform duration-300 hover:scale-110"
                        src="{{ asset('theme/images/left-sidebar/1-col/product-10.webp') }}"
                      />
                    </a>
                    <div class="flex flex-1 flex-col justify-between">
                      <div class="space-y-2.5">
                        <h4>
                          <a
                            class="text-gray-primary hover:text-primary-main line-clamp-2 text-base leading-6 font-medium"
                            href="product-details-6.html"
                            >Fresh Papaya – Soft, Sweet &amp; Nutrient Rich
                            Goodness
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
                          <span class="text-gray-secondary text-sm">
                            (118)</span
                          >
                        </div>
                      </div>
                      <div class="mt-3 flex items-end justify-between">
                        <div class="flex items-center gap-2">
                          <span class="text-primary-main text-base font-medium"
                            >$28.56</span
                          >
                          <span
                            class="text-gray-tertiary text-base line-through"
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
                <!-- Pagination -->
                <div class="mt-6 flex justify-center lg:mt-12">
                  @include('partials.common.pagination')
                </div>
              </div>
              <!-- Product Grid View -->
              <div class="mt-8" x-show="currentTab === 'grid'">
                <div
                  class="grid grid-cols-1 gap-6 sm:grid-cols-2 xl:grid-cols-3"
                >
                  <article
                    class="wow animate__fadeInUp flex flex-col gap-3.5 rounded-xl border border-gray-300 bg-white p-4"
                    data-wow-duration="1.2s"
                    data-wow-delay="0.0s"
                  >
                    <a
                      class="relative block overflow-hidden rounded-lg"
                      href="product-details-6.html"
                    >
                      <img
                        alt="product"
                        class="w-full scale-100 rounded-lg transition-transform duration-300 hover:scale-110"
                        src="{{ asset('theme/images/left-sidebar/3-col/product-1.webp') }}"
                      />
                    </a>
                    <h3
                      class="text-gray-primary hover:text-primary-main line-clamp-2 text-base leading-6 font-medium"
                    >
                      <a href="product-details-6.html">
                        Exotic Dragon Fruit – Vibrant, Mildly Sweet &amp; Super
                        Fresh
                      </a>
                    </h3>
                    <div class="flex items-center gap-1">
                      <svg
                        fill="none"
                        height="18"
                        viewbox="0 0 18 18"
                        width="18"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M13.1701 15.75C13.0501 15.7505 12.9318 15.7222 12.8251 15.6675L9.00009 13.665L5.17509 15.6675C4.92169 15.8008 4.61453 15.7781 4.38341 15.6092C4.15228 15.4402 4.03751 15.1544 4.08759 14.8725L4.83759 10.65L1.74759 7.65003C1.55113 7.45398 1.479 7.16547 1.56009 6.90003C1.64877 6.6281 1.8844 6.43028 2.16759 6.39003L6.44259 5.76753L8.32509 1.92003C8.4504 1.66129 8.71259 1.49695 9.00009 1.49695C9.28758 1.49695 9.54977 1.66129 9.67509 1.92003L11.5801 5.76003L15.8551 6.38253C16.1383 6.42278 16.3739 6.6206 16.4626 6.89253C16.5437 7.15797 16.4715 7.44648 16.2751 7.64253L13.1851 10.6425L13.9351 14.865C13.9898 15.1521 13.8727 15.4448 13.6351 15.615C13.4993 15.7102 13.3357 15.7577 13.1701 15.75Z"
                          fill="#FFC107"
                        ></path>
                      </svg>
                      <!-- 4 stars placeholder simplified -->
                      <svg
                        fill="none"
                        height="15"
                        viewbox="0 0 15 15"
                        width="15"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                          fill="#FFC107"
                        ></path>
                      </svg>
                      <svg
                        fill="none"
                        height="15"
                        viewbox="0 0 15 15"
                        width="15"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                          fill="#FFC107"
                        ></path>
                      </svg>
                      <svg
                        fill="none"
                        height="15"
                        viewbox="0 0 15 15"
                        width="15"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                          fill="#FFC107"
                        ></path>
                      </svg>
                      <svg
                        fill="none"
                        height="15"
                        viewbox="0 0 15 15"
                        width="15"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                          fill="#919EAB"
                        ></path>
                      </svg>
                      <span class="text-gray-secondary text-sm"> (145) </span>
                    </div>
                    <div class="flex items-center gap-3">
                      <span class="text-gray-primary text-base font-medium"
                        >$24.99</span
                      >
                      <span class="text-gray-tertiary text-sm line-through"
                        >$29.99</span
                      >
                    </div>
                    <div class="flex gap-3">
                      <button
                        class="hover:bg-primary-main hover:text-success-light text-gray-secondary hover:border-primary-main flex size-12 shrink-0 items-center justify-center rounded-lg border border-gray-300 bg-gray-100 transition-all duration-300"
                      >
                        <svg
                          fill="none"
                          height="20"
                          viewbox="0 0 20 20"
                          width="20"
                          xmlns="http://www.w3.org/2000/svg"
                        >
                          <path
                            d="M16.2201 3.32846C13.9854 1.95769 12.035 2.51009 10.8633 3.39001C10.3828 3.7508 10.1426 3.93119 10.0013 3.93119C9.85997 3.93119 9.61976 3.7508 9.13935 3.39002L9.13934 3.39001C7.96765 2.51009 6.01721 1.95769 3.7825 3.32846C0.849693 5.12745 0.186069 11.0624 6.95091 16.0695C8.2394 17.0232 8.88365 17.5 10.0013 17.5C11.119 17.5 11.7632 17.0232 13.0517 16.0695C19.8165 11.0624 19.1529 5.12745 16.2201 3.32846Z"
                            stroke="currentColor"
                            stroke-linecap="round"
                            stroke-width="1.5"
                          ></path>
                        </svg>
                      </button>
                      <button
                        class="hover:bg-primary-main hover:text-success-light text-gray-secondary hover:border-primary-main flex size-12 shrink-0 items-center justify-center rounded-lg border border-gray-300 bg-gray-100 transition-all duration-300"
                      >
                        <svg
                          fill="none"
                          height="20"
                          viewbox="0 0 20 20"
                          width="20"
                          xmlns="http://www.w3.org/2000/svg"
                        >
                          <path
                            d="M12.6376 0.833496L13.1359 1.76497C13.4728 2.39472 13.6412 2.70959 13.5298 2.84444C13.4185 2.97929 13.0516 2.87038 12.318 2.65256C11.5845 2.43479 10.8057 2.31762 9.9987 2.31762C5.62644 2.31762 2.08203 5.75721 2.08203 10.0002C2.08203 11.3995 2.46755 12.7114 3.14114 13.8414M7.35981 19.1668L6.8615 18.2354C6.5246 17.6056 6.35615 17.2907 6.46754 17.1559C6.57892 17.021 6.94577 17.1299 7.67944 17.3478C8.41294 17.5655 9.19172 17.6827 9.9987 17.6827C14.371 17.6827 17.9154 14.2431 17.9154 10.0002C17.9154 8.60084 17.5298 7.28889 16.8563 6.15889"
                            stroke="currentColor"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.5"
                          ></path>
                        </svg>
                      </button>
                      <button
                        class="bg-primary-main hover:bg-primary-main-dark text-success-light flex h-12 w-full flex-1 shrink-0 items-center justify-center gap-2 rounded-lg px-4 py-3 text-sm font-medium transition-all duration-300"
                      >
                        <svg
                          fill="none"
                          height="20"
                          viewbox="0 0 20 20"
                          width="20"
                          xmlns="http://www.w3.org/2000/svg"
                        >
                          <g clip-path="url(#clip0_37995_40602)">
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
                              d="M6.66667 16.6666L12.5 16.6666"
                              stroke="currentColor"
                              stroke-linecap="round"
                              stroke-width="1.5"
                            ></path>
                            <path
                              d="M1.6665 1.66663L2.47151 1.66663C3.25874 1.66663 3.94495 2.18712 4.13589 2.92907L6.61527 12.5637C6.74057 13.0506 6.63334 13.5664 6.32337 13.9679L5.52661 15"
                              stroke="currentColor"
                              stroke-linecap="round"
                              stroke-width="1.5"
                            ></path>
                          </g>
                        </svg>
                        Add to Cart
                      </button>
                    </div>
                  </article>
                  <article
                    class="wow animate__fadeInUp flex flex-col gap-3.5 rounded-xl border border-gray-300 bg-white p-4"
                    data-wow-duration="1.2s"
                    data-wow-delay="0.0s"
                  >
                    <a
                      class="relative block overflow-hidden rounded-lg"
                      href="product-details-6.html"
                    >
                      <img
                        alt="product"
                        class="w-full rounded-lg transition-transform duration-300 hover:scale-110"
                        src="{{ asset('theme/images/left-sidebar/3-col/product-2.webp') }}"
                      />
                    </a>
                    <h3
                      class="text-gray-primary hover:text-primary-main line-clamp-2 text-base leading-6 font-medium"
                    >
                      <a href="product-details-6.html">
                        Exotic Dragon Fruit – Vibrant, Mildly Sweet &amp; Super
                        Fresh
                      </a>
                    </h3>
                    <div class="flex items-center gap-1">
                      <svg
                        fill="none"
                        height="18"
                        viewbox="0 0 18 18"
                        width="18"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M13.1701 15.75C13.0501 15.7505 12.9318 15.7222 12.8251 15.6675L9.00009 13.665L5.17509 15.6675C4.92169 15.8008 4.61453 15.7781 4.38341 15.6092C4.15228 15.4402 4.03751 15.1544 4.08759 14.8725L4.83759 10.65L1.74759 7.65003C1.55113 7.45398 1.479 7.16547 1.56009 6.90003C1.64877 6.6281 1.8844 6.43028 2.16759 6.39003L6.44259 5.76753L8.32509 1.92003C8.4504 1.66129 8.71259 1.49695 9.00009 1.49695C9.28758 1.49695 9.54977 1.66129 9.67509 1.92003L11.5801 5.76003L15.8551 6.38253C16.1383 6.42278 16.3739 6.6206 16.4626 6.89253C16.5437 7.15797 16.4715 7.44648 16.2751 7.64253L13.1851 10.6425L13.9351 14.865C13.9898 15.1521 13.8727 15.4448 13.6351 15.615C13.4993 15.7102 13.3357 15.7577 13.1701 15.75Z"
                          fill="#FFC107"
                        ></path>
                      </svg>
                      <!-- 4 stars placeholder simplified -->
                      <svg
                        fill="none"
                        height="15"
                        viewbox="0 0 15 15"
                        width="15"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                          fill="#FFC107"
                        ></path>
                      </svg>
                      <svg
                        fill="none"
                        height="15"
                        viewbox="0 0 15 15"
                        width="15"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                          fill="#FFC107"
                        ></path>
                      </svg>
                      <svg
                        fill="none"
                        height="15"
                        viewbox="0 0 15 15"
                        width="15"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                          fill="#FFC107"
                        ></path>
                      </svg>
                      <svg
                        fill="none"
                        height="15"
                        viewbox="0 0 15 15"
                        width="15"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                          fill="#919EAB"
                        ></path>
                      </svg>
                      <span class="text-gray-secondary text-sm"> (145) </span>
                    </div>
                    <div class="flex items-center gap-3">
                      <span class="text-gray-primary text-base font-medium"
                        >$24.99</span
                      >
                      <span class="text-gray-tertiary text-sm line-through"
                        >$29.99</span
                      >
                    </div>
                    <div class="flex gap-3">
                      <button
                        class="hover:bg-primary-main hover:text-success-light text-gray-secondary hover:border-primary-main flex size-12 shrink-0 items-center justify-center rounded-lg border border-gray-300 bg-gray-100 transition-all duration-300"
                      >
                        <svg
                          fill="none"
                          height="20"
                          viewbox="0 0 20 20"
                          width="20"
                          xmlns="http://www.w3.org/2000/svg"
                        >
                          <path
                            d="M16.2201 3.32846C13.9854 1.95769 12.035 2.51009 10.8633 3.39001C10.3828 3.7508 10.1426 3.93119 10.0013 3.93119C9.85997 3.93119 9.61976 3.7508 9.13935 3.39002L9.13934 3.39001C7.96765 2.51009 6.01721 1.95769 3.7825 3.32846C0.849693 5.12745 0.186069 11.0624 6.95091 16.0695C8.2394 17.0232 8.88365 17.5 10.0013 17.5C11.119 17.5 11.7632 17.0232 13.0517 16.0695C19.8165 11.0624 19.1529 5.12745 16.2201 3.32846Z"
                            stroke="currentColor"
                            stroke-linecap="round"
                            stroke-width="1.5"
                          ></path>
                        </svg>
                      </button>
                      <button
                        class="hover:bg-primary-main hover:text-success-light text-gray-secondary hover:border-primary-main flex size-12 shrink-0 items-center justify-center rounded-lg border border-gray-300 bg-gray-100 transition-all duration-300"
                      >
                        <svg
                          fill="none"
                          height="20"
                          viewbox="0 0 20 20"
                          width="20"
                          xmlns="http://www.w3.org/2000/svg"
                        >
                          <path
                            d="M12.6376 0.833496L13.1359 1.76497C13.4728 2.39472 13.6412 2.70959 13.5298 2.84444C13.4185 2.97929 13.0516 2.87038 12.318 2.65256C11.5845 2.43479 10.8057 2.31762 9.9987 2.31762C5.62644 2.31762 2.08203 5.75721 2.08203 10.0002C2.08203 11.3995 2.46755 12.7114 3.14114 13.8414M7.35981 19.1668L6.8615 18.2354C6.5246 17.6056 6.35615 17.2907 6.46754 17.1559C6.57892 17.021 6.94577 17.1299 7.67944 17.3478C8.41294 17.5655 9.19172 17.6827 9.9987 17.6827C14.371 17.6827 17.9154 14.2431 17.9154 10.0002C17.9154 8.60084 17.5298 7.28889 16.8563 6.15889"
                            stroke="currentColor"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.5"
                          ></path>
                        </svg>
                      </button>
                      <button
                        class="bg-primary-main hover:bg-primary-main-dark text-success-light flex h-12 w-full flex-1 shrink-0 items-center justify-center gap-2 rounded-lg px-4 py-3 text-sm font-medium transition-all duration-300"
                      >
                        <svg
                          fill="none"
                          height="20"
                          viewbox="0 0 20 20"
                          width="20"
                          xmlns="http://www.w3.org/2000/svg"
                        >
                          <g clip-path="url(#clip0_37995_40602)">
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
                              d="M6.66667 16.6666L12.5 16.6666"
                              stroke="currentColor"
                              stroke-linecap="round"
                              stroke-width="1.5"
                            ></path>
                            <path
                              d="M1.6665 1.66663L2.47151 1.66663C3.25874 1.66663 3.94495 2.18712 4.13589 2.92907L6.61527 12.5637C6.74057 13.0506 6.63334 13.5664 6.32337 13.9679L5.52661 15"
                              stroke="currentColor"
                              stroke-linecap="round"
                              stroke-width="1.5"
                            ></path>
                          </g>
                        </svg>
                        Add to Cart
                      </button>
                    </div>
                  </article>
                  <article
                    class="wow animate__fadeInUp flex flex-col gap-3.5 rounded-xl border border-gray-300 bg-white p-4"
                    data-wow-duration="1.2s"
                    data-wow-delay="0.0s"
                  >
                    <a
                      class="relative block overflow-hidden rounded-lg"
                      href="product-details-6.html"
                    >
                      <img
                        alt="product"
                        class="w-full rounded-lg transition-transform duration-300 hover:scale-110"
                        src="{{ asset('theme/images/left-sidebar/3-col/product-3.webp') }}"
                      />
                    </a>
                    <h3
                      class="text-gray-primary hover:text-primary-main line-clamp-2 text-base leading-6 font-medium"
                    >
                      <a href="product-details-6.html">
                        Tangy Passion Fruit – Tropical Flavor with Refreshing
                        Twist
                      </a>
                    </h3>
                    <div class="flex items-center gap-1">
                      <svg
                        fill="none"
                        height="18"
                        viewbox="0 0 18 18"
                        width="18"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M13.1701 15.75C13.0501 15.7505 12.9318 15.7222 12.8251 15.6675L9.00009 13.665L5.17509 15.6675C4.92169 15.8008 4.61453 15.7781 4.38341 15.6092C4.15228 15.4402 4.03751 15.1544 4.08759 14.8725L4.83759 10.65L1.74759 7.65003C1.55113 7.45398 1.479 7.16547 1.56009 6.90003C1.64877 6.6281 1.8844 6.43028 2.16759 6.39003L6.44259 5.76753L8.32509 1.92003C8.4504 1.66129 8.71259 1.49695 9.00009 1.49695C9.28758 1.49695 9.54977 1.66129 9.67509 1.92003L11.5801 5.76003L15.8551 6.38253C16.1383 6.42278 16.3739 6.6206 16.4626 6.89253C16.5437 7.15797 16.4715 7.44648 16.2751 7.64253L13.1851 10.6425L13.9351 14.865C13.9898 15.1521 13.8727 15.4448 13.6351 15.615C13.4993 15.7102 13.3357 15.7577 13.1701 15.75Z"
                          fill="#FFC107"
                        ></path>
                      </svg>
                      <!-- 4 stars placeholder simplified -->
                      <svg
                        fill="none"
                        height="15"
                        viewbox="0 0 15 15"
                        width="15"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                          fill="#FFC107"
                        ></path>
                      </svg>
                      <svg
                        fill="none"
                        height="15"
                        viewbox="0 0 15 15"
                        width="15"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                          fill="#FFC107"
                        ></path>
                      </svg>
                      <svg
                        fill="none"
                        height="15"
                        viewbox="0 0 15 15"
                        width="15"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                          fill="#FFC107"
                        ></path>
                      </svg>
                      <svg
                        fill="none"
                        height="15"
                        viewbox="0 0 15 15"
                        width="15"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                          fill="#919EAB"
                        ></path>
                      </svg>
                      <span class="text-gray-secondary text-sm"> (145) </span>
                    </div>
                    <div class="flex items-center gap-3">
                      <span class="text-gray-primary text-base font-medium"
                        >$24.99</span
                      >
                      <span class="text-gray-tertiary text-sm line-through"
                        >$29.99</span
                      >
                    </div>
                    <div class="flex gap-3">
                      <button
                        class="hover:bg-primary-main hover:text-success-light text-gray-secondary hover:border-primary-main flex size-12 shrink-0 items-center justify-center rounded-lg border border-gray-300 bg-gray-100 transition-all duration-300"
                      >
                        <svg
                          fill="none"
                          height="20"
                          viewbox="0 0 20 20"
                          width="20"
                          xmlns="http://www.w3.org/2000/svg"
                        >
                          <path
                            d="M16.2201 3.32846C13.9854 1.95769 12.035 2.51009 10.8633 3.39001C10.3828 3.7508 10.1426 3.93119 10.0013 3.93119C9.85997 3.93119 9.61976 3.7508 9.13935 3.39002L9.13934 3.39001C7.96765 2.51009 6.01721 1.95769 3.7825 3.32846C0.849693 5.12745 0.186069 11.0624 6.95091 16.0695C8.2394 17.0232 8.88365 17.5 10.0013 17.5C11.119 17.5 11.7632 17.0232 13.0517 16.0695C19.8165 11.0624 19.1529 5.12745 16.2201 3.32846Z"
                            stroke="currentColor"
                            stroke-linecap="round"
                            stroke-width="1.5"
                          ></path>
                        </svg>
                      </button>
                      <button
                        class="hover:bg-primary-main hover:text-success-light text-gray-secondary hover:border-primary-main flex size-12 shrink-0 items-center justify-center rounded-lg border border-gray-300 bg-gray-100 transition-all duration-300"
                      >
                        <svg
                          fill="none"
                          height="20"
                          viewbox="0 0 20 20"
                          width="20"
                          xmlns="http://www.w3.org/2000/svg"
                        >
                          <path
                            d="M12.6376 0.833496L13.1359 1.76497C13.4728 2.39472 13.6412 2.70959 13.5298 2.84444C13.4185 2.97929 13.0516 2.87038 12.318 2.65256C11.5845 2.43479 10.8057 2.31762 9.9987 2.31762C5.62644 2.31762 2.08203 5.75721 2.08203 10.0002C2.08203 11.3995 2.46755 12.7114 3.14114 13.8414M7.35981 19.1668L6.8615 18.2354C6.5246 17.6056 6.35615 17.2907 6.46754 17.1559C6.57892 17.021 6.94577 17.1299 7.67944 17.3478C8.41294 17.5655 9.19172 17.6827 9.9987 17.6827C14.371 17.6827 17.9154 14.2431 17.9154 10.0002C17.9154 8.60084 17.5298 7.28889 16.8563 6.15889"
                            stroke="currentColor"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.5"
                          ></path>
                        </svg>
                      </button>
                      <button
                        class="bg-primary-main hover:bg-primary-main-dark text-success-light flex h-12 w-full flex-1 shrink-0 items-center justify-center gap-2 rounded-lg px-4 py-3 text-sm font-medium transition-all duration-300"
                      >
                        <svg
                          fill="none"
                          height="20"
                          viewbox="0 0 20 20"
                          width="20"
                          xmlns="http://www.w3.org/2000/svg"
                        >
                          <g clip-path="url(#clip0_37995_40602)">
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
                              d="M6.66667 16.6666L12.5 16.6666"
                              stroke="currentColor"
                              stroke-linecap="round"
                              stroke-width="1.5"
                            ></path>
                            <path
                              d="M1.6665 1.66663L2.47151 1.66663C3.25874 1.66663 3.94495 2.18712 4.13589 2.92907L6.61527 12.5637C6.74057 13.0506 6.63334 13.5664 6.32337 13.9679L5.52661 15"
                              stroke="currentColor"
                              stroke-linecap="round"
                              stroke-width="1.5"
                            ></path>
                          </g>
                        </svg>
                        Add to Cart
                      </button>
                    </div>
                  </article>
                  <article
                    class="wow animate__fadeInUp flex flex-col gap-3.5 rounded-xl border border-gray-300 bg-white p-4"
                    data-wow-duration="1.2s"
                    data-wow-delay="0.1s"
                  >
                    <a
                      class="relative block overflow-hidden rounded-lg"
                      href="product-details-6.html"
                    >
                      <img
                        alt="product"
                        class="w-full rounded-lg transition-transform duration-300 hover:scale-110"
                        src="{{ asset('theme/images/left-sidebar/3-col/product-4.webp') }}"
                      />
                    </a>
                    <h3
                      class="text-gray-primary hover:text-primary-main line-clamp-2 text-base leading-6 font-medium"
                    >
                      <a href="product-details-6.html">
                        Natural Wood Apple – Rich Flavor &amp; Traditional
                        Goodness
                      </a>
                    </h3>
                    <div class="flex items-center gap-1">
                      <svg
                        fill="none"
                        height="18"
                        viewbox="0 0 18 18"
                        width="18"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M13.1701 15.75C13.0501 15.7505 12.9318 15.7222 12.8251 15.6675L9.00009 13.665L5.17509 15.6675C4.92169 15.8008 4.61453 15.7781 4.38341 15.6092C4.15228 15.4402 4.03751 15.1544 4.08759 14.8725L4.83759 10.65L1.74759 7.65003C1.55113 7.45398 1.479 7.16547 1.56009 6.90003C1.64877 6.6281 1.8844 6.43028 2.16759 6.39003L6.44259 5.76753L8.32509 1.92003C8.4504 1.66129 8.71259 1.49695 9.00009 1.49695C9.28758 1.49695 9.54977 1.66129 9.67509 1.92003L11.5801 5.76003L15.8551 6.38253C16.1383 6.42278 16.3739 6.6206 16.4626 6.89253C16.5437 7.15797 16.4715 7.44648 16.2751 7.64253L13.1851 10.6425L13.9351 14.865C13.9898 15.1521 13.8727 15.4448 13.6351 15.615C13.4993 15.7102 13.3357 15.7577 13.1701 15.75Z"
                          fill="#FFC107"
                        ></path>
                      </svg>
                      <!-- 4 stars placeholder simplified -->
                      <svg
                        fill="none"
                        height="15"
                        viewbox="0 0 15 15"
                        width="15"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                          fill="#FFC107"
                        ></path>
                      </svg>
                      <svg
                        fill="none"
                        height="15"
                        viewbox="0 0 15 15"
                        width="15"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                          fill="#FFC107"
                        ></path>
                      </svg>
                      <svg
                        fill="none"
                        height="15"
                        viewbox="0 0 15 15"
                        width="15"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                          fill="#FFC107"
                        ></path>
                      </svg>
                      <svg
                        fill="none"
                        height="15"
                        viewbox="0 0 15 15"
                        width="15"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                          fill="#919EAB"
                        ></path>
                      </svg>
                      <span class="text-gray-secondary text-sm"> (145) </span>
                    </div>
                    <div class="flex items-center gap-3">
                      <span class="text-gray-primary text-base font-medium"
                        >$24.99</span
                      >
                      <span class="text-gray-tertiary text-sm line-through"
                        >$29.99</span
                      >
                    </div>
                    <div class="flex gap-3">
                      <button
                        class="hover:bg-primary-main hover:text-success-light text-gray-secondary hover:border-primary-main flex size-12 shrink-0 items-center justify-center rounded-lg border border-gray-300 bg-gray-100 transition-all duration-300"
                      >
                        <svg
                          fill="none"
                          height="20"
                          viewbox="0 0 20 20"
                          width="20"
                          xmlns="http://www.w3.org/2000/svg"
                        >
                          <path
                            d="M16.2201 3.32846C13.9854 1.95769 12.035 2.51009 10.8633 3.39001C10.3828 3.7508 10.1426 3.93119 10.0013 3.93119C9.85997 3.93119 9.61976 3.7508 9.13935 3.39002L9.13934 3.39001C7.96765 2.51009 6.01721 1.95769 3.7825 3.32846C0.849693 5.12745 0.186069 11.0624 6.95091 16.0695C8.2394 17.0232 8.88365 17.5 10.0013 17.5C11.119 17.5 11.7632 17.0232 13.0517 16.0695C19.8165 11.0624 19.1529 5.12745 16.2201 3.32846Z"
                            stroke="currentColor"
                            stroke-linecap="round"
                            stroke-width="1.5"
                          ></path>
                        </svg>
                      </button>
                      <button
                        class="hover:bg-primary-main hover:text-success-light text-gray-secondary hover:border-primary-main flex size-12 shrink-0 items-center justify-center rounded-lg border border-gray-300 bg-gray-100 transition-all duration-300"
                      >
                        <svg
                          fill="none"
                          height="20"
                          viewbox="0 0 20 20"
                          width="20"
                          xmlns="http://www.w3.org/2000/svg"
                        >
                          <path
                            d="M12.6376 0.833496L13.1359 1.76497C13.4728 2.39472 13.6412 2.70959 13.5298 2.84444C13.4185 2.97929 13.0516 2.87038 12.318 2.65256C11.5845 2.43479 10.8057 2.31762 9.9987 2.31762C5.62644 2.31762 2.08203 5.75721 2.08203 10.0002C2.08203 11.3995 2.46755 12.7114 3.14114 13.8414M7.35981 19.1668L6.8615 18.2354C6.5246 17.6056 6.35615 17.2907 6.46754 17.1559C6.57892 17.021 6.94577 17.1299 7.67944 17.3478C8.41294 17.5655 9.19172 17.6827 9.9987 17.6827C14.371 17.6827 17.9154 14.2431 17.9154 10.0002C17.9154 8.60084 17.5298 7.28889 16.8563 6.15889"
                            stroke="currentColor"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.5"
                          ></path>
                        </svg>
                      </button>
                      <button
                        class="bg-primary-main hover:bg-primary-main-dark text-success-light flex h-12 w-full flex-1 shrink-0 items-center justify-center gap-2 rounded-lg px-4 py-3 text-sm font-medium transition-all duration-300"
                      >
                        <svg
                          fill="none"
                          height="20"
                          viewbox="0 0 20 20"
                          width="20"
                          xmlns="http://www.w3.org/2000/svg"
                        >
                          <g clip-path="url(#clip0_37995_40602)">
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
                              d="M6.66667 16.6666L12.5 16.6666"
                              stroke="currentColor"
                              stroke-linecap="round"
                              stroke-width="1.5"
                            ></path>
                            <path
                              d="M1.6665 1.66663L2.47151 1.66663C3.25874 1.66663 3.94495 2.18712 4.13589 2.92907L6.61527 12.5637C6.74057 13.0506 6.63334 13.5664 6.32337 13.9679L5.52661 15"
                              stroke="currentColor"
                              stroke-linecap="round"
                              stroke-width="1.5"
                            ></path>
                          </g>
                        </svg>
                        Add to Cart
                      </button>
                    </div>
                  </article>
                  <article
                    class="wow animate__fadeInUp flex flex-col gap-3.5 rounded-xl border border-gray-300 bg-white p-4"
                    data-wow-duration="1.2s"
                    data-wow-delay="0.1s"
                  >
                    <a
                      class="relative block overflow-hidden rounded-lg"
                      href="product-details-6.html"
                    >
                      <img
                        alt="product"
                        class="w-full rounded-lg transition-transform duration-300 hover:scale-110"
                        src="{{ asset('theme/images/left-sidebar/3-col/product-5.webp') }}"
                      />
                    </a>
                    <h3
                      class="text-gray-primary hover:text-primary-main line-clamp-2 text-base leading-6 font-medium"
                    >
                      <a href="product-details-6.html">
                        Natural Wood Apple – Rich Flavor &amp; Traditional
                        Goodness
                      </a>
                    </h3>
                    <div class="flex items-center gap-1">
                      <svg
                        fill="none"
                        height="18"
                        viewbox="0 0 18 18"
                        width="18"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M13.1701 15.75C13.0501 15.7505 12.9318 15.7222 12.8251 15.6675L9.00009 13.665L5.17509 15.6675C4.92169 15.8008 4.61453 15.7781 4.38341 15.6092C4.15228 15.4402 4.03751 15.1544 4.08759 14.8725L4.83759 10.65L1.74759 7.65003C1.55113 7.45398 1.479 7.16547 1.56009 6.90003C1.64877 6.6281 1.8844 6.43028 2.16759 6.39003L6.44259 5.76753L8.32509 1.92003C8.4504 1.66129 8.71259 1.49695 9.00009 1.49695C9.28758 1.49695 9.54977 1.66129 9.67509 1.92003L11.5801 5.76003L15.8551 6.38253C16.1383 6.42278 16.3739 6.6206 16.4626 6.89253C16.5437 7.15797 16.4715 7.44648 16.2751 7.64253L13.1851 10.6425L13.9351 14.865C13.9898 15.1521 13.8727 15.4448 13.6351 15.615C13.4993 15.7102 13.3357 15.7577 13.1701 15.75Z"
                          fill="#FFC107"
                        ></path>
                      </svg>
                      <!-- 4 stars placeholder simplified -->
                      <svg
                        fill="none"
                        height="15"
                        viewbox="0 0 15 15"
                        width="15"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                          fill="#FFC107"
                        ></path>
                      </svg>
                      <svg
                        fill="none"
                        height="15"
                        viewbox="0 0 15 15"
                        width="15"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                          fill="#FFC107"
                        ></path>
                      </svg>
                      <svg
                        fill="none"
                        height="15"
                        viewbox="0 0 15 15"
                        width="15"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                          fill="#FFC107"
                        ></path>
                      </svg>
                      <svg
                        fill="none"
                        height="15"
                        viewbox="0 0 15 15"
                        width="15"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                          fill="#919EAB"
                        ></path>
                      </svg>
                      <span class="text-gray-secondary text-sm"> (145) </span>
                    </div>
                    <div class="flex items-center gap-3">
                      <span class="text-gray-primary text-base font-medium"
                        >$24.99</span
                      >
                      <span class="text-gray-tertiary text-sm line-through"
                        >$29.99</span
                      >
                    </div>
                    <div class="flex gap-3">
                      <button
                        class="hover:bg-primary-main hover:text-success-light text-gray-secondary hover:border-primary-main flex size-12 shrink-0 items-center justify-center rounded-lg border border-gray-300 bg-gray-100 transition-all duration-300"
                      >
                        <svg
                          fill="none"
                          height="20"
                          viewbox="0 0 20 20"
                          width="20"
                          xmlns="http://www.w3.org/2000/svg"
                        >
                          <path
                            d="M16.2201 3.32846C13.9854 1.95769 12.035 2.51009 10.8633 3.39001C10.3828 3.7508 10.1426 3.93119 10.0013 3.93119C9.85997 3.93119 9.61976 3.7508 9.13935 3.39002L9.13934 3.39001C7.96765 2.51009 6.01721 1.95769 3.7825 3.32846C0.849693 5.12745 0.186069 11.0624 6.95091 16.0695C8.2394 17.0232 8.88365 17.5 10.0013 17.5C11.119 17.5 11.7632 17.0232 13.0517 16.0695C19.8165 11.0624 19.1529 5.12745 16.2201 3.32846Z"
                            stroke="currentColor"
                            stroke-linecap="round"
                            stroke-width="1.5"
                          ></path>
                        </svg>
                      </button>
                      <button
                        class="hover:bg-primary-main hover:text-success-light text-gray-secondary hover:border-primary-main flex size-12 shrink-0 items-center justify-center rounded-lg border border-gray-300 bg-gray-100 transition-all duration-300"
                      >
                        <svg
                          fill="none"
                          height="20"
                          viewbox="0 0 20 20"
                          width="20"
                          xmlns="http://www.w3.org/2000/svg"
                        >
                          <path
                            d="M12.6376 0.833496L13.1359 1.76497C13.4728 2.39472 13.6412 2.70959 13.5298 2.84444C13.4185 2.97929 13.0516 2.87038 12.318 2.65256C11.5845 2.43479 10.8057 2.31762 9.9987 2.31762C5.62644 2.31762 2.08203 5.75721 2.08203 10.0002C2.08203 11.3995 2.46755 12.7114 3.14114 13.8414M7.35981 19.1668L6.8615 18.2354C6.5246 17.6056 6.35615 17.2907 6.46754 17.1559C6.57892 17.021 6.94577 17.1299 7.67944 17.3478C8.41294 17.5655 9.19172 17.6827 9.9987 17.6827C14.371 17.6827 17.9154 14.2431 17.9154 10.0002C17.9154 8.60084 17.5298 7.28889 16.8563 6.15889"
                            stroke="currentColor"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.5"
                          ></path>
                        </svg>
                      </button>
                      <button
                        class="bg-primary-main hover:bg-primary-main-dark text-success-light flex h-12 w-full flex-1 shrink-0 items-center justify-center gap-2 rounded-lg px-4 py-3 text-sm font-medium transition-all duration-300"
                      >
                        <svg
                          fill="none"
                          height="20"
                          viewbox="0 0 20 20"
                          width="20"
                          xmlns="http://www.w3.org/2000/svg"
                        >
                          <g clip-path="url(#clip0_37995_40602)">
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
                              d="M6.66667 16.6666L12.5 16.6666"
                              stroke="currentColor"
                              stroke-linecap="round"
                              stroke-width="1.5"
                            ></path>
                            <path
                              d="M1.6665 1.66663L2.47151 1.66663C3.25874 1.66663 3.94495 2.18712 4.13589 2.92907L6.61527 12.5637C6.74057 13.0506 6.63334 13.5664 6.32337 13.9679L5.52661 15"
                              stroke="currentColor"
                              stroke-linecap="round"
                              stroke-width="1.5"
                            ></path>
                          </g>
                        </svg>
                        Add to Cart
                      </button>
                    </div>
                  </article>
                  <article
                    class="wow animate__fadeInUp flex flex-col gap-3.5 rounded-xl border border-gray-300 bg-white p-4"
                    data-wow-duration="1.2s"
                    data-wow-delay="0.1s"
                  >
                    <a
                      class="relative block overflow-hidden rounded-lg"
                      href="product-details-6.html"
                    >
                      <img
                        alt="product"
                        class="w-full rounded-lg transition-transform duration-300 hover:scale-110"
                        src="{{ asset('theme/images/left-sidebar/3-col/product-6.webp') }}"
                      />
                    </a>
                    <h3
                      class="text-gray-primary hover:text-primary-main line-clamp-2 text-base leading-6 font-medium"
                    >
                      <a href="product-details-6.html">
                        Natural Wood Apple – Rich Flavor &amp; Traditional
                        Goodness
                      </a>
                    </h3>
                    <div class="flex items-center gap-1">
                      <svg
                        fill="none"
                        height="18"
                        viewbox="0 0 18 18"
                        width="18"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M13.1701 15.75C13.0501 15.7505 12.9318 15.7222 12.8251 15.6675L9.00009 13.665L5.17509 15.6675C4.92169 15.8008 4.61453 15.7781 4.38341 15.6092C4.15228 15.4402 4.03751 15.1544 4.08759 14.8725L4.83759 10.65L1.74759 7.65003C1.55113 7.45398 1.479 7.16547 1.56009 6.90003C1.64877 6.6281 1.8844 6.43028 2.16759 6.39003L6.44259 5.76753L8.32509 1.92003C8.4504 1.66129 8.71259 1.49695 9.00009 1.49695C9.28758 1.49695 9.54977 1.66129 9.67509 1.92003L11.5801 5.76003L15.8551 6.38253C16.1383 6.42278 16.3739 6.6206 16.4626 6.89253C16.5437 7.15797 16.4715 7.44648 16.2751 7.64253L13.1851 10.6425L13.9351 14.865C13.9898 15.1521 13.8727 15.4448 13.6351 15.615C13.4993 15.7102 13.3357 15.7577 13.1701 15.75Z"
                          fill="#FFC107"
                        ></path>
                      </svg>
                      <!-- 4 stars placeholder simplified -->
                      <svg
                        fill="none"
                        height="15"
                        viewbox="0 0 15 15"
                        width="15"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                          fill="#FFC107"
                        ></path>
                      </svg>
                      <svg
                        fill="none"
                        height="15"
                        viewbox="0 0 15 15"
                        width="15"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                          fill="#FFC107"
                        ></path>
                      </svg>
                      <svg
                        fill="none"
                        height="15"
                        viewbox="0 0 15 15"
                        width="15"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                          fill="#FFC107"
                        ></path>
                      </svg>
                      <svg
                        fill="none"
                        height="15"
                        viewbox="0 0 15 15"
                        width="15"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                          fill="#919EAB"
                        ></path>
                      </svg>
                      <span class="text-gray-secondary text-sm"> (145) </span>
                    </div>
                    <div class="flex items-center gap-3">
                      <span class="text-gray-primary text-base font-medium"
                        >$24.99</span
                      >
                      <span class="text-gray-tertiary text-sm line-through"
                        >$29.99</span
                      >
                    </div>
                    <div class="flex gap-3">
                      <button
                        class="hover:bg-primary-main hover:text-success-light text-gray-secondary hover:border-primary-main flex size-12 shrink-0 items-center justify-center rounded-lg border border-gray-300 bg-gray-100 transition-all duration-300"
                      >
                        <svg
                          fill="none"
                          height="20"
                          viewbox="0 0 20 20"
                          width="20"
                          xmlns="http://www.w3.org/2000/svg"
                        >
                          <path
                            d="M16.2201 3.32846C13.9854 1.95769 12.035 2.51009 10.8633 3.39001C10.3828 3.7508 10.1426 3.93119 10.0013 3.93119C9.85997 3.93119 9.61976 3.7508 9.13935 3.39002L9.13934 3.39001C7.96765 2.51009 6.01721 1.95769 3.7825 3.32846C0.849693 5.12745 0.186069 11.0624 6.95091 16.0695C8.2394 17.0232 8.88365 17.5 10.0013 17.5C11.119 17.5 11.7632 17.0232 13.0517 16.0695C19.8165 11.0624 19.1529 5.12745 16.2201 3.32846Z"
                            stroke="currentColor"
                            stroke-linecap="round"
                            stroke-width="1.5"
                          ></path>
                        </svg>
                      </button>
                      <button
                        class="hover:bg-primary-main hover:text-success-light text-gray-secondary hover:border-primary-main flex size-12 shrink-0 items-center justify-center rounded-lg border border-gray-300 bg-gray-100 transition-all duration-300"
                      >
                        <svg
                          fill="none"
                          height="20"
                          viewbox="0 0 20 20"
                          width="20"
                          xmlns="http://www.w3.org/2000/svg"
                        >
                          <path
                            d="M12.6376 0.833496L13.1359 1.76497C13.4728 2.39472 13.6412 2.70959 13.5298 2.84444C13.4185 2.97929 13.0516 2.87038 12.318 2.65256C11.5845 2.43479 10.8057 2.31762 9.9987 2.31762C5.62644 2.31762 2.08203 5.75721 2.08203 10.0002C2.08203 11.3995 2.46755 12.7114 3.14114 13.8414M7.35981 19.1668L6.8615 18.2354C6.5246 17.6056 6.35615 17.2907 6.46754 17.1559C6.57892 17.021 6.94577 17.1299 7.67944 17.3478C8.41294 17.5655 9.19172 17.6827 9.9987 17.6827C14.371 17.6827 17.9154 14.2431 17.9154 10.0002C17.9154 8.60084 17.5298 7.28889 16.8563 6.15889"
                            stroke="currentColor"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.5"
                          ></path>
                        </svg>
                      </button>
                      <button
                        class="bg-primary-main hover:bg-primary-main-dark text-success-light flex h-12 w-full flex-1 shrink-0 items-center justify-center gap-2 rounded-lg px-4 py-3 text-sm font-medium transition-all duration-300"
                      >
                        <svg
                          fill="none"
                          height="20"
                          viewbox="0 0 20 20"
                          width="20"
                          xmlns="http://www.w3.org/2000/svg"
                        >
                          <g clip-path="url(#clip0_37995_40602)">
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
                              d="M6.66667 16.6666L12.5 16.6666"
                              stroke="currentColor"
                              stroke-linecap="round"
                              stroke-width="1.5"
                            ></path>
                            <path
                              d="M1.6665 1.66663L2.47151 1.66663C3.25874 1.66663 3.94495 2.18712 4.13589 2.92907L6.61527 12.5637C6.74057 13.0506 6.63334 13.5664 6.32337 13.9679L5.52661 15"
                              stroke="currentColor"
                              stroke-linecap="round"
                              stroke-width="1.5"
                            ></path>
                          </g>
                        </svg>
                        Add to Cart
                      </button>
                    </div>
                  </article>
                  <article
                    class="wow animate__fadeInUp flex flex-col gap-3.5 rounded-xl border border-gray-300 bg-white p-4"
                    data-wow-duration="1.2s"
                    data-wow-delay="0.2s"
                  >
                    <a
                      class="relative block overflow-hidden rounded-lg"
                      href="product-details-6.html"
                    >
                      <img
                        alt="product"
                        class="w-full rounded-lg transition-transform duration-300 hover:scale-110"
                        src="{{ asset('theme/images/left-sidebar/3-col/product-7.webp') }}"
                      />
                    </a>
                    <h3
                      class="text-gray-primary hover:text-primary-main line-clamp-2 text-base leading-6 font-medium"
                    >
                      <a href="product-details-6.html">
                        Creamy Sugar Apples – Soft, Sweet &amp; Tropical Delight
                      </a>
                    </h3>
                    <div class="flex items-center gap-1">
                      <svg
                        fill="none"
                        height="18"
                        viewbox="0 0 18 18"
                        width="18"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M13.1701 15.75C13.0501 15.7505 12.9318 15.7222 12.8251 15.6675L9.00009 13.665L5.17509 15.6675C4.92169 15.8008 4.61453 15.7781 4.38341 15.6092C4.15228 15.4402 4.03751 15.1544 4.08759 14.8725L4.83759 10.65L1.74759 7.65003C1.55113 7.45398 1.479 7.16547 1.56009 6.90003C1.64877 6.6281 1.8844 6.43028 2.16759 6.39003L6.44259 5.76753L8.32509 1.92003C8.4504 1.66129 8.71259 1.49695 9.00009 1.49695C9.28758 1.49695 9.54977 1.66129 9.67509 1.92003L11.5801 5.76003L15.8551 6.38253C16.1383 6.42278 16.3739 6.6206 16.4626 6.89253C16.5437 7.15797 16.4715 7.44648 16.2751 7.64253L13.1851 10.6425L13.9351 14.865C13.9898 15.1521 13.8727 15.4448 13.6351 15.615C13.4993 15.7102 13.3357 15.7577 13.1701 15.75Z"
                          fill="#FFC107"
                        ></path>
                      </svg>
                      <!-- 4 stars placeholder simplified -->
                      <svg
                        fill="none"
                        height="15"
                        viewbox="0 0 15 15"
                        width="15"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                          fill="#FFC107"
                        ></path>
                      </svg>
                      <svg
                        fill="none"
                        height="15"
                        viewbox="0 0 15 15"
                        width="15"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                          fill="#FFC107"
                        ></path>
                      </svg>
                      <svg
                        fill="none"
                        height="15"
                        viewbox="0 0 15 15"
                        width="15"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                          fill="#FFC107"
                        ></path>
                      </svg>
                      <svg
                        fill="none"
                        height="15"
                        viewbox="0 0 15 15"
                        width="15"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                          fill="#919EAB"
                        ></path>
                      </svg>
                      <span class="text-gray-secondary text-sm"> (145) </span>
                    </div>
                    <div class="flex items-center gap-3">
                      <span class="text-gray-primary text-base font-medium"
                        >$24.99</span
                      >
                      <span class="text-gray-tertiary text-sm line-through"
                        >$29.99</span
                      >
                    </div>
                    <div class="flex gap-3">
                      <button
                        class="hover:bg-primary-main hover:text-success-light text-gray-secondary hover:border-primary-main flex size-12 shrink-0 items-center justify-center rounded-lg border border-gray-300 bg-gray-100 transition-all duration-300"
                      >
                        <svg
                          fill="none"
                          height="20"
                          viewbox="0 0 20 20"
                          width="20"
                          xmlns="http://www.w3.org/2000/svg"
                        >
                          <path
                            d="M16.2201 3.32846C13.9854 1.95769 12.035 2.51009 10.8633 3.39001C10.3828 3.7508 10.1426 3.93119 10.0013 3.93119C9.85997 3.93119 9.61976 3.7508 9.13935 3.39002L9.13934 3.39001C7.96765 2.51009 6.01721 1.95769 3.7825 3.32846C0.849693 5.12745 0.186069 11.0624 6.95091 16.0695C8.2394 17.0232 8.88365 17.5 10.0013 17.5C11.119 17.5 11.7632 17.0232 13.0517 16.0695C19.8165 11.0624 19.1529 5.12745 16.2201 3.32846Z"
                            stroke="currentColor"
                            stroke-linecap="round"
                            stroke-width="1.5"
                          ></path>
                        </svg>
                      </button>
                      <button
                        class="hover:bg-primary-main hover:text-success-light text-gray-secondary hover:border-primary-main flex size-12 shrink-0 items-center justify-center rounded-lg border border-gray-300 bg-gray-100 transition-all duration-300"
                      >
                        <svg
                          fill="none"
                          height="20"
                          viewbox="0 0 20 20"
                          width="20"
                          xmlns="http://www.w3.org/2000/svg"
                        >
                          <path
                            d="M12.6376 0.833496L13.1359 1.76497C13.4728 2.39472 13.6412 2.70959 13.5298 2.84444C13.4185 2.97929 13.0516 2.87038 12.318 2.65256C11.5845 2.43479 10.8057 2.31762 9.9987 2.31762C5.62644 2.31762 2.08203 5.75721 2.08203 10.0002C2.08203 11.3995 2.46755 12.7114 3.14114 13.8414M7.35981 19.1668L6.8615 18.2354C6.5246 17.6056 6.35615 17.2907 6.46754 17.1559C6.57892 17.021 6.94577 17.1299 7.67944 17.3478C8.41294 17.5655 9.19172 17.6827 9.9987 17.6827C14.371 17.6827 17.9154 14.2431 17.9154 10.0002C17.9154 8.60084 17.5298 7.28889 16.8563 6.15889"
                            stroke="currentColor"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.5"
                          ></path>
                        </svg>
                      </button>
                      <button
                        class="bg-primary-main hover:bg-primary-main-dark text-success-light flex h-12 w-full flex-1 shrink-0 items-center justify-center gap-2 rounded-lg px-4 py-3 text-sm font-medium transition-all duration-300"
                      >
                        <svg
                          fill="none"
                          height="20"
                          viewbox="0 0 20 20"
                          width="20"
                          xmlns="http://www.w3.org/2000/svg"
                        >
                          <g clip-path="url(#clip0_37995_40602)">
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
                              d="M6.66667 16.6666L12.5 16.6666"
                              stroke="currentColor"
                              stroke-linecap="round"
                              stroke-width="1.5"
                            ></path>
                            <path
                              d="M1.6665 1.66663L2.47151 1.66663C3.25874 1.66663 3.94495 2.18712 4.13589 2.92907L6.61527 12.5637C6.74057 13.0506 6.63334 13.5664 6.32337 13.9679L5.52661 15"
                              stroke="currentColor"
                              stroke-linecap="round"
                              stroke-width="1.5"
                            ></path>
                          </g>
                        </svg>
                        Add to Cart
                      </button>
                    </div>
                  </article>
                  <article
                    class="wow animate__fadeInUp flex flex-col gap-3.5 rounded-xl border border-gray-300 bg-white p-4"
                    data-wow-duration="1.2s"
                    data-wow-delay="0.2s"
                  >
                    <a
                      class="relative block overflow-hidden rounded-lg"
                      href="product-details-6.html"
                    >
                      <img
                        alt="product"
                        class="w-full rounded-lg transition-transform duration-300 hover:scale-110"
                        src="{{ asset('theme/images/left-sidebar/3-col/product-8.webp') }}"
                      />
                    </a>
                    <h3
                      class="text-gray-primary hover:text-primary-main line-clamp-2 text-base leading-6 font-medium"
                    >
                      <a href="product-details-6.html">
                        Seasonal Palm Fruit – Cooling, Juicy &amp; Naturally
                        Sweet
                      </a>
                    </h3>
                    <div class="flex items-center gap-1">
                      <svg
                        fill="none"
                        height="18"
                        viewbox="0 0 18 18"
                        width="18"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M13.1701 15.75C13.0501 15.7505 12.9318 15.7222 12.8251 15.6675L9.00009 13.665L5.17509 15.6675C4.92169 15.8008 4.61453 15.7781 4.38341 15.6092C4.15228 15.4402 4.03751 15.1544 4.08759 14.8725L4.83759 10.65L1.74759 7.65003C1.55113 7.45398 1.479 7.16547 1.56009 6.90003C1.64877 6.6281 1.8844 6.43028 2.16759 6.39003L6.44259 5.76753L8.32509 1.92003C8.4504 1.66129 8.71259 1.49695 9.00009 1.49695C9.28758 1.49695 9.54977 1.66129 9.67509 1.92003L11.5801 5.76003L15.8551 6.38253C16.1383 6.42278 16.3739 6.6206 16.4626 6.89253C16.5437 7.15797 16.4715 7.44648 16.2751 7.64253L13.1851 10.6425L13.9351 14.865C13.9898 15.1521 13.8727 15.4448 13.6351 15.615C13.4993 15.7102 13.3357 15.7577 13.1701 15.75Z"
                          fill="#FFC107"
                        ></path>
                      </svg>
                      <!-- 4 stars placeholder simplified -->
                      <svg
                        fill="none"
                        height="15"
                        viewbox="0 0 15 15"
                        width="15"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                          fill="#FFC107"
                        ></path>
                      </svg>
                      <svg
                        fill="none"
                        height="15"
                        viewbox="0 0 15 15"
                        width="15"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                          fill="#FFC107"
                        ></path>
                      </svg>
                      <svg
                        fill="none"
                        height="15"
                        viewbox="0 0 15 15"
                        width="15"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                          fill="#FFC107"
                        ></path>
                      </svg>
                      <svg
                        fill="none"
                        height="15"
                        viewbox="0 0 15 15"
                        width="15"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                          fill="#919EAB"
                        ></path>
                      </svg>
                      <span class="text-gray-secondary text-sm"> (145) </span>
                    </div>
                    <div class="flex items-center gap-3">
                      <span class="text-gray-primary text-base font-medium"
                        >$24.99</span
                      >
                      <span class="text-gray-tertiary text-sm line-through"
                        >$29.99</span
                      >
                    </div>
                    <div class="flex gap-3">
                      <button
                        class="hover:bg-primary-main hover:text-success-light text-gray-secondary hover:border-primary-main flex size-12 shrink-0 items-center justify-center rounded-lg border border-gray-300 bg-gray-100 transition-all duration-300"
                      >
                        <svg
                          fill="none"
                          height="20"
                          viewbox="0 0 20 20"
                          width="20"
                          xmlns="http://www.w3.org/2000/svg"
                        >
                          <path
                            d="M16.2201 3.32846C13.9854 1.95769 12.035 2.51009 10.8633 3.39001C10.3828 3.7508 10.1426 3.93119 10.0013 3.93119C9.85997 3.93119 9.61976 3.7508 9.13935 3.39002L9.13934 3.39001C7.96765 2.51009 6.01721 1.95769 3.7825 3.32846C0.849693 5.12745 0.186069 11.0624 6.95091 16.0695C8.2394 17.0232 8.88365 17.5 10.0013 17.5C11.119 17.5 11.7632 17.0232 13.0517 16.0695C19.8165 11.0624 19.1529 5.12745 16.2201 3.32846Z"
                            stroke="currentColor"
                            stroke-linecap="round"
                            stroke-width="1.5"
                          ></path>
                        </svg>
                      </button>
                      <button
                        class="hover:bg-primary-main hover:text-success-light text-gray-secondary hover:border-primary-main flex size-12 shrink-0 items-center justify-center rounded-lg border border-gray-300 bg-gray-100 transition-all duration-300"
                      >
                        <svg
                          fill="none"
                          height="20"
                          viewbox="0 0 20 20"
                          width="20"
                          xmlns="http://www.w3.org/2000/svg"
                        >
                          <path
                            d="M12.6376 0.833496L13.1359 1.76497C13.4728 2.39472 13.6412 2.70959 13.5298 2.84444C13.4185 2.97929 13.0516 2.87038 12.318 2.65256C11.5845 2.43479 10.8057 2.31762 9.9987 2.31762C5.62644 2.31762 2.08203 5.75721 2.08203 10.0002C2.08203 11.3995 2.46755 12.7114 3.14114 13.8414M7.35981 19.1668L6.8615 18.2354C6.5246 17.6056 6.35615 17.2907 6.46754 17.1559C6.57892 17.021 6.94577 17.1299 7.67944 17.3478C8.41294 17.5655 9.19172 17.6827 9.9987 17.6827C14.371 17.6827 17.9154 14.2431 17.9154 10.0002C17.9154 8.60084 17.5298 7.28889 16.8563 6.15889"
                            stroke="currentColor"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.5"
                          ></path>
                        </svg>
                      </button>
                      <button
                        class="bg-primary-main hover:bg-primary-main-dark text-success-light flex h-12 w-full flex-1 shrink-0 items-center justify-center gap-2 rounded-lg px-4 py-3 text-sm font-medium transition-all duration-300"
                      >
                        <svg
                          fill="none"
                          height="20"
                          viewbox="0 0 20 20"
                          width="20"
                          xmlns="http://www.w3.org/2000/svg"
                        >
                          <g clip-path="url(#clip0_37995_40602)">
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
                              d="M6.66667 16.6666L12.5 16.6666"
                              stroke="currentColor"
                              stroke-linecap="round"
                              stroke-width="1.5"
                            ></path>
                            <path
                              d="M1.6665 1.66663L2.47151 1.66663C3.25874 1.66663 3.94495 2.18712 4.13589 2.92907L6.61527 12.5637C6.74057 13.0506 6.63334 13.5664 6.32337 13.9679L5.52661 15"
                              stroke="currentColor"
                              stroke-linecap="round"
                              stroke-width="1.5"
                            ></path>
                          </g>
                        </svg>
                        Add to Cart
                      </button>
                    </div>
                  </article>
                  <article
                    class="wow animate__fadeInUp flex flex-col gap-3.5 rounded-xl border border-gray-300 bg-white p-4"
                    data-wow-duration="1.2s"
                    data-wow-delay="0.2s"
                  >
                    <a
                      class="relative block overflow-hidden rounded-lg"
                      href="product-details-6.html"
                    >
                      <img
                        alt="product"
                        class="w-full rounded-lg transition-transform duration-300 hover:scale-110"
                        src="{{ asset('theme/images/left-sidebar/3-col/product-9.webp') }}"
                      />
                    </a>
                    <h3
                      class="text-gray-primary hover:text-primary-main line-clamp-2 text-base leading-6 font-medium"
                    >
                      <a href="product-details-6.html">
                        Seasonal Palm Fruit – Cooling, Juicy &amp; Naturally
                        Sweet
                      </a>
                    </h3>
                    <div class="flex items-center gap-1">
                      <svg
                        fill="none"
                        height="18"
                        viewbox="0 0 18 18"
                        width="18"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M13.1701 15.75C13.0501 15.7505 12.9318 15.7222 12.8251 15.6675L9.00009 13.665L5.17509 15.6675C4.92169 15.8008 4.61453 15.7781 4.38341 15.6092C4.15228 15.4402 4.03751 15.1544 4.08759 14.8725L4.83759 10.65L1.74759 7.65003C1.55113 7.45398 1.479 7.16547 1.56009 6.90003C1.64877 6.6281 1.8844 6.43028 2.16759 6.39003L6.44259 5.76753L8.32509 1.92003C8.4504 1.66129 8.71259 1.49695 9.00009 1.49695C9.28758 1.49695 9.54977 1.66129 9.67509 1.92003L11.5801 5.76003L15.8551 6.38253C16.1383 6.42278 16.3739 6.6206 16.4626 6.89253C16.5437 7.15797 16.4715 7.44648 16.2751 7.64253L13.1851 10.6425L13.9351 14.865C13.9898 15.1521 13.8727 15.4448 13.6351 15.615C13.4993 15.7102 13.3357 15.7577 13.1701 15.75Z"
                          fill="#FFC107"
                        ></path>
                      </svg>
                      <!-- 4 stars placeholder simplified -->
                      <svg
                        fill="none"
                        height="15"
                        viewbox="0 0 15 15"
                        width="15"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                          fill="#FFC107"
                        ></path>
                      </svg>
                      <svg
                        fill="none"
                        height="15"
                        viewbox="0 0 15 15"
                        width="15"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                          fill="#FFC107"
                        ></path>
                      </svg>
                      <svg
                        fill="none"
                        height="15"
                        viewbox="0 0 15 15"
                        width="15"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                          fill="#FFC107"
                        ></path>
                      </svg>
                      <svg
                        fill="none"
                        height="15"
                        viewbox="0 0 15 15"
                        width="15"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                          fill="#919EAB"
                        ></path>
                      </svg>
                      <span class="text-gray-secondary text-sm"> (145) </span>
                    </div>
                    <div class="flex items-center gap-3">
                      <span class="text-gray-primary text-base font-medium"
                        >$24.99</span
                      >
                      <span class="text-gray-tertiary text-sm line-through"
                        >$29.99</span
                      >
                    </div>
                    <div class="flex gap-3">
                      <button
                        class="hover:bg-primary-main hover:text-success-light text-gray-secondary hover:border-primary-main flex size-12 shrink-0 items-center justify-center rounded-lg border border-gray-300 bg-gray-100 transition-all duration-300"
                      >
                        <svg
                          fill="none"
                          height="20"
                          viewbox="0 0 20 20"
                          width="20"
                          xmlns="http://www.w3.org/2000/svg"
                        >
                          <path
                            d="M16.2201 3.32846C13.9854 1.95769 12.035 2.51009 10.8633 3.39001C10.3828 3.7508 10.1426 3.93119 10.0013 3.93119C9.85997 3.93119 9.61976 3.7508 9.13935 3.39002L9.13934 3.39001C7.96765 2.51009 6.01721 1.95769 3.7825 3.32846C0.849693 5.12745 0.186069 11.0624 6.95091 16.0695C8.2394 17.0232 8.88365 17.5 10.0013 17.5C11.119 17.5 11.7632 17.0232 13.0517 16.0695C19.8165 11.0624 19.1529 5.12745 16.2201 3.32846Z"
                            stroke="currentColor"
                            stroke-linecap="round"
                            stroke-width="1.5"
                          ></path>
                        </svg>
                      </button>
                      <button
                        class="hover:bg-primary-main hover:text-success-light text-gray-secondary hover:border-primary-main flex size-12 shrink-0 items-center justify-center rounded-lg border border-gray-300 bg-gray-100 transition-all duration-300"
                      >
                        <svg
                          fill="none"
                          height="20"
                          viewbox="0 0 20 20"
                          width="20"
                          xmlns="http://www.w3.org/2000/svg"
                        >
                          <path
                            d="M12.6376 0.833496L13.1359 1.76497C13.4728 2.39472 13.6412 2.70959 13.5298 2.84444C13.4185 2.97929 13.0516 2.87038 12.318 2.65256C11.5845 2.43479 10.8057 2.31762 9.9987 2.31762C5.62644 2.31762 2.08203 5.75721 2.08203 10.0002C2.08203 11.3995 2.46755 12.7114 3.14114 13.8414M7.35981 19.1668L6.8615 18.2354C6.5246 17.6056 6.35615 17.2907 6.46754 17.1559C6.57892 17.021 6.94577 17.1299 7.67944 17.3478C8.41294 17.5655 9.19172 17.6827 9.9987 17.6827C14.371 17.6827 17.9154 14.2431 17.9154 10.0002C17.9154 8.60084 17.5298 7.28889 16.8563 6.15889"
                            stroke="currentColor"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.5"
                          ></path>
                        </svg>
                      </button>
                      <button
                        class="bg-primary-main hover:bg-primary-main-dark text-success-light flex h-12 w-full flex-1 shrink-0 items-center justify-center gap-2 rounded-lg px-4 py-3 text-sm font-medium transition-all duration-300"
                      >
                        <svg
                          fill="none"
                          height="20"
                          viewbox="0 0 20 20"
                          width="20"
                          xmlns="http://www.w3.org/2000/svg"
                        >
                          <g clip-path="url(#clip0_37995_40602)">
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
                              d="M6.66667 16.6666L12.5 16.6666"
                              stroke="currentColor"
                              stroke-linecap="round"
                              stroke-width="1.5"
                            ></path>
                            <path
                              d="M1.6665 1.66663L2.47151 1.66663C3.25874 1.66663 3.94495 2.18712 4.13589 2.92907L6.61527 12.5637C6.74057 13.0506 6.63334 13.5664 6.32337 13.9679L5.52661 15"
                              stroke="currentColor"
                              stroke-linecap="round"
                              stroke-width="1.5"
                            ></path>
                          </g>
                        </svg>
                        Add to Cart
                      </button>
                    </div>
                  </article>
                  <article
                    class="wow animate__fadeInUp flex flex-col gap-3.5 rounded-xl border border-gray-300 bg-white p-4"
                    data-wow-duration="1.2s"
                    data-wow-delay="0.3s"
                  >
                    <a
                      class="relative block overflow-hidden rounded-lg"
                      href="product-details-6.html"
                    >
                      <img
                        alt="product"
                        class="w-full rounded-lg transition-transform duration-300 hover:scale-110"
                        src="{{ asset('theme/images/left-sidebar/3-col/product-10.webp') }}"
                      />
                    </a>
                    <h3
                      class="text-gray-primary hover:text-primary-main line-clamp-2 text-base leading-6 font-medium"
                    >
                      <a href="product-details-6.html">
                        Creamy Sugar Apples – Soft, Sweet &amp; Tropical Delight
                      </a>
                    </h3>
                    <div class="flex items-center gap-1">
                      <svg
                        fill="none"
                        height="18"
                        viewbox="0 0 18 18"
                        width="18"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M13.1701 15.75C13.0501 15.7505 12.9318 15.7222 12.8251 15.6675L9.00009 13.665L5.17509 15.6675C4.92169 15.8008 4.61453 15.7781 4.38341 15.6092C4.15228 15.4402 4.03751 15.1544 4.08759 14.8725L4.83759 10.65L1.74759 7.65003C1.55113 7.45398 1.479 7.16547 1.56009 6.90003C1.64877 6.6281 1.8844 6.43028 2.16759 6.39003L6.44259 5.76753L8.32509 1.92003C8.4504 1.66129 8.71259 1.49695 9.00009 1.49695C9.28758 1.49695 9.54977 1.66129 9.67509 1.92003L11.5801 5.76003L15.8551 6.38253C16.1383 6.42278 16.3739 6.6206 16.4626 6.89253C16.5437 7.15797 16.4715 7.44648 16.2751 7.64253L13.1851 10.6425L13.9351 14.865C13.9898 15.1521 13.8727 15.4448 13.6351 15.615C13.4993 15.7102 13.3357 15.7577 13.1701 15.75Z"
                          fill="#FFC107"
                        ></path>
                      </svg>
                      <!-- 4 stars placeholder simplified -->
                      <svg
                        fill="none"
                        height="15"
                        viewbox="0 0 15 15"
                        width="15"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                          fill="#FFC107"
                        ></path>
                      </svg>
                      <svg
                        fill="none"
                        height="15"
                        viewbox="0 0 15 15"
                        width="15"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                          fill="#FFC107"
                        ></path>
                      </svg>
                      <svg
                        fill="none"
                        height="15"
                        viewbox="0 0 15 15"
                        width="15"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                          fill="#FFC107"
                        ></path>
                      </svg>
                      <svg
                        fill="none"
                        height="15"
                        viewbox="0 0 15 15"
                        width="15"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                          fill="#919EAB"
                        ></path>
                      </svg>
                      <span class="text-gray-secondary text-sm"> (145) </span>
                    </div>
                    <div class="flex items-center gap-3">
                      <span class="text-gray-primary text-base font-medium"
                        >$24.99</span
                      >
                      <span class="text-gray-tertiary text-sm line-through"
                        >$29.99</span
                      >
                    </div>
                    <div class="flex gap-3">
                      <button
                        class="hover:bg-primary-main hover:text-success-light text-gray-secondary hover:border-primary-main flex size-12 shrink-0 items-center justify-center rounded-lg border border-gray-300 bg-gray-100 transition-all duration-300"
                      >
                        <svg
                          fill="none"
                          height="20"
                          viewbox="0 0 20 20"
                          width="20"
                          xmlns="http://www.w3.org/2000/svg"
                        >
                          <path
                            d="M16.2201 3.32846C13.9854 1.95769 12.035 2.51009 10.8633 3.39001C10.3828 3.7508 10.1426 3.93119 10.0013 3.93119C9.85997 3.93119 9.61976 3.7508 9.13935 3.39002L9.13934 3.39001C7.96765 2.51009 6.01721 1.95769 3.7825 3.32846C0.849693 5.12745 0.186069 11.0624 6.95091 16.0695C8.2394 17.0232 8.88365 17.5 10.0013 17.5C11.119 17.5 11.7632 17.0232 13.0517 16.0695C19.8165 11.0624 19.1529 5.12745 16.2201 3.32846Z"
                            stroke="currentColor"
                            stroke-linecap="round"
                            stroke-width="1.5"
                          ></path>
                        </svg>
                      </button>
                      <button
                        class="hover:bg-primary-main hover:text-success-light text-gray-secondary hover:border-primary-main flex size-12 shrink-0 items-center justify-center rounded-lg border border-gray-300 bg-gray-100 transition-all duration-300"
                      >
                        <svg
                          fill="none"
                          height="20"
                          viewbox="0 0 20 20"
                          width="20"
                          xmlns="http://www.w3.org/2000/svg"
                        >
                          <path
                            d="M12.6376 0.833496L13.1359 1.76497C13.4728 2.39472 13.6412 2.70959 13.5298 2.84444C13.4185 2.97929 13.0516 2.87038 12.318 2.65256C11.5845 2.43479 10.8057 2.31762 9.9987 2.31762C5.62644 2.31762 2.08203 5.75721 2.08203 10.0002C2.08203 11.3995 2.46755 12.7114 3.14114 13.8414M7.35981 19.1668L6.8615 18.2354C6.5246 17.6056 6.35615 17.2907 6.46754 17.1559C6.57892 17.021 6.94577 17.1299 7.67944 17.3478C8.41294 17.5655 9.19172 17.6827 9.9987 17.6827C14.371 17.6827 17.9154 14.2431 17.9154 10.0002C17.9154 8.60084 17.5298 7.28889 16.8563 6.15889"
                            stroke="currentColor"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.5"
                          ></path>
                        </svg>
                      </button>
                      <button
                        class="bg-primary-main hover:bg-primary-main-dark text-success-light flex h-12 w-full flex-1 shrink-0 items-center justify-center gap-2 rounded-lg px-4 py-3 text-sm font-medium transition-all duration-300"
                      >
                        <svg
                          fill="none"
                          height="20"
                          viewbox="0 0 20 20"
                          width="20"
                          xmlns="http://www.w3.org/2000/svg"
                        >
                          <g clip-path="url(#clip0_37995_40602)">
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
                              d="M6.66667 16.6666L12.5 16.6666"
                              stroke="currentColor"
                              stroke-linecap="round"
                              stroke-width="1.5"
                            ></path>
                            <path
                              d="M1.6665 1.66663L2.47151 1.66663C3.25874 1.66663 3.94495 2.18712 4.13589 2.92907L6.61527 12.5637C6.74057 13.0506 6.63334 13.5664 6.32337 13.9679L5.52661 15"
                              stroke="currentColor"
                              stroke-linecap="round"
                              stroke-width="1.5"
                            ></path>
                          </g>
                        </svg>
                        Add to Cart
                      </button>
                    </div>
                  </article>
                  <article
                    class="wow animate__fadeInUp flex flex-col gap-3.5 rounded-xl border border-gray-300 bg-white p-4"
                    data-wow-duration="1.2s"
                    data-wow-delay="0.3s"
                  >
                    <a
                      class="relative block overflow-hidden rounded-lg"
                      href="product-details-6.html"
                    >
                      <img
                        alt="product"
                        class="w-full rounded-lg transition-transform duration-300 hover:scale-110"
                        src="{{ asset('theme/images/left-sidebar/3-col/product-11.webp') }}"
                      />
                    </a>
                    <h3
                      class="text-gray-primary hover:text-primary-main line-clamp-2 text-base leading-6 font-medium"
                    >
                      <a href="product-details-6.html">
                        Seasonal Palm Fruit – Cooling, Juicy &amp; Naturally
                        Sweet
                      </a>
                    </h3>
                    <div class="flex items-center gap-1">
                      <svg
                        fill="none"
                        height="18"
                        viewbox="0 0 18 18"
                        width="18"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M13.1701 15.75C13.0501 15.7505 12.9318 15.7222 12.8251 15.6675L9.00009 13.665L5.17509 15.6675C4.92169 15.8008 4.61453 15.7781 4.38341 15.6092C4.15228 15.4402 4.03751 15.1544 4.08759 14.8725L4.83759 10.65L1.74759 7.65003C1.55113 7.45398 1.479 7.16547 1.56009 6.90003C1.64877 6.6281 1.8844 6.43028 2.16759 6.39003L6.44259 5.76753L8.32509 1.92003C8.4504 1.66129 8.71259 1.49695 9.00009 1.49695C9.28758 1.49695 9.54977 1.66129 9.67509 1.92003L11.5801 5.76003L15.8551 6.38253C16.1383 6.42278 16.3739 6.6206 16.4626 6.89253C16.5437 7.15797 16.4715 7.44648 16.2751 7.64253L13.1851 10.6425L13.9351 14.865C13.9898 15.1521 13.8727 15.4448 13.6351 15.615C13.4993 15.7102 13.3357 15.7577 13.1701 15.75Z"
                          fill="#FFC107"
                        ></path>
                      </svg>
                      <!-- 4 stars placeholder simplified -->
                      <svg
                        fill="none"
                        height="15"
                        viewbox="0 0 15 15"
                        width="15"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                          fill="#FFC107"
                        ></path>
                      </svg>
                      <svg
                        fill="none"
                        height="15"
                        viewbox="0 0 15 15"
                        width="15"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                          fill="#FFC107"
                        ></path>
                      </svg>
                      <svg
                        fill="none"
                        height="15"
                        viewbox="0 0 15 15"
                        width="15"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                          fill="#FFC107"
                        ></path>
                      </svg>
                      <svg
                        fill="none"
                        height="15"
                        viewbox="0 0 15 15"
                        width="15"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                          fill="#919EAB"
                        ></path>
                      </svg>
                      <span class="text-gray-secondary text-sm"> (145) </span>
                    </div>
                    <div class="flex items-center gap-3">
                      <span class="text-gray-primary text-base font-medium"
                        >$24.99</span
                      >
                      <span class="text-gray-tertiary text-sm line-through"
                        >$29.99</span
                      >
                    </div>
                    <div class="flex gap-3">
                      <button
                        class="hover:bg-primary-main hover:text-success-light text-gray-secondary hover:border-primary-main flex size-12 shrink-0 items-center justify-center rounded-lg border border-gray-300 bg-gray-100 transition-all duration-300"
                      >
                        <svg
                          fill="none"
                          height="20"
                          viewbox="0 0 20 20"
                          width="20"
                          xmlns="http://www.w3.org/2000/svg"
                        >
                          <path
                            d="M16.2201 3.32846C13.9854 1.95769 12.035 2.51009 10.8633 3.39001C10.3828 3.7508 10.1426 3.93119 10.0013 3.93119C9.85997 3.93119 9.61976 3.7508 9.13935 3.39002L9.13934 3.39001C7.96765 2.51009 6.01721 1.95769 3.7825 3.32846C0.849693 5.12745 0.186069 11.0624 6.95091 16.0695C8.2394 17.0232 8.88365 17.5 10.0013 17.5C11.119 17.5 11.7632 17.0232 13.0517 16.0695C19.8165 11.0624 19.1529 5.12745 16.2201 3.32846Z"
                            stroke="currentColor"
                            stroke-linecap="round"
                            stroke-width="1.5"
                          ></path>
                        </svg>
                      </button>
                      <button
                        class="hover:bg-primary-main hover:text-success-light text-gray-secondary hover:border-primary-main flex size-12 shrink-0 items-center justify-center rounded-lg border border-gray-300 bg-gray-100 transition-all duration-300"
                      >
                        <svg
                          fill="none"
                          height="20"
                          viewbox="0 0 20 20"
                          width="20"
                          xmlns="http://www.w3.org/2000/svg"
                        >
                          <path
                            d="M12.6376 0.833496L13.1359 1.76497C13.4728 2.39472 13.6412 2.70959 13.5298 2.84444C13.4185 2.97929 13.0516 2.87038 12.318 2.65256C11.5845 2.43479 10.8057 2.31762 9.9987 2.31762C5.62644 2.31762 2.08203 5.75721 2.08203 10.0002C2.08203 11.3995 2.46755 12.7114 3.14114 13.8414M7.35981 19.1668L6.8615 18.2354C6.5246 17.6056 6.35615 17.2907 6.46754 17.1559C6.57892 17.021 6.94577 17.1299 7.67944 17.3478C8.41294 17.5655 9.19172 17.6827 9.9987 17.6827C14.371 17.6827 17.9154 14.2431 17.9154 10.0002C17.9154 8.60084 17.5298 7.28889 16.8563 6.15889"
                            stroke="currentColor"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.5"
                          ></path>
                        </svg>
                      </button>
                      <button
                        class="bg-primary-main hover:bg-primary-main-dark text-success-light flex h-12 w-full flex-1 shrink-0 items-center justify-center gap-2 rounded-lg px-4 py-3 text-sm font-medium transition-all duration-300"
                      >
                        <svg
                          fill="none"
                          height="20"
                          viewbox="0 0 20 20"
                          width="20"
                          xmlns="http://www.w3.org/2000/svg"
                        >
                          <g clip-path="url(#clip0_37995_40602)">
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
                              d="M6.66667 16.6666L12.5 16.6666"
                              stroke="currentColor"
                              stroke-linecap="round"
                              stroke-width="1.5"
                            ></path>
                            <path
                              d="M1.6665 1.66663L2.47151 1.66663C3.25874 1.66663 3.94495 2.18712 4.13589 2.92907L6.61527 12.5637C6.74057 13.0506 6.63334 13.5664 6.32337 13.9679L5.52661 15"
                              stroke="currentColor"
                              stroke-linecap="round"
                              stroke-width="1.5"
                            ></path>
                          </g>
                        </svg>
                        Add to Cart
                      </button>
                    </div>
                  </article>
                  <article
                    class="wow animate__fadeInUp flex flex-col gap-3.5 rounded-xl border border-gray-300 bg-white p-4"
                    data-wow-duration="1.2s"
                    data-wow-delay="0.3s"
                  >
                    <a
                      class="relative block overflow-hidden rounded-lg"
                      href="product-details-6.html"
                    >
                      <img
                        alt="product"
                        class="w-full rounded-lg transition-transform duration-300 hover:scale-110"
                        src="{{ asset('theme/images/left-sidebar/3-col/product-12.webp') }}"
                      />
                    </a>
                    <h3
                      class="text-gray-primary hover:text-primary-main line-clamp-2 text-base leading-6 font-medium"
                    >
                      <a href="product-details-6.html">
                        Seasonal Palm Fruit – Cooling, Juicy &amp; Naturally
                        Sweet
                      </a>
                    </h3>
                    <div class="flex items-center gap-1">
                      <svg
                        fill="none"
                        height="18"
                        viewbox="0 0 18 18"
                        width="18"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M13.1701 15.75C13.0501 15.7505 12.9318 15.7222 12.8251 15.6675L9.00009 13.665L5.17509 15.6675C4.92169 15.8008 4.61453 15.7781 4.38341 15.6092C4.15228 15.4402 4.03751 15.1544 4.08759 14.8725L4.83759 10.65L1.74759 7.65003C1.55113 7.45398 1.479 7.16547 1.56009 6.90003C1.64877 6.6281 1.8844 6.43028 2.16759 6.39003L6.44259 5.76753L8.32509 1.92003C8.4504 1.66129 8.71259 1.49695 9.00009 1.49695C9.28758 1.49695 9.54977 1.66129 9.67509 1.92003L11.5801 5.76003L15.8551 6.38253C16.1383 6.42278 16.3739 6.6206 16.4626 6.89253C16.5437 7.15797 16.4715 7.44648 16.2751 7.64253L13.1851 10.6425L13.9351 14.865C13.9898 15.1521 13.8727 15.4448 13.6351 15.615C13.4993 15.7102 13.3357 15.7577 13.1701 15.75Z"
                          fill="#FFC107"
                        ></path>
                      </svg>
                      <!-- 4 stars placeholder simplified -->
                      <svg
                        fill="none"
                        height="15"
                        viewbox="0 0 15 15"
                        width="15"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                          fill="#FFC107"
                        ></path>
                      </svg>
                      <svg
                        fill="none"
                        height="15"
                        viewbox="0 0 15 15"
                        width="15"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                          fill="#FFC107"
                        ></path>
                      </svg>
                      <svg
                        fill="none"
                        height="15"
                        viewbox="0 0 15 15"
                        width="15"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                          fill="#FFC107"
                        ></path>
                      </svg>
                      <svg
                        fill="none"
                        height="15"
                        viewbox="0 0 15 15"
                        width="15"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                          fill="#919EAB"
                        ></path>
                      </svg>
                      <span class="text-gray-secondary text-sm"> (145) </span>
                    </div>
                    <div class="flex items-center gap-3">
                      <span class="text-gray-primary text-base font-medium"
                        >$24.99</span
                      >
                      <span class="text-gray-tertiary text-sm line-through"
                        >$29.99</span
                      >
                    </div>
                    <div class="flex gap-3">
                      <button
                        class="hover:bg-primary-main hover:text-success-light text-gray-secondary hover:border-primary-main flex size-12 shrink-0 items-center justify-center rounded-lg border border-gray-300 bg-gray-100 transition-all duration-300"
                      >
                        <svg
                          fill="none"
                          height="20"
                          viewbox="0 0 20 20"
                          width="20"
                          xmlns="http://www.w3.org/2000/svg"
                        >
                          <path
                            d="M16.2201 3.32846C13.9854 1.95769 12.035 2.51009 10.8633 3.39001C10.3828 3.7508 10.1426 3.93119 10.0013 3.93119C9.85997 3.93119 9.61976 3.7508 9.13935 3.39002L9.13934 3.39001C7.96765 2.51009 6.01721 1.95769 3.7825 3.32846C0.849693 5.12745 0.186069 11.0624 6.95091 16.0695C8.2394 17.0232 8.88365 17.5 10.0013 17.5C11.119 17.5 11.7632 17.0232 13.0517 16.0695C19.8165 11.0624 19.1529 5.12745 16.2201 3.32846Z"
                            stroke="currentColor"
                            stroke-linecap="round"
                            stroke-width="1.5"
                          ></path>
                        </svg>
                      </button>
                      <button
                        class="hover:bg-primary-main hover:text-success-light text-gray-secondary hover:border-primary-main flex size-12 shrink-0 items-center justify-center rounded-lg border border-gray-300 bg-gray-100 transition-all duration-300"
                      >
                        <svg
                          fill="none"
                          height="20"
                          viewbox="0 0 20 20"
                          width="20"
                          xmlns="http://www.w3.org/2000/svg"
                        >
                          <path
                            d="M12.6376 0.833496L13.1359 1.76497C13.4728 2.39472 13.6412 2.70959 13.5298 2.84444C13.4185 2.97929 13.0516 2.87038 12.318 2.65256C11.5845 2.43479 10.8057 2.31762 9.9987 2.31762C5.62644 2.31762 2.08203 5.75721 2.08203 10.0002C2.08203 11.3995 2.46755 12.7114 3.14114 13.8414M7.35981 19.1668L6.8615 18.2354C6.5246 17.6056 6.35615 17.2907 6.46754 17.1559C6.57892 17.021 6.94577 17.1299 7.67944 17.3478C8.41294 17.5655 9.19172 17.6827 9.9987 17.6827C14.371 17.6827 17.9154 14.2431 17.9154 10.0002C17.9154 8.60084 17.5298 7.28889 16.8563 6.15889"
                            stroke="currentColor"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.5"
                          ></path>
                        </svg>
                      </button>
                      <button
                        class="bg-primary-main hover:bg-primary-main-dark text-success-light flex h-12 w-full flex-1 shrink-0 items-center justify-center gap-2 rounded-lg px-4 py-3 text-sm font-medium transition-all duration-300"
                      >
                        <svg
                          fill="none"
                          height="20"
                          viewbox="0 0 20 20"
                          width="20"
                          xmlns="http://www.w3.org/2000/svg"
                        >
                          <g clip-path="url(#clip0_37995_40602)">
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
                              d="M6.66667 16.6666L12.5 16.6666"
                              stroke="currentColor"
                              stroke-linecap="round"
                              stroke-width="1.5"
                            ></path>
                            <path
                              d="M1.6665 1.66663L2.47151 1.66663C3.25874 1.66663 3.94495 2.18712 4.13589 2.92907L6.61527 12.5637C6.74057 13.0506 6.63334 13.5664 6.32337 13.9679L5.52661 15"
                              stroke="currentColor"
                              stroke-linecap="round"
                              stroke-width="1.5"
                            ></path>
                          </g>
                        </svg>
                        Add to Cart
                      </button>
                    </div>
                  </article>
                </div>
                <!-- Pagination -->
                <div class="mt-6 flex justify-center lg:mt-12">
                  @include('partials.common.pagination')
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- Mobile Filter Drawer -->
        <div
          aria-modal="true"
          class="relative z-50 xl:hidden"
          role="dialog"
          style="display: none"
          x-show="openMobileFilter"
        >
          <!-- Backdrop overlay -->
          <div
            @click="openMobileFilter = false"
            class="fixed inset-0 bg-black/40 backdrop-blur-sm"
            x-show="openMobileFilter"
            x-transition:enter="transition-opacity ease-linear duration-300"
            x-transition:enter-end="opacity-100"
            x-transition:enter-start="opacity-0"
            x-transition:leave="transition-opacity ease-linear duration-300"
            x-transition:leave-end="opacity-0"
            x-transition:leave-start="opacity-100"
          ></div>
          <!-- Sliding Panel -->
          <div class="fixed inset-0 z-50 flex">
            <div
              @click.outside="openMobileFilter = false"
              class="relative flex w-full max-w-[320px] flex-col overflow-y-auto bg-white shadow-xl"
              x-show="openMobileFilter"
              x-transition:enter="transition ease-in-out duration-300 transform"
              x-transition:enter-end="translate-x-0"
              x-transition:enter-start="-translate-x-full"
              x-transition:leave="transition ease-in-out duration-300 transform"
              x-transition:leave-end="-translate-x-full"
              x-transition:leave-start="translate-x-0"
            >
              <!-- Drawer Header -->
              <div
                class="flex items-center justify-between border-b border-gray-200 p-4"
              >
                <h2 class="text-gray-primary text-xl font-bold">Filters</h2>
                <button
                  @click="openMobileFilter = false"
                  class="text-gray-secondary hover:text-gray-primary p-2 focus:outline-none"
                  type="button"
                >
                  <svg
                    fill="none"
                    height="24"
                    viewbox="0 0 24 24"
                    width="24"
                    xmlns="http://www.w3.org/2000/svg"
                  >
                    <path
                      d="M18 6L6 18"
                      stroke="currentColor"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="1.5"
                    ></path>
                    <path
                      d="M6 6L18 18"
                      stroke="currentColor"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="1.5"
                    ></path>
                  </svg>
                </button>
              </div>
              <!-- Filter Content inside Drawer -->
              <div>
                @include('partials.common.categories-sidebar')
              </div>
            </div>
          </div>
        </div>
      </section>
      @include('partials.layout.footer-top-1')
    </main>
</div>
