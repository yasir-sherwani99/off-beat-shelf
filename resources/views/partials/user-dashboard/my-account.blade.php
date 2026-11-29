<div class="space-y-4 lg:space-y-6">
  <div>
    <h4 class="sm:text-32 text-gray-primary text-2xl font-bold">My Account</h4>
  </div>
  <div class="rounded-2xl border border-gray-300">
    <div class="border-b border-gray-300 px-6 py-4">
      <h3 class="text-gray-primary flex items-center gap-2.5 text-lg font-bold">
        Personal information
      </h3>
    </div>
    <div class="p-6">
      <form action="#">
        <div class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
          <div class="col-span-full flex justify-center">
            <div x-data="{ preview: null }" class="relative">
              <input
                id="profile-photo"
                type="file"
                accept="image/*"
                class="hidden"
                @change="
      const file = $event.target.files[0];
      if (file) preview = URL.createObjectURL(file)
    "
              />
              <label
                for="profile-photo"
                class="border-gray-tertiary/24 flex h-36 w-36 cursor-pointer items-center justify-center rounded-full border border-dashed p-2"
              >
                <template x-if="preview">
                  <img
                    :src="preview"
                    alt="Profile Photo"
                    class="h-full w-full rounded-full object-cover"
                  />
                </template>

                <template x-if="!preview">
                  <div
                    class="flex h-full w-full flex-col items-center justify-center gap-2 rounded-full bg-gray-200"
                  >
                    <svg
                      xmlns="http://www.w3.org/2000/svg"
                      width="24"
                      height="24"
                      viewBox="0 0 24 24"
                      fill="none"
                    >
                      <path
                        d="M3 8C3 8.55 3.45 9 4 9C4.55 9 5 8.55 5 8V6H7C7.55 6 8 5.55 8 5C8 4.45 7.55 4 7 4H5V2C5 1.45 4.55 1 4 1C3.45 1 3 1.45 3 2V4H1C0.45 4 0 4.45 0 5C0 5.55 0.45 6 1 6H3V8Z"
                        fill="#495057"
                      />
                      <circle cx="13" cy="14" r="3" fill="#495057" />
                      <path
                        fill-rule="evenodd"
                        clip-rule="evenodd"
                        d="M17.83 6H21C22.1 6 23 6.9 23 8V20C23 21.1 22.1 22 21 22H5C3.9 22 3 21.1 3 20V9.72C3.3 9.89 3.63 10 4 10C5.1 10 6 9.1 6 8V7H7C8.1 7 9 6.1 9 5C9 4.63 8.89 4.3 8.72 4H15.12C15.68 4 16.22 4.24 16.59 4.65L17.83 6ZM8 14C8 16.76 10.24 19 13 19C15.76 19 18 16.76 18 14C18 11.24 15.76 9 13 9C10.24 9 8 11.24 8 14Z"
                        fill="#495057"
                      />
                    </svg>
                    <span class="text-gray-secondary text-xs">
                      Upload photo
                    </span>
                  </div>
                </template>
              </label>
            </div>
          </div>
          <div class="relative w-full">
            <input
              type="text"
              id="first_name"
              placeholder=" "
              autocomplete="off"
              class="peer focus:border-primary-main focus:ring-primary-main/10 border-gray-tertiary/32 h-12 w-full rounded-lg border px-3.5 text-base focus:ring-4 focus:outline-none"
            />
            <label
              for="first_name"
              class="peer-focus:text-primary-main peer-not-placeholder-shown:text-primary-main text-gray-secondary absolute top-1/2 left-[14px] -translate-y-1/2 bg-white px-1 text-base transition-all duration-300 peer-not-placeholder-shown:top-0 peer-not-placeholder-shown:left-1/2 peer-not-placeholder-shown:-translate-x-1/2 peer-not-placeholder-shown:-translate-y-1/2 peer-not-placeholder-shown:text-base peer-focus:top-0 peer-focus:left-3.5 peer-focus:-translate-y-1/2 peer-focus:text-base"
            >
              First Name
            </label>
          </div>
          <div class="relative w-full">
            <input
              type="text"
              id="last_name"
              placeholder=" "
              autocomplete="off"
              class="peer focus:border-primary-main focus:ring-primary-main/10 border-gray-tertiary/32 h-12 w-full rounded-lg border px-3.5 text-base focus:ring-4 focus:outline-none"
            />
            <label
              for="last_name"
              class="peer-focus:text-primary-main peer-not-placeholder-shown:text-primary-main text-gray-secondary absolute top-1/2 left-[14px] -translate-y-1/2 bg-white px-1 text-base transition-all duration-300 peer-not-placeholder-shown:top-0 peer-not-placeholder-shown:left-1/2 peer-not-placeholder-shown:-translate-x-1/2 peer-not-placeholder-shown:-translate-y-1/2 peer-not-placeholder-shown:text-base peer-focus:top-0 peer-focus:left-3.5 peer-focus:-translate-y-1/2 peer-focus:text-base"
            >
              Last Name
            </label>
          </div>
          <div class="relative w-full">
            <input
              type="text"
              id="phone"
              placeholder=" "
              autocomplete="off"
              class="peer focus:border-primary-main focus:ring-primary-main/10 border-gray-tertiary/32 h-12 w-full rounded-lg border px-3.5 text-base focus:ring-4 focus:outline-none"
            />
            <label
              for="phone"
              class="peer-focus:text-primary-main peer-not-placeholder-shown:text-primary-main text-gray-secondary absolute top-1/2 left-[14px] -translate-y-1/2 bg-white px-1 text-base transition-all duration-300 peer-not-placeholder-shown:top-0 peer-not-placeholder-shown:left-1/2 peer-not-placeholder-shown:-translate-x-1/2 peer-not-placeholder-shown:-translate-y-1/2 peer-not-placeholder-shown:text-base peer-focus:top-0 peer-focus:left-3.5 peer-focus:-translate-y-1/2 peer-focus:text-base"
            >
              Phone Number
            </label>
          </div>
          <div class="relative w-full">
            <input
              type="text"
              id="email"
              placeholder=" "
              autocomplete="off"
              class="peer focus:border-primary-main focus:ring-primary-main/10 border-gray-tertiary/32 h-12 w-full rounded-lg border px-3.5 text-base focus:ring-4 focus:outline-none"
            />
            <label
              for="email"
              class="peer-focus:text-primary-main peer-not-placeholder-shown:text-primary-main text-gray-secondary absolute top-1/2 left-[14px] -translate-y-1/2 bg-white px-1 text-base transition-all duration-300 peer-not-placeholder-shown:top-0 peer-not-placeholder-shown:left-1/2 peer-not-placeholder-shown:-translate-x-1/2 peer-not-placeholder-shown:-translate-y-1/2 peer-not-placeholder-shown:text-base peer-focus:top-0 peer-focus:left-3.5 peer-focus:-translate-y-1/2 peer-focus:text-base"
            >
              Email Address
            </label>
          </div>
        </div>
        <div class="mt-6 flex justify-end">
          <button
            class="bg-primary-main hover:bg-primary-main-dark text-success-light h-12 rounded-lg px-10 py-3 text-base font-medium transition-all duration-200"
          >
            Save
          </button>
        </div>
      </form>
    </div>
  </div>
  <div class="rounded-2xl border border-gray-300">
    <div class="border-b border-gray-300 px-6 py-4">
      <h3 class="text-gray-primary flex items-center gap-2.5 text-lg font-bold">
        Password Change
      </h3>
    </div>
    <div class="p-6">
      <form action="#">
        <div class="grid grid-cols-1 gap-4">
          <div class="relative w-full">
            <input
              type="text"
              id="password"
              placeholder=" "
              autocomplete="off"
              class="peer focus:border-primary-main focus:ring-primary-main/10 border-gray-tertiary/32 h-12 w-full rounded-lg border px-3.5 text-base focus:ring-4 focus:outline-none"
            />
            <label
              for="password"
              class="peer-focus:text-primary-main peer-not-placeholder-shown:text-primary-main text-gray-secondary absolute top-1/2 left-[14px] -translate-y-1/2 bg-white px-1 text-base transition-all duration-300 peer-not-placeholder-shown:top-0 peer-not-placeholder-shown:left-1/2 peer-not-placeholder-shown:-translate-x-1/2 peer-not-placeholder-shown:-translate-y-1/2 peer-not-placeholder-shown:text-base peer-focus:top-0 peer-focus:left-3.5 peer-focus:-translate-y-1/2 peer-focus:text-base"
            >
              Password
            </label>
          </div>
          <div class="relative w-full">
            <input
              type="text"
              id="new-password"
              placeholder=" "
              autocomplete="off"
              class="peer focus:border-primary-main focus:ring-primary-main/10 border-gray-tertiary/32 h-12 w-full rounded-lg border px-3.5 text-base focus:ring-4 focus:outline-none"
            />
            <label
              for="new-password"
              class="peer-focus:text-primary-main peer-not-placeholder-shown:text-primary-main text-gray-secondary absolute top-1/2 left-[14px] -translate-y-1/2 bg-white px-1 text-base transition-all duration-300 peer-not-placeholder-shown:top-0 peer-not-placeholder-shown:left-1/2 peer-not-placeholder-shown:-translate-x-1/2 peer-not-placeholder-shown:-translate-y-1/2 peer-not-placeholder-shown:text-base peer-focus:top-0 peer-focus:left-3.5 peer-focus:-translate-y-1/2 peer-focus:text-base"
            >
              New Password
            </label>
          </div>
          <div class="relative w-full">
            <input
              type="text"
              id="confirm-password"
              placeholder=" "
              autocomplete="off"
              class="peer focus:border-primary-main focus:ring-primary-main/10 border-gray-tertiary/32 h-12 w-full rounded-lg border px-3.5 text-base focus:ring-4 focus:outline-none"
            />
            <label
              for="confirm-password"
              class="peer-focus:text-primary-main peer-not-placeholder-shown:text-primary-main text-gray-secondary absolute top-1/2 left-[14px] -translate-y-1/2 bg-white px-1 text-base transition-all duration-300 peer-not-placeholder-shown:top-0 peer-not-placeholder-shown:left-1/2 peer-not-placeholder-shown:-translate-x-1/2 peer-not-placeholder-shown:-translate-y-1/2 peer-not-placeholder-shown:text-base peer-focus:top-0 peer-focus:left-3.5 peer-focus:-translate-y-1/2 peer-focus:text-base"
            >
              Confirm New Password
            </label>
          </div>
        </div>
        <div class="mt-6 flex justify-end">
          <button
            class="bg-primary-main hover:bg-primary-main-dark text-success-light h-12 rounded-lg px-10 py-3 text-base font-medium transition-all duration-200"
          >
            Save Changes
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
