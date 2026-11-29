<div>
    <main>
      <div x-data="{ activeTab: 'dashboard', isLogoutModalOpen: false }">
        <section class="py-12">
          <div class="custom-container">
            <div class="grid grid-cols-1 gap-6 xl:grid-cols-12">
              <aside class="xl:col-span-3">
                <div class="rounded-2xl border border-gray-300 p-4">
                  <ul class="space-y-1">
                    <!-- Dashboard -->
                    <li>
                      <button
                        @click="activeTab = 'dashboard'"
                        :class="activeTab === 'dashboard' ? 'bg-primary-main text-success-light' : 'text-gray-secondary hover:bg-primary-main hover:text-success-light'"
                        class="flex w-full cursor-pointer items-center gap-4 rounded-lg p-4 text-base font-medium transition-all duration-300"
                      >
                        <svg
                          xmlns="http://www.w3.org/2000/svg"
                          width="24"
                          height="24"
                          viewBox="0 0 24 24"
                          fill="none"
                        >
                          <path
                            d="M2 18C2 16.4596 2 15.6893 2.34673 15.1235C2.54074 14.8069 2.80693 14.5407 3.12353 14.3467C3.68934 14 4.45956 14 6 14C7.54044 14 8.31066 14 8.87647 14.3467C9.19307 14.5407 9.45926 14.8069 9.65327 15.1235C10 15.6893 10 16.4596 10 18C10 19.5404 10 20.3107 9.65327 20.8765C9.45926 21.1931 9.19307 21.4593 8.87647 21.6533C8.31066 22 7.54044 22 6 22C4.45956 22 3.68934 22 3.12353 21.6533C2.80693 21.4593 2.54074 21.1931 2.34673 20.8765C2 20.3107 2 19.5404 2 18Z"
                            stroke="currentColor"
                            stroke-width="1.5"
                          />
                          <path
                            d="M14 18C14 16.4596 14 15.6893 14.3467 15.1235C14.5407 14.8069 14.8069 14.5407 15.1235 14.3467C15.6893 14 16.4596 14 18 14C19.5404 14 20.3107 14 20.8765 14.3467C21.1931 14.5407 21.4593 14.8069 21.6533 15.1235C22 15.6893 22 16.4596 22 18C22 19.5404 22 20.3107 21.6533 20.8765C21.4593 21.1931 21.1931 21.4593 20.8765 21.6533C20.3107 22 19.5404 22 18 22C16.4596 22 15.6893 22 15.1235 21.6533C14.8069 21.4593 14.5407 21.1931 14.3467 20.8765C14 20.3107 14 19.5404 14 18Z"
                            stroke="currentColor"
                            stroke-width="1.5"
                          />
                          <path
                            d="M2 6C2 4.45956 2 3.68934 2.34673 3.12353C2.54074 2.80693 2.80693 2.54074 3.12353 2.34673C3.68934 2 4.45956 2 6 2C7.54044 2 8.31066 2 8.87647 2.34673C9.19307 2.54074 9.45926 2.80693 9.65327 3.12353C10 3.68934 10 4.45956 10 6C10 7.54044 10 8.31066 9.65327 8.87647C9.45926 9.19307 9.19307 9.45926 8.87647 9.65327C8.31066 10 7.54044 10 6 10C4.45956 10 3.68934 10 3.12353 9.65327C2.80693 9.45926 2.54074 9.19307 2.34673 8.87647C2 8.31066 2 7.54044 2 6Z"
                            stroke="currentColor"
                            stroke-width="1.5"
                          />
                          <path
                            d="M14 6C14 4.45956 14 3.68934 14.3467 3.12353C14.5407 2.80693 14.8069 2.54074 15.1235 2.34673C15.6893 2 16.4596 2 18 2C19.5404 2 20.3107 2 20.8765 2.34673C21.1931 2.54074 21.4593 2.80693 21.6533 3.12353C22 3.68934 22 4.45956 22 6C22 7.54044 22 8.31066 21.6533 8.87647C21.4593 9.19307 21.1931 9.45926 20.8765 9.65327C20.3107 10 19.5404 10 18 10C16.4596 10 15.6893 10 15.1235 9.65327C14.8069 9.45926 14.5407 9.19307 14.3467 8.87647C14 8.31066 14 7.54044 14 6Z"
                            stroke="currentColor"
                            stroke-width="1.5"
                          />
                        </svg>
                        Dashboard
                      </button>
                    </li>
                    <!-- Orders -->
                    <li>
                      <button
                        @click="activeTab = 'orders'"
                        :class="activeTab === 'orders' || activeTab === 'order-details' ? 'bg-primary-main text-success-light' : 'text-gray-secondary hover:bg-primary-main hover:text-success-light'"
                        class="flex w-full cursor-pointer items-center gap-4 rounded-lg p-4 text-base font-medium transition-all duration-300"
                      >
                        <svg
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
                          <path
                            d="M12 8L12 2"
                            stroke="currentColor"
                            stroke-width="1.5"
                          />
                          <path
                            d="M9 12L15 12"
                            stroke="currentColor"
                            stroke-width="1.5"
                          />
                        </svg>
                        Orders
                      </button>
                    </li>
                    <!-- Wishlist -->
                    <li>
                      <button
                        @click="activeTab = 'wishlist'"
                        :class="activeTab === 'wishlist' ? 'bg-primary-main text-success-light' : 'text-gray-secondary hover:bg-primary-main hover:text-success-light'"
                        class="flex w-full cursor-pointer items-center gap-4 rounded-lg p-4 text-base font-medium transition-all duration-300"
                      >
                        <svg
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
                        Wishlist
                      </button>
                    </li>
                    <!-- Address -->
                    <li>
                      <button
                        @click="activeTab = 'address'"
                        :class="activeTab === 'address' || activeTab === 'add-address' || activeTab === 'edit-address' ? 'bg-primary-main text-success-light' : 'text-gray-secondary hover:bg-primary-main hover:text-success-light'"
                        class="flex w-full cursor-pointer items-center gap-4 rounded-lg p-4 text-base font-medium transition-all duration-300"
                      >
                        <svg
                          xmlns="http://www.w3.org/2000/svg"
                          width="24"
                          height="24"
                          viewBox="0 0 24 24"
                          fill="none"
                        >
                          <path
                            d="M13.6177 21.367C13.1841 21.773 12.6044 22 12.0011 22C11.3978 22 10.8182 21.773 10.3845 21.367C6.41302 17.626 1.09076 13.4469 3.68627 7.37966C5.08963 4.09916 8.45834 2 12.0011 2C15.5439 2 18.9126 4.09916 20.316 7.37966C22.9082 13.4393 17.599 17.6389 13.6177 21.367Z"
                            stroke="currentColor"
                            stroke-width="1.5"
                          />
                          <path
                            d="M15.5 11C15.5 12.933 13.933 14.5 12 14.5C10.067 14.5 8.5 12.933 8.5 11C8.5 9.067 10.067 7.5 12 7.5C13.933 7.5 15.5 9.067 15.5 11Z"
                            stroke="currentColor"
                            stroke-width="1.5"
                          />
                        </svg>
                        Address
                      </button>
                    </li>
                    <!-- Account Settings -->
                    <li>
                      <button
                        @click="activeTab = 'account'"
                        :class="activeTab === 'account' ? 'bg-primary-main text-success-light' : 'text-gray-secondary hover:bg-primary-main hover:text-success-light'"
                        class="flex w-full cursor-pointer items-center gap-4 rounded-lg p-4 text-base font-medium transition-all duration-300"
                      >
                        <svg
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
                        My Account
                      </button>
                    </li>
                    <!-- Logout (Redirect or Logic) -->
                    <li>
                      <button
                        @click="isLogoutModalOpen = true"
                        class="text-gray-secondary hover:bg-error-dark flex w-full cursor-pointer items-center gap-4 rounded-lg p-4 text-base font-medium transition-all duration-300 hover:text-white"
                      >
                        <svg
                          xmlns="http://www.w3.org/2000/svg"
                          width="24"
                          height="24"
                          viewBox="0 0 24 24"
                          fill="none"
                        >
                          <path
                            d="M14 3.09502C13.543 3.03241 13.0755 3 12.6 3C7.29807 3 3 7.02944 3 12C3 16.9706 7.29807 21 12.6 21C13.0755 21 13.543 20.9676 14 20.905"
                            stroke="currentColor"
                            stroke-width="1.5"
                            stroke-linecap="round"
                          />
                          <path
                            d="M13.5 14.5C12.9943 14.0085 11 12.7002 11 12M13.5 9.5C12.9943 9.99153 11 11.2998 11 12M11 12L21 12"
                            stroke="currentColor"
                            stroke-width="1.5"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                          />
                        </svg>
                        Logout
                      </button>
                    </li>
                  </ul>
                </div>
              </aside>
              <div class="xl:col-span-9">
                <!-- Orders History Tab -->
                <div
                  x-show="activeTab === 'orders' || activeTab === 'dashboard'"
                >
                    @include('partials.user-dashboard.order-history')
                </div>

                <!-- Order Details Tab -->
                <div
                  x-show="activeTab === 'order-details'"
                  style="display: none"
                >
                    @include('partials.user-dashboard.order-details')
                </div>

                <!-- Wishlist Tab -->
                <div x-show="activeTab === 'wishlist'" style="display: none">
                    @include('partials.user-dashboard.wishlist-table')
                </div>

                <!-- Address Tab -->
                <div x-show="activeTab === 'address'" style="display: none">
                    @include('partials.user-dashboard.address')
                </div>
                <!-- Add Address Tab -->
                <div x-show="activeTab === 'add-address'" style="display: none">
                    @include('partials.user-dashboard.add-address')
                </div>
                <!-- Edit Address Tab -->
                <div
                  x-show="activeTab === 'edit-address'"
                  style="display: none"
                >
                    @include('partials.user-dashboard.edit-address')
                </div>

                <!-- Wishlist Tab -->
                <div x-show="activeTab === 'account'" style="display: none">
                    @include('partials.user-dashboard.my-account')
                </div>
              </div>
            </div>
          </div>
        </section>

        <!-- Logout Modal -->
        <div
          x-show="isLogoutModalOpen"
          class="fixed inset-0 z-50 flex items-center justify-center p-4"
          x-cloak
        >
          <!-- Backdrop -->
          <div
            x-show="isLogoutModalOpen"
            x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            @click="isLogoutModalOpen = false"
            class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm"
          ></div>

          <!-- Modal Content -->
          <div
            x-show="isLogoutModalOpen"
            x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="relative w-full max-w-lg overflow-hidden rounded-2xl bg-white p-10"
          >
            <div class="mb-8 text-center">
              <div class="mx-auto mb-6 flex w-55 items-center justify-center">
                <img
                  src="{{ asset('theme/images/vendor-dashboard/log-out.webp') }}"
                  class="w-full"
                  alt=""
                />
              </div>
              <h3 class="text-gray-primary text-xl font-bold">
                Logout Confirmation
              </h3>
              <p class="text-gray-secondary mt-2">
                Are you sure you want to log out of your account? You will need
                to login again to access your dashboard.
              </p>
            </div>
            <div class="flex gap-4">
              <button
                @click="isLogoutModalOpen = false"
                class="text-gray-primary border-gray-tertiary/32 flex-1 rounded-lg border px-5 py-3 text-base font-semibold transition-colors hover:bg-gray-50"
              >
                Cancel
              </button>
              <button
                @click="isLogoutModalOpen = false; window.location.href='index.html'"
                class="bg-warning-dark text-gray-primary flex-1 rounded-lg py-3 text-base font-semibold shadow-[0_8px_16px_0_rgba(255,193,7,0.24)] transition-colors"
              >
                Logout
              </button>
            </div>
          </div>
        </div>
      </div>

      @include('partials.layout.footer-top-1')
    </main>
</div>
