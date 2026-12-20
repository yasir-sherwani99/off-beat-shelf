<?php

use Livewire\Component;

new class extends Component 
{
    public $cart;

    public function mount($cart): void
    {
        $this->cart = $cart;
    }
};
?>

<div class="flex items-center justify-between p-6">
    <div>
        <h3 class="text-gray-primary text-xl font-bold">
            Cart
            <span class="text-gray-secondary text-base font-normal">({{ $this->cart?->total_quantity ?? 0 }} items)</span>
        </h3>
    </div>
    <div>
        <button
            class="text-error-dark flex items-center gap-1 bg-transparent text-base font-medium transition-opacity hover:opacity-80">
            <svg fill="none" height="20" viewbox="0 0 20 20" width="20" xmlns="http://www.w3.org/2000/svg">
                <path d="M15.8337 4.16797L4.16699 15.8346M4.16699 4.16797L15.8337 15.8346" stroke="currentColor"
                    stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></path>
            </svg>
            Remove All
        </button>
    </div>
</div>
