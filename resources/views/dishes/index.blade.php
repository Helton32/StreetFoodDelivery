@extends('layouts.app')

@section('header')
<header class="bg-white dark:bg-gray-800 shadow">
    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 flex justify-between items-center">
        <h1>Menu  StreetFood</h1>
        <!-- Icône du panier -->
        <a href="{{ route('cart') }}" class="text-xl">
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
<div class="mb-4">
    <form method="GET" action="{{ route('home') }}" id="category-form">
        <div class="flex space-x-4">
            <!-- Option Toutes les catégories -->
            <div>
                <label class="inline-flex items-center cursor-pointer" onclick="submitCategoryForm('')">
                    <input type="radio" name="category" value="" 
                           {{ request('category') == '' ? 'checked' : '' }} class="hidden">
                    <span class="ml-2">Toutes les catégories</span>
                </label>
            </div>

            <!-- Options des catégories -->
            @foreach($categories as $category)
                <div>
                    <label class="inline-flex items-center cursor-pointer" onclick="submitCategoryForm('{{ $category->id }}')">
                        <input type="radio" name="category" value="{{ $category->id }}" 
                               {{ request('category') == $category->id ? 'checked' : '' }} class="hidden">
                        <span class="ml-2">{{ $category->name }}</span>
                    </label>
                </div>
            @endforeach
        </div>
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
                <div class="card">
                    <img src="{{ $dish->image }}" class="card-img-top" alt="{{ $dish->name }}">
                    <div class="card-body">
                        <h5 class="card-title">{{ $dish->name }}</h5>
                        <p class="card-text">{{ $dish->description }}</p>
                        <p class="card-text">{{ $dish->price }} €</p>
                        <form method="POST" action="{{ route('cart.add', $dish->id) }}">
                            @csrf
                            <input type="number" name="quantity" value="1" min="1" class="form-control mb-2">
                            <button class="btn btn-primary">Ajouter au panier</button>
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
<div class="w-full lg:w-1/4 p-4 bg-gray-50 dark:bg-gray-700 shadow">
    <h2 class="text-lg font-semibold mb-4">Votre Panier</h2>
    @if ($cart && count($cart) > 0)
        <table class="table-auto w-full mb-4">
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
            <!-- Bouton Valider la commande -->
            <form method="POST" action="{{ route('payment.checkout') }}">
                @csrf
                <button class="btn btn-success w-full">Valider la commande</button>
            </form>
        </div>
    @else
        <p class="text-gray-500">Votre panier est vide.</p>
    @endif
</div>

                
                
            </div>
        
    </div>
</div>
@endsection
