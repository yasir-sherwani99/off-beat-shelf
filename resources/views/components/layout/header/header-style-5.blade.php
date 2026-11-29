<header class="z-50 w-full">
  <x-layout.header.header-top-2-primary />
  <x-layout.header.header-search-style-5 />
  <!-- Make Sticky Onscroll -->
  <div
    x-data="{ isSticky: false }"
    @scroll.window="isSticky = window.scrollY > 130"
    class="relative hidden xl:block"
  >
    <div
      class="border-b border-gray-300 bg-white"
      :class="isSticky ? 'fixed top-0 left-0 w-full z-50 shadow-regular  animate-slide-down ' : ''"
    >
      <x-layout.header.nav-3-with-help />
    </div>
    <!-- Placeholder to prevent layout shift when sticky -->
    <div x-show="isSticky" class="h-[72px]" style="display: none"></div>
  </div>
  <!-- Mobile Sticky Onscroll -->
  <div
    x-data="{ isSticky: false }"
    @scroll.window="isSticky = window.scrollY > 60"
    class="relative xl:hidden"
  >
    <div
      :class="isSticky ? 'fixed top-0 left-0 w-full z-50 shadow-regular bg-white border-b border-gray-300 animate-slide-down' : 'bg-white'"
    >
      <x-layout.header.mobile-navbar />
    </div>
    <!-- Placeholder to prevent layout shift when sticky -->
    <div x-show="isSticky" class="h-[60px]" style="display: none"></div>
  </div>
</header>
