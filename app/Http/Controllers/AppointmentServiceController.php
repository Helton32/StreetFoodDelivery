<?php

namespace App\Http\Controllers;

use App\Models\ServiceCategory;
use Illuminate\Http\Request;

class AppointmentServiceController extends Controller
{
    /**
     * Affiche la page de rendez-vous en ligne avec les services disponibles.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Récupérer toutes les catégories actives avec leurs sous-catégories et services
        $categories = ServiceCategory::with(['subcategories' => function($query) {
            $query->active()->ordered()->with(['services' => function($q) {
                $q->active()->ordered();
            }]);
        }, 'services' => function($query) {
            $query->whereNull('subcategory_id')->active()->ordered();
        }])
        ->active()
        ->ordered()
        ->get();

        return view('rendezvousenligne', compact('categories'));
    }
}
