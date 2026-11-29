<section class="pb-12">
  <div class="custom-container">
    <div class="mx-auto mb-10 max-w-lg text-center">
      <h2 class="text-gray-primary mb-3 text-3xl leading-12 font-bold">
        Support & Inquiries
      </h2>
      <p class="text-gray-secondary text-base leading-6">
        Feel free to send a message if you have any questions
      </p>
    </div>

    <div class="rounded-2xl border border-gray-300 bg-white p-5 sm:p-8">
      <div class="grid grid-cols-1 gap-12 lg:grid-cols-2">
        <!-- Left Column: Contact Info -->
        <div class="space-y-0">
          <!-- Email -->
          <div
            class="flex items-center gap-4 border-b border-gray-100 py-6 first:pt-0"
          >
            <div
              class="bg-success-light text-primary-main flex h-12 w-12 items-center justify-center rounded-full"
            >
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="24"
                height="24"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <rect width="20" height="16" x="2" y="4" rx="2" />
                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
              </svg>
            </div>
            <div>
              <h4 class="text-gray-primary font-bold">Email</h4>
              <p class="text-gray-secondary text-sm">support@example.com</p>
            </div>
          </div>
          <!-- Phone -->
          <div class="flex items-center gap-4 border-b border-gray-100 py-6">
            <div
              class="bg-success-light text-primary-main flex h-12 w-12 items-center justify-center rounded-full"
            >
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="24"
                height="24"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <path
                  d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"
                />
              </svg>
            </div>
            <div>
              <h4 class="text-gray-primary font-bold">Phone</h4>
              <p class="text-gray-secondary text-sm">+1 (555) 123-4567</p>
            </div>
          </div>
          <!-- Address -->
          <div class="flex items-center gap-4 border-b border-gray-100 py-6">
            <div
              class="bg-success-light text-primary-main flex h-12 w-12 items-center justify-center rounded-full"
            >
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="24"
                height="24"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
                <circle cx="12" cy="10" r="3" />
              </svg>
            </div>
            <div>
              <h4 class="text-gray-primary font-bold">Address</h4>
              <p class="text-gray-secondary text-sm">
                123 Innovation Street, Suite 456, San Francisco, CA 94107, USA
              </p>
            </div>
          </div>
          <!-- Website -->
          <div class="flex items-center gap-4 py-6 last:pb-0">
            <div
              class="bg-success-light text-primary-main flex h-12 w-12 items-center justify-center rounded-full"
            >
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="24"
                height="24"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <circle cx="12" cy="12" r="10" />
                <line x1="2" x2="22" y1="12" y2="12" />
                <path
                  d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"
                />
              </svg>
            </div>
            <div>
              <h4 class="text-gray-primary font-bold">Website</h4>
              <p class="text-gray-secondary text-sm">www.createuiux.com</p>
            </div>
          </div>
        </div>

        <!-- Right Column: Form -->
        <div class="lg:border-l lg:border-gray-100 lg:pl-12">
          <form action="#" class="space-y-6">
            <!-- Name -->
            <div class="relative w-full">
              <input
                type="text"
                id="name"
                placeholder=" "
                class="peer focus:border-primary-main focus:ring-primary-main/10 border-gray-tertiary/32 w-full rounded-lg border px-3.5 py-4 text-base transition-all focus:ring-4 focus:outline-none"
              />
              <label
                for="name"
                class="peer-focus:text-primary-main peer-not-placeholder-shown:text-primary-main text-gray-secondary absolute top-1/2 left-[14px] -translate-y-1/2 bg-white px-1 text-base transition-all duration-300 peer-not-placeholder-shown:top-0 peer-not-placeholder-shown:left-3.5 peer-not-placeholder-shown:-translate-y-1/2 peer-focus:top-0 peer-focus:left-3.5 peer-focus:-translate-y-1/2"
              >
                Your Name
              </label>
            </div>

            <!-- Subject (Select) -->
            <div class="relative w-full">
              <select
                id="subject"
                required
                class="peer border-gray-tertiary/32 focus:border-primary-main focus:ring-primary-main/10 w-full appearance-none rounded-lg border bg-[url('data:image/svg+xml;charset=utf-8,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20fill%3D%22none%22%20viewBox%3D%220%200%2024%2024%22%20stroke%3D%22currentColor%22%3E%3Cpath%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%20stroke-width%3D%222%22%20d%3D%22m19%209-7%207-7-7%22%2F%3E%3C%2Fsvg%3E')] bg-[length:1.25rem_1.25rem] bg-[right_1rem_center] bg-no-repeat px-3.5 py-4 text-base transition-all outline-none focus:ring-4"
              >
                <option value="" disabled selected hidden></option>
                <option value="general">General Inquiry</option>
                <option value="support">Technical Support</option>
                <option value="billing">Billing Issues</option>
                <option value="other">Other</option>
              </select>
              <label
                for="subject"
                class="text-gray-secondary peer-focus:text-primary-main peer-valid:text-primary-main pointer-events-none absolute top-1/2 left-[14px] -translate-y-1/2 bg-white px-1 text-base transition-all duration-300 peer-valid:top-0 peer-valid:left-3.5 peer-valid:-translate-y-1/2 peer-focus:top-0 peer-focus:left-3.5 peer-focus:-translate-y-1/2"
              >
                Choose Subject
              </label>
            </div>

            <!-- Message -->
            <div class="relative w-full">
              <textarea
                id="message"
                placeholder=" "
                rows="4"
                class="peer focus:border-primary-main focus:ring-primary-main/10 border-gray-tertiary/32 w-full rounded-lg border px-3.5 py-4 text-base transition-all focus:ring-4 focus:outline-none"
              ></textarea>
              <label
                for="message"
                class="peer-focus:text-primary-main peer-not-placeholder-shown:text-primary-main text-gray-secondary absolute top-6 left-[14px] -translate-y-1/2 bg-white px-1 text-base transition-all duration-300 peer-not-placeholder-shown:top-0 peer-not-placeholder-shown:left-3.5 peer-not-placeholder-shown:-translate-y-1/2 peer-focus:top-0 peer-focus:left-3.5 peer-focus:-translate-y-1/2"
              >
                Write your message
              </label>
            </div>

            <button
              type="submit"
              class="bg-primary-main hover:bg-primary-main-dark text-success-light w-full rounded-lg py-4 text-base font-bold transition-all hover:text-white"
            >
              Send Your Quiries
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>
