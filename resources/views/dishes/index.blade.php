@vite('resources/css/app.css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

<header class="bg-gradient-to-r from-blue-500 to-purple-600 shadow-xl py-6">
    <div class="max-w-7xl mx-auto px-6 flex justify-between items-center">
        <h1 class="text-2xl font-bold text-white">Menu StreetFood</h1>
        <a href="{{ route('cart') }}" class="text-2xl text-white hover:text-gray-200 transition">
            <i class="fas fa-shopping-cart"></i>
        </a>
    </div>
</header>

<div class="flex flex-wrap lg:flex-nowrap">
    <!-- Contenu principal -->
    <div class="w-full lg:w-3/4 p-4">
        <!-- Filtre par catégorie -->
        <div class="mb-6 p-4 bg-gradient-to-r from-gray-100 to-gray-200 dark:from-gray-700 dark:to-gray-800 rounded-lg shadow-lg transform hover:scale-105 transition duration-300">
            <form method="GET" action="{{ route('home') }}" id="category-form" class="flex space-x-4">
                <div>
                    <label class="inline-flex items-center cursor-pointer text-gray-800 dark:text-white">
                        <input 
                            type="radio" 
                            name="category" 
                            value="" 
                            {{ request('category') == '' ? 'checked' : '' }} 
                            class="hidden" 
                            onclick="this.form.submit()">
                        <span class="ml-2 text-lg font-medium">Toutes les catégories</span>
                    </label>
                </div>
                @foreach($categories as $category)
                    <div>
                        <label class="inline-flex items-center cursor-pointer text-gray-800 dark:text-white">
                            <input 
                                type="radio" 
                                name="category" 
                                value="{{ $category->id }}" 
                                {{ request('category') == $category->id ? 'checked' : '' }} 
                                class="hidden" 
                                onclick="this.form.submit()">
                            <span class="ml-2 text-lg font-medium">{{ $category->name }}</span>
                        </label>
                    </div>
                @endforeach
            </form>
        </div>

        <!-- Grille des plats -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-8">
            @foreach ($dishes as $dish)
                <div class="card rounded-lg overflow-hidden shadow-lg transform hover:scale-105 transition duration-300 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700">
                    <img src="{{ $dish->image }}" class="card-img-top w-full h-56 object-cover" alt="{{ $dish->name }}">
                    <div class="card-body p-6">
                        <h5 class="card-title text-xl font-bold text-gray-900 dark:text-white">{{ $dish->name }}</h5>
                        <p class="card-text text-gray-700 dark:text-gray-300 mb-2">{{ $dish->description }}</p>
                        <p class="card-text font-bold text-gray-900 dark:text-gray-100">{{ $dish->price }} €</p>
                        <form method="POST" action="{{ route('cart.add', $dish->id) }}" class="mt-4">
                            @csrf
                            <input type="number" name="quantity" value="1" min="1" class="form-control mb-2 rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                            <button class="btn bg-gradient-to-r from-blue-500 to-purple-500 text-white w-full py-2 rounded-lg hover:opacity-90 transition duration-300">Ajouter au panier</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-6 flex justify-center">
            {{ $dishes->links() }}
        </div>
    </div>

    <!-- Vue du panier (Boîte) -->
    <div class="w-full lg:w-1/4 p-6 bg-gradient-to-r from-gray-50 to-gray-100 dark:from-gray-800 dark:to-gray-900 shadow-lg rounded-lg border-2 border-gray-300 dark:border-gray-700 transform hover:scale-105 transition duration-300">
        <h2 class="text-lg font-semibold mb-4 text-gray-900 dark:text-white">Votre Panier</h2>
        @if ($cart && count($cart) > 0)
            <table class="table-auto w-full mb-4 text-gray-900 dark:text-white">
                <thead>
                    <tr>
                        <th class="text-left">Plat</th>
                        <th class="text-left">Quantité</th>
                        <th class="text-left">Prix</th>
                        <th class="text-left"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($cart as $id => $item)
                        <tr>
                            <td>{{ $item['name'] }}</td>
                            <td>{{ $item['quantity'] }}</td>
                            <td>{{ number_format($item['price'] * $item['quantity'], 2) }} €</td>
                            <td>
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
            <div class="flex flex-col space-y-4">
                <form action="{{ route('payment.checkout') }}" method="POST" class="bg-white shadow-lg rounded-lg p-6 space-y-4 dark:bg-gray-800">
                    @csrf
                    <h4 class="text-2xl font-semibold mb-4">Informations du Client</h4>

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

                    <button class="btn bg-gradient-to-r from-green-500 to-teal-500 text-white w-full py-2 rounded-lg hover:opacity-90 transition duration-300">Valider la commande</button>
                </form>
            </div>
        @else
            <p class="text-gray-500 dark:text-gray-400">Votre panier est vide.</p>
        @endif
    </div>
</div>
