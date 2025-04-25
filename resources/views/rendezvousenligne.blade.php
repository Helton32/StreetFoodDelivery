<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset='utf-8'>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  
  <!-- Informations de base SEO -->
  <title>Rendez-vous en ligne | S-Eyes Académie | Bourges</title>
  <meta name="description" content="Prenez rendez-vous en ligne pour nos services beauté et esthétique. S-Eyes Académie à Bourges propose des services professionnels d'épilation laser, soins du visage et plus.">
  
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
    
    /* Page Banner */
    .page-banner {
      background-image: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url('https://static.wixstatic.com/media/a14b70_6d364b68a4b04f20b103fb6cfc448cfe~mv2.jpg');
      background-size: cover;
      background-position: center;
      color: white;
      padding: 80px 0;
      position: relative;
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
    
    /* Section styles */
    .section-container {
      margin-bottom: 40px;
      padding: 20px;
      background-color: #fff;
      border-radius: 8px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }
    
    .section-title {
      color: var(--primary-color);
      border-bottom: 2px solid var(--primary-color);
      padding-bottom: 10px;
      margin-bottom: 20px;
      font-weight: 600;
    }
    
    .service-card {
      padding: 15px;
      margin-bottom: 20px;
      background-color: #f9f9f9;
      border-radius: 6px;
      transition: all 0.3s ease;
    }
    
    .service-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .service-card h3 {
      font-size: 1.2rem;
      color: var(--primary-color);
      margin-bottom: 15px;
      font-weight: 600;
    }
    
    .service-item {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      padding: 10px 0;
      border-bottom: 1px solid #eee;
    }
    
    .service-details {
      flex: 1;
    }
    
    .service-name {
      font-weight: 500;
      margin-bottom: 5px;
      color: #333;
    }
    
    .service-duration {
      font-size: 0.9rem;
      color: #888;
      margin-bottom: 5px;
    }
    
    .service-description {
      font-size: 0.85rem;
      color: #777;
      font-style: italic;
    }
    
    .service-price {
      font-weight: 600;
      color: var(--primary-color);
      font-size: 1.1rem;
      white-space: nowrap;
      margin-left: 15px;
    }
    
    .important-notice {
      background-color: #fff5f5;
      border: 1px solid #ffcccb;
      border-radius: 6px;
      padding: 15px 20px;
    }
    
    .important-notice h2 {
      color: #d9534f;
      font-size: 1.3rem;
      margin-bottom: 10px;
    }
    
    .notice-content {
      color: #666;
    }
    
    .notice-content h3 {
      font-size: 1.1rem;
      margin-bottom: 10px;
      color: #333;
    }
    
    .accordion-button:not(.collapsed) {
      background-color: #f8e5e0;
      color: var(--primary-color);
    }
    
    .accordion-button:focus {
      box-shadow: 0 0 0 0.25rem rgba(198, 164, 126, 0.25);
    }
    
    .service-actions {
      display: flex;
      align-items: center;
    }
    
    @media (max-width: 768px) {
      .service-item {
        flex-direction: column;
      }
      
      .service-price {
        margin-left: 0;
        margin-top: 5px;
      }
      
      .navbar-brand img {
        max-height: 60px;
      }
      
      .service-actions {
        margin-top: 10px;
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
              <a class="nav-link" href="{{ route('home') }}#home">Accueil</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{ route('home') }}#about">À Propos</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{ route('home') }}#programmes">Formations</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{ route('contact') }}">Contact</a>
            </li>
            <li class="nav-item">
              <a class="btn btn-primary ms-2 active" href="{{ route('rdv') }}">Rendez-vous en ligne</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>
  </header>

  <!-- Page Banner -->
  <section class="page-banner">
    <div class="container text-center">
      <h1 class="display-4 fw-bold mb-3" data-aos="fade-up">Rendez-vous en ligne</h1>
      <p class="lead" data-aos="fade-up" data-aos-delay="100">Réservez vos services beauté et bien-être</p>
    </div>
  </section>

  <!-- Main Content -->
  <div class="container py-5">
    
    @if(session('error'))
    <div class="alert alert-danger mb-4">
        {{ session('error') }}
    </div>
    @endif
    
    <!-- Note Importante -->
    <div class="section-container mb-5">
        <div class="important-notice">
            <h2>Informations Importantes</h2>
            <div class="notice-content">
                <h3>TARIFS ÉTUDIANTS 🧑‍🎓 ET BONS CADEAUX</h3>
                <p>Pour toute prestation bénéficiant d'un tarif étudiant, veuillez contacter directement l'institut, car avec le système d'acompte on ne pourra pas appliquer les 20% en ligne.</p>
                <p>En ce qui concerne les bons cadeaux, merci de prendre également rendez-vous auprès de l'institut.</p>
                <p>La remise étudiante n'est pas applicable sur les forfaits laser et elle est non cumulable avec les offres en cours.</p>
            </div>
        </div>
    </div>
    
    <!-- Affichage dynamique des catégories et services -->
    @foreach($categories as $category)
    <div class="section-container mb-5">
        <h2 class="section-title">{{ $category->name }}</h2>
        
        @if($category->name == 'Épilation Laser Diode')
        <!-- Section des recommandations (spécifique à l'épilation laser) -->
        <div class="accordion mb-4" id="laserAccordion">
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingOne">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                        PROTOCOLE AVANT LA SÉANCE
                    </button>
                </h2>
                <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#laserAccordion">
                    <div class="accordion-body">
                        <ul>
                            <li>Corps : Raser la zone à traiter 24 à 48 heures avant la séance</li>
                            <li>Visage : Raser ou tondre la zone à traiter 24 à 48 heures avant la séance (⚠️ attention zone sensible)</li>
                            <li>Adapter le rasage au fur et à mesure des séances car les poils poussent de moins en moins rapidement</li>
                            <li>Ne pas mettre de crème anesthésiante</li>
                            <li>Le soleil est interdit durant quatre semaines. Il faut attendre que la peau est retrouvé sa couleur naturelle</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingTwo">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                        LE JOUR DU RENDEZ-VOUS
                    </button>
                </h2>
                <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#laserAccordion">
                    <div class="accordion-body">
                        <ul>
                            <li>Ne pas mettre de crème, ni de maquillage, ni de lait, ni d'huile ou de déodorant sur la zone à traiter (s'il y'en a, enlever le produit avec du démaquillant ou une lingette)</li>
                            <li>Ne pas mettre de crème anesthésiante</li>
                            <li>Utiliser des sous-vêtements, habits et linges blancs</li>
                            <li>Porter des lunettes de protection (mise à disposition)</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        @endif
        
        <!-- Liste des services organisés par sous-catégories -->
        <div class="row">
            @if($category->subcategories->count() > 0)
                @foreach($category->subcategories as $subcategory)
                    @if($subcategory->services->count() > 0)
                    <div class="col-md-6">
                        <div class="service-card">
                            <h3>{{ $subcategory->name }}</h3>
                            @foreach($subcategory->services as $service)
                            <div class="service-item">
                                <div class="service-details">
                                    <p class="service-name">{{ $service->name }}</p>
                                    @if($service->duration)
                                    <p class="service-duration">{{ $service->duration }}</p>
                                    @endif
                                    @if($service->description)
                                    <p class="service-description">{{ $service->description }}</p>
                                    @endif
                                </div>
                                <div class="service-actions">
                                    <p class="service-price">{{ $service->formatted_price }}</p>
                                    <a href="{{ route('rendez-vous.select-date-time', $service->id) }}" class="btn btn-sm btn-outline-primary ms-2">Réserver</a>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                @endforeach
            @endif
            
            <!-- Services sans sous-catégorie -->
            @if($category->services->count() > 0)
                <div class="col-md-6">
                    <div class="service-card">
                        @if($category->subcategories->count() == 0)
                            <h3>{{ $category->name }}</h3>
                        @else
                            <h3>Autres services</h3>
                        @endif
                        
                        @foreach($category->services as $service)
                        <div class="service-item">
                            <div class="service-details">
                                <p class="service-name">{{ $service->name }}</p>
                                @if($service->duration)
                                <p class="service-duration">{{ $service->duration }}</p>
                                @endif
                                @if($service->description)
                                <p class="service-description">{{ $service->description }}</p>
                                @endif
                            </div>
                            <div class="service-actions">
                                <p class="service-price">{{ $service->formatted_price }}</p>
                                <a href="{{ route('rendez-vous.select-date-time', $service->id) }}" class="btn btn-sm btn-outline-primary ms-2">Réserver</a>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
    @endforeach
    
    <!-- Note sur la réservation -->
    <div class="text-center mt-5" data-aos="fade-up">
        <p class="mb-3">Pour prendre rendez-vous, cliquez sur le bouton "Réserver" à côté du service désiré.</p>
    </div>
  </div>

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
            <li class="mb-2"><a href="{{ route('home') }}#home" class="text-white text-decoration-none">Accueil</a></li>
            <li class="mb-2"><a href="{{ route('home') }}#about" class="text-white text-decoration-none">À propos</a></li>
            <li class="mb-2"><a href="{{ route('home') }}#programmes" class="text-white text-decoration-none">Formations</a></li>
            <li class="mb-2"><a href="{{ route('contact') }}" class="text-white text-decoration-none">Contact</a></li>
          </ul>
        </div>
        
        <div class="col-md-4 col-lg-3 mb-4 mb-md-0">
          <h5 class="mb-4">Formations</h5>
          <ul class="list-unstyled">
            <li class="mb-2"><a href="https://www.seyes-academie.fr/copie-de-lash-lift-browlift-1" class="text-white text-decoration-none">Extensions de cils</a></li>
            <li class="mb-2"><a href="https://www.seyes-academie.fr/copie-de-lash-lift-browlift-teinture" class="text-white text-decoration-none">Microblading</a></li>
            <li class="mb-2"><a href="https://www.seyes-academie.fr/copie-de-lash-lift-browlift" class="text-white text-decoration-none">Onglerie</a></li>
            <li class="mb-2"><a href="https://www.seyes-academie.fr/copie-de-onglerie" class="text-white text-decoration-none">Blanchiment dentaire</a></li>
          </ul>
        </div>
        
        <div class="col-md-4 col-lg-3">
          <h5 class="mb-4">Contact</h5>
          <address class="mb-0">
            <p class="mb-2"><i class="fas fa-map-marker-alt me-2"></i> 11 Rue du Puits de Jouvence, 18000 Bourges</p>
            <p class="mb-2"><i class="fas fa-phone-alt me-2"></i> <a href="tel:0234648377" class="text-white">02 34 64 83 77</a></p>
            <p class="mb-2"><i class="fas fa-envelope me-2"></i> <a href="mailto:contact@seyes-academie.fr" class="text-white">contact@seyes-academie.fr</a></p>
          </address>
          <a href="{{ route('rdv') }}" class="btn btn-outline-light mt-3">Rendez-vous en ligne</a>
        </div>
      </div>
      
      <hr class="my-4 bg-light opacity-25">
      
      <div class="row align-items-center">
        <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
          <p class="mb-0">&copy; 2024 S-Eyes Académie. Tous droits réservés.</p>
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