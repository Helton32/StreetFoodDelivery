<?php

namespace App\Http\Controllers;

use App\Models\Dish;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function cart() {
        $cart = session()->get('cart', []);
        return view('orders.cart', compact('cart'));
    }
    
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
    
    
    public function checkout() {
        $cart = session()->get('cart', []);
        if (!$cart) {
            return redirect()->back()->with('error', 'Votre panier est vide.');
        }
    
        $order = Order::create([
            'user_id' => auth()->id(),
            'total_price' => collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']),
        ]);
    
        foreach ($cart as $id => $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'dish_id' => $id,
                'quantity' => $item['quantity'],
            ]);
        }
    
        session()->forget('cart');
        return redirect()->route('orders.success')->with('success', 'Commande passée avec succès.');
    }
    
    public function success() {
        return view('orders.success');
    }
    // Méthode pour afficher les détails d'une commande
    public function show($id)
    {
        $order = Order::with('items.dish')->findOrFail($id);

        if ($order->user_id !== auth()->id()) {
            abort(403, 'Vous n\'êtes pas autorisé à voir cette commande.');
        }

        return view('orders.show', compact('order'));
    }

    // Méthode pour supprimer un article du panier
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


    // Méthode pour vider complètement le panier
    public function clearCart()
    {
        session()->forget('cart');
        return redirect()->back()->with('success', 'Le panier a été vidé.');
    }

    // Méthode pour afficher l'historique des commandes
    public function history()
    {
        $orders = Order::where('user_id', auth()->id())
            ->with('items.dish')
            ->latest()
            ->get();

        return view('orders.history', compact('orders'));
    }
}
