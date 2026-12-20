<?php

use Livewire\Component;

new class extends Component {
    public $cart;

    public function mount($cart): void
    {
        $this->cart = $cart;
    }
};
?>

<div class="border-gray-tertiary/24 space-y-6 rounded-2xl border bg-white p-6">
    <!-- Spend For Free Shipping Banner -->
    <livewire:free-shipping-banner />
    <!-- Order Summary Inner Box -->
    <div class="space-y-6 rounded-2xl border border-gray-300 bg-white p-4 sm:p-6">
        <h3 class="text-gray-primary text-xl font-bold">
            Order Summary
        </h3>
        <!-- Coupon Form -->
        <livewire:coupon-form />
        <!-- Pricing Details -->
        <livewire:cart-pricing-details :cart="$cart" />
    </div>
    <!-- Terms and Checkbox -->
    <div class="space-y-4">
        <label class="flex cursor-pointer items-center gap-3">
            <input class="peer sr-only" type="checkbox" />
            <!-- Custom Premium Checkbox -->
            <div
                class="border-gray-tertiary/32 peer-checked:bg-primary-main peer-checked:border-primary-main peer-checked:text-success-light flex size-5 shrink-0 items-center justify-center rounded border bg-white text-transparent transition-all duration-200">
                <svg class="size-3.5 fill-current" viewbox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                    <path clip-rule="evenodd"
                        d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z"
                        fill-rule="evenodd"></path>
                </svg>
            </div>
            <span class="text-gray-secondary text-base font-normal select-none">
                I agree with the
                <a class="text-secondary-main font-semibold underline" href="#">Terms</a>
                and
                <a class="text-secondary-main font-semibold underline" href="#">conditions</a>
            </span>
        </label>
        <!-- Primary & Secondary Buttons -->
        <div class="space-y-3 pt-2">
            <button
                class="bg-primary-main hover:bg-primary-main-dark text-success-light flex h-12 w-full items-center justify-center rounded-lg text-base font-medium transition-all duration-200"
                type="button">
                Proceed to checkout
            </button>
            <button
                class="border-gray-tertiary/32 text-gray-primary flex h-12 w-full items-center justify-center gap-2 rounded-lg border bg-white text-base font-medium transition-all duration-200 hover:bg-gray-50"
                type="button">
                Continue shopping
                <svg fill="none" height="22" viewbox="0 0 22 22" width="22"
                    xmlns="http://www.w3.org/2000/svg">
                    <path d="M18.3332 11L3.6665 11" stroke="#161C24" stroke-linecap="round" stroke-linejoin="round"
                        stroke-width="1.5"></path>
                    <path
                        d="M13.75 15.5846C13.75 15.5846 18.3333 12.2091 18.3333 11.0013C18.3333 9.79347 13.75 6.41797 13.75 6.41797"
                        stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></path>
                </svg>
            </button>
        </div>
    </div>
</div>
