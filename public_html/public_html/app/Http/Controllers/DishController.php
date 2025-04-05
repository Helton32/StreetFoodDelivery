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
        $categories = Category::all(); // Récupère toutes les catégories
        $dishes = Dish::when($request->category, function($query) use ($request) {
            return $query->where('category_id', $request->category);
        })->paginate(9);


        $cart = Order::where('user_id', auth()->id())->get();

         // Récupérer le panier depuis la session (ou autre source de données)
        $cart = session('cart', []); // Par exemple, récupérer le panier depuis la session



        return view('dishes.index', compact('dishes', 'categories', 'cart'));
    
    }
    
    
    
}
