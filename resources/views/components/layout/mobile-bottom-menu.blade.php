<!-- Mobile Sticky Bottom Navigation Menu -->
<div
  x-data="{ 
    activeTab: window.location.pathname.includes('wishlist') ? 'wishlist' : 
               (window.location.pathname.includes('order') || window.location.pathname.includes('dashboard') ? 'order' : 
               (window.location.pathname.includes('account') || window.location.pathname.includes('profile') ? 'account' : 'home')) 
  }"
  class="pb-safe shadow-light-2 fixed right-0 bottom-0 left-0 z-40 flex h-16 items-center justify-around gap-2 border-t border-gray-100 bg-white/95 px-2 backdrop-blur-md sm:hidden"
>
  <!-- Home Tab -->
  <a
    href="index.html"
    class="relative flex h-full w-full flex-col items-center justify-center text-center transition"
    :class="activeTab === 'home' ? 'text-primary-main' : 'text-gray-secondary hover:text-primary-main'"
  >
    <!-- Active Indicator Top Bar -->
    <span
      x-show="activeTab === 'home'"
      style="display: none"
      class="bg-primary-main absolute top-0 left-1/2 h-1 w-10 -translate-x-1/2 rounded-b-full"
    ></span>
    <!-- Home Icon -->
    <svg
      class="size-5.5"
      xmlns="http://www.w3.org/2000/svg"
      width="20"
      height="20"
      viewBox="0 0 20 20"
      fill="none"
    >
      <path
        d="M12.5 14.166C11.8337 14.6847 10.9585 14.9993 10 14.9993C9.04146 14.9993 8.16627 14.6847 7.5 14.166"
        stroke="currentColor"
        stroke-width="1.5"
        stroke-linecap="round"
      />
      <path
        d="M1.95982 11.0106C1.66563 9.09622 1.51854 8.13904 1.88046 7.2905C2.24238 6.44195 3.04535 5.86138 4.65127 4.70023L5.85115 3.83268C7.8489 2.38824 8.84778 1.66602 10.0003 1.66602C11.1529 1.66602 12.1517 2.38824 14.1495 3.83268L15.3494 4.70023C16.9553 5.86138 17.7583 6.44195 18.1202 7.2905C18.4821 8.13904 18.335 9.09622 18.0408 11.0106L17.79 12.643C17.3729 15.3568 17.1644 16.7137 16.1912 17.5232C15.2179 18.3327 13.795 18.3327 10.9493 18.3327H9.05082C6.2056 18.3327 4.78275 18.3327 3.80949 17.5232C2.83623 16.7137 2.62772 15.3568 2.21068 12.643L1.95982 11.0106Z"
        stroke="currentColor"
        stroke-width="1.5"
        stroke-linejoin="round"
      />
    </svg>
    <span class="mt-1 text-xs font-semibold">Home</span>
  </a>

  <!-- My Order Tab -->
  <a
    href="user-dashboard.html"
    class="relative flex h-full w-full flex-col items-center justify-center text-center transition"
    :class="activeTab === 'order' ? 'text-primary-main' : 'text-gray-secondary hover:text-primary-main'"
  >
    <!-- Active Indicator Top Bar -->
    <span
      x-show="activeTab === 'order'"
      style="display: none"
      class="bg-primary-main absolute top-0 left-1/2 h-1 w-10 -translate-x-1/2 rounded-b-full"
    ></span>
    <!-- Package/Box Icon -->
    <svg
      class="size-5.5"
      xmlns="http://www.w3.org/2000/svg"
      width="24"
      height="24"
      viewBox="0 0 24 24"
      fill="none"
    >
      <path
        d="M2 22L2 8L22 8L22 22L2 22Z"
        stroke="currentColor"
        stroke-width="1.5"
        stroke-linecap="round"
        stroke-linejoin="round"
      />
      <path
        d="M2 8L5 2L19 2.00001L22 8"
        stroke="currentColor"
        stroke-width="1.5"
      />
      <path d="M12 8L12 2" stroke="currentColor" stroke-width="1.5" />
      <path d="M9 12L15 12" stroke="currentColor" stroke-width="1.5" />
    </svg>
    <span class="mt-1 text-xs font-semibold">My Order</span>
  </a>

  <!-- Wishlist Tab -->
  <a
    href="wishlist.html"
    class="relative flex h-full w-full flex-col items-center justify-center text-center transition"
    :class="activeTab === 'wishlist' ? 'text-primary-main' : 'text-gray-secondary hover:text-primary-main'"
  >
    <!-- Active Indicator Top Bar -->
    <span
      x-show="activeTab === 'wishlist'"
      style="display: none"
      class="bg-primary-main absolute top-0 left-1/2 h-1 w-10 -translate-x-1/2 rounded-b-full"
    ></span>
    <!-- Heart Icon -->
    <svg
      class="size-5.5"
      xmlns="http://www.w3.org/2000/svg"
      width="24"
      height="24"
      viewBox="0 0 24 24"
      fill="none"
    >
      <path
        d="M19.4626 3.99415C16.7809 2.34923 14.4404 3.01211 13.0344 4.06801C12.4578 4.50096 12.1696 4.71743 12 4.71743C11.8304 4.71743 11.5422 4.50096 10.9656 4.06801C9.55962 3.01211 7.21909 2.34923 4.53744 3.99415C1.01807 6.15294 0.221721 13.2749 8.33953 19.2834C9.88572 20.4278 10.6588 21 12 21C13.3412 21 14.1143 20.4278 15.6605 19.2834C23.7783 13.2749 22.9819 6.15294 19.4626 3.99415Z"
        stroke="currentColor"
        stroke-width="1.5"
        stroke-linecap="round"
      />
    </svg>
    <span class="mt-1 text-xs font-semibold">Wishlist</span>
  </a>

  <!-- My Account Tab -->
  <a
    href="user-dashboard.html"
    class="relative flex h-full w-full cursor-pointer flex-col items-center justify-center text-center transition"
    :class="activeTab === 'account' ? 'text-primary-main' : 'text-gray-secondary hover:text-primary-main'"
  >
    <!-- Active Indicator Top Bar -->
    <span
      x-show="activeTab === 'account'"
      style="display: none"
      class="bg-primary-main absolute top-0 left-1/2 h-1 w-10 -translate-x-1/2 rounded-b-full"
    ></span>
    <!-- User/Account Icon -->
    <svg
      class="size-5.5"
      xmlns="http://www.w3.org/2000/svg"
      width="24"
      height="24"
      viewBox="0 0 24 24"
      fill="none"
    >
      <path
        d="M6.57757 15.4816C5.1628 16.324 1.45336 18.0441 3.71266 20.1966C4.81631 21.248 6.04549 22 7.59087 22H16.4091C17.9545 22 19.1837 21.248 20.2873 20.1966C22.5466 18.0441 18.8372 16.324 17.4224 15.4816C14.1048 13.5061 9.89519 13.5061 6.57757 15.4816Z"
        stroke="currentColor"
        stroke-width="1.5"
        stroke-linecap="round"
        stroke-linejoin="round"
      />
      <path
        d="M16.5 6.5C16.5 8.98528 14.4853 11 12 11C9.51472 11 7.5 8.98528 7.5 6.5C7.5 4.01472 9.51472 2 12 2C14.4853 2 16.5 4.01472 16.5 6.5Z"
        stroke="currentColor"
        stroke-width="1.5"
      />
    </svg>
    <span class="mt-1 text-xs font-semibold">My Account</span>
  </a>
</div>

<!-- Auth Drawers -->
<include src="../drawer/sign-in-drawer.html" />
<include src="../drawer/sigin-up-drawer.html" />
<include src="../drawer/forgot-password-drawer.html" />
<include src="../drawer/otp-drawer.html" />
<include src="../drawer/create-password-drawer.html" />
