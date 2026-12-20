<?php

namespace App\Livewire;

use App\Models\Cart as CartModel;
use App\Models\PaymentMethod as PaymentMethodModel;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Checkout extends Component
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

        $paymentMethods = PaymentMethodModel::active()->get();

        return view('livewire.checkout', [
            'cart' => $cart,
            'cartItems' => $cart?->items ?? collect(),
            'paymentMethods' => $paymentMethods,
        ])->layout('layouts.app');
    }
}
