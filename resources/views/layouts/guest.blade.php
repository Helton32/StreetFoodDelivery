<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'StreetFood Gourmet') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        /* Polices personnalisées */
        .font-serif {
            font-family: 'Playfair Display', serif;
        }
        
        /* Arrière-plan texturé */
        .auth-pattern {
            background-color: #fffbeb;
            background-image: url("data:image/svg+xml,%3Csvg width='70' height='70' viewBox='0 0 70 70' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23b45309' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
        
        /* Animation pour les cartes et les boutons */
        .card-hover-effect {
            transition: all 0.3s ease;
        }
        .card-hover-effect:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }
        
        /* Effet d'animation pour le bouton */
        .btn-hover-effect {
            transition: all 0.3s ease;
            transform-origin: center;
        }
        .btn-hover-effect:hover {
            transform: translateY(-2px) scale(1.02);
        }
        
        /* Overlay avec image de nourriture en fond */
        .food-bg-overlay {
            background-image: url('https://images.unsplash.com/photo-1565299585323-38d6b0865b47?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=2080&q=80');
            background-size: cover;
            background-position: center;
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0.15;
            z-index: -1;
        }
    </style>
</head>
<body class="font-sans text-gray-900 antialiased auth-pattern">
    <div class="min-h-screen flex flex-col pt-6 sm:pt-0 bg-gradient-to-r from-blue-800/90 to-blue-600/90 relative">
        <!-- Overlay avec image de fond de nourriture -->
        <div class="food-bg-overlay"></div>
        
        <div class="flex-grow flex flex-col items-center justify-center p-4">
            <!-- Logo -->
            <div class="mb-8">
                <a href="{{ route('home') }}" class="text-4xl font-serif font-bold text-black flex flex-col items-center">
                    <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center mb-4 shadow-lg">
                        <i class="fas fa-utensils text-blue-700 text-2xl"></i>
                    </div>
                    <span class="tracking-wide text-white">StreetFood <span class="text-amber-300">Gourmet</span></span>
                </a>
            </div>

            <!-- Carte d'authentification -->
            <div class="w-full sm:max-w-md px-8 py-8 bg-white/95 shadow-2xl overflow-hidden rounded-xl border border-amber-200 card-hover-effect relative">
                <!-- Élément décoratif -->
                <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-blue-600 to-amber-500"></div>
                
                <!-- Contenu -->
                {{ $slot }}
            </div>
            
            <!-- Liens rapides -->
            <div class="mt-6 text-center">
                <a href="{{ route('home') }}" class="text-white hover:text-amber-200 transition inline-flex items-center">
                    <i class="fas fa-chevron-left mr-2"></i> Retour à l'accueil
                </a>
            </div>
        </div>
        
        <!-- Footer minimaliste -->
        <footer class="w-full py-4 text-center text-white/70">
            <p>&copy; {{ date('Y') }} StreetFood Gourmet. Tous droits réservés.</p>
        </footer>
    </div>
</body>
</html>