<?php

use Livewire\Component;
use App\Models\Cart as CartModel;
use Livewire\Attributes\On;

new class extends Component {
    public $cart;

    public function mount($cart): void
    {
        $this->cart = $cart;
    }

    #[On('cart-updated')]
    public function refreshCart(): void
    {
        if ($this->cart) {
            $this->cart = CartModel::with('items')->find($this->cart->getKey());
        }
    }
};

?>

@php
    $subtotal = (float) ($cart?->subtotal ?? 0);
    $vat = round($subtotal * 0.4, 2);
    $cartIsEmpty = ($cart?->total_quantity ?? 0) <= 0;
@endphp

<div>
    <div class="space-y-6 rounded-2xl border border-gray-300 bg-white p-4 sm:p-6">
        <h3 class="text-gray-primary text-xl font-bold">
            Order Summary
        </h3>
        <!-- Coupon Form -->
        <div class="border-gray-tertiary/32 relative flex items-center overflow-hidden rounded-lg border bg-white">
            <input
                class="text-gray-primary h-12 w-full border-0 bg-transparent px-4 py-3 text-base font-normal placeholder-gray-400 focus:outline-none"
                placeholder="Coupon Code" type="text" />
            <button
                class="bg-primary-main text-success-light hover:bg-primary-main-dark absolute top-0 right-0 h-12 shrink-0 px-5 py-3 text-base font-medium transition-colors"
                type="button">
                Apply
            </button>
        </div>
        <!-- Pricing Details -->
        <ul class="space-y-4 text-base font-normal">
            <li class="flex items-center justify-between text-base">
                <span class="text-gray-secondary">Sub-Total</span>
                <span class="font-semibold text-gray-900">Rs. {{ number_format($subtotal, 2) }}</span>
            </li>
            <li class="flex items-center justify-between text-base">
                <span class="text-gray-secondary">VAT (40%)</span>
                <span class="font-semibold text-gray-900">Rs. {{ number_format($vat, 2) }}</span>
            </li>
            <li class="border-gray-tertiary/24 my-4 border-t"></li>
            <li class="flex items-center justify-between text-lg font-medium">
                <span class="text-gray-primary font-bold">Total</span>
                <span class="font-bold text-gray-900">Rs. {{ number_format($subtotal + $vat, 2) }}</span>
            </li>
        </ul>
    </div>
    <!-- Terms and Checkbox -->
    <div class="space-y-4">
        <!-- Primary & Secondary Buttons -->
        <div class="space-y-3 pt-2">
            <form action="{{ route('checkout') }}" method="GET">
                <button
                    class="bg-primary-main hover:bg-primary-main-dark text-success-light flex h-12 w-full items-center justify-center rounded-lg text-base font-medium transition-all duration-200 disabled:cursor-not-allowed disabled:opacity-50"
                    type="submit"
                    @disabled($cartIsEmpty)>
                    Proceed to checkout
                </button>
            </form>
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
