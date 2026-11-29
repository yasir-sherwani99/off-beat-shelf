<div class="space-y-4 sm:space-y-6">
  <!-- Header / Back Navigation -->
  <div class="flex flex-col gap-6 sm:flex-row sm:items-center">
    <button
      @click="activeTab = 'address'"
      class="border-gray-tertiary/24 flex size-12 items-center justify-center rounded-lg border"
    >
      <svg
        xmlns="http://www.w3.org/2000/svg"
        width="24"
        height="24"
        viewBox="0 0 24 24"
        fill="none"
      >
        <path
          d="M4 12L20 12"
          stroke="#212529"
          stroke-width="1.5"
          stroke-linecap="round"
          stroke-linejoin="round"
        />
        <path
          d="M8.99996 17C8.99996 17 4.00001 13.3176 4 12C3.99999 10.6824 9 7 9 7"
          stroke="#212529"
          stroke-width="1.5"
          stroke-linecap="round"
          stroke-linejoin="round"
        />
      </svg>
    </button>
    <h3 class="text-gray-primary flex items-center gap-2.5 text-2xl font-bold">
      Edit Address
    </h3>
  </div>

  <div class="rounded-2xl border border-gray-300 bg-white">
    <div class="border-b border-gray-300 px-6 py-4">
      <h3 class="text-gray-primary text-lg font-bold">Shipment Address</h3>
    </div>
    <div class="p-6">
      <form
        @submit.prevent
        x-data="{ shipmentType: 'flat-rate', addressType: 'home' }"
      >
        <div class="space-y-4 sm:space-y-6">
          <!-- Row 3: Country / Region, City, State, ZIP Code -->
          <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 md:grid-cols-4">
            <!-- Country / Region Custom Select -->
            <div
              class="relative w-full"
              x-data="{ open: false, selected: 'Country / Region' }"
            >
              <button
                @click="open = !open"
                @click.away="open = false"
                type="button"
                class="focus:border-primary-main focus:ring-primary-main/10 border-gray-tertiary/32 flex h-12 w-full items-center justify-between rounded-lg border bg-white px-3.5 py-2 text-base font-normal transition-all duration-200 focus:ring-4 focus:outline-none"
                :class="selected !== 'Country / Region' ? 'text-gray-primary' : 'text-gray-secondary'"
              >
                <span x-text="selected"></span>
                <svg
                  class="text-gray-secondary size-5 shrink-0 transition-transform duration-200"
                  :class="open ? 'rotate-180' : ''"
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
              <div
                x-show="open"
                x-transition
                class="border-gray-tertiary/24 shadow-light absolute left-0 z-30 mt-1 w-full rounded-lg border bg-white p-1"
                style="display: none"
              >
                <button
                  @click="selected = 'United States'; open = false"
                  type="button"
                  class="w-full rounded-md px-3.5 py-2.5 text-left text-base transition-colors hover:bg-gray-100"
                  :class="selected === 'United States' ? 'bg-primary-main/5 text-primary-main font-semibold' : 'text-gray-primary font-medium'"
                >
                  United States
                </button>
                <button
                  @click="selected = 'United Kingdom'; open = false"
                  type="button"
                  class="w-full rounded-md px-3.5 py-2.5 text-left text-base transition-colors hover:bg-gray-100"
                  :class="selected === 'United Kingdom' ? 'bg-primary-main/5 text-primary-main font-semibold' : 'text-gray-primary font-medium'"
                >
                  United Kingdom
                </button>
                <button
                  @click="selected = 'Canada'; open = false"
                  type="button"
                  class="w-full rounded-md px-3.5 py-2.5 text-left text-base transition-colors hover:bg-gray-100"
                  :class="selected === 'Canada' ? 'bg-primary-main/5 text-primary-main font-semibold' : 'text-gray-primary font-medium'"
                >
                  Canada
                </button>
                <button
                  @click="selected = 'Australia'; open = false"
                  type="button"
                  class="w-full rounded-md px-3.5 py-2.5 text-left text-base transition-colors hover:bg-gray-100"
                  :class="selected === 'Australia' ? 'bg-primary-main/5 text-primary-main font-semibold' : 'text-gray-primary font-medium'"
                >
                  Australia
                </button>
              </div>
            </div>

            <!-- City Input -->
            <div class="relative w-full">
              <input
                type="text"
                id="city"
                placeholder=" "
                autocomplete="off"
                class="peer focus:border-primary-main focus:ring-primary-main/10 border-gray-tertiary/32 h-12 w-full rounded-lg border px-3.5 text-base focus:ring-4 focus:outline-none"
              />
              <label
                for="city"
                class="peer-focus:text-primary-main peer-not-placeholder-shown:text-primary-main text-gray-secondary absolute top-1/2 left-[14px] -translate-y-1/2 bg-white px-1 text-base transition-all duration-300 peer-not-placeholder-shown:top-0 peer-not-placeholder-shown:left-1/2 peer-not-placeholder-shown:-translate-x-1/2 peer-not-placeholder-shown:-translate-y-1/2 peer-not-placeholder-shown:text-base peer-focus:top-0 peer-focus:left-3.5 peer-focus:-translate-y-1/2 peer-focus:text-base"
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
                @click="open = !open"
                @click.away="open = false"
                type="button"
                class="focus:border-primary-main focus:ring-primary-main/10 border-gray-tertiary/32 flex h-12 w-full items-center justify-between rounded-lg border bg-white px-3.5 py-2 text-base font-normal transition-all duration-200 focus:ring-4 focus:outline-none"
                :class="selected !== 'State' ? 'text-gray-primary' : 'text-gray-secondary'"
              >
                <span x-text="selected"></span>
                <svg
                  class="text-gray-secondary size-5 shrink-0 transition-transform duration-200"
                  :class="open ? 'rotate-180' : ''"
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
              <div
                x-show="open"
                x-transition
                class="border-gray-tertiary/24 shadow-light absolute left-0 z-30 mt-1 w-full rounded-lg border bg-white p-1"
                style="display: none"
              >
                <button
                  @click="selected = 'New York'; open = false"
                  type="button"
                  class="w-full rounded-md px-3.5 py-2.5 text-left text-base transition-colors hover:bg-gray-100"
                  :class="selected === 'New York' ? 'bg-primary-main/5 text-primary-main font-semibold' : 'text-gray-primary font-medium'"
                >
                  New York
                </button>
                <button
                  @click="selected = 'California'; open = false"
                  type="button"
                  class="w-full rounded-md px-3.5 py-2.5 text-left text-base transition-colors hover:bg-gray-100"
                  :class="selected === 'California' ? 'bg-primary-main/5 text-primary-main font-semibold' : 'text-gray-primary font-medium'"
                >
                  California
                </button>
                <button
                  @click="selected = 'Texas'; open = false"
                  type="button"
                  class="w-full rounded-md px-3.5 py-2.5 text-left text-base transition-colors hover:bg-gray-100"
                  :class="selected === 'Texas' ? 'bg-primary-main/5 text-primary-main font-semibold' : 'text-gray-primary font-medium'"
                >
                  Texas
                </button>
                <button
                  @click="selected = 'Florida'; open = false"
                  type="button"
                  class="w-full rounded-md px-3.5 py-2.5 text-left text-base transition-colors hover:bg-gray-100"
                  :class="selected === 'Florida' ? 'bg-primary-main/5 text-primary-main font-semibold' : 'text-gray-primary font-medium'"
                >
                  Florida
                </button>
              </div>
            </div>

            <!-- ZIP Code Input -->
            <div class="relative w-full">
              <input
                type="text"
                id="zip"
                placeholder=" "
                autocomplete="off"
                class="peer focus:border-primary-main focus:ring-primary-main/10 border-gray-tertiary/32 h-12 w-full rounded-lg border px-3.5 text-base focus:ring-4 focus:outline-none"
              />
              <label
                for="zip"
                class="peer-focus:text-primary-main peer-not-placeholder-shown:text-primary-main text-gray-secondary absolute top-1/2 left-[14px] -translate-y-1/2 bg-white px-1 text-base transition-all duration-300 peer-not-placeholder-shown:top-0 peer-not-placeholder-shown:left-1/2 peer-not-placeholder-shown:-translate-x-1/2 peer-not-placeholder-shown:-translate-y-1/2 peer-not-placeholder-shown:text-base peer-focus:top-0 peer-focus:left-3.5 peer-focus:-translate-y-1/2 peer-focus:text-base"
              >
                ZIP Code
              </label>
            </div>
          </div>

          <!-- Row 4: Apartments, suit, unit, etc ( Optional) -->
          <div class="relative w-full">
            <textarea
              id="apartments"
              placeholder=" "
              autocomplete="off"
              rows="3"
              class="peer focus:border-primary-main focus:ring-primary-main/10 border-gray-tertiary/32 h-32 w-full resize-none rounded-lg border p-3.5 text-base focus:ring-4 focus:outline-none"
            ></textarea>
            <label
              for="apartments"
              class="peer-focus:text-primary-main peer-not-placeholder-shown:text-primary-main text-gray-secondary absolute top-[28px] left-[14px] -translate-y-1/2 bg-white px-1 text-base transition-all duration-300 peer-not-placeholder-shown:top-0 peer-not-placeholder-shown:left-1/2 peer-not-placeholder-shown:-translate-x-1/2 peer-not-placeholder-shown:-translate-y-1/2 peer-not-placeholder-shown:text-base peer-focus:top-0 peer-focus:left-3.5 peer-focus:-translate-y-1/2 peer-focus:text-base"
            >
              Apartments, suit, unit, etc ( Optional)
            </label>
          </div>
        </div>
        <div>
          <!-- Section: Address Type -->
          <div class="border-gray-tertiary/24 space-y-2 border-b py-4 sm:py-6">
            <h4 class="text-primary-main text-base font-medium">
              Address Type
            </h4>
            <div class="flex flex-wrap items-center gap-6">
              <!-- Address Option 1 -->
              <label
                class="flex cursor-pointer items-center gap-2 select-none"
                @click="addressType = 'home'"
              >
                <input
                  type="radio"
                  name="address-type"
                  value="home"
                  x-model="addressType"
                  class="sr-only"
                />
                <div
                  class="flex size-4 items-center justify-center rounded-full border-2 bg-white transition-all duration-200"
                  :class="addressType === 'home' ? 'border-primary-main' : 'border-action-active'"
                >
                  <div
                    class="bg-primary-main size-2 rounded-full transition-all duration-200"
                    :class="addressType === 'home' ? 'scale-100 opacity-100' : 'scale-0 opacity-0'"
                  ></div>
                </div>
                <span class="text-gray-secondary text-base">Home Address</span>
              </label>

              <!-- Address Option 2 -->
              <label
                class="flex cursor-pointer items-center gap-2 select-none"
                @click="addressType = 'office'"
              >
                <input
                  type="radio"
                  name="address-type"
                  value="office"
                  x-model="addressType"
                  class="sr-only"
                />
                <div
                  class="flex size-4 items-center justify-center rounded-full border-2 bg-white transition-all duration-200"
                  :class="addressType === 'office' ? 'border-primary-main' : 'border-action-active'"
                >
                  <div
                    class="bg-primary-main size-2 rounded-full transition-all duration-200"
                    :class="addressType === 'office' ? 'scale-100 opacity-100' : 'scale-0 opacity-0'"
                  ></div>
                </div>
                <span class="text-gray-secondary text-base"
                  >Office Address</span
                >
              </label>

              <!-- Address Option 3 -->
              <label
                class="flex cursor-pointer items-center gap-2 select-none"
                @click="addressType = 'others'"
              >
                <input
                  type="radio"
                  name="address-type"
                  value="others"
                  x-model="addressType"
                  class="sr-only"
                />
                <div
                  class="flex size-4 items-center justify-center rounded-full border-2 bg-white transition-all duration-200"
                  :class="addressType === 'others' ? 'border-primary-main' : 'border-action-active'"
                >
                  <div
                    class="bg-primary-main size-2 rounded-full transition-all duration-200"
                    :class="addressType === 'others' ? 'scale-100 opacity-100' : 'scale-0 opacity-0'"
                  ></div>
                </div>
                <span class="text-gray-secondary text-base">Others</span>
              </label>
            </div>
          </div>
          <!-- Action Buttons Row -->
          <div
            class="flex items-center justify-end gap-3 border-t border-gray-100 pt-6"
          >
            <button
              type="button"
              class="text-gray-primary border-gray-tertiary/32 flex h-12 items-center justify-center rounded-lg border bg-white px-6 text-base font-medium transition-all duration-200 hover:bg-gray-50"
            >
              Cancel
            </button>
            <button
              type="submit"
              class="bg-primary-main hover:bg-primary-main-dark text-success-light h-12 rounded-lg px-10 py-3 text-base font-medium transition-all duration-200"
            >
              Save
            </button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>
