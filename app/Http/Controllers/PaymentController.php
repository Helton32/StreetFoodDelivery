<?php

// app/Http/Controllers/PaymentController.php
namespace App\Http\Controllers;

use Stripe\Stripe;
use Stripe\Webhook;
use App\Models\Order;
use Illuminate\Http\Request;
use Stripe\Checkout\Session;
use App\Models\StripeSession;

class PaymentController extends Controller
{
    public function checkout(Request $request)
{
    Stripe::setApiKey(env('STRIPE_SECRET'));

    // Récupérer les infos client et le panier
    $clientInfo = $request->only(['first_name', 'last_name', 'address', 'phone_number']);
    $cart = session()->get('cart', []);

    // Vérifier si le panier est vide
    if (empty($cart)) {
        return redirect()->route('cart')->with('error', 'Votre panier est vide.');
    }

    // Calcul du total (Stripe attend un montant en centimes)
    $totalAmount = $this->calculateTotalAmount();

    try {
        // Créer la session Stripe avec les informations du client
        $session = Session::create([
            'payment_method_types' => ['card'],
            'customer_creation' => 'always', // Permet d'enregistrer un client Stripe
            'customer_email' => $request->user()->email ?? null, // Si l'utilisateur est connecté
            'billing_address_collection' => 'required', // Obligatoire pour récupérer l'adresse
            'phone_number_collection' => ['enabled' => true], // Permet d'activer le champ téléphone
            'line_items' => [[
                'price_data' => [
                    'currency' => 'eur',
                    'product_data' => ['name' => 'Panier'],
                    'unit_amount' => $totalAmount,
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => route('orders.success') . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('orders.cancel'),
            'metadata' => [
                'first_name' => $clientInfo['first_name'] ?? '',
                'last_name' => $clientInfo['last_name'] ?? '',
                'address' => $clientInfo['address'] ?? '',
                'phone_number' => $clientInfo['phone_number'] ?? '',
                'cart_details' => json_encode($cart), // Ajouter les détails du panier
            ],
        ]);

        // Ne créez pas encore la StripeSession ici, la session sera traitée plus tard dans le webhook ou sur l'URL de succès

        return redirect($session->url);
    } catch (\Exception $e) {
        return redirect()->route('cart')->with('error', 'Erreur Stripe : ' . $e->getMessage());
    }
}

public function handleStripeWebhook(Request $request)
{
    $payload = $request->getContent();
    $sigHeader = $request->header('Stripe-Signature');

    // Vérifier la signature du webhook
    $endpointSecret = env('STRIPE_WEBHOOK_SECRET');
    $event = null;

    try {
        $event = \Stripe\Webhook::constructEvent($payload, $sigHeader, $endpointSecret);
    } catch (\Exception $e) {
        return response()->json(['error' => 'Webhook signature validation failed.'], 400);
    }

    // Vérifiez l'événement reçu
    if ($event->type === 'checkout.session.completed') {
        $session = $event->data->object; // Contient la session Stripe

        // Mettez à jour la StripeSession
        $stripeSession = StripeSession::where('session_id', $session->id)->first();
        if ($stripeSession) {
            $stripeSession->update([
                'payment_status' => 'completed',
            ]);
        }

        // Créer ou mettre à jour la commande
        $order = Order::create([
            'session_id' => $session->id,
            'amount_total' => $session->amount_total / 100,
            'cart_details' => json_encode($session->metadata->cart_details),
            'client_details' => json_encode($session->metadata),
        ]);
    }

    return response()->json(['status' => 'success']);
}

    
    public function retrieveSession(Request $request)
    {
        Stripe::setApiKey(env('STRIPE_SECRET'));
    
        $sessionId = $request->query('session_id');
    
        if (!$sessionId) {
            return response()->json(['error' => 'Session ID manquant'], 400);
        }
    
        try {
            // Récupérer la session Stripe
            $session = Session::retrieve($sessionId);
    
            // Récupérer les détails en base de données
            $stripeSession = \App\Models\StripeSession::where('session_id', $sessionId)->first();
    
            if (!$stripeSession) {
                return response()->json(['error' => 'Session non trouvée'], 404);
            }
    
            return response()->json([
                'session' => $session,
                'cart_details' => json_decode($stripeSession->cart_details, true),
                'client_details' => json_decode($stripeSession->client_details, true),
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Impossible de récupérer la session : ' . $e->getMessage()], 500);
        }
    }
    
    public function success(Request $request)
    {
        // Récupérer le session_id depuis l'URL
        $sessionId = $request->query('session_id');
        
        if (!$sessionId) {
            \Log::error("Session ID manquant.");
            return redirect()->route('cart')->with('error', 'Session ID manquant.');
        }

        $userId = auth()->check() ? auth()->id() : null;

    
        try {
            // Récupérer la session Stripe depuis l'API Stripe
            Stripe::setApiKey(env('STRIPE_SECRET'));
            $session = Session::retrieve($sessionId);
            
            \Log::info("Session récupérée : " . $sessionId);
    
            // Vérifier si le paiement a réussi
            if ($session->payment_status !== 'paid') {
                \Log::error("Le paiement a échoué ou est en attente.");
                return redirect()->route('cart')->with('error', 'Le paiement a échoué.');
            }
    
            \Log::info("Paiement réussi pour la session " . $sessionId);
    
            // Récupérer les détails
            $clientInfo = [
                'first_name' => $session->metadata->first_name,
                'last_name' => $session->metadata->last_name,
                'address' => $session->metadata->address,
                'phone_number' => $session->metadata->phone_number,
            ];
            $cart = json_decode($session->metadata->cart_details, true);
    
            // Sauvegarder la StripeSession
            StripeSession::create([
                'session_id' => $session->id,
                'amount_total' => $session->amount_total / 100,
                'cart_details' => json_encode($cart),
                'client_details' => json_encode($clientInfo),
                'payment_status' => 'completed',
            ]);
    
            // Créer la commande
            $order = Order::create([
                'session_id' => $session->id,
                'amount_total' => $session->amount_total / 100,
                'cart_details' => json_encode($cart),
                'first_name' => $clientInfo['first_name'],
                'last_name' => $clientInfo['last_name'],
                'address' => $clientInfo['address'],
                'phone_number' => $clientInfo['phone_number'],
                'payment_status' => 'completed',

            ]);
    
            \Log::info("Commande créée : " . $order->id);
    
            return view('orders.success', compact('order'));
        } catch (\Exception $e) {
            \Log::error("Erreur lors de la récupération de la session Stripe : " . $e->getMessage());
            return redirect()->route('cart')->with('error', 'Erreur lors de la récupération de la session Stripe : ' . $e->getMessage());
        }
    }
    
    public function cancel(Request $request)
    {
        $sessionId = $request->query('session_id');
    
        if ($sessionId) {
            StripeSession::where('session_id', $sessionId)->delete();
        }
    
        return redirect()->route('cart')->with('error', 'Votre commande a été annulée.');
    }
    
    private function calculateTotalAmount()
    {
        $cart = session()->get('cart', []);
        $total = 0;
    
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
    
        return $total * 100; // Stripe prend les montants en centimes
    }
    
}
