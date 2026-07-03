<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Marketplace\MercadoLivreController;

Route::view('/', 'dashboard.index')->name('dashboard');

Route::view('/dashboard', 'dashboard.index');

Route::view('/products', 'products.index')->name('products');

Route::view('/listings', 'listings.index')->name('listings');

Route::view('/orders', 'orders.index')->name('orders');

Route::view('/stock', 'stock.index')->name('stock');

Route::view('/financial', 'financial.index')->name('financial');