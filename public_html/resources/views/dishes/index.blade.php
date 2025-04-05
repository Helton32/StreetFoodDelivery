@extends('layouts.main')

@section('content')
<div class="flex flex-col lg:flex-row">
    <!-- Contenu principal -->
    <div class="w-full lg:w-3/4 lg:pr-6">
        <h1 class="text-3xl font-bold text-gray-800 dark:text-white mb-6">Notre Menu</h1>
        
        <!-- Filtre par catégorie -->
        <div class="mb-8 p-4 bg-white dark:bg-gray-800 rounded-lg shadow">
            <h2 class="text-xl font-semibold mb-4 text-gray-800 dark:text-white">Catégories</h2>
            <div class="flex flex-wrap gap-4">
                <form method="GET" action="{{ route('home') }}" id="category-form" class="flex flex-wrap gap-4">
                    <button type="submit" name="category" value="" 
                        class="px-4 py-2 rounded-full {{ request('category') == '' ? 'bg-orange-500 text-white' : 'bg-gray-200 text-gray-700 dark:bg-gray-700 dark:text-gray-300' }} 
                        hover:bg-orange-500 hover:text-white transition">
                        Tous
                    </button>
                    @foreach($categories as $category)
                        <button type="submit" name="category" value="{{ $category->id }}" 
                            class="px-4 py-2 rounded-full {{ request('category') == $category->id ? 'bg-orange-500 text-white' : 'bg-gray-200 text-gray-700 dark:bg-gray-700 dark:text-gray-300' }} 
                            hover:bg-orange-500 hover:text-white transition">
                            {{ $category->name }}
                        </button>
                    @endforeach
                </form>
            </div>
        </div>

        <!-- Grille des plats -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($dishes as $dish)
                <div class="bg-white dark:bg-gray-800 rounded-xl overflow-hidden shadow-lg hover:shadow-xl transition duration-300 border border-gray-200 dark:border-gray-700">
                    <div class="relative h-48 overflow-hidden">
                        <img src="{{ $dish->image }}" class="w-full h-full object-cover transition duration-300 transform hover:scale-110" alt="{{ $dish->name }}">
                        @if($dish->category)
                            <span class="absolute top-0 right-0 bg-orange-500 text-white text-xs font-bold px-3 py-1 rounded-bl-lg">
                                {{ $dish->category->name }}
                            </span>
                        @endif
                    </div>
                    <div class="p-5">
                        <h5 class="text-xl font-bold text-gray-900 dark:text-white mb-2">{{ $dish->name }}</h5>
                        <p class="text-gray-700 dark:text-gray-300 mb-4 h-20 overflow-hidden">{{ $dish->description }}</p>
                        <div class="flex justify-between items-center mb-4">
                            <p class="text-xl font-bold text-orange-500">{{ number_format($dish->price, 2) }} €</p>
                            <div class="flex items-center">
                                <i class="fas fa-star text-yellow-400"></i>
                                <span class="ml-1 text-gray-700 dark:text-gray-300">4.8</span>
                            </div>
                        </div>
                        <form method="POST" action="{{ route('cart.add', $dish->id) }}" class="flex items-center">
                            @csrf
                            <div class="flex items-center border border-gray-300 dark:border-gray-600 rounded-lg overflow-hidden mr-2">
                                <button type="button" class="quantity-btn minus px-3 py-1 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300">-</button>
                                <input type="number" name="quantity" value="1" min="1" max="10" class="w-12 text-center border-none focus:ring-0 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300">
                                <button type="button" class="quantity-btn plus px-3 py-1 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300">+</button>
                            </div>
                            <button type="submit" class="flex-1 bg-orange-500 hover:bg-orange-600 text-white font-medium py-2 px-4 rounded-lg transition">
                                <i class="fas fa-cart-plus mr-2"></i> Ajouter
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-8">
            {{ $dishes->links() }}
        </div>
    </div>

    <!-- Vue du panier (Boîte) -->
    <div class="w-full lg:w-1/4 mt-8 lg:mt-0">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 sticky top-24">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-bold text-gray-800 dark:text-white">Votre Panier</h2>
                <span class="bg-orange-500 text-white text-sm font-bold px-3 py-1 rounded-full">
                    {{ count($cart) }} items
                </span>
            </div>
            
            @if ($cart && count($cart) > 0)
                <div class="divide-y divide-gray-200 dark:divide-gray-700 mb-6">
                    @php 
                        $total = 0;
                    @endphp
                    
                    @foreach ($cart as $id => $item)
                        @php 
                            $itemTotal = $item['price'] * $item['quantity'];
                            $total += $itemTotal;
                        @endphp
                        <div class="py-3 flex justify-between">
                            <div>
                                <p class="font-medium text-gray-800 dark:text-white">{{ $item['name'] }}</p>
                                <p class="text-sm text-gray-500 dark:text-gray-400">{{ $item['quantity'] }} x {{ number_format($item['price'], 2) }} €</p>
                            </div>
                            <div class="flex items-center">
                                <span class="font-medium text-gray-800 dark:text-white mr-3">{{ number_format($itemTotal, 2) }} €</span>
                                <form method="POST" action="{{ route('orders.removeFromCart', $id) }}">
                                    @csrf
                                    <button type="submit" class="text-red-500 hover:text-red-700">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
                
                <div class="bg-gray-100 dark:bg-gray-700 p-4 rounded-lg mb-6">
                    <div class="flex justify-between mb-2">
                        <span class="text-gray-700 dark:text-gray-300">Sous-total</span>
                        <span class="font-medium text-gray-800 dark:text-white">{{ number_format($total, 2) }} €</span>
                    </div>
                    <div class="flex justify-between mb-2">
                        <span class="text-gray-700 dark:text-gray-300">Livraison</span>
                        <span class="font-medium text-gray-800 dark:text-white">2.99 €</span>
                    </div>
                    <div class="flex justify-between font-bold text-lg border-t border-gray-300 dark:border-gray-600 pt-2 mt-2">
                        <span class="text-gray-800 dark:text-white">Total</span>
                        <span class="text-orange-500">{{ number_format($total + 2.99, 2) }} €</span>
                    </div>
                </div>
                
                <a href="{{ route('cart') }}" class="block w-full bg-orange-500 hover:bg-orange-600 text-white text-center font-bold py-3 px-4 rounded-lg transition">
                    Passer la commande
                </a>
            @else
                <div class="text-center py-8">
                    <i class="fas fa-shopping-cart text-4xl text-gray-400 mb-4"></i>
                    <p class="text-gray-500 dark:text-gray-400">Votre panier est vide.</p>
                    <p class="text-gray-500 dark:text-gray-400 mt-2">Ajoutez des plats pour commencer.</p>
                </div>
            @endif
        </div>
    </div>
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
    });
</script>
@endpush
@endsection
