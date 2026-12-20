<div>
    <!-- Breadcrumb -->
    <livewire:breadcrumb :page="'Checkout'" />
    <section>
      <div class="custom-container">
        <div class="grid grid-cols-1 gap-6 xl:grid-cols-12">
          <div class="xl:col-span-8">
            <div class="space-y-6">
              <livewire:checkout-form 
                :cart="$cart"
                :paymentMethods="$paymentMethods"
              />
            </div>
          </div>
          <div class="xl:col-span-4">
            <livewire:checkout-order-summary 
              :cart="$cart" 
              :cartItems="$cartItems" 
            />
          </div>
        </div>
      </div>
    </section>
    @include('partials.common.feature-grid')
</div>
