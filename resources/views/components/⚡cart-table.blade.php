<?php

use Livewire\Component;
use App\Models\Cart as CartModel;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;

new class extends Component {
    public $cart;
    public $cartItems;

    public function mount($cart, $cartItems)
    {
        $this->cart = $cart;
        $this->cartItems = $cartItems;
    }

    #[On('cart-updated')]
    public function refreshCartItems(): void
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

<div class="overflow-x-auto">
    <table class="w-full">
        <thead>
            <tr class="bg-gray-100">
                <th class="text-gray-secondary p-4 text-left text-base font-medium first:pl-6">
                    Product
                </th>
                <th class="text-gray-secondary p-4 text-left text-base font-medium">
                    Price
                </th>
                <th class="text-gray-secondary p-4 text-left text-base font-medium">
                    Quantity
                </th>
                <th class="text-gray-secondary p-4 text-left text-base font-medium">
                    Subtotal
                </th>
                <th class="text-gray-secondary p-4 text-left text-base font-medium last:pr-6">
                    Action
                </th>
            </tr>
        </thead>
        <tbody>
            @if (count($cartItems) > 0)
                @foreach ($cartItems as $cartItem)
                    <livewire:cart-item :cart="$cart" :cartItem="$cartItem" :key="$cartItem->id" />
                @endforeach
            @else
                <tr class="border-b border-gray-100 last:border-b-0">
                    <td colspan="5" class="p-4 whitespace-nowrap first:pl-6">
                        Your cart is empty.
                    </td>
                </tr>
            @endif
        </tbody>
    </table>
</div>
