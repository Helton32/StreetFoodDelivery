<?php

namespace App\Http\Controllers;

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
            'success_url' => route('payment.success'),
            'cancel_url' => route('payment.cancel'),
        ]);

        // Passez la session à la vue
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

    /**
     * Calcul du montant total du panier à partir de la session.
     */
    private function calculateTotalAmount()
    {
        $cart = session()->get('cart', []); // Récupère le panier de la session
        $total = 0;

        // Calculer la somme totale des prix des articles
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return $total * 100; // Stripe attend le montant en centimes
    }
    /**
 * Gérer l'annulation de la commande.
 */
public function cancel()
{
    // Vous pouvez afficher un message ou effectuer des actions spécifiques
    return redirect()->route('cart.index')->with('error', 'Votre commande a été annulée.');
}

}
