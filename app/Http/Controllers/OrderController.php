<?php

namespace App\Http\Controllers;

use Stripe\Stripe;
use Stripe\Checkout\Session;
use App\Models\Dish;
use App\Models\Order;
use App\Models\StripeSession;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // Méthode pour afficher le panier
    public function cart() {
        $cart = session()->get('cart', []);
        return view('orders.cart', compact('cart'));
    }

    // Méthode pour ajouter un plat au panier
    public function addToCart(Request $request, Dish $dish) {
        $cart = session()->get('cart', []);
    
        // Vérifier si le plat existe déjà dans le panier
        if (isset($cart[$dish->id])) {
            // Incrémenter la quantité existante
            $cart[$dish->id]['quantity'] += $request->quantity;
        } else {
            // Ajouter le plat au panier s'il n'existe pas encore
            $cart[$dish->id] = [
                'name' => $dish->name,
                'quantity' => $request->quantity,
                'price' => $dish->price,
                'image' => $dish->image,
            ];
        }
    
        // Mettre à jour la session
        session()->put('cart', $cart);
    
        return redirect()->back()->with('success', 'Plat ajouté au panier.');
    }

    // Méthode pour mettre à jour la quantité d'un plat dans le panier
    public function updateQuantity(Request $request)
    {
        $request->validate([
            'id' => 'required|numeric',
            'quantity' => 'required|numeric|min:1|max:10',
        ]);

        $cart = session()->get('cart', []);
        $id = $request->id;
        
        if (isset($cart[$id])) {
            $cart[$id]['quantity'] = $request->quantity;
            session()->put('cart', $cart);
            
            return response()->json([
                'success' => true,
                'itemTotal' => number_format($cart[$id]['price'] * $cart[$id]['quantity'], 2),
                'cartTotal' => number_format($this->calculateTotalAmount() / 100, 2),
            ]);
        }
        
        return response()->json([
            'success' => false,
            'message' => 'Article non trouvé dans le panier'
        ], 404);
    }

    // Méthode pour supprimer un plat du panier
    public function removeFromCart($id)
    {
        $cart = session()->get('cart', []);
    
        // Vérifie si l'élément existe dans le panier
        if (isset($cart[$id])) {
            unset($cart[$id]); // Supprime l'élément
            session()->put('cart', $cart); // Met à jour la session
        }
    
        return redirect()->back()->with('success', 'L\'article a été retiré du panier.');
    }
    
    // Méthode pour vider le panier
    public function clearCart()
    {
        session()->forget('cart');
        return redirect()->back()->with('success', 'Le panier a été vidé.');
    }

    // Méthode pour procéder au checkout
    public function checkout(Request $request)
    {
        // Valider les données du formulaire
        $validatedData = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
        ]);
        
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
            // Création des line_items pour Stripe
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
            
            // Ajout des frais de livraison
            $lineItems[] = [
                'price_data' => [
                    'currency' => 'eur',
                    'product_data' => [
                        'name' => 'Frais de livraison',
                    ],
                    'unit_amount' => 299, // 2.99€ en centimes
                ],
                'quantity' => 1,
            ];
            
            // Créer la session Stripe
            $session = Session::create([
                'payment_method_types' => ['card'],
                'line_items' => $lineItems,
                'mode' => 'payment',
                'success_url' => route('orders.success') . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('orders.cancel'),
                'metadata' => [
                    'first_name' => $clientInfo['first_name'],
                    'last_name' => $clientInfo['last_name'],
                    'address' => $clientInfo['address'],
                    'phone_number' => $clientInfo['phone_number'],
                ],
            ]);

            // Sauvegarder la commande
            Order::create([
                'session_id' => $session->id,
                'amount_total' => ($totalAmount + 299) / 100, // Total + frais de livraison, converti en euros
                'cart_details' => json_encode($cart),
                'client_details' => json_encode($clientInfo),
                'payment_status' => 'pending',
            ]);
            
            // Sauvegarder la session Stripe
            StripeSession::create([
                'session_id' => $session->id,
                'amount_total' => ($totalAmount + 299) / 100,
                'cart_details' => json_encode($cart),
                'client_details' => json_encode($clientInfo),
            ]);
    
            // Rediriger l'utilisateur vers la page de paiement de Stripe
            return redirect($session->url);
        } catch (\Exception $e) {
            return redirect()->route('cart')->with('error', 'Erreur lors de la création du paiement: ' . $e->getMessage());
        }
    }

    // Méthode pour gérer la réussite du paiement
    public function success(Request $request)
    {
        // Récupérer le session_id depuis l'URL
        $sessionId = $request->query('session_id');
        
        // Vérifier si session_id est bien présent dans l'URL
        if (!$sessionId) {
            return redirect()->route('cart')->with('error', 'Session ID manquant.');
        }
        
        // Récupérer la session Stripe dans la base de données
        $stripeSession = StripeSession::where('session_id', $sessionId)->first();
        
        // Vérifier si la session Stripe est trouvée
        if (!$stripeSession) {
            return redirect()->route('cart')->with('error', 'Session Stripe introuvable.');
        }
        
        // Récupérer ou créer la commande associée à cette session
        $order = Order::where('session_id', $sessionId)->first();
    
        if (!$order) {
            // Si la commande n'existe pas, la créer
            $order = Order::create([
                'session_id' => $stripeSession->session_id,
                'amount_total' => $stripeSession->amount_total,
                'cart_details' => $stripeSession->cart_details,
                'client_details' => $stripeSession->client_details,
                'payment_status' => 'paid'
            ]);
        } else {
            // Mettre à jour le statut de paiement
            $order->payment_status = 'paid';
            $order->save();
        }
        
        // Vider le panier
        session()->forget('cart');
        
        // Afficher les détails de la commande
        return view('orders.success', compact('order'));
    }
    
    // Méthode pour gérer l'annulation du paiement
    public function cancel()
    {
        return view('orders.cancel');
    }

    // Calcul du total montant du panier
    private function calculateTotalAmount()
    {
        $cart = session()->get('cart', []);
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        return $total * 100; // Conversion en centimes pour Stripe
    }

    // Afficher l'historique des commandes
    public function history()
    {
        $orders = Order::where('payment_status', 'paid')
                       ->orderBy('created_at', 'desc')
                       ->get();
        return view('orders.history', compact('orders'));
    }

    // Afficher toutes les commandes (admin)
    public function orders()
    {
        // Vérifier si l'utilisateur est admin
        if (!auth()->user() || !auth()->user()->is_admin) {
            return redirect()->route('home')->with('error', 'Accès non autorisé. Vous devez être administrateur.');
        }
        
        $orders = Order::latest()->get();
        return view('orders.orders', compact('orders'));
    }

    // Afficher les détails d'une commande
    public function ordershow($id)
    {
        $order = Order::findOrFail($id);
        
        // Si l'utilisateur n'est pas admin, vérifier que la commande lui appartient
        if (!auth()->user()->is_admin) {
            $clientDetails = json_decode($order->client_details, true);
            if (!$clientDetails || $clientDetails['email'] !== auth()->user()->email) {
                return redirect()->route('orders.history')->with('error', 'Vous n\'êtes pas autorisé à voir cette commande.');
            }
        }
        
        return view('orders.show', compact('order'));
    }
    
    // Méthode pour vérifier les nouvelles commandes
    public function refreshOrders()
    {
        // Vérifier si l'utilisateur est admin
        if (!auth()->user() || !auth()->user()->is_admin) {
            return response()->json(['error' => 'Accès non autorisé'], 403);
        }
        
        // Récupérer les nouvelles commandes
        $newOrders = Order::where('created_at', '>', now()->subMinutes(5))
                         ->where('notified', false)
                         ->count();

        return response()->json([
            'newOrders' => $newOrders > 0,
            'count' => $newOrders
        ]);
    }
    
    // Méthode pour marquer les commandes comme vues
    public function markOrdersAsViewed()
    {
        // Vérifier si l'utilisateur est admin
        if (!auth()->user() || !auth()->user()->is_admin) {
            return response()->json(['error' => 'Accès non autorisé'], 403);
        }
        
        // Marquer toutes les commandes comme vues
        Order::where('notified', false)->update(['notified' => true]);
        
        return response()->json(['success' => true]);
    }
    
    // Méthode pour mettre à jour le statut d'une commande
    public function updateStatus(Request $request, $id)
    {
        // Vérifier si l'utilisateur est admin
        if (!auth()->user() || !auth()->user()->is_admin) {
            return redirect()->route('home')->with('error', 'Accès non autorisé. Vous devez être administrateur.');
        }
        
        // Validation des données
        $validatedData = $request->validate([
            'status' => 'required|string|in:pending,processing,delivered',
            'payment_status' => 'required|string|in:pending,paid',
        ]);
        
        // Récupérer la commande
        $order = Order::findOrFail($id);
        
        // Mettre à jour les statuts
        $order->status = $validatedData['status'];
        $order->payment_status = $validatedData['payment_status'];
        $order->save();
        
        return redirect()->back()->with('success', 'Statut de la commande mis à jour avec succès.');
    }
}
