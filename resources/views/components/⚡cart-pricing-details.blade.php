<?php

use Livewire\Component;

new class extends Component {
    //
};
?>

<ul class="space-y-4 text-base font-normal">
    <li class="flex items-center justify-between text-base">
        <span class="text-gray-secondary">Sub-Total</span>
        <span class="font-semibold text-gray-900">${{ number_format($cart?->subtotal ?? 0, 2) }}</span>
    </li>
    <li class="flex items-center justify-between text-base">
        <span class="text-gray-secondary">VAT ( 40% )</span>
        <span class="font-semibold text-gray-900">${{ number_format(($cart?->subtotal ?? 0) * 0.4, 2) }}</span>
    </li>
    <li class="border-gray-tertiary/24 my-4 border-t"></li>
    <li class="flex items-center justify-between text-lg font-medium">
        <span class="text-gray-primary font-bold">Total</span>
        <span class="font-bold text-gray-900">${{ number_format(($cart?->subtotal ?? 0) * 1.4, 2) }}</span>
    </li>
</ul>
