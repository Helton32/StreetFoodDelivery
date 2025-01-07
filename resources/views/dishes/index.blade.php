@extends('layouts.app')

@section('header')
<header class="bg-white dark:bg-gray-800 shadow-lg py-4">
    <div class="max-w-7xl mx-auto px-6 flex justify-between items-center">
        <h1 class="text-xl font-semibold text-gray-900 dark:text-white">Menu StreetFood</h1>
        <a href="{{ route('cart') }}" class="text-xl text-gray-600 hover:text-gray-800 dark:text-gray-300 dark:hover:text-white">
            <i class="fas fa-shopping-cart"></i>
        </a>
    </div>
</header>
@endsection

@section('content')
<div class="flex flex-wrap lg:flex-nowrap">
    <!-- Contenu principal -->
    <div class="w-full lg:w-3/4 p-4">
        <!-- Filtre par catégorie -->
        <div class="mb-6 p-4 bg-gray-100 dark:bg-gray-700 rounded-lg shadow-md">
            <form method="GET" action="{{ route('home') }}" id="category-form" class="flex space-x-4">
                <div>
                    <label class="inline-flex items-center cursor-pointer text-gray-800 dark:text-white">
                        <input type="radio" name="category" value="" 
                            {{ request('category') == '' ? 'checked' : '' }} class="hidden">
                        <span class="ml-2">Toutes les catégories</span>
                    </label>
                </div>
                @foreach($categories as $category)
                    <div>
                        <label class="inline-flex items-center cursor-pointer text-gray-800 dark:text-white">
                            <input type="radio" name="category" value="{{ $category->id }}" 
                                {{ request('category') == $category->id ? 'checked' : '' }} class="hidden">
                            <span class="ml-2">{{ $category->name }}</span>
                        </label>
                    </div>
                @endforeach
            </form>
        </div>

        <!-- Script pour soumettre automatiquement le formulaire -->
        <script>
            function submitCategoryForm(categoryId) {
                const form = document.getElementById('category-form');
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'category';
                input.value = categoryId;
                form.appendChild(input);
                form.submit();
            }
        </script>

        <!-- Grille des plats -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
            @foreach ($dishes as $dish)
                <div class="card rounded-lg overflow-hidden shadow-md transition-transform transform hover:scale-105 duration-300">
                    <img src="{{ $dish->image }}" class="card-img-top w-full h-56 object-cover" alt="{{ $dish->name }}">
                    <div class="card-body p-4">
                        <h5 class="card-title text-lg font-semibold text-gray-900 dark:text-white">{{ $dish->name }}</h5>
                        <p class="card-text text-gray-700 dark:text-gray-300">{{ $dish->description }}</p>
                        <p class="card-text font-bold text-gray-900 dark:text-gray-100">{{ $dish->price }} €</p>
                        <form method="POST" action="{{ route('cart.add', $dish->id) }}" class="mt-4">
                            @csrf
                            <input type="number" name="quantity" value="1" min="1" class="form-control mb-2 rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                            <button class="btn bg-blue-600 text-white w-full py-2 rounded-lg hover:bg-blue-700 transition duration-300">Ajouter au panier</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-4">
            {{ $dishes->links() }}
        </div>
    </div>

    <!-- Vue du panier -->
    <div class="w-full lg:w-1/4 p-6 bg-gray-50 dark:bg-gray-700 shadow-lg rounded-lg">
        <h2 class="text-lg font-semibold mb-4 text-gray-900 dark:text-white">Votre Panier</h2>
        @if ($cart && count($cart) > 0)
            <table class="table-auto w-full mb-4 text-gray-900 dark:text-white">
                <thead>
                    <tr>
                        <th class="text-left">Plat</th>
                        <th class="text-left">Quantité</th>
                        <th class="text-left">Prix</th>
                        <th class="text-left"></th> <!-- Colonne pour la croix -->
                    </tr>
                </thead>
                <tbody>
                    @foreach ($cart as $id => $item)
                        <tr>
                            <td>{{ $item['name'] }}</td>
                            <td>{{ $item['quantity'] }}</td>
                            <td>{{ number_format($item['price'] * $item['quantity'], 2) }} €</td>
                            <td>
                                <!-- Formulaire pour retirer un élément -->
                                <form method="POST" action="{{ route('orders.removeFromCart', $id) }}" class="inline-block">
                                    @csrf
                                    <button type="submit" class="text-red-500 hover:text-red-700">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="flex flex-col space-y-2">
                <form action="{{ route('payment.checkout') }}" method="POST" class="bg-white shadow-lg rounded-lg p-6 space-y-4">
                    @csrf
                    <h4 class="text-2xl font-semibold">Informations du Client</h4>
            
                    <div class="mb-4">
                        <label for="first_name" class="block text-lg font-medium text-gray-700">Prénom</label>
                        <input type="text" id="first_name" name="first_name" class="mt-1 block w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" required>
                    </div>
            
                    <div class="mb-4">
                        <label for="last_name" class="block text-lg font-medium text-gray-700">Nom</label>
                        <input type="text" id="last_name" name="last_name" class="mt-1 block w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" required>
                    </div>
            
                    <div class="mb-4">
                        <label for="address" class="block text-lg font-medium text-gray-700">Adresse</label>
                        <input type="text" id="address" name="address" class="mt-1 block w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" required>
                    </div>
            
                    <div class="mb-4">
                        <label for="phone_number" class="block text-lg font-medium text-gray-700">Numéro de téléphone</label>
                        <input type="text" id="phone_number" name="phone_number" class="mt-1 block w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" required>
                    </div>
            
                <!-- Bouton Valider la commande -->
                <form method="POST" action="{{ route('payment.checkout') }}">
                    @csrf
                    <button class="btn bg-green-600 text-white w-full py-2 rounded-lg hover:bg-green-700 transition duration-300">Valider la commande</button>
                </form>
            </div>
        @else
            <p class="text-gray-500 dark:text-gray-400">Votre panier est vide.</p>
        @endif
    </div>
</div>
@endsection
