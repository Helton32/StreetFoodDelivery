<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Checkout\Session;

class PaymentController extends Controller
{
    // Affiche la page de paiement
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
                            'name' => 'Panier', // Nom du produit (panier)
                        ],
                        'unit_amount' => $totalAmount, // Montant total du panier (en centimes)
                    ],
                    'quantity' => 1,
                ],
            ],
            'mode' => 'payment',
            'success_url' => route('payment.success'), // URL de succès après paiement
            'cancel_url' => route('payment.cancel'),   // URL d'annulation si l'utilisateur quitte
        ]);

        // Passez la session à la vue
        return view('payment', ['session' => $session]);
    }

    // Méthode de traitement du paiement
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
                            'name' => 'Panier', // Nom du produit (panier)
                        ],
                        'unit_amount' => $totalAmount, // Montant total du panier (en centimes)
                    ],
                    'quantity' => 1,
                ],
            ],
            'mode' => 'payment',
            'success_url' => route('orders.success'), // URL de succès après paiement
            'cancel_url' => route('orders.cancel'),   // URL d'annulation si l'utilisateur quitte
        ]);

        // Passez la session à la vue
        return view('payment', ['session' => $session]);
    }

    /**
     * Calcul du montant total du panier à partir de la session.
     */
    private function calculateTotalAmount()
    {
        // Récupère le panier de la session
        $cart = session()->get('cart', []);
        $total = 0;

        // Calculer la somme totale des prix des articles dans le panier
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity']; // Multiplier le prix par la quantité
        }

        return $total * 100; // Stripe attend le montant en centimes (multipliez par 100)
    }

    /**
     * Gérer l'annulation de la commande.
     */
    public function cancel()
    {
        // Retourne l'utilisateur à la page du panier avec un message d'erreur
        return redirect()->route('cart.index')->with('error', 'Votre commande a été annulée.');
    }

    /**
     * Gérer le succès de la commande après paiement.
     */
    public function success()
    {
        // Vous pouvez ajouter un message de succès ou effectuer des actions spécifiques
        return redirect()->route('orders.index')->with('success', 'Votre paiement a été effectué avec succès.');
    }
}
