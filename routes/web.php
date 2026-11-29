<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Home;
use App\Livewire\ProductDetail;
use App\Livewire\Cart;
use App\Livewire\Checkout;
use App\Livewire\OrderSuccess;
use App\Livewire\Register;
use App\Livewire\Dashboard;
use App\Livewire\Faq;
use App\Livewire\Contact;
use App\Livewire\Wishlist;
use App\Livewire\Shop;

Route::get('/', Home::class)->name('home');
Route::get('product-details', ProductDetail::class)->name('product-details');
Route::get('cart', Cart::class)->name('cart');
Route::get('checkout', Checkout::class)->name('checkout');
Route::get('order-success', OrderSuccess::class)->name('order-success');
Route::get('register', Register::class)->name('register');
Route::get('faq', Faq::class)->name('faq');
Route::get('contact', Contact::class)->name('contact');
Route::get('wishlist', Wishlist::class)->name('wishlist');
Route::get('shop', Shop::class)->name('shop');

// User
Route::prefix('user')->group(function () {
    Route::get('dashboard', Dashboard::class)->name('user.dashboard');
});
