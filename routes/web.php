<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Home;
use App\Livewire\ProductDetail;
use App\Livewire\Cart;

Route::get('/', Home::class)->name('home');
Route::get('product-details', ProductDetail::class)->name('product-details');
Route::get('cart', Cart::class)->name('cart');
