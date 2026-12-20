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
                <div class="overflow-x-auto">
                  <table class="w-full">
                    <thead>
                      <tr class="bg-gray-100">
                        <th
                          class="text-gray-secondary p-4 text-left text-base font-medium first:pl-6"
                        >
                          Product
                        </th>
                        <th
                          class="text-gray-secondary p-4 text-left text-base font-medium"
                        >
                          Price
                        </th>
                        <th
                          class="text-gray-secondary p-4 text-left text-base font-medium"
                        >
                          Quantity
                        </th>
                        <th
                          class="text-gray-secondary p-4 text-left text-base font-medium"
                        >
                          Subtotal
                        </th>
                        <th
                          class="text-gray-secondary p-4 text-left text-base font-medium last:pr-6"
                        >
                          Action
                        </th>
                      </tr>
                    </thead>
                    <tbody>
                      @if (count($cartItems) > 0)
                        @foreach ($cartItems as $cartItem)
                          <livewire:cart-item :cart="$cart" :cartItem="$cartItem" :key="$cartItem->id" />
                        @endforeach
                      @else
                        <tr class="border-b border-gray-100 last:border-b-0">
                          <td 
                            colspan="5" 
                            class="p-4 whitespace-nowrap first:pl-6"
                          >
                              Your cart is empty.
                          </td>
                        </tr>
                      @endif
                    </tbody>
                  </table>
                </div>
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
