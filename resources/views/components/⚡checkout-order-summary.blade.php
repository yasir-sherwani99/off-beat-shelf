<?php

use App\Models\Cart as CartModel;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Component;

new class extends Component {
    public $cart;
    public $cartItems;

    public function mount($cart, $cartItems): void
    {
        $this->cart = $cart;
        $this->cartItems = $cartItems;
    }

    #[On('cart-updated')]
    public function refreshCart(): void
    {
        $cartQuery = CartModel::query()->where('status', 'active');

        if (Auth::check()) {
            $cartQuery->where('user_id', Auth::id());
        } else {
            $cartQuery->whereNull('user_id')
                ->where('session_id', session()->getId());
        }

        $this->cart = $cartQuery
            ->with(['items.product', 'items.productVariant'])
            ->first();
        $this->cartItems = $this->cart?->items ?? collect();
    }
};
?>

@php
    $subtotal = (float) ($cart?->subtotal ?? 0);
    $vat = round($subtotal * 0.4, 2);
@endphp

<div class="wow animate__fadeInUp space-y-6 rounded-2xl border border-gray-300 p-6" data-wow-delay="0.3s">
    <div>
        <h2 class="text-gray-primary mb-6 text-xl leading-7.5 font-bold">
            Order Summary
        </h2>
        <ul class="space-y-4">
            @forelse ($cartItems as $cartItem)
                <li class="wow animate__fadeInUp flex items-center gap-3 rounded-xl border border-gray-300 p-3"
                    data-wow-delay="{{ 0.4 + ($loop->index * 0.1) }}s">
                    <div class="shrink-0">
                        <img
                            alt="{{ $cartItem->product?->name ?? $cartItem->productVariant?->variant_name ?? 'Cart item' }}"
                            class="size-15 rounded-lg object-cover"
                            src="{{ $cartItem->product?->feature_image
                                ? asset($cartItem->product->feature_image)
                                : asset('theme/images/cart/single-vendor/product-2.webp') }}"
                        />
                    </div>
                    <div class="min-w-0 flex-1">
                        <h3 class="text-gray-primary mb-1 text-base leading-6 font-medium">
                            {{ $cartItem->product?->name ?? $cartItem->productVariant?->variant_name ?? 'Product' }}
                        </h3>
                        <div class="flex items-center justify-between gap-2">
                            <p class="text-gray-secondary text-base leading-6">
                                {{ $cartItem->quantity }} x
                                {{ $cartItem->productVariant?->variant_name ?? 'item' }}
                            </p>
                            <span class="text-primary-main shrink-0 font-medium">
                                Rs. {{ number_format($cartItem->total_price, 2) }}
                            </span>
                        </div>
                    </div>
                </li>
            @empty
                <li class="rounded-xl border border-gray-300 p-4 text-gray-secondary">
                    Your cart is empty.
                </li>
            @endforelse
        </ul>
    </div>
    <div class="rounded-2xl bg-gray-100 p-6">
        <h2 class="text-gray-primary mb-6 text-xl leading-7.5 font-bold">
            Order Summary
        </h2>
        <ul class="space-y-4 pb-4">
            <li class="flex items-center justify-between">
                <span class="text-gray-secondary text-base leading-6">Sub-Total</span>
                <span class="text-gray-primary text-base leading-6">Rs. {{ number_format($subtotal, 2) }}</span>
            </li>
            <li class="flex items-center justify-between">
                <span class="text-gray-secondary text-base leading-6">VAT (40%)</span>
                <span class="text-gray-primary text-base leading-6">Rs. {{ number_format($vat, 2) }}</span>
            </li>
            <li class="flex items-center justify-between">
                <span class="text-gray-secondary text-base leading-6">Discount</span>
                <span class="text-gray-primary text-base leading-6">Rs. 0.00</span>
            </li>
            <li class="flex items-center justify-between">
                <span class="text-gray-secondary text-base leading-6">Shipment</span>
                <span class="text-gray-primary text-base leading-6">Rs. 0.00</span>
            </li>
            <li class="flex items-center justify-between">
                <span class="text-gray-secondary text-base leading-6">Tax</span>
                <span class="text-gray-primary text-base leading-6">Rs. 0.00</span>
            </li>
        </ul>
        <div class="border-gray-tertiary/24 flex items-center justify-between border-t pt-4">
            <span class="text-gray-primary text-lg leading-6 font-medium">Total</span>
            <span class="text-gray-primary text-lg leading-6 font-medium">
                Rs. {{ number_format($subtotal + $vat, 2) }}
            </span>
        </div>
    </div>
</div>
