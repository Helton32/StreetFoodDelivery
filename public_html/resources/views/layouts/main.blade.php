<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'StreetFood Delivery') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('scripts')
</head>
<body class="antialiased bg-gray-100 dark:bg-gray-900">
    <header class="bg-gradient-to-r from-orange-500 to-red-600 shadow-xl py-4">
        <div class="max-w-7xl mx-auto px-6">
            <nav class="flex justify-between items-center">
                <div class="flex items-center space-x-4">
                    <a href="{{ route('home') }}" class="text-3xl font-bold text-white flex items-center">
                        <i class="fas fa-utensils mr-2"></i>
                        <span>StreetFood Delivery</span>
                    </a>
                </div>
                
                <div class="flex items-center space-x-6">
                    <a href="{{ route('home') }}" class="text-white hover:text-yellow-200 transition font-semibold">
                        <i class="fas fa-home mr-1"></i> Accueil
                    </a>
                    <a href="{{ route('cart') }}" class="text-white hover:text-yellow-200 transition font-semibold">
                        <i class="fas fa-shopping-cart mr-1"></i> Panier
                        <span class="inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-red-100 bg-red-700 rounded-full ml-1">
                            {{ count(session('cart', [])) }}
                        </span>
                    </a>
                    <a href="{{ route('orders.history') }}" class="text-white hover:text-yellow-200 transition font-semibold">
                        <i class="fas fa-history mr-1"></i> Historique
                    </a>
                    
                    @auth
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="flex items-center text-white hover:text-yellow-200 transition font-semibold">
                                <i class="fas fa-user mr-1"></i> {{ Auth::user()->name }}
                                <i class="fas fa-chevron-down ml-1"></i>
                            </button>
                            <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-48 bg-white dark:bg-gray-800 rounded-md shadow-lg py-1 z-50">
                                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                                    Profil
                                </a>
                                @if (Auth::user()->is_admin)
                                    <a href="{{ url('/admin_dashboard/orders') }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                                        Administration
                                    </a>
                                @endif
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                                        Déconnexion
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="text-white hover:text-yellow-200 transition font-semibold">
                            <i class="fas fa-sign-in-alt mr-1"></i> Connexion
                        </a>
                        <a href="{{ route('register') }}" class="text-white hover:text-yellow-200 transition font-semibold">
                            <i class="fas fa-user-plus mr-1"></i> Inscription
                        </a>
                    @endauth
                </div>
            </nav>
        </div>
    </header>

    <main class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded flex items-center" role="alert">
                <i class="fas fa-check-circle text-green-500 mr-3 text-xl"></i>
                <p>{{ session('success') }}</p>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded flex items-center" role="alert">
                <i class="fas fa-exclamation-circle text-red-500 mr-3 text-xl"></i>
                <p>{{ session('error') }}</p>
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded" role="alert">
                <p class="font-bold">Des erreurs sont survenues :</p>
                <ul class="mt-2 list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-gray-800 text-white py-8 mt-12">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <h3 class="text-xl font-bold mb-4">StreetFood Delivery</h3>
                    <p class="text-gray-300">La meilleure cuisine de rue livrée directement chez vous, fraîche et délicieuse.</p>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-4">Liens Rapides</h3>
                    <ul class="space-y-2">
                        <li><a href="{{ route('home') }}" class="text-gray-300 hover:text-white">Accueil</a></li>
                        <li><a href="{{ route('cart') }}" class="text-gray-300 hover:text-white">Panier</a></li>
                        <li><a href="{{ route('orders.history') }}" class="text-gray-300 hover:text-white">Historique des commandes</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-4">Contact</h3>
                    <p class="text-gray-300"><i class="fas fa-map-marker-alt mr-2"></i> 123 Rue de la Cuisine, 75000 Paris</p>
                    <p class="text-gray-300"><i class="fas fa-phone mr-2"></i> +33 1 23 45 67 89</p>
                    <p class="text-gray-300"><i class="fas fa-envelope mr-2"></i> contact@streetfooddelivery.com</p>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-8 text-center">
                <p class="text-gray-400">&copy; {{ date('Y') }} StreetFood Delivery. Tous droits réservés.</p>
            </div>
        </div>
    </footer>
</body>
</html>
