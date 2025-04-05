<?php

use App\Models\Order;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DishController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WebhookController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;



Route::get('/login', function () {
    return auth()->check() ? redirect('/home') : redirect('/login');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');


Route::get('/dashboard', function () {
    // Récupérer les commandes de l'utilisateur authentifié
    $orders = Order::where('user_id', auth()->id())->get();

    // Passer les commandes à la vue
    return view('dashboard', compact('orders'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Routes publiques
Route::get('/', [DishController::class, 'index'])->name('acceuil');
Route::get('/home', [DishController::class, 'index'])->name('home');

// Routes du panier
Route::get('/cart', [OrderController::class, 'cart'])->name('cart');
Route::post('/cart/{dish}', [OrderController::class, 'addToCart'])->name('cart.add');
Route::post('/cart/remove/{id}', [OrderController::class, 'removeFromCart'])->name('orders.removeFromCart');
Route::post('/cart/clear', [OrderController::class, 'clearCart'])->name('orders.clearCart');
Route::post('/cart/update-quantity', [OrderController::class, 'updateQuantity'])->name('cart.updateQuantity');

// Routes des commandes
Route::get('/orders/history', [OrderController::class, 'history'])->name('orders.history');
Route::middleware('auth')->group(function () {
    Route::get('/orders/{id}', [OrderController::class, 'ordershow'])->name('orders.show');
});

// Routes pour l'administration (avec vérification directe dans le contrôleur)
Route::middleware(['auth'])->prefix('admin_dashboard')->group(function () {
    Route::get('/orders', [OrderController::class, 'orders'])->name('orders.orders');
    Route::post('/orders/update-status/{id}', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
    Route::get('/orders/refresh', [OrderController::class, 'refreshOrders']);
    Route::post('/orders/mark-viewed', [OrderController::class, 'markOrdersAsViewed']);
    
    // Route de test
    Route::get('/test', function() {
        if (!auth()->user()->is_admin) {
            return redirect()->route('home')->with('error', 'Accès non autorisé. Vous devez être administrateur.');
        }
        return "Vous êtes bien administrateur !";
    });
});

// Routes de paiement
Route::get('/success', [PaymentController::class, 'success'])->name('orders.success');
Route::get('/orders/cancel', [PaymentController::class, 'cancel'])->name('orders.cancel');
Route::post('/payment/checkout', [PaymentController::class, 'checkout'])->name('payment.checkout');
Route::get('/stripe/session', [PaymentController::class, 'retrieveSession']);
Route::post('/webhook/stripe', [PaymentController::class, 'handleWebhook']);

// Routes d'authentification
require __DIR__.'/auth.php';
