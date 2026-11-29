<div>
  <div
    class="mb-6 hidden flex-wrap items-center gap-4 xl:flex"
    x-data="{
    activeDropdown: null,
    searchCategory: '',
    searchBrand: '',
    minPrice: 0,
    maxPrice: 100,
    selectedRatings: [],
    selectedColors: [],
    selectedSizes: [],
    selectedCategories: [],
    selectedBrands: [],
    selectedDiscounts: [],
    selectedPackSizes: []
  }"
    @click.outside="activeDropdown = null"
  >
    <!-- Category Filter -->
    <div class="relative">
      <button
        type="button"
        @click="activeDropdown = activeDropdown === 'category' ? null : 'category'"
        class="flex items-center justify-center gap-2 rounded-lg border py-2 pr-2.5 pl-3.5 text-base leading-6 transition-all duration-200 focus:outline-none"
        :class="selectedCategories.length > 0
        ? 'border-primary-main bg-primary-main/5 text-primary-main font-semibold'
        : 'border-gray-tertiary/32 text-gray-secondary bg-white hover:border-primary-main'"
      >
        <svg
          xmlns="http://www.w3.org/2000/svg"
          width="24"
          height="24"
          viewBox="0 0 24 24"
          fill="none"
        >
          <path
            d="M2 7C2 5.59987 2 4.8998 2.27248 4.36502C2.51217 3.89462 2.89462 3.51217 3.36502 3.27248C3.8998 3 4.59987 3 6 3C7.40013 3 8.1002 3 8.63498 3.27248C9.10538 3.51217 9.48783 3.89462 9.72752 4.36502C10 4.8998 10 5.59987 10 7V17C10 18.4001 10 19.1002 9.72752 19.635C9.48783 20.1054 9.10538 20.4878 8.63498 20.7275C8.1002 21 7.40013 21 6 21C4.59987 21 3.8998 21 3.36502 20.7275C2.89462 20.4878 2.51217 20.1054 2.27248 19.635C2 19.1002 2 18.4001 2 17V7Z"
            stroke="currentColor"
            stroke-width="1.5"
            stroke-linecap="round"
            stroke-linejoin="round"
          />
          <path
            d="M6 17H6.00898"
            stroke="currentColor"
            stroke-width="2"
            stroke-linecap="round"
            stroke-linejoin="round"
          />
          <path
            d="M2 7H10"
            stroke="currentColor"
            stroke-width="1.5"
            stroke-linecap="round"
            stroke-linejoin="round"
          />
          <path
            d="M11.4486 8.26843C11.0937 6.93838 10.9163 6.27336 11.0385 5.69599C11.146 5.18812 11.4108 4.72747 11.7951 4.38005C12.2319 3.98508 12.8942 3.80689 14.2187 3.4505C15.5432 3.09412 16.2055 2.91593 16.7804 3.03865C17.2862 3.1466 17.7449 3.41256 18.0909 3.79841C18.4842 4.23706 18.6617 4.90209 19.0166 6.23213L21.5514 15.7316C21.9063 17.0616 22.0837 17.7266 21.9615 18.304C21.854 18.8119 21.5892 19.2725 21.2049 19.62C20.7681 20.0149 20.1058 20.1931 18.7813 20.5495C17.4568 20.9059 16.7945 21.0841 16.2196 20.9614C15.7138 20.8534 15.2551 20.5874 14.9091 20.2016C14.5158 19.7629 14.3383 19.0979 13.9834 17.7679L11.4486 8.26843Z"
            stroke="currentColor"
            stroke-width="1.5"
            stroke-linecap="round"
            stroke-linejoin="round"
          />
          <path
            d="M17.7812 16.6953L17.7899 16.693"
            stroke="currentColor"
            stroke-width="2"
            stroke-linecap="round"
            stroke-linejoin="round"
          />
          <path
            d="M12 8.00019L18.5001 6"
            stroke="currentColor"
            stroke-width="1.5"
            stroke-linecap="round"
            stroke-linejoin="round"
          />
        </svg>
        <span>Category</span>
        <span
          x-show="selectedCategories.length > 0"
          class="bg-primary-main flex size-5 items-center justify-center rounded-full text-xs font-bold text-white"
          x-text="selectedCategories.length"
        ></span>
        <svg
          class="transition-transform duration-200"
          :class="activeDropdown === 'category' ? 'rotate-180 text-primary-main' : ''"
          xmlns="http://www.w3.org/2000/svg"
          width="24"
          height="24"
          viewBox="0 0 24 24"
          fill="none"
        >
          <path
            d="M6 9L11.2929 14.2929C11.6262 14.6262 11.7929 14.7929 12 14.7929C12.2071 14.7929 12.3738 14.6262 12.7071 14.2929L18 9"
            stroke="currentColor"
            stroke-width="1.5"
            stroke-linecap="round"
            stroke-linejoin="round"
          />
        </svg>
      </button>

      <!-- Dropdown Categories -->
      <div
        x-show="activeDropdown === 'category'"
        x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        class="absolute left-0 z-50 mt-2 w-72 origin-top-left rounded-xl border border-gray-300 bg-white p-4 shadow-lg"
        x-cloak
        style="display: none"
      >
        <div class="relative mb-3">
          <input
            type="text"
            placeholder="Search"
            x-model="searchCategory"
            class="border-gray-tertiary/32 focus:ring-primary-main h-9 w-full rounded-lg border px-3 py-2 pl-9 text-sm focus:ring-1 focus:outline-0"
          />
          <span
            class="pointer-events-none absolute top-1/2 left-3 -translate-y-1/2"
          >
            <svg
              xmlns="http://www.w3.org/2000/svg"
              width="18"
              height="18"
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
        <ul class="max-h-48 space-y-3 overflow-y-auto pr-1">
          <li
            x-show="!searchCategory || 'thermometers'.includes(searchCategory.toLowerCase())"
          >
            <label
              class="flex cursor-pointer items-center justify-between gap-2"
            >
              <div class="flex items-center gap-2">
                <div class="relative flex size-5 items-center justify-center">
                  <input
                    type="checkbox"
                    value="Thermometers"
                    x-model="selectedCategories"
                    class="sr-only"
                  />
                  <span
                    class="flex size-5 items-center justify-center rounded transition-all duration-200"
                    :class="selectedCategories.includes('Thermometers') ? 'border-2 border-primary-main bg-primary-main' : 'border-2 border-action-active bg-white'"
                  >
                    <svg
                      x-show="selectedCategories.includes('Thermometers')"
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
                <span class="text-gray-primary text-sm">Thermometers</span>
              </div>
              <span class="text-gray-secondary text-sm">(29)</span>
            </label>
          </li>
          <li
            x-show="!searchCategory || 'oximeters'.includes(searchCategory.toLowerCase())"
          >
            <label
              class="flex cursor-pointer items-center justify-between gap-2"
            >
              <div class="flex items-center gap-2">
                <div class="relative flex size-5 items-center justify-center">
                  <input
                    type="checkbox"
                    value="Oximeters"
                    x-model="selectedCategories"
                    class="sr-only"
                  />
                  <span
                    class="flex size-5 items-center justify-center rounded transition-all duration-200"
                    :class="selectedCategories.includes('Oximeters') ? 'border-2 border-primary-main bg-primary-main' : 'border-2 border-action-active bg-white'"
                  >
                    <svg
                      x-show="selectedCategories.includes('Oximeters')"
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
                <span class="text-gray-primary text-sm">Oximeters</span>
              </div>
              <span class="text-gray-secondary text-sm">(5)</span>
            </label>
          </li>
          <li
            x-show="!searchCategory || 'bp monitors'.includes(searchCategory.toLowerCase()) || 'monitors'.includes(searchCategory.toLowerCase())"
          >
            <label
              class="flex cursor-pointer items-center justify-between gap-2"
            >
              <div class="flex items-center gap-2">
                <div class="relative flex size-5 items-center justify-center">
                  <input
                    type="checkbox"
                    value="BP Monitors"
                    x-model="selectedCategories"
                    class="sr-only"
                  />
                  <span
                    class="flex size-5 items-center justify-center rounded transition-all duration-200"
                    :class="selectedCategories.includes('BP Monitors') ? 'border-2 border-primary-main bg-primary-main' : 'border-2 border-action-active bg-white'"
                  >
                    <svg
                      x-show="selectedCategories.includes('BP Monitors')"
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
                <span class="text-gray-primary text-sm">BP Monitors</span>
              </div>
              <span class="text-gray-secondary text-sm">(1)</span>
            </label>
          </li>
          <li
            x-show="!searchCategory || 'personal care'.includes(searchCategory.toLowerCase()) || 'care'.includes(searchCategory.toLowerCase())"
          >
            <label
              class="flex cursor-pointer items-center justify-between gap-2"
            >
              <div class="flex items-center gap-2">
                <div class="relative flex size-5 items-center justify-center">
                  <input
                    type="checkbox"
                    value="Personal Care"
                    x-model="selectedCategories"
                    class="sr-only"
                  />
                  <span
                    class="flex size-5 items-center justify-center rounded transition-all duration-200"
                    :class="selectedCategories.includes('Personal Care') ? 'border-2 border-primary-main bg-primary-main' : 'border-2 border-action-active bg-white'"
                  >
                    <svg
                      x-show="selectedCategories.includes('Personal Care')"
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
                <span class="text-gray-primary text-sm">Personal Care</span>
              </div>
              <span class="text-gray-secondary text-sm">(1)</span>
            </label>
          </li>
        </ul>
        <div
          class="mt-4 flex items-center justify-between border-t border-gray-100 pt-3"
        >
          <button
            type="button"
            @click="selectedCategories = []; searchCategory = ''"
            class="text-gray-secondary hover:text-gray-primary text-sm font-medium focus:outline-none"
          >
            Reset
          </button>
          <button
            type="button"
            @click="activeDropdown = null"
            class="bg-primary-main hover:bg-primary-main-dark rounded-lg px-4 py-2 text-sm font-semibold text-white transition-all focus:outline-none"
          >
            Apply
          </button>
        </div>
      </div>
    </div>

    <!-- Price Range Filter -->
    <div class="relative">
      <button
        type="button"
        @click="activeDropdown = activeDropdown === 'price' ? null : 'price'"
        class="flex items-center justify-center gap-2 rounded-lg border py-2 pr-2.5 pl-3.5 text-base leading-6 transition-all duration-200 focus:outline-none"
        :class="(minPrice > 0 || maxPrice < 100)
        ? 'border-primary-main bg-primary-main/5 text-primary-main font-semibold'
        : 'border-gray-tertiary/32 text-gray-secondary bg-white hover:border-primary-main'"
      >
        <svg
          xmlns="http://www.w3.org/2000/svg"
          width="24"
          height="24"
          viewBox="0 0 24 24"
          fill="none"
        >
          <path
            d="M14.5 12C14.5 13.3807 13.3807 14.5 12 14.5C10.6193 14.5 9.5 13.3807 9.5 12C9.5 10.6193 10.6193 9.5 12 9.5C13.3807 9.5 14.5 10.6193 14.5 12Z"
            stroke="currentColor"
            stroke-width="1.5"
          />
          <path
            d="M19 11.141C18.6749 11.094 18.341 11.0581 18 11.0342M6 12.9648C5.65897 12.941 5.32511 12.9051 5 12.858"
            stroke="currentColor"
            stroke-width="1.5"
            stroke-linecap="round"
            stroke-linejoin="round"
          />
          <path
            d="M12 19.5C10.6675 20.1224 8.91707 20.5 7 20.5C5.93408 20.5 4.91969 20.3833 4 20.1726C2.49957 19.8289 2 18.9264 2 17.386V6.61397C2 5.62914 3.04003 4.95273 4 5.1726C4.91969 5.38325 5.93408 5.5 7 5.5C8.91707 5.5 10.6675 5.12236 12 4.5C13.3325 3.87764 15.0829 3.5 17 3.5C18.0659 3.5 19.0803 3.61675 20 3.8274C21.5817 4.18968 22 5.12036 22 6.61397V17.386C22 18.3709 20.96 19.0473 20 18.8274C19.0803 18.6167 18.0659 18.5 17 18.5C15.0829 18.5 13.3325 18.8776 12 19.5Z"
            stroke="currentColor"
            stroke-width="1.5"
          />
        </svg>
        <span>Price Range</span>
        <span
          x-show="minPrice > 0 || maxPrice < 100"
          class="text-primary-main text-xs font-semibold"
          >($<span x-text="minPrice"></span> - $<span x-text="maxPrice"></span
          >)</span
        >
        <svg
          class="transition-transform duration-200"
          :class="activeDropdown === 'price' ? 'rotate-180 text-primary-main' : ''"
          xmlns="http://www.w3.org/2000/svg"
          width="24"
          height="24"
          viewBox="0 0 24 24"
          fill="none"
        >
          <path
            d="M6 9L11.2929 14.2929C11.6262 14.6262 11.7929 14.7929 12 14.7929C12.2071 14.7929 12.3738 14.6262 12.7071 14.2929L18 9"
            stroke="currentColor"
            stroke-width="1.5"
            stroke-linecap="round"
            stroke-linejoin="round"
          />
        </svg>
      </button>

      <!-- Dropdown Price Range -->
      <div
        x-show="activeDropdown === 'price'"
        x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        class="absolute left-0 z-50 mt-2 w-80 origin-top-left rounded-xl border border-gray-300 bg-white p-5 shadow-lg"
        x-cloak
        style="display: none"
      >
        <div class="relative mb-5 pt-3">
          <div class="relative h-1 w-full rounded-full bg-gray-200">
            <!-- Active bar between thumbs -->
            <div
              class="bg-primary-main absolute h-1 rounded-full"
              :style="'left: ' + (minPrice) + '%; right: ' + (100 - maxPrice) + '%'"
            ></div>

            <!-- Slider inputs -->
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
        <div class="flex items-center justify-between gap-4">
          <div class="relative flex-1">
            <span
              class="text-gray-primary absolute top-1/2 left-3 -translate-y-1/2 text-sm"
              >$</span
            >
            <input
              type="number"
              x-model.number="minPrice"
              class="text-gray-primary focus:ring-primary-main focus:border-primary-main border-gray-tertiary/32 h-9 w-full rounded-lg border py-1.5 pr-2 pl-7 text-sm focus:ring-1 focus:outline-none"
            />
          </div>
          <span class="text-gray-secondary text-sm font-medium">To</span>
          <div class="relative flex-1">
            <span
              class="text-gray-primary absolute top-1/2 left-3 -translate-y-1/2 text-sm"
              >$</span
            >
            <input
              type="number"
              x-model.number="maxPrice"
              class="text-gray-primary focus:ring-primary-main focus:border-primary-main border-gray-tertiary/32 h-9 w-full rounded-lg border py-1.5 pr-2 pl-7 text-sm focus:ring-1 focus:outline-none"
            />
          </div>
        </div>
        <div
          class="mt-4 flex items-center justify-between border-t border-gray-100 pt-3"
        >
          <button
            type="button"
            @click="minPrice = 0; maxPrice = 100"
            class="text-gray-secondary hover:text-gray-primary text-sm font-medium focus:outline-none"
          >
            Reset
          </button>
          <button
            type="button"
            @click="activeDropdown = null"
            class="bg-primary-main hover:bg-primary-main-dark rounded-lg px-4 py-2 text-sm font-semibold text-white transition-all focus:outline-none"
          >
            Apply
          </button>
        </div>
      </div>
    </div>

    <!-- Rating Filter -->
    <div class="relative">
      <button
        type="button"
        @click="activeDropdown = activeDropdown === 'rating' ? null : 'rating'"
        class="flex items-center justify-center gap-2 rounded-lg border py-2 pr-2.5 pl-3.5 text-base leading-6 transition-all duration-200 focus:outline-none"
        :class="selectedRatings.length > 0
        ? 'border-primary-main bg-primary-main/5 text-primary-main font-semibold'
        : 'border-gray-tertiary/32 text-gray-secondary bg-white hover:border-primary-main'"
      >
        <svg
          xmlns="http://www.w3.org/2000/svg"
          width="24"
          height="24"
          viewBox="0 0 24 24"
          fill="none"
        >
          <path
            d="M13.7276 3.44418L15.4874 6.99288C15.7274 7.48687 16.3673 7.9607 16.9073 8.05143L20.0969 8.58575C22.1367 8.92853 22.6167 10.4206 21.1468 11.8925L18.6671 14.3927C18.2471 14.8161 18.0172 15.6327 18.1471 16.2175L18.8571 19.3125C19.417 21.7623 18.1271 22.71 15.9774 21.4296L12.9877 19.6452C12.4478 19.3226 11.5579 19.3226 11.0079 19.6452L8.01827 21.4296C5.8785 22.71 4.57865 21.7522 5.13859 19.3125L5.84851 16.2175C5.97849 15.6327 5.74852 14.8161 5.32856 14.3927L2.84884 11.8925C1.389 10.4206 1.85895 8.92853 3.89872 8.58575L7.08837 8.05143C7.61831 7.9607 8.25824 7.48687 8.49821 6.99288L10.258 3.44418C11.2179 1.51861 12.7777 1.51861 13.7276 3.44418Z"
            stroke="currentColor"
            stroke-width="1.5"
            stroke-linecap="round"
            stroke-linejoin="round"
          />
        </svg>
        <span>Rating</span>
        <span
          x-show="selectedRatings.length > 0"
          class="bg-primary-main flex size-5 items-center justify-center rounded-full text-xs font-bold text-white"
          x-text="selectedRatings.length"
        ></span>
        <svg
          class="transition-transform duration-200"
          :class="activeDropdown === 'rating' ? 'rotate-180 text-primary-main' : ''"
          xmlns="http://www.w3.org/2000/svg"
          width="24"
          height="24"
          viewBox="0 0 24 24"
          fill="none"
        >
          <path
            d="M6 9L11.2929 14.2929C11.6262 14.6262 11.7929 14.7929 12 14.7929C12.2071 14.7929 12.3738 14.6262 12.7071 14.2929L18 9"
            stroke="currentColor"
            stroke-width="1.5"
            stroke-linecap="round"
            stroke-linejoin="round"
          />
        </svg>
      </button>

      <!-- Dropdown Rating -->
      <div
        x-show="activeDropdown === 'rating'"
        x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        class="absolute left-0 z-50 mt-2 w-64 origin-top-left rounded-xl border border-gray-300 bg-white p-4 shadow-lg"
        x-cloak
        style="display: none"
      >
        <div class="flex flex-wrap gap-2.5">
          <template x-for="rating in [5, 4, 3, 2, 1]" :key="rating">
            <button
              type="button"
              @click="selectedRatings.includes(rating) ? selectedRatings = selectedRatings.filter(r => r !== rating) : selectedRatings.push(rating)"
              class="flex h-9 min-w-[52px] shrink-0 items-center justify-center gap-1 rounded-lg border px-2.5 py-2 text-sm font-medium transition-all duration-200 focus:outline-none"
              :class="selectedRatings.includes(rating)
              ? 'border-primary-main bg-primary-main text-white font-bold'
              : 'border-gray-tertiary/32 text-gray-primary bg-white hover:border-primary-main'"
            >
              <span x-text="rating"></span>
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="16"
                height="16"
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
        <div
          class="mt-4 flex items-center justify-between border-t border-gray-100 pt-3"
        >
          <button
            type="button"
            @click="selectedRatings = []"
            class="text-gray-secondary hover:text-gray-primary text-sm font-medium focus:outline-none"
          >
            Reset
          </button>
          <button
            type="button"
            @click="activeDropdown = null"
            class="bg-primary-main hover:bg-primary-main-dark rounded-lg px-4 py-2 text-sm font-semibold text-white transition-all focus:outline-none"
          >
            Apply
          </button>
        </div>
      </div>
    </div>

    <!-- Colors Filter -->
    <div class="relative">
      <button
        type="button"
        @click="activeDropdown = activeDropdown === 'colors' ? null : 'colors'"
        class="flex items-center justify-center gap-2 rounded-lg border py-2 pr-2.5 pl-3.5 text-base leading-6 transition-all duration-200 focus:outline-none"
        :class="selectedColors.length > 0
        ? 'border-primary-main bg-primary-main/5 text-primary-main font-semibold'
        : 'border-gray-tertiary/32 text-gray-secondary bg-white hover:border-primary-main'"
      >
        <svg
          xmlns="http://www.w3.org/2000/svg"
          width="24"
          height="24"
          viewBox="0 0 24 24"
          fill="none"
        >
          <path
            d="M11 9H19.9948C20.4907 9 20.7387 9 20.8843 9.16028C21.0299 9.32055 21.0108 9.57261 20.9728 10.0767L20.3518 18.3068C20.2196 20.0588 20.1535 20.9349 19.5893 21.4674C19.0252 22 18.1633 22 16.4396 22H11.9354C10.2116 22 9.34972 22 8.78559 21.4674C7.94616 20.675 8.08069 19.0693 8 18"
            stroke="currentColor"
            stroke-width="1.5"
            stroke-linecap="round"
            stroke-linejoin="round"
          />
          <path
            d="M11 8.90909V14.3636C11 16.0778 11 16.9349 10.4142 17.4675C9.82843 18 8.88562 18 7 18C5.11438 18 4.17157 18 3.58579 17.4675C3 16.9349 3 16.0778 3 14.3636V13.4545C3 10.8832 3 9.5976 3.87868 8.7988C4.75736 8 6.17157 8 9 8H10C10.4714 8 10.7071 8 10.8536 8.13313C11 8.26627 11 8.48054 11 8.90909Z"
            stroke="currentColor"
            stroke-width="1.5"
            stroke-linecap="round"
            stroke-linejoin="round"
          />
          <path
            d="M19 9C19 5.13401 16.75 2 13.9746 2C11.4428 2 9.34836 4.60771 9 8"
            stroke="currentColor"
            stroke-width="1.5"
            stroke-linecap="round"
            stroke-linejoin="round"
          />
          <path
            d="M3 14H11"
            stroke="currentColor"
            stroke-width="1.5"
            stroke-linecap="round"
            stroke-linejoin="round"
          />
          <path
            d="M11 13H20"
            stroke="currentColor"
            stroke-width="1.5"
            stroke-linecap="round"
            stroke-linejoin="round"
          />
        </svg>
        <span>Colors</span>
        <span
          x-show="selectedColors.length > 0"
          class="bg-primary-main flex size-5 items-center justify-center rounded-full text-xs font-bold text-white"
          x-text="selectedColors.length"
        ></span>
        <svg
          class="transition-transform duration-200"
          :class="activeDropdown === 'colors' ? 'rotate-180 text-primary-main' : ''"
          xmlns="http://www.w3.org/2000/svg"
          width="24"
          height="24"
          viewBox="0 0 24 24"
          fill="none"
        >
          <path
            d="M6 9L11.2929 14.2929C11.6262 14.6262 11.7929 14.7929 12 14.7929C12.2071 14.7929 12.3738 14.6262 12.7071 14.2929L18 9"
            stroke="currentColor"
            stroke-width="1.5"
            stroke-linecap="round"
            stroke-linejoin="round"
          />
        </svg>
      </button>

      <!-- Dropdown Colors -->
      <div
        x-show="activeDropdown === 'colors'"
        x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        class="absolute left-0 z-50 mt-2 w-64 origin-top-left rounded-xl border border-gray-300 bg-white p-4 shadow-lg"
        x-cloak
        style="display: none"
      >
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
        <div
          class="mt-4 flex items-center justify-between border-t border-gray-100 pt-3"
        >
          <button
            type="button"
            @click="selectedColors = []"
            class="text-gray-secondary hover:text-gray-primary text-sm font-medium focus:outline-none"
          >
            Reset
          </button>
          <button
            type="button"
            @click="activeDropdown = null"
            class="bg-primary-main hover:bg-primary-main-dark rounded-lg px-4 py-2 text-sm font-semibold text-white transition-all focus:outline-none"
          >
            Apply
          </button>
        </div>
      </div>
    </div>

    <!-- Size Filter -->
    <div class="relative">
      <button
        type="button"
        @click="activeDropdown = activeDropdown === 'size' ? null : 'size'"
        class="flex items-center justify-center gap-2 rounded-lg border py-2 pr-2.5 pl-3.5 text-base leading-6 transition-all duration-200 focus:outline-none"
        :class="selectedSizes.length > 0
        ? 'border-primary-main bg-primary-main/5 text-primary-main font-semibold'
        : 'border-gray-tertiary/32 text-gray-secondary bg-white hover:border-primary-main'"
      >
        <svg
          xmlns="http://www.w3.org/2000/svg"
          width="24"
          height="24"
          viewBox="0 0 24 24"
          fill="none"
        >
          <path
            d="M5 9.97873C5 11.095 6.79086 12 9 12V9.97873C9 8.98454 9 8.48745 8.60252 8.18419C8.20504 7.88092 7.811 7.99435 7.02292 8.22121C5.81469 8.56902 5 9.2258 5 9.97873Z"
            stroke="currentColor"
            stroke-width="1.5"
            stroke-linejoin="round"
          />
          <path
            d="M16 8.5C16 10.433 12.866 12 9 12C5.13401 12 2 10.433 2 8.5C2 6.567 5.13401 5 9 5C12.866 5 16 6.567 16 8.5Z"
            stroke="currentColor"
            stroke-width="1.5"
          />
          <path
            d="M2 9L2 15.6667C2 17.5076 5.13401 19 9 19L20 19C20.9428 19 21.4142 19 21.7071 18.7071C22 18.4142 22 17.9428 22 17L22 14C22 13.0572 22 12.5858 21.7071 12.2929C21.4142 12 20.9428 12 20 12L9 12"
            stroke="currentColor"
            stroke-width="1.5"
          />
          <path
            d="M18 19V17M14 19V17M10 19V17M6 18.5L6 16.5"
            stroke="currentColor"
            stroke-width="1.5"
            stroke-linecap="round"
            stroke-linejoin="round"
          />
        </svg>
        <span>Size</span>
        <span
          x-show="selectedSizes.length > 0"
          class="bg-primary-main flex size-5 items-center justify-center rounded-full text-xs font-bold text-white"
          x-text="selectedSizes.length"
        ></span>
        <svg
          class="transition-transform duration-200"
          :class="activeDropdown === 'size' ? 'rotate-180 text-primary-main' : ''"
          xmlns="http://www.w3.org/2000/svg"
          width="24"
          height="24"
          viewBox="0 0 24 24"
          fill="none"
        >
          <path
            d="M6 9L11.2929 14.2929C11.6262 14.6262 11.7929 14.7929 12 14.7929C12.2071 14.7929 12.3738 14.6262 12.7071 14.2929L18 9"
            stroke="currentColor"
            stroke-width="1.5"
            stroke-linecap="round"
            stroke-linejoin="round"
          />
        </svg>
      </button>

      <!-- Dropdown Size -->
      <div
        x-show="activeDropdown === 'size'"
        x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        class="absolute left-0 z-50 mt-2 w-64 origin-top-left rounded-xl border border-gray-300 bg-white p-4 shadow-lg"
        x-cloak
        style="display: none"
      >
        <div class="flex flex-wrap gap-2.5">
          <template x-for="size in ['S', 'M', 'L', 'XL', 'XXL']" :key="size">
            <button
              type="button"
              @click="selectedSizes.includes(size) ? selectedSizes = selectedSizes.filter(s => s !== size) : selectedSizes.push(size)"
              class="h-10 min-w-[50px] rounded-lg border px-3 py-1.5 text-sm font-medium transition-all duration-200 focus:outline-none"
              :class="selectedSizes.includes(size)
              ? 'border-primary-main bg-primary-main text-white font-bold'
              : 'border-gray-300 text-gray-primary bg-white hover:border-primary-main'"
              x-text="size"
            ></button>
          </template>
        </div>
        <div
          class="mt-4 flex items-center justify-between border-t border-gray-100 pt-3"
        >
          <button
            type="button"
            @click="selectedSizes = []"
            class="text-gray-secondary hover:text-gray-primary text-sm font-medium focus:outline-none"
          >
            Reset
          </button>
          <button
            type="button"
            @click="activeDropdown = null"
            class="bg-primary-main hover:bg-primary-main-dark rounded-lg px-4 py-2 text-sm font-semibold text-white transition-all focus:outline-none"
          >
            Apply
          </button>
        </div>
      </div>
    </div>

    <!-- Brand Filter -->
    <div class="relative">
      <button
        type="button"
        @click="activeDropdown = activeDropdown === 'brand' ? null : 'brand'"
        class="flex items-center justify-center gap-2 rounded-lg border py-2 pr-2.5 pl-3.5 text-base leading-6 transition-all duration-200 focus:outline-none"
        :class="selectedBrands.length > 0
        ? 'border-primary-main bg-primary-main/5 text-primary-main font-semibold'
        : 'border-gray-tertiary/32 text-gray-secondary bg-white hover:border-primary-main'"
      >
        <svg
          xmlns="http://www.w3.org/2000/svg"
          width="24"
          height="24"
          viewBox="0 0 24 24"
          fill="none"
        >
          <path
            d="M5.19922 14.4004L5.19922 4L18.7992 4V14.4004C18.7992 16.2637 18.4088 16.8722 16.5983 17.8308L13.8651 19.278C12.9561 19.7593 12.5015 20 11.9992 20C11.497 20 11.0424 19.7593 10.1333 19.278L7.40017 17.8308C5.58962 16.8722 5.19922 16.2637 5.19922 14.4004Z"
            stroke="currentColor"
            stroke-width="1.5"
            stroke-linecap="round"
            stroke-linejoin="round"
          />
          <path
            d="M20 4L4 4"
            stroke="currentColor"
            stroke-width="1.5"
            stroke-linecap="round"
            stroke-linejoin="round"
          />
          <path
            d="M14.4016 12.8008H9.60156M14.4016 8.80078L9.60156 8.80078"
            stroke="currentColor"
            stroke-width="1.5"
            stroke-linecap="round"
            stroke-linejoin="round"
          />
        </svg>
        <span>Brand</span>
        <span
          x-show="selectedBrands.length > 0"
          class="bg-primary-main flex size-5 items-center justify-center rounded-full text-xs font-bold text-white"
          x-text="selectedBrands.length"
        ></span>
        <svg
          class="transition-transform duration-200"
          :class="activeDropdown === 'brand' ? 'rotate-180 text-primary-main' : ''"
          xmlns="http://www.w3.org/2000/svg"
          width="24"
          height="24"
          viewBox="0 0 24 24"
          fill="none"
        >
          <path
            d="M6 9L11.2929 14.2929C11.6262 14.6262 11.7929 14.7929 12 14.7929C12.2071 14.7929 12.3738 14.6262 12.7071 14.2929L18 9"
            stroke="currentColor"
            stroke-width="1.5"
            stroke-linecap="round"
            stroke-linejoin="round"
          />
        </svg>
      </button>

      <!-- Dropdown Brand -->
      <div
        x-show="activeDropdown === 'brand'"
        x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        class="absolute left-0 z-50 mt-2 w-72 origin-top-left rounded-xl border border-gray-300 bg-white p-4 shadow-lg"
        x-cloak
        style="display: none"
      >
        <div class="relative mb-3">
          <input
            type="text"
            placeholder="Search"
            x-model="searchBrand"
            class="border-gray-tertiary/32 focus:ring-primary-main h-9 w-full rounded-lg border px-3 py-2 pl-9 text-sm focus:ring-1 focus:outline-0"
          />
          <span
            class="pointer-events-none absolute top-1/2 left-3 -translate-y-1/2"
          >
            <svg
              xmlns="http://www.w3.org/2000/svg"
              width="18"
              height="18"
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
        <ul class="max-h-48 space-y-3 overflow-y-auto pr-1">
          <li
            x-show="!searchBrand || 'mediguard'.includes(searchBrand.toLowerCase())"
          >
            <label
              class="flex cursor-pointer items-center justify-between gap-2"
            >
              <div class="flex items-center gap-2">
                <div class="relative flex size-5 items-center justify-center">
                  <input
                    type="checkbox"
                    value="Mediguard"
                    x-model="selectedBrands"
                    class="sr-only"
                  />
                  <span
                    class="flex size-5 items-center justify-center rounded transition-all duration-200"
                    :class="selectedBrands.includes('Mediguard') ? 'border-2 border-primary-main bg-primary-main' : 'border-2 border-action-active bg-white'"
                  >
                    <svg
                      x-show="selectedBrands.includes('Mediguard')"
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
                <span class="text-gray-primary text-sm">Mediguard</span>
              </div>
              <span class="text-gray-secondary text-sm">(8)</span>
            </label>
          </li>
          <li
            x-show="!searchBrand || 'healthplus'.includes(searchBrand.toLowerCase())"
          >
            <label
              class="flex cursor-pointer items-center justify-between gap-2"
            >
              <div class="flex items-center gap-2">
                <div class="relative flex size-5 items-center justify-center">
                  <input
                    type="checkbox"
                    value="HealthPlus"
                    x-model="selectedBrands"
                    class="sr-only"
                  />
                  <span
                    class="flex size-5 items-center justify-center rounded transition-all duration-200"
                    :class="selectedBrands.includes('HealthPlus') ? 'border-2 border-primary-main bg-primary-main' : 'border-2 border-action-active bg-white'"
                  >
                    <svg
                      x-show="selectedBrands.includes('HealthPlus')"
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
                <span class="text-gray-primary text-sm">HealthPlus</span>
              </div>
              <span class="text-gray-secondary text-sm">(7)</span>
            </label>
          </li>
          <li
            x-show="!searchBrand || 'biocare'.includes(searchBrand.toLowerCase())"
          >
            <label
              class="flex cursor-pointer items-center justify-between gap-2"
            >
              <div class="flex items-center gap-2">
                <div class="relative flex size-5 items-center justify-center">
                  <input
                    type="checkbox"
                    value="BioCare"
                    x-model="selectedBrands"
                    class="sr-only"
                  />
                  <span
                    class="flex size-5 items-center justify-center rounded transition-all duration-200"
                    :class="selectedBrands.includes('BioCare') ? 'border-2 border-primary-main bg-primary-main' : 'border-2 border-action-active bg-white'"
                  >
                    <svg
                      x-show="selectedBrands.includes('BioCare')"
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
                <span class="text-gray-primary text-sm">BioCare</span>
              </div>
              <span class="text-gray-secondary text-sm">(3)</span>
            </label>
          </li>
          <li
            x-show="!searchBrand || 'smartaid'.includes(searchBrand.toLowerCase())"
          >
            <label
              class="flex cursor-pointer items-center justify-between gap-2"
            >
              <div class="flex items-center gap-2">
                <div class="relative flex size-5 items-center justify-center">
                  <input
                    type="checkbox"
                    value="SmartAid"
                    x-model="selectedBrands"
                    class="sr-only"
                  />
                  <span
                    class="flex size-5 items-center justify-center rounded transition-all duration-200"
                    :class="selectedBrands.includes('SmartAid') ? 'border-2 border-primary-main bg-primary-main' : 'border-2 border-action-active bg-white'"
                  >
                    <svg
                      x-show="selectedBrands.includes('SmartAid')"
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
                <span class="text-gray-primary text-sm">SmartAid</span>
              </div>
              <span class="text-gray-secondary text-sm">(1)</span>
            </label>
          </li>
        </ul>
        <div
          class="mt-4 flex items-center justify-between border-t border-gray-100 pt-3"
        >
          <button
            type="button"
            @click="selectedBrands = []; searchBrand = ''"
            class="text-gray-secondary hover:text-gray-primary text-sm font-medium focus:outline-none"
          >
            Reset
          </button>
          <button
            type="button"
            @click="activeDropdown = null"
            class="bg-primary-main hover:bg-primary-main-dark rounded-lg px-4 py-2 text-sm font-semibold text-white transition-all focus:outline-none"
          >
            Apply
          </button>
        </div>
      </div>
    </div>

    <!-- Discount Filter -->
    <div class="relative">
      <button
        type="button"
        @click="activeDropdown = activeDropdown === 'discount' ? null : 'discount'"
        class="flex items-center justify-center gap-2 rounded-lg border py-2 pr-2.5 pl-3.5 text-base leading-6 transition-all duration-200 focus:outline-none"
        :class="selectedDiscounts.length > 0
        ? 'border-primary-main bg-primary-main/5 text-primary-main font-semibold'
        : 'border-gray-tertiary/32 text-gray-secondary bg-white hover:border-primary-main'"
      >
        <svg
          xmlns="http://www.w3.org/2000/svg"
          width="24"
          height="24"
          viewBox="0 0 24 24"
          fill="none"
        >
          <path
            d="M9.59517 4C7.35767 4.05116 6.05077 4.26489 5.15783 5.15783C4.26489 6.05077 4.05116 7.35767 4 9.59517M14.4048 4C16.6423 4.05116 17.9492 4.26489 18.8422 5.15783C19.7351 6.05077 19.9488 7.35767 20 9.59517M14.4048 20C16.6423 19.9488 17.9492 19.7351 18.8422 18.8422C19.7351 17.9492 19.9488 16.6423 20 14.4048M9.59517 20C7.35767 19.9488 6.05077 19.7351 5.15783 18.8422C4.26489 17.9492 4.05116 16.6423 4 14.4048"
            stroke="currentColor"
            stroke-width="1.5"
            stroke-linecap="round"
            stroke-linejoin="round"
          />
          <path
            d="M8.63265 8.63086H8.64021"
            stroke="currentColor"
            stroke-width="2"
            stroke-linecap="round"
            stroke-linejoin="round"
          />
          <path
            d="M15.367 15.3691H15.3746"
            stroke="currentColor"
            stroke-width="2"
            stroke-linecap="round"
            stroke-linejoin="round"
          />
          <path
            d="M8.63281 15.3677L15.3697 8.63086"
            stroke="currentColor"
            stroke-width="1.5"
            stroke-linecap="round"
          />
        </svg>
        <span>Discount</span>
        <span
          x-show="selectedDiscounts.length > 0"
          class="bg-primary-main flex size-5 items-center justify-center rounded-full text-xs font-bold text-white"
          x-text="selectedDiscounts.length"
        ></span>
        <svg
          class="transition-transform duration-200"
          :class="activeDropdown === 'discount' ? 'rotate-180 text-primary-main' : ''"
          xmlns="http://www.w3.org/2000/svg"
          width="24"
          height="24"
          viewBox="0 0 24 24"
          fill="none"
        >
          <path
            d="M6 9L11.2929 14.2929C11.6262 14.6262 11.7929 14.7929 12 14.7929C12.2071 14.7929 12.3738 14.6262 12.7071 14.2929L18 9"
            stroke="currentColor"
            stroke-width="1.5"
            stroke-linecap="round"
            stroke-linejoin="round"
          />
        </svg>
      </button>

      <!-- Dropdown Discount -->
      <div
        x-show="activeDropdown === 'discount'"
        x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        class="absolute right-0 z-50 mt-2 w-72 origin-top-right rounded-xl border border-gray-300 bg-white p-4 shadow-lg"
        x-cloak
        style="display: none"
      >
        <ul class="space-y-3">
          <li>
            <label
              class="flex cursor-pointer items-center justify-between gap-2"
            >
              <div class="flex items-center gap-2">
                <div class="relative flex size-5 items-center justify-center">
                  <input
                    type="checkbox"
                    value="upto 5%"
                    x-model="selectedDiscounts"
                    class="sr-only"
                  />
                  <span
                    class="flex size-5 items-center justify-center rounded transition-all duration-200"
                    :class="selectedDiscounts.includes('upto 5%') ? 'border-2 border-primary-main bg-primary-main' : 'border-2 border-action-active bg-white'"
                  >
                    <svg
                      x-show="selectedDiscounts.includes('upto 5%')"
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
                <span class="text-gray-primary text-sm">upto 5%</span>
              </div>
              <span class="text-gray-secondary text-sm">(10)</span>
            </label>
          </li>
          <li>
            <label
              class="flex cursor-pointer items-center justify-between gap-2"
            >
              <div class="flex items-center gap-2">
                <div class="relative flex size-5 items-center justify-center">
                  <input
                    type="checkbox"
                    value="5% - 10%"
                    x-model="selectedDiscounts"
                    class="sr-only"
                  />
                  <span
                    class="flex size-5 items-center justify-center rounded transition-all duration-200"
                    :class="selectedDiscounts.includes('5% - 10%') ? 'border-2 border-primary-main bg-primary-main' : 'border-2 border-action-active bg-white'"
                  >
                    <svg
                      x-show="selectedDiscounts.includes('5% - 10%')"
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
                <span class="text-gray-primary text-sm">5% - 10%</span>
              </div>
              <span class="text-gray-secondary text-sm">(8)</span>
            </label>
          </li>
          <li>
            <label
              class="flex cursor-pointer items-center justify-between gap-2"
            >
              <div class="flex items-center gap-2">
                <div class="relative flex size-5 items-center justify-center">
                  <input
                    type="checkbox"
                    value="10% - 15%"
                    x-model="selectedDiscounts"
                    class="sr-only"
                  />
                  <span
                    class="flex size-5 items-center justify-center rounded transition-all duration-200"
                    :class="selectedDiscounts.includes('10% - 15%') ? 'border-2 border-primary-main bg-primary-main' : 'border-2 border-action-active bg-white'"
                  >
                    <svg
                      x-show="selectedDiscounts.includes('10% - 15%')"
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
                <span class="text-gray-primary text-sm">10% - 15%</span>
              </div>
              <span class="text-gray-secondary text-sm">(32)</span>
            </label>
          </li>
          <li>
            <label
              class="flex cursor-pointer items-center justify-between gap-2"
            >
              <div class="flex items-center gap-2">
                <div class="relative flex size-5 items-center justify-center">
                  <input
                    type="checkbox"
                    value="15% - 25%"
                    x-model="selectedDiscounts"
                    class="sr-only"
                  />
                  <span
                    class="flex size-5 items-center justify-center rounded transition-all duration-200"
                    :class="selectedDiscounts.includes('15% - 25%') ? 'border-2 border-primary-main bg-primary-main' : 'border-2 border-action-active bg-white'"
                  >
                    <svg
                      x-show="selectedDiscounts.includes('15% - 25%')"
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
                <span class="text-gray-primary text-sm">15% - 25%</span>
              </div>
              <span class="text-gray-secondary text-sm">(12)</span>
            </label>
          </li>
          <li>
            <label
              class="flex cursor-pointer items-center justify-between gap-2"
            >
              <div class="flex items-center gap-2">
                <div class="relative flex size-5 items-center justify-center">
                  <input
                    type="checkbox"
                    value="More than 25%"
                    x-model="selectedDiscounts"
                    class="sr-only"
                  />
                  <span
                    class="flex size-5 items-center justify-center rounded transition-all duration-200"
                    :class="selectedDiscounts.includes('More than 25%') ? 'border-2 border-primary-main bg-primary-main' : 'border-2 border-action-active bg-white'"
                  >
                    <svg
                      x-show="selectedDiscounts.includes('More than 25%')"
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
                <span class="text-gray-primary text-sm">More than 25%</span>
              </div>
              <span class="text-gray-secondary text-sm">(12)</span>
            </label>
          </li>
        </ul>
        <div
          class="mt-4 flex items-center justify-between border-t border-gray-100 pt-3"
        >
          <button
            type="button"
            @click="selectedDiscounts = []"
            class="text-gray-secondary hover:text-gray-primary text-sm font-medium focus:outline-none"
          >
            Reset
          </button>
          <button
            type="button"
            @click="activeDropdown = null"
            class="bg-primary-main hover:bg-primary-main-dark rounded-lg px-4 py-2 text-sm font-semibold text-white transition-all focus:outline-none"
          >
            Apply
          </button>
        </div>
      </div>
    </div>

    <!-- Pack Size Filter -->
    <div class="relative">
      <button
        type="button"
        @click="activeDropdown = activeDropdown === 'packsize' ? null : 'packsize'"
        class="flex items-center justify-center gap-2 rounded-lg border py-2 pr-2.5 pl-3.5 text-base leading-6 transition-all duration-200 focus:outline-none"
        :class="selectedPackSizes.length > 0
        ? 'border-primary-main bg-primary-main/5 text-primary-main font-semibold'
        : 'border-gray-tertiary/32 text-gray-secondary bg-white hover:border-primary-main'"
      >
        <svg
          xmlns="http://www.w3.org/2000/svg"
          width="24"
          height="24"
          viewBox="0 0 24 24"
          fill="none"
        >
          <path
            d="M12.9 20.9988C12.1636 20.9988 11.4602 20.6918 10.0532 20.0776C8.4111 19.3608 7.15399 18.8121 6.28184 18.2988H3M12.9 20.9988C13.6364 20.9988 14.3398 20.6918 15.7468 20.0776C19.2489 18.5489 21 17.7845 21 16.4988L21 7.04883M12.9 20.9988L12.9 11.0988M4.8 7.04883L4.8 9.74883"
            stroke="currentColor"
            stroke-width="1.5"
            stroke-linecap="round"
            stroke-linejoin="round"
          />
          <path
            d="M9.59411 9.92224L6.96503 8.65006C5.5222 7.95189 4.80078 7.60281 4.80078 7.05C4.80078 6.49719 5.5222 6.14811 6.96503 5.44994L9.59411 4.17776C11.2167 3.39258 12.028 3 12.9008 3C13.7735 3 14.5848 3.39258 16.2075 4.17775L18.8365 5.44994C20.2794 6.14811 21.0008 6.49719 21.0008 7.05C21.0008 7.60281 20.2794 7.95189 18.8365 8.65006L16.2075 9.92225C14.5848 10.7074 13.7735 11.1 12.9008 11.1C12.028 11.1 11.2167 10.7074 9.59411 9.92224Z"
            stroke="currentColor"
            stroke-width="1.5"
            stroke-linecap="round"
            stroke-linejoin="round"
          />
          <path
            d="M17.5237 4.8125L8.28125 9.28481"
            stroke="currentColor"
            stroke-width="1.5"
            stroke-linecap="round"
            stroke-linejoin="round"
          />
          <path
            d="M3 12.8984L5.7 12.8984"
            stroke="currentColor"
            stroke-width="1.5"
            stroke-linecap="round"
            stroke-linejoin="round"
          />
          <path
            d="M3 15.5996L5.7 15.5996"
            stroke="currentColor"
            stroke-width="1.5"
            stroke-linecap="round"
            stroke-linejoin="round"
          />
        </svg>
        <span>Pack Size</span>
        <span
          x-show="selectedPackSizes.length > 0"
          class="bg-primary-main flex size-5 items-center justify-center rounded-full text-xs font-bold text-white"
          x-text="selectedPackSizes.length"
        ></span>
        <svg
          class="transition-transform duration-200"
          :class="activeDropdown === 'packsize' ? 'rotate-180 text-primary-main' : ''"
          xmlns="http://www.w3.org/2000/svg"
          width="24"
          height="24"
          viewBox="0 0 24 24"
          fill="none"
        >
          <path
            d="M6 9L11.2929 14.2929C11.6262 14.6262 11.7929 14.7929 12 14.7929C12.2071 14.7929 12.3738 14.6262 12.7071 14.2929L18 9"
            stroke="currentColor"
            stroke-width="1.5"
            stroke-linecap="round"
            stroke-linejoin="round"
          />
        </svg>
      </button>

      <!-- Dropdown Pack Size -->
      <div
        x-show="activeDropdown === 'packsize'"
        x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        class="absolute right-0 z-50 mt-2 w-80 origin-top-right rounded-xl border border-gray-300 bg-white p-4 shadow-lg"
        x-cloak
        style="display: none"
      >
        <ul class="space-y-3">
          <li>
            <label
              class="flex cursor-pointer items-center justify-between gap-2"
            >
              <div class="flex items-center gap-2">
                <div class="relative flex size-5 items-center justify-center">
                  <input
                    type="checkbox"
                    value="400 to 500 g"
                    x-model="selectedPackSizes"
                    class="sr-only"
                  />
                  <span
                    class="flex size-5 items-center justify-center rounded transition-all duration-200"
                    :class="selectedPackSizes.includes('400 to 500 g') ? 'border-2 border-primary-main bg-primary-main' : 'border-2 border-action-active bg-white'"
                  >
                    <svg
                      x-show="selectedPackSizes.includes('400 to 500 g')"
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
                <span class="text-gray-primary text-sm">400 to 500 g</span>
              </div>
              <span class="text-gray-secondary text-sm">(40)</span>
            </label>
          </li>
          <li>
            <label
              class="flex cursor-pointer items-center justify-between gap-2"
            >
              <div class="flex items-center gap-2">
                <div class="relative flex size-5 items-center justify-center">
                  <input
                    type="checkbox"
                    value="500 to 700 g"
                    x-model="selectedPackSizes"
                    class="sr-only"
                  />
                  <span
                    class="flex size-5 items-center justify-center rounded transition-all duration-200"
                    :class="selectedPackSizes.includes('500 to 700 g') ? 'border-2 border-primary-main bg-primary-main' : 'border-2 border-action-active bg-white'"
                  >
                    <svg
                      x-show="selectedPackSizes.includes('500 to 700 g')"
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
                <span class="text-gray-primary text-sm">500 to 700 g</span>
              </div>
              <span class="text-gray-secondary text-sm">(20)</span>
            </label>
          </li>
          <li>
            <label
              class="flex cursor-pointer items-center justify-between gap-2"
            >
              <div class="flex items-center gap-2">
                <div class="relative flex size-5 items-center justify-center">
                  <input
                    type="checkbox"
                    value="700 to 1 kg"
                    x-model="selectedPackSizes"
                    class="sr-only"
                  />
                  <span
                    class="flex size-5 items-center justify-center rounded transition-all duration-200"
                    :class="selectedPackSizes.includes('700 to 1 kg') ? 'border-2 border-primary-main bg-primary-main' : 'border-2 border-action-active bg-white'"
                  >
                    <svg
                      x-show="selectedPackSizes.includes('700 to 1 kg')"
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
                <span class="text-gray-primary text-sm">700 to 1 kg</span>
              </div>
              <span class="text-gray-secondary text-sm">(32)</span>
            </label>
          </li>
          <li>
            <label
              class="flex cursor-pointer items-center justify-between gap-2"
            >
              <div class="flex items-center gap-2">
                <div class="relative flex size-5 items-center justify-center">
                  <input
                    type="checkbox"
                    value="120 - 150 g each vacuum"
                    x-model="selectedPackSizes"
                    class="sr-only"
                  />
                  <span
                    class="flex size-5 items-center justify-center rounded transition-all duration-200"
                    :class="selectedPackSizes.includes('120 - 150 g each vacuum') ? 'border-2 border-primary-main bg-primary-main' : 'border-2 border-action-active bg-white'"
                  >
                    <svg
                      x-show="selectedPackSizes.includes('120 - 150 g each vacuum')"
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
                <span class="text-gray-primary text-sm"
                  >120 - 150 g each vacuum</span
                >
              </div>
              <span class="text-gray-secondary text-sm">(20)</span>
            </label>
          </li>
          <li>
            <label
              class="flex cursor-pointer items-center justify-between gap-2"
            >
              <div class="flex items-center gap-2">
                <div class="relative flex size-5 items-center justify-center">
                  <input
                    type="checkbox"
                    value="1 pc"
                    x-model="selectedPackSizes"
                    class="sr-only"
                  />
                  <span
                    class="flex size-5 items-center justify-center rounded transition-all duration-200"
                    :class="selectedPackSizes.includes('1 pc') ? 'border-2 border-primary-main bg-primary-main' : 'border-2 border-action-active bg-white'"
                  >
                    <svg
                      x-show="selectedPackSizes.includes('1 pc')"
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
                <span class="text-gray-primary text-sm">1 pc</span>
              </div>
              <span class="text-gray-secondary text-sm">(09)</span>
            </label>
          </li>
        </ul>
        <div
          class="mt-4 flex items-center justify-between border-t border-gray-100 pt-3"
        >
          <button
            type="button"
            @click="selectedPackSizes = []"
            class="text-gray-secondary hover:text-gray-primary text-sm font-medium focus:outline-none"
          >
            Reset
          </button>
          <button
            type="button"
            @click="activeDropdown = null"
            class="bg-primary-main hover:bg-primary-main-dark rounded-lg px-4 py-2 text-sm font-semibold text-white transition-all focus:outline-none"
          >
            Apply
          </button>
        </div>
      </div>
    </div>
  </div>
</div>
