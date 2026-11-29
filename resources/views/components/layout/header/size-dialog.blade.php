<!-- Size Guide Dialog -->
<div
  x-data="{
    open: false,
    height: 108,
    weight: 108,
    get suggestedSizes() {
      const h = this.height;
      const w = this.weight;
      if (h < 155 || w < 45) return ['XS', 'S'];
      if (h < 160 || w < 55) return ['S', 'M'];
      if (h < 165 || w < 65) return ['M', 'L'];
      if (h < 170 || w < 75) return ['L', 'XL'];
      if (h < 178 || w < 90) return ['XL', 'XXL'];
      return ['XXL', 'XXXL'];
    },
    isSuggested(size) {
      return this.suggestedSizes.includes(size);
    },
    init() {
      window.addEventListener('open-size-guide', () => { this.open = true; });
    }
  }"
  @keydown.escape.window="open = false"
>
  <!-- Backdrop -->
  <div
    x-show="open"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    class="fixed inset-0 z-[130] bg-black/50 backdrop-blur-sm"
    @click="open = false"
    style="display: none"
  ></div>

  <!-- Dialog Panel -->
  <div
    x-show="open"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0 scale-95 translate-y-4"
    x-transition:enter-end="opacity-100 scale-100 translate-y-0"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100 scale-100 translate-y-0"
    x-transition:leave-end="opacity-0 scale-95 translate-y-4"
    class="fixed inset-0 z-[131] flex items-center justify-center p-4 sm:p-6"
    @click.self="open = false"
    style="display: none"
  >
    <div
      class="custom-scrollbar max-h-[90vh] w-full max-w-[940px] overflow-y-auto rounded-2xl bg-white shadow-2xl"
    >
      <!-- Dialog Header -->
      <div
        class="sticky top-0 z-10 flex items-center justify-between border-b border-gray-300 bg-white px-6 py-4"
      >
        <h2 class="text-gray-primary text-lg font-bold">Size Guide</h2>
        <button
          @click="open = false"
          class="bg-gray-tertiary/8 text-gray-primary flex size-9 items-center justify-center rounded-full transition-all duration-200 hover:bg-gray-200"
          aria-label="Close Size Guide"
        >
          <svg
            xmlns="http://www.w3.org/2000/svg"
            width="20"
            height="20"
            viewBox="0 0 20 20"
            fill="none"
          >
            <path
              d="M15.8307 4.16602L4.16406 15.8327M4.16406 4.16602L15.8307 15.8327"
              stroke="#212529"
              stroke-width="1.5"
              stroke-linecap="round"
              stroke-linejoin="round"
            />
          </svg>
        </button>
      </div>

      <!-- Dialog Body -->
      <div class="space-y-6 p-6">
        <!-- Sliders -->
        <div class="space-y-6">
          <!-- Height -->
          <div class="flex items-center">
            <span class="text-gray-primary mr-4 shrink-0 text-sm font-medium"
              >Height</span
            >
            <div
              class="border-gray-tertiary/32 mr-10 flex h-11 min-w-20 shrink-0 items-center justify-center rounded-lg border text-sm font-medium text-gray-700"
            >
              <span x-text="height + 'Cm'"></span>
            </div>
            <div class="relative flex-1">
              <input
                type="range"
                x-model="height"
                min="140"
                max="200"
                step="1"
                class="size-guide-slider w-full"
                :style="`--fill: ${((height - 140) / (200 - 140)) * 100}%`"
              />
            </div>
          </div>

          <!-- Weight -->
          <div class="flex items-center">
            <span class="text-gray-primary mr-4 shrink-0 text-sm font-medium"
              >Weight</span
            >
            <div
              class="border-gray-tertiary/32 mr-10 flex h-11 min-w-20 shrink-0 items-center justify-center rounded-lg border text-sm font-medium text-gray-700"
            >
              <span x-text="weight + 'Kg'"></span>
            </div>
            <div class="relative flex-1">
              <input
                type="range"
                x-model="weight"
                min="30"
                max="150"
                step="1"
                class="size-guide-slider w-full"
                :style="`--fill: ${((weight - 30) / (150 - 30)) * 100}%`"
              />
            </div>
          </div>
        </div>

        <!-- Suggests For You -->
        <div class="mb-3">
          <p class="text-gray-primary mb-3 text-lg font-medium">
            Suggests For You:
          </p>
          <div class="flex flex-wrap gap-2">
            <template
              x-for="size in ['S', 'M', 'L', 'XL', 'XXL', 'XXXL']"
              :key="size"
            >
              <span
                :class="isSuggested(size)
                  ? 'bg-primary-main text-white border-primary-main'
                  : 'border-gray-tertiary/32 text-gray-secondary'"
                class="inline-flex h-9 min-w-[52px] items-center justify-center rounded-lg border px-3 text-sm font-medium transition-all duration-200"
                x-text="size"
              ></span>
            </template>
          </div>
        </div>

        <!-- Size Chart Table -->
        <div
          class="border-gray-tertiary/24 overflow-x-auto rounded-xl border p-6"
        >
          <table class="w-full text-base font-medium">
            <thead>
              <tr class="bg-gray-200">
                <th
                  class="text-gray-primary rounded-l-xl p-4 text-left text-base font-medium"
                >
                  Size
                </th>
                <th
                  class="text-gray-primary p-4 text-left text-base font-medium"
                >
                  Bust
                </th>
                <th
                  class="text-gray-primary p-4 text-left text-base font-medium"
                >
                  Waist
                </th>
                <th
                  class="text-gray-primary rounded-r-xl p-4 text-left text-base font-medium"
                >
                  Low Hip
                </th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
              <tr class="transition-colors hover:bg-gray-100">
                <td class="text-gray-primary p-4">XS</td>
                <td class="text-gray-primary p-4">32</td>
                <td class="text-gray-primary p-4">24-25</td>
                <td class="text-gray-primary p-4">33-34</td>
              </tr>
              <tr class="transition-colors hover:bg-gray-100">
                <td class="text-gray-primary p-4">S</td>
                <td class="text-gray-primary p-4">34</td>
                <td class="text-gray-primary p-4">26-27</td>
                <td class="text-gray-primary p-4">35-36</td>
              </tr>
              <tr class="transition-colors hover:bg-gray-100">
                <td class="text-gray-primary p-4">M</td>
                <td class="text-gray-primary p-4">36</td>
                <td class="text-gray-primary p-4">28-29</td>
                <td class="text-gray-primary p-4">37-38</td>
              </tr>
              <tr class="transition-colors hover:bg-gray-100">
                <td class="text-gray-primary p-4">L</td>
                <td class="text-gray-primary p-4">38</td>
                <td class="text-gray-primary p-4">30-31</td>
                <td class="text-gray-primary p-4">39-40</td>
              </tr>
              <tr class="transition-colors hover:bg-gray-100">
                <td class="text-gray-primary p-4">XL</td>
                <td class="text-gray-primary p-4">40</td>
                <td class="text-gray-primary p-4">32-33</td>
                <td class="text-gray-primary p-4">41-42</td>
              </tr>
              <tr class="transition-colors hover:bg-gray-100">
                <td class="text-gray-primary p-4">XXL</td>
                <td class="text-gray-primary p-4">42</td>
                <td class="text-gray-primary p-4">34-35</td>
                <td class="text-gray-primary p-4">43-44</td>
              </tr>
              <tr class="transition-colors hover:bg-gray-100">
                <td class="text-gray-primary p-4">XXXL</td>
                <td class="text-gray-primary p-4">44</td>
                <td class="text-gray-primary p-4">36-37</td>
                <td class="text-gray-primary p-4">45-46</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
