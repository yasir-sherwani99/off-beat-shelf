<?php

use Livewire\Component;
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;

new class extends Component {
    public $cartCount = 0;

    public function mount()
    {
        $this->updateCartCount();
    }

    #[On('cart-updated')]
    public function updateCartCount()
    {
        $cart = Cart::where('status', 'active')->when(Auth::check(), fn($query) => $query->where('user_id', Auth::id()), fn($query) => $query->where('session_id', session()->getId()))->first();

        $this->cartCount = $cart ? $cart->items()->sum('quantity') : 0;
    }
};
?>

<a class="flex items-center gap-4" x-data="{ cartOpen: false }" href="{{ route('cart') }}">
    <div @click="cartOpen = true"
        class="bg-primary-main hover:bg-primary-main-dark inline-flex size-12 shrink-0 cursor-pointer items-center justify-center rounded-full transition-colors">
        <svg fill="none" height="24" viewbox="0 0 24 24" width="24" xmlns="http://www.w3.org/2000/svg">
            <path d="M8 16L16.7201 15.2733C19.4486 15.046 20.0611 14.45 20.3635 11.7289L21 6" stroke="#AAF27F"
                stroke-linecap="round" stroke-width="1.5"></path>
            <path d="M6 6L22 6" stroke="#AAF27F" stroke-linecap="round" stroke-width="1.5"></path>
            <circle cx="6" cy="20" r="2" stroke="#AAF27F" stroke-width="1.5"></circle>
            <circle cx="17" cy="20" r="2" stroke="#AAF27F" stroke-width="1.5"></circle>
            <path d="M8 20L15 20" stroke="#AAF27F" stroke-linecap="round" stroke-width="1.5"></path>
            <path
                d="M2 2L2.966 2C3.91068 2 4.73414 2.62459 4.96326 3.51493L7.93852 15.0765C8.08887 15.6608 7.9602 16.2797 7.58824 16.7616L6.63213 18"
                stroke="#AAF27F" stroke-linecap="round" stroke-width="1.5"></path>
        </svg>
    </div>
    <div class="cursor-pointer">
        <span class="text-gray-secondary hover:text-primary-main block text-base transition-colors">
            Cart
        </span>
        <span class="text-gray-primary block text-base font-medium">{{ $this->cartCount }} - Items</span>
    </div>
</a>
