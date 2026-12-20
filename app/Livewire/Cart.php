<?php

namespace App\Livewire;

use App\Models\Cart as CartModel;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Cart extends Component
{
    public function render()
    {
        $cartQuery = CartModel::query()
                        ->where('status', 'active');

        if (Auth::check()) {
            $cartQuery->where('user_id', Auth::id());
        } else {
            $cartQuery->whereNull('user_id')
                ->where('session_id', session()->getId());
        }

        $cart = $cartQuery->with(['items.product', 'items.productVariant'])->first();

    //    dd($cart);

        return view('livewire.cart', [
            'cart' => $cart,
            'cartItems' => $cart?->items ?? collect(),
        ])->layout('layouts.app');
    }
}
