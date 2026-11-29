<header class="z-50 w-full">
  <include src="./header-top-1.html" />
  <include src="./header-search-style-1-full-width.html" />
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
      <include src="./nav-with-category-btn-full-width.html" />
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
      <include src="./mobile-navbar.html" />
    </div>
    <!-- Placeholder to prevent layout shift when sticky -->
    <div x-show="isSticky" class="h-[60px]" style="display: none"></div>
  </div>
</header>
