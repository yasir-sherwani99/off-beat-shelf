<!-- Comment -->
<section class="rounded-3xl border border-gray-300 p-5 sm:p-8">
  <div class="border-gray-tertiary/24 flex justify-between border-b pb-8">
    <h4 class="text-gray-primary text-xl font-bold">Comments</h4>
    <div>
      <select
        class="border-gray-tertiary/32 focus:border-primary-main focus:ring-primary-main/10 h-10 rounded-lg border px-2 py-1 pr-4 focus:ring-4 focus:outline-none"
      >
        <option value="">Short</option>
        <option value="">Oldest</option>
        <option value="">Newest</option>
      </select>
    </div>
  </div>

  <!-- Comment List -->
  <div class="mt-8 space-y-8">
    <!-- Single Comment -->
    <div class="border-gray-tertiary/24 flex gap-4 border-b pb-6">
      <div class="size-12 shrink-0 overflow-hidden rounded-full">
        <img src="./images/blog/blog-avatar/avatar-1.webp" alt="avatar" />
      </div>
      <div class="flex-1">
        <div class="flex items-center justify-between">
          <h5 class="text-gray-primary text-base font-medium">Robert Fox</h5>
          <button
            class="text-primary-main text-base font-medium hover:underline"
          >
            Reply
          </button>
        </div>
        <p class="text-gray-secondary my-1 text-sm">12:40PM, 14 Nov, 2026</p>
        <p class="text-gray-secondary text-base leading-6">
          Very nice ! On the other hand, we denounce with righteous indignation
          and dislike men who are so beguiled and demoralized by the
        </p>

        <!-- Nested Comment -->
        <div class="mt-6 flex gap-4">
          <div class="size-11 shrink-0 overflow-hidden rounded-full">
            <img src="./images/blog/blog-avatar/avatar-2.webp" alt="avatar" />
          </div>
          <div class="flex-1">
            <div class="flex items-center justify-between">
              <h5 class="text-gray-primary text-base font-medium">
                Brooklyn Simmons
              </h5>
            </div>
            <p class="text-gray-secondary my-1 text-sm">
              12:40PM, 14 Nov, 2026
            </p>
            <p class="text-gray-secondary text-base leading-6">
              Very nice ! On the other hand, we denounce with righteous
              indignation and dislike men who are so beguiled and demoralized by
              the
            </p>
          </div>
        </div>
      </div>
    </div>

    <!-- Single Comment -->
    <div class="border-gray-tertiary/24 flex gap-4 border-b pb-6">
      <div class="size-12 shrink-0 overflow-hidden rounded-full">
        <img src="./images/blog/blog-avatar/avatar-3.webp" alt="avatar" />
      </div>
      <div class="flex-1">
        <div class="flex items-center justify-between">
          <h5 class="text-gray-primary text-base font-medium">Jacob Jones</h5>
          <button
            class="text-primary-main text-base font-medium hover:underline"
          >
            Reply
          </button>
        </div>
        <p class="text-gray-secondary my-1 text-sm">12:40PM, 14 Nov, 2026</p>
        <p class="text-gray-secondary text-base leading-6">
          Very nice ! On the other hand, we denounce with righteous indignation
          and dislike men who are so beguiled and demoralized by the
        </p>

        <!-- Nested Comment -->
        <div class="mt-6 flex gap-4">
          <div class="size-11 shrink-0 overflow-hidden rounded-full">
            <img src="./images/blog/blog-avatar/avatar-4.webp" alt="avatar" />
          </div>
          <div class="flex-1">
            <div class="flex items-center justify-between">
              <h5 class="text-gray-primary text-base font-medium">
                Guy Hawkins
              </h5>
            </div>
            <p class="text-gray-secondary my-1 text-sm">
              12:40PM, 14 Nov, 2026
            </p>
            <p class="text-gray-secondary text-base leading-6">
              Very nice ! On the other hand, we denounce with righteous
              indignation and dislike men who are so beguiled and demoralized by
              the
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="mt-12 rounded-3xl border border-gray-300 p-6">
    <h4 class="text-gray-primary mb-6 text-xl font-bold">Add Comments</h4>
    <form action="#">
      <div class="flex flex-col gap-6">
        <div class="relative w-full">
          <textarea
            id="comment"
            placeholder=""
            class="peer focus:border-primary-main focus:ring-primary-main/10 border-gray-tertiary/32 h-[128px] w-full resize-none rounded-[20px] border p-4 text-base focus:ring-4 focus:outline-none"
          ></textarea>
          <label
            for="comment"
            class="peer-focus:text-primary-main peer-not-placeholder-shown:text-primary-main text-gray-secondary absolute top-4 left-[14px] bg-white px-1 text-base transition-all duration-300 peer-not-placeholder-shown:top-0 peer-not-placeholder-shown:left-1/2 peer-not-placeholder-shown:-translate-x-1/2 peer-not-placeholder-shown:-translate-y-1/2 peer-not-placeholder-shown:text-base peer-focus:top-0 peer-focus:left-3.5 peer-focus:-translate-y-1/2 peer-focus:text-base"
          >
            Comment*
          </label>
        </div>
        <div class="relative w-full">
          <input
            type="text"
            id="name"
            placeholder=""
            class="peer focus:border-primary-main focus:ring-primary-main/10 border-gray-tertiary/32 w-full rounded-lg border px-3.5 py-4 text-base focus:ring-4 focus:outline-none"
          />
          <label
            for="name"
            class="peer-focus:text-primary-main peer-not-placeholder-shown:text-primary-main text-gray-secondary absolute top-1/2 left-[14px] -translate-y-1/2 bg-white px-1 text-base transition-all duration-300 peer-not-placeholder-shown:top-0 peer-not-placeholder-shown:left-1/2 peer-not-placeholder-shown:-translate-x-1/2 peer-not-placeholder-shown:-translate-y-1/2 peer-not-placeholder-shown:text-base peer-focus:top-0 peer-focus:left-3.5 peer-focus:-translate-y-1/2 peer-focus:text-base"
          >
            Name*
          </label>
        </div>
        <div class="relative w-full">
          <input
            type="text"
            id="name"
            placeholder=""
            class="peer focus:border-primary-main focus:ring-primary-main/10 border-gray-tertiary/32 w-full rounded-lg border px-3.5 py-4 text-base focus:ring-4 focus:outline-none"
          />
          <label
            for="name"
            class="peer-focus:text-primary-main peer-not-placeholder-shown:text-primary-main text-gray-secondary absolute top-1/2 left-[14px] -translate-y-1/2 bg-white px-1 text-base transition-all duration-300 peer-not-placeholder-shown:top-0 peer-not-placeholder-shown:left-1/2 peer-not-placeholder-shown:-translate-x-1/2 peer-not-placeholder-shown:-translate-y-1/2 peer-not-placeholder-shown:text-base peer-focus:top-0 peer-focus:left-3.5 peer-focus:-translate-y-1/2 peer-focus:text-base"
          >
            Email*
          </label>
        </div>
        <div class="flex justify-end">
          <button
            class="group bg-primary-main hover:bg-primary-main-dark text-success-light inline-flex items-center justify-center gap-2 rounded-lg px-5 py-3 text-base font-medium transition-all hover:text-white"
          >
            Post Comment
          </button>
        </div>
      </div>
    </form>
  </div>
</section>
