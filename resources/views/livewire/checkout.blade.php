<div>
    <!-- Breadcrumb -->
    <nav class="pt-12 pb-10">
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
          <li class="text-gray-tertiary">Checkout 1</li>
        </ul>
      </div>
    </nav>
    <section>
      <div class="custom-container">
        <div class="grid grid-cols-1 gap-6 xl:grid-cols-12">
          <div class="xl:col-span-8">
            <div class="space-y-6">
              <!-- Login Card -->
              <div class="wow animate__fadeInUp rounded-2xl border border-gray-300 bg-white" data-wow-delay="0.0s">
                <!-- Header -->
                <div class="border-b border-gray-300 px-6 py-4">
                  <h3 class="text-gray-primary text-lg font-bold">
                    Already have an account ?
                  </h3>
                </div>
                <!-- Form Body -->
                <div class="p-6">
                  <form @submit.prevent="" class="space-y-6">
                    <!-- Input Grid -->
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                      <!-- User Name Custom Floating Input -->
                      <div class="relative w-full">
                        <input
                          autocomplete="off"
                          class="peer focus:border-primary-main focus:ring-primary-main/10 border-gray-tertiary/32 h-12 w-full rounded-lg border px-3.5 text-base focus:ring-4 focus:outline-none"
                          id="username"
                          placeholder=" "
                          type="text"
                        />
                        <label
                          class="peer-focus:text-primary-main peer-not-placeholder-shown:text-primary-main text-gray-secondary absolute top-1/2 left-[14px] -translate-y-1/2 bg-white px-1 text-base transition-all duration-300 peer-not-placeholder-shown:top-0 peer-not-placeholder-shown:left-1/2 peer-not-placeholder-shown:-translate-x-1/2 peer-not-placeholder-shown:-translate-y-1/2 peer-not-placeholder-shown:text-base peer-focus:top-0 peer-focus:left-3.5 peer-focus:-translate-y-1/2 peer-focus:text-base"
                          for="username"
                        >
                          User Name
                        </label>
                      </div>
                      <!-- Password Custom Floating Input -->
                      <div class="relative w-full">
                        <input
                          autocomplete="new-password"
                          class="peer focus:border-primary-main focus:ring-primary-main/10 border-gray-tertiary/32 h-12 w-full rounded-lg border px-3.5 text-base focus:ring-4 focus:outline-none"
                          id="password"
                          placeholder=" "
                          type="password"
                        />
                        <label
                          class="peer-focus:text-primary-main peer-not-placeholder-shown:text-primary-main text-gray-secondary absolute top-1/2 left-[14px] -translate-y-1/2 bg-white px-1 text-base transition-all duration-300 peer-not-placeholder-shown:top-0 peer-not-placeholder-shown:left-1/2 peer-not-placeholder-shown:-translate-x-1/2 peer-not-placeholder-shown:-translate-y-1/2 peer-not-placeholder-shown:text-base peer-focus:top-0 peer-focus:left-3.5 peer-focus:-translate-y-1/2 peer-focus:text-base"
                          for="password"
                        >
                          Password
                        </label>
                      </div>
                    </div>
                    <!-- Action Row -->
                    <div
                      class="flex flex-col items-center justify-between gap-4 pt-1 sm:flex-row"
                    >
                      <!-- Left Link -->
                      <div class="text-gray-secondary text-base font-normal">
                        Don't have an account?
                        <a
                          class="text-primary-main hover:text-primary-main-dark ml-1.5 font-medium transition-all hover:underline"
                          href="signup.html"
                        >
                          Create Account
                        </a>
                      </div>
                      <!-- Right Button -->
                      <button
                        class="bg-primary-main hover:bg-primary-main-dark text-success-light h-12 rounded-lg px-10 py-3 text-base font-medium transition-all duration-200"
                        type="submit"
                      >
                        Login
                      </button>
                    </div>
                  </form>
                </div>
              </div>
              <!-- Address -->
              <div class="wow animate__fadeInUp rounded-2xl border border-gray-300 bg-white" data-wow-delay="0.1s">
                <div class="border-b border-gray-300 px-6 py-4">
                  <h3 class="text-gray-primary text-lg font-bold">
                    Shipment Address
                  </h3>
                </div>
                <div class="p-6">
                  <form
                    @submit.prevent=""
                    x-data="{ shipmentType: 'flat-rate', addressType: 'home' }"
                  >
                    <div class="space-y-4 sm:space-y-6">
                      <!-- Row 1: First Name & Last Name -->
                      <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div class="relative w-full">
                          <input
                            autocomplete="off"
                            class="peer focus:border-primary-main focus:ring-primary-main/10 border-gray-tertiary/32 h-12 w-full rounded-lg border px-3.5 text-base focus:ring-4 focus:outline-none"
                            id="first_name"
                            placeholder=" "
                            type="text"
                          />
                          <label
                            class="peer-focus:text-primary-main peer-not-placeholder-shown:text-primary-main text-gray-secondary absolute top-1/2 left-[14px] -translate-y-1/2 bg-white px-1 text-base transition-all duration-300 peer-not-placeholder-shown:top-0 peer-not-placeholder-shown:left-1/2 peer-not-placeholder-shown:-translate-x-1/2 peer-not-placeholder-shown:-translate-y-1/2 peer-not-placeholder-shown:text-base peer-focus:top-0 peer-focus:left-3.5 peer-focus:-translate-y-1/2 peer-focus:text-base"
                            for="first_name"
                          >
                            First Name
                          </label>
                        </div>
                        <div class="relative w-full">
                          <input
                            autocomplete="off"
                            class="peer focus:border-primary-main focus:ring-primary-main/10 border-gray-tertiary/32 h-12 w-full rounded-lg border px-3.5 text-base focus:ring-4 focus:outline-none"
                            id="last_name"
                            placeholder=" "
                            type="text"
                          />
                          <label
                            class="peer-focus:text-primary-main peer-not-placeholder-shown:text-primary-main text-gray-secondary absolute top-1/2 left-[14px] -translate-y-1/2 bg-white px-1 text-base transition-all duration-300 peer-not-placeholder-shown:top-0 peer-not-placeholder-shown:left-1/2 peer-not-placeholder-shown:-translate-x-1/2 peer-not-placeholder-shown:-translate-y-1/2 peer-not-placeholder-shown:text-base peer-focus:top-0 peer-focus:left-3.5 peer-focus:-translate-y-1/2 peer-focus:text-base"
                            for="last_name"
                          >
                            Last Name
                          </label>
                        </div>
                      </div>
                      <!-- Row 2: Phone Number & Email Address -->
                      <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div class="relative w-full">
                          <input
                            autocomplete="off"
                            class="peer focus:border-primary-main focus:ring-primary-main/10 border-gray-tertiary/32 h-12 w-full rounded-lg border px-3.5 text-base focus:ring-4 focus:outline-none"
                            id="phone"
                            placeholder=" "
                            type="tel"
                          />
                          <label
                            class="peer-focus:text-primary-main peer-not-placeholder-shown:text-primary-main text-gray-secondary absolute top-1/2 left-[14px] -translate-y-1/2 bg-white px-1 text-base transition-all duration-300 peer-not-placeholder-shown:top-0 peer-not-placeholder-shown:left-1/2 peer-not-placeholder-shown:-translate-x-1/2 peer-not-placeholder-shown:-translate-y-1/2 peer-not-placeholder-shown:text-base peer-focus:top-0 peer-focus:left-3.5 peer-focus:-translate-y-1/2 peer-focus:text-base"
                            for="phone"
                          >
                            Phone Number
                          </label>
                        </div>
                        <div class="relative w-full">
                          <input
                            autocomplete="off"
                            class="peer focus:border-primary-main focus:ring-primary-main/10 border-gray-tertiary/32 h-12 w-full rounded-lg border px-3.5 text-base focus:ring-4 focus:outline-none"
                            id="email"
                            placeholder=" "
                            type="email"
                          />
                          <label
                            class="peer-focus:text-primary-main peer-not-placeholder-shown:text-primary-main text-gray-secondary absolute top-1/2 left-[14px] -translate-y-1/2 bg-white px-1 text-base transition-all duration-300 peer-not-placeholder-shown:top-0 peer-not-placeholder-shown:left-1/2 peer-not-placeholder-shown:-translate-x-1/2 peer-not-placeholder-shown:-translate-y-1/2 peer-not-placeholder-shown:text-base peer-focus:top-0 peer-focus:left-3.5 peer-focus:-translate-y-1/2 peer-focus:text-base"
                            for="email"
                          >
                            Email Address ( Optional)
                          </label>
                        </div>
                      </div>
                      <!-- Row 3: Country / Region, City, State, ZIP Code -->
                      <div
                        class="grid grid-cols-1 gap-4 sm:grid-cols-2 md:grid-cols-4"
                      >
                        <!-- Country / Region Custom Select -->
                        <div
                          class="relative w-full"
                          x-data="{ open: false, selected: 'Country / Region' }"
                        >
                          <button
                            :class="selected !== 'Country / Region' ? 'text-gray-primary' : 'text-gray-secondary'"
                            @click="open = !open"
                            @click.away="open = false"
                            class="focus:border-primary-main focus:ring-primary-main/10 border-gray-tertiary/32 flex h-12 w-full items-center justify-between rounded-lg border bg-white px-3.5 py-2 text-base font-normal transition-all duration-200 focus:ring-4 focus:outline-none"
                            type="button"
                          >
                            <span x-text="selected"></span>
                            <svg
                              :class="open ? 'rotate-180' : ''"
                              class="text-gray-secondary size-5 shrink-0 transition-transform duration-200"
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
                          <div
                            class="border-gray-tertiary/24 shadow-light absolute left-0 z-30 mt-1 w-full rounded-lg border bg-white p-1"
                            style="display: none"
                            x-show="open"
                            x-transition=""
                          >
                            <button
                              :class="selected === 'United States' ? 'bg-primary-main/5 text-primary-main font-semibold' : 'text-gray-primary font-medium'"
                              @click="selected = 'United States'; open = false"
                              class="w-full rounded-md px-3.5 py-2.5 text-left text-base transition-colors hover:bg-gray-100"
                              type="button"
                            >
                              United States
                            </button>
                            <button
                              :class="selected === 'United Kingdom' ? 'bg-primary-main/5 text-primary-main font-semibold' : 'text-gray-primary font-medium'"
                              @click="selected = 'United Kingdom'; open = false"
                              class="w-full rounded-md px-3.5 py-2.5 text-left text-base transition-colors hover:bg-gray-100"
                              type="button"
                            >
                              United Kingdom
                            </button>
                            <button
                              :class="selected === 'Canada' ? 'bg-primary-main/5 text-primary-main font-semibold' : 'text-gray-primary font-medium'"
                              @click="selected = 'Canada'; open = false"
                              class="w-full rounded-md px-3.5 py-2.5 text-left text-base transition-colors hover:bg-gray-100"
                              type="button"
                            >
                              Canada
                            </button>
                            <button
                              :class="selected === 'Australia' ? 'bg-primary-main/5 text-primary-main font-semibold' : 'text-gray-primary font-medium'"
                              @click="selected = 'Australia'; open = false"
                              class="w-full rounded-md px-3.5 py-2.5 text-left text-base transition-colors hover:bg-gray-100"
                              type="button"
                            >
                              Australia
                            </button>
                          </div>
                        </div>
                        <!-- City Input -->
                        <div class="relative w-full">
                          <input
                            autocomplete="off"
                            class="peer focus:border-primary-main focus:ring-primary-main/10 border-gray-tertiary/32 h-12 w-full rounded-lg border px-3.5 text-base focus:ring-4 focus:outline-none"
                            id="city"
                            placeholder=" "
                            type="text"
                          />
                          <label
                            class="peer-focus:text-primary-main peer-not-placeholder-shown:text-primary-main text-gray-secondary absolute top-1/2 left-[14px] -translate-y-1/2 bg-white px-1 text-base transition-all duration-300 peer-not-placeholder-shown:top-0 peer-not-placeholder-shown:left-1/2 peer-not-placeholder-shown:-translate-x-1/2 peer-not-placeholder-shown:-translate-y-1/2 peer-not-placeholder-shown:text-base peer-focus:top-0 peer-focus:left-3.5 peer-focus:-translate-y-1/2 peer-focus:text-base"
                            for="city"
                          >
                            City
                          </label>
                        </div>
                        <!-- State Custom Select -->
                        <div
                          class="relative w-full"
                          x-data="{ open: false, selected: 'State' }"
                        >
                          <button
                            :class="selected !== 'State' ? 'text-gray-primary' : 'text-gray-secondary'"
                            @click="open = !open"
                            @click.away="open = false"
                            class="focus:border-primary-main focus:ring-primary-main/10 border-gray-tertiary/32 flex h-12 w-full items-center justify-between rounded-lg border bg-white px-3.5 py-2 text-base font-normal transition-all duration-200 focus:ring-4 focus:outline-none"
                            type="button"
                          >
                            <span x-text="selected"></span>
                            <svg
                              :class="open ? 'rotate-180' : ''"
                              class="text-gray-secondary size-5 shrink-0 transition-transform duration-200"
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
                          <div
                            class="border-gray-tertiary/24 shadow-light absolute left-0 z-30 mt-1 w-full rounded-lg border bg-white p-1"
                            style="display: none"
                            x-show="open"
                            x-transition=""
                          >
                            <button
                              :class="selected === 'New York' ? 'bg-primary-main/5 text-primary-main font-semibold' : 'text-gray-primary font-medium'"
                              @click="selected = 'New York'; open = false"
                              class="w-full rounded-md px-3.5 py-2.5 text-left text-base transition-colors hover:bg-gray-100"
                              type="button"
                            >
                              New York
                            </button>
                            <button
                              :class="selected === 'California' ? 'bg-primary-main/5 text-primary-main font-semibold' : 'text-gray-primary font-medium'"
                              @click="selected = 'California'; open = false"
                              class="w-full rounded-md px-3.5 py-2.5 text-left text-base transition-colors hover:bg-gray-100"
                              type="button"
                            >
                              California
                            </button>
                            <button
                              :class="selected === 'Texas' ? 'bg-primary-main/5 text-primary-main font-semibold' : 'text-gray-primary font-medium'"
                              @click="selected = 'Texas'; open = false"
                              class="w-full rounded-md px-3.5 py-2.5 text-left text-base transition-colors hover:bg-gray-100"
                              type="button"
                            >
                              Texas
                            </button>
                            <button
                              :class="selected === 'Florida' ? 'bg-primary-main/5 text-primary-main font-semibold' : 'text-gray-primary font-medium'"
                              @click="selected = 'Florida'; open = false"
                              class="w-full rounded-md px-3.5 py-2.5 text-left text-base transition-colors hover:bg-gray-100"
                              type="button"
                            >
                              Florida
                            </button>
                          </div>
                        </div>
                        <!-- ZIP Code Input -->
                        <div class="relative w-full">
                          <input
                            autocomplete="off"
                            class="peer focus:border-primary-main focus:ring-primary-main/10 border-gray-tertiary/32 h-12 w-full rounded-lg border px-3.5 text-base focus:ring-4 focus:outline-none"
                            id="zip"
                            placeholder=" "
                            type="text"
                          />
                          <label
                            class="peer-focus:text-primary-main peer-not-placeholder-shown:text-primary-main text-gray-secondary absolute top-1/2 left-[14px] -translate-y-1/2 bg-white px-1 text-base transition-all duration-300 peer-not-placeholder-shown:top-0 peer-not-placeholder-shown:left-1/2 peer-not-placeholder-shown:-translate-x-1/2 peer-not-placeholder-shown:-translate-y-1/2 peer-not-placeholder-shown:text-base peer-focus:top-0 peer-focus:left-3.5 peer-focus:-translate-y-1/2 peer-focus:text-base"
                            for="zip"
                          >
                            ZIP Code
                          </label>
                        </div>
                      </div>
                      <!-- Row 4: Apartments, suit, unit, etc ( Optional) -->
                      <div class="relative w-full">
                        <textarea
                          autocomplete="off"
                          class="peer focus:border-primary-main focus:ring-primary-main/10 border-gray-tertiary/32 h-32 w-full resize-none rounded-lg border p-3.5 text-base focus:ring-4 focus:outline-none"
                          id="apartments"
                          placeholder=" "
                          rows="3"
                        ></textarea>
                        <label
                          class="peer-focus:text-primary-main peer-not-placeholder-shown:text-primary-main text-gray-secondary absolute top-[28px] left-[14px] -translate-y-1/2 bg-white px-1 text-base transition-all duration-300 peer-not-placeholder-shown:top-0 peer-not-placeholder-shown:left-1/2 peer-not-placeholder-shown:-translate-x-1/2 peer-not-placeholder-shown:-translate-y-1/2 peer-not-placeholder-shown:text-base peer-focus:top-0 peer-focus:left-3.5 peer-focus:-translate-y-1/2 peer-focus:text-base"
                          for="apartments"
                        >
                          Apartments, suit, unit, etc ( Optional)
                        </label>
                      </div>
                    </div>
                    <div class="divide-gray-tertiary/24 divide-y">
                      <!-- Section: Delivery Time -->
                      <div class="space-y-2 py-4 sm:py-6">
                        <h4 class="text-primary-main text-base font-medium">
                          Delivery Time
                        </h4>
                        <div
                          class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4"
                        >
                          <!-- Checkbox 1 -->
                          <label
                            class="flex cursor-pointer items-center gap-2.5 select-none"
                          >
                            <input class="peer sr-only" type="checkbox" />
                            <div
                              class="border-action-active peer-checked:bg-primary-main peer-checked:border-primary-main flex size-4 shrink-0 items-center justify-center rounded border-2 bg-white text-transparent transition-all duration-200 peer-checked:text-white"
                            >
                              <svg
                                class="size-3.5 fill-current"
                                viewbox="0 0 20 20"
                                xmlns="http://www.w3.org/2000/svg"
                              >
                                <path
                                  clip-rule="evenodd"
                                  d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z"
                                  fill-rule="evenodd"
                                ></path>
                              </svg>
                            </div>
                            <span class="text-gray-secondary text-base"
                              >08:00 AM - 11:00 AM</span
                            >
                          </label>
                          <!-- Checkbox 2 -->
                          <label
                            class="flex cursor-pointer items-center gap-2.5 select-none"
                          >
                            <input class="peer sr-only" type="checkbox" />
                            <div
                              class="border-action-active peer-checked:bg-primary-main peer-checked:border-primary-main flex size-4 shrink-0 items-center justify-center rounded border-2 bg-white text-transparent transition-all duration-200 peer-checked:text-white"
                            >
                              <svg
                                class="size-3.5 fill-current"
                                viewbox="0 0 20 20"
                                xmlns="http://www.w3.org/2000/svg"
                              >
                                <path
                                  clip-rule="evenodd"
                                  d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z"
                                  fill-rule="evenodd"
                                ></path>
                              </svg>
                            </div>
                            <span class="text-gray-secondary text-base"
                              >11:00 AM - 02:00 PM</span
                            >
                          </label>
                          <!-- Checkbox 3 -->
                          <label
                            class="flex cursor-pointer items-center gap-2.5 select-none"
                          >
                            <input class="peer sr-only" type="checkbox" />
                            <div
                              class="border-action-active peer-checked:bg-primary-main peer-checked:border-primary-main flex size-4 shrink-0 items-center justify-center rounded border-2 bg-white text-transparent transition-all duration-200 peer-checked:text-white"
                            >
                              <svg
                                class="size-3.5 fill-current"
                                viewbox="0 0 20 20"
                                xmlns="http://www.w3.org/2000/svg"
                              >
                                <path
                                  clip-rule="evenodd"
                                  d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z"
                                  fill-rule="evenodd"
                                ></path>
                              </svg>
                            </div>
                            <span class="text-gray-secondary text-base"
                              >02:00 PM - 04:00 PM</span
                            >
                          </label>
                          <!-- Checkbox 4 -->
                          <label
                            class="flex cursor-pointer items-center gap-2.5 select-none"
                          >
                            <input class="peer sr-only" type="checkbox" />
                            <div
                              class="border-action-active peer-checked:bg-primary-main peer-checked:border-primary-main flex size-4 shrink-0 items-center justify-center rounded border-2 bg-white text-transparent transition-all duration-200 peer-checked:text-white"
                            >
                              <svg
                                class="size-3.5 fill-current"
                                viewbox="0 0 20 20"
                                xmlns="http://www.w3.org/2000/svg"
                              >
                                <path
                                  clip-rule="evenodd"
                                  d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z"
                                  fill-rule="evenodd"
                                ></path>
                              </svg>
                            </div>
                            <span class="text-gray-secondary text-base"
                              >04:00 PM - 06:00 PM</span
                            >
                          </label>
                        </div>
                      </div>
                      <!-- Section: Shipment Type -->
                      <div class="space-y-2 py-4 sm:py-6">
                        <h4 class="text-primary-main text-base font-medium">
                          Shipment Type
                        </h4>
                        <div class="flex flex-wrap items-center gap-6">
                          <!-- Shipment Option 1 -->
                          <label
                            @click="shipmentType = 'flat-rate'"
                            class="flex cursor-pointer items-center gap-2 select-none"
                          >
                            <input
                              class="sr-only"
                              name="shipment-type"
                              type="radio"
                              value="flat-rate"
                              x-model="shipmentType"
                            />
                            <div
                              :class="shipmentType === 'flat-rate' ? 'border-primary-main' : 'border-action-active'"
                              class="flex size-4 items-center justify-center rounded-full border-2 bg-white transition-all duration-200"
                            >
                              <div
                                :class="shipmentType === 'flat-rate' ? 'scale-100 opacity-100' : 'scale-0 opacity-0'"
                                class="bg-primary-main size-2 rounded-full transition-all duration-200"
                              ></div>
                            </div>
                            <span class="text-gray-secondary text-base"
                              >Flat Rate Shipment</span
                            >
                          </label>
                          <!-- Shipment Option 2 -->
                          <label
                            @click="shipmentType = 'free'"
                            class="flex cursor-pointer items-center gap-2 select-none"
                          >
                            <input
                              class="sr-only"
                              name="shipment-type"
                              type="radio"
                              value="free"
                              x-model="shipmentType"
                            />
                            <div
                              :class="shipmentType === 'free' ? 'border-primary-main' : 'border-action-active'"
                              class="flex size-4 items-center justify-center rounded-full border-2 bg-white transition-all duration-200"
                            >
                              <div
                                :class="shipmentType === 'free' ? 'scale-100 opacity-100' : 'scale-0 opacity-0'"
                                class="bg-primary-main size-2 rounded-full transition-all duration-200"
                              ></div>
                            </div>
                            <span class="text-gray-secondary text-base"
                              >Free Shipment</span
                            >
                          </label>
                        </div>
                      </div>
                      <!-- Section: Address Type -->
                      <div class="space-y-2 py-4 sm:py-6">
                        <h4 class="text-primary-main text-base font-medium">
                          Address Type
                        </h4>
                        <div class="flex flex-wrap items-center gap-6">
                          <!-- Address Option 1 -->
                          <label
                            @click="addressType = 'home'"
                            class="flex cursor-pointer items-center gap-2 select-none"
                          >
                            <input
                              class="sr-only"
                              name="address-type"
                              type="radio"
                              value="home"
                              x-model="addressType"
                            />
                            <div
                              :class="addressType === 'home' ? 'border-primary-main' : 'border-action-active'"
                              class="flex size-4 items-center justify-center rounded-full border-2 bg-white transition-all duration-200"
                            >
                              <div
                                :class="addressType === 'home' ? 'scale-100 opacity-100' : 'scale-0 opacity-0'"
                                class="bg-primary-main size-2 rounded-full transition-all duration-200"
                              ></div>
                            </div>
                            <span class="text-gray-secondary text-base"
                              >Home Address</span
                            >
                          </label>
                          <!-- Address Option 2 -->
                          <label
                            @click="addressType = 'office'"
                            class="flex cursor-pointer items-center gap-2 select-none"
                          >
                            <input
                              class="sr-only"
                              name="address-type"
                              type="radio"
                              value="office"
                              x-model="addressType"
                            />
                            <div
                              :class="addressType === 'office' ? 'border-primary-main' : 'border-action-active'"
                              class="flex size-4 items-center justify-center rounded-full border-2 bg-white transition-all duration-200"
                            >
                              <div
                                :class="addressType === 'office' ? 'scale-100 opacity-100' : 'scale-0 opacity-0'"
                                class="bg-primary-main size-2 rounded-full transition-all duration-200"
                              ></div>
                            </div>
                            <span class="text-gray-secondary text-base"
                              >Office Address</span
                            >
                          </label>
                          <!-- Address Option 3 -->
                          <label
                            @click="addressType = 'others'"
                            class="flex cursor-pointer items-center gap-2 select-none"
                          >
                            <input
                              class="sr-only"
                              name="address-type"
                              type="radio"
                              value="others"
                              x-model="addressType"
                            />
                            <div
                              :class="addressType === 'others' ? 'border-primary-main' : 'border-action-active'"
                              class="flex size-4 items-center justify-center rounded-full border-2 bg-white transition-all duration-200"
                            >
                              <div
                                :class="addressType === 'others' ? 'scale-100 opacity-100' : 'scale-0 opacity-0'"
                                class="bg-primary-main size-2 rounded-full transition-all duration-200"
                              ></div>
                            </div>
                            <span class="text-gray-secondary text-base"
                              >Others</span
                            >
                          </label>
                        </div>
                      </div>
                      <!-- Action Buttons Row -->
                      <div
                        class="flex items-center justify-end gap-3 border-t border-gray-100 pt-6"
                      >
                        <button
                          class="text-gray-primary border-gray-tertiary/32 flex h-12 items-center justify-center rounded-lg border bg-white px-6 text-base font-medium transition-all duration-200 hover:bg-gray-50"
                          type="button"
                        >
                          Cancel
                        </button>
                        <button
                          class="bg-primary-main hover:bg-primary-main-dark text-success-light h-12 rounded-lg px-10 py-3 text-base font-medium transition-all duration-200"
                          type="submit"
                        >
                          Save
                        </button>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
              <!-- Payment -->
              <div class="wow animate__fadeInUp rounded-2xl border border-gray-300 bg-white" data-wow-delay="0.2s">
                <div class="border-b border-gray-300 px-6 py-4">
                  <h3 class="text-gray-primary text-lg font-bold">Payment</h3>
                </div>
                <div class="p-6">
                  <div
                    class="space-y-4"
                    x-data="{ activeMethod: 'credit-card' }"
                  >
                    <!-- Option 1: Bank Transfer -->
                    <div
                      :class="activeMethod === 'bank' ? 'border-primary-main bg-white' : 'border-gray-tertiary/32 hover:border-gray-400 bg-white'"
                      @click="activeMethod = 'bank'"
                      class="cursor-pointer rounded-lg border p-4 transition-all duration-200"
                    >
                      <div class="flex items-center gap-2">
                        <div class="relative flex items-center justify-center">
                          <input
                            class="sr-only"
                            name="payment-method"
                            type="radio"
                            value="bank"
                            x-model="activeMethod"
                          />
                          <div
                            :class="activeMethod === 'bank' ? 'border-primary-main' : 'border-action-active'"
                            class="flex size-4 items-center justify-center rounded-full border-2 bg-white transition-all duration-200"
                          >
                            <div
                              :class="activeMethod === 'bank' ? 'scale-100 opacity-100' : 'scale-0 opacity-0'"
                              class="bg-primary-main size-2 rounded-full transition-all duration-200"
                            ></div>
                          </div>
                        </div>
                        <span class="text-gray-primary text-base font-normal"
                          >Bank Transfer</span
                        >
                      </div>
                    </div>
                    <!-- Option 2: Cash On Delivery -->
                    <div
                      :class="activeMethod === 'cod' ? 'border-primary-main bg-white' : 'border-gray-tertiary/32 hover:border-gray-400 bg-white'"
                      @click="activeMethod = 'cod'"
                      class="cursor-pointer rounded-lg border p-4 transition-all duration-200"
                    >
                      <div class="flex items-center gap-2">
                        <div class="relative flex items-center justify-center">
                          <input
                            class="sr-only"
                            name="payment-method"
                            type="radio"
                            value="cod"
                            x-model="activeMethod"
                          />
                          <div
                            :class="activeMethod === 'cod' ? 'border-primary-main' : 'border-action-active'"
                            class="flex size-4 items-center justify-center rounded-full border-2 bg-white transition-all duration-200"
                          >
                            <div
                              :class="activeMethod === 'cod' ? 'scale-100 opacity-100' : 'scale-0 opacity-0'"
                              class="bg-primary-main size-2 rounded-full transition-all duration-200"
                            ></div>
                          </div>
                        </div>
                        <span class="text-gray-primary text-base font-normal"
                          >Cash On Delivery</span
                        >
                      </div>
                    </div>
                    <!-- Option 3: Credit Card -->
                    <div
                      :class="activeMethod === 'credit-card' ? 'border-primary-main bg-white' : 'border-gray-tertiary/32 hover:border-gray-400 bg-white'"
                      @click="activeMethod = 'credit-card'"
                      class="cursor-pointer rounded-lg border p-4 transition-all duration-200"
                    >
                      <div class="flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2">
                          <div
                            class="relative flex items-center justify-center"
                          >
                            <input
                              class="sr-only"
                              name="payment-method"
                              type="radio"
                              value="credit-card"
                              x-model="activeMethod"
                            />
                            <div
                              :class="activeMethod === 'credit-card' ? 'border-primary-main' : 'border-action-active'"
                              class="flex size-4 items-center justify-center rounded-full border-2 bg-white transition-all duration-200"
                            >
                              <div
                                :class="activeMethod === 'credit-card' ? 'scale-100 opacity-100' : 'scale-0 opacity-0'"
                                class="bg-primary-main size-2 rounded-full transition-all duration-200"
                              ></div>
                            </div>
                          </div>
                          <span class="text-gray-primary text-base font-normal"
                            >Credit Card</span
                          >
                        </div>
                        <!-- Visa logo placeholder -->
                        <div class="flex shrink-0 items-center gap-2">
                          <!-- Image placeholder matching user requirement -->
                          <img
                            alt="Visa"
                            class="hidden h-4 w-auto object-contain"
                            onload="this.classList.remove('hidden'); this.nextElementSibling.classList.add('hidden');"
                            src="{{ asset('theme/images/checkout/checkout-2/visa.svg') }}"
                          />
                          <div
                            class="flex h-7 items-center justify-center rounded border border-blue-100 bg-blue-50 px-3 select-none"
                          >
                            <span
                              class="text-xs font-black tracking-wider text-blue-800 italic"
                              >VISA</span
                            >
                          </div>
                        </div>
                      </div>
                      <!-- Expanded Form Block -->
                      <div
                        @click.stop=""
                        class="mt-5 cursor-default space-y-4 border-t border-gray-100 pt-4"
                        x-show="activeMethod === 'credit-card'"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-transition:enter-start="opacity-0 -translate-y-2"
                      >
                        <!-- Card Number -->
                        <div class="w-full">
                          <input
                            autocomplete="off"
                            class="focus:border-primary-main focus:ring-primary-main/10 border-gray-tertiary/32 h-12 w-full rounded-lg border px-3.5 text-base focus:ring-4 focus:outline-none"
                            placeholder="Card Number"
                            type="text"
                          />
                        </div>
                        <!-- Expiration Date & CVV -->
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                          <div class="w-full">
                            <input
                              autocomplete="off"
                              class="focus:border-primary-main focus:ring-primary-main/10 border-gray-tertiary/32 h-12 w-full rounded-lg border px-3.5 text-base focus:ring-4 focus:outline-none"
                              placeholder="Expiration Date (MM/YY)"
                              type="text"
                            />
                          </div>
                          <div class="w-full">
                            <!-- Using text instead of password to completely prevent browser autofill issues -->
                            <input
                              autocomplete="off"
                              class="focus:border-primary-main focus:ring-primary-main/10 border-gray-tertiary/32 h-12 w-full rounded-lg border px-3.5 text-base focus:ring-4 focus:outline-none"
                              maxlength="4"
                              placeholder="Security Code"
                              type="text"
                            />
                          </div>
                        </div>
                        <!-- Card Holder Name -->
                        <div class="w-full">
                          <input
                            autocomplete="off"
                            class="focus:border-primary-main focus:ring-primary-main/10 border-gray-tertiary/32 h-12 w-full rounded-lg border px-3.5 text-base focus:ring-4 focus:outline-none"
                            placeholder="Card on Name"
                            type="text"
                          />
                        </div>
                        <!-- Save Card Checkbox -->
                        <div class="pt-1">
                          <label
                            class="flex cursor-pointer items-center gap-2.5 select-none"
                          >
                            <input class="peer sr-only" type="checkbox" />
                            <div
                              class="border-action-active peer-checked:bg-primary-main peer-checked:border-primary-main flex size-4 shrink-0 items-center justify-center rounded border-2 bg-white text-transparent transition-all duration-200 peer-checked:text-white"
                            >
                              <svg
                                class="size-3.5 fill-current"
                                viewbox="0 0 20 20"
                                xmlns="http://www.w3.org/2000/svg"
                              >
                                <path
                                  clip-rule="evenodd"
                                  d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z"
                                  fill-rule="evenodd"
                                ></path>
                              </svg>
                            </div>
                            <span class="text-gray-secondary text-base"
                              >Save Credit Details</span
                            >
                          </label>
                        </div>
                      </div>
                    </div>
                    <!-- Option 4: PayPal -->
                    <div
                      :class="activeMethod === 'paypal' ? 'border-primary-main bg-white' : 'border-gray-tertiary/32 hover:border-gray-400 bg-white'"
                      @click="activeMethod = 'paypal'"
                      class="cursor-pointer rounded-lg border p-4 transition-all duration-200"
                    >
                      <div class="flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2">
                          <div
                            class="relative flex items-center justify-center"
                          >
                            <input
                              class="sr-only"
                              name="payment-method"
                              type="radio"
                              value="paypal"
                              x-model="activeMethod"
                            />
                            <div
                              :class="activeMethod === 'paypal' ? 'border-primary-main' : 'border-action-active'"
                              class="flex size-4 items-center justify-center rounded-full border-2 bg-white transition-all duration-200"
                            >
                              <div
                                :class="activeMethod === 'paypal' ? 'scale-100 opacity-100' : 'scale-0 opacity-0'"
                                class="bg-primary-main size-2 rounded-full transition-all duration-200"
                              ></div>
                            </div>
                          </div>
                          <span class="text-gray-primary text-base font-normal"
                            >PayPal</span
                          >
                        </div>
                        <!-- PayPal logo placeholder -->
                        <div class="flex shrink-0 items-center gap-2">
                          <!-- Image placeholder matching user requirement -->
                          <img
                            alt="PayPal"
                            class="hidden h-5 w-auto object-contain"
                            onload="this.classList.remove('hidden'); this.nextElementSibling.classList.add('hidden');"
                            src="{{ asset('theme/images/checkout/checkout-2/paypal.svg') }}"
                          />
                          <div
                            class="flex h-7 items-center justify-center rounded border border-blue-100 bg-blue-50 px-3 select-none"
                          >
                            <span
                              class="text-xs font-black tracking-wider text-blue-900 italic"
                              >PayPal</span
                            >
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="xl:col-span-4">
            <div class="wow animate__fadeInUp space-y-6 rounded-2xl border border-gray-300 p-6" data-wow-delay="0.3s">
              <div>
                <h2
                  class="text-gray-primary mb-6 text-xl leading-7.5 font-bold"
                >
                  Order Summary
                </h2>
                <div>
                  <ul class="space-y-4">
                    <li
                      class="wow animate__fadeInUp flex items-center gap-3 rounded-xl border border-gray-300 p-3" data-wow-delay="0.4s"
                    >
                      <div class="shrink-0">
                        <img
                          alt=""
                          class="size-15 rounded-lg"
                          src="{{ asset('theme/images/checkout/checkout-1/product-1.webp') }}"
                        />
                      </div>
                      <div class="flex-1">
                        <h2
                          class="text-gray-primary mb-1 text-base leading-6 font-medium"
                        >
                          Fresh Bask Basket Fruits
                        </h2>
                        <div class="flex justify-between">
                          <p class="text-gray-secondary text-base leading-6">
                            1 x 120 mg Pack
                          </p>
                          <div class="flex gap-1.5">
                            <span class="text-gray-secondary line-through"
                              >$29.99</span
                            >
                            <span class="text-primary-main font-medium"
                              >$27.49</span
                            >
                          </div>
                        </div>
                      </div>
                    </li>
                    <li
                      class="wow animate__fadeInUp flex items-center gap-3 rounded-xl border border-gray-300 p-3" data-wow-delay="0.5s"
                    >
                      <div class="shrink-0">
                        <img
                          alt=""
                          class="size-15 rounded-lg"
                          src="{{ asset('theme/images/checkout/checkout-1/product-2.webp') }}"
                        />
                      </div>
                      <div class="flex-1">
                        <h2
                          class="text-gray-primary mb-1 text-base leading-6 font-medium"
                        >
                          Fresh Bask Basket Fruits
                        </h2>
                        <div class="flex justify-between">
                          <p class="text-gray-secondary text-base leading-6">
                            1 x 120 mg Pack
                          </p>
                          <div class="flex gap-1.5">
                            <span class="text-gray-secondary line-through"
                              >$29.99</span
                            >
                            <span class="text-primary-main font-medium"
                              >$27.49</span
                            >
                          </div>
                        </div>
                      </div>
                    </li>
                    <li
                      class="wow animate__fadeInUp flex items-center gap-3 rounded-xl border border-gray-300 p-3" data-wow-delay="0.6s"
                    >
                      <div class="shrink-0">
                        <img
                          alt=""
                          class="size-15 rounded-lg"
                          src="{{ asset('theme/images/checkout/checkout-1/product-3.webp') }}"
                        />
                      </div>
                      <div class="flex-1">
                        <h2
                          class="text-gray-primary mb-1 text-base leading-6 font-medium"
                        >
                          Fresh Bask Basket Fruits
                        </h2>
                        <div class="flex justify-between">
                          <p class="text-gray-secondary text-base leading-6">
                            1 x 120 mg Pack
                          </p>
                          <div class="flex gap-1.5">
                            <span class="text-gray-secondary line-through"
                              >$29.99</span
                            >
                            <span class="text-primary-main font-medium"
                              >$27.49</span
                            >
                          </div>
                        </div>
                      </div>
                    </li>
                    <li
                      class="wow animate__fadeInUp flex items-center gap-3 rounded-xl border border-gray-300 p-3" data-wow-delay="0.7s"
                    >
                      <div class="shrink-0">
                        <img
                          alt=""
                          class="size-15 rounded-lg"
                          src="{{ asset('theme/images/checkout/checkout-1/product-4.webp') }}"
                        />
                      </div>
                      <div class="flex-1">
                        <h2
                          class="text-gray-primary mb-1 text-base leading-6 font-medium"
                        >
                          Fresh Bask Basket Fruits
                        </h2>
                        <div class="flex justify-between">
                          <p class="text-gray-secondary text-base leading-6">
                            1 x 120 mg Pack
                          </p>
                          <div class="flex gap-1.5">
                            <span class="text-gray-secondary line-through"
                              >$29.99</span
                            >
                            <span class="text-primary-main font-medium"
                              >$27.49</span
                            >
                          </div>
                        </div>
                      </div>
                    </li>
                    <li
                      class="wow animate__fadeInUp flex items-center gap-3 rounded-xl border border-gray-300 p-3" data-wow-delay="0.8s"
                    >
                      <div class="shrink-0">
                        <img
                          alt=""
                          class="size-15 rounded-lg"
                          src="{{ asset('theme/images/checkout/checkout-1/product-5.webp') }}"
                        />
                      </div>
                      <div class="flex-1">
                        <h2
                          class="text-gray-primary mb-1 text-base leading-6 font-medium"
                        >
                          Fresh Bask Basket Fruits
                        </h2>
                        <div class="flex justify-between">
                          <p class="text-gray-secondary text-base leading-6">
                            1 x 120 mg Pack
                          </p>
                          <div class="flex gap-1.5">
                            <span class="text-gray-secondary line-through"
                              >$29.99</span
                            >
                            <span class="text-primary-main font-medium"
                              >$27.49</span
                            >
                          </div>
                        </div>
                      </div>
                    </li>
                  </ul>
                </div>
              </div>
              <div class="rounded-2xl bg-gray-100 p-6">
                <h2
                  class="text-gray-primary mb-6 text-xl leading-7.5 font-bold"
                >
                  Order Summary
                </h2>
                <ul class="space-y-4 pb-4">
                  <li class="flex items-center justify-between">
                    <span class="text-gray-secondary text-base leading-6"
                      >Sub-Total</span
                    >
                    <span class="text-gray-primary text-base leading-6"
                      >$20.0</span
                    >
                  </li>
                  <li class="flex items-center justify-between">
                    <span class="text-gray-secondary text-base leading-6"
                      >Vat (40%)</span
                    >
                    <span class="text-gray-primary text-base leading-6"
                      >$4.0</span
                    >
                  </li>
                  <li class="flex items-center justify-between">
                    <span class="text-gray-secondary text-base leading-6"
                      >Discount</span
                    >
                    <span class="text-gray-primary text-base leading-6"
                      >-$4.00</span
                    >
                  </li>
                  <li class="flex items-center justify-between">
                    <span class="text-gray-secondary text-base leading-6"
                      >Shipment</span
                    >
                    <span class="text-gray-primary text-base leading-6"
                      >$0.00</span
                    >
                  </li>
                  <li class="flex items-center justify-between">
                    <span class="text-gray-secondary text-base leading-6"
                      >Tax</span
                    >
                    <span class="text-gray-primary text-base leading-6"
                      >$0.00</span
                    >
                  </li>
                </ul>
                <div
                  class="border-gray-tertiary/24 flex items-center justify-between border-t pt-4"
                >
                  <span class="text-gray-primary text-lg leading-6 font-medium"
                    >Total</span
                  >
                  <span class="text-gray-primary text-lg leading-6 font-medium"
                    >$20.00</span
                  >
                </div>
              </div>
              <div>
                <button
                  class="bg-primary-main hover:bg-primary-main-dark text-success-light flex h-12 w-full items-center justify-center rounded-lg text-base font-medium transition-all duration-200"
                >
                  Proceed to checkout
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    @include('partials.common.feature-grid')
</div>
