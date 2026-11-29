<!-- Scroll to top button -->
<div
  x-data="scrollToTop()"
  @scroll.window="updateScroll"
  x-init="updateScroll"
  class="fixed right-5 bottom-18 z-[150] transition-all duration-500 ease-out sm:right-8 sm:bottom-8"
  :class="show ? 'translate-y-0 opacity-100' : 'translate-y-12 opacity-0 pointer-events-none'"
>
  <button
    @click="scrollToTop"
    class="text-primary-main hover:bg-primary-main hover:text-success-light group relative flex size-14 items-center justify-center rounded-full bg-white shadow-xl transition-colors duration-300 focus:outline-none"
  >
    <svg class="absolute inset-0 size-full -rotate-90" viewBox="0 0 48 48">
      <!-- Background circle -->
      <circle
        class="group-hover:text-primary-main/20 text-gray-200 transition-colors duration-300"
        stroke-width="2"
        stroke="currentColor"
        fill="transparent"
        r="22"
        cx="24"
        cy="24"
      />
      <!-- Progress circle -->
      <circle
        class="text-primary-main group-hover:text-success-light transition-all duration-300 ease-out"
        stroke-width="2"
        :stroke-dasharray="circumference"
        :stroke-dashoffset="circumference - percent / 100 * circumference"
        stroke-linecap="round"
        stroke="currentColor"
        fill="transparent"
        r="22"
        cx="24"
        cy="24"
      />
    </svg>

    <!-- Dynamic Content -->
    <div class="z-10 flex items-center justify-center">
      <template x-if="percent < 100">
        <span class="text-sm font-bold" x-text="percent + '%'"></span>
      </template>
      <template x-if="percent >= 100">
        <svg
          xmlns="http://www.w3.org/2000/svg"
          width="20"
          height="20"
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          stroke-width="2.5"
          stroke-linecap="round"
          stroke-linejoin="round"
        >
          <path d="M12 19V5M5 12l7-7 7 7" />
        </svg>
      </template>
    </div>
  </button>
</div>
