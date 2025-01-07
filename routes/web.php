<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DishController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;



Route::get('/', function () {
    return auth()->check() ? redirect('/home') : redirect('/login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::get('/home', [DishController::class, 'index'])->name('home');

Route::get('/cart', [OrderController::class, 'cart'])->name('cart');
Route::post('/cart/{dish}', [OrderController::class, 'addToCart'])->name('cart.add');
Route::post('/cart/remove/{id}', [OrderController::class, 'removeFromCart'])->name('orders.removeFromCart');
Route::post('/cart/clear', [OrderController::class, 'clearCart'])->name('orders.clearCart');
Route::get('/orders/history', [OrderController::class, 'history'])->name('orders.history');




Route::post('/checkout', [OrderController::class, 'checkout'])->name('checkout');
Route::get('/success', [OrderController::class, 'success'])->name('orders.success');
Route::get('/orders/cancel', [PaymentController::class, 'cancel'])->name('orders.cancel');


Route::get('/payment', [PaymentController::class, 'index'])->name('payment.index');
Route::post('/payment/checkout', [PaymentController::class, 'checkout'])->name('payment.checkout');



require __DIR__.'/auth.php';


