<?php

namespace App\Http\Controllers;

use Stripe\Stripe;
use Stripe\Checkout\Session;
use App\Models\Service;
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

    // Méthode pour ajouter un service au panier
    public function addToCart(Request $request, Service $service) {
        $cart = session()->get('cart', []);
    
        // Définir la quantité par défaut à 1 si elle n'est pas spécifiée
        $quantity = $request->has('quantity') ? intval($request->quantity) : 1;
    
        // Vérifier si le service existe déjà dans le panier
        if (isset($cart[$service->id])) {
            // Incrémenter la quantité existante
            $cart[$service->id]['quantity'] += $quantity;
        } else {
            // Ajouter le service au panier s'il n'existe pas encore
            $cart[$service->id] = [
                'name' => $service->name,
                'quantity' => $quantity,
                'price' => $service->price,
                'image' => $service->image,
                'is_formation' => $service->is_formation,
                'duration' => $service->duration,
            ];
        }
    
        // Mettre à jour la session
        session()->put('cart', $cart);
        
        // Si c'est une requête AJAX, renvoyer une réponse JSON
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true, 
                'message' => 'Service ajouté au panier',
                'cartCount' => count($cart)
            ]);
        }
    
        // Sinon, rediriger avec un message flash
        return redirect()->back()->with('success', 'Service ajouté au panier.');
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
    public function removeFromCart(Request $request, $id)
    {
        $cart = session()->get('cart', []);
    
        // Vérifie si l'élément existe dans le panier
        if (isset($cart[$id])) {
            unset($cart[$id]); // Supprime l'élément
            session()->put('cart', $cart); // Met à jour la session
        }
        
        // Si c'est une requête AJAX, renvoyer une réponse JSON
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Article retiré du panier',
                'cartCount' => count($cart)
            ]);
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
            
            // Frais de dossier pour les formations
            $hasFraisDossier = false;
            foreach ($cart as $item) {
                if (isset($item['is_formation']) && $item['is_formation']) {
                    $hasFraisDossier = true;
                    break;
                }
            }

            if ($hasFraisDossier) {
                $lineItems[] = [
                    'price_data' => [
                        'currency' => 'eur',
                        'product_data' => [
                            'name' => 'Frais de dossier',
                        ],
                        'unit_amount' => 2500, // 25€ en centimes
                    ],
                    'quantity' => 1,
                ];
            }
            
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
                'amount_total' => $totalAmount / 100 + ($hasFraisDossier ? 25 : 0), // Total + frais de dossier si applicable
                'cart_details' => json_encode($cart),
                'client_details' => json_encode($clientInfo),
                'payment_status' => 'pending',
            ]);
            
            // Sauvegarder la session Stripe
            StripeSession::create([
                'session_id' => $session->id,
                'amount_total' => $totalAmount / 100 + ($hasFraisDossier ? 25 : 0),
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

    // Afficher l'historique des commandes de l'utilisateur connecté
    public function history()
    {
        // Vérifier si l'utilisateur est connecté
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Vous devez être connecté pour voir votre historique de commandes.');
        }
        
        // Récupérer l'utilisateur connecté
        $user = auth()->user();
        
        // Récupérer les commandes de l'utilisateur
        $orders = Order::where(function($query) use ($user) {
                // Commandes liées directement à l'utilisateur par user_id
                $query->where('user_id', $user->id)
                // Ou commandes liées à l'email de l'utilisateur
                ->orWhere('customer_email', $user->email);
            })
            ->where('payment_status', 'paid')
            ->orderBy('created_at', 'desc')
            ->get();
                       
        return view('orders.history', compact('orders'));
    }

    // Méthode pour récupérer les éléments du panier (pour AJAX)
    public function getCartItems()
    {
        $cart = session()->get('cart', []);
        $total = 0;
        
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        
        return response()->json([
            'success' => true,
            'items' => $cart,
            'count' => count($cart),
            'total' => number_format($total, 2),
            'totalWithDelivery' => number_format($total + 2.99, 2)
        ]);
    }
    
    // Afficher toutes les commandes (admin) - Version améliorée
    public function orders()
    {
        // Vérifier si l'utilisateur est admin
        if (!auth()->user() || !auth()->user()->is_admin) {
            return redirect()->route('home')->with('error', 'Accès non autorisé. Vous devez être administrateur.');
        }
        
        // Récupérer toutes les commandes avec tri par date décroissante
        $orders = Order::latest()->get();
        
        // Calculer les statistiques
        $stats = [
            'totalOrders' => $orders->count(),
            'paidOrders' => $orders->where('payment_status', 'paid')->count(),
            'pendingOrders' => $orders->where('payment_status', 'pending')->count(),
            'totalRevenue' => $orders->where('payment_status', 'paid')->sum('amount_total'),
            'newOrders' => $orders->where('notified', false)->count(),
            'processingOrders' => $orders->where('status', 'processing')->count(),
            'deliveredOrders' => $orders->where('status', 'delivered')->count()
        ];
        
        return view('orders.orders', compact('orders', 'stats'));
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
    
    // Méthode pour mettre à jour le statut d'une commande - Version améliorée
    public function updateStatus(Request $request, $id)
    {
        // Vérifier si l'utilisateur est admin
        if (!auth()->user() || !auth()->user()->is_admin) {
            return redirect()->route('home')->with('error', 'Accès non autorisé. Vous devez être administrateur.');
        }
        
        // Validation des données
        $validatedData = $request->validate([
            'status' => 'nullable|string|in:pending,processing,delivered',
            'payment_status' => 'nullable|string|in:pending,paid',
            'admin_notes' => 'nullable|string|max:1000',
        ]);
        
        // Récupérer la commande
        $order = Order::findOrFail($id);
        
        // Mettre à jour les statuts si présents dans la requête
        if (isset($validatedData['status'])) {
            $order->status = $validatedData['status'];
        }
        
        if (isset($validatedData['payment_status'])) {
            $order->payment_status = $validatedData['payment_status'];
        }
        
        // Mettre à jour les notes d'administration si présentes
        if (isset($validatedData['admin_notes'])) {
            // Si le champ admin_notes existe déjà dans la base de données
            // $order->admin_notes = $validatedData['admin_notes'];
            // Sinon, vous pourriez les stocker dans un champ JSON existant:
            $extraData = json_decode($order->extra_data ?? '{}', true);
            $extraData['admin_notes'] = $validatedData['admin_notes'];
            $order->extra_data = json_encode($extraData);
        }
        
        // Sauvegarder les modifications
        $order->save();
        
        // Si c'est une requête AJAX, retourner une réponse JSON
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Statut de la commande mis à jour avec succès'
            ]);
        }
        
        // Sinon, rediriger avec un message flash
        return redirect()->back()->with('success', 'Statut de la commande mis à jour avec succès.');
    }
    
    // Méthode pour mettre à jour plusieurs commandes à la fois
    public function updateMultipleOrders(Request $request)
    {
        // Vérifier si l'utilisateur est admin
        if (!auth()->user() || !auth()->user()->is_admin) {
            return response()->json(['error' => 'Accès non autorisé'], 403);
        }
        
        // Validation des données
        $validatedData = $request->validate([
            'order_ids' => 'required|array',
            'order_ids.*' => 'required|integer|exists:orders,id',
            'status' => 'nullable|string|in:pending,processing,delivered',
            'payment_status' => 'nullable|string|in:pending,paid',
        ]);
        
        // Vérifier qu'au moins un statut est fourni
        if (!isset($validatedData['status']) && !isset($validatedData['payment_status'])) {
            return response()->json(['error' => 'Aucun statut à mettre à jour'], 400);
        }
        
        // Mettre à jour les commandes
        $updateData = [];
        
        if (isset($validatedData['status'])) {
            $updateData['status'] = $validatedData['status'];
        }
        
        if (isset($validatedData['payment_status'])) {
            $updateData['payment_status'] = $validatedData['payment_status'];
        }
        
        // Effectuer la mise à jour en masse
        Order::whereIn('id', $validatedData['order_ids'])->update($updateData);
        
        return response()->json([
            'success' => true,
            'message' => 'Commandes mises à jour avec succès',
            'count' => count($validatedData['order_ids'])
        ]);
    }
    
    // Méthode pour exporter les commandes au format CSV
    public function exportCsv(Request $request)
    {
        // Vérifier si l'utilisateur est admin
        if (!auth()->user() || !auth()->user()->is_admin) {
            return redirect()->route('home')->with('error', 'Accès non autorisé. Vous devez être administrateur.');
        }
        
        // Filtrer les commandes selon les paramètres de la requête
        $query = Order::query();
        
        // Filtre par statut
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }
        
        // Filtre par statut de paiement
        if ($request->has('payment_status') && $request->payment_status !== 'all') {
            $query->where('payment_status', $request->payment_status);
        }
        
        // Filtre par date
        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        // Récupérer les commandes
        $orders = $query->orderBy('created_at', 'desc')->get();
        
        // Créer un nom de fichier avec la date
        $filename = 'commandes_' . date('Y-m-d') . '.csv';
        
        // En-têtes pour le téléchargement
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];
        
        // Créer le contenu CSV
        $callback = function() use ($orders) {
            $file = fopen('php://output', 'w');
            
            // En-têtes du CSV
            fputcsv($file, [
                'ID',
                'Référence',
                'Date',
                'Client',
                'Email',
                'Téléphone',
                'Adresse',
                'Montant',
                'Nombre d\'articles',
                'Statut de paiement',
                'Statut de livraison'
            ]);
            
            // Lignes de données
            foreach ($orders as $order) {
                $clientDetails = json_decode($order->client_details ?? '{}', true);
                $cartDetails = json_decode($order->cart_details ?? '[]', true);
                
                // Calculer le nombre d'articles
                $itemCount = 0;
                if (is_array($cartDetails)) {
                    foreach ($cartDetails as $item) {
                        if (isset($item['quantity'])) {
                            $itemCount += $item['quantity'];
                        }
                    }
                }
                
                fputcsv($file, [
                    $order->id,
                    $order->session_id,
                    $order->created_at->format('d/m/Y H:i'),
                    ($clientDetails['first_name'] ?? '') . ' ' . ($clientDetails['last_name'] ?? ''),
                    $order->customer_email ?? '',
                    $clientDetails['phone_number'] ?? '',
                    $clientDetails['address'] ?? '',
                    number_format($order->amount_total, 2) . ' €',
                    $itemCount,
                    $order->payment_status == 'paid' ? 'Payée' : 'En attente',
                    $order->status == 'delivered' ? 'Livrée' : 
                       ($order->status == 'processing' ? 'En préparation' : 'À traiter')
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
    
    // Méthode pour obtenir les statistiques du tableau de bord
    public function getStats()
    {
        // Vérifier si l'utilisateur est admin
        if (!auth()->user() || !auth()->user()->is_admin) {
            return response()->json(['error' => 'Accès non autorisé'], 403);
        }
        
        // Récupérer les statistiques
        $stats = [
            'totalOrders' => Order::count(),
            'paidOrders' => Order::where('payment_status', 'paid')->count(),
            'pendingOrders' => Order::where('payment_status', 'pending')->count(),
            'totalRevenue' => Order::where('payment_status', 'paid')->sum('amount_total'),
            'newOrders' => Order::where('notified', false)->count(),
            'processingOrders' => Order::where('status', 'processing')->count(),
            'deliveredOrders' => Order::where('status', 'delivered')->count(),
            
            // Statistiques par période
            'today' => [
                'orders' => Order::whereDate('created_at', today())->count(),
                'revenue' => Order::whereDate('created_at', today())
                             ->where('payment_status', 'paid')
                             ->sum('amount_total')
            ],
            'week' => [
                'orders' => Order::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
                'revenue' => Order::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])
                             ->where('payment_status', 'paid')
                             ->sum('amount_total')
            ],
            'month' => [
                'orders' => Order::whereMonth('created_at', now()->month)->count(),
                'revenue' => Order::whereMonth('created_at', now()->month)
                             ->where('payment_status', 'paid')
                             ->sum('amount_total')
            ]
        ];
        
        return response()->json($stats);
    }
}
