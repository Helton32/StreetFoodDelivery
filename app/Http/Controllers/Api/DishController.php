<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Dish;
use Illuminate\Http\Request;

class DishController extends Controller
{
    // Liste des plats
    public function index()
    {
        return Dish::all();
    }

    // Afficher un plat spécifique
    public function show($id)
    {
        return Dish::findOrFail($id);
    }

    // Ajouter un plat
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'image' => 'required|string',
        ]);

        $dish = Dish::create($request->all());
        return response()->json($dish, 201);
    }

    // Mettre à jour un plat
    public function update(Request $request, $id)
    {
        $dish = Dish::findOrFail($id);
        $dish->update($request->all());
        return response()->json($dish, 200);
    }

    // Supprimer un plat
    public function destroy($id)
    {
        $dish = Dish::findOrFail($id);
        $dish->delete();
        return response()->json(null, 204);
    }
}
