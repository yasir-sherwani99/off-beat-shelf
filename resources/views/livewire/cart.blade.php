<div>
    <!-- Breadcrumb -->
    <livewire:breadcrumb :page="'Shopping Cart'" />
    <main>
      <section class="pb-12">
        <div class="custom-container">
          <div class="grid grid-cols-1 gap-4 xl:grid-cols-12 xl:gap-6">
            <div class="xl:col-span-8">
              <div class="border-gray-tertiary/24 overflow-hidden rounded-2xl border bg-white">
                <livewire:cart-header :cart="$cart" />
                <livewire:cart-table :cart="$cart" :cartItems="$cartItems" />
              </div>
            </div>
            <!-- Sidebar Order Summary -->
            <div class="xl:col-span-4">
              <livewire:cart-order-summary :cart="$cart" />
            </div>
          </div>
        </div>
      </section>
      @include('partials.common.feature-grid')
      @include('partials.cart.new-branded-product-1')
      @include('partials.layout.footer-top-1')
    </main>
</div>
