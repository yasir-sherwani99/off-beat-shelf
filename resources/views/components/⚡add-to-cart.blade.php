<?php

use Livewire\Component;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

new class extends Component 
{
    public $variant;

    public int $quantity = 1;

    public function mount($variant): void
    {
        $this->variant = $variant;
    }

    public function addToCart(): void
    {
        $this->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $variant = $this->variant;

        DB::transaction(function () use ($variant) {

            // Find the active cart for the current customer or guest.
            $cartQuery = Cart::query()
                ->where('status', 'active');

            if (Auth::check()) {
                $cartQuery->where('user_id', Auth::id());
            } else {
                $cartQuery->whereNull('user_id')
                    ->where('session_id', session()->getId());
            }

            $cart = $cartQuery->first();

            if (!$cart) {
                $cart = Cart::create([
                    'user_id' => Auth::id(),
                    'session_id' => session()->getId(),
                    'status' => 'active',
                ]);
            }

            // Check whether this variant already exists in the cart.
            $cartItem = CartItem::where('cart_id', $cart->id)
                ->where('product_variant_id', $variant->id)
                ->first();

            if ($cartItem) {
                $cartItem->increment('quantity', $this->quantity);
            } else {
                CartItem::create([
                    'cart_id' => $cart->id,
                    'product_id' => $variant->product_id,
                    'product_variant_id' => $variant->id,
                    'quantity' => $this->quantity,
                    'unit_price' => $variant->price,
                ]);
            }
        });

        $this->dispatch(
            'cart-updated',
            message: 'Product added to cart successfully!'
        );

        $this->quantity = 1;
    }
};
?>

<div class="flex gap-3">
    <button
        class="hover:bg-primary-main hover:text-success-light text-gray-secondary hover:border-primary-main flex size-12 shrink-0 items-center justify-center rounded-lg border border-gray-300 bg-gray-100 transition-all duration-300">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
            <path
                d="M16.2201 3.32846C13.9854 1.95769 12.035 2.51009 10.8633 3.39001C10.3828 3.7508 10.1426 3.93119 10.0013 3.93119C9.85997 3.93119 9.61976 3.7508 9.13935 3.39002L9.13934 3.39001C7.96765 2.51009 6.01721 1.95769 3.7825 3.32846C0.849693 5.12745 0.186069 11.0624 6.95091 16.0695C8.2394 17.0232 8.88365 17.5 10.0013 17.5C11.119 17.5 11.7632 17.0232 13.0517 16.0695C19.8165 11.0624 19.1529 5.12745 16.2201 3.32846Z"
                stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
        </svg>
    </button>
    <button
        type="button"
        wire:click="addToCart"
        wire:loading.attr="disabled"
        wire:target="addToCart"
        class="bg-primary-main hover:bg-primary-main-dark text-success-light flex h-12 w-full flex-1 shrink-0 items-center justify-center gap-2 rounded-lg px-4 py-3 text-sm font-medium transition-all duration-300">
        <span
            wire:loading.remove
            wire:target="addToCart"
            class="flex items-center gap-2"
        >
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                <g clip-path="url(#clip0_37995_40602)">
                    <path d="M6.6665 13.3333L13.9333 12.7278C16.207 12.5383 16.7174 12.0417 16.9694 9.77406L17.4998 5"
                        stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                    <path d="M5 5L18.3333 5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                    <circle cx="4.99967" cy="16.6667" r="1.66667" stroke="currentColor" stroke-width="1.5" />
                    <circle cx="14.1667" cy="16.6667" r="1.66667" stroke="currentColor" stroke-width="1.5" />
                    <path d="M6.66667 16.6666L12.5 16.6666" stroke="currentColor" stroke-width="1.5"
                        stroke-linecap="round" />
                    <path
                        d="M1.6665 1.66663L2.47151 1.66663C3.25874 1.66663 3.94495 2.18712 4.13589 2.92907L6.61527 12.5637C6.74057 13.0506 6.63334 13.5664 6.32337 13.9679L5.52661 15"
                        stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                </g>
            </svg>
            <span>Add to Cart</span>
        </span>
        {{-- Loader --}}
        <span
            wire:loading.flex
            wire:target="addToCart"
            class="items-center gap-2"
        >
            <svg
                class="w-5 h-5 animate-spin"
                xmlns="http://www.w3.org/2000/svg"
                fill="none"
                viewBox="0 0 24 24"
            >
                <circle
                    class="opacity-25"
                    cx="12"
                    cy="12"
                    r="10"
                    stroke="currentColor"
                    stroke-width="4"
                />

                <path
                    class="opacity-75"
                    fill="currentColor"
                    d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"
                />
            </svg>
        </span>
    </button>
</div>
