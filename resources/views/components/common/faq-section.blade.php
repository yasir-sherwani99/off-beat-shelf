<section class="pb-24">
  <div class="custom-container">
    <div class="wow animate__fadeInUp mx-auto mb-16 max-w-lg text-center" data-wow-duration="1.2s">
      <h2 class="text-32 text-gray-primary mb-3 leading-12 font-bold">
        Frequently Asked Questions
      </h2>
      <p class="text-gray-secondary text-base leading-6">
        Find quick answers to common questions.
      </p>
    </div>

    <div x-data="{ activeAccordion: 1 }">
      <!-- FAQ Item 1 -->
      <div class="wow animate__fadeInUp border-b border-gray-300 py-6 last:border-0" data-wow-duration="1.2s">
        <button
          @click="activeAccordion = activeAccordion === 1 ? null : 1"
          class="flex w-full items-center justify-between text-left transition-all"
        >
          <span class="text-gray-primary text-lg leading-7 font-medium">
            1. What payment methods do you accept?
          </span>
          <span class="text-gray-primary" x-show="activeAccordion !== 1">
            <svg
              xmlns="http://www.w3.org/2000/svg"
              width="24"
              height="24"
              viewBox="0 0 24 24"
              fill="none"
            >
              <path
                fill-rule="evenodd"
                clip-rule="evenodd"
                d="M12 2.75C12.6904 2.75 13.25 3.30964 13.25 4L13.25 10.75H20C20.6904 10.75 21.25 11.3096 21.25 12C21.25 12.6904 20.6904 13.25 20 13.25L13.25 13.25L13.25 20C13.25 20.6904 12.6904 21.25 12 21.25C11.3096 21.25 10.75 20.6904 10.75 20V13.25L4 13.25C3.30964 13.25 2.75 12.6904 2.75 12C2.75 11.3096 3.30964 10.75 4 10.75L10.75 10.75L10.75 4C10.75 3.30964 11.3096 2.75 12 2.75Z"
                fill="currentColor"
              />
            </svg>
          </span>
          <span class="text-gray-primary" x-show="activeAccordion === 1">
            <svg
              xmlns="http://www.w3.org/2000/svg"
              width="24"
              height="24"
              viewBox="0 0 24 24"
              fill="none"
            >
              <path
                fill-rule="evenodd"
                clip-rule="evenodd"
                d="M21.25 12C21.25 12.6904 20.6904 13.25 20 13.25L4 13.25C3.30964 13.25 2.75 12.6904 2.75 12C2.75 11.3096 3.30964 10.75 4 10.75L20 10.75C20.6904 10.75 21.25 11.3096 21.25 12Z"
                fill="currentColor"
              />
            </svg>
          </span>
        </button>
        <div x-show="activeAccordion === 1" x-collapse class="mt-4">
          <p class="text-gray-secondary text-base leading-7">
            We're always here to help you. Whether you have a question, need
            support, or just want to learn more about our services, our team is
            ready to assist you every step of the way.
          </p>
        </div>
      </div>

      <!-- FAQ Item 2 -->
      <div class="wow animate__fadeInUp border-b border-gray-300 py-6 last:border-0" data-wow-duration="1.2s" data-wow-delay="0.1s">
        <button
          @click="activeAccordion = activeAccordion === 2 ? null : 2"
          class="flex w-full items-center justify-between text-left transition-all"
        >
          <span class="text-gray-primary text-lg leading-7 font-medium">
            2. How can I track my order?
          </span>
          <span class="text-gray-primary" x-show="activeAccordion !== 2">
            <svg
              xmlns="http://www.w3.org/2000/svg"
              width="24"
              height="24"
              viewBox="0 0 24 24"
              fill="none"
            >
              <path
                fill-rule="evenodd"
                clip-rule="evenodd"
                d="M12 2.75C12.6904 2.75 13.25 3.30964 13.25 4L13.25 10.75H20C20.6904 10.75 21.25 11.3096 21.25 12C21.25 12.6904 20.6904 13.25 20 13.25L13.25 13.25L13.25 20C13.25 20.6904 12.6904 21.25 12 21.25C11.3096 21.25 10.75 20.6904 10.75 20V13.25L4 13.25C3.30964 13.25 2.75 12.6904 2.75 12C2.75 11.3096 3.30964 10.75 4 10.75L10.75 10.75L10.75 4C10.75 3.30964 11.3096 2.75 12 2.75Z"
                fill="currentColor"
              />
            </svg>
          </span>
          <span class="text-gray-primary" x-show="activeAccordion === 2">
            <svg
              xmlns="http://www.w3.org/2000/svg"
              width="24"
              height="24"
              viewBox="0 0 24 24"
              fill="none"
            >
              <path
                fill-rule="evenodd"
                clip-rule="evenodd"
                d="M21.25 12C21.25 12.6904 20.6904 13.25 20 13.25L4 13.25C3.30964 13.25 2.75 12.6904 2.75 12C2.75 11.3096 3.30964 10.75 4 10.75L20 10.75C20.6904 10.75 21.25 11.3096 21.25 12Z"
                fill="currentColor"
              />
            </svg>
          </span>
        </button>
        <div x-show="activeAccordion === 2" x-collapse class="mt-4">
          <p class="text-gray-secondary text-base leading-7">
            You can track your order using the tracking number provided in your
            shipping confirmation email. Simply visit our tracking page and
            enter the number.
          </p>
        </div>
      </div>

      <!-- FAQ Item 3 -->
      <div class="wow animate__fadeInUp border-b border-gray-300 py-6 last:border-0" data-wow-duration="1.2s" data-wow-delay="0.2s">
        <button
          @click="activeAccordion = activeAccordion === 3 ? null : 3"
          class="flex w-full items-center justify-between text-left transition-all"
        >
          <span class="text-gray-primary text-lg leading-7 font-medium">
            3. How long will it take to receive my order?
          </span>
          <span class="text-gray-primary" x-show="activeAccordion !== 3">
            <svg
              xmlns="http://www.w3.org/2000/svg"
              width="24"
              height="24"
              viewBox="0 0 24 24"
              fill="none"
            >
              <path
                fill-rule="evenodd"
                clip-rule="evenodd"
                d="M12 2.75C12.6904 2.75 13.25 3.30964 13.25 4L13.25 10.75H20C20.6904 10.75 21.25 11.3096 21.25 12C21.25 12.6904 20.6904 13.25 20 13.25L13.25 13.25L13.25 20C13.25 20.6904 12.6904 21.25 12 21.25C11.3096 21.25 10.75 20.6904 10.75 20V13.25L4 13.25C3.30964 13.25 2.75 12.6904 2.75 12C2.75 11.3096 3.30964 10.75 4 10.75L10.75 10.75L10.75 4C10.75 3.30964 11.3096 2.75 12 2.75Z"
                fill="currentColor"
              />
            </svg>
          </span>
          <span class="text-gray-primary" x-show="activeAccordion === 3">
            <svg
              xmlns="http://www.w3.org/2000/svg"
              width="24"
              height="24"
              viewBox="0 0 24 24"
              fill="none"
            >
              <path
                fill-rule="evenodd"
                clip-rule="evenodd"
                d="M21.25 12C21.25 12.6904 20.6904 13.25 20 13.25L4 13.25C3.30964 13.25 2.75 12.6904 2.75 12C2.75 11.3096 3.30964 10.75 4 10.75L20 10.75C20.6904 10.75 21.25 11.3096 21.25 12Z"
                fill="currentColor"
              />
            </svg>
          </span>
        </button>
        <div x-show="activeAccordion === 3" x-collapse class="mt-4">
          <p class="text-gray-secondary text-base leading-7">
            Delivery times vary depending on your location. Standard shipping
            usually takes 3-7 business days, while express options are available
            for faster delivery.
          </p>
        </div>
      </div>

      <!-- FAQ Item 4 -->
      <div class="wow animate__fadeInUp border-b border-gray-300 py-6 last:border-0" data-wow-duration="1.2s" data-wow-delay="0.30000000000000004s">
        <button
          @click="activeAccordion = activeAccordion === 4 ? null : 4"
          class="flex w-full items-center justify-between text-left transition-all"
        >
          <span class="text-gray-primary text-lg leading-7 font-medium">
            4. Do you ship internationally?
          </span>
          <span class="text-gray-primary" x-show="activeAccordion !== 4">
            <svg
              xmlns="http://www.w3.org/2000/svg"
              width="24"
              height="24"
              viewBox="0 0 24 24"
              fill="none"
            >
              <path
                fill-rule="evenodd"
                clip-rule="evenodd"
                d="M12 2.75C12.6904 2.75 13.25 3.30964 13.25 4L13.25 10.75H20C20.6904 10.75 21.25 11.3096 21.25 12C21.25 12.6904 20.6904 13.25 20 13.25L13.25 13.25L13.25 20C13.25 20.6904 12.6904 21.25 12 21.25C11.3096 21.25 10.75 20.6904 10.75 20V13.25L4 13.25C3.30964 13.25 2.75 12.6904 2.75 12C2.75 11.3096 3.30964 10.75 4 10.75L10.75 10.75L10.75 4C10.75 3.30964 11.3096 2.75 12 2.75Z"
                fill="currentColor"
              />
            </svg>
          </span>
          <span class="text-gray-primary" x-show="activeAccordion === 4">
            <svg
              xmlns="http://www.w3.org/2000/svg"
              width="24"
              height="24"
              viewBox="0 0 24 24"
              fill="none"
            >
              <path
                fill-rule="evenodd"
                clip-rule="evenodd"
                d="M21.25 12C21.25 12.6904 20.6904 13.25 20 13.25L4 13.25C3.30964 13.25 2.75 12.6904 2.75 12C2.75 11.3096 3.30964 10.75 4 10.75L20 10.75C20.6904 10.75 21.25 11.3096 21.25 12Z"
                fill="currentColor"
              />
            </svg>
          </span>
        </button>
        <div x-show="activeAccordion === 4" x-collapse class="mt-4">
          <p class="text-gray-secondary text-base leading-7">
            Yes, we offer international shipping to most countries. Shipping
            rates and delivery times will be calculated at checkout based on
            your destination.
          </p>
        </div>
      </div>

      <!-- FAQ Item 5 -->
      <div class="wow animate__fadeInUp border-b border-gray-300 py-6 last:border-0" data-wow-duration="1.2s" data-wow-delay="0.4s">
        <button
          @click="activeAccordion = activeAccordion === 5 ? null : 5"
          class="flex w-full items-center justify-between text-left transition-all"
        >
          <span class="text-gray-primary text-lg leading-7 font-medium">
            5. Can I cancel or modify my order?
          </span>
          <span class="text-gray-primary" x-show="activeAccordion !== 5">
            <svg
              xmlns="http://www.w3.org/2000/svg"
              width="24"
              height="24"
              viewBox="0 0 24 24"
              fill="none"
            >
              <path
                fill-rule="evenodd"
                clip-rule="evenodd"
                d="M12 2.75C12.6904 2.75 13.25 3.30964 13.25 4L13.25 10.75H20C20.6904 10.75 21.25 11.3096 21.25 12C21.25 12.6904 20.6904 13.25 20 13.25L13.25 13.25L13.25 20C13.25 20.6904 12.6904 21.25 12 21.25C11.3096 21.25 10.75 20.6904 10.75 20V13.25L4 13.25C3.30964 13.25 2.75 12.6904 2.75 12C2.75 11.3096 3.30964 10.75 4 10.75L10.75 10.75L10.75 4C10.75 3.30964 11.3096 2.75 12 2.75Z"
                fill="currentColor"
              />
            </svg>
          </span>
          <span class="text-gray-primary" x-show="activeAccordion === 5">
            <svg
              xmlns="http://www.w3.org/2000/svg"
              width="24"
              height="24"
              viewBox="0 0 24 24"
              fill="none"
            >
              <path
                fill-rule="evenodd"
                clip-rule="evenodd"
                d="M21.25 12C21.25 12.6904 20.6904 13.25 20 13.25L4 13.25C3.30964 13.25 2.75 12.6904 2.75 12C2.75 11.3096 3.30964 10.75 4 10.75L20 10.75C20.6904 10.75 21.25 11.3096 21.25 12Z"
                fill="currentColor"
              />
            </svg>
          </span>
        </button>
        <div x-show="activeAccordion === 5" x-collapse class="mt-4">
          <p class="text-gray-secondary text-base leading-7">
            Orders can be modified or cancelled within 2 hours of placement.
            Please contact our support team immediately if you need to make any
            changes.
          </p>
        </div>
      </div>

      <!-- FAQ Item 6 -->
      <div class="wow animate__fadeInUp border-b border-gray-300 py-6 last:border-0" data-wow-duration="1.2s" data-wow-delay="0.5s">
        <button
          @click="activeAccordion = activeAccordion === 6 ? null : 6"
          class="flex w-full items-center justify-between text-left transition-all"
        >
          <span class="text-gray-primary text-lg leading-7 font-medium">
            6. Do I need an account to place an order?
          </span>
          <span class="text-gray-primary" x-show="activeAccordion !== 6">
            <svg
              xmlns="http://www.w3.org/2000/svg"
              width="24"
              height="24"
              viewBox="0 0 24 24"
              fill="none"
            >
              <path
                fill-rule="evenodd"
                clip-rule="evenodd"
                d="M12 2.75C12.6904 2.75 13.25 3.30964 13.25 4L13.25 10.75H20C20.6904 10.75 21.25 11.3096 21.25 12C21.25 12.6904 20.6904 13.25 20 13.25L13.25 13.25L13.25 20C13.25 20.6904 12.6904 21.25 12 21.25C11.3096 21.25 10.75 20.6904 10.75 20V13.25L4 13.25C3.30964 13.25 2.75 12.6904 2.75 12C2.75 11.3096 3.30964 10.75 4 10.75L10.75 10.75L10.75 4C10.75 3.30964 11.3096 2.75 12 2.75Z"
                fill="currentColor"
              />
            </svg>
          </span>
          <span class="text-gray-primary" x-show="activeAccordion === 6">
            <svg
              xmlns="http://www.w3.org/2000/svg"
              width="24"
              height="24"
              viewBox="0 0 24 24"
              fill="none"
            >
              <path
                fill-rule="evenodd"
                clip-rule="evenodd"
                d="M21.25 12C21.25 12.6904 20.6904 13.25 20 13.25L4 13.25C3.30964 13.25 2.75 12.6904 2.75 12C2.75 11.3096 3.30964 10.75 4 10.75L20 10.75C20.6904 10.75 21.25 11.3096 21.25 12Z"
                fill="currentColor"
              />
            </svg>
          </span>
        </button>
        <div x-show="activeAccordion === 6" x-collapse class="mt-4">
          <p class="text-gray-secondary text-base leading-7">
            No, you can place an order as a guest. However, creating an account
            allows you to track orders easily and saves your information for
            faster future checkouts.
          </p>
        </div>
      </div>
    </div>
  </div>
</section>
