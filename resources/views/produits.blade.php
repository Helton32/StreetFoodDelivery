<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formations & Ebooks Premium</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #6B73FF 0%, #000DFF 100%);
        }
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        .badge {
            position: absolute;
            top: -10px;
            right: -10px;
        }
        .category-chip {
            transition: all 0.3s ease;
        }
        .category-chip:hover {
            transform: scale(1.05);
        }
        .category-chip.active {
            background-color: #4F46E5;
            color: white;
        }
    </style>
</head>
<body class="bg-gray-50 font-sans">
    <!-- Header -->
    <header class="gradient-bg text-white shadow-lg">
        <div class="container mx-auto px-4 py-6">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-2">
                    <i class="fas fa-graduation-cap text-3xl"></i>
                    <h1 class="text-2xl font-bold">AcademyPro</h1>
                </div>
                <div class="flex items-center space-x-6">
                    <a href="#" class="hover:text-gray-200 transition"><i class="fas fa-search"></i></a>
                    <a href="#" class="hover:text-gray-200 transition"><i class="fas fa-shopping-cart"></i></a>
                    <a href="#" class="hover:text-gray-200 transition"><i class="fas fa-user"></i></a>
                </div>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="gradient-bg text-white py-16">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-4xl font-bold mb-4">Développez vos compétences avec nos formations premium</h2>
            <p class="text-xl mb-8 max-w-2xl mx-auto">Accédez à des contenus exclusifs et boostez votre carrière</p>
            <div class="flex justify-center space-x-4">
                <button class="bg-white text-blue-600 px-6 py-3 rounded-full font-semibold hover:bg-gray-100 transition">Explorer les formations</button>
                <button class="border border-white text-white px-6 py-3 rounded-full font-semibold hover:bg-white hover:text-blue-600 transition">Découvrir les ebooks</button>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <main class="container mx-auto px-4 py-12">
        <!-- Categories Filter -->
        <div class="mb-12">
            <h3 class="text-2xl font-bold mb-6 text-gray-800">Filtrer par catégorie</h3>
            <div class="flex flex-wrap gap-3">
                <button class="category-chip active bg-white px-4 py-2 rounded-full shadow-sm border border-gray-200 font-medium">Tous</button>
                <button class="category-chip bg-white px-4 py-2 rounded-full shadow-sm border border-gray-200 font-medium">Développement Web</button>
                <button class="category-chip bg-white px-4 py-2 rounded-full shadow-sm border border-gray-200 font-medium">Marketing Digital</button>
                <button class="category-chip bg-white px-4 py-2 rounded-full shadow-sm border border-gray-200 font-medium">Design Graphique</button>
                <button class="category-chip bg-white px-4 py-2 rounded-full shadow-sm border border-gray-200 font-medium">Data Science</button>
                <button class="category-chip bg-white px-4 py-2 rounded-full shadow-sm border border-gray-200 font-medium">Business</button>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Product Card 1 -->
            <div class="bg-white rounded-xl shadow-md overflow-hidden transition duration-300 card-hover relative">
                <div class="badge bg-red-500 text-white px-3 py-1 rounded-full text-xs font-bold">Nouveau</div>
                <img src="https://images.unsplash.com/photo-1555066931-4365d14bab8c?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80" alt="Formation React" class="w-full h-48 object-cover">
                <div class="p-6">
                    <div class="flex justify-between items-start mb-2">
                        <span class="text-sm text-blue-600 font-semibold">FORMATION</span>
                        <div class="flex items-center text-yellow-400">
                            <i class="fas fa-star"></i>
                            <span class="text-gray-600 ml-1 text-sm">4.9 (128)</span>
                        </div>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Maîtrise de React JS</h3>
                    <p class="text-gray-600 mb-4">Apprenez à créer des applications modernes avec React, Redux et React Router.</p>
                    <div class="flex justify-between items-center">
                        <div>
                            <span class="text-gray-500 line-through text-sm">99€</span>
                            <span class="text-2xl font-bold text-gray-800 ml-2">79€</span>
                        </div>
                        <button class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition flex items-center">
                            <i class="fas fa-shopping-cart mr-2"></i> Acheter
                        </button>
                    </div>
                </div>
            </div>

            
            <!-- Product Card 4 -->
            <div class="bg-white rounded-xl shadow-md overflow-hidden transition duration-300 card-hover relative">
                <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80" alt="Ebook Python" class="w-full h-48 object-cover">
                <div class="p-6">
                    <div class="flex justify-between items-start mb-2">
                        <span class="text-sm text-purple-600 font-semibold">EBOOK</span>
                        <div class="flex items-center text-yellow-400">
                            <i class="fas fa-star"></i>
                            <span class="text-gray-600 ml-1 text-sm">4.6 (78)</span>
                        </div>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Python pour la Data Science</h3>
                    <p class="text-gray-600 mb-4">Apprenez à utiliser Pandas, NumPy et Matplotlib pour analyser des données.</p>
                    <div class="flex justify-between items-center">
                        <div>
                            <span class="text-2xl font-bold text-gray-800">34€</span>
                        </div>
                        <button class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition flex items-center">
                            <i class="fas fa-shopping-cart mr-2"></i> Acheter
                        </button>
                    </div>
                </div>
            </div>

            <!-- Product Card 5 -->
            <div class="bg-white rounded-xl shadow-md overflow-hidden transition duration-300 card-hover relative">
                <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1415&q=80" alt="Formation Marketing" class="w-full h-48 object-cover">
                <div class="p-6">
                    <div class="flex justify-between items-start mb-2">
                        <span class="text-sm text-blue-600 font-semibold">FORMATION</span>
                        <div class="flex items-center text-yellow-400">
                            <i class="fas fa-star"></i>
                            <span class="text-gray-600 ml-1 text-sm">4.5 (142)</span>
                        </div>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Marketing</h3>
                    <p class="text-gray-600 mb-4">SEO, réseaux sociaux, email marketing et publicité en ligne pour booster votre business.</p>
                    <div class="flex justify-between items-center">
                        <div>
                            <span class="text-gray-500 line-through text-sm">149€</span>
                            <span class="text-2xl font-bold text-gray-800 ml-2">119€</span>
                        </div>
                        <button class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition flex items-center">
                            <i class="fas fa-shopping-cart mr-2"></i> Acheter
                        </button>
                    </div>
                </div>
            </div>

            <!-- Product Card 6 -->
            <div class="bg-white rounded-xl shadow-md overflow-hidden transition duration-300 card-hover relative">
                <div class="badge bg-blue-500 text-white px-3 py-1 rounded-full text-xs font-bold">Promo</div>
                <img src="https://images.unsplash.com/photo-1542744173-8e7e53415bb0?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80" alt="Ebook Business" class="w-full h-48 object-cover">
                <div class="p-6">
                    <div class="flex justify-between items-start mb-2">
                        <span class="text-sm text-purple-600 font-semibold">EBOOK</span>
                        <div class="flex items-center text-yellow-400">
                            <i class="fas fa-star"></i>
                            <span class="text-gray-600 ml-1 text-sm">4.8 (63)</span>
                        </div>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Startup: De l'idée au succès</h3>
                    <p class="text-gray-600 mb-4">Les étapes clés pour lancer et développer une startup rentable.</p>
                    <div class="flex justify-between items-center">
                        <div>
                            <span class="text-gray-500 line-through text-sm">39€</span>
                            <span class="text-2xl font-bold text-gray-800 ml-2">24€</span>
                        </div>
                        <button class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition flex items-center">
                            <i class="fas fa-shopping-cart mr-2"></i> Acheter
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pagination -->
        <div class="flex justify-center mt-12">
            <nav class="flex items-center space-x-2">
                <button class="px-4 py-2 border rounded-lg text-gray-600 hover:bg-gray-100">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button class="px-4 py-2 border rounded-lg bg-blue-600 text-white font-medium">1</button>
                <button class="px-4 py-2 border rounded-lg text-gray-600 hover:bg-gray-100">2</button>
                <button class="px-4 py-2 border rounded-lg text-gray-600 hover:bg-gray-100">3</button>
                <span class="px-2 text-gray-600">...</span>
                <button class="px-4 py-2 border rounded-lg text-gray-600 hover:bg-gray-100">8</button>
                <button class="px-4 py-2 border rounded-lg text-gray-600 hover:bg-gray-100">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </nav>
        </div>
    </main>

    <!-- Newsletter -->
    <section class="bg-gray-100 py-12">
        <div class="container mx-auto px-4 text-center">
            <h3 class="text-2xl font-bold text-gray-800 mb-4">Restez informé des nouvelles formations</h3>
            <p class="text-gray-600 mb-6 max-w-2xl mx-auto">Abonnez-vous à notre newsletter pour recevoir des offres exclusives et des conseils professionnels.</p>
            <div class="max-w-md mx-auto flex">
                <input type="email" placeholder="Votre email" class="flex-grow px-4 py-3 rounded-l-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500">
                <button class="bg-blue-600 text-white px-6 py-3 rounded-r-lg font-semibold hover:bg-blue-700 transition">S'abonner</button>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h4 class="text-xl font-bold mb-4 flex items-center">
                        <i class="fas fa-graduation-cap mr-2"></i> AcademyPro
                    </h4>
                    <p class="text-gray-400">Votre plateforme d'apprentissage en ligne pour des compétences professionnelles.</p>
                    <div class="flex space-x-4 mt-4">
                        <a href="#" class="text-gray-400 hover:text-white transition"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white transition"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white transition"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white transition"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <div>
                    <h5 class="font-bold text-lg mb-4">Formations</h5>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Développement Web</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Marketing Digital</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Design Graphique</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Data Science</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Business</a></li>
                    </ul>
                </div>
                <div>
                    <h5 class="font-bold text-lg mb-4">Ressources</h5>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Ebooks</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Blog</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Tutoriels</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">FAQ</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Support</a></li>
                    </ul>
                </div>
                <div>
                    <h5 class="font-bold text-lg mb-4">Contact</h5>
                    <ul class="space-y-2">
                        <li class="flex items-center text-gray-400"><i class="fas fa-map-marker-alt mr-2"></i> Paris, France</li>
                        <li class="flex items-center text-gray-400"><i class="fas fa-envelope mr-2"></i> contact@academypro.com</li>
                        <li class="flex items-center text-gray-400"><i class="fas fa-phone mr-2"></i> +33 1 23 45 67 89</li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400">
                <p>© 2023 AcademyPro. Tous droits réservés.</p>
            </div>
        </div>
    </footer>

    <script>
        // Gestion des filtres par catégorie
        document.querySelectorAll('.category-chip').forEach(chip => {
            chip.addEventListener('click', function() {
                document.querySelector('.category-chip.active').classList.remove('active');
                this.classList.add('active');
                // Ici vous pourriez ajouter une logique pour filtrer les produits
            });
        });

        // Animation au survol des cartes
        document.querySelectorAll('.card-hover').forEach(card => {
            card.style.transition = 'transform 0.3s ease, box-shadow 0.3s ease';
        });
    </script>
</body>
</html>