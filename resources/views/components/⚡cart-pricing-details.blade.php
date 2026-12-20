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
@endphp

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
