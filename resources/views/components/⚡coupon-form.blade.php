<?php

use Livewire\Component;

new class extends Component {
    //
};
?>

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
