<?php

use Livewire\Component;
use App\Models\Cart as CartModel;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Attributes\Locked;

new class extends Component 
{
    public $cart;

    #[Locked]
    public bool $confirmingRemoval = false;

    public function mount($cart): void
    {
        $this->cart = $cart;
    }

    #[On('cart-updated')]
    public function refreshCart(): void
    {
        $this->cart?->refresh();
    }

    public function confirmRemoveCart(): void
    {
        $this->confirmingRemoval = true;
    }

    public function cancelRemoveCart(): void
    {
        $this->confirmingRemoval = false;
    }

    public function removeCart(): void
    {
        abort_unless($this->confirmingRemoval, 403);

        $cartQuery = CartModel::query()
            ->whereKey($this->cart->getKey())
            ->where('status', 'active');

        if (Auth::check()) {
            $cartQuery->where('user_id', Auth::id());
        } else {
            $cartQuery->whereNull('user_id')
                ->where('session_id', session()->getId());
        }

        $cart = $cartQuery->firstOrFail();
        $cart->items()->delete();
        $this->cart = $cart->refresh();
        $this->confirmingRemoval = false;

        $this->dispatch('cart-updated');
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
    @if (($this->cart?->total_quantity ?? 0) > 0)
        <div>
            <button
                type="button"
                wire:click="confirmRemoveCart"
                class="text-error-dark flex items-center gap-1 bg-transparent text-base font-medium transition-opacity hover:opacity-80">
                <svg fill="none" height="20" viewbox="0 0 20 20" width="20" xmlns="http://www.w3.org/2000/svg">
                    <path d="M15.8337 4.16797L4.16699 15.8346M4.16699 4.16797L15.8337 15.8346" stroke="currentColor"
                        stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></path>
                </svg>
                Remove All
            </button>
        </div>
    @endif

    @if ($confirmingRemoval)
        <dialog
            closedby="any"
            x-init="$el.showModal()"
            x-on:close="$wire.cancelRemoveCart()"
            aria-labelledby="remove-cart-title"
            aria-describedby="remove-cart-description"
            class="m-auto w-[calc(100%-2rem)] max-w-md rounded-xl bg-white p-6 shadow-xl backdrop:bg-black/50"
        >
            <h2 id="remove-cart-title" class="text-gray-primary text-lg font-semibold">
                Remove all items?
            </h2>
            <p id="remove-cart-description" class="text-gray-secondary mt-2 text-pretty">
                Are you sure you want to remove every item from your cart?
            </p>
            <div class="mt-6 flex justify-end gap-3">
                <button
                    type="button"
                    autofocus
                    x-on:click="$el.closest('dialog').close()"
                    class="rounded-lg px-3.5 py-2 text-sm font-medium text-gray-900 ring-1 ring-gray-300 ring-inset hover:bg-gray-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600"
                >
                    Cancel
                </button>
                <button
                    type="button"
                    wire:click="removeCart"
                    wire:loading.attr="disabled"
                    wire:target="removeCart"
                    class="rounded-lg bg-red-600 px-3.5 py-2 text-sm font-medium text-white hover:bg-red-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600 disabled:cursor-not-allowed disabled:opacity-50"
                >
                    <span wire:loading.remove wire:target="removeCart">Remove all</span>
                    <span wire:loading wire:target="removeCart">Removing...</span>
                </button>
            </div>
        </dialog>
    @endif
</div>
