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
        // Validation des données du client
        $validatedData = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
        ]);
        
        Stripe::setApiKey(env('STRIPE_SECRET'));

        // Récupérer les infos client et le panier
        $clientInfo = $validatedData;
        $cart = session()->get('cart', []);

        // Vérifier si le panier est vide
        if (empty($cart)) {
            return redirect()->route('cart')->with('error', 'Votre panier est vide.');
        }

        // Calcul du total (Stripe attend un montant en centimes)
        $totalAmount = $this->calculateTotalAmount();
        // Ajouter les frais de livraison (2.99€)
        $shippingCost = 299; // 2.99€ en centimes
        $totalWithShipping = $totalAmount + $shippingCost;

        // Créer des line_items pour chaque produit dans le panier
        $lineItems = [];
        foreach ($cart as $id => $item) {
            $lineItems[] = [
                'price_data' => [
                    'currency' => 'eur',
                    'product_data' => [
                        'name' => $item['name'],
                        'images' => [$item['image']]
                    ],
                    'unit_amount' => $item['price'] * 100, // Conversion en centimes
                ],
                'quantity' => $item['quantity'],
            ];
        }
        
        // Ajouter les frais de livraison comme un élément distinct
        $lineItems[] = [
            'price_data' => [
                'currency' => 'eur',
                'product_data' => [
                    'name' => 'Frais de livraison',
                ],
                'unit_amount' => $shippingCost,
            ],
            'quantity' => 1,
        ];

        try {
            $userId = auth()->check() ? auth()->id() : null;
            $userEmail = auth()->check() ? auth()->user()->email : null;
            
            // Créer une commande en attente
            $pendingOrder = Order::create([
                'user_id' => $userId,
                'first_name' => $clientInfo['first_name'],
                'last_name' => $clientInfo['last_name'],
                'address' => $clientInfo['address'],
                'phone_number' => $clientInfo['phone_number'],
                'customer_email' => $userEmail,
                'amount_total' => $totalWithShipping / 100, // Conversion en euros
                'payment_status' => 'pending',
                'status' => 'pending',
                'cart_details' => json_encode($cart),
                'client_details' => json_encode($clientInfo),
                'notified' => false,
            ]);
            
            // Créer la session Stripe avec les informations du client
            $session = Session::create([
                'payment_method_types' => ['card'],
                'customer_creation' => 'always',
                'customer_email' => $userEmail,
                'line_items' => $lineItems,
                'mode' => 'payment',
                'success_url' => route('orders.success') . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('orders.cancel') . '?session_id={CHECKOUT_SESSION_ID}',
                'metadata' => [
                    'order_id' => $pendingOrder->id,
                    'first_name' => $clientInfo['first_name'],
                    'last_name' => $clientInfo['last_name'],
                    'address' => $clientInfo['address'],
                    'phone_number' => $clientInfo['phone_number'],
                    'cart_details' => json_encode($cart),
                    'user_id' => $userId,
                    'customer_email' => $userEmail,
                ],
            ]);
            
            // Mettre à jour la commande avec l'ID de session
            $pendingOrder->update(['session_id' => $session->id]);
            
            // Sauvegarder la session Stripe
            StripeSession::create([
                'session_id' => $session->id,
                'amount_total' => $totalWithShipping / 100,
                'cart_details' => json_encode($cart),
                'client_details' => json_encode($clientInfo),
                'payment_status' => 'pending',
            ]);

            return redirect($session->url);
        } catch (\Exception $e) {
            return redirect()->route('cart')->with('error', 'Erreur lors de la création du paiement: ' . $e->getMessage());
        }
    }

public function handleWebhook(Request $request)
{
    $payload = $request->getContent();
    $sigHeader = $request->header('Stripe-Signature');

    // Vérifier la signature du webhook si un secret est configuré
    $endpointSecret = env('STRIPE_WEBHOOK_SECRET');
    $event = null;

    try {
        if ($endpointSecret) {
            $event = \Stripe\Webhook::constructEvent($payload, $sigHeader, $endpointSecret);
        } else {
            $event = json_decode($payload, true);
        }
    } catch (\Exception $e) {
        \Log::error('Webhook error: ' . $e->getMessage());
        return response()->json(['error' => 'Webhook error: ' . $e->getMessage()], 400);
    }

    // Traiter l'événement
    try {
        if ($event->type === 'checkout.session.completed') {
            $session = $event->data->object; // Contient la session Stripe
            
            \Log::info('Webhook: checkout.session.completed - Session ID: ' . $session->id);
            
            // Vérifier que le paiement est réussi
            if ($session->payment_status === 'paid') {
                // Récupérer l'ID de la commande à partir des métadonnées
                $orderId = $session->metadata->order_id ?? null;
                
                // Mettre à jour la StripeSession
                StripeSession::updateOrCreate(
                    ['session_id' => $session->id],
                    [
                        'payment_status' => 'completed',
                        'amount_total' => $session->amount_total / 100,
                    ]
                );
                
                // Mettre à jour la commande
                if ($orderId) {
                    $order = Order::find($orderId);
                    if ($order) {
                        $order->update([
                            'payment_status' => 'paid',
                            'status' => 'processing', // La commande est en cours de préparation
                        ]);
                        
                        \Log::info('Commande mise à jour via webhook: ' . $order->id);
                    } else {
                        \Log::warning('Commande non trouvée: ' . $orderId);
                        
                        // Récupérer les détails du client et du panier depuis les métadonnées
                        $clientInfo = [
                            'first_name' => $session->metadata->first_name ?? '',
                            'last_name' => $session->metadata->last_name ?? '',
                            'address' => $session->metadata->address ?? '',
                            'phone_number' => $session->metadata->phone_number ?? '',
                        ];
                        
                        $cart = json_decode($session->metadata->cart_details ?? '[]', true);
                        $userId = $session->metadata->user_id ?? null;
                        
                        // Créer une nouvelle commande
                        $order = Order::create([
                            'session_id' => $session->id,
                            'user_id' => $userId,
                            'amount_total' => $session->amount_total / 100,
                            'cart_details' => json_encode($cart),
                            'first_name' => $clientInfo['first_name'],
                            'last_name' => $clientInfo['last_name'],
                            'address' => $clientInfo['address'],
                            'phone_number' => $clientInfo['phone_number'],
                            'customer_email' => $session->metadata->customer_email ?? null,
                            'payment_status' => 'paid',
                            'status' => 'processing',
                            'client_details' => json_encode($clientInfo),
                        ]);
                        
                        \Log::info('Nouvelle commande créée via webhook: ' . $order->id);
                    }
                }
            }
        }
        
        return response()->json(['status' => 'success']);
    } catch (\Exception $e) {
        \Log::error('Erreur lors du traitement du webhook: ' . $e->getMessage());
        return response()->json(['error' => 'Erreur lors du traitement du webhook: ' . $e->getMessage()], 500);
    }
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
    
            // Récupérer les détails du client depuis les métadonnées de la session
            $clientInfo = [
                'first_name' => $session->metadata->first_name ?? '',
                'last_name' => $session->metadata->last_name ?? '',
                'address' => $session->metadata->address ?? '',
                'phone_number' => $session->metadata->phone_number ?? '',
            ];
            
            // Récupérer les détails du panier depuis les métadonnées
            $cart = json_decode($session->metadata->cart_details ?? '[]', true);
    
            // Sauvegarder la StripeSession
            StripeSession::updateOrCreate(
                ['session_id' => $session->id],
                [
                    'amount_total' => $session->amount_total / 100,
                    'cart_details' => json_encode($cart),
                    'client_details' => json_encode($clientInfo),
                    'payment_status' => 'completed',
                ]
            );
    
            // Vérifier si la commande existe déjà
            $existingOrder = Order::where('session_id', $session->id)->first();
            
            if ($existingOrder) {
                // Mettre à jour la commande existante
                $existingOrder->update([
                    'payment_status' => 'paid',
                    'status' => 'processing', // La commande est en cours de préparation
                    'first_name' => $clientInfo['first_name'],
                    'last_name' => $clientInfo['last_name'],
                    'address' => $clientInfo['address'],
                    'phone_number' => $clientInfo['phone_number'],
                    'user_id' => $userId,
                    'client_details' => json_encode($clientInfo),
                ]);
                
                $order = $existingOrder;
            } else {
                // Créer une nouvelle commande
                $order = Order::create([
                    'session_id' => $session->id,
                    'amount_total' => $session->amount_total / 100,
                    'cart_details' => json_encode($cart),
                    'first_name' => $clientInfo['first_name'],
                    'last_name' => $clientInfo['last_name'],
                    'address' => $clientInfo['address'],
                    'phone_number' => $clientInfo['phone_number'],
                    'payment_status' => 'paid', // Marquer la commande comme payée
                    'status' => 'processing', // La commande est en cours de préparation
                    'user_id' => $userId,
                    'client_details' => json_encode($clientInfo),
                ]);
            }
    
            \Log::info("Commande enregistrée : " . $order->id);
            
            // Vider le panier de l'utilisateur
            session()->forget('cart');
    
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
            // Mettre à jour le statut de la commande
            $order = Order::where('session_id', $sessionId)->first();
            if ($order) {
                $order->update([
                    'payment_status' => 'cancelled',
                    'status' => 'cancelled'
                ]);
            }
            
            // Mettre à jour la session Stripe
            $stripeSession = StripeSession::where('session_id', $sessionId)->first();
            if ($stripeSession) {
                $stripeSession->update([
                    'payment_status' => 'cancelled'
                ]);
            }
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
