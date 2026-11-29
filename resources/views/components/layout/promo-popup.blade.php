<div
  x-data="{ 
  showPromo: false,
  init() {
    if (!localStorage.getItem('hidePromo') && !sessionStorage.getItem('hidePromoSession')) {
      sessionStorage.setItem('hidePromoSession', 'true');
      setTimeout(() => { this.showPromo = true; }, 1500);
    }
  },
  dismissForever() {
    localStorage.setItem('hidePromo', 'true');
    this.showPromo = false;
  }
}"
>
  <div
    x-show="showPromo"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    class="fixed inset-0 z-[100] flex items-center justify-center p-4 sm:p-6"
    style="display: none"
  >
    <!-- Backdrop -->
    <div
      class="absolute inset-0 bg-black/60 backdrop-blur-sm"
      @click="showPromo = false"
    ></div>

    <!-- Popup Content -->
    <div
      x-show="showPromo"
      x-transition:enter="transition ease-out duration-300"
      x-transition:enter-start="opacity-0 scale-95 translate-y-4 sm:translate-y-0"
      x-transition:enter-end="opacity-100 scale-100 translate-y-0"
      x-transition:leave="transition ease-in duration-200"
      x-transition:leave-start="opacity-100 scale-100 translate-y-0"
      x-transition:leave-end="opacity-0 scale-95 translate-y-4 sm:translate-y-0"
      class="relative w-full max-w-5xl overflow-hidden rounded-3xl bg-white shadow-2xl"
      @click.stop
    >
      <!-- Close Button -->
      <button
        @click="showPromo = false"
        class="absolute top-4 right-4 z-10 flex size-10 items-center justify-center rounded-full bg-white/20 text-gray-800 backdrop-blur-md transition-colors duration-300 hover:bg-white md:text-white"
      >
        <svg
          xmlns="http://www.w3.org/2000/svg"
          width="24"
          height="24"
          viewBox="0 0 24 24"
          fill="none"
        >
          <path
            d="M19 5L5 19M5 5L19 19"
            stroke="#495057"
            stroke-width="1.5"
            stroke-linecap="round"
            stroke-linejoin="round"
          />
        </svg>
      </button>

      <div class="flex flex-col md:flex-row">
        <!-- Image Section -->
        <div
          class="bg-success-light flex w-full flex-col items-start gap-7.5 p-8 sm:w-1/2 lg:w-5/12 lg:p-10"
        >
          <img src="./images/logo/logo-green-2.svg" alt="Promo" class="" />
          <div>
            <span class="text-primary-main font-bold uppercase">Up To</span>
            <h2 class="text-primary-main text-[64px] font-bold">
              50% <span class="text-lg font-bold uppercase">off</span>
            </h2>
            <p class="text-gray-secondary text-base leading-6">
              Join us and receive 10% off your first purchase with free
              shipping. Get updates on new deals and promotions.
            </p>
          </div>
        </div>

        <!-- Content Section -->
        <div
          class="flex w-full flex-col justify-start p-8 text-center sm:w-1/2 lg:w-7/12 lg:p-16"
        >
          <h2
            class="text-gray-primary text-32 mb-4 leading-12 font-bold md:px-5"
          >
            Exclusive Savings! Limited-Time Promotion
          </h2>
          <p class="text-gray-secondary text-base">
            Subscribe to our newsletter and receive exclusive offers, new
            product alerts, and more directly to your inbox.
          </p>
          <button
            class="bg-primary-main text-success-light my-8 flex items-center justify-center gap-2 rounded-lg px-5 py-3 font-medium hover:text-white"
          >
            SALES2026
            <svg
              xmlns="http://www.w3.org/2000/svg"
              width="22"
              height="22"
              viewBox="0 0 22 22"
              fill="none"
            >
              <path
                d="M8.25 13.75C8.25 11.1573 8.25 9.86091 9.05546 9.05546C9.86091 8.25 11.1573 8.25 13.75 8.25L14.6667 8.25C17.2594 8.25 18.5558 8.25 19.3612 9.05546C20.1667 9.86091 20.1667 11.1573 20.1667 13.75V14.6667C20.1667 17.2594 20.1667 18.5558 19.3612 19.3612C18.5558 20.1667 17.2594 20.1667 14.6667 20.1667H13.75C11.1573 20.1667 9.86091 20.1667 9.05546 19.3612C8.25 18.5558 8.25 17.2594 8.25 14.6667L8.25 13.75Z"
                stroke="currentColor"
                stroke-width="1.5"
                stroke-linecap="round"
                stroke-linejoin="round"
              />
              <path
                d="M15.5858 8.25065C15.5837 5.53998 15.5426 4.13593 14.7536 3.17454C14.6013 2.98888 14.431 2.81865 14.2454 2.66628C13.2312 1.83398 11.7245 1.83398 8.71094 1.83398C5.69741 1.83398 4.19065 1.83398 3.1765 2.66628C2.99084 2.81864 2.8206 2.98888 2.66823 3.17454C1.83594 4.1887 1.83594 5.69546 1.83594 8.70898C1.83594 11.7225 1.83594 13.2293 2.66823 14.2434C2.8206 14.4291 2.99084 14.5993 3.1765 14.7517C4.13788 15.5407 5.54194 15.5817 8.2526 15.5839"
                stroke="currentColor"
                stroke-width="1.5"
                stroke-linecap="round"
                stroke-linejoin="round"
              />
            </svg>
          </button>
          <button
            @click="dismissForever()"
            class="text-gray-secondary hover:text-primary-main text-base transition-colors"
          >
            Don't show this popup again.
          </button>
        </div>
      </div>
    </div>
  </div>
</div>
