<?php

use App\Http\Controllers\AppointmentServiceController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RendezVousController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\WebhookController;
use App\Models\Order;
use Illuminate\Support\Facades\Route;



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
Route::get('/', [ServiceController::class, 'index'])->name('home');
Route::get('/home', [ServiceController::class, 'index'])->name('home');
Route::get('/rendezvousenligne', [AppointmentServiceController::class, 'index'])->name('rdv');
Route::get('/contact', [ServiceController::class, 'contact'])->name('contact');
Route::get('/blanchimentsdentaire', [ServiceController::class, 'blanchimentsDentaire'])->name('blanchimentsdentaire');

Route::get('/services', [ServiceController::class, 'services'])->name('services');
Route::get('/formations', [ServiceController::class, 'formations'])->name('formations');
Route::get('/services/{id}', [ServiceController::class, 'show'])->name('services.show');
Route::get('/formations/{slug}', [ServiceController::class, 'formationDetail'])->name('formations.detail');

// Routes pour la boutique
Route::get('/boutique', [ShopController::class, 'index'])->name('shop.index');
Route::get('/boutique/{id}', [ShopController::class, 'show'])->name('shop.show');
Route::post('/boutique/addToCart/{id}', [ShopController::class, 'addToCart'])->name('shop.addToCart');
Route::get('/panier', [ShopController::class, 'cart'])->name('cart');

// Routes pour les rendez-vous
Route::get('/rendez-vous/select-date-time/{serviceId}', [RendezVousController::class, 'selectDateTime'])->name('rendez-vous.select-date-time');
Route::get('/rendez-vous/available-time-slots', [RendezVousController::class, 'getAvailableTimeSlots'])->name('rendez-vous.available-time-slots');
Route::get('/rendez-vous/confirm', [RendezVousController::class, 'confirm'])->name('rendez-vous.confirm');
Route::post('/rendez-vous/store', [RendezVousController::class, 'store'])->name('rendez-vous.store');
Route::get('/rendez-vous/success', [RendezVousController::class, 'success'])->name('rendez-vous.success');
// Routes pour la prise de rendez-vous
Route::get('/rendez-vous', function() {
    return redirect()->route('rdv');
})->name('rendez-vous');
Route::get('/rendez-vous/service/{serviceId}', [RendezVousController::class, 'selectDateTime'])->name('rendez-vous.select-date-time');
Route::get('/rendez-vous/time-slots', [RendezVousController::class, 'getAvailableTimeSlots'])->name('rendez-vous.get-time-slots');
Route::get('/rendez-vous/confirm', [RendezVousController::class, 'confirm'])->name('rendez-vous.confirm');
Route::post('/rendez-vous/store', [RendezVousController::class, 'store'])->name('rendez-vous.store');
Route::get('/rendez-vous/success', [RendezVousController::class, 'success'])->name('rendez-vous.success');

// Routes du panier
Route::get('/cart', [OrderController::class, 'cart'])->name('cart');
Route::post('/cart/{service}', [OrderController::class, 'addToCart'])->name('cart.add');
Route::post('/cart/remove/{id}', [OrderController::class, 'removeFromCart'])->name('orders.removeFromCart');
Route::post('/cart/clear', [OrderController::class, 'clearCart'])->name('orders.clearCart');
Route::get('/cart/clear', [OrderController::class, 'clearCart'])->name('cart.clear');
Route::post('/cart/update-quantity', [OrderController::class, 'updateQuantity'])->name('cart.updateQuantity');
Route::get('/cart/items', [OrderController::class, 'getCartItems'])->name('cart.items');

// Routes des commandes
Route::middleware('auth')->group(function () {
    Route::get('/orders/history', [OrderController::class, 'history'])->name('orders.history');
    Route::get('/orders/{id}', [OrderController::class, 'ordershow'])->name('orders.show');
});

// Routes pour l'administration (avec vérification directe dans le contrôleur)
Route::middleware(['auth'])->prefix('admin_dashboard')->group(function () {
    // Routes des commandes
    Route::get('/orders', [OrderController::class, 'orders'])->name('orders.orders');
    Route::post('/orders/update-status/{id}', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
    Route::post('/orders/update-multiple', [OrderController::class, 'updateMultipleOrders'])->name('orders.updateMultiple');
    Route::get('/orders/export-csv', [OrderController::class, 'exportCsv'])->name('orders.exportCsv');
    Route::get('/orders/stats', [OrderController::class, 'getStats'])->name('orders.stats');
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


Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');


// Routes d'authentification
require __DIR__.'/auth.php';