<!-- OTP Verification Drawer -->
<div
  x-data="{ isOpen: false }"
  @open-otp.window="isOpen = true"
  @close-otp.window="isOpen = false"
  x-show="isOpen"
  class="fixed inset-0 z-50 overflow-hidden"
  style="display: none;"
>
  <!-- Backdrop Overlay -->
  <div
    x-show="isOpen"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    @click="isOpen = false"
    class="absolute inset-0 bg-gray-900/50 backdrop-blur-sm transition-opacity"
  ></div>

  <!-- Drawer Panel -->
  <div
    x-show="isOpen"
    x-transition:enter="transition ease-out duration-300 transform"
    x-transition:enter-start="translate-x-full"
    x-transition:enter-end="translate-x-0"
    x-transition:leave="transition ease-in duration-200 transform"
    x-transition:leave-start="translate-x-0"
    x-transition:leave-end="translate-x-full"
    class="absolute flex h-full w-full max-w-[460px] flex-col overflow-hidden bg-white shadow-xl sm:top-5 sm:right-5 sm:bottom-5 sm:h-auto sm:rounded-2xl"
  >
    <!-- Header -->
    <div
      class="flex items-center justify-between border-b border-gray-300 px-6 py-5"
    >
      <h3 class="text-gray-primary text-lg font-bold">Verification</h3>
      <button
        @click="isOpen = false"
        class="flex size-9 items-center justify-center rounded-full bg-gray-100 text-gray-500 transition hover:bg-gray-200 hover:text-gray-900 focus:outline-none"
      >
        <svg
          xmlns="http://www.w3.org/2000/svg"
          class="size-5"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
          stroke-width="2"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            d="M6 18L18 6M6 6l12 12"
          />
        </svg>
      </button>
    </div>

    <!-- Content -->
    <div class="custom-scrollbar flex-1 overflow-y-auto px-6 py-6">
      <!-- Illustration -->
      <div class="mx-auto mb-6 w-[220px]">
        <img src="./images/onboard/otp.webp" class="w-full" alt="Verification" />
      </div>

      <!-- Instruction text -->
      <div class="mb-6">
        <p class="text-gray-primary mb-2 text-lg font-medium">
          Enter your verification code
        </p>
        <p class="text-gray-secondary">
          Enter the 6 digits code we’ve sent to youremail.com
        </p>
      </div>

      <!-- Form -->
      <form action="#" @submit.prevent="isOpen = false; $dispatch('open-reset')">
        <div>
          <div class="flex justify-between gap-2 md:gap-3 mb-6">
            <input
              type="text"
              placeholder="-"
              maxlength="1"
              inputmode="numeric"
              class="otp-input border-gray-tertiary/32 focus:border-primary-main focus:ring-primary-main/10 flex size-12 items-center justify-center rounded-lg border text-center text-lg font-medium placeholder:text-center focus:ring-4 focus:outline-0"
              required
            />
            <input
              type="text"
              placeholder="-"
              maxlength="1"
              inputmode="numeric"
              class="otp-input border-gray-tertiary/32 focus:border-primary-main focus:ring-primary-main/10 flex size-12 items-center justify-center rounded-lg border text-center text-lg font-medium placeholder:text-center focus:ring-4 focus:outline-0"
              required
            />
            <input
              type="text"
              placeholder="-"
              maxlength="1"
              inputmode="numeric"
              class="otp-input border-gray-tertiary/32 focus:border-primary-main focus:ring-primary-main/10 flex size-12 items-center justify-center rounded-lg border text-center text-lg font-medium placeholder:text-center focus:ring-4 focus:outline-0"
              required
            />
            <input
              type="text"
              placeholder="-"
              maxlength="1"
              inputmode="numeric"
              class="otp-input border-gray-tertiary/32 focus:border-primary-main focus:ring-primary-main/10 flex size-12 items-center justify-center rounded-lg border text-center text-lg font-medium placeholder:text-center focus:ring-4 focus:outline-0"
              required
            />
            <input
              type="text"
              placeholder="-"
              maxlength="1"
              inputmode="numeric"
              class="otp-input border-gray-tertiary/32 focus:border-primary-main focus:ring-primary-main/10 flex size-12 items-center justify-center rounded-lg border text-center text-lg font-medium placeholder:text-center focus:ring-4 focus:outline-0"
              required
            />
            <input
              type="text"
              placeholder="-"
              maxlength="1"
              inputmode="numeric"
              class="otp-input border-gray-tertiary/32 focus:border-primary-main focus:ring-primary-main/10 flex size-12 items-center justify-center rounded-lg border text-center text-lg font-medium placeholder:text-center focus:ring-4 focus:outline-0"
              required
            />
          </div>

          <div class="pb-6 text-right">
            <button
              type="button"
              class="text-primary-main hover:text-primary-main-dark font-medium transition-all"
            >
              Resend The Code
            </button>
          </div>

          <div>
            <button
              class="group bg-primary-main hover:bg-primary-main-dark text-success-light flex w-full items-center justify-center gap-2 rounded-lg px-10 py-3 text-base font-medium transition-all hover:text-white"
            >
              Verify
            </button>
          </div>
        </div>
      </form>

      <!-- Back to forgot password link -->
      <a
        href="#"
        @click.prevent="isOpen = false; $dispatch('open-forgot')"
        class="text-primary-main hover:text-primary-main-dark mt-10 block text-left font-medium transition-all"
      >
        Back to Forgot Password
      </a>
    </div>
  </div>
</div>
