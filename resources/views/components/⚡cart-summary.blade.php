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
    <livewire:cart-order-summary :cart="$cart" />
</div>
