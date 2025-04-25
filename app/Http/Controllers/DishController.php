<?php

namespace App\Http\Controllers;

use App\Models\Dish;
use App\Models\Order;
use App\Models\Category;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use App\Http\Controllers\DishController;

class DishController extends Controller
{
    public function index(Request $request)
    {
        // Récupère toutes les catégories sans doublon
        $categories = Category::all(); 
        
        // Filtre les plats par catégorie si demandé
        $dishes = Dish::when($request->category, function($query) use ($request) {
            return $query->where('category_id', $request->category);
        })->paginate(16); // Affiche 16 plats par page (4x4)

        // Récupère le panier depuis la session
        $cart = session('cart', []);

        return view('dishes.index', compact('dishes', 'categories', 'cart'));
    }
    
    
    
}
