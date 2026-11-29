<div>
  <div class="flex items-center justify-between border-b border-gray-200 p-4">
    <h2 class="text-gray-primary text-xl font-bold">Filters</h2>
    <button
      type="button"
      @click="openMobileFilter = false"
      class="text-gray-secondary hover:text-gray-primary p-2 focus:outline-none"
    >
      <svg
        xmlns="http://www.w3.org/2000/svg"
        width="24"
        height="24"
        viewBox="0 0 24 24"
        fill="none"
      >
        <path
          d="M18 6L6 18"
          stroke="currentColor"
          stroke-width="1.5"
          stroke-linecap="round"
          stroke-linejoin="round"
        />
        <path
          d="M6 6L18 18"
          stroke="currentColor"
          stroke-width="1.5"
          stroke-linecap="round"
          stroke-linejoin="round"
        />
      </svg>
    </button>
  </div>

  <div class="divide-gray-tertiary/24 divide-y p-4">
    <!-- Category -->
    <div class="py-6 first:pt-0 last:pb-0">
      <div class="flex justify-between">
        <h3 class="text-gray-primary text-lg leading-6 font-medium">
          Category
        </h3>
        <button class="text-gray-secondary text-base leading-6 underline">
          Reset
        </button>
      </div>
      <div class="relative my-4">
        <input
          type="text"
          placeholder="Search"
          class="border-gray-tertiary/32 focus:ring-primary-main h-10 w-full rounded-lg border px-3.5 py-3 pl-12 focus:outline-0"
        />
        <span
          class="pointer-events-none absolute top-1/2 left-3.5 -translate-y-1/2"
        >
          <svg
            xmlns="http://www.w3.org/2000/svg"
            width="24"
            height="24"
            viewBox="0 0 24 24"
            fill="none"
          >
            <path
              d="M17.5 17.5L22 22"
              stroke="#212529"
              stroke-width="1.5"
              stroke-linecap="round"
              stroke-linejoin="round"
            />
            <path
              d="M20 11C20 6.02944 15.9706 2 11 2C6.02944 2 2 6.02944 2 11C2 15.9706 6.02944 20 11 20C15.9706 20 20 15.9706 20 11Z"
              stroke="#212529"
              stroke-width="1.5"
              stroke-linejoin="round"
            />
          </svg>
        </span>
      </div>
      <ul class="max-h-[270px] space-y-5 overflow-y-auto">
        <li>
          <label
            x-data="{ checked: false }"
            class="flex cursor-pointer items-center justify-between gap-2"
          >
            <div class="flex items-center gap-2">
              <!-- Checkbox -->
              <div class="relative flex size-5 items-center justify-center">
                <input type="checkbox" x-model="checked" class="sr-only" />

                <span
                  class="flex size-5 items-center justify-center rounded transition-all duration-200"
                  :class="checked
            ? 'border-2 border-primary-main bg-primary-main'
            : 'border-2 border-action-active bg-white'"
                >
                  <svg
                    x-show="checked"
                    xmlns="http://www.w3.org/2000/svg"
                    width="12"
                    height="12"
                    viewBox="0 0 12 12"
                    fill="none"
                    class="text-white"
                  >
                    <path
                      d="M2 6L4.8 9L10 3"
                      stroke="currentColor"
                      stroke-width="1.8"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                    />
                  </svg>
                </span>
              </div>
              <span class="text-gray-primary mt-0.5 text-base"
                >Thermometers</span
              >
            </div>

            <span class="text-gray-secondary text-base">(29)</span>
          </label>
        </li>
        <li>
          <label
            x-data="{ checked: false }"
            class="flex cursor-pointer items-center justify-between gap-2"
          >
            <div class="flex items-center gap-2">
              <!-- Checkbox -->
              <div class="relative flex size-5 items-center justify-center">
                <input type="checkbox" x-model="checked" class="sr-only" />
                <span
                  class="flex size-5 items-center justify-center rounded transition-all duration-200"
                  :class="checked
            ? 'border-2 border-primary-main bg-primary-main'
            : 'border-2 border-action-active bg-white'"
                >
                  <svg
                    x-show="checked"
                    xmlns="http://www.w3.org/2000/svg"
                    width="12"
                    height="12"
                    viewBox="0 0 12 12"
                    fill="none"
                    class="text-white"
                  >
                    <path
                      d="M2 6L4.8 9L10 3"
                      stroke="currentColor"
                      stroke-width="1.8"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                    />
                  </svg>
                </span>
              </div>
              <span class="text-gray-primary mt-0.5 text-base">Oximeters</span>
            </div>

            <span class="text-gray-secondary text-base">(5)</span>
          </label>
        </li>
        <li>
          <label
            x-data="{ checked: false }"
            class="flex cursor-pointer items-center justify-between gap-2"
          >
            <div class="flex items-center gap-2">
              <!-- Checkbox -->
              <div class="relative flex size-5 items-center justify-center">
                <input type="checkbox" x-model="checked" class="sr-only" />

                <span
                  class="flex size-5 items-center justify-center rounded transition-all duration-200"
                  :class="checked
            ? 'border-2 border-primary-main bg-primary-main'
            : 'border-2 border-action-active bg-white'"
                >
                  <svg
                    x-show="checked"
                    xmlns="http://www.w3.org/2000/svg"
                    width="12"
                    height="12"
                    viewBox="0 0 12 12"
                    fill="none"
                    class="text-white"
                  >
                    <path
                      d="M2 6L4.8 9L10 3"
                      stroke="currentColor"
                      stroke-width="1.8"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                    />
                  </svg>
                </span>
              </div>
              <span class="text-gray-primary mt-0.5 text-base"
                >BP Monitors</span
              >
            </div>

            <span class="text-gray-secondary text-base">(1)</span>
          </label>
        </li>
        <li>
          <label
            x-data="{ checked: false }"
            class="flex cursor-pointer items-center justify-between gap-2"
          >
            <div class="flex items-center gap-2">
              <!-- Checkbox -->
              <div class="relative flex size-5 items-center justify-center">
                <input type="checkbox" x-model="checked" class="sr-only" />

                <span
                  class="flex size-5 items-center justify-center rounded transition-all duration-200"
                  :class="checked
            ? 'border-2 border-primary-main bg-primary-main'
            : 'border-2 border-action-active bg-white'"
                >
                  <svg
                    x-show="checked"
                    xmlns="http://www.w3.org/2000/svg"
                    width="12"
                    height="12"
                    viewBox="0 0 12 12"
                    fill="none"
                    class="text-white"
                  >
                    <path
                      d="M2 6L4.8 9L10 3"
                      stroke="currentColor"
                      stroke-width="1.8"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                    />
                  </svg>
                </span>
              </div>
              <span class="text-gray-primary mt-0.5 text-base"
                >Personal Care</span
              >
            </div>

            <span class="text-gray-secondary text-base">(1)</span>
          </label>
        </li>
      </ul>
    </div>

    <!-- Price -->
    <div class="py-6" x-data="{ minPrice: 0, maxPrice: 100 }">
      <div class="mb-4 flex justify-between">
        <h3 class="text-gray-primary text-lg leading-6 font-medium">
          Price Range
        </h3>
        <button
          @click="minPrice = 0; maxPrice = 100"
          class="text-gray-secondary text-base leading-6 underline"
        >
          Reset
        </button>
      </div>
      <!-- Dual Range Slider -->
      <div class="relative mb-6 pt-4">
        <div class="relative h-1 w-full rounded-full bg-gray-200">
          <!-- Active bar between thumbs -->
          <div
            class="bg-primary-main absolute h-1 rounded-full"
            :style="'left: ' + (minPrice) + '%; right: ' + (100 - maxPrice) + '%'"
          ></div>

          <!-- Webkit/Moz custom thumbs -->
          <input
            type="range"
            min="0"
            max="100"
            x-model.number="minPrice"
            @input="if(minPrice > maxPrice) minPrice = maxPrice"
            class="[&::-webkit-slider-thumb]:bg-primary-main [&::-moz-range-thumb]:bg-primary-main pointer-events-none absolute top-0 left-0 h-1 w-full cursor-pointer appearance-none bg-transparent [&::-moz-range-thumb]:pointer-events-auto [&::-moz-range-thumb]:h-4 [&::-moz-range-thumb]:w-4 [&::-moz-range-thumb]:appearance-none [&::-moz-range-thumb]:rounded-full [&::-webkit-slider-thumb]:pointer-events-auto [&::-webkit-slider-thumb]:h-4 [&::-webkit-slider-thumb]:w-4 [&::-webkit-slider-thumb]:appearance-none [&::-webkit-slider-thumb]:rounded-full"
          />
          <input
            type="range"
            min="0"
            max="100"
            x-model.number="maxPrice"
            @input="if(maxPrice < minPrice) maxPrice = minPrice"
            class="[&::-webkit-slider-thumb]:bg-primary-main [&::-moz-range-thumb]:bg-primary-main pointer-events-none absolute top-0 left-0 h-1 w-full cursor-pointer appearance-none bg-transparent [&::-moz-range-thumb]:pointer-events-auto [&::-moz-range-thumb]:h-4 [&::-moz-range-thumb]:w-4 [&::-moz-range-thumb]:appearance-none [&::-moz-range-thumb]:rounded-full [&::-webkit-slider-thumb]:pointer-events-auto [&::-webkit-slider-thumb]:h-4 [&::-webkit-slider-thumb]:w-4 [&::-webkit-slider-thumb]:appearance-none [&::-webkit-slider-thumb]:rounded-full"
          />
        </div>
      </div>
      <div class="space-y-4">
        <!-- Range input textboxes -->
        <div class="flex items-center justify-between gap-4">
          <div class="relative flex-1">
            <span
              class="text-gray-primary absolute top-1/2 left-4 -translate-y-1/2 text-base font-normal"
              >$</span
            >
            <input
              type="number"
              x-model.number="minPrice"
              class="text-gray-primary focus:ring-primary-main focus:border-primary-main border-gray-tertiary/32 h-10 w-full rounded-lg border py-3 pr-4 pl-8 text-base focus:ring-1 focus:outline-none"
            />
          </div>
          <span class="text-action-active text-sm font-medium font-normal"
            >To</span
          >
          <div class="relative flex-1">
            <span
              class="text-gray-primary absolute top-1/2 left-4 -translate-y-1/2 text-base font-normal"
              >$</span
            >
            <input
              type="number"
              x-model.number="maxPrice"
              class="text-gray-primary focus:ring-primary-main focus:border-primary-main border-gray-tertiary/32 h-10 w-full rounded-lg border py-3 pr-4 pl-8 text-base focus:ring-1 focus:outline-none"
            />
          </div>
        </div>
      </div>
    </div>

    <!-- Rating -->
    <div class="py-6" x-data="{ selectedRatings: [] }">
      <div class="mb-4 flex justify-between">
        <h3 class="text-gray-primary text-lg leading-6 font-medium">Rating</h3>
        <button
          @click="selectedRatings = []"
          class="text-gray-secondary text-base leading-6 underline"
        >
          Reset
        </button>
      </div>
      <div class="flex flex-wrap gap-3">
        <template x-for="rating in [5, 4, 3, 2, 1]" :key="rating">
          <button
            type="button"
            @click="selectedRatings.includes(rating) ? selectedRatings = selectedRatings.filter(r => r !== rating) : selectedRatings.push(rating)"
            class="flex h-9 min-w-12 shrink-0 items-center justify-center gap-1.5 rounded-lg border px-2 py-3.5 text-base font-medium transition-all duration-200 focus:outline-none"
            :class="selectedRatings.includes(rating)
              ? 'border-primary-main bg-primary-main text-white font-bold'
              : 'border-gray-tertiary/32 text-gray-primary bg-white hover:border-primary-main'"
          >
            <span x-text="rating"></span>
            <svg
              xmlns="http://www.w3.org/2000/svg"
              width="20"
              height="20"
              viewBox="0 0 20 20"
              fill="none"
            >
              <path
                d="M10.7226 3.93872L11.8664 6.24537C12.0224 6.56647 12.4384 6.87446 12.7893 6.93343L14.8626 7.28074C16.1885 7.50354 16.5004 8.47339 15.545 9.43012L13.9332 11.0553C13.6602 11.3305 13.5108 11.8613 13.5953 12.2414L14.0567 14.2531C14.4207 15.8455 13.5823 16.4615 12.1849 15.6293L10.2416 14.4694C9.89067 14.2597 9.31223 14.2597 8.95477 14.4694L7.01148 15.6293C5.62064 16.4615 4.77573 15.8389 5.13969 14.2531L5.60114 12.2414C5.68563 11.8613 5.53615 11.3305 5.26318 11.0553L3.65135 9.43012C2.70246 8.47339 3.00793 7.50354 4.33378 7.28074L6.40705 6.93343C6.75151 6.87446 7.16747 6.56647 7.32345 6.24537L8.46732 3.93872C9.09125 2.68709 10.1051 2.68709 10.7226 3.93872Z"
                fill="#FFC107"
              />
            </svg>
          </button>
        </template>
      </div>
    </div>

    <!-- Colors -->
    <div class="py-6" x-data="{ selectedColors: [] }">
      <div class="mb-4 flex justify-between">
        <h3 class="text-gray-primary text-lg leading-6 font-medium">Colors</h3>
        <button
          @click="selectedColors = []"
          class="text-gray-secondary text-base leading-6 underline"
        >
          Reset
        </button>
      </div>
      <div class="flex flex-wrap gap-3.5">
        <template
          x-for="color in [
          { name: 'Red', hex: '#EF4444' },
          { name: 'Blue', hex: '#3B82F6' },
          { name: 'Green', hex: '#10B981' },
          { name: 'Yellow', hex: '#F59E0B' },
          { name: 'Purple', hex: '#8B5CF6' },
          { name: 'Black', hex: '#1F2937' },
          { name: 'White', hex: '#FFFFFF' }
        ]"
          :key="color.name"
        >
          <button
            type="button"
            @click="selectedColors.includes(color.name) ? selectedColors = selectedColors.filter(c => c !== color.name) : selectedColors.push(color.name)"
            class="relative flex size-7 items-center justify-center rounded-full border border-gray-300 transition-all duration-200 focus:outline-none"
            :style="'background-color: ' + color.hex"
            :title="color.name"
          >
            <svg
              x-show="selectedColors.includes(color.name)"
              xmlns="http://www.w3.org/2000/svg"
              width="18"
              height="18"
              viewBox="0 0 18 18"
              fill="none"
              :class="color.name === 'White' ? 'text-black' : 'text-white'"
            >
              <path
                d="M7.30393 13.3335C7.09862 13.3328 6.9028 13.247 6.76319 13.0965L3.16319 9.26684C2.88296 8.9682 2.89788 8.49892 3.19652 8.21869C3.49517 7.93846 3.96444 7.95338 4.24467 8.25202L7.29653 11.5039L13.5262 4.68906C13.6984 4.47455 13.9754 4.37318 14.2454 4.42581C14.5154 4.47843 14.7341 4.67637 14.8132 4.93987C14.8923 5.20336 14.8188 5.48899 14.6225 5.68165L7.85208 13.0891C7.71377 13.2423 7.51778 13.3309 7.31134 13.3335H7.30393Z"
                fill="currentColor"
              />
            </svg>
          </button>
        </template>
      </div>
    </div>

    <!-- Size -->
    <div class="py-6" x-data="{ selectedSizes: [] }">
      <div class="mb-4 flex justify-between">
        <h3 class="text-gray-primary text-lg leading-6 font-medium">Size</h3>
        <button
          @click="selectedSizes = []"
          class="text-gray-secondary text-base leading-6 underline"
        >
          Reset
        </button>
      </div>
      <div class="flex flex-wrap gap-2.5">
        <template x-for="size in ['S', 'M', 'L', 'XL', 'XXL']" :key="size">
          <button
            type="button"
            @click="selectedSizes.includes(size) ? selectedSizes = selectedSizes.filter(s => s !== size) : selectedSizes.push(size)"
            class="h-10 min-w-12.5 rounded-lg border px-3 py-1.5 text-sm font-medium transition-all duration-200"
            :class="selectedSizes.includes(size)
              ? 'border-primary-main bg-primary-main text-white font-bold'
              : 'border-gray-300 text-gray-primary bg-white hover:border-primary-main'"
            x-text="size"
          ></button>
        </template>
      </div>
    </div>

    <!-- Discount -->
    <div class="py-6">
      <div class="mb-4 flex justify-between">
        <h3 class="text-gray-primary text-lg leading-6 font-medium">
          Discount
        </h3>
        <button class="text-gray-secondary text-base leading-6 underline">
          Reset
        </button>
      </div>
      <ul class="space-y-5">
        <li>
          <label
            x-data="{ checked: false }"
            class="flex cursor-pointer items-center justify-between gap-2"
          >
            <div class="flex items-center gap-2">
              <!-- Checkbox -->
              <div class="relative flex size-5 items-center justify-center">
                <input type="checkbox" x-model="checked" class="sr-only" />
                <span
                  class="flex size-5 items-center justify-center rounded transition-all duration-200"
                  :class="checked
                    ? 'border-2 border-primary-main bg-primary-main'
                    : 'border-2 border-action-active bg-white'"
                >
                  <svg
                    x-show="checked"
                    xmlns="http://www.w3.org/2000/svg"
                    width="12"
                    height="12"
                    viewBox="0 0 12 12"
                    fill="none"
                    class="text-white"
                  >
                    <path
                      d="M2 6L4.8 9L10 3"
                      stroke="currentColor"
                      stroke-width="1.8"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                    />
                  </svg>
                </span>
              </div>
              <span class="text-gray-primary mt-0.5 text-base">upto 5%</span>
            </div>
            <span class="text-gray-secondary text-base">(10)</span>
          </label>
        </li>
        <li>
          <label
            x-data="{ checked: false }"
            class="flex cursor-pointer items-center justify-between gap-2"
          >
            <div class="flex items-center gap-2">
              <!-- Checkbox -->
              <div class="relative flex size-5 items-center justify-center">
                <input type="checkbox" x-model="checked" class="sr-only" />
                <span
                  class="flex size-5 items-center justify-center rounded transition-all duration-200"
                  :class="checked
                    ? 'border-2 border-primary-main bg-primary-main'
                    : 'border-2 border-action-active bg-white'"
                >
                  <svg
                    x-show="checked"
                    xmlns="http://www.w3.org/2000/svg"
                    width="12"
                    height="12"
                    viewBox="0 0 12 12"
                    fill="none"
                    class="text-white"
                  >
                    <path
                      d="M2 6L4.8 9L10 3"
                      stroke="currentColor"
                      stroke-width="1.8"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                    />
                  </svg>
                </span>
              </div>
              <span class="text-gray-primary mt-0.5 text-base">5% - 10%</span>
            </div>
            <span class="text-gray-secondary text-base">(8)</span>
          </label>
        </li>
        <li>
          <label
            x-data="{ checked: false }"
            class="flex cursor-pointer items-center justify-between gap-2"
          >
            <div class="flex items-center gap-2">
              <!-- Checkbox -->
              <div class="relative flex size-5 items-center justify-center">
                <input type="checkbox" x-model="checked" class="sr-only" />
                <span
                  class="flex size-5 items-center justify-center rounded transition-all duration-200"
                  :class="checked
                    ? 'border-2 border-primary-main bg-primary-main'
                    : 'border-2 border-action-active bg-white'"
                >
                  <svg
                    x-show="checked"
                    xmlns="http://www.w3.org/2000/svg"
                    width="12"
                    height="12"
                    viewBox="0 0 12 12"
                    fill="none"
                    class="text-white"
                  >
                    <path
                      d="M2 6L4.8 9L10 3"
                      stroke="currentColor"
                      stroke-width="1.8"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                    />
                  </svg>
                </span>
              </div>
              <span class="text-gray-primary mt-0.5 text-base">10% - 15%</span>
            </div>
            <span class="text-gray-secondary text-base">(32)</span>
          </label>
        </li>
        <li>
          <label
            x-data="{ checked: false }"
            class="flex cursor-pointer items-center justify-between gap-2"
          >
            <div class="flex items-center gap-2">
              <!-- Checkbox -->
              <div class="relative flex size-5 items-center justify-center">
                <input type="checkbox" x-model="checked" class="sr-only" />
                <span
                  class="flex size-5 items-center justify-center rounded transition-all duration-200"
                  :class="checked
                    ? 'border-2 border-primary-main bg-primary-main'
                    : 'border-2 border-action-active bg-white'"
                >
                  <svg
                    x-show="checked"
                    xmlns="http://www.w3.org/2000/svg"
                    width="12"
                    height="12"
                    viewBox="0 0 12 12"
                    fill="none"
                    class="text-white"
                  >
                    <path
                      d="M2 6L4.8 9L10 3"
                      stroke="currentColor"
                      stroke-width="1.8"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                    />
                  </svg>
                </span>
              </div>
              <span class="text-gray-primary mt-0.5 text-base">15% - 25%</span>
            </div>
            <span class="text-gray-secondary text-base">(12)</span>
          </label>
        </li>
        <li>
          <label
            x-data="{ checked: false }"
            class="flex cursor-pointer items-center justify-between gap-2"
          >
            <div class="flex items-center gap-2">
              <!-- Checkbox -->
              <div class="relative flex size-5 items-center justify-center">
                <input type="checkbox" x-model="checked" class="sr-only" />
                <span
                  class="flex size-5 items-center justify-center rounded transition-all duration-200"
                  :class="checked
                    ? 'border-2 border-primary-main bg-primary-main'
                    : 'border-2 border-action-active bg-white'"
                >
                  <svg
                    x-show="checked"
                    xmlns="http://www.w3.org/2000/svg"
                    width="12"
                    height="12"
                    viewBox="0 0 12 12"
                    fill="none"
                    class="text-white"
                  >
                    <path
                      d="M2 6L4.8 9L10 3"
                      stroke="currentColor"
                      stroke-width="1.8"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                    />
                  </svg>
                </span>
              </div>
              <span class="text-gray-primary mt-0.5 text-base"
                >More than 25%</span
              >
            </div>
            <span class="text-gray-secondary text-base">(12)</span>
          </label>
        </li>
      </ul>
    </div>

    <!-- Brand -->
    <div class="py-6">
      <div class="mb-4 flex justify-between">
        <h3 class="text-gray-primary text-lg leading-6 font-medium">Brand</h3>
        <button class="text-gray-secondary text-base leading-6 underline">
          Reset
        </button>
      </div>
      <ul class="custom-scrollbar max-h-[220px] space-y-5 overflow-y-auto pr-1">
        <li>
          <label
            x-data="{ checked: false }"
            class="flex cursor-pointer items-center justify-between gap-2"
          >
            <div class="flex items-center gap-2">
              <!-- Checkbox -->
              <div class="relative flex size-5 items-center justify-center">
                <input type="checkbox" x-model="checked" class="sr-only" />
                <span
                  class="flex size-5 items-center justify-center rounded transition-all duration-200"
                  :class="checked
                    ? 'border-2 border-primary-main bg-primary-main'
                    : 'border-2 border-action-active bg-white'"
                >
                  <svg
                    x-show="checked"
                    xmlns="http://www.w3.org/2000/svg"
                    width="12"
                    height="12"
                    viewBox="0 0 12 12"
                    fill="none"
                    class="text-white"
                  >
                    <path
                      d="M2 6L4.8 9L10 3"
                      stroke="currentColor"
                      stroke-width="1.8"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                    />
                  </svg>
                </span>
              </div>
              <span class="text-gray-primary mt-0.5 text-base">Mediguard</span>
            </div>
            <span class="text-gray-secondary text-base">(8)</span>
          </label>
        </li>
        <li>
          <label
            x-data="{ checked: false }"
            class="flex cursor-pointer items-center justify-between gap-2"
          >
            <div class="flex items-center gap-2">
              <!-- Checkbox -->
              <div class="relative flex size-5 items-center justify-center">
                <input type="checkbox" x-model="checked" class="sr-only" />
                <span
                  class="flex size-5 items-center justify-center rounded transition-all duration-200"
                  :class="checked
                    ? 'border-2 border-primary-main bg-primary-main'
                    : 'border-2 border-action-active bg-white'"
                >
                  <svg
                    x-show="checked"
                    xmlns="http://www.w3.org/2000/svg"
                    width="12"
                    height="12"
                    viewBox="0 0 12 12"
                    fill="none"
                    class="text-white"
                  >
                    <path
                      d="M2 6L4.8 9L10 3"
                      stroke="currentColor"
                      stroke-width="1.8"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                    />
                  </svg>
                </span>
              </div>
              <span class="text-gray-primary mt-0.5 text-base">HealthPlus</span>
            </div>
            <span class="text-gray-secondary text-base">(7)</span>
          </label>
        </li>
        <li>
          <label
            x-data="{ checked: false }"
            class="flex cursor-pointer items-center justify-between gap-2"
          >
            <div class="flex items-center gap-2">
              <!-- Checkbox -->
              <div class="relative flex size-5 items-center justify-center">
                <input type="checkbox" x-model="checked" class="sr-only" />
                <span
                  class="flex size-5 items-center justify-center rounded transition-all duration-200"
                  :class="checked
                    ? 'border-2 border-primary-main bg-primary-main'
                    : 'border-2 border-action-active bg-white'"
                >
                  <svg
                    x-show="checked"
                    xmlns="http://www.w3.org/2000/svg"
                    width="12"
                    height="12"
                    viewBox="0 0 12 12"
                    fill="none"
                    class="text-white"
                  >
                    <path
                      d="M2 6L4.8 9L10 3"
                      stroke="currentColor"
                      stroke-width="1.8"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                    />
                  </svg>
                </span>
              </div>
              <span class="text-gray-primary mt-0.5 text-base">BioCare</span>
            </div>
            <span class="text-gray-secondary text-base">(3)</span>
          </label>
        </li>
        <li>
          <label
            x-data="{ checked: false }"
            class="flex cursor-pointer items-center justify-between gap-2"
          >
            <div class="flex items-center gap-2">
              <!-- Checkbox -->
              <div class="relative flex size-5 items-center justify-center">
                <input type="checkbox" x-model="checked" class="sr-only" />
                <span
                  class="flex size-5 items-center justify-center rounded transition-all duration-200"
                  :class="checked
                    ? 'border-2 border-primary-main bg-primary-main'
                    : 'border-2 border-action-active bg-white'"
                >
                  <svg
                    x-show="checked"
                    xmlns="http://www.w3.org/2000/svg"
                    width="12"
                    height="12"
                    viewBox="0 0 12 12"
                    fill="none"
                    class="text-white"
                  >
                    <path
                      d="M2 6L4.8 9L10 3"
                      stroke="currentColor"
                      stroke-width="1.8"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                    />
                  </svg>
                </span>
              </div>
              <span class="text-gray-primary mt-0.5 text-base">SmartAid</span>
            </div>
            <span class="text-gray-secondary text-base">(1)</span>
          </label>
        </li>
      </ul>
    </div>

    <!-- Pack Size -->
    <div class="py-6 last:pb-0">
      <div class="mb-4 flex justify-between">
        <h3 class="text-gray-primary text-lg leading-6 font-medium">
          Pack Size
        </h3>
        <button class="text-gray-secondary text-base leading-6 underline">
          Reset
        </button>
      </div>
      <ul class="space-y-5">
        <li>
          <label
            x-data="{ checked: false }"
            class="flex cursor-pointer items-center justify-between gap-2"
          >
            <div class="flex items-center gap-2">
              <!-- Checkbox -->
              <div class="relative flex size-5 items-center justify-center">
                <input type="checkbox" x-model="checked" class="sr-only" />
                <span
                  class="flex size-5 items-center justify-center rounded transition-all duration-200"
                  :class="checked
                    ? 'border-2 border-primary-main bg-primary-main'
                    : 'border-2 border-action-active bg-white'"
                >
                  <svg
                    x-show="checked"
                    xmlns="http://www.w3.org/2000/svg"
                    width="12"
                    height="12"
                    viewBox="0 0 12 12"
                    fill="none"
                    class="text-white"
                  >
                    <path
                      d="M2 6L4.8 9L10 3"
                      stroke="currentColor"
                      stroke-width="1.8"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                    />
                  </svg>
                </span>
              </div>
              <span class="text-gray-primary mt-0.5 text-base"
                >400 to 500 g</span
              >
            </div>
            <span class="text-gray-secondary text-base">(40)</span>
          </label>
        </li>
        <li>
          <label
            x-data="{ checked: false }"
            class="flex cursor-pointer items-center justify-between gap-2"
          >
            <div class="flex items-center gap-2">
              <!-- Checkbox -->
              <div class="relative flex size-5 items-center justify-center">
                <input type="checkbox" x-model="checked" class="sr-only" />
                <span
                  class="flex size-5 items-center justify-center rounded transition-all duration-200"
                  :class="checked
                    ? 'border-2 border-primary-main bg-primary-main'
                    : 'border-2 border-action-active bg-white'"
                >
                  <svg
                    x-show="checked"
                    xmlns="http://www.w3.org/2000/svg"
                    width="12"
                    height="12"
                    viewBox="0 0 12 12"
                    fill="none"
                    class="text-white"
                  >
                    <path
                      d="M2 6L4.8 9L10 3"
                      stroke="currentColor"
                      stroke-width="1.8"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                    />
                  </svg>
                </span>
              </div>
              <span class="text-gray-primary mt-0.5 text-base"
                >500 to 700 g</span
              >
            </div>
            <span class="text-gray-secondary text-base">(20)</span>
          </label>
        </li>
        <li>
          <label
            x-data="{ checked: false }"
            class="flex cursor-pointer items-center justify-between gap-2"
          >
            <div class="flex items-center gap-2">
              <!-- Checkbox -->
              <div class="relative flex size-5 items-center justify-center">
                <input type="checkbox" x-model="checked" class="sr-only" />
                <span
                  class="flex size-5 items-center justify-center rounded transition-all duration-200"
                  :class="checked
                    ? 'border-2 border-primary-main bg-primary-main'
                    : 'border-2 border-action-active bg-white'"
                >
                  <svg
                    x-show="checked"
                    xmlns="http://www.w3.org/2000/svg"
                    width="12"
                    height="12"
                    viewBox="0 0 12 12"
                    fill="none"
                    class="text-white"
                  >
                    <path
                      d="M2 6L4.8 9L10 3"
                      stroke="currentColor"
                      stroke-width="1.8"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                    />
                  </svg>
                </span>
              </div>
              <span class="text-gray-primary mt-0.5 text-base"
                >700 to 1 kg</span
              >
            </div>
            <span class="text-gray-secondary text-base">(32)</span>
          </label>
        </li>
        <li>
          <label
            x-data="{ checked: false }"
            class="flex cursor-pointer items-center justify-between gap-2"
          >
            <div class="flex items-center gap-2">
              <!-- Checkbox -->
              <div class="relative flex size-5 items-center justify-center">
                <input type="checkbox" x-model="checked" class="sr-only" />
                <span
                  class="flex size-5 items-center justify-center rounded transition-all duration-200"
                  :class="checked
                    ? 'border-2 border-primary-main bg-primary-main'
                    : 'border-2 border-action-active bg-white'"
                >
                  <svg
                    x-show="checked"
                    xmlns="http://www.w3.org/2000/svg"
                    width="12"
                    height="12"
                    viewBox="0 0 12 12"
                    fill="none"
                    class="text-white"
                  >
                    <path
                      d="M2 6L4.8 9L10 3"
                      stroke="currentColor"
                      stroke-width="1.8"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                    />
                  </svg>
                </span>
              </div>
              <span class="text-gray-primary mt-0.5 text-base"
                >120 - 150 g each vacuum</span
              >
            </div>
            <span class="text-gray-secondary text-base">(20)</span>
          </label>
        </li>
        <li>
          <label
            x-data="{ checked: false }"
            class="flex cursor-pointer items-center justify-between gap-2"
          >
            <div class="flex items-center gap-2">
              <!-- Checkbox -->
              <div class="relative flex size-5 items-center justify-center">
                <input type="checkbox" x-model="checked" class="sr-only" />
                <span
                  class="flex size-5 items-center justify-center rounded transition-all duration-200"
                  :class="checked
                    ? 'border-2 border-primary-main bg-primary-main'
                    : 'border-2 border-action-active bg-white'"
                >
                  <svg
                    x-show="checked"
                    xmlns="http://www.w3.org/2000/svg"
                    width="12"
                    height="12"
                    viewBox="0 0 12 12"
                    fill="none"
                    class="text-white"
                  >
                    <path
                      d="M2 6L4.8 9L10 3"
                      stroke="currentColor"
                      stroke-width="1.8"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                    />
                  </svg>
                </span>
              </div>
              <span class="text-gray-primary mt-0.5 text-base">1 pc</span>
            </div>
            <span class="text-gray-secondary text-base">(09)</span>
          </label>
        </li>
      </ul>
    </div>
  </div>
</div>
