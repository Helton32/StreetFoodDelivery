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
                'first_name' => $request->first_name, // Utilisation des infos utilisateur
                'last_name' => $request->last_name,
                'address' => $request->address,
                'phone_number' => $request->phone_number,
            ];

        }
    
        // Mettre à jour la session
        session()->put('cart', $cart);
    
        return redirect()->back()->with('success', 'Plat ajouté au panier.');
    }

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

    // Méthode pour procéder au checkout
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
            // Créer la session Stripe
            $session = Session::create([
                'payment_method_types' => ['card'],
                'line_items' => [[
                    'price_data' => [
                        'currency' => 'eur',
                        'product_data' => ['name' => 'Panier'],
                        'unit_amount' => $totalAmount,
                    ],
                    'quantity' => 1,
                ]],
                'mode' => 'payment',
                'success_url' => route('stripe.success') . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('orders.cancel'),
            ]);

             Order::create([
                'session_id' => $session->id,
                'amount_total' => $totalAmount / 100, // Convertir en euros
             'cart_details' => json_encode($cart), // Encode en JSON
            '    client_details' => json_encode($clientInfo), // Encode en JSON
                   ]);
            // Sauvegarder la session Stripe avec les infos client et panier
            \App\Models\StripeSession::create([
                'session_id' => $session->id,
                'amount_total' => $totalAmount / 100, // Convertir en euros
                'cart_details' => json_encode($cart), // Encode en JSON
                'client_details' => json_encode($clientInfo), // Encode en JSON
            ]);
    
            // Rediriger l'utilisateur vers la page de paiement de Stripe
            return redirect($session->url);
        } catch (\Exception $e) {
            return redirect()->route('orders.success')->with('error', 'Erreur Stripe : ' . $e->getMessage());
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
            // Si la commande n'existe pas, la créer ici (ou afficher un message d'erreur)
            $order = Order::create([
                'session_id' => $stripeSession->session_id,
                'amount_total' => $stripeSession->amount_total,
                'cart_details' => $stripeSession->cart_details,
                'client_details' => $stripeSession->client_details
            ]);
        }
        
        // Afficher les détails de la commande
        return view('orders.success', compact('order'));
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

    public function history()
    {
        $orders = Order::orderby('created_at' , 'desc')->get();
        return view ('orders.history', compact ('orders'));
    }

    public function orders()
    {
        $orders = Order::latest()->get();
        return view('orders.orders', compact('orders'));
    }

    public function ordershow($id)
    {
        $order = Order::findOrFail($id);
        return view('orders.show', compact('order'));
    }
    public function refreshOrders()
{
    // Vérifiez les nouvelles commandes (par exemple celles créées après un certain timestamp ou qui n'ont pas encore été vues)
    $newOrders = Order::where('created_at', '>', now()->subMinutes(5))->get(); // Exemple de filtre

    return response()->json([
        'newOrders' => $newOrders->count() > 0,
    ]);
}

}
