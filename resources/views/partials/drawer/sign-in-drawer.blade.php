<!-- Sign In Drawer -->
<div
  x-data="{ isOpen: false }"
  @open-signin.window="isOpen = true"
  @close-signin.window="isOpen = false"
  x-show="isOpen"
  class="fixed inset-0 z-50 overflow-hidden"
  style="display: none"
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
      <h3 class="text-gray-primary text-lg font-bold">Log in</h3>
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
      <div class="mx-auto mb-8 w-[220px]">
        <img src="./images/onboard/login.webp" class="w-full" alt="Login" />
      </div>

      <!-- Social Logins -->
      <div class="grid grid-cols-2 gap-4">
        <a
          href="#"
          class="ring-gray-tertiary/32 hover:ring-primary-main flex items-center justify-center gap-2 rounded-lg px-4 py-3 text-base font-medium ring-1 transition-all"
        >
          <svg
            xmlns="http://www.w3.org/2000/svg"
            width="24"
            height="24"
            viewBox="0 0 24 24"
            fill="none"
          >
            <path
              d="M6.18173 12.2128C6.18173 11.5642 6.28946 10.9423 6.48173 10.359L3.11627 7.78906C2.46037 9.12081 2.09082 10.6214 2.09082 12.2128C2.09082 13.8028 2.45991 15.3025 3.11491 16.6333L6.47855 14.0583C6.28809 13.4778 6.18173 12.8582 6.18173 12.2128Z"
              fill="#FBBC05"
            />
            <path
              d="M12.0908 6.31167C13.4998 6.31167 14.7726 6.81096 15.7726 7.62798L18.6817 4.72302C16.9089 3.17975 14.6362 2.22656 12.0908 2.22656C8.13894 2.22656 4.74257 4.48653 3.11621 7.78866L6.48167 10.3586C7.25712 8.00472 9.46757 6.31167 12.0908 6.31167Z"
              fill="#EB4335"
            />
            <path
              d="M12.0908 18.1095C9.46757 18.1095 7.25712 16.4164 6.48167 14.0625L3.11621 16.632C4.74257 19.9346 8.13894 22.1946 12.0908 22.1946C14.5298 22.1946 16.8585 21.3285 18.6062 19.7058L15.4117 17.2362C14.5103 17.804 13.3753 18.1095 12.0908 18.1095Z"
              fill="#34A853"
            />
            <path
              d="M21.6363 12.214C21.6363 11.624 21.5454 10.9885 21.409 10.3984H12.0908V14.2566H17.4545C17.1863 15.572 16.4563 16.5833 15.4117 17.2414L18.6063 19.7111C20.4422 18.0072 21.6363 15.469 21.6363 12.214Z"
              fill="#4285F4"
            />
          </svg>
          Google
        </a>
        <a
          href="#"
          class="ring-gray-tertiary/32 hover:ring-primary-main flex items-center justify-center gap-2 rounded-lg px-4 py-3 text-base font-medium ring-1 transition-all"
        >
          <svg
            xmlns="http://www.w3.org/2000/svg"
            width="24"
            height="24"
            viewBox="0 0 24 24"
            fill="none"
          >
            <path
              d="M17 3.4982C17 3.22206 16.7761 2.9982 16.5 2.9982H14C11.3793 2.86766 9.14528 4.87829 9 7.4982V10.1982H6.5C6.22386 10.1982 6 10.4221 6 10.6982V13.2982C6 13.5743 6.22386 13.7982 6.5 13.7982H9V20.4982C9 20.7743 9.22386 20.9982 9.5 20.9982H12.5C12.7761 20.9982 13 20.7743 13 20.4982V13.7982H15.62C15.8487 13.8015 16.0505 13.6491 16.11 13.4282L16.83 10.8282C16.8703 10.6785 16.8389 10.5185 16.7449 10.3952C16.6509 10.2718 16.5051 10.1991 16.35 10.1982H13V7.4982C13.0515 6.9853 13.4845 6.59562 14 6.5982H16.5C16.7761 6.5982 17 6.37434 17 6.0982V3.4982Z"
              fill="#1877F2"
            />
          </svg>
          Facebook
        </a>
      </div>

      <!-- Divider -->
      <div class="my-10 flex items-center gap-2">
        <span class="bg-gray-tertiary/24 inline-block h-px w-full"></span>
        <span class="text-gray-tertiary shrink-0">Or Login with</span>
        <span class="bg-gray-tertiary/24 inline-block h-px w-full"></span>
      </div>

      <!-- Form -->
      <form action="#" @submit.prevent>
        <div class="grid grid-cols-1 gap-6">
          <div class="relative w-full">
            <input
              type="text"
              id="signin-email"
              placeholder=""
              class="peer focus:border-primary-main focus:ring-primary-main/10 border-gray-tertiary/32 w-full rounded-lg border px-3.5 py-4 text-base focus:ring-4 focus:outline-none"
            />
            <label
              for="signin-email"
              class="peer-focus:text-primary-main peer-not-placeholder-shown:text-primary-main text-gray-secondary absolute top-1/2 left-[14px] -translate-y-1/2 bg-white px-1 text-base transition-all duration-300 peer-not-placeholder-shown:top-0 peer-not-placeholder-shown:left-3.5 peer-not-placeholder-shown:-translate-y-1/2 peer-not-placeholder-shown:text-sm peer-focus:top-0 peer-focus:left-3.5 peer-focus:-translate-y-1/2 peer-focus:text-base"
            >
              Email*
            </label>
          </div>
          <div class="relative w-full">
            <input
              type="password"
              id="signin-password"
              placeholder=""
              class="peer focus:border-primary-main focus:ring-primary-main/10 border-gray-tertiary/32 w-full rounded-lg border px-3.5 py-4 text-base focus:ring-4 focus:outline-none"
            />
            <label
              for="signin-password"
              class="peer-focus:text-primary-main peer-not-placeholder-shown:text-primary-main text-gray-secondary absolute top-1/2 left-[14px] -translate-y-1/2 bg-white px-1 text-base transition-all duration-300 peer-not-placeholder-shown:top-0 peer-not-placeholder-shown:left-3.5 peer-not-placeholder-shown:-translate-y-1/2 peer-not-placeholder-shown:text-sm peer-focus:top-0 peer-focus:left-3.5 peer-focus:-translate-y-1/2 peer-focus:text-base"
            >
              Password*
            </label>
          </div>
          <div class="text-right">
            <a
              href="#"
              @click.prevent="isOpen = false; $dispatch('open-forgot')"
              class="text-primary-main hover:text-primary-main-dark font-medium transition-all"
            >
              Forget Your Password?
            </a>
          </div>
          <div>
            <button
              class="group bg-primary-main hover:bg-primary-main-dark text-success-light flex w-full items-center justify-center gap-2 rounded-lg px-10 py-3 text-base font-medium transition-all hover:text-white"
            >
              Sign In
            </button>
          </div>
        </div>
      </form>

      <!-- Create Account link -->
      <p
        class="text-gray-primary mt-10 block text-left font-medium transition-all"
      >
        Don't have an account?
        <a
          href="#"
          @click.prevent="isOpen = false; $dispatch('open-signup')"
          class="text-primary-main hover:text-primary-main-dark inline-block sm:ml-1.5"
        >
          Create Account
        </a>
      </p>
    </div>
  </div>
</div>
