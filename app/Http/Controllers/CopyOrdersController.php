<?php

namespace App\Http\Controllers;

use App\Models\Dish;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class OrderController extends Controller
{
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
