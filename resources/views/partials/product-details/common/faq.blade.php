<div class="overflow-hidden rounded-2xl border border-gray-300">
  <div class="border-b border-gray-300 px-4 py-4 sm:px-6">
    <h4 class="text-gray-primary text-xl font-bold">Questions</h4>
  </div>
  <div class="p-6">
    <div class="space-y-5 xl:space-y-8" x-data="{ activeAccordion: 1 }">
      <!-- Item 1 -->
      <div
        class="rounded-2xl border p-6 transition-colors duration-300"
        :class="activeAccordion === 1 ? 'border-primary-main' : 'border-gray-300'"
      >
        <button
          @click="activeAccordion = activeAccordion === 1 ? null : 1"
          class="flex w-full items-center justify-between text-left"
        >
          <span class="text-gray-primary text-base font-bold md:text-lg"
            >What payment options do you offer?</span
          >
          <span
            class="text-gray-primary transition-transform duration-300"
            :class="activeAccordion === 1 ? 'rotate-180' : ''"
          >
            <svg
              xmlns="http://www.w3.org/2000/svg"
              width="24"
              height="24"
              viewBox="0 0 24 24"
              fill="none"
            >
              <path
                d="M6 9L11.2929 14.2929C11.6262 14.6262 11.7929 14.7929 12 14.7929C12.2071 14.7929 12.3738 14.6262 12.7071 14.2929L18 9"
                stroke="#212529"
                stroke-width="1.5"
                stroke-linecap="round"
                stroke-linejoin="round"
              />
            </svg>
          </span>
        </button>
        <div
          class="mt-2 max-w-[1062px]"
          x-show="activeAccordion === 1"
          x-collapse
        >
          <p class="text-gray-secondary text-sm leading-6 md:text-base">
            Our mission is to deliver a seamless shopping experience with a
            curated selection of high-quality products designed to meet all your
            needs, always prioritizing customer satisfaction.
          </p>
        </div>
      </div>

      <!-- Item 2 -->
      <div
        class="rounded-2xl border p-6 transition-colors duration-300"
        :class="activeAccordion === 2 ? 'border-primary-main' : 'border-gray-300'"
      >
        <button
          @click="activeAccordion = activeAccordion === 2 ? null : 2"
          class="flex w-full items-center justify-between text-left"
        >
          <span class="text-gray-primary text-base font-bold md:text-lg"
            >How does your return policy work?</span
          >
          <span
            class="text-gray-primary transition-transform duration-300"
            :class="activeAccordion === 2 ? 'rotate-180' : ''"
          >
            <svg
              xmlns="http://www.w3.org/2000/svg"
              width="24"
              height="24"
              viewBox="0 0 24 24"
              fill="none"
            >
              <path
                d="M6 9L11.2929 14.2929C11.6262 14.6262 11.7929 14.7929 12 14.7929C12.2071 14.7929 12.3738 14.6262 12.7071 14.2929L18 9"
                stroke="#212529"
                stroke-width="1.5"
                stroke-linecap="round"
                stroke-linejoin="round"
              />
            </svg>
          </span>
        </button>
        <div
          class="mt-2 max-w-[1062px]"
          x-show="activeAccordion === 2"
          x-collapse
        >
          <p class="text-gray-secondary text-sm leading-6 md:text-base">
            You can return most items within 30 days of delivery for a full
            refund. Items must be in their original condition and packaging.
          </p>
        </div>
      </div>

      <!-- Item 3 -->
      <div
        class="rounded-2xl border p-6 transition-colors duration-300"
        :class="activeAccordion === 3 ? 'border-primary-main' : 'border-gray-300'"
      >
        <button
          @click="activeAccordion = activeAccordion === 3 ? null : 3"
          class="flex w-full items-center justify-between text-left"
        >
          <span class="text-gray-primary text-base font-bold md:text-lg"
            >Do you ship internationally?</span
          >
          <span
            class="text-gray-primary transition-transform duration-300"
            :class="activeAccordion === 3 ? 'rotate-180' : ''"
          >
            <svg
              xmlns="http://www.w3.org/2000/svg"
              width="24"
              height="24"
              viewBox="0 0 24 24"
              fill="none"
            >
              <path
                d="M6 9L11.2929 14.2929C11.6262 14.6262 11.7929 14.7929 12 14.7929C12.2071 14.7929 12.3738 14.6262 12.7071 14.2929L18 9"
                stroke="#212529"
                stroke-width="1.5"
                stroke-linecap="round"
                stroke-linejoin="round"
              />
            </svg>
          </span>
        </button>
        <div
          class="mt-2 max-w-[1062px]"
          x-show="activeAccordion === 3"
          x-collapse
        >
          <p class="text-gray-secondary text-sm leading-6 md:text-base">
            Yes, we ship to over 100 countries worldwide. Shipping costs and
            delivery times will be calculated at checkout based on your
            destination.
          </p>
        </div>
      </div>

      <!-- Item 4 -->
      <div
        class="rounded-2xl border p-6 transition-colors duration-300"
        :class="activeAccordion === 4 ? 'border-primary-main' : 'border-gray-300'"
      >
        <button
          @click="activeAccordion = activeAccordion === 4 ? null : 4"
          class="flex w-full items-center justify-between text-left"
        >
          <span class="text-gray-primary text-base font-bold md:text-lg"
            >What are your delivery timeframes?</span
          >
          <span
            class="text-gray-primary transition-transform duration-300"
            :class="activeAccordion === 4 ? 'rotate-180' : ''"
          >
            <svg
              xmlns="http://www.w3.org/2000/svg"
              width="24"
              height="24"
              viewBox="0 0 24 24"
              fill="none"
            >
              <path
                d="M6 9L11.2929 14.2929C11.6262 14.6262 11.7929 14.7929 12 14.7929C12.2071 14.7929 12.3738 14.6262 12.7071 14.2929L18 9"
                stroke="#212529"
                stroke-width="1.5"
                stroke-linecap="round"
                stroke-linejoin="round"
              />
            </svg>
          </span>
        </button>
        <div
          class="mt-2 max-w-[1062px]"
          x-show="activeAccordion === 4"
          x-collapse
        >
          <p class="text-gray-secondary text-sm leading-6 md:text-base">
            Standard domestic delivery typically takes 3-5 business days.
            Express shipping options are available for 1-2 business day
            delivery.
          </p>
        </div>
      </div>

      <!-- Item 5 -->
      <div
        class="rounded-2xl border p-6 transition-colors duration-300"
        :class="activeAccordion === 5 ? 'border-primary-main' : 'border-gray-300'"
      >
        <button
          @click="activeAccordion = activeAccordion === 5 ? null : 5"
          class="flex w-full items-center justify-between text-left"
        >
          <span class="text-gray-primary text-base font-bold md:text-lg"
            >What delivery charges apply to my order?</span
          >
          <span
            class="text-gray-primary transition-transform duration-300"
            :class="activeAccordion === 5 ? 'rotate-180' : ''"
          >
            <svg
              xmlns="http://www.w3.org/2000/svg"
              width="24"
              height="24"
              viewBox="0 0 24 24"
              fill="none"
            >
              <path
                d="M6 9L11.2929 14.2929C11.6262 14.6262 11.7929 14.7929 12 14.7929C12.2071 14.7929 12.3738 14.6262 12.7071 14.2929L18 9"
                stroke="#212529"
                stroke-width="1.5"
                stroke-linecap="round"
                stroke-linejoin="round"
              />
            </svg>
          </span>
        </button>
        <div
          class="mt-2 max-w-[1062px]"
          x-show="activeAccordion === 5"
          x-collapse
        >
          <p class="text-gray-secondary text-sm leading-6 md:text-base">
            Delivery is free for all orders over $50. For orders under $50, a
            flat rate of $5.99 applies for standard shipping.
          </p>
        </div>
      </div>
    </div>
  </div>
</div>
