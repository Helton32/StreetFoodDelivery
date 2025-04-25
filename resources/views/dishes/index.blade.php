@extends('layouts.main')
@php
use Illuminate\Support\Str;
@endphp

@section('content')
<div class="flex flex-col lg:flex-row">
    <!-- Contenu principal -->
    <div class="w-full lg:w-3/4 lg:pr-6">
        <!-- En-tête de menu avec décoration d'ambiance restaurant haut de gamme -->
        <div class="relative mb-12 text-center">
            <!-- Éléments décoratifs -->
            <div class="hidden md:block absolute -top-2 left-20 transform -rotate-12 opacity-20">
                <i class="fas fa-utensils text-6xl text-blue-600"></i>
            </div>
            <div class="hidden md:block absolute top-10 right-20 transform rotate-12 opacity-20">
                <i class="fas fa-pepper-hot text-5xl text-blue-600"></i>
            </div>
            
            <!-- Titre principal avec élégance -->
            <h1 class="text-5xl font-bold text-blue-700 mb-3 font-serif tracking-wide">Notre Menu</h1>
            
            <!-- Séparateur décoratif -->
            <div class="flex justify-center items-center mb-4">
                <div class="h-px w-10 bg-blue-500"></div>
                <i class="fas fa-circle text-xs mx-2 text-blue-500"></i>
                <div class="h-px w-20 bg-blue-500"></div>
                <i class="fas fa-utensils text-sm mx-3 text-blue-500"></i>
                <div class="h-px w-20 bg-blue-500"></div>
                <i class="fas fa-circle text-xs mx-2 text-blue-500"></i>
                <div class="h-px w-10 bg-blue-500"></div>
            </div>
            
            <!-- Sous-titre avec élégance -->
            <p class="text-lg text-blue-600 italic mb-2 font-serif">Savourez nos délicieuses spécialités street food</p>
            <p class="text-sm text-blue-500 mb-6">cuisinées avec passion et des ingrédients frais sélectionnés chaque jour</p>
        </div>
        
        <!-- Filtre par catégorie - Style simplifié et plus lisible -->
        <div class="mb-10 p-5 bg-white border border-gray-200 rounded-lg shadow-md">
            <!-- Titre de section -->
            <h2 class="text-xl font-semibold mb-4 text-blue-700 pb-2 border-b border-gray-200">
                <i class="fas fa-list-alt mr-2 text-blue-600"></i>
                Catégories
            </h2>
            
            <!-- Boutons de catégorie simplifiés et plus lisibles -->
            <div class="grid grid-cols-2 md:grid-cols-5 gap-3">
                <form method="GET" action="{{ route('home') }}" class="contents">
                    <button type="submit" name="category" value="" 
                        class="px-4 py-3 rounded-md text-center {{ request('category') == '' ? 'bg-blue-600 text-white font-bold' : 'bg-gray-100 text-gray-800 hover:bg-gray-200' }} 
                        transition duration-300 shadow-sm">
                        <i class="fas fa-th-large block mb-1 text-lg"></i>
                        <span>Tous</span>
                    </button>
                    
                    @foreach($categories as $category)
                        <button type="submit" name="category" value="{{ $category->id }}" 
                            class="px-4 py-3 rounded-md text-center {{ request('category') == $category->id ? 'bg-blue-600 text-white font-bold' : 'bg-gray-100 text-gray-800 hover:bg-gray-200' }} 
                            transition duration-300 shadow-sm">
                            @if($category->name == 'Entrées')
                                <i class="fas fa-cheese block mb-1 text-lg"></i>
                            @elseif($category->name == 'Plats principaux')
                                <i class="fas fa-drumstick-bite block mb-1 text-lg"></i>
                            @elseif($category->name == 'Desserts')
                                <i class="fas fa-ice-cream block mb-1 text-lg"></i>
                            @elseif($category->name == 'Boissons')
                                <i class="fas fa-glass-martini-alt block mb-1 text-lg"></i>
                            @else
                                <i class="fas fa-utensils block mb-1 text-lg"></i>
                            @endif
                            <span>{{ $category->name }}</span>
                        </button>
                    @endforeach
                </form>
            </div>
        </div>

        <!-- Grille des plats améliorée - 4 par ligne -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach ($dishes as $dish)
                <div class="bg-white rounded-lg overflow-hidden shadow-lg hover:shadow-xl transition duration-500 border border-gray-200 hover:border-blue-300 group card-glow relative">
                    <!-- Image du plat avec effet de zoom amélioré -->
                    <div class="relative h-52 overflow-hidden img-hover-zoom">
                        <!-- Overlay texturé -->
                        <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-10"></div>
                        
                        <!-- Image du plat -->
                        @if(Str::startsWith($dish->image, 'http'))
                            <img src="{{ $dish->image }}" class="w-full h-full object-cover" alt="{{ $dish->name }}">
                        @else
                            <img src="{{ asset($dish->image) }}" class="w-full h-full object-cover" alt="{{ $dish->name }}">
                        @endif
                        
                        <!-- Badge de catégorie amélioré -->
                        @if($dish->category)
                            <span class="absolute top-0 right-0 bg-blue-700 text-white text-xs font-bold px-3 py-1 rounded-bl-lg z-20 shadow-md">
                                @if($dish->category->name == 'Entrées')
                                    <i class="fas fa-cheese mr-1"></i>
                                @elseif($dish->category->name == 'Plats principaux')
                                    <i class="fas fa-drumstick-bite mr-1"></i>
                                @elseif($dish->category->name == 'Desserts')
                                    <i class="fas fa-ice-cream mr-1"></i>
                                @elseif($dish->category->name == 'Boissons')
                                    <i class="fas fa-glass-martini-alt mr-1"></i>
                                @endif
                                {{ $dish->category->name }}
                            </span>
                        @endif
                        
                        <!-- Badge "Fait Maison" amélioré avec animation -->
                        <div class="absolute top-3 left-3 bg-red-600/90 text-white text-xs font-bold px-3 py-1 rounded-lg rotate-[-8deg] shadow-md z-20 badge-animate">
                            <i class="fas fa-fire-alt mr-1"></i> Fait Maison
                        </div>
                        
                        <!-- Info prix en position absolue - visible au survol -->
                        <div class="absolute bottom-3 left-3 z-20 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <span class="bg-blue-700/90 text-white text-lg font-bold px-3 py-1 rounded-lg shadow-md">
                                {{ number_format($dish->price, 2) }} €
                            </span>
                        </div>
                    </div>
                    
                    <!-- Contenu du plat -->
                    <div class="p-5">
                        <!-- En-tête avec nom du plat -->
                        <div class="flex justify-between items-start mb-2">
                            <h5 class="text-xl font-serif font-bold text-blue-800 tracking-tight leading-tight">{{ $dish->name }}</h5>
                            <div class="flex mt-1">
                                <i class="fas fa-star text-amber-400 text-sm"></i>
                                <i class="fas fa-star text-amber-400 text-sm"></i>
                                <i class="fas fa-star text-amber-400 text-sm"></i>
                                <i class="fas fa-star text-amber-400 text-sm"></i>
                                <i class="fas fa-star-half-alt text-amber-400 text-sm"></i>
                            </div>
                        </div>
                        
                        <!-- Séparateur décoratif -->
                        <div class="w-16 h-0.5 bg-gradient-to-r from-blue-300 to-blue-500 rounded-full mb-3"></div>
                        
                        <!-- Description avec style élégant -->
                        <p class="text-gray-600 text-sm mb-4 h-16 overflow-hidden leading-snug">
                            <span class="italic">{{ $dish->description }}</span>
                        </p>
                        
                        <!-- Caractéristiques du plat -->
                        <div class="flex gap-2 mb-4">
                            <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full">
                                <i class="fas fa-clock mr-1"></i> 20 min
                            </span>
                            <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full">
                                <i class="fas fa-leaf mr-1"></i> Frais
                            </span>
                            <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full">
                                <i class="fas fa-fire mr-1"></i> Populaire
                            </span>
                        </div>
                        
                        <!-- Contrôle de quantité et bouton d'ajout au panier -->
                        <form method="POST" action="{{ route('cart.add', $dish->id) }}" class="flex items-center add-to-cart-form">
                            @csrf
                            <div class="flex items-center border border-blue-300 rounded-l-lg overflow-hidden shadow-sm">
                                <button type="button" class="quantity-btn minus px-3 py-2 bg-blue-100 text-blue-800 hover:bg-blue-200 transition">
                                    <i class="fas fa-minus text-xs"></i>
                                </button>
                                <input type="number" name="quantity" value="1" min="1" max="10" class="w-10 text-center border-none focus:ring-0 bg-white text-blue-800 font-medium">
                                <button type="button" class="quantity-btn plus px-3 py-2 bg-blue-100 text-blue-800 hover:bg-blue-200 transition">
                                    <i class="fas fa-plus text-xs"></i>
                                </button>
                            </div>
                            <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-r-lg transition duration-300 btn-hover-effect flex items-center justify-center add-to-cart-btn">
                                <i class="fas fa-shopping-cart mr-2"></i> Ajouter
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination style restaurant luxueux -->
        <div class="mt-14 mb-10">
            <!-- Séparateur décoratif avant pagination -->
            <div class="flex justify-center items-center mb-8">
                <div class="h-px w-24 bg-blue-300"></div>
                <div class="mx-4">
                    <i class="fas fa-utensils text-blue-500"></i>
                </div>
                <div class="h-px w-24 bg-blue-300"></div>
            </div>
            
            <!-- Pagination stylisée -->
            <div class="flex justify-center">
                {{ $dishes->onEachSide(1)->links() }}
            </div>
            
            <!-- Message promotionnel -->
            <div class="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-4 text-center shadow-sm max-w-xl mx-auto relative overflow-hidden">
                <!-- Éléments décoratifs -->
                <div class="absolute -left-4 -top-4 text-6xl text-blue-200 opacity-50">
                    <i class="fas fa-quote-left"></i>
                </div>
                <div class="absolute -right-4 -bottom-4 text-6xl text-blue-200 opacity-50">
                    <i class="fas fa-quote-right"></i>
                </div>
                
                <p class="text-blue-800 italic font-serif text-lg relative z-10">
                    "La cuisine de rue, c'est l'âme d'un pays dans votre assiette"
                </p>
                <p class="text-blue-600 text-sm mt-2 font-medium">
                    Nos chefs sélectionnent les meilleurs produits frais chaque matin
                </p>
            </div>
        </div>
    </div>

    <!-- Vue du panier - Style moderne -->
    <div class="w-full lg:w-1/4 mt-8 lg:mt-0">
        <div class="bg-white border border-gray-200 rounded-xl shadow-lg p-6 sticky top-24 overflow-hidden">
            <!-- Motif décoratif en arrière-plan -->
            <div class="absolute inset-0 pointer-events-none opacity-5 bg-[url('https://images.unsplash.com/photo-1555507036-ab1f4038808a?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1026&q=80')] bg-cover bg-center"></div>
            
            <!-- En-tête du panier amélioré -->
            <div class="flex items-center border-b border-gray-200 pb-4 mb-6 relative">
                <div class="absolute left-0 -top-2 opacity-10 text-2xl text-blue-800">
                    <i class="fas fa-hamburger"></i>
                </div>
                <div class="absolute right-0 -top-2 opacity-10 text-2xl text-blue-800">
                    <i class="fas fa-pizza-slice"></i>
                </div>
                <div class="flex items-center justify-between w-full">
                    <h2 class="text-2xl font-serif font-bold text-blue-800 flex items-center">
                        <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center mr-2 shadow">
                            <i class="fas fa-receipt text-white"></i>
                        </div>
                        Votre Panier
                    </h2>
                    <span class="bg-blue-600 text-white text-sm font-bold px-4 py-1.5 rounded-full shadow-md flex items-center">
                        <i class="fas fa-utensils mr-2"></i>
                        {{ count($cart) }} plats
                    </span>
                </div>
            </div>
            
            @if ($cart && count($cart) > 0)
                <!-- Système d'étapes -->
                <div x-data="{ step: 1 }" class="relative">
                    <!-- Indicateur d'étapes -->
                    <div class="flex justify-between mb-6">
                        <button 
                            @click="step = 1" 
                            :class="step === 1 ? 'text-blue-600 font-bold border-b-2 border-blue-600' : 'text-gray-400 hover:text-gray-600'"
                            class="flex flex-col items-center pb-2 px-4 transition-all duration-300 flex-1"
                        >
                            <i class="fas fa-shopping-cart mb-1"></i>
                            <span class="text-sm">Panier</span>
                        </button>
                        
                        <button 
                            @click="step = 2" 
                            :class="step === 2 ? 'text-blue-600 font-bold border-b-2 border-blue-600' : 'text-gray-400 hover:text-gray-600'"
                            class="flex flex-col items-center pb-2 px-4 transition-all duration-300 flex-1"
                        >
                            <i class="fas fa-map-marker-alt mb-1"></i>
                            <span class="text-sm">Livraison</span>
                        </button>
                    </div>
                    
                    <!-- Étape 1: Panier -->
                    <div x-show="step === 1" class="transition-all duration-300">
                        <div class="divide-y divide-gray-100 mb-6 relative">
                            @php 
                                $total = 0;
                            @endphp
                            
                            @foreach ($cart as $id => $item)
                                @php 
                                    $itemTotal = $item['price'] * $item['quantity'];
                                    $total += $itemTotal;
                                @endphp
                                <div class="py-3 flex justify-between hover:bg-gray-50 transition rounded-lg px-2">
                                    <div>
                                        <p class="font-medium text-gray-900 font-serif">{{ $item['name'] }}</p>
                                        <p class="text-sm text-gray-600 flex items-center">
                                            <span class="inline-block bg-blue-100 text-blue-800 px-2 py-0.5 rounded-full text-xs mr-2">
                                                {{ $item['quantity'] }}
                                            </span> 
                                            x {{ number_format($item['price'], 2) }} €
                                        </p>
                                    </div>
                                    <div class="flex items-center">
                                        <span class="font-medium text-blue-800 mr-3">{{ number_format($itemTotal, 2) }} €</span>
                                        <form method="POST" action="{{ route('orders.removeFromCart', $id) }}">
                                            @csrf
                                            <button type="submit" class="text-red-500 hover:text-red-700 bg-white h-6 w-6 rounded-full flex items-center justify-center shadow-sm hover:shadow transition">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        
                        <!-- Récapitulatif du panier stylisé -->
                        <div class="bg-gray-50 border border-gray-200 p-5 rounded-lg mb-6 shadow-inner relative">
                            <!-- Petit détail graphique -->
                            <div class="absolute top-2 right-2 text-blue-200 opacity-50">
                                <i class="fas fa-receipt text-xl"></i>
                            </div>
                            
                            <div class="flex justify-between mb-3 text-sm">
                                <span class="text-gray-600">Sous-total</span>
                                <span class="font-medium text-gray-800">{{ number_format($total, 2) }} €</span>
                            </div>
                            <div class="flex justify-between mb-3 text-sm">
                                <span class="text-gray-600">Livraison</span>
                                <span class="font-medium text-gray-800">2.99 €</span>
                            </div>
                            <div class="flex justify-between mb-2 text-sm">
                                <span class="text-gray-600">TVA (10%)</span>
                                <span class="font-medium text-gray-800">{{ number_format(($total * 0.1), 2) }} €</span>
                            </div>
                            <div class="flex justify-between font-bold text-lg border-t border-dashed border-gray-200 pt-3 mt-3">
                                <span class="text-gray-900 font-serif">Total à payer</span>
                                <span class="text-blue-600">{{ number_format($total + 2.99, 2) }} €</span>
                            </div>
                        </div>
                        
                        <!-- Bouton pour passer à l'étape suivante -->
                        <button 
                            @click="step = 2" 
                            class="w-full bg-blue-600 hover:bg-blue-700 text-white text-center font-bold py-3 px-4 rounded-lg shadow-md transition duration-300 flex items-center justify-center"
                        >
                            <i class="fas fa-arrow-right mr-2"></i> Passer à la livraison
                        </button>
                    </div>
                    
                    <!-- Étape 2: Formulaire de livraison -->
                    <div x-show="step === 2" class="transition-all duration-300">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4 border-b border-gray-200 pb-2">Informations de livraison</h3>
                        
                        <form method="POST" action="{{ route('payment.checkout') }}">
                            @csrf
                            
                            <!-- Champs de coordonnées de livraison -->
                            <div class="space-y-3 mb-5">
                                <div>
                                    <label for="first_name" class="block text-sm font-medium text-gray-700 mb-1">Prénom</label>
                                    <input type="text" name="first_name" id="first_name" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                                </div>
                                
                                <div>
                                    <label for="last_name" class="block text-sm font-medium text-gray-700 mb-1">Nom</label>
                                    <input type="text" name="last_name" id="last_name" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                                </div>
                                
                                <div>
                                    <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Adresse</label>
                                    <input type="text" name="address" id="address" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                                </div>
                                
                                <div>
                                    <label for="phone_number" class="block text-sm font-medium text-gray-700 mb-1">Téléphone</label>
                                    <input type="tel" name="phone_number" id="phone_number" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                                </div>
                            </div>
                            
                            <div class="flex space-x-3">
                                <!-- Bouton retour -->
                                <button 
                                    type="button"
                                    @click="step = 1" 
                                    class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 text-center font-bold py-3 px-4 rounded-lg shadow-md transition duration-300 flex items-center justify-center"
                                >
                                    <i class="fas fa-arrow-left mr-2"></i> Retour
                                </button>
                                
                                <!-- Bouton de commande -->
                                <button 
                                    type="submit" 
                                    class="flex-1 bg-blue-600 hover:bg-blue-700 text-white text-center font-bold py-3 px-4 rounded-lg shadow-md transition duration-300 flex items-center justify-center"
                                >
                                    <i class="fas fa-shopping-cart mr-2"></i> Commander
                                </button>
                            </div>
                        </form>
                        
                        <!-- Récapitulatif du total au bas de l'étape 2 -->
                        <div class="mt-6 border-t border-gray-200 pt-4">
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600">Total à payer :</span>
                                <span class="font-bold text-blue-600">{{ number_format($total + 2.99, 2) }} €</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Messages informatifs -->
                <div class="mt-5 pt-4 border-t border-gray-200 space-y-2">
                    <p class="text-xs text-center text-gray-600 flex items-center justify-center">
                        <i class="fas fa-clock mr-2 text-blue-500"></i> Livraison estimée: 30-45 min
                    </p>
                    <p class="text-xs text-center text-gray-600 flex items-center justify-center">
                        <i class="fas fa-check-circle mr-2 text-blue-500"></i> Paiement sécurisé
                    </p>
                </div>
            @else
                <!-- Panier vide amélioré -->
                <div class="text-center py-10 border-2 border-dashed border-gray-300 rounded-lg relative">
                    <!-- Illustration vide stylisée -->
                    <div class="relative inline-block mb-6">
                        <div class="w-20 h-20 bg-blue-100 rounded-full flex items-center justify-center mx-auto">
                            <i class="fas fa-utensils text-4xl text-blue-500"></i>
                        </div>
                        <div class="absolute -top-2 -right-2 w-8 h-8 bg-white rounded-full flex items-center justify-center border-2 border-gray-300">
                            <i class="fas fa-times text-blue-500"></i>
                        </div>
                    </div>
                    
                    <h4 class="text-gray-800 font-medium font-serif text-xl mb-2">Votre panier est vide</h4>
                    <p class="text-gray-600 mb-5 text-sm">Ajoutez des plats pour commencer votre festin !</p>
                    
                    <!-- Suggestion -->
                    <div class="bg-white p-3 rounded-lg border border-gray-200 shadow-sm max-w-xs mx-auto">
                        <p class="text-gray-700 font-medium mb-1 text-sm">Suggestions:</p>
                        <p class="text-blue-600 text-xs mb-1">• Nos entrées pour commencer</p>
                        <p class="text-blue-600 text-xs mb-1">• Des plats goûteux et savoureux</p>
                        <p class="text-blue-600 text-xs">• Des desserts pour finir en douceur</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Vérifier s'il y a un paramètre de position de défilement dans l'URL
        const urlParams = new URLSearchParams(window.location.search);
        const scrollPosition = urlParams.get('scroll');
        
        // Si le paramètre existe, faire défiler jusqu'à cette position
        if (scrollPosition) {
            window.scrollTo(0, parseInt(scrollPosition));
            
            // Nettoyer l'URL pour éviter de conserver le paramètre de défilement
            const newUrl = window.location.pathname;
            history.replaceState(null, '', newUrl);
        }
        // Gestion des boutons +/- pour la quantité
        const minusBtns = document.querySelectorAll('.quantity-btn.minus');
        const plusBtns = document.querySelectorAll('.quantity-btn.plus');
        
        minusBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                const input = this.parentNode.querySelector('input[type="number"]');
                const value = parseInt(input.value);
                if (value > 1) {
                    input.value = value - 1;
                }
            });
        });
        
        plusBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                const input = this.parentNode.querySelector('input[type="number"]');
                const value = parseInt(input.value);
                if (value < 10) {
                    input.value = value + 1;
                }
            });
        });
        
        // Gestion des formulaires d'ajout au panier sans rechargement de page
        const addToCartForms = document.querySelectorAll('.add-to-cart-form');
        
        addToCartForms.forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault(); // Empêcher la soumission normale du formulaire
                
                const formData = new FormData(this);
                const url = this.getAttribute('action');
                const button = this.querySelector('.add-to-cart-btn');
                const originalButtonText = button.innerHTML;
                
                // Afficher un état de chargement
                button.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Ajout...';
                button.disabled = true;
                
                // Soumettre le formulaire via AJAX
                fetch(url, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    // Mettre à jour le compteur du panier et afficher une confirmation
                    const cartCountElement = document.querySelector('.cart-count');
                    if (cartCountElement) {
                        cartCountElement.textContent = data.cartCount || '0';
                    }
                    
                    // Créer une notification temporaire
                    const notification = document.createElement('div');
                    notification.className = 'fixed top-4 right-4 bg-green-500 text-white p-3 rounded-lg shadow-lg z-50 animate-fade-in-out';
                    notification.innerHTML = `
                        <div class="flex items-center">
                            <i class="fas fa-check-circle mr-2"></i>
                            <span>Article ajouté au panier</span>
                        </div>
                    `;
                    document.body.appendChild(notification);
                    
                    // Rétablir le bouton
                    button.innerHTML = originalButtonText;
                    button.disabled = false;
                    
                    // Supprimer la notification après 2 secondes
                    setTimeout(() => {
                        notification.remove();
                    }, 2000);
                    
                    // Recharger les éléments du panier sans recharger la page
                    // Mettre à jour le panier immédiatement via AJAX avec la nouvelle fonction complète
                    updateCartItems(true);
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    button.innerHTML = originalButtonText;
                    button.disabled = false;
                    
                    // Notification d'erreur
                    const notification = document.createElement('div');
                    notification.className = 'fixed top-4 right-4 bg-red-500 text-white p-3 rounded-lg shadow-lg z-50';
                    notification.innerHTML = `
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            <span>Erreur lors de l'ajout au panier</span>
                        </div>
                    `;
                    document.body.appendChild(notification);
                    
                    setTimeout(() => {
                        notification.remove();
                    }, 2000);
                });
            });
        });
        
        // Fonction pour mettre à jour les éléments du panier
        function updateCartItems(updateVisual = false) {
            fetch('/cart/items')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Mettre à jour le compteur du panier
                        const cartCountElements = document.querySelectorAll('.cart-count');
                        cartCountElements.forEach(el => {
                            el.textContent = data.count;
                        });
                        
                        // Si nous voulons mettre à jour visuellement le panier
                        if (updateVisual) {
                            // Mettre à jour le contenu du panier complet en remplaçant tout
                            updateCompletePanierDisplay(data);
                        }
                    }
                })
                .catch(error => console.error('Erreur lors de la mise à jour du panier:', error));
        }
        
        // Fonction qui remplace complètement le contenu du panier
        function updateCompletePanierDisplay(data) {
            // Trouver le conteneur principal du panier
            const panierContainer = document.querySelector('.w-full.lg\\:w-1\\/4.mt-8.lg\\:mt-0');
            
            if (!panierContainer) return;
            
            if (data.count === 0) {
                // Si le panier est vide, afficher le message "panier vide"
                panierContainer.innerHTML = `
                <div class="bg-white border border-gray-200 rounded-xl shadow-lg p-6 sticky top-24 overflow-hidden">
                    <!-- Motif décoratif en arrière-plan -->
                    <div class="absolute inset-0 pointer-events-none opacity-5 bg-[url('https://images.unsplash.com/photo-1555507036-ab1f4038808a?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1026&q=80')] bg-cover bg-center"></div>
                    
                    <!-- En-tête du panier amélioré -->
                    <div class="flex items-center border-b border-gray-200 pb-4 mb-6 relative">
                        <div class="absolute left-0 -top-2 opacity-10 text-2xl text-blue-800">
                            <i class="fas fa-hamburger"></i>
                        </div>
                        <div class="absolute right-0 -top-2 opacity-10 text-2xl text-blue-800">
                            <i class="fas fa-pizza-slice"></i>
                        </div>
                        <div class="flex items-center justify-between w-full">
                            <h2 class="text-2xl font-serif font-bold text-blue-800 flex items-center">
                                <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center mr-2 shadow">
                                    <i class="fas fa-receipt text-white"></i>
                                </div>
                                Votre Panier
                            </h2>
                            <span class="bg-blue-600 text-white text-sm font-bold px-4 py-1.5 rounded-full shadow-md flex items-center">
                                <i class="fas fa-utensils mr-2"></i>
                                <span class="cart-count">0</span> plats
                            </span>
                        </div>
                    </div>
                    
                    <!-- Panier vide amélioré -->
                    <div class="text-center py-10 border-2 border-dashed border-gray-300 rounded-lg relative">
                        <!-- Illustration vide stylisée -->
                        <div class="relative inline-block mb-6">
                            <div class="w-20 h-20 bg-blue-100 rounded-full flex items-center justify-center mx-auto">
                                <i class="fas fa-utensils text-4xl text-blue-500"></i>
                            </div>
                            <div class="absolute -top-2 -right-2 w-8 h-8 bg-white rounded-full flex items-center justify-center border-2 border-gray-300">
                                <i class="fas fa-times text-blue-500"></i>
                            </div>
                        </div>
                        
                        <h4 class="text-gray-800 font-medium font-serif text-xl mb-2">Votre panier est vide</h4>
                        <p class="text-gray-600 mb-5 text-sm">Ajoutez des plats pour commencer votre festin !</p>
                        
                        <!-- Suggestion -->
                        <div class="bg-white p-3 rounded-lg border border-gray-200 shadow-sm max-w-xs mx-auto">
                            <p class="text-gray-700 font-medium mb-1 text-sm">Suggestions:</p>
                            <p class="text-blue-600 text-xs mb-1">• Nos entrées pour commencer</p>
                            <p class="text-blue-600 text-xs mb-1">• Des plats goûteux et savoureux</p>
                            <p class="text-blue-600 text-xs">• Des desserts pour finir en douceur</p>
                        </div>
                    </div>
                </div>`;
            } else {
                // Si le panier contient des éléments, le reconstruire complètement
                let cartItemsHTML = '';
                let total = 0;
                
                Object.entries(data.items).forEach(([id, item]) => {
                    const itemTotal = item.price * item.quantity;
                    total += itemTotal;
                    
                    cartItemsHTML += `
                        <div class="py-3 flex justify-between hover:bg-gray-50 transition rounded-lg px-2">
                            <div>
                                <p class="font-medium text-gray-900 font-serif">${item.name}</p>
                                <p class="text-sm text-gray-600 flex items-center">
                                    <span class="inline-block bg-blue-100 text-blue-800 px-2 py-0.5 rounded-full text-xs mr-2">
                                        ${item.quantity}
                                    </span> 
                                    x ${Number(item.price).toFixed(2)} €
                                </p>
                            </div>
                            <div class="flex items-center">
                                <span class="font-medium text-blue-800 mr-3">${Number(itemTotal).toFixed(2)} €</span>
                                <form method="POST" action="/cart/remove/${id}" class="remove-from-cart-form">
                                    <input type="hidden" name="_token" value="${document.querySelector('meta[name="csrf-token"]').getAttribute('content')}">
                                    <button type="submit" class="text-red-500 hover:text-red-700 bg-white h-6 w-6 rounded-full flex items-center justify-center shadow-sm hover:shadow transition">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    `;
                });
                
                const vatAmount = total * 0.1;
                const totalWithDelivery = total + 2.99;
                
                panierContainer.innerHTML = `
                <div class="bg-white border border-gray-200 rounded-xl shadow-lg p-6 sticky top-24 overflow-hidden">
                    <!-- Motif décoratif en arrière-plan -->
                    <div class="absolute inset-0 pointer-events-none opacity-5 bg-[url('https://images.unsplash.com/photo-1555507036-ab1f4038808a?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1026&q=80')] bg-cover bg-center"></div>
                    
                    <!-- En-tête du panier amélioré -->
                    <div class="flex items-center border-b border-gray-200 pb-4 mb-6 relative">
                        <div class="absolute left-0 -top-2 opacity-10 text-2xl text-blue-800">
                            <i class="fas fa-hamburger"></i>
                        </div>
                        <div class="absolute right-0 -top-2 opacity-10 text-2xl text-blue-800">
                            <i class="fas fa-pizza-slice"></i>
                        </div>
                        <div class="flex items-center justify-between w-full">
                            <h2 class="text-2xl font-serif font-bold text-blue-800 flex items-center">
                                <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center mr-2 shadow">
                                    <i class="fas fa-receipt text-white"></i>
                                </div>
                                Votre Panier
                            </h2>
                            <span class="bg-blue-600 text-white text-sm font-bold px-4 py-1.5 rounded-full shadow-md flex items-center">
                                <i class="fas fa-utensils mr-2"></i>
                                <span class="cart-count">${data.count}</span> plats
                            </span>
                        </div>
                    </div>
                    
                    <!-- Système d'étapes -->
                    <div x-data="{ step: 1 }" class="relative">
                        <!-- Indicateur d'étapes -->
                        <div class="flex justify-between mb-6">
                            <button 
                                @click="step = 1" 
                                :class="step === 1 ? 'text-blue-600 font-bold border-b-2 border-blue-600' : 'text-gray-400 hover:text-gray-600'"
                                class="flex flex-col items-center pb-2 px-4 transition-all duration-300 flex-1"
                            >
                                <i class="fas fa-shopping-cart mb-1"></i>
                                <span class="text-sm">Panier</span>
                            </button>
                            
                            <button 
                                @click="step = 2" 
                                :class="step === 2 ? 'text-blue-600 font-bold border-b-2 border-blue-600' : 'text-gray-400 hover:text-gray-600'"
                                class="flex flex-col items-center pb-2 px-4 transition-all duration-300 flex-1"
                            >
                                <i class="fas fa-map-marker-alt mb-1"></i>
                                <span class="text-sm">Livraison</span>
                            </button>
                        </div>
                        
                        <!-- Étape 1: Panier -->
                        <div x-show="step === 1" class="transition-all duration-300">
                            <div class="divide-y divide-gray-100 mb-6 relative">
                                ${cartItemsHTML}
                            </div>
                            
                            <!-- Récapitulatif du panier stylisé -->
                            <div class="bg-gray-50 border border-gray-200 p-5 rounded-lg mb-6 shadow-inner relative">
                                <!-- Petit détail graphique -->
                                <div class="absolute top-2 right-2 text-blue-200 opacity-50">
                                    <i class="fas fa-receipt text-xl"></i>
                                </div>
                                
                                <div class="flex justify-between mb-3 text-sm">
                                    <span class="text-gray-600">Sous-total</span>
                                    <span class="font-medium text-gray-800">${Number(total).toFixed(2)} €</span>
                                </div>
                                <div class="flex justify-between mb-3 text-sm">
                                    <span class="text-gray-600">Livraison</span>
                                    <span class="font-medium text-gray-800">2.99 €</span>
                                </div>
                                <div class="flex justify-between mb-2 text-sm">
                                    <span class="text-gray-600">TVA (10%)</span>
                                    <span class="font-medium text-gray-800">${Number(vatAmount).toFixed(2)} €</span>
                                </div>
                                <div class="flex justify-between font-bold text-lg border-t border-dashed border-gray-200 pt-3 mt-3">
                                    <span class="text-gray-900 font-serif">Total à payer</span>
                                    <span class="text-blue-600">${Number(totalWithDelivery).toFixed(2)} €</span>
                                </div>
                            </div>
                            
                            <!-- Bouton pour passer à l'étape suivante -->
                            <button 
                                @click="step = 2" 
                                class="w-full bg-blue-600 hover:bg-blue-700 text-white text-center font-bold py-3 px-4 rounded-lg shadow-md transition duration-300 flex items-center justify-center"
                            >
                                <i class="fas fa-arrow-right mr-2"></i> Passer à la livraison
                            </button>
                        </div>
                        
                        <!-- Étape 2: Formulaire de livraison -->
                        <div x-show="step === 2" class="transition-all duration-300">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4 border-b border-gray-200 pb-2">Informations de livraison</h3>
                            
                            <form method="POST" action="/payment/checkout">
                                <input type="hidden" name="_token" value="${document.querySelector('meta[name="csrf-token"]').getAttribute('content')}">
                                
                                <!-- Champs de coordonnées de livraison -->
                                <div class="space-y-3 mb-5">
                                    <div>
                                        <label for="first_name" class="block text-sm font-medium text-gray-700 mb-1">Prénom</label>
                                        <input type="text" name="first_name" id="first_name" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                                    </div>
                                    
                                    <div>
                                        <label for="last_name" class="block text-sm font-medium text-gray-700 mb-1">Nom</label>
                                        <input type="text" name="last_name" id="last_name" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                                    </div>
                                    
                                    <div>
                                        <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Adresse</label>
                                        <input type="text" name="address" id="address" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                                    </div>
                                    
                                    <div>
                                        <label for="phone_number" class="block text-sm font-medium text-gray-700 mb-1">Téléphone</label>
                                        <input type="tel" name="phone_number" id="phone_number" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                                    </div>
                                </div>
                                
                                <div class="flex space-x-3">
                                    <!-- Bouton retour -->
                                    <button 
                                        type="button"
                                        @click="step = 1" 
                                        class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 text-center font-bold py-3 px-4 rounded-lg shadow-md transition duration-300 flex items-center justify-center"
                                    >
                                        <i class="fas fa-arrow-left mr-2"></i> Retour
                                    </button>
                                    
                                    <!-- Bouton de commande -->
                                    <button 
                                        type="submit" 
                                        class="flex-1 bg-blue-600 hover:bg-blue-700 text-white text-center font-bold py-3 px-4 rounded-lg shadow-md transition duration-300 flex items-center justify-center"
                                    >
                                        <i class="fas fa-shopping-cart mr-2"></i> Commander
                                    </button>
                                </div>
                            </form>
                            
                            <!-- Récapitulatif du total au bas de l'étape 2 -->
                            <div class="mt-6 border-t border-gray-200 pt-4">
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-600">Total à payer :</span>
                                    <span class="font-bold text-blue-600">${Number(totalWithDelivery).toFixed(2)} €</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>`;
                
                // Mettre en place les écouteurs d'événements pour les boutons de suppression
                setTimeout(() => {
                    setupRemoveButtons();
                }, 100);
            }
        }
        
        // Fonction pour mettre à jour l'affichage du panier
        function updateCartDisplay(data) {
            // Trouver les conteneurs du panier
            const cartContentEl = document.querySelector('[x-show="step === 1"]');
            const emptyCartEl = document.querySelector('.text-center.py-10.border-2.border-dashed');
            const cartItemsEl = document.querySelector('.divide-y.divide-gray-100.mb-6');
            const cartTotalEl = document.querySelector('.bg-gray-50.border.border-gray-200.p-5.rounded-lg.mb-6');
            const cartStepsEl = document.querySelector('[x-data="{ step: 1 }"]');
            
            // Si le panier est vide
            if (data.count === 0) {
                if (cartStepsEl) {
                    // Remplacer tout le contenu par le message de panier vide
                    const emptyCartHTML = `
                        <div class="text-center py-10 border-2 border-dashed border-gray-300 rounded-lg relative">
                            <div class="relative inline-block mb-6">
                                <div class="w-20 h-20 bg-blue-100 rounded-full flex items-center justify-center mx-auto">
                                    <i class="fas fa-utensils text-4xl text-blue-500"></i>
                                </div>
                                <div class="absolute -top-2 -right-2 w-8 h-8 bg-white rounded-full flex items-center justify-center border-2 border-gray-300">
                                    <i class="fas fa-times text-blue-500"></i>
                                </div>
                            </div>
                            
                            <h4 class="text-gray-800 font-medium font-serif text-xl mb-2">Votre panier est vide</h4>
                            <p class="text-gray-600 mb-5 text-sm">Ajoutez des plats pour commencer votre festin !</p>
                            
                            <div class="bg-white p-3 rounded-lg border border-gray-200 shadow-sm max-w-xs mx-auto">
                                <p class="text-gray-700 font-medium mb-1 text-sm">Suggestions:</p>
                                <p class="text-blue-600 text-xs mb-1">• Nos entrées pour commencer</p>
                                <p class="text-blue-600 text-xs mb-1">• Des plats goûteux et savoureux</p>
                                <p class="text-blue-600 text-xs">• Des desserts pour finir en douceur</p>
                            </div>
                        </div>
                    `;
                    cartStepsEl.innerHTML = emptyCartHTML;
                }
            } else {
                // Si le panier n'est pas vide et que nous sommes dans l'étape 1 (vue du panier)
                if (cartItemsEl) {
                    // Construire le HTML pour les éléments du panier
                    let cartItemsHTML = '';
                    let total = 0;
                    
                    Object.entries(data.items).forEach(([id, item]) => {
                        const itemTotal = item.price * item.quantity;
                        total += itemTotal;
                        
                        cartItemsHTML += `
                            <div class="py-3 flex justify-between hover:bg-gray-50 transition rounded-lg px-2">
                                <div>
                                    <p class="font-medium text-gray-900 font-serif">${item.name}</p>
                                    <p class="text-sm text-gray-600 flex items-center">
                                        <span class="inline-block bg-blue-100 text-blue-800 px-2 py-0.5 rounded-full text-xs mr-2">
                                            ${item.quantity}
                                        </span> 
                                        x ${Number(item.price).toFixed(2)} €
                                    </p>
                                </div>
                                <div class="flex items-center">
                                    <span class="font-medium text-blue-800 mr-3">${Number(itemTotal).toFixed(2)} €</span>
                                    <form method="POST" action="/cart/remove/${id}" class="remove-from-cart-form">
                                        <input type="hidden" name="_token" value="${document.querySelector('meta[name="csrf-token"]').getAttribute('content')}">
                                        <button type="submit" class="text-red-500 hover:text-red-700 bg-white h-6 w-6 rounded-full flex items-center justify-center shadow-sm hover:shadow transition">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        `;
                    });
                    
                    // Mettre à jour le contenu des éléments du panier
                    cartItemsEl.innerHTML = cartItemsHTML;
                    
                    // Mettre à jour le total affiché
                    if (cartTotalEl) {
                        const totalWithDelivery = total + 2.99;
                        const totalHTML = `
                            <div class="absolute top-2 right-2 text-blue-200 opacity-50">
                                <i class="fas fa-receipt text-xl"></i>
                            </div>
                            
                            <div class="flex justify-between mb-3 text-sm">
                                <span class="text-gray-600">Sous-total</span>
                                <span class="font-medium text-gray-800">${Number(total).toFixed(2)} €</span>
                            </div>
                            <div class="flex justify-between mb-3 text-sm">
                                <span class="text-gray-600">Livraison</span>
                                <span class="font-medium text-gray-800">2.99 €</span>
                            </div>
                            <div class="flex justify-between mb-2 text-sm">
                                <span class="text-gray-600">TVA (10%)</span>
                                <span class="font-medium text-gray-800">${Number(total * 0.1).toFixed(2)} €</span>
                            </div>
                            <div class="flex justify-between font-bold text-lg border-t border-dashed border-gray-200 pt-3 mt-3">
                                <span class="text-gray-900 font-serif">Total à payer</span>
                                <span class="text-blue-600">${Number(totalWithDelivery).toFixed(2)} €</span>
                            </div>
                        `;
                        cartTotalEl.innerHTML = totalHTML;
                    }
                    
                    // Ajouter des écouteurs d'événements aux nouveaux boutons de suppression
                    setupRemoveButtons();
                }
            }
            
            // Mettre à jour le nombre d'articles dans l'en-tête du panier
            const cartItemCountElement = document.querySelector('.bg-blue-600.text-white.text-sm.font-bold.px-4.py-1\\.5.rounded-full');
            if (cartItemCountElement) {
                cartItemCountElement.innerHTML = `
                    <i class="fas fa-utensils mr-2"></i>
                    ${data.count} plats
                `;
            }
        }
        
        // Fonction pour configurer les écouteurs des boutons de suppression
        function setupRemoveButtons() {
            const removeBtns = document.querySelectorAll('.remove-from-cart-form');
            
            removeBtns.forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    const formData = new FormData(this);
                    const url = this.getAttribute('action');
                    
                    fetch(url, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        // Mettre à jour le panier
                        updateCartItems(true);
                    })
                    .catch(error => console.error('Erreur:', error));
                });
            });
        }
        
        // Mettre à jour le panier au chargement de la page
        updateCartItems(true);
    });
</script>

<style>
    @keyframes fadeInOut {
        0% { opacity: 0; transform: translateY(-20px); }
        10% { opacity: 1; transform: translateY(0); }
        90% { opacity: 1; transform: translateY(0); }
        100% { opacity: 0; transform: translateY(-20px); }
    }
    
    .animate-fade-in-out {
        animation: fadeInOut 2s ease-in-out;
    }
</style>
@endpush
@endsection