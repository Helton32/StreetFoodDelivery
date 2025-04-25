<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Category;
use App\Models\Formations;

use Illuminate\Http\Request;

class ServiceController extends Controller
{
    /**
     * Afficher la page d'accueil
     */
    public function index()
    {
        // Récupérer les catégories avec leurs services
        $categories = Category::with(['dishes' => function($query) {
            $query->orderBy('name');
        }])->get();
        
        $beautyServices = Service::with('category')
                            ->beautyServices()
                            ->orderBy('category_id')
                            ->orderBy('name')
                            ->get();
        
        $formations = Formations::all();

        
        return view('acceuil', compact('categories', 'beautyServices', 'formations'));
    }
    
    /**
     * Afficher la page de services
     */
    public function services()
    {
        $beautyServices = Service::with('category')
                        ->beautyServices()
                        ->orderBy('category_id')
                        ->orderBy('name')
                        ->get();
        
        return view('services', compact('beautyServices'));
    }
    
    /**
     * Afficher la page de formations
     */
    public function formations()
    {
        $formations = Service::with('category')
                    ->formations()
                    ->orderBy('category_id')
                    ->orderBy('name')
                    ->get();
        
        return view('formations', compact('formations'));
    }
    
    /**
     * Afficher un service ou une formation
     */
    public function show($id)
    {
        $service = Service::findOrFail($id);
        $relatedServices = Service::where('category_id', $service->category_id)
                            ->where('id', '!=', $service->id)
                            ->take(3)
                            ->get();
        
        // Si c'est une formation, utilisez la vue de formation, sinon la vue de service
        if ($service->is_formation) {
            return view('formations.show', compact('service', 'relatedServices'));
        }
        
        return view('services.show', compact('service', 'relatedServices'));
    }

    /**
     * Afficher la page de rendez-vous en ligne
     * Accessible pour tous les utilisateurs (connectés ou non)
     */
    public function rdv()
    {
        return view('rendezvousenligne');
    }
    
    /**
     * Afficher la page de contact
     * Accessible pour tous les utilisateurs (connectés ou non)
     */
    public function contact()
    {
        return view('contact');
    }
    
    /**
     * Afficher la page de blanchiment dentaire
     * Accessible pour tous les utilisateurs (connectés ou non)
     */
    public function blanchimentsDentaire()
    {
        // Recherche de la formation de blanchiment dentaire dans la base de données
        $formation = Service::where('is_formation', true)
                          ->where('name', 'like', '%blanchiment dentaire%')
                          ->first();
        
        // Si la formation n'est pas trouvée, utilisez la vue statique
        if (!$formation) {
            return view('blanchimentsdentaire');
        }
        
        // Si la formation est trouvée, cherchez des formations similaires
        $relatedFormations = Service::where('is_formation', true)
                                  ->where('id', '!=', $formation->id)
                                  ->where('category_id', $formation->category_id)
                                  ->take(3)
                                  ->get();
        
        // Utilise la même vue mais avec des données dynamiques
        return view('blanchimentsdentaire', compact('formation', 'relatedFormations'));
    }
    
    /**
     * Afficher une formation par son slug
     * Accessible pour tous les utilisateurs (connectés ou non)
     */
    public function formationDetail($slug)
    {
        // D'abord, chercher dans la table Formations directement par le slug
        $formationData = Formations::where('slug', $slug)->first();
        
        if ($formationData) {
            // Si trouvé dans Formations, chercher la formation correspondante dans Services
            $formation = Service::where('is_formation', true)
                              ->where('name', 'like', '%' . $formationData->title . '%')
                              ->first();
                              
            if (!$formation) {
                // Si pas trouvé dans Services, utiliser les données de Formations
                // mais nous devons créer un objet temporaire pour la vue
                $formation = (object)[
                    'name' => $formationData->title,
                    'description' => $formationData->description,
                    'image' => $formationData->image_url,
                    'price' => 0, // Valeur par défaut
                    'duration' => null,
                    'prerequisites' => null,
                    'benefits' => null,
                    'level' => null
                ];
                
                // Pas de formations similaires disponibles
                $relatedFormations = collect();
                
                return view('formations.detail', compact('formation', 'relatedFormations'));
            }
        } else {
            // Ancienne méthode: Convertir le slug en nom de formation
            $formationName = str_replace('-', ' ', $slug);
            
            // Recherche de la formation dans la base de données Services
            $formation = Service::where('is_formation', true)
                              ->where('name', 'like', '%' . $formationName . '%')
                              ->first();
        }
        
        // Si la formation n'est pas trouvée, redirigez vers la page des formations
        if (!$formation) {
            return redirect()->route('formations')->with('error', 'Formation non trouvée');
        }
        
        // Cherchez des formations similaires
        $relatedFormations = Service::where('is_formation', true)
                                  ->where('id', '!=', $formation->id)
                                  ->where(function($query) use ($formation) {
                                      $query->where('category_id', $formation->category_id)
                                            ->orWhere('duration', $formation->duration);
                                  })
                                  ->take(3)
                                  ->get();
        
        // Si c'est la formation de blanchiment dentaire, utilisez sa vue spécifique
        if (stripos($formation->name, 'blanchiment dentaire') !== false) {
            return view('blanchimentsdentaire', compact('formation', 'relatedFormations'));
        }
        
        // Sinon, utilisez la vue générique pour les formations
        return view('formations.detail', compact('formation', 'relatedFormations'));
    }
}
