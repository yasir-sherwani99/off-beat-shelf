<div class="space-y-4 sm:space-y-6">
  <!-- Header / Back Navigation -->
  <div class="flex flex-col gap-6 sm:flex-row sm:items-center">
    <button
      @click="activeTab = 'orders'"
      class="border-gray-tertiary/24 flex size-12 items-center justify-center rounded-lg border"
    >
      <svg
        xmlns="http://www.w3.org/2000/svg"
        width="24"
        height="24"
        viewBox="0 0 24 24"
        fill="none"
      >
        <path
          d="M4 12L20 12"
          stroke="#212529"
          stroke-width="1.5"
          stroke-linecap="round"
          stroke-linejoin="round"
        />
        <path
          d="M8.99996 17C8.99996 17 4.00001 13.3176 4 12C3.99999 10.6824 9 7 9 7"
          stroke="#212529"
          stroke-width="1.5"
          stroke-linecap="round"
          stroke-linejoin="round"
        />
      </svg>
    </button>
    <h3 class="text-gray-primary flex items-center gap-2.5 text-2xl font-bold">
      Order ID : #65937
    </h3>
  </div>

  <!-- Timeline Card Section -->
  <div class="border-gray-tertiary/24 rounded-2xl border bg-white">
    <div class="border-gray-tertiary/24 border-b px-6 py-4">
      <h3 class="text-gray-primary text-xl font-bold">Timeline</h3>
    </div>
    <div class="p-6">
      <div
        class="flex w-full flex-col items-center justify-between lg:flex-row"
      >
        <!-- Step 1: Order Placed -->
        <div
          class="flex w-full shrink-0 flex-col items-center text-center md:w-36"
        >
          <div
            class="bg-primary-main text-success-light flex size-12 items-center justify-center rounded-full transition-all duration-200"
          >
            <svg
              xmlns="http://www.w3.org/2000/svg"
              width="24"
              height="24"
              viewBox="0 0 24 24"
              fill="none"
            >
              <path
                d="M22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22C17.5228 22 22 17.5228 22 12Z"
                stroke="#AAF27F"
                stroke-width="1.5"
              />
              <path
                d="M8 12.75C8 12.75 9.6 13.6625 10.4 15C10.4 15 12.8 9.75 16 8"
                stroke="#AAF27F"
                stroke-width="1.5"
                stroke-linecap="round"
                stroke-linejoin="round"
              />
            </svg>
          </div>
          <span class="text-gray-primary mt-3 text-base font-medium"
            >Order Placed</span
          >
          <span class="text-gray-secondary mt-1 text-xs"
            >Oct 24, 2027 at 2:45 PM</span
          >
        </div>

        <!-- Connector Line 1 (Active) -->
        <div
          class="bg-primary-main my-2 h-8 w-0.5 lg:mx-2 lg:my-0 lg:mb-14 lg:h-0.5 lg:w-full"
        ></div>

        <!-- Step 2: Processing -->
        <div
          class="flex w-full shrink-0 flex-col items-center text-center md:w-36"
        >
          <div
            class="bg-primary-main text-success-light flex size-12 items-center justify-center rounded-full shadow-sm transition-all duration-200"
          >
            <svg
              xmlns="http://www.w3.org/2000/svg"
              width="24"
              height="24"
              viewBox="0 0 24 24"
              fill="none"
            >
              <path
                d="M15.1667 1L15.7646 2.11777C16.1689 2.87347 16.371 3.25131 16.2374 3.41313C16.1037 3.57495 15.6635 3.44426 14.7831 3.18288C13.9029 2.92156 12.9684 2.78095 12 2.78095C6.75329 2.78095 2.5 6.90846 2.5 12C2.5 13.6792 2.96262 15.2535 3.77093 16.6095M8.83333 23L8.23536 21.8822C7.83108 21.1265 7.62894 20.7487 7.7626 20.5869C7.89627 20.425 8.33649 20.5557 9.21689 20.8171C10.0971 21.0784 11.0316 21.219 12 21.219C17.2467 21.219 21.5 17.0915 21.5 12C21.5 10.3208 21.0374 8.74648 20.2291 7.39048"
                stroke="#AAF27F"
                stroke-width="1.5"
                stroke-linecap="round"
                stroke-linejoin="round"
              />
            </svg>
          </div>
          <span class="text-primary-main mt-3 text-base font-medium"
            >Processing</span
          >
          <span class="text-gray-secondary mt-1 text-xs"
            >Oct 24, 2027 at 2:45 PM</span
          >
        </div>

        <!-- Connector Line 2 (Active) -->
        <div
          class="bg-primary-main my-2 h-8 w-0.5 lg:mx-2 lg:my-0 lg:mb-14 lg:h-0.5 lg:w-full"
        ></div>

        <!-- Step 3: Payment -->
        <div
          class="flex w-full shrink-0 flex-col items-center text-center md:w-36"
        >
          <div
            class="text-gray-secondary flex size-12 items-center justify-center rounded-full bg-gray-100 transition-all duration-200"
          >
            <svg
              xmlns="http://www.w3.org/2000/svg"
              width="24"
              height="24"
              viewBox="0 0 24 24"
              fill="none"
            >
              <path
                d="M14 18.5C14 18.5 15 18.5 16 20.5C16 20.5 19.1765 15.5 22 14.5"
                stroke="#495057"
                stroke-width="1.5"
                stroke-linecap="round"
                stroke-linejoin="round"
              />
              <path
                d="M5.5 11.5H5.49102"
                stroke="#495057"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
              />
              <path
                d="M11 19.5H10.5C6.74142 19.5 4.86213 19.5 3.60746 18.5091C3.40678 18.3506 3.22119 18.176 3.0528 17.9871C2 16.8062 2 15.0375 2 11.5C2 7.96252 2 6.19377 3.0528 5.0129C3.22119 4.82403 3.40678 4.64935 3.60746 4.49087C4.86213 3.5 6.74142 3.5 10.5 3.5H13.5C17.2586 3.5 19.1379 3.5 20.3925 4.49087C20.5932 4.64935 20.7788 4.82403 20.9472 5.0129C21.8957 6.07684 21.9897 7.61799 21.999 10.5V11"
                stroke="#495057"
                stroke-width="1.5"
                stroke-linecap="round"
                stroke-linejoin="round"
              />
              <path
                d="M14.5 11.5C14.5 12.8807 13.3807 14 12 14C10.6193 14 9.5 12.8807 9.5 11.5C9.5 10.1193 10.6193 9 12 9C13.3807 9 14.5 10.1193 14.5 11.5Z"
                stroke="#495057"
                stroke-width="1.5"
              />
            </svg>
          </div>
          <span class="text-gray-secondary mt-3 text-base font-medium"
            >Payment</span
          >
          <span class="mt-1 text-xs text-gray-400">--- --- ---</span>
        </div>

        <!-- Connector Line 3 (Inactive) -->
        <div
          class="my-2 h-8 w-0.5 bg-gray-300 lg:mx-2 lg:my-0 lg:mb-14 lg:h-0.5 lg:w-full"
        ></div>

        <!-- Step 4: Packing -->
        <div
          class="flex w-full shrink-0 flex-col items-center text-center md:w-36"
        >
          <div
            class="text-gray-secondary flex size-12 items-center justify-center rounded-full bg-gray-100 transition-all duration-200"
          >
            <svg
              width="24"
              height="24"
              viewBox="0 0 24 24"
              fill="none"
              xmlns="http://www.w3.org/2000/svg"
            >
              <path
                d="M20.198 3L3.802 3C3.05147 3 2.6762 3 2.41637 3.17726C2.28768 3.26505 2.18133 3.38109 2.10567 3.51627C1.9529 3.78921 1.99024 4.15793 2.06493 4.89537C2.18958 6.12624 2.2519 6.74168 2.57823 7.18168C2.74084 7.40095 2.94701 7.58519 3.18414 7.72315C3.65999 8 4.28635 8 5.53908 8L18.4609 8C19.7136 8 20.34 8 20.8159 7.72315C21.053 7.58519 21.2592 7.40095 21.4218 7.18168C21.7481 6.74168 21.8104 6.12624 21.9351 4.89537C22.0098 4.15793 22.0471 3.78921 21.8943 3.51627C21.8187 3.38109 21.7123 3.26505 21.5836 3.17726C21.3238 3 20.9485 3 20.198 3Z"
                stroke="#495057"
                stroke-width="1.5"
                stroke-linecap="round"
                stroke-linejoin="round"
              />
              <path
                d="M3 8L3 13.0408C3 16.7928 3 18.6688 4.17157 19.8344C5.34315 21 7.22876 21 11 21H13C16.7712 21 18.6569 21 19.8284 19.8344C21 18.6688 21 16.7928 21 13.0408V8"
                stroke="#495057"
                stroke-width="1.5"
                stroke-linecap="round"
                stroke-linejoin="round"
              />
              <path
                d="M10 11L14 11"
                stroke="#495057"
                stroke-width="1.5"
                stroke-linecap="round"
              />
            </svg>
          </div>
          <span class="text-gray-secondary mt-3 text-base font-medium"
            >Packing</span
          >
          <span class="mt-1 text-xs text-gray-400">--- --- ---</span>
        </div>

        <!-- Connector Line 4 (Inactive) -->
        <div
          class="my-2 h-8 w-0.5 bg-gray-300 lg:mx-2 lg:my-0 lg:mb-14 lg:h-0.5 lg:w-full"
        ></div>

        <!-- Step 5: Delivering -->
        <div
          class="flex w-full shrink-0 flex-col items-center text-center md:w-36"
        >
          <div
            class="text-gray-secondary flex size-12 items-center justify-center rounded-full bg-gray-100 transition-all duration-200"
          >
            <svg
              xmlns="http://www.w3.org/2000/svg"
              width="24"
              height="24"
              viewBox="0 0 24 24"
              fill="none"
            >
              <path
                d="M12.9 21.0008C12.1636 21.0008 11.4602 20.6937 10.0532 20.0796C8.4111 19.3628 7.15399 18.814 6.28184 18.3008H3M12.9 21.0008C13.6364 21.0008 14.3398 20.6937 15.7468 20.0796C19.2489 18.5509 21 17.7865 21 16.5008L21 7.05078M12.9 21.0008L12.9 11.1008M4.8 7.05078L4.8 9.75078"
                stroke="#495057"
                stroke-width="1.5"
                stroke-linecap="round"
                stroke-linejoin="round"
              />
              <path
                d="M9.59313 9.92224L6.96405 8.65006C5.52122 7.95189 4.7998 7.60281 4.7998 7.05C4.7998 6.49719 5.52122 6.14811 6.96405 5.44994L9.59313 4.17776C11.2158 3.39258 12.0271 3 12.8998 3C13.7725 3 14.5839 3.39258 16.2065 4.17775L18.8356 5.44994C20.2784 6.14811 20.9998 6.49719 20.9998 7.05C20.9998 7.60281 20.2784 7.95189 18.8356 8.65006L16.2065 9.92225C14.5839 10.7074 13.7725 11.1 12.8998 11.1C12.0271 11.1 11.2158 10.7074 9.59313 9.92224Z"
                stroke="#495057"
                stroke-width="1.5"
                stroke-linecap="round"
                stroke-linejoin="round"
              />
              <path
                d="M17.5227 4.8125L8.28027 9.28481"
                stroke="#495057"
                stroke-width="1.5"
                stroke-linecap="round"
                stroke-linejoin="round"
              />
              <path
                d="M3 12.8984L5.7 12.8984"
                stroke="#495057"
                stroke-width="1.5"
                stroke-linecap="round"
                stroke-linejoin="round"
              />
              <path
                d="M3 15.5977L5.7 15.5977"
                stroke="#495057"
                stroke-width="1.5"
                stroke-linecap="round"
                stroke-linejoin="round"
              />
            </svg>
          </div>
          <span class="text-gray-secondary mt-3 text-base font-medium"
            >Delivering</span
          >
          <span class="mt-1 text-xs text-gray-400">--- --- ---</span>
        </div>
      </div>
    </div>
  </div>

  <!-- Address Card -->
  <div class="border-gray-tertiary/24 rounded-2xl border bg-white">
    <div class="border-gray-tertiary/24 border-b px-6 py-4">
      <h3 class="text-gray-primary text-xl font-bold">Shipment Address</h3>
    </div>
    <div class="p-6">
      <div
        class="divide-gray-tertiary/24 grid grid-cols-1 divide-y divide-dashed sm:divide-x sm:divide-y-0 md:grid-cols-2"
      >
        <div class="pb-6 sm:pr-6 sm:pb-0">
          <h4 class="text-primary-main mb-4 text-base font-medium">
            Shipment Address
          </h4>
          <p class="text-gray-secondary mb-2 text-base">Leslie Alexander</p>
          <p class="text-gray-secondary mb-2 text-base">(555) 123-4567</p>
          <p class="text-gray-secondary text-base">yourmail@example.com</p>
        </div>
        <div class="pt-6 sm:pt-0 sm:pl-6">
          <h4 class="text-primary-main mb-4 text-base font-medium">
            Billing Address
          </h4>
          <address
            class="text-gray-secondary text-base leading-6 font-normal not-italic"
          >
            4522 Oakwood Avenue, Suite 200 <br />
            Beverly Hills, CA 90210 <br />
            United States
          </address>
        </div>
      </div>
    </div>
  </div>

  <!-- Order Items -->
  <div class="border-gray-tertiary/24 rounded-2xl border bg-white">
    <div class="border-gray-tertiary/24 border-b px-6 py-4">
      <h3 class="text-gray-primary text-xl font-bold">Order Items</h3>
    </div>
    <div class="p-6">
      <ul class="divide-gray-tertiary/24 divide-y">
        <li class="flex flex-col gap-4 py-4 first:pt-0 last:pb-0 sm:flex-row">
          <div>
            <img
              src="{{ asset('theme/images/user-dashboard/order-details/product-1.webp') }}"
              class="w-full sm:size-30"
              alt=""
            />
          </div>
          <div class="flex-1 space-y-2">
            <div class="flex items-center justify-between gap-1">
              <p class="text-gray-primary line-clamp-1 text-base font-medium">
                Happy Bite Cookies – 300g
              </p>
              <div class="flex items-center gap-3">
                <span class="text-gray-secondary line-through"> $29.99</span>
                <span class="text-gray-primary font-medium">$27.49</span>
              </div>
            </div>
            <div class="flex items-center justify-between gap-1">
              <span class="text-gray-secondary text-sm">Grocery</span>
              <span class="text-gray-secondary text-base">Quantity : 1</span>
            </div>
            <div class="flex items-center justify-between gap-1">
              <span class="text-gray-secondary text-sm"
                >Color: Black, Size: 250 ML</span
              >
              <span
                class="text-warning-dark-main bg-warning-dark/16 inline-flex h-5 items-center justify-center rounded-full px-2 text-xs font-normal"
              >
                Processing
              </span>
            </div>
            <div class="flex items-center">
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="18"
                height="18"
                viewBox="0 0 18 18"
                fill="none"
              >
                <path
                  d="M13.1701 15.7492C13.0501 15.7497 12.9318 15.7214 12.8251 15.6667L9.00009 13.6642L5.17509 15.6667C4.92169 15.7999 4.61453 15.7773 4.38341 15.6083C4.15228 15.4394 4.03751 15.1536 4.08759 14.8717L4.83759 10.6492L1.74759 7.64918C1.55113 7.45313 1.479 7.16461 1.56009 6.89918C1.64877 6.62724 1.8844 6.42943 2.16759 6.38918L6.44259 5.76668L8.32509 1.91918C8.4504 1.66043 8.71259 1.49609 9.00009 1.49609C9.28758 1.49609 9.54977 1.66043 9.67509 1.91918L11.5801 5.75918L15.8551 6.38168C16.1383 6.42193 16.3739 6.61974 16.4626 6.89168C16.5437 7.15711 16.4715 7.44563 16.2751 7.64168L13.1851 10.6417L13.9351 14.8642C13.9898 15.1513 13.8727 15.444 13.6351 15.6142C13.4993 15.7093 13.3357 15.7568 13.1701 15.7492Z"
                  fill="#FFC107"
                />
              </svg>
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="18"
                height="18"
                viewBox="0 0 18 18"
                fill="none"
              >
                <path
                  d="M13.1701 15.7492C13.0501 15.7497 12.9318 15.7214 12.8251 15.6667L9.00009 13.6642L5.17509 15.6667C4.92169 15.7999 4.61453 15.7773 4.38341 15.6083C4.15228 15.4394 4.03751 15.1536 4.08759 14.8717L4.83759 10.6492L1.74759 7.64918C1.55113 7.45313 1.479 7.16461 1.56009 6.89918C1.64877 6.62724 1.8844 6.42943 2.16759 6.38918L6.44259 5.76668L8.32509 1.91918C8.4504 1.66043 8.71259 1.49609 9.00009 1.49609C9.28758 1.49609 9.54977 1.66043 9.67509 1.91918L11.5801 5.75918L15.8551 6.38168C16.1383 6.42193 16.3739 6.61974 16.4626 6.89168C16.5437 7.15711 16.4715 7.44563 16.2751 7.64168L13.1851 10.6417L13.9351 14.8642C13.9898 15.1513 13.8727 15.444 13.6351 15.6142C13.4993 15.7093 13.3357 15.7568 13.1701 15.7492Z"
                  fill="#FFC107"
                />
              </svg>
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="18"
                height="18"
                viewBox="0 0 18 18"
                fill="none"
              >
                <path
                  d="M13.1701 15.7492C13.0501 15.7497 12.9318 15.7214 12.8251 15.6667L9.00009 13.6642L5.17509 15.6667C4.92169 15.7999 4.61453 15.7773 4.38341 15.6083C4.15228 15.4394 4.03751 15.1536 4.08759 14.8717L4.83759 10.6492L1.74759 7.64918C1.55113 7.45313 1.479 7.16461 1.56009 6.89918C1.64877 6.62724 1.8844 6.42943 2.16759 6.38918L6.44259 5.76668L8.32509 1.91918C8.4504 1.66043 8.71259 1.49609 9.00009 1.49609C9.28758 1.49609 9.54977 1.66043 9.67509 1.91918L11.5801 5.75918L15.8551 6.38168C16.1383 6.42193 16.3739 6.61974 16.4626 6.89168C16.5437 7.15711 16.4715 7.44563 16.2751 7.64168L13.1851 10.6417L13.9351 14.8642C13.9898 15.1513 13.8727 15.444 13.6351 15.6142C13.4993 15.7093 13.3357 15.7568 13.1701 15.7492Z"
                  fill="#FFC107"
                />
              </svg>
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="18"
                height="18"
                viewBox="0 0 18 18"
                fill="none"
              >
                <path
                  d="M13.1701 15.7492C13.0501 15.7497 12.9318 15.7214 12.8251 15.6667L9.00009 13.6642L5.17509 15.6667C4.92169 15.7999 4.61453 15.7773 4.38341 15.6083C4.15228 15.4394 4.03751 15.1536 4.08759 14.8717L4.83759 10.6492L1.74759 7.64918C1.55113 7.45313 1.479 7.16461 1.56009 6.89918C1.64877 6.62724 1.8844 6.42943 2.16759 6.38918L6.44259 5.76668L8.32509 1.91918C8.4504 1.66043 8.71259 1.49609 9.00009 1.49609C9.28758 1.49609 9.54977 1.66043 9.67509 1.91918L11.5801 5.75918L15.8551 6.38168C16.1383 6.42193 16.3739 6.61974 16.4626 6.89168C16.5437 7.15711 16.4715 7.44563 16.2751 7.64168L13.1851 10.6417L13.9351 14.8642C13.9898 15.1513 13.8727 15.444 13.6351 15.6142C13.4993 15.7093 13.3357 15.7568 13.1701 15.7492Z"
                  fill="#FFC107"
                />
              </svg>
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="18"
                height="18"
                viewBox="0 0 18 18"
                fill="none"
              >
                <g opacity="0.48">
                  <path
                    d="M13.1701 15.7492C13.0501 15.7497 12.9318 15.7214 12.8251 15.6667L9.00009 13.6642L5.17509 15.6667C4.92169 15.7999 4.61453 15.7773 4.38341 15.6083C4.15228 15.4394 4.03751 15.1536 4.08759 14.8717L4.83759 10.6492L1.74759 7.64918C1.55113 7.45313 1.479 7.16461 1.56009 6.89918C1.64877 6.62724 1.8844 6.42943 2.16759 6.38918L6.44259 5.76668L8.32509 1.91918C8.4504 1.66043 8.71259 1.49609 9.00009 1.49609C9.28758 1.49609 9.54977 1.66043 9.67509 1.91918L11.5801 5.75918L15.8551 6.38168C16.1383 6.42193 16.3739 6.61974 16.4626 6.89168C16.5437 7.15711 16.4715 7.44563 16.2751 7.64168L13.1851 10.6417L13.9351 14.8642C13.9898 15.1513 13.8727 15.444 13.6351 15.6142C13.4993 15.7093 13.3357 15.7568 13.1701 15.7492Z"
                    fill="#919EAB"
                  />
                </g>
              </svg>
              <span class="text-gray-secondary ml-1 inline-block text-sm">
                (189)</span
              >
            </div>
          </div>
        </li>
        <li class="flex flex-col gap-4 py-4 first:pt-0 last:pb-0 sm:flex-row">
          <div>
            <img
               src="{{ asset('theme/images/user-dashboard/order-details/product-2.webp') }}"
              class="w-full sm:size-30"
              alt=""
            />
          </div>
          <div class="flex-1 space-y-2">
            <div class="flex items-center justify-between gap-1">
              <p class="text-gray-primary line-clamp-1 text-base font-medium">
                FarmRoot Potatoes – 1kg
              </p>
              <div class="flex items-center gap-3">
                <span class="text-gray-secondary line-through"> $29.99</span>
                <span class="text-gray-primary font-medium">$27.49</span>
              </div>
            </div>
            <div class="flex items-center justify-between gap-1">
              <span class="text-gray-secondary text-sm">Grocery</span>
              <span class="text-gray-secondary text-base">Quantity : 1</span>
            </div>
            <div class="flex items-center justify-between gap-1">
              <span class="text-gray-secondary text-sm"
                >Color: Black, Size: 250 ML</span
              >
              <span
                class="text-warning-dark-main bg-warning-dark/16 inline-flex h-5 items-center justify-center rounded-full px-2 text-xs font-normal"
              >
                Processing
              </span>
            </div>
            <div class="flex items-center">
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="18"
                height="18"
                viewBox="0 0 18 18"
                fill="none"
              >
                <path
                  d="M13.1701 15.7492C13.0501 15.7497 12.9318 15.7214 12.8251 15.6667L9.00009 13.6642L5.17509 15.6667C4.92169 15.7999 4.61453 15.7773 4.38341 15.6083C4.15228 15.4394 4.03751 15.1536 4.08759 14.8717L4.83759 10.6492L1.74759 7.64918C1.55113 7.45313 1.479 7.16461 1.56009 6.89918C1.64877 6.62724 1.8844 6.42943 2.16759 6.38918L6.44259 5.76668L8.32509 1.91918C8.4504 1.66043 8.71259 1.49609 9.00009 1.49609C9.28758 1.49609 9.54977 1.66043 9.67509 1.91918L11.5801 5.75918L15.8551 6.38168C16.1383 6.42193 16.3739 6.61974 16.4626 6.89168C16.5437 7.15711 16.4715 7.44563 16.2751 7.64168L13.1851 10.6417L13.9351 14.8642C13.9898 15.1513 13.8727 15.444 13.6351 15.6142C13.4993 15.7093 13.3357 15.7568 13.1701 15.7492Z"
                  fill="#FFC107"
                />
              </svg>
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="18"
                height="18"
                viewBox="0 0 18 18"
                fill="none"
              >
                <path
                  d="M13.1701 15.7492C13.0501 15.7497 12.9318 15.7214 12.8251 15.6667L9.00009 13.6642L5.17509 15.6667C4.92169 15.7999 4.61453 15.7773 4.38341 15.6083C4.15228 15.4394 4.03751 15.1536 4.08759 14.8717L4.83759 10.6492L1.74759 7.64918C1.55113 7.45313 1.479 7.16461 1.56009 6.89918C1.64877 6.62724 1.8844 6.42943 2.16759 6.38918L6.44259 5.76668L8.32509 1.91918C8.4504 1.66043 8.71259 1.49609 9.00009 1.49609C9.28758 1.49609 9.54977 1.66043 9.67509 1.91918L11.5801 5.75918L15.8551 6.38168C16.1383 6.42193 16.3739 6.61974 16.4626 6.89168C16.5437 7.15711 16.4715 7.44563 16.2751 7.64168L13.1851 10.6417L13.9351 14.8642C13.9898 15.1513 13.8727 15.444 13.6351 15.6142C13.4993 15.7093 13.3357 15.7568 13.1701 15.7492Z"
                  fill="#FFC107"
                />
              </svg>
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="18"
                height="18"
                viewBox="0 0 18 18"
                fill="none"
              >
                <path
                  d="M13.1701 15.7492C13.0501 15.7497 12.9318 15.7214 12.8251 15.6667L9.00009 13.6642L5.17509 15.6667C4.92169 15.7999 4.61453 15.7773 4.38341 15.6083C4.15228 15.4394 4.03751 15.1536 4.08759 14.8717L4.83759 10.6492L1.74759 7.64918C1.55113 7.45313 1.479 7.16461 1.56009 6.89918C1.64877 6.62724 1.8844 6.42943 2.16759 6.38918L6.44259 5.76668L8.32509 1.91918C8.4504 1.66043 8.71259 1.49609 9.00009 1.49609C9.28758 1.49609 9.54977 1.66043 9.67509 1.91918L11.5801 5.75918L15.8551 6.38168C16.1383 6.42193 16.3739 6.61974 16.4626 6.89168C16.5437 7.15711 16.4715 7.44563 16.2751 7.64168L13.1851 10.6417L13.9351 14.8642C13.9898 15.1513 13.8727 15.444 13.6351 15.6142C13.4993 15.7093 13.3357 15.7568 13.1701 15.7492Z"
                  fill="#FFC107"
                />
              </svg>
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="18"
                height="18"
                viewBox="0 0 18 18"
                fill="none"
              >
                <path
                  d="M13.1701 15.7492C13.0501 15.7497 12.9318 15.7214 12.8251 15.6667L9.00009 13.6642L5.17509 15.6667C4.92169 15.7999 4.61453 15.7773 4.38341 15.6083C4.15228 15.4394 4.03751 15.1536 4.08759 14.8717L4.83759 10.6492L1.74759 7.64918C1.55113 7.45313 1.479 7.16461 1.56009 6.89918C1.64877 6.62724 1.8844 6.42943 2.16759 6.38918L6.44259 5.76668L8.32509 1.91918C8.4504 1.66043 8.71259 1.49609 9.00009 1.49609C9.28758 1.49609 9.54977 1.66043 9.67509 1.91918L11.5801 5.75918L15.8551 6.38168C16.1383 6.42193 16.3739 6.61974 16.4626 6.89168C16.5437 7.15711 16.4715 7.44563 16.2751 7.64168L13.1851 10.6417L13.9351 14.8642C13.9898 15.1513 13.8727 15.444 13.6351 15.6142C13.4993 15.7093 13.3357 15.7568 13.1701 15.7492Z"
                  fill="#FFC107"
                />
              </svg>
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="18"
                height="18"
                viewBox="0 0 18 18"
                fill="none"
              >
                <g opacity="0.48">
                  <path
                    d="M13.1701 15.7492C13.0501 15.7497 12.9318 15.7214 12.8251 15.6667L9.00009 13.6642L5.17509 15.6667C4.92169 15.7999 4.61453 15.7773 4.38341 15.6083C4.15228 15.4394 4.03751 15.1536 4.08759 14.8717L4.83759 10.6492L1.74759 7.64918C1.55113 7.45313 1.479 7.16461 1.56009 6.89918C1.64877 6.62724 1.8844 6.42943 2.16759 6.38918L6.44259 5.76668L8.32509 1.91918C8.4504 1.66043 8.71259 1.49609 9.00009 1.49609C9.28758 1.49609 9.54977 1.66043 9.67509 1.91918L11.5801 5.75918L15.8551 6.38168C16.1383 6.42193 16.3739 6.61974 16.4626 6.89168C16.5437 7.15711 16.4715 7.44563 16.2751 7.64168L13.1851 10.6417L13.9351 14.8642C13.9898 15.1513 13.8727 15.444 13.6351 15.6142C13.4993 15.7093 13.3357 15.7568 13.1701 15.7492Z"
                    fill="#919EAB"
                  />
                </g>
              </svg>
              <span class="text-gray-secondary ml-1 inline-block text-sm">
                (189)</span
              >
            </div>
          </div>
        </li>
        <li class="flex flex-col gap-4 py-4 first:pt-0 last:pb-0 sm:flex-row">
          <div>
            <img
              src="{{ asset('theme/images/user-dashboard/order-details/product-3.webp') }}"
              class="w-full sm:size-30"
              alt=""
            />
          </div>
          <div class="flex-1 space-y-2">
            <div class="flex items-center justify-between gap-1">
              <p class="text-gray-primary line-clamp-1 text-base font-medium">
                TasteLine Spices Mix – 100g
              </p>
              <div class="flex items-center gap-3">
                <span class="text-gray-secondary line-through"> $29.99</span>
                <span class="text-gray-primary font-medium">$27.49</span>
              </div>
            </div>
            <div class="flex items-center justify-between gap-1">
              <span class="text-gray-secondary text-sm">Grocery</span>
              <span class="text-gray-secondary text-base">Quantity : 1</span>
            </div>
            <div class="flex items-center justify-between gap-1">
              <span class="text-gray-secondary text-sm"
                >Color: Black, Size: 250 ML</span
              >
              <span
                class="text-warning-dark-main bg-warning-dark/16 inline-flex h-5 items-center justify-center rounded-full px-2 text-xs font-normal"
              >
                Processing
              </span>
            </div>
            <div class="flex items-center">
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="18"
                height="18"
                viewBox="0 0 18 18"
                fill="none"
              >
                <path
                  d="M13.1701 15.7492C13.0501 15.7497 12.9318 15.7214 12.8251 15.6667L9.00009 13.6642L5.17509 15.6667C4.92169 15.7999 4.61453 15.7773 4.38341 15.6083C4.15228 15.4394 4.03751 15.1536 4.08759 14.8717L4.83759 10.6492L1.74759 7.64918C1.55113 7.45313 1.479 7.16461 1.56009 6.89918C1.64877 6.62724 1.8844 6.42943 2.16759 6.38918L6.44259 5.76668L8.32509 1.91918C8.4504 1.66043 8.71259 1.49609 9.00009 1.49609C9.28758 1.49609 9.54977 1.66043 9.67509 1.91918L11.5801 5.75918L15.8551 6.38168C16.1383 6.42193 16.3739 6.61974 16.4626 6.89168C16.5437 7.15711 16.4715 7.44563 16.2751 7.64168L13.1851 10.6417L13.9351 14.8642C13.9898 15.1513 13.8727 15.444 13.6351 15.6142C13.4993 15.7093 13.3357 15.7568 13.1701 15.7492Z"
                  fill="#FFC107"
                />
              </svg>
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="18"
                height="18"
                viewBox="0 0 18 18"
                fill="none"
              >
                <path
                  d="M13.1701 15.7492C13.0501 15.7497 12.9318 15.7214 12.8251 15.6667L9.00009 13.6642L5.17509 15.6667C4.92169 15.7999 4.61453 15.7773 4.38341 15.6083C4.15228 15.4394 4.03751 15.1536 4.08759 14.8717L4.83759 10.6492L1.74759 7.64918C1.55113 7.45313 1.479 7.16461 1.56009 6.89918C1.64877 6.62724 1.8844 6.42943 2.16759 6.38918L6.44259 5.76668L8.32509 1.91918C8.4504 1.66043 8.71259 1.49609 9.00009 1.49609C9.28758 1.49609 9.54977 1.66043 9.67509 1.91918L11.5801 5.75918L15.8551 6.38168C16.1383 6.42193 16.3739 6.61974 16.4626 6.89168C16.5437 7.15711 16.4715 7.44563 16.2751 7.64168L13.1851 10.6417L13.9351 14.8642C13.9898 15.1513 13.8727 15.444 13.6351 15.6142C13.4993 15.7093 13.3357 15.7568 13.1701 15.7492Z"
                  fill="#FFC107"
                />
              </svg>
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="18"
                height="18"
                viewBox="0 0 18 18"
                fill="none"
              >
                <path
                  d="M13.1701 15.7492C13.0501 15.7497 12.9318 15.7214 12.8251 15.6667L9.00009 13.6642L5.17509 15.6667C4.92169 15.7999 4.61453 15.7773 4.38341 15.6083C4.15228 15.4394 4.03751 15.1536 4.08759 14.8717L4.83759 10.6492L1.74759 7.64918C1.55113 7.45313 1.479 7.16461 1.56009 6.89918C1.64877 6.62724 1.8844 6.42943 2.16759 6.38918L6.44259 5.76668L8.32509 1.91918C8.4504 1.66043 8.71259 1.49609 9.00009 1.49609C9.28758 1.49609 9.54977 1.66043 9.67509 1.91918L11.5801 5.75918L15.8551 6.38168C16.1383 6.42193 16.3739 6.61974 16.4626 6.89168C16.5437 7.15711 16.4715 7.44563 16.2751 7.64168L13.1851 10.6417L13.9351 14.8642C13.9898 15.1513 13.8727 15.444 13.6351 15.6142C13.4993 15.7093 13.3357 15.7568 13.1701 15.7492Z"
                  fill="#FFC107"
                />
              </svg>
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="18"
                height="18"
                viewBox="0 0 18 18"
                fill="none"
              >
                <path
                  d="M13.1701 15.7492C13.0501 15.7497 12.9318 15.7214 12.8251 15.6667L9.00009 13.6642L5.17509 15.6667C4.92169 15.7999 4.61453 15.7773 4.38341 15.6083C4.15228 15.4394 4.03751 15.1536 4.08759 14.8717L4.83759 10.6492L1.74759 7.64918C1.55113 7.45313 1.479 7.16461 1.56009 6.89918C1.64877 6.62724 1.8844 6.42943 2.16759 6.38918L6.44259 5.76668L8.32509 1.91918C8.4504 1.66043 8.71259 1.49609 9.00009 1.49609C9.28758 1.49609 9.54977 1.66043 9.67509 1.91918L11.5801 5.75918L15.8551 6.38168C16.1383 6.42193 16.3739 6.61974 16.4626 6.89168C16.5437 7.15711 16.4715 7.44563 16.2751 7.64168L13.1851 10.6417L13.9351 14.8642C13.9898 15.1513 13.8727 15.444 13.6351 15.6142C13.4993 15.7093 13.3357 15.7568 13.1701 15.7492Z"
                  fill="#FFC107"
                />
              </svg>
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="18"
                height="18"
                viewBox="0 0 18 18"
                fill="none"
              >
                <g opacity="0.48">
                  <path
                    d="M13.1701 15.7492C13.0501 15.7497 12.9318 15.7214 12.8251 15.6667L9.00009 13.6642L5.17509 15.6667C4.92169 15.7999 4.61453 15.7773 4.38341 15.6083C4.15228 15.4394 4.03751 15.1536 4.08759 14.8717L4.83759 10.6492L1.74759 7.64918C1.55113 7.45313 1.479 7.16461 1.56009 6.89918C1.64877 6.62724 1.8844 6.42943 2.16759 6.38918L6.44259 5.76668L8.32509 1.91918C8.4504 1.66043 8.71259 1.49609 9.00009 1.49609C9.28758 1.49609 9.54977 1.66043 9.67509 1.91918L11.5801 5.75918L15.8551 6.38168C16.1383 6.42193 16.3739 6.61974 16.4626 6.89168C16.5437 7.15711 16.4715 7.44563 16.2751 7.64168L13.1851 10.6417L13.9351 14.8642C13.9898 15.1513 13.8727 15.444 13.6351 15.6142C13.4993 15.7093 13.3357 15.7568 13.1701 15.7492Z"
                    fill="#919EAB"
                  />
                </g>
              </svg>
              <span class="text-gray-secondary ml-1 inline-block text-sm">
                (189)</span
              >
            </div>
          </div>
        </li>
      </ul>
    </div>
  </div>

  <!-- Order Information -->
  <div class="border-gray-tertiary/24 rounded-2xl border bg-white">
    <div class="border-gray-tertiary/24 border-b px-6 py-4">
      <h3 class="text-gray-primary text-xl font-bold">Order Information</h3>
    </div>
    <div class="p-6">
      <ul class="space-y-5">
        <li class="flex items-center justify-between">
          <span class="text-gray-secondary text-base">Order</span>
          <span class="text-gray-primary text-base">#65937</span>
        </li>
        <li class="flex items-center justify-between">
          <span class="text-gray-secondary text-base">Order At</span>
          <span class="text-gray-primary text-base">01 Jul, 2026</span>
        </li>
        <li class="flex items-center justify-between">
          <span class="text-gray-secondary text-base">Subtotal (MRP)</span>
          <span class="text-gray-primary text-base">$19</span>
        </li>
        <li class="flex items-center justify-between">
          <span class="text-gray-secondary text-base">Discount Applied</span>
          <span class="text-error-dark text-base">-$1.15</span>
        </li>
        <li class="flex items-center justify-between">
          <span class="text-gray-secondary text-base">Rounding Off</span>
          <span class="text-error-dark text-base">-$0.33</span>
        </li>
        <li class="flex items-center justify-between">
          <span class="text-gray-secondary text-base">Delivery Charge</span>
          <span class="text-success-dark-main text-base">-$0.33</span>
        </li>
        <li
          class="border-gray-tertiary/24 flex items-center justify-between border-y py-5"
        >
          <span class="text-gray-primary text-xl font-bold"
            >Amount Payable</span
          >
          <span class="text-gray-primary text-xl font-bold">$40.00</span>
        </li>
      </ul>
      <div class="mt-6 flex flex-col justify-end gap-6 sm:flex-row">
        <button
          class="text-error-dark border-error-light/48 hover:bg-error-dark flex shrink-0 items-center justify-center rounded-lg border px-5 py-3 text-base font-medium transition hover:text-white"
        >
          Cancel Order
        </button>
        <button
          class="text-primary-main hover:bg-primary-main hover:text-success-light border-primary-main/48 flex shrink-0 items-center gap-2 rounded-lg border px-5 py-3 text-base font-medium transition-all"
        >
          <svg
            xmlns="http://www.w3.org/2000/svg"
            width="24"
            height="24"
            viewBox="0 0 24 24"
            fill="none"
          >
            <circle
              cx="12"
              cy="12"
              r="10"
              stroke="currentColor"
              stroke-width="1.5"
            />
            <path
              d="M12 16L12 8M14.5 13.5C14.0085 14.0057 12.7002 16 12 16C11.2998 16 9.99153 14.0057 9.5 13.5"
              stroke="currentColor"
              stroke-width="1.5"
              stroke-linecap="round"
              stroke-linejoin="round"
            />
          </svg>
          Download your invoice
        </button>
      </div>
    </div>
  </div>
</div>
