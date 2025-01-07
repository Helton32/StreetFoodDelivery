<?php

// app/Http/Controllers/PaymentController.php
namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Checkout\Session;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        Stripe::setApiKey(env('STRIPE_SECRET'));

        // Calcul du montant total
        $totalAmount = $this->calculateTotalAmount();

        // Créez une session de paiement
        $session = Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [
                [
                    'price_data' => [
                        'currency' => 'eur',
                        'product_data' => [
                            'name' => 'Panier',
                        ],
                        'unit_amount' => $totalAmount, // Montant total du panier
                    ],
                    'quantity' => 1,
                ],
            ],
            'mode' => 'payment',
            'success_url' => route('orders.success'),
            'cancel_url' => route('orders.cancel'),
        ]);

        return view('payment', ['session' => $session]);
    }

    public function checkout(Request $request)
    {
        Stripe::setApiKey(env('STRIPE_SECRET'));

        // Calcul du montant total
        $totalAmount = $this->calculateTotalAmount();

        // Créez une session de paiement
        $session = Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [
                [
                    'price_data' => [
                        'currency' => 'eur',
                        'product_data' => [
                            'name' => 'Panier',
                        ],
                        'unit_amount' => $totalAmount, // Montant total du panier
                    ],
                    'quantity' => 1,
                ],
            ],
            'mode' => 'payment',
            'success_url' => route('orders.success'),
            'cancel_url' => route('orders.cancel'),
        ]);

        // Passez la session à la vue
        return view('payment', ['session' => $session]);
    }

    public function success(Request $request)
    {
        // Récupérer les informations du client
        $clientInfo = $request->session()->get('client_info');

        // Enregistrer la commande
        $order = Order::create([
            'first_name' => $clientInfo['first_name'],
            'last_name' => $clientInfo['last_name'],
            'address' => $clientInfo['address'],
            'phone_number' => $clientInfo['phone_number'],
            'total_amount' => $this->calculateTotalAmount(),
            'status' => 'completed',
        ]);

        // Réinitialiser le panier après la commande
        $request->session()->forget('cart');

        // Rediriger vers une page de confirmation de commande
        return view('order.confirmation', compact('order'));
    }

    public function handlePayment(Request $request)
{
    // Logique Stripe ici pour valider le paiement

    if ($paymentSuccess) {
        // Récupérer les données du panier
        $cart = session()->get('cart');
        $total = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);

        // Enregistrer la commande
        $order = Order::create([
            'user_id' => auth()->id(),
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'address' => $request->address,
            'phone_number' => $request->phone_number,
            'total_price' => $total,
        ]);

        // Enregistrer les articles de la commande
        foreach ($cart as $itemId => $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'dish_id' => $itemId,
                'quantity' => $item['quantity'],
                'price' => $item['price'],
            ]);
        }

        // Vider le panier
        session()->forget('cart');

        return redirect()->route('orders.history')->with('success', 'Commande enregistrée avec succès !');
    }

    return back()->with('error', 'Le paiement a échoué. Veuillez réessayer.');
}

    public function cancel()
    {
        // Annulation de la commande
        return redirect()->route('cart.index')->with('error', 'Votre commande a été annulée.');
    }

    /**
     * Calcul du montant total du panier à partir de la session.
     */
    private function calculateTotalAmount()
    {
        $cart = session()->get('cart', []);
        $total = 0;

        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return $total * 100; // Stripe attend le montant en centimes
    }
}
