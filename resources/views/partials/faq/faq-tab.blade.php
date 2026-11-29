<section class="pb-24">
  <div
    class="custom-container"
    x-data="{ activeTab: 'shopping', activeAccordion: 1 }"
  >
    <!-- Tab Navigation -->
    <div
      class="my-10 flex flex-nowrap overflow-x-auto gap-2 sm:gap-4 sm:flex-wrap sm:justify-center [&::-webkit-scrollbar]:hidden"
    >
      <button
        @click="activeTab = 'shopping'; activeAccordion = 1"
        class="shrink-0 rounded-lg px-6 py-3 text-sm font-medium transition-all"
        :class="activeTab === 'shopping' ? 'bg-primary-main text-success-light' : 'text-gray-secondary hover:text-primary-main'"
      >
        SHOPPING
      </button>
      <button
        @click="activeTab = 'payment'; activeAccordion = 1"
        class="shrink-0 rounded-lg px-6 py-3 text-sm font-medium transition-all"
        :class="activeTab === 'payment' ? 'bg-primary-main text-success-light' : 'text-gray-secondary hover:text-primary-main'"
      >
        PAYMENT
      </button>
      <button
        @click="activeTab = 'returns'; activeAccordion = 1"
        class="shrink-0 rounded-lg px-6 py-3 text-sm font-medium transition-all"
        :class="activeTab === 'returns' ? 'bg-primary-main text-success-light' : 'text-gray-secondary hover:text-primary-main'"
      >
        RETURNS
      </button>
      <button
        @click="activeTab = 'shipping'; activeAccordion = 1"
        class="shrink-0 rounded-lg px-6 py-3 text-sm font-medium transition-all"
        :class="activeTab === 'shipping' ? 'bg-primary-main text-success-light' : 'text-gray-secondary hover:text-primary-main'"
      >
        SHIPPING
      </button>
    </div>

    <!-- Accordion Items -->
    <div class="">
      <!-- Grouped into a macro-like structure for brevity in thought but expanded here -->

      <!-- Shopping Tab -->
      <div x-show="activeTab === 'shopping'" x-cloak>
        <div class="border-b border-gray-300 py-6 first:pt-0 last:border-0">
          <button
            @click="activeAccordion = activeAccordion === 1 ? null : 1"
            class="flex w-full items-center justify-between text-left transition-all"
          >
            <span class="text-gray-primary text-lg leading-7 font-medium"
              >1. What payment methods do you accept?</span
            >
            <span class="text-gray-primary" x-show="activeAccordion !== 1"
              ><svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                <path
                  fill-rule="evenodd"
                  clip-rule="evenodd"
                  d="M12 2.75C12.6904 2.75 13.25 3.30964 13.25 4L13.25 10.75H20C20.6904 10.75 21.25 11.3096 21.25 12C21.25 12.6904 20.6904 13.25 20 13.25L13.25 13.25L13.25 20C13.25 20.6904 12.6904 21.25 12 21.25C11.3096 21.25 10.75 20.6904 10.75 20V13.25L4 13.25C3.30964 13.25 2.75 12.6904 2.75 12C2.75 11.3096 3.30964 10.75 4 10.75L10.75 10.75L10.75 4C10.75 3.30964 11.3096 2.75 12 2.75Z"
                  fill="currentColor"
                /></svg
            ></span>
            <span class="text-gray-primary" x-show="activeAccordion === 1"
              ><svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                <path
                  fill-rule="evenodd"
                  clip-rule="evenodd"
                  d="M21.25 12C21.25 12.6904 20.6904 13.25 20 13.25L4 13.25C3.30964 13.25 2.75 12.6904 2.75 12C2.75 11.3096 3.30964 10.75 4 10.75L20 10.75C20.6904 10.75 21.25 11.3096 21.25 12Z"
                  fill="currentColor"
                /></svg
            ></span>
          </button>
          <div x-show="activeAccordion === 1" x-collapse class="mt-4">
            <p class="text-gray-secondary text-base leading-7">
              We're always here to help you. Whether you have a question, need
              support, or just want to learn more about our services, our team
              is ready to assist you every step of the way.
            </p>
          </div>
        </div>
        <div class="border-b border-gray-300 py-6 last:border-0">
          <button
            @click="activeAccordion = activeAccordion === 2 ? null : 2"
            class="flex w-full items-center justify-between text-left transition-all"
          >
            <span class="text-gray-primary text-lg leading-7 font-medium"
              >2. How can I track my order?</span
            >
            <span class="text-gray-primary" x-show="activeAccordion !== 2"
              ><svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                <path
                  fill-rule="evenodd"
                  clip-rule="evenodd"
                  d="M12 2.75C12.6904 2.75 13.25 3.30964 13.25 4L13.25 10.75H20C20.6904 10.75 21.25 11.3096 21.25 12C21.25 12.6904 20.6904 13.25 20 13.25L13.25 13.25L13.25 20C13.25 20.6904 12.6904 21.25 12 21.25C11.3096 21.25 10.75 20.6904 10.75 20V13.25L4 13.25C3.30964 13.25 2.75 12.6904 2.75 12C2.75 11.3096 3.30964 10.75 4 10.75L10.75 10.75L10.75 4C10.75 3.30964 11.3096 2.75 12 2.75Z"
                  fill="currentColor"
                /></svg
            ></span>
            <span class="text-gray-primary" x-show="activeAccordion === 2"
              ><svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                <path
                  fill-rule="evenodd"
                  clip-rule="evenodd"
                  d="M21.25 12C21.25 12.6904 20.6904 13.25 20 13.25L4 13.25C3.30964 13.25 2.75 12.6904 2.75 12C2.75 11.3096 3.30964 10.75 4 10.75L20 10.75C20.6904 10.75 21.25 11.3096 21.25 12Z"
                  fill="currentColor"
                /></svg
            ></span>
          </button>
          <div x-show="activeAccordion === 2" x-collapse class="mt-4">
            <p class="text-gray-secondary text-base leading-7">
              You can track your order using the tracking number provided in
              your shipping confirmation email. Simply visit our tracking page
              and enter the number.
            </p>
          </div>
        </div>
        <div class="border-b border-gray-300 py-6 last:border-0">
          <button
            @click="activeAccordion = activeAccordion === 3 ? null : 3"
            class="flex w-full items-center justify-between text-left transition-all"
          >
            <span class="text-gray-primary text-lg leading-7 font-medium"
              >3. How long will it take to receive my order?</span
            >
            <span class="text-gray-primary" x-show="activeAccordion !== 3"
              ><svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                <path
                  fill-rule="evenodd"
                  clip-rule="evenodd"
                  d="M12 2.75C12.6904 2.75 13.25 3.30964 13.25 4L13.25 10.75H20C20.6904 10.75 21.25 11.3096 21.25 12C21.25 12.6904 20.6904 13.25 20 13.25L13.25 13.25L13.25 20C13.25 20.6904 12.6904 21.25 12 21.25C11.3096 21.25 10.75 20.6904 10.75 20V13.25L4 13.25C3.30964 13.25 2.75 12.6904 2.75 12C2.75 11.3096 3.30964 10.75 4 10.75L10.75 10.75L10.75 4C10.75 3.30964 11.3096 2.75 12 2.75Z"
                  fill="currentColor"
                /></svg
            ></span>
            <span class="text-gray-primary" x-show="activeAccordion === 3"
              ><svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                <path
                  fill-rule="evenodd"
                  clip-rule="evenodd"
                  d="M21.25 12C21.25 12.6904 20.6904 13.25 20 13.25L4 13.25C3.30964 13.25 2.75 12.6904 2.75 12C2.75 11.3096 3.30964 10.75 4 10.75L20 10.75C20.6904 10.75 21.25 11.3096 21.25 12Z"
                  fill="currentColor"
                /></svg
            ></span>
          </button>
          <div x-show="activeAccordion === 3" x-collapse class="mt-4">
            <p class="text-gray-secondary text-base leading-7">
              Delivery times vary depending on your location. Standard shipping
              usually takes 3-7 business days, while express options are
              available for faster delivery.
            </p>
          </div>
        </div>
        <div class="border-b border-gray-300 py-6 last:border-0">
          <button
            @click="activeAccordion = activeAccordion === 4 ? null : 4"
            class="flex w-full items-center justify-between text-left transition-all"
          >
            <span class="text-gray-primary text-lg leading-7 font-medium"
              >4. Do you ship internationally?</span
            >
            <span class="text-gray-primary" x-show="activeAccordion !== 4"
              ><svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                <path
                  fill-rule="evenodd"
                  clip-rule="evenodd"
                  d="M12 2.75C12.6904 2.75 13.25 3.30964 13.25 4L13.25 10.75H20C20.6904 10.75 21.25 11.3096 21.25 12C21.25 12.6904 20.6904 13.25 20 13.25L13.25 13.25L13.25 20C13.25 20.6904 12.6904 21.25 12 21.25C11.3096 21.25 10.75 20.6904 10.75 20V13.25L4 13.25C3.30964 13.25 2.75 12.6904 2.75 12C2.75 11.3096 3.30964 10.75 4 10.75L10.75 10.75L10.75 4C10.75 3.30964 11.3096 2.75 12 2.75Z"
                  fill="currentColor"
                /></svg
            ></span>
            <span class="text-gray-primary" x-show="activeAccordion === 4"
              ><svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                <path
                  fill-rule="evenodd"
                  clip-rule="evenodd"
                  d="M21.25 12C21.25 12.6904 20.6904 13.25 20 13.25L4 13.25C3.30964 13.25 2.75 12.6904 2.75 12C2.75 11.3096 3.30964 10.75 4 10.75L20 10.75C20.6904 10.75 21.25 11.3096 21.25 12Z"
                  fill="currentColor"
                /></svg
            ></span>
          </button>
          <div x-show="activeAccordion === 4" x-collapse class="mt-4">
            <p class="text-gray-secondary text-base leading-7">
              Yes, we offer international shipping to most countries. Shipping
              rates and delivery times will be calculated at checkout based on
              your destination.
            </p>
          </div>
        </div>
        <div class="border-b border-gray-300 py-6 last:border-0">
          <button
            @click="activeAccordion = activeAccordion === 5 ? null : 5"
            class="flex w-full items-center justify-between text-left transition-all"
          >
            <span class="text-gray-primary text-lg leading-7 font-medium"
              >5. Can I cancel or modify my order?</span
            >
            <span class="text-gray-primary" x-show="activeAccordion !== 5"
              ><svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                <path
                  fill-rule="evenodd"
                  clip-rule="evenodd"
                  d="M12 2.75C12.6904 2.75 13.25 3.30964 13.25 4L13.25 10.75H20C20.6904 10.75 21.25 11.3096 21.25 12C21.25 12.6904 20.6904 13.25 20 13.25L13.25 13.25L13.25 20C13.25 20.6904 12.6904 21.25 12 21.25C11.3096 21.25 10.75 20.6904 10.75 20V13.25L4 13.25C3.30964 13.25 2.75 12.6904 2.75 12C2.75 11.3096 3.30964 10.75 4 10.75L10.75 10.75L10.75 4C10.75 3.30964 11.3096 2.75 12 2.75Z"
                  fill="currentColor"
                /></svg
            ></span>
            <span class="text-gray-primary" x-show="activeAccordion === 5"
              ><svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                <path
                  fill-rule="evenodd"
                  clip-rule="evenodd"
                  d="M21.25 12C21.25 12.6904 20.6904 13.25 20 13.25L4 13.25C3.30964 13.25 2.75 12.6904 2.75 12C2.75 11.3096 3.30964 10.75 4 10.75L20 10.75C20.6904 10.75 21.25 11.3096 21.25 12Z"
                  fill="currentColor"
                /></svg
            ></span>
          </button>
          <div x-show="activeAccordion === 5" x-collapse class="mt-4">
            <p class="text-gray-secondary text-base leading-7">
              Orders can be modified or cancelled within 2 hours of placement.
              Please contact our support team immediately if you need to make
              any changes.
            </p>
          </div>
        </div>
      </div>

      <!-- Payment Tab -->
      <div x-show="activeTab === 'payment'" x-cloak>
        <div class="border-b border-gray-300 py-6 first:pt-0 last:border-0">
          <button
            @click="activeAccordion = activeAccordion === 1 ? null : 1"
            class="flex w-full items-center justify-between text-left transition-all"
          >
            <span class="text-gray-primary text-lg leading-7 font-medium"
              >1. What payment methods are available?</span
            >
            <span class="text-gray-primary" x-show="activeAccordion !== 1"
              ><svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                <path
                  fill-rule="evenodd"
                  clip-rule="evenodd"
                  d="M12 2.75C12.6904 2.75 13.25 3.30964 13.25 4L13.25 10.75H20C20.6904 10.75 21.25 11.3096 21.25 12C21.25 12.6904 20.6904 13.25 20 13.25L13.25 13.25L13.25 20C13.25 20.6904 12.6904 21.25 12 21.25C11.3096 21.25 10.75 20.6904 10.75 20V13.25L4 13.25C3.30964 13.25 2.75 12.6904 2.75 12C2.75 11.3096 3.30964 10.75 4 10.75L10.75 10.75L10.75 4C10.75 3.30964 11.3096 2.75 12 2.75Z"
                  fill="currentColor"
                /></svg
            ></span>
            <span class="text-gray-primary" x-show="activeAccordion === 1"
              ><svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                <path
                  fill-rule="evenodd"
                  clip-rule="evenodd"
                  d="M21.25 12C21.25 12.6904 20.6904 13.25 20 13.25L4 13.25C3.30964 13.25 2.75 12.6904 2.75 12C2.75 11.3096 3.30964 10.75 4 10.75L20 10.75C20.6904 10.75 21.25 11.3096 21.25 12Z"
                  fill="currentColor"
                /></svg
            ></span>
          </button>
          <div x-show="activeAccordion === 1" x-collapse class="mt-4">
            <p class="text-gray-secondary text-base leading-7">
              We accept all major credit cards, PayPal, and Apple Pay. Your
              security is our priority, and all transactions are encrypted.
            </p>
          </div>
        </div>
        <div class="border-b border-gray-300 py-6 last:border-0">
          <button
            @click="activeAccordion = activeAccordion === 2 ? null : 2"
            class="flex w-full items-center justify-between text-left transition-all"
          >
            <span class="text-gray-primary text-lg leading-7 font-medium"
              >2. Is my payment information secure?</span
            >
            <span class="text-gray-primary" x-show="activeAccordion !== 2"
              ><svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                <path
                  fill-rule="evenodd"
                  clip-rule="evenodd"
                  d="M12 2.75C12.6904 2.75 13.25 3.30964 13.25 4L13.25 10.75H20C20.6904 10.75 21.25 11.3096 21.25 12C21.25 12.6904 20.6904 13.25 20 13.25L13.25 13.25L13.25 20C13.25 20.6904 12.6904 21.25 12 21.25C11.3096 21.25 10.75 20.6904 10.75 20V13.25L4 13.25C3.30964 13.25 2.75 12.6904 2.75 12C2.75 11.3096 3.30964 10.75 4 10.75L10.75 10.75L10.75 4C10.75 3.30964 11.3096 2.75 12 2.75Z"
                  fill="currentColor"
                /></svg
            ></span>
          </button>
          <div x-show="activeAccordion === 2" x-collapse class="mt-4">
            <p class="text-gray-secondary text-base leading-7">
              Yes, we use industry-standard SSL encryption to protect your data.
              We never store your full credit card details on our servers.
            </p>
          </div>
        </div>
        <div class="border-b border-gray-300 py-6 last:border-0">
          <button
            @click="activeAccordion = activeAccordion === 3 ? null : 3"
            class="flex w-full items-center justify-between text-left transition-all"
          >
            <span class="text-gray-primary text-lg leading-7 font-medium"
              >3. Do you offer installment plans?</span
            >
            <span class="text-gray-primary" x-show="activeAccordion !== 3"
              ><svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                <path
                  fill-rule="evenodd"
                  clip-rule="evenodd"
                  d="M12 2.75C12.6904 2.75 13.25 3.30964 13.25 4L13.25 10.75H20C20.6904 10.75 21.25 11.3096 21.25 12C21.25 12.6904 20.6904 13.25 20 13.25L13.25 13.25L13.25 20C13.25 20.6904 12.6904 21.25 12 21.25C11.3096 21.25 10.75 20.6904 10.75 20V13.25L4 13.25C3.30964 13.25 2.75 12.6904 2.75 12C2.75 11.3096 3.30964 10.75 4 10.75L10.75 10.75L10.75 4C10.75 3.30964 11.3096 2.75 12 2.75Z"
                  fill="currentColor"
                /></svg
            ></span>
          </button>
          <div x-show="activeAccordion === 3" x-collapse class="mt-4">
            <p class="text-gray-secondary text-base leading-7">
              Yes, we partner with services like Klarna and Afterpay to offer
              flexible payment options at checkout.
            </p>
          </div>
        </div>
        <div class="border-b border-gray-300 py-6 last:border-0">
          <button
            @click="activeAccordion = activeAccordion === 4 ? null : 4"
            class="flex w-full items-center justify-between text-left transition-all"
          >
            <span class="text-gray-primary text-lg leading-7 font-medium"
              >4. How do I apply a discount code?</span
            >
            <span class="text-gray-primary" x-show="activeAccordion !== 4"
              ><svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                <path
                  fill-rule="evenodd"
                  clip-rule="evenodd"
                  d="M12 2.75C12.6904 2.75 13.25 3.30964 13.25 4L13.25 10.75H20C20.6904 10.75 21.25 11.3096 21.25 12C21.25 12.6904 20.6904 13.25 20 13.25L13.25 13.25L13.25 20C13.25 20.6904 12.6904 21.25 12 21.25C11.3096 21.25 10.75 20.6904 10.75 20V13.25L4 13.25C3.30964 13.25 2.75 12.6904 2.75 12C2.75 11.3096 3.30964 10.75 4 10.75L10.75 10.75L10.75 4C10.75 3.30964 11.3096 2.75 12 2.75Z"
                  fill="currentColor"
                /></svg
            ></span>
          </button>
          <div x-show="activeAccordion === 4" x-collapse class="mt-4">
            <p class="text-gray-secondary text-base leading-7">
              You can enter your discount code in the 'Promo Code' field on the
              checkout page before completing your payment.
            </p>
          </div>
        </div>
        <div class="border-b border-gray-300 py-6 last:border-0">
          <button
            @click="activeAccordion = activeAccordion === 5 ? null : 5"
            class="flex w-full items-center justify-between text-left transition-all"
          >
            <span class="text-gray-primary text-lg leading-7 font-medium"
              >5. Why was my payment declined?</span
            >
            <span class="text-gray-primary" x-show="activeAccordion !== 5"
              ><svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                <path
                  fill-rule="evenodd"
                  clip-rule="evenodd"
                  d="M12 2.75C12.6904 2.75 13.25 3.30964 13.25 4L13.25 10.75H20C20.6904 10.75 21.25 11.3096 21.25 12C21.25 12.6904 20.6904 13.25 20 13.25L13.25 13.25L13.25 20C13.25 20.6904 12.6904 21.25 12 21.25C11.3096 21.25 10.75 20.6904 10.75 20V13.25L4 13.25C3.30964 13.25 2.75 12.6904 2.75 12C2.75 11.3096 3.30964 10.75 4 10.75L10.75 10.75L10.75 4C10.75 3.30964 11.3096 2.75 12 2.75Z"
                  fill="currentColor"
                /></svg
            ></span>
          </button>
          <div x-show="activeAccordion === 5" x-collapse class="mt-4">
            <p class="text-gray-secondary text-base leading-7">
              Payments can be declined for various reasons, such as insufficient
              funds or incorrect billing info. Please contact your bank for more
              details.
            </p>
          </div>
        </div>
      </div>

      <!-- Returns Tab -->
      <div x-show="activeTab === 'returns'" x-cloak>
        <div class="border-b border-gray-300 py-6 first:pt-0 last:border-0">
          <button
            @click="activeAccordion = activeAccordion === 1 ? null : 1"
            class="flex w-full items-center justify-between text-left transition-all"
          >
            <span class="text-gray-primary text-lg leading-7 font-medium"
              >1. What is your return policy?</span
            >
            <span class="text-gray-primary" x-show="activeAccordion !== 1"
              ><svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                <path
                  fill-rule="evenodd"
                  clip-rule="evenodd"
                  d="M12 2.75C12.6904 2.75 13.25 3.30964 13.25 4L13.25 10.75H20C20.6904 10.75 21.25 11.3096 21.25 12C21.25 12.6904 20.6904 13.25 20 13.25L13.25 13.25L13.25 20C13.25 20.6904 12.6904 21.25 12 21.25C11.3096 21.25 10.75 20.6904 10.75 20V13.25L4 13.25C3.30964 13.25 2.75 12.6904 2.75 12C2.75 11.3096 3.30964 10.75 4 10.75L10.75 10.75L10.75 4C10.75 3.30964 11.3096 2.75 12 2.75Z"
                  fill="currentColor"
                /></svg
            ></span>
            <span class="text-gray-primary" x-show="activeAccordion === 1"
              ><svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                <path
                  fill-rule="evenodd"
                  clip-rule="evenodd"
                  d="M21.25 12C21.25 12.6904 20.6904 13.25 20 13.25L4 13.25C3.30964 13.25 2.75 12.6904 2.75 12C2.75 11.3096 3.30964 10.75 4 10.75L20 10.75C20.6904 10.75 21.25 11.3096 21.25 12Z"
                  fill="currentColor"
                /></svg
            ></span>
          </button>
          <div x-show="activeAccordion === 1" x-collapse class="mt-4">
            <p class="text-gray-secondary text-base leading-7">
              You can return any unused item within 30 days of purchase for a
              full refund. Please ensure the items are in their original
              packaging.
            </p>
          </div>
        </div>
        <div class="border-b border-gray-300 py-6 last:border-0">
          <button
            @click="activeAccordion = activeAccordion === 2 ? null : 2"
            class="flex w-full items-center justify-between text-left transition-all"
          >
            <span class="text-gray-primary text-lg leading-7 font-medium"
              >2. How do I start a return?</span
            >
            <span class="text-gray-primary" x-show="activeAccordion !== 2"
              ><svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                <path
                  fill-rule="evenodd"
                  clip-rule="evenodd"
                  d="M12 2.75C12.6904 2.75 13.25 3.30964 13.25 4L13.25 10.75H20C20.6904 10.75 21.25 11.3096 21.25 12C21.25 12.6904 20.6904 13.25 20 13.25L13.25 13.25L13.25 20C13.25 20.6904 12.6904 21.25 12 21.25C11.3096 21.25 10.75 20.6904 10.75 20V13.25L4 13.25C3.30964 13.25 2.75 12.6904 2.75 12C2.75 11.3096 3.30964 10.75 4 10.75L10.75 10.75L10.75 4C10.75 3.30964 11.3096 2.75 12 2.75Z"
                  fill="currentColor"
                /></svg
            ></span>
          </button>
          <div x-show="activeAccordion === 2" x-collapse class="mt-4">
            <p class="text-gray-secondary text-base leading-7">
              Log in to your account, go to 'My Orders', select the order you
              wish to return, and follow the instructions to generate a return
              label.
            </p>
          </div>
        </div>
        <div class="border-b border-gray-300 py-6 last:border-0">
          <button
            @click="activeAccordion = activeAccordion === 3 ? null : 3"
            class="flex w-full items-center justify-between text-left transition-all"
          >
            <span class="text-gray-primary text-lg leading-7 font-medium"
              >3. Do I have to pay for return shipping?</span
            >
            <span class="text-gray-primary" x-show="activeAccordion !== 3"
              ><svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                <path
                  fill-rule="evenodd"
                  clip-rule="evenodd"
                  d="M12 2.75C12.6904 2.75 13.25 3.30964 13.25 4L13.25 10.75H20C20.6904 10.75 21.25 11.3096 21.25 12C21.25 12.6904 20.6904 13.25 20 13.25L13.25 13.25L13.25 20C13.25 20.6904 12.6904 21.25 12 21.25C11.3096 21.25 10.75 20.6904 10.75 20V13.25L4 13.25C3.30964 13.25 2.75 12.6904 2.75 12C2.75 11.3096 3.30964 10.75 4 10.75L10.75 10.75L10.75 4C10.75 3.30964 11.3096 2.75 12 2.75Z"
                  fill="currentColor"
                /></svg
            ></span>
          </button>
          <div x-show="activeAccordion === 3" x-collapse class="mt-4">
            <p class="text-gray-secondary text-base leading-7">
              Return shipping is free for domestic orders. For international
              returns, shipping costs are the responsibility of the customer.
            </p>
          </div>
        </div>
        <div class="border-b border-gray-300 py-6 last:border-0">
          <button
            @click="activeAccordion = activeAccordion === 4 ? null : 4"
            class="flex w-full items-center justify-between text-left transition-all"
          >
            <span class="text-gray-primary text-lg leading-7 font-medium"
              >4. How long does a refund take?</span
            >
            <span class="text-gray-primary" x-show="activeAccordion !== 4"
              ><svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                <path
                  fill-rule="evenodd"
                  clip-rule="evenodd"
                  d="M12 2.75C12.6904 2.75 13.25 3.30964 13.25 4L13.25 10.75H20C20.6904 10.75 21.25 11.3096 21.25 12C21.25 12.6904 20.6904 13.25 20 13.25L13.25 13.25L13.25 20C13.25 20.6904 12.6904 21.25 12 21.25C11.3096 21.25 10.75 20.6904 10.75 20V13.25L4 13.25C3.30964 13.25 2.75 12.6904 2.75 12C2.75 11.3096 3.30964 10.75 4 10.75L10.75 10.75L10.75 4C10.75 3.30964 11.3096 2.75 12 2.75Z"
                  fill="currentColor"
                /></svg
            ></span>
          </button>
          <div x-show="activeAccordion === 4" x-collapse class="mt-4">
            <p class="text-gray-secondary text-base leading-7">
              Once we receive your return, it usually takes 5-7 business days to
              process the refund to your original payment method.
            </p>
          </div>
        </div>
        <div class="border-b border-gray-300 py-6 last:border-0">
          <button
            @click="activeAccordion = activeAccordion === 5 ? null : 5"
            class="flex w-full items-center justify-between text-left transition-all"
          >
            <span class="text-gray-primary text-lg leading-7 font-medium"
              >5. Can I exchange an item?</span
            >
            <span class="text-gray-primary" x-show="activeAccordion !== 5"
              ><svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                <path
                  fill-rule="evenodd"
                  clip-rule="evenodd"
                  d="M12 2.75C12.6904 2.75 13.25 3.30964 13.25 4L13.25 10.75H20C20.6904 10.75 21.25 11.3096 21.25 12C21.25 12.6904 20.6904 13.25 20 13.25L13.25 13.25L13.25 20C13.25 20.6904 12.6904 21.25 12 21.25C11.3096 21.25 10.75 20.6904 10.75 20V13.25L4 13.25C3.30964 13.25 2.75 12.6904 2.75 12C2.75 11.3096 3.30964 10.75 4 10.75L10.75 10.75L10.75 4C10.75 3.30964 11.3096 2.75 12 2.75Z"
                  fill="currentColor"
                /></svg
            ></span>
          </button>
          <div x-show="activeAccordion === 5" x-collapse class="mt-4">
            <p class="text-gray-secondary text-base leading-7">
              We currently only offer refunds. If you'd like another item,
              please return the original for a refund and place a new order.
            </p>
          </div>
        </div>
      </div>

      <!-- Shipping Tab -->
      <div x-show="activeTab === 'shipping'" x-cloak>
        <div class="border-b border-gray-300 py-6 first:pt-0 last:border-0">
          <button
            @click="activeAccordion = activeAccordion === 1 ? null : 1"
            class="flex w-full items-center justify-between text-left transition-all"
          >
            <span class="text-gray-primary text-lg leading-7 font-medium"
              >1. How long does shipping take?</span
            >
            <span class="text-gray-primary" x-show="activeAccordion !== 1"
              ><svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                <path
                  fill-rule="evenodd"
                  clip-rule="evenodd"
                  d="M12 2.75C12.6904 2.75 13.25 3.30964 13.25 4L13.25 10.75H20C20.6904 10.75 21.25 11.3096 21.25 12C21.25 12.6904 20.6904 13.25 20 13.25L13.25 13.25L13.25 20C13.25 20.6904 12.6904 21.25 12 21.25C11.3096 21.25 10.75 20.6904 10.75 20V13.25L4 13.25C3.30964 13.25 2.75 12.6904 2.75 12C2.75 11.3096 3.30964 10.75 4 10.75L10.75 10.75L10.75 4C10.75 3.30964 11.3096 2.75 12 2.75Z"
                  fill="currentColor"
                /></svg
            ></span>
            <span class="text-gray-primary" x-show="activeAccordion === 1"
              ><svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                <path
                  fill-rule="evenodd"
                  clip-rule="evenodd"
                  d="M21.25 12C21.25 12.6904 20.6904 13.25 20 13.25L4 13.25C3.30964 13.25 2.75 12.6904 2.75 12C2.75 11.3096 3.30964 10.75 4 10.75L20 10.75C20.6904 10.75 21.25 11.3096 21.25 12Z"
                  fill="currentColor"
                /></svg
            ></span>
          </button>
          <div x-show="activeAccordion === 1" x-collapse class="mt-4">
            <p class="text-gray-secondary text-base leading-7">
              Shipping timeline varies by destination, but domestic orders
              usually arrive within 3-5 business days. International orders can
              take 10-15 days.
            </p>
          </div>
        </div>
        <div class="border-b border-gray-300 py-6 last:border-0">
          <button
            @click="activeAccordion = activeAccordion === 2 ? null : 2"
            class="flex w-full items-center justify-between text-left transition-all"
          >
            <span class="text-gray-primary text-lg leading-7 font-medium"
              >2. Do you ship to P.O. boxes?</span
            >
            <span class="text-gray-primary" x-show="activeAccordion !== 2"
              ><svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                <path
                  fill-rule="evenodd"
                  clip-rule="evenodd"
                  d="M12 2.75C12.6904 2.75 13.25 3.30964 13.25 4L13.25 10.75H20C20.6904 10.75 21.25 11.3096 21.25 12C21.25 12.6904 20.6904 13.25 20 13.25L13.25 13.25L13.25 20C13.25 20.6904 12.6904 21.25 12 21.25C11.3096 21.25 10.75 20.6904 10.75 20V13.25L4 13.25C3.30964 13.25 2.75 12.6904 2.75 12C2.75 11.3096 3.30964 10.75 4 10.75L10.75 10.75L10.75 4C10.75 3.30964 11.3096 2.75 12 2.75Z"
                  fill="currentColor"
                /></svg
            ></span>
          </button>
          <div x-show="activeAccordion === 2" x-collapse class="mt-4">
            <p class="text-gray-secondary text-base leading-7">
              Yes, we ship to P.O. boxes via standard shipping methods. Express
              options may require a physical address.
            </p>
          </div>
        </div>
        <div class="border-b border-gray-300 py-6 last:border-0">
          <button
            @click="activeAccordion = activeAccordion === 3 ? null : 3"
            class="flex w-full items-center justify-between text-left transition-all"
          >
            <span class="text-gray-primary text-lg leading-7 font-medium"
              >3. What carriers do you use?</span
            >
            <span class="text-gray-primary" x-show="activeAccordion !== 3"
              ><svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                <path
                  fill-rule="evenodd"
                  clip-rule="evenodd"
                  d="M12 2.75C12.6904 2.75 13.25 3.30964 13.25 4L13.25 10.75H20C20.6904 10.75 21.25 11.3096 21.25 12C21.25 12.6904 20.6904 13.25 20 13.25L13.25 13.25L13.25 20C13.25 20.6904 12.6904 21.25 12 21.25C11.3096 21.25 10.75 20.6904 10.75 20V13.25L4 13.25C3.30964 13.25 2.75 12.6904 2.75 12C2.75 11.3096 3.30964 10.75 4 10.75L10.75 10.75L10.75 4C10.75 3.30964 11.3096 2.75 12 2.75Z"
                  fill="currentColor"
                /></svg
            ></span>
          </button>
          <div x-show="activeAccordion === 3" x-collapse class="mt-4">
            <p class="text-gray-secondary text-base leading-7">
              We use trusted carriers like FedEx, UPS, and DHL to ensure your
              package arrives safely and on time.
            </p>
          </div>
        </div>
        <div class="border-b border-gray-300 py-6 last:border-0">
          <button
            @click="activeAccordion = activeAccordion === 4 ? null : 4"
            class="flex w-full items-center justify-between text-left transition-all"
          >
            <span class="text-gray-primary text-lg leading-7 font-medium"
              >4. How can I change my shipping address?</span
            >
            <span class="text-gray-primary" x-show="activeAccordion !== 4"
              ><svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                <path
                  fill-rule="evenodd"
                  clip-rule="evenodd"
                  d="M12 2.75C12.6904 2.75 13.25 3.30964 13.25 4L13.25 10.75H20C20.6904 10.75 21.25 11.3096 21.25 12C21.25 12.6904 20.6904 13.25 20 13.25L13.25 13.25L13.25 20C13.25 20.6904 12.6904 21.25 12 21.25C11.3096 21.25 10.75 20.6904 10.75 20V13.25L4 13.25C3.30964 13.25 2.75 12.6904 2.75 12C2.75 11.3096 3.30964 10.75 4 10.75L10.75 10.75L10.75 4C10.75 3.30964 11.3096 2.75 12 2.75Z"
                  fill="currentColor"
                /></svg
            ></span>
          </button>
          <div x-show="activeAccordion === 4" x-collapse class="mt-4">
            <p class="text-gray-secondary text-base leading-7">
              Contact us immediately if you need to change your address. Once
              the order is processed, we cannot guarantee changes.
            </p>
          </div>
        </div>
        <div class="border-b border-gray-300 py-6 last:border-0">
          <button
            @click="activeAccordion = activeAccordion === 5 ? null : 5"
            class="flex w-full items-center justify-between text-left transition-all"
          >
            <span class="text-gray-primary text-lg leading-7 font-medium"
              >5. What if my package is lost?</span
            >
            <span class="text-gray-primary" x-show="activeAccordion !== 5"
              ><svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                <path
                  fill-rule="evenodd"
                  clip-rule="evenodd"
                  d="M12 2.75C12.6904 2.75 13.25 3.30964 13.25 4L13.25 10.75H20C20.6904 10.75 21.25 11.3096 21.25 12C21.25 12.6904 20.6904 13.25 20 13.25L13.25 13.25L13.25 20C13.25 20.6904 12.6904 21.25 12 21.25C11.3096 21.25 10.75 20.6904 10.75 20V13.25L4 13.25C3.30964 13.25 2.75 12.6904 2.75 12C2.75 11.3096 3.30964 10.75 4 10.75L10.75 10.75L10.75 4C10.75 3.30964 11.3096 2.75 12 2.75Z"
                  fill="currentColor"
                /></svg
            ></span>
          </button>
          <div x-show="activeAccordion === 5" x-collapse class="mt-4">
            <p class="text-gray-secondary text-base leading-7">
              If your tracking shows as delivered but you haven't received it,
              please check with neighbors and contact us within 48 hours.
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
