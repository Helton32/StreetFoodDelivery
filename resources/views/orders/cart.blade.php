@extends('layouts.main')

@section('content')
<div class="container mx-auto">
    <h1 class="text-3xl font-bold mb-8 text-gray-800 dark:text-white">Votre Panier</h1>

    @if ($cart && count($cart) > 0)
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Tableau des produits du panier -->
            <div class="w-full lg:w-2/3">
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Produit</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Prix</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Quantité</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Total</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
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
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="h-16 w-16 flex-shrink-0">
                                                    <img class="h-16 w-16 rounded-md object-cover" src="{{ $item['image'] }}" alt="{{ $item['name'] }}">
                                                </div>
                                                <div class="ml-4">
                                                    <div class="text-sm font-medium text-gray-900 dark:text-white">{{ $item['name'] }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900 dark:text-white">{{ number_format($item['price'], 2) }} €</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center border border-gray-300 dark:border-gray-600 rounded-md w-24">
                                                <button type="button" class="quantity-btn minus px-2 py-1 bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300" data-id="{{ $id }}">-</button>
                                                <input type="number" value="{{ $item['quantity'] }}" min="1" max="10" class="w-12 text-center border-none focus:ring-0 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300" data-id="{{ $id }}" readonly>
                                                <button type="button" class="quantity-btn plus px-2 py-1 bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300" data-id="{{ $id }}">+</button>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900 dark:text-white">{{ number_format($itemTotal, 2) }} €</div>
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
                    <div class="px-6 py-4 bg-gray-50 dark:bg-gray-700 flex justify-between items-center">
                        <a href="{{ route('home') }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-md hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none">
                            <i class="fas fa-chevron-left mr-2"></i> Continuer les achats
                        </a>
                        <form method="POST" action="{{ route('orders.clearCart') }}" class="inline-block">
                            @csrf
                            <button type="submit" class="inline-flex items-center px-4 py-2 text-sm font-medium text-red-700 bg-white dark:bg-gray-800 border border-red-300 rounded-md hover:bg-red-50 dark:hover:bg-gray-700 focus:outline-none">
                                <i class="fas fa-trash mr-2"></i> Vider le panier
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Récapitulatif et checkout -->
            <div class="w-full lg:w-1/3 mt-8 lg:mt-0">
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
                    <h2 class="text-xl font-bold mb-6 text-gray-800 dark:text-white">Récapitulatif</h2>
                    
                    <div class="space-y-4 mb-6">
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-400">Sous-total</span>
                            <span class="font-medium text-gray-800 dark:text-white">{{ number_format($totalPrice, 2) }} €</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-400">Frais de livraison</span>
                            <span class="font-medium text-gray-800 dark:text-white">2.99 €</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-400">TVA (20%)</span>
                            <span class="font-medium text-gray-800 dark:text-white">{{ number_format($totalPrice * 0.2, 2) }} €</span>
                        </div>
                        <div class="border-t border-gray-200 dark:border-gray-700 pt-4 flex justify-between">
                            <span class="text-lg font-bold text-gray-800 dark:text-white">Total</span>
                            <span class="text-lg font-bold text-orange-500">{{ number_format($totalPrice + 2.99, 2) }} €</span>
                        </div>
                    </div>
                    
                    <form method="POST" action="{{ route('payment.checkout') }}" class="space-y-6">
                        @csrf
                        <div>
                            <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-white">Informations de livraison</h3>
                            <div class="space-y-4">
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label for="first_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Prénom</label>
                                        <input type="text" id="first_name" name="first_name" required
                                            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-orange-500 focus:border-orange-500 dark:bg-gray-700 dark:text-white">
                                    </div>
                                    <div>
                                        <label for="last_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nom</label>
                                        <input type="text" id="last_name" name="last_name" required
                                            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-orange-500 focus:border-orange-500 dark:bg-gray-700 dark:text-white">
                                    </div>
                                </div>
                                <div>
                                    <label for="address" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Adresse</label>
                                    <input type="text" id="address" name="address" required
                                        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-orange-500 focus:border-orange-500 dark:bg-gray-700 dark:text-white">
                                </div>
                                <div>
                                    <label for="phone_number" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Numéro de téléphone</label>
                                    <input type="tel" id="phone_number" name="phone_number" required
                                        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-orange-500 focus:border-orange-500 dark:bg-gray-700 dark:text-white">
                                </div>
                            </div>
                        </div>
                        
                        <button type="submit" class="w-full bg-orange-500 hover:bg-orange-600 text-white font-bold py-3 px-4 rounded-lg transition flex items-center justify-center">
                            <i class="fas fa-credit-card mr-2"></i> Procéder au paiement
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @else
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-12 text-center">
            <div class="flex flex-col items-center">
                <i class="fas fa-shopping-cart text-6xl text-gray-300 dark:text-gray-600 mb-6"></i>
                <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-4">Votre panier est vide</h2>
                <p class="text-gray-600 dark:text-gray-400 mb-8">Il semble que vous n'ayez pas encore ajouté d'articles à votre panier.</p>
                <a href="{{ route('home') }}" class="inline-flex items-center px-6 py-3 text-base font-medium text-white bg-orange-500 border border-transparent rounded-md shadow-sm hover:bg-orange-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500">
                    <i class="fas fa-utensils mr-2"></i> Découvrir notre menu
                </a>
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
                const value = parseInt(input.value);
                if (value > 1) {
                    input.value = value - 1;
                    // Ici, vous pouvez ajouter du code pour mettre à jour le panier via AJAX
                }
            });
        });
        
        plusBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                const input = this.parentNode.querySelector('input[type="number"]');
                const value = parseInt(input.value);
                if (value < 10) {
                    input.value = value + 1;
                    // Ici, vous pouvez ajouter du code pour mettre à jour le panier via AJAX
                }
            });
        });
    });
</script>
@endpush
@endsection
