<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ config('app.name', 'StreetFood Gourmet') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <!-- Alpine JS pour l'interface interactive -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('scripts')
    
    <style>
        /* Polices personnalisées */
        .font-serif {
            font-family: 'Playfair Display', serif;
        }
        
        /* Arrière-plan texturé */
        .menu-pattern {
            background-color: #fffbeb;
            background-image: url("data:image/svg+xml,%3Csvg width='70' height='70' viewBox='0 0 70 70' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23b45309' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
        
        /* Effets de carte et d'ombre */
        .card-glow:hover {
            box-shadow: 0 0 15px rgba(180, 83, 9, 0.2);
        }
        
        /* Animation pour les boutons */
        .btn-hover-effect {
            transition: all 0.3s ease;
            transform-origin: center;
        }
        .btn-hover-effect:hover {
            transform: translateY(-2px) scale(1.02);
        }
        
        /* Effets de bordure décoratifs */
        .elegant-border {
            position: relative;
        }
        .elegant-border::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 50%;
            transform: translateX(-50%);
            width: 40px;
            height: 2px;
            background-color: #b45309;
            border-radius: 2px;
        }
        
        /* Effet d'image */
        .img-hover-zoom {
            overflow: hidden;
        }
        .img-hover-zoom img {
            transition: transform 0.8s;
        }
        .img-hover-zoom:hover img {
            transform: scale(1.15);
        }
        
        /* Animation de badge */
        @keyframes badge-pulse {
            0% { transform: scale(1) rotate(-5deg); }
            50% { transform: scale(1.05) rotate(-2deg); }
            100% { transform: scale(1) rotate(-5deg); }
        }
        .badge-animate {
            animation: badge-pulse 2s infinite;
        }
        
        /* Modification des couleurs globales */
        .footer-bg {
            background: linear-gradient(to right, #1e3a8a, #2563eb);
        }
    </style>
</head>
<body class="antialiased menu-pattern">
    <!-- Header avec style restaurant -->
    <header class="bg-gradient-to-r from-blue-800 to-blue-600 shadow-xl py-4 relative">
        <!-- Overlay avec image de fond de nourriture -->
        <div class="absolute inset-0 opacity-15 bg-[url('https://images.unsplash.com/photo-1476224203421-9ac39bcb3327?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1470&q=80')] bg-cover bg-center"></div>
        
        <!-- Logo et navigation -->
        <div class="max-w-7xl mx-auto px-6 relative z-10">
            <nav class="flex justify-between items-center">
                <div class="flex items-center space-x-4">
                    <a href="{{ route('home') }}" class="text-3xl font-serif font-bold text-black flex items-center">
                        <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center mr-3 shadow-lg">
                            <i class="fas fa-utensils text-blue-700"></i>
                        </div>
                        <span class="tracking-wide">StreetFood <span class="text-black-300">Gourmet</span></span>
                    </a>
                </div>
                
                <div class="flex items-center space-x-6">
                    <a href="{{ route('home') }}" class="text-black hover:text-yellow-100 transition font-medium px-3 py-1 rounded-md hover:bg-blue-700">
                        <i class="fas fa-home mr-1"></i> Menu
                    </a>
                    <a href="{{ route('cart') }}" class="text-black hover:text-yellow-100 transition font-medium flex items-center px-3 py-1 rounded-md hover:bg-blue-700">
                        <i class="fas fa-utensils mr-1"></i> Commande
                        <span class="inline-flex items-center justify-center w-5 h-5 text-xs font-bold leading-none text-blue-800 bg-white rounded-full ml-2 cart-count">
                            {{ count(session('cart', [])) }}
                        </span>
                    </a>
                    <a href="{{ route('orders.history') }}" class="text-black hover:text-yellow-100 transition font-medium px-3 py-1 rounded-md hover:bg-blue-700">
                        <i class="fas fa-receipt mr-1"></i> Historique
                    </a>
                    
                    @auth
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="flex items-center text-black hover:text-amber-200 transition font-medium px-3 py-1 rounded-full hover:bg-amber-700/50">
                                <i class="fas fa-user-chef mr-1"></i> {{ Auth::user()->name }}
                                <i class="fas fa-chevron-down ml-1 text-xs"></i>
                            </button>
                            <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50 border border-amber-200">
                                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-amber-800 hover:bg-amber-50">
                                    <i class="fas fa-id-card mr-2 text-amber-600"></i> Mon profil
                                </a>
                                @if (Auth::user()->is_admin)
                                    <a href="{{ url('/admin_dashboard/orders') }}" class="block px-4 py-2 text-sm text-amber-800 hover:bg-amber-50">
                                        <i class="fas fa-cogs mr-2 text-amber-600"></i> Administration
                                    </a>
                                @endif
                                <div class="border-t border-amber-100 my-1"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-amber-800 hover:bg-amber-50">
                                        <i class="fas fa-sign-out-alt mr-2 text-amber-600"></i> Déconnexion
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="text-white hover:text-amber-200 transition font-medium px-3 py-1 bg-amber-700/50 hover:bg-amber-700 rounded-full">
                            <i class="fas fa-sign-in-alt mr-1"></i> Connexion
                        </a>
                        <a href="{{ route('register') }}" class="text-white hover:text-amber-200 transition font-medium px-3 py-1 bg-amber-700/50 hover:bg-amber-700 rounded-full">
                            <i class="fas fa-user-plus mr-1"></i> Inscription
                        </a>
                    @endauth
                </div>
            </nav>
        </div>
    </header>

    <!-- Conteneur principal avec papier texturé et bordures décoratives -->
    <main class="max-w-7xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
        <!-- Décoration de la page -->
        <div class="relative">
            <!-- Notifications avec style restaurant -->
            @if(session('success'))
                <div class="bg-amber-50 border-2 border-amber-500 text-amber-700 p-4 mb-6 rounded-lg flex items-center shadow-md" role="alert">
                    <i class="fas fa-check-circle text-amber-500 mr-3 text-xl"></i>
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-50 border-2 border-red-500 text-red-700 p-4 mb-6 rounded-lg flex items-center shadow-md" role="alert">
                    <i class="fas fa-exclamation-circle text-red-500 mr-3 text-xl"></i>
                    <p>{{ session('error') }}</p>
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-50 border-2 border-red-500 text-red-700 p-4 mb-6 rounded-lg shadow-md" role="alert">
                    <p class="font-bold">Des erreurs sont survenues :</p>
                    <ul class="mt-2 list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Contenu principal -->
            <div class="bg-white/90 shadow-xl rounded-xl p-6 border border-amber-200">
                @yield('content')
            </div>
        </div>
    </main>

    <!-- Footer style restaurant avec les nouvelles couleurs -->
    <footer class="footer-bg text-white py-16 mt-20 border-t-4 border-blue-500 relative">
        <!-- Arrière-plan texturé -->
        <div class="absolute inset-0 opacity-10 bg-[url('https://images.unsplash.com/photo-1555939594-58d7cb561ad1?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=687&q=80')] bg-fixed"></div>
        
        <!-- Logo décoratif en position absolue -->
        <div class="absolute top-0 left-1/2 transform -translate-x-1/2 -translate-y-1/2">
            <div class="w-16 h-16 bg-amber-100 rounded-full flex items-center justify-center shadow-xl border-4 border-amber-900">
                <i class="fas fa-utensils text-2xl text-amber-900"></i>
            </div>
        </div>
        
        <!-- Contenu principal -->
        <div class="max-w-7xl mx-auto px-6 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <!-- Première colonne - À propos -->
                <div>
                    <h3 class="text-2xl font-serif font-bold mb-6 text-amber-100 relative pb-3 border-b border-amber-800">
                        <i class="fas fa-utensils mr-3 text-amber-300"></i> Notre Histoire
                    </h3>
                    <p class="text-amber-200/90 leading-relaxed text-sm mb-4">Depuis 2020, StreetFood Gourmet vous propose les saveurs authentiques du monde entier, préparées avec passion par nos chefs et livrées directement chez vous.</p>
                    <div class="flex mt-6 space-x-4">
                        <a href="#" class="w-8 h-8 bg-amber-800 hover:bg-amber-700 text-amber-300 hover:text-amber-100 rounded-full flex items-center justify-center transition-colors duration-300">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="w-8 h-8 bg-amber-800 hover:bg-amber-700 text-amber-300 hover:text-amber-100 rounded-full flex items-center justify-center transition-colors duration-300">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="w-8 h-8 bg-amber-800 hover:bg-amber-700 text-amber-300 hover:text-amber-100 rounded-full flex items-center justify-center transition-colors duration-300">
                            <i class="fab fa-twitter"></i>
                        </a>
                    </div>
                </div>
                
                <!-- Deuxième colonne - Menu -->
                <div>
                    <h3 class="text-2xl font-serif font-bold mb-6 text-amber-100 relative pb-3 border-b border-amber-800">
                        <i class="fas fa-book-open mr-3 text-amber-300"></i> Notre Menu
                    </h3>
                    <ul class="space-y-3">
                        <li>
                            <a href="{{ route('home') }}?category=1" class="text-amber-200/90 hover:text-white flex items-center group">
                                <span class="w-8 h-8 bg-amber-800/60 group-hover:bg-amber-700 rounded-full flex items-center justify-center mr-3 transition-colors duration-300">
                                    <i class="fas fa-cheese text-amber-300"></i>
                                </span>
                                <span class="border-b border-amber-800 pb-1 group-hover:border-amber-600 transition-colors duration-300 w-full">Entrées</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('home') }}?category=2" class="text-amber-200/90 hover:text-white flex items-center group">
                                <span class="w-8 h-8 bg-amber-800/60 group-hover:bg-amber-700 rounded-full flex items-center justify-center mr-3 transition-colors duration-300">
                                    <i class="fas fa-drumstick-bite text-amber-300"></i>
                                </span>
                                <span class="border-b border-amber-800 pb-1 group-hover:border-amber-600 transition-colors duration-300 w-full">Plats principaux</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('home') }}?category=3" class="text-amber-200/90 hover:text-white flex items-center group">
                                <span class="w-8 h-8 bg-amber-800/60 group-hover:bg-amber-700 rounded-full flex items-center justify-center mr-3 transition-colors duration-300">
                                    <i class="fas fa-ice-cream text-amber-300"></i>
                                </span>
                                <span class="border-b border-amber-800 pb-1 group-hover:border-amber-600 transition-colors duration-300 w-full">Desserts</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('home') }}?category=4" class="text-amber-200/90 hover:text-white flex items-center group">
                                <span class="w-8 h-8 bg-amber-800/60 group-hover:bg-amber-700 rounded-full flex items-center justify-center mr-3 transition-colors duration-300">
                                    <i class="fas fa-glass-martini-alt text-amber-300"></i>
                                </span>
                                <span class="border-b border-amber-800 pb-1 group-hover:border-amber-600 transition-colors duration-300 w-full">Boissons</span>
                            </a>
                        </li>
                    </ul>
                </div>
                
                <!-- Troisième colonne - Contact et horaires -->
                <div>
                    <h3 class="text-2xl font-serif font-bold mb-6 text-amber-100 relative pb-3 border-b border-amber-800">
                        <i class="fas fa-map-marker-alt mr-3 text-amber-300"></i> Contact & Horaires
                    </h3>
                    <div class="bg-gradient-to-br from-amber-800/60 to-amber-900/60 p-4 rounded-lg backdrop-blur-sm border border-amber-800/50 mb-6">
                        <p class="text-amber-100 font-medium"><i class="fas fa-map-marked-alt mr-2 text-amber-300"></i> Adresse:</p>
                        <p class="text-amber-200/90 text-sm mb-3 pl-6">123 Rue de la Gastronomie<br>75000 Paris, France</p>
                        
                        <p class="text-amber-100 font-medium"><i class="fas fa-phone-alt mr-2 text-amber-300"></i> Téléphone:</p>
                        <p class="text-amber-200/90 text-sm mb-3 pl-6">+33 1 23 45 67 89</p>
                        
                        <p class="text-amber-100 font-medium"><i class="fas fa-envelope mr-2 text-amber-300"></i> Email:</p>
                        <p class="text-amber-200/90 text-sm pl-6">contact@streetfoodgourmet.com</p>
                    </div>
                    
                    <div class="space-y-2">
                        <p class="flex justify-between text-amber-200/90 border-b border-amber-800/50 pb-2">
                            <span class="font-medium">Lundi - Vendredi:</span> 
                            <span>11h00 - 22h00</span>
                        </p>
                        <p class="flex justify-between text-amber-200/90 border-b border-amber-800/50 pb-2">
                            <span class="font-medium">Week-end:</span> 
                            <span>10h00 - 23h00</span>
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Pied de page -->
            <div class="border-t border-amber-800/70 mt-10 pt-6 text-center">
                <div class="flex flex-wrap justify-center mb-4 space-x-4">
                    <a href="#" class="text-amber-200/80 hover:text-white text-sm">Mentions Légales</a>
                    <span class="text-amber-800">|</span>
                    <a href="#" class="text-amber-200/80 hover:text-white text-sm">Politique de Confidentialité</a>
                    <span class="text-amber-800">|</span>
                    <a href="#" class="text-amber-200/80 hover:text-white text-sm">Conditions d'Utilisation</a>
                </div>
                <p class="text-amber-200/60">&copy; {{ date('Y') }} StreetFood Gourmet. Tous droits réservés.</p>
                <p class="text-xs mt-2 text-amber-200/60">Conçu avec <i class="fas fa-heart text-amber-500 mx-1"></i> pour les amateurs de cuisine du monde</p>
            </div>
        </div>
    </footer>
</body>
</html>
