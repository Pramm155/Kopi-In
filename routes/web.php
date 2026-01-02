<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;

// Home Route
Route::get('/', [HomeController::class, 'index'])->name('home');

// Menu Routes
Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
Route::get('/menu/{slug}', [MenuController::class, 'show'])->name('menu.show');

// Cart Routes
Route::prefix('cart')->name('cart.')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('index');
    Route::post('/add/{id}', [CartController::class, 'add'])->name('add'); // ✅ POST dengan {id}
    Route::post('/remove/{id}', [CartController::class, 'remove'])->name('remove'); // ✅ Method remove()
    Route::post('/update/{id}', [CartController::class, 'update'])->name('update');
    Route::post('/clear', [CartController::class, 'clear'])->name('clear');
    Route::get('/count', [CartController::class, 'count'])->name('count');
});

// Order Routes
Route::prefix('order')->name('order.')->group(function () {
    Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');
    Route::post('/store', [OrderController::class, 'store'])->name('store');
    Route::get('/success/{orderCode}', [OrderController::class, 'success'])->name('success');
    Route::get('/{orderCode}', [OrderController::class, 'show'])->name('show');
});

// Untuk debugging
Route::get('/debug/cart', function() {
    $cart = session('cart', []);
    dd([
        'cart' => $cart,
        'count' => count($cart),
        'session_id' => session()->getId()
    ]);
});

Route::get('/debug/clear-cart', function() {
    session()->forget('cart');
    return 'Cart cleared';
});