@extends('layouts.app')

@section('content')
<div class="container mx-auto py-6">
    <h1 class="text-3xl font-semibold mb-6 text-center font-serif text-secondary-color">Votre Panier</h1>

    @if ($cart && count($cart) > 0)
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Liste des produits du panier -->
            <div class="lg:col-span-2 overflow-hidden">
                <div class="bg-white rounded-lg shadow-md">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produit</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Prix</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantité</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @php
                                    $totalPrice = 0;
                                    $totalQuantity = 0;
                                @endphp
                                @foreach ($cart as $id => $item)
                                    @php
                                        $itemTotal = $item['price'] * $item['quantity'];
                                        $totalPrice += $itemTotal;
                                        $totalQuantity += $item['quantity'];
                                    @endphp
                                    <tr class="hover:bg-gray-50 transition">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="h-16 w-16 flex-shrink-0 bg-gray-100 rounded-md overflow-hidden">
                                                    <img class="h-16 w-16 object-cover" src="{{ $item['image'] }}" alt="{{ $item['name'] }}">
                                                </div>
                                                <div class="ml-4">
                                                    <div class="text-sm font-medium text-gray-900">{{ $item['name'] }}</div>
                                                    @if(isset($item['is_formation']) && $item['is_formation'])
                                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-primary-color bg-opacity-10 text-primary-color">
                                                            Formation
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">{{ number_format($item['price'], 2) }} €</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center border border-gray-300 rounded-md w-24">
                                                <button type="button" class="quantity-btn minus px-2 py-1 bg-gray-100 text-gray-600" data-id="{{ $id }}">-</button>
                                                <input type="number" value="{{ $item['quantity'] }}" min="1" max="10" class="w-12 text-center border-none focus:ring-0 bg-white text-gray-700" data-id="{{ $id }}" readonly>
                                                <button type="button" class="quantity-btn plus px-2 py-1 bg-gray-100 text-gray-600" data-id="{{ $id }}">+</button>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">{{ number_format($itemTotal, 2) }} €</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <form method="POST" action="{{ route('orders.removeFromCart', $id) }}" class="inline-block">
                                                @csrf
                                                <button type="submit" class="text-red-500 hover:text-red-700 transition">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="px-6 py-4 bg-gray-50 flex justify-between items-center">
                        <a href="{{ route('home') }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 focus:outline-none">
                            <i class="fas fa-chevron-left mr-2"></i> Continuer les achats
                        </a>
                        <a href="{{ route('cart.clear') }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-red-700 bg-white border border-red-300 rounded-md hover:bg-red-50 focus:outline-none" onclick="return confirm('Êtes-vous sûr de vouloir vider votre panier?');">
                            <i class="fas fa-trash mr-2"></i> Vider le panier
                        </a>
                    </div>
                </div>
            </div>

            <!-- Récapitulatif et checkout -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-xl font-semibold mb-6 text-gray-800 font-serif">Récapitulatif</h2>
                    
                    <div class="space-y-4 mb-6">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Sous-total</span>
                            <span class="font-medium text-gray-800">{{ number_format($totalPrice, 2) }} €</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Frais de livraison</span>
                            <span class="font-medium text-gray-800">2.99 €</span>
                        </div>
                        @php
                            $hasFraisDossier = false;
                            foreach ($cart as $item) {
                                if (isset($item['is_formation']) && $item['is_formation']) {
                                    $hasFraisDossier = true;
                                    break;
                                }
                            }
                        @endphp
                        @if($hasFraisDossier)
                        <div class="flex justify-between">
                            <span class="text-gray-600">Frais de dossier</span>
                            <span class="font-medium text-gray-800">25.00 €</span>
                        </div>
                        @endif
                        <div class="border-t border-gray-200 pt-4 flex justify-between">
                            <span class="text-lg font-bold text-gray-800">Total</span>
                            <span class="text-lg font-bold text-primary-color">
                                {{ number_format($totalPrice + 2.99 + ($hasFraisDossier ? 25 : 0), 2) }} €
                            </span>
                        </div>
                    </div>
                    
                    <form method="POST" action="{{ route('payment.checkout') }}" class="space-y-6">
                        @csrf
                        <div>
                            <h3 class="text-lg font-semibold mb-4 text-gray-800 font-serif">Informations de livraison</h3>
                            <div class="space-y-4">
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label for="first_name" class="block text-sm font-medium text-gray-700 mb-1">Prénom</label>
                                        <input type="text" id="first_name" name="first_name" required
                                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-color focus:border-primary-color">
                                    </div>
                                    <div>
                                        <label for="last_name" class="block text-sm font-medium text-gray-700 mb-1">Nom</label>
                                        <input type="text" id="last_name" name="last_name" required
                                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-color focus:border-primary-color">
                                    </div>
                                </div>
                                <div>
                                    <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Adresse</label>
                                    <input type="text" id="address" name="address" required
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-color focus:border-primary-color">
                                </div>
                                <div>
                                    <label for="phone_number" class="block text-sm font-medium text-gray-700 mb-1">Numéro de téléphone</label>
                                    <input type="tel" id="phone_number" name="phone_number" required
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-color focus:border-primary-color">
                                </div>
                            </div>
                        </div>
                        
                        <button type="submit" class="w-full bg-primary-color hover:bg-accent-color text-white font-bold py-3 px-4 rounded-lg transition flex items-center justify-center">
                            <i class="fas fa-credit-card mr-2"></i> Procéder au paiement
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @else
        <div class="bg-white rounded-lg shadow-md p-12 text-center max-w-2xl mx-auto">
            <div class="flex flex-col items-center">
                <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mb-6">
                    <i class="fas fa-shopping-cart text-3xl text-gray-400"></i>
                </div>
                <h2 class="text-2xl font-bold text-gray-800 mb-4 font-serif">Votre panier est vide</h2>
                <p class="text-gray-600 mb-8">Il semble que vous n'ayez pas encore ajouté d'articles à votre panier.</p>
                <div class="space-x-4">
                    <a href="{{ route('home') }}" class="inline-flex items-center px-6 py-3 text-base font-medium text-white bg-primary-color border border-transparent rounded-md shadow-sm hover:bg-accent-color focus:outline-none">
                        <i class="fas fa-home mr-2"></i> Retour à l'accueil
                    </a>
                    <a href="{{ route('shop.index') }}" class="inline-flex items-center px-6 py-3 text-base font-medium text-primary-color bg-white border border-primary-color rounded-md shadow-sm hover:bg-gray-50 focus:outline-none">
                        <i class="fas fa-shopping-bag mr-2"></i> Voir la boutique
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Gestion des boutons +/- pour la quantité
        const minusBtns = document.querySelectorAll('.quantity-btn.minus');
        const plusBtns = document.querySelectorAll('.quantity-btn.plus');
        
        minusBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                const input = this.parentNode.querySelector('input[type="number"]');
                const id = input.dataset.id;
                const value = parseInt(input.value);
                
                if (value > 1) {
                    const newValue = value - 1;
                    input.value = newValue;
                    updateCartQuantity(id, newValue);
                }
            });
        });
        
        plusBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                const input = this.parentNode.querySelector('input[type="number"]');
                const id = input.dataset.id;
                const value = parseInt(input.value);
                
                if (value < 10) {
                    const newValue = value + 1;
                    input.value = newValue;
                    updateCartQuantity(id, newValue);
                }
            });
        });
        
        // Fonction pour mettre à jour la quantité via AJAX
        function updateCartQuantity(id, quantity) {
            fetch('{{ route('cart.updateQuantity') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    id: id,
                    quantity: quantity
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Mettre à jour les totaux sur la page
                    location.reload(); // Solution simple pour rafraîchir les totaux
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
            });
        }
    });
</script>
@endpush

<style>
:root {
  --primary-color: #c6a47e;
  --secondary-color: #3a3a3a;
  --accent-color: #d9bea3;
}

.bg-primary-color {
  background-color: var(--primary-color);
}

.text-primary-color {
  color: var(--primary-color);
}

.text-secondary-color {
  color: var(--secondary-color);
}

.border-primary-color {
  border-color: var(--primary-color);
}

.hover\:bg-accent-color:hover {
  background-color: var(--accent-color);
}

.focus\:ring-primary-color:focus {
  --tw-ring-color: var(--primary-color);
}

.focus\:border-primary-color:focus {
  border-color: var(--primary-color);
}

.font-serif {
  font-family: 'Playfair Display', serif;
}
</style>
@endsection