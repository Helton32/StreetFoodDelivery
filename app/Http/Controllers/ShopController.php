<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    /**
     * Afficher la liste des produits dans la boutique
     */
    public function index()
    {
        $products = Product::where('in_stock', true)->get();
        return view('shop.index', compact('products'));
    }

    /**
     * Afficher les détails d'un produit
     */
    public function show($id)
    {
        $product = Product::findOrFail($id);
        return view('shop.show', compact('product'));
    }

    /**
     * Ajouter un produit au panier
     */
    public function addToCart(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $cart = session()->get('cart', []);
        
        // Définir la quantité par défaut à 1 si elle n'est pas spécifiée
        $quantity = $request->has('quantity') ? intval($request->quantity) : 1;
        
        // Vérifier si le produit existe déjà dans le panier
        if (isset($cart[$product->id])) {
            // Incrémenter la quantité existante
            $cart[$product->id]['quantity'] += $quantity;
        } else {
            // Ajouter le produit au panier s'il n'existe pas encore
            $cart[$product->id] = [
                'name' => $product->name,
                'quantity' => $quantity,
                'price' => $product->price,
                'image' => $product->image_url,
            ];
        }
        
        // Mettre à jour la session
        session()->put('cart', $cart);
        
        // Si c'est une requête AJAX, renvoyer une réponse JSON
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true, 
                'message' => 'Produit ajouté au panier',
                'cartCount' => count($cart)
            ]);
        }
        
        // Sinon, rediriger avec un message flash
        return redirect()->back()->with('success', 'Produit ajouté au panier.');
    }

    /**
     * Afficher le panier
     */
    public function cart()
    {
        $cart = session()->get('cart', []);
        return view('orders.cart', compact('cart'));
    }
}
