<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Home;
use App\Livewire\ProductDetail;
use App\Livewire\Cart;
use App\Livewire\Checkout;
use App\Livewire\OrderSuccess;
use App\Livewire\Register;
use App\Livewire\Dashboard;

Route::get('/', Home::class)->name('home');
Route::get('product-details', ProductDetail::class)->name('product-details');
Route::get('cart', Cart::class)->name('cart');
Route::get('checkout', Checkout::class)->name('checkout');
Route::get('order-success', OrderSuccess::class)->name('order-success');
Route::get('register', Register::class)->name('register');

// User
Route::prefix('user')->group(function () {
    Route::get('dashboard', Dashboard::class)->name('user.dashboard');
});
