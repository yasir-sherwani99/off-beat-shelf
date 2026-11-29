<section class="bg-white py-12">
  <div class="custom-container" x-data="{ activeTab: 'description' }">
    <!-- Tab Navigation Bar -->
    <nav class="mb-5 flex flex-nowrap overflow-x-auto gap-5 sm:mb-8 lg:gap-14 [&::-webkit-scrollbar]:hidden">
      <button
        @click="activeTab = 'description'"
        class="shrink-0 cursor-pointer border-b-2 py-2 text-base"
        :class="activeTab === 'description' ? 'text-primary-main border-primary-main font-medium' : 'text-gray-secondary hover:text-primary-main border-transparent font-normal'"
      >
        Description
      </button>
      <button
        @click="activeTab = 'specification'"
        class="shrink-0 cursor-pointer border-b-2 py-2 text-base"
        :class="activeTab === 'specification' ? 'text-primary-main border-primary-main font-medium' : 'text-gray-secondary hover:text-primary-main border-transparent font-normal'"
      >
        Specification
      </button>
      <button
        @click="activeTab = 'reviews'"
        class="shrink-0 flex cursor-pointer items-center gap-2 border-b-2 py-2 text-base"
        :class="activeTab === 'reviews' ? 'text-primary-main border-primary-main font-medium' : 'text-gray-secondary hover:text-primary-main border-transparent font-normal'"
      >
        Reviews
        <span
          class="text-success-light bg-primary-main inline-flex h-6 min-w-6 items-center justify-center rounded-full p-1 text-xs font-normal"
        >
          25
        </span>
      </button>
      <button
        @click="activeTab = 'questions'"
        class="shrink-0 flex cursor-pointer items-center gap-2 border-b-2 py-2 text-base"
        :class="activeTab === 'questions' ? 'text-primary-main border-primary-main font-medium' : 'text-gray-secondary hover:text-primary-main border-transparent font-normal'"
      >
        Questions
        <span
          class="text-success-light bg-primary-main inline-flex h-6 min-w-6 items-center justify-center rounded-full p-1 text-xs font-normal"
        >
          05
        </span>
      </button>
    </nav>

    <!-- Tab Contents -->
    <div>
      <!-- Description Tab -->
      <div x-show="activeTab === 'description'">
        @include('partials.product-details.product-details-10.description')
      </div>

      <!-- Specification Tab -->
      <div x-show="activeTab === 'specification'">
        @include('partials.product-details.product-details-10.information')
      </div>

      <!-- Reviews Tab -->
      <div x-show="activeTab === 'reviews'">
        @include('partials.product-details.common.reviews')
      </div>

      <!-- Questions Tab -->
      <div
        x-show="activeTab === 'questions'"
        x-data="{ activeQuestion: null }"
        class="space-y-4"
      >
        @include('partials.product-details.common.reviews')
      </div>
    </div>
  </div>
</section>
