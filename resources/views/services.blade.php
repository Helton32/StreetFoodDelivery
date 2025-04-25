<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset='utf-8'>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  
  <!-- Informations de base SEO -->
  <title>Services de Beauté | S-Eyes Académie | Bourges</title>
  <meta name="description" content="Services beauté et soins esthétiques à Bourges - Extensions de cils, microblading, onglerie et plus.">
  <meta name="keywords" content="beauté, esthétique Bourges, extensions cils, microblading, S-Eyes Académie">
  
  <!-- Polices Google -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Raleway:wght@300;400;600&display=swap" rel="stylesheet">
  
  <!-- Font Awesome pour icônes -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <!-- AOS Animation Library -->
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  
  <!-- Styles personnalisés -->
  <style>
    :root {
      --primary-color: #c6a47e;
      --secondary-color: #3a3a3a;
      --light-color: #f8f9fa;
      --dark-color: #212529;
      --accent-color: #d9bea3;
    }
    
    body {
      font-family: 'Raleway', sans-serif;
      color: var(--dark-color);
      overflow-x: hidden;
    }
    
    h1, h2, h3, h4, h5, h6 {
      font-family: 'Playfair Display', serif;
    }
    
    .btn-primary {
      background-color: var(--primary-color);
      border-color: var(--primary-color);
      color: #fff;
      transition: all 0.3s;
    }
    
    .btn-primary:hover {
      background-color: var(--accent-color);
      border-color: var(--accent-color);
    }
    
    .btn-outline-primary {
      border-color: var(--primary-color);
      color: var(--primary-color);
    }
    
    .btn-outline-primary:hover {
      background-color: var(--primary-color);
      color: #fff;
    }
    
    /* Header */
    .navbar {
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      background-color: white;
    }
    
    .navbar-brand img {
      max-height: 80px;
    }
    
    /* Page Header */
    .page-header {
      background-image: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('https://static.wixstatic.com/media/a14b70_8c88b0cf4ee1948e4f7551d2084dd983_491.jpg');
      background-size: cover;
      background-position: center;
      color: white;
      padding: 100px 0;
      margin-top: 90px;
    }
    
    /* Services */
    .service-card {
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
      transition: transform 0.3s ease;
      height: 100%;
    }
    
    .service-card:hover {
      transform: translateY(-5px);
    }
    
    .service-img {
      height: 200px;
      object-fit: cover;
    }
    
    .category-title {
      position: relative;
      margin-bottom: 40px;
      padding-bottom: 15px;
    }
    
    .category-title::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 60px;
      height: 3px;
      background-color: var(--primary-color);
    }
    
    /* Footer */
    footer {
      background-color: var(--dark-color);
      color: white;
      padding: 40px 0;
    }
    
    .social-icons a {
      color: white;
      font-size: 1.5rem;
      margin-right: 15px;
      transition: color 0.3s;
    }
    
    .social-icons a:hover {
      color: var(--primary-color);
    }
    
    /* Animation */
    .fade-up {
      opacity: 0;
      transform: translateY(20px);
      transition: opacity 0.6s ease, transform 0.6s ease;
    }
    
    .fade-up.active {
      opacity: 1;
      transform: translateY(0);
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
      .page-header {
        padding: 80px 0;
        margin-top: 70px;
      }
      
      .navbar-brand img {
        max-height: 60px;
      }
    }
  </style>
</head>

<body>
  <!-- Header / Navigation -->
  <header>
    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
      <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
          <img src="https://static.wixstatic.com/media/a14b70_4dd71ae8e3b34f86b7bcac9a2388cada~mv2.png" alt="Logo S-Eyes Académie">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item">
              <a class="nav-link" href="{{ route('home') }}">Accueil</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{ route('home') }}#about">À Propos</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{ route('formations') }}">Formations</a>
            </li>
            <li class="nav-item">
              <a class="nav-link active" href="{{ route('services') }}">Services</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{ route('home') }}#testimonials">Témoignages</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{ route('home') }}#contact">Contact</a>
            </li>
            <li class="nav-item">
              <a class="btn btn-primary ms-2" href="{{ route('rendez-vous') }}">Rendez-vous en ligne</a>
            </li>
            @auth
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        {{ Auth::user()->name }}
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                        <li><a class="dropdown-item" href="{{ route('dashboard') }}">Mon compte</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item">Se déconnecter</button>
                            </form>
                        </li>
                    </ul>
                </li>
            @else
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('login') }}">Connexion</a>
                </li>
            @endauth
          </ul>
        </div>
      </div>
    </nav>
  </header>

  <!-- Page Header -->
  <section class="page-header">
    <div class="container text-center">
      <h1 class="display-4 fw-bold mb-3">Nos Services de Beauté</h1>
      <p class="lead">Découvrez nos prestations de soins esthétiques et de bien-être</p>
    </div>
  </section>

  <!-- Services Section -->
  <section class="py-5">
    <div class="container">
      <div class="row">
        <!-- Filtres par catégorie -->
        <div class="col-lg-3 mb-4">
          <div class="card shadow-sm">
            <div class="card-body">
              <h4 class="mb-4">Catégories</h4>
              <ul class="list-group list-group-flush">
                <li class="list-group-item bg-transparent border-0 ps-0">
                  <a href="#" class="text-decoration-none text-dark fw-bold">Tous les services</a>
                </li>
                @foreach($beautyServices->groupBy('category.name') as $categoryName => $services)
                <li class="list-group-item bg-transparent border-0 ps-0">
                  <a href="#category-{{ Str::slug($categoryName) }}" class="text-decoration-none text-dark">{{ $categoryName }}</a>
                </li>
                @endforeach
              </ul>
            </div>
          </div>
        </div>
        
        <!-- Liste des services -->
        <div class="col-lg-9">
          @foreach($beautyServices->groupBy('category.name') as $categoryName => $services)
          <div id="category-{{ Str::slug($categoryName) }}" class="mb-5">
            <h2 class="category-title">{{ $categoryName }}</h2>
            <div class="row g-4">
              @foreach($services as $service)
              <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                <div class="service-card">
                  <img src="{{ $service->image }}" class="card-img-top service-img" alt="{{ $service->name }}">
                  <div class="card-body p-4">
                    <h3 class="card-title h5 fw-bold">{{ $service->name }}</h3>
                    <p class="card-text">{{ Str::limit($service->description, 100) }}</p>
                    <div class="d-flex justify-content-between align-items-center mt-3">
                      <span class="fw-bold text-primary">{{ $service->formatted_price }}</span>
                      @if($service->duration)
                      <span class="text-muted"><i class="far fa-clock me-1"></i> {{ $service->duration }} min</span>
                      @endif
                    </div>
                    <div class="d-grid mt-3">
                      <a href="{{ route('cart.add', $service->id) }}" class="btn btn-outline-primary" onclick="event.preventDefault(); document.getElementById('add-to-cart-{{ $service->id }}').submit();">
                        Réserver maintenant
                      </a>
                      <form id="add-to-cart-{{ $service->id }}" action="{{ route('cart.add', $service->id) }}" method="POST" class="d-none">
                        @csrf
                      </form>
                    </div>
                  </div>
                </div>
              </div>
              @endforeach
            </div>
          </div>
          @endforeach
        </div>
      </div>
    </div>
  </section>

  <!-- CTA Section -->
  <section class="py-5 bg-light">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-10 text-center">
          <h2 class="mb-4">Vous êtes indécis sur le service qui vous convient ?</h2>
          <p class="lead mb-4">Contactez-nous pour une consultation personnalisée ou pour en savoir plus sur nos services.</p>
          <div class="d-flex justify-content-center gap-3">
            <a href="{{ route('home') }}#contact" class="btn btn-primary btn-lg">Nous contacter</a>
            <a href="{{ route('formations') }}" class="btn btn-outline-primary btn-lg">Voir nos formations</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="py-5">
    <div class="container">
      <div class="row g-4">
        <div class="col-lg-4 mb-4 mb-lg-0">
          <img src="https://static.wixstatic.com/media/a14b70_4dd71ae8e3b34f86b7bcac9a2388cada~mv2.png" alt="Logo S-Eyes Académie" class="img-fluid mb-4" style="max-width: 180px;">
          <p>S-Eyes Académie est un centre de formation professionnel en esthétique et beauté, certifié Qualiopi pour la qualité de ses prestations.</p>
          <div class="social-icons mt-3">
            <a href="https://facebook.com/" target="_blank"><i class="fab fa-facebook"></i></a>
            <a href="https://instagram.com/" target="_blank"><i class="fab fa-instagram"></i></a>
            <a href="https://linkedin.com/" target="_blank"><i class="fab fa-linkedin"></i></a>
          </div>
        </div>
        
        <div class="col-md-4 col-lg-2 mb-4 mb-md-0">
          <h5 class="mb-4">Liens rapides</h5>
          <ul class="list-unstyled">
            <li class="mb-2"><a href="{{ route('home') }}" class="text-white text-decoration-none">Accueil</a></li>
            <li class="mb-2"><a href="{{ route('home') }}#about" class="text-white text-decoration-none">À propos</a></li>
            <li class="mb-2"><a href="{{ route('formations') }}" class="text-white text-decoration-none">Formations</a></li>
            <li class="mb-2"><a href="{{ route('services') }}" class="text-white text-decoration-none">Services</a></li>
            <li class="mb-2"><a href="{{ route('home') }}#testimonials" class="text-white text-decoration-none">Témoignages</a></li>
            <li class="mb-2"><a href="{{ route('home') }}#contact" class="text-white text-decoration-none">Contact</a></li>
          </ul>
        </div>
        
        <div class="col-md-4 col-lg-3 mb-4 mb-md-0">
          <h5 class="mb-4">Contact</h5>
          <address class="mb-0">
            <p class="mb-2"><i class="fas fa-map-marker-alt me-2"></i> 11 Rue du Puits de Jouvence, 18000 Bourges</p>
            <p class="mb-2"><i class="fas fa-phone-alt me-2"></i> <a href="tel:0234648377" class="text-white">02 34 64 83 77</a></p>
            <p class="mb-2"><i class="fas fa-envelope me-2"></i> <a href="mailto:contact@seyes-academie.fr" class="text-white">contact@seyes-academie.fr</a></p>
          </address>
        </div>
        
        <div class="col-md-4 col-lg-3">
          <h5 class="mb-4">Horaires</h5>
          <p class="mb-2">Lundi - Vendredi: 9h - 18h</p>
          <p class="mb-2">Samedi: 9h - 13h</p>
          <p class="mb-2">Dimanche: Fermé</p>
          <a href="{{ route('rendez-vous') }}" class="btn btn-outline-light mt-3">Rendez-vous en ligne</a>
        </div>
      </div>
      
      <hr class="my-4 bg-light opacity-25">
      
      <div class="row align-items-center">
        <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
          <p class="mb-0">&copy; {{ date('Y') }} S-Eyes Académie. Tous droits réservés.</p>
        </div>
        <div class="col-md-6 text-center text-md-end">
          <ul class="list-inline mb-0">
            <li class="list-inline-item"><a href="https://www.seyes-academie.fr/_files/ugd/a14b70_7f3b6369316a44dcbd2051aff0241cab.pdf" target="_blank" class="text-white">Mentions légales</a></li>
            <li class="list-inline-item ms-3"><a href="https://www.seyes-academie.fr/_files/ugd/a14b70_8fad273a692447829c8004c76a14acf3.pdf" target="_blank" class="text-white">CGV</a></li>
          </ul>
        </div>
      </div>
    </div>
  </footer>

  <!-- Back to top button -->
  <a href="#" class="btn btn-primary back-to-top position-fixed bottom-0 end-0 m-4" style="display: none;">
    <i class="fas fa-arrow-up"></i>
  </a>

  <!-- Bootstrap Bundle with Popper -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
  
  <!-- AOS Animation Library -->
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  
  <!-- Custom JavaScript -->
  <script>
    // Initialize AOS animation
    AOS.init({
      duration: 800,
      once: true
    });
    
    // Back to top button
    const backToTopBtn = document.querySelector('.back-to-top');
    
    window.addEventListener('scroll', () => {
      if (window.pageYOffset > 300) {
        backToTopBtn.style.display = 'block';
      } else {
        backToTopBtn.style.display = 'none';
      }
    });
    
    backToTopBtn.addEventListener('click', (e) => {
      e.preventDefault();
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  </script>
</body>
</html>
