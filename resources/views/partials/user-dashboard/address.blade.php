<div class="space-y-4 lg:space-y-6">
  <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
    <h4 class="sm:text-32 text-gray-primary text-2xl font-bold">Address</h4>
    <div>
      <button
        @click="activeTab = 'add-address'"
        class="group bg-primary-main hover:bg-primary-main-dark text-success-light inline-flex h-12 items-center justify-center gap-2 rounded-lg px-5 py-3 text-sm font-medium transition-all hover:text-white"
      >
        Add New Address
      </button>
    </div>
  </div>
  <div class="rounded-2xl border border-gray-300">
    <div class="flex justify-between border-b border-gray-300 px-6 py-4">
      <h3 class="text-gray-primary flex items-center gap-2.5 text-lg font-bold">
        <svg
          xmlns="http://www.w3.org/2000/svg"
          width="24"
          height="24"
          viewBox="0 0 24 24"
          fill="none"
        >
          <path
            d="M15 17C14.2005 17.6224 13.1502 18 12 18C10.8498 18 9.79952 17.6224 9 17"
            stroke="currentColor"
            stroke-width="1.5"
            stroke-linecap="round"
          />
          <path
            d="M2.35139 13.2135C1.99837 10.9162 1.82186 9.76763 2.25617 8.74938C2.69047 7.73112 3.65403 7.03443 5.58114 5.64106L7.02099 4.6C9.41829 2.86667 10.6169 2 12 2C13.3831 2 14.5817 2.86667 16.979 4.6L18.4189 5.64106C20.346 7.03443 21.3095 7.73112 21.7438 8.74938C22.1781 9.76763 22.0016 10.9162 21.6486 13.2135L21.3476 15.1724C20.8471 18.4289 20.5969 20.0572 19.429 21.0286C18.2611 22 16.5537 22 13.1388 22H10.8612C7.44633 22 5.73891 22 4.571 21.0286C3.40309 20.0572 3.15287 18.4289 2.65243 15.1724L2.35139 13.2135Z"
            stroke="currentColor"
            stroke-width="1.5"
            stroke-linejoin="round"
          />
        </svg>
        Address
      </h3>
      <button
        @click="activeTab = 'edit-address'"
        class="text-primary-main text-base font-medium"
      >
        Edit Address
      </button>
    </div>
    <div class="grid grid-cols-1 gap-6 p-6 sm:grid-cols-2">
      <div>
        <h4 class="text-primary-main mb-4 font-medium uppercase">RECIPIENT</h4>
        <div class="space-y-2">
          <p class="text-gray-secondary text-base">Leslie Alexander</p>
          <p class="text-gray-secondary text-base">1234 Elm Street</p>
          <p class="text-gray-secondary text-base">Anytown, USA 12345</p>
        </div>
      </div>
      <div
        class="border-t border-dashed border-gray-300 pt-6 sm:border-t-0 sm:border-l sm:pt-0 sm:pl-6"
      >
        <h4 class="text-primary-main mb-4 font-medium uppercase">
          Delivery Location
        </h4>
        <div class="space-y-2">
          <p class="text-gray-secondary text-base">
            4522 Oakwood Avenue, Suite 200
          </p>
          <p class="text-gray-secondary text-base">Beverly Hills, CA 90210</p>
          <p class="text-gray-secondary text-base">United States</p>
        </div>
      </div>
    </div>
  </div>
  <div class="rounded-2xl border border-gray-300">
    <div class="flex justify-between border-b border-gray-300 px-6 py-4">
      <h3 class="text-gray-primary flex items-center gap-2.5 text-lg font-bold">
        <svg
          xmlns="http://www.w3.org/2000/svg"
          width="24"
          height="24"
          viewBox="0 0 24 24"
          fill="none"
        >
          <path
            d="M16 10L18.1494 10.6448C19.5226 11.0568 20.2092 11.2628 20.6046 11.7942C21 12.3256 21 13.0425 21 14.4761V22"
            stroke="currentColor"
            stroke-width="1.5"
            stroke-linejoin="round"
          />
          <path
            d="M8 9L11 9M8 13L11 13"
            stroke="currentColor"
            stroke-width="1.5"
            stroke-linecap="round"
            stroke-linejoin="round"
          />
          <path
            d="M12 22V19C12 18.0572 12 17.5858 11.7071 17.2929C11.4142 17 10.9428 17 10 17H9C8.05719 17 7.58579 17 7.29289 17.2929C7 17.5858 7 18.0572 7 19V22"
            stroke="currentColor"
            stroke-width="1.5"
            stroke-linejoin="round"
          />
          <path
            d="M2 22L22 22"
            stroke="currentColor"
            stroke-width="1.5"
            stroke-linecap="round"
          />
          <path
            d="M3 22V6.71724C3 4.20649 3 2.95111 3.79118 2.32824C4.58237 1.70537 5.74742 2.04355 8.07752 2.7199L13.0775 4.17122C14.4836 4.57937 15.1867 4.78344 15.5933 5.33965C16 5.89587 16 6.65344 16 8.16857V22"
            stroke="currentColor"
            stroke-width="1.5"
            stroke-linecap="round"
            stroke-linejoin="round"
          />
        </svg>
        Office Address
      </h3>
      <button
        @click="activeTab = 'edit-address'"
        class="text-primary-main text-base font-medium"
      >
        Edit Address
      </button>
    </div>
    <div class="grid grid-cols-1 gap-6 p-6 sm:grid-cols-2">
      <div>
        <h4 class="text-primary-main mb-4 font-medium uppercase">RECIPIENT</h4>
        <div class="space-y-2">
          <p class="text-gray-secondary text-base">Leslie Alexander</p>
          <p class="text-gray-secondary text-base">1234 Elm Street</p>
          <p class="text-gray-secondary text-base">Anytown, USA 12345</p>
        </div>
      </div>
      <div
        class="border-t border-dashed border-gray-300 pt-6 sm:border-t-0 sm:border-l sm:pt-0 sm:pl-6"
      >
        <h4 class="text-primary-main mb-4 font-medium uppercase">
          Delivery Location
        </h4>
        <div class="space-y-2">
          <p class="text-gray-secondary text-base">
            4522 Oakwood Avenue, Suite 200
          </p>
          <p class="text-gray-secondary text-base">Beverly Hills, CA 90210</p>
          <p class="text-gray-secondary text-base">United States</p>
        </div>
      </div>
    </div>
  </div>
</div>
