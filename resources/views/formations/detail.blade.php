<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset='utf-8'>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  
  <!-- Informations de base SEO -->
  <title>{{ $formation->name }} | S-Eyes Académie | Bourges</title>
  <meta name="description" content="Formation professionnelle en {{ $formation->name }} à Bourges. Apprenez les techniques avec S-Eyes Académie, centre de formation certifié Qualiopi.">
  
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
      background-image: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url('{{ $formation->image ? asset($formation->image) : "https://via.placeholder.com/1200x600.png?text=Formation" }}');
      background-size: cover;
      background-position: center;
      color: white;
      padding: 80px 0;
      position: relative;
    }
    
    /* Feature Cards */
    .feature-card {
      background-color: #fff;
      border-radius: 10px;
      padding: 30px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.05);
      height: 100%;
      transition: transform 0.3s ease;
    }
    
    .feature-card:hover {
      transform: translateY(-5px);
    }
    
    .feature-icon {
      width: 70px;
      height: 70px;
      background-color: var(--accent-color);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 20px;
      color: white;
      font-size: 1.5rem;
    }
    
    /* Program Section */
    .program-card {
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
      margin-bottom: 30px;
    }
    
    .program-header {
      background-color: var(--primary-color);
      color: white;
      padding: 15px 20px;
    }
    
    .program-body {
      padding: 20px;
      background-color: white;
    }
    
    .program-item {
      display: flex;
      justify-content: space-between;
      padding: 10px 0;
      border-bottom: 1px solid #eee;
    }
    
    .program-item:last-child {
      border-bottom: none;
    }
    
    /* Gallery */
    .gallery-img {
      border-radius: 10px;
      overflow: hidden;
      margin-bottom: 20px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .gallery-img img {
      transition: transform 0.3s ease;
    }
    
    .gallery-img:hover img {
      transform: scale(1.05);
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
    
    /* Animation des sections au scroll */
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
      .navbar-brand img {
        max-height: 60px;
      }
      
      .page-banner {
        padding: 60px 0;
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
              <a class="nav-link active" href="{{ route('formations') }}">Formations</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{ route('contact') }}">Contact</a>
            </li>
            <li class="nav-item">
              <a class="btn btn-primary ms-2" href="{{ route('rdv') }}">Rendez-vous en ligne</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>
  </header>

  <!-- Page Banner -->
  <section class="page-banner">
    <div class="container text-center">
      <h1 class="display-4 fw-bold mb-3" data-aos="fade-up">Formation en {{ $formation->name }}</h1>
      <p class="lead" data-aos="fade-up" data-aos-delay="100">
        @if($formation->duration)
          Formation de {{ $formation->duration }} minutes
        @else
          Maîtrisez les techniques professionnelles
        @endif
      </p>
    </div>
  </section>

  <!-- Introduction Section -->
  <section class="py-5">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6 mb-4 mb-lg-0" data-aos="fade-right">
          <img src="{{ $formation->image ? asset($formation->image) : 'https://via.placeholder.com/600x400.png?text=' . urlencode($formation->name) }}" alt="{{ $formation->name }}" class="img-fluid rounded-3 shadow">
        </div>
        <div class="col-lg-6" data-aos="fade-left">
          <h2 class="display-6 fw-bold mb-4">Pourquoi choisir cette formation ?</h2>
          <p class="lead mb-4">{{ $formation->description }}</p>
          
          @if($formation->prerequisites)
          <div class="mb-4">
            <h5 class="fw-bold">Prérequis</h5>
            <p>{{ $formation->prerequisites }}</p>
          </div>
          @endif
          
          @if($formation->level)
          <div class="mb-4">
            <h5 class="fw-bold">Niveau</h5>
            <p>{{ $formation->level }}</p>
          </div>
          @endif
          
          <a href="{{ route('contact') }}" class="btn btn-primary">Demander plus d'informations</a>
        </div>
      </div>
    </div>
  </section>

  @if($formation->benefits)
  <!-- Features Section -->
  <section class="py-5 bg-light">
    <div class="container">
      <div class="text-center mb-5" data-aos="fade-up">
        <h2 class="display-5 fw-bold mb-3">Les avantages de notre formation</h2>
        <p class="lead">Une formation complète et professionnelle pour réussir dans ce domaine</p>
      </div>
      
      <div class="row g-4">
        <!-- Les avantages peuvent être extraits du champ benefits s'il est formaté correctement -->
        <!-- Pour l'instant, nous affichons simplement le texte des avantages -->
        <div class="col-12" data-aos="fade-up">
          <div class="feature-card">
            <div class="row">
              <div class="col-md-2 text-center mb-3 mb-md-0">
                <div class="feature-icon mx-auto">
                  <i class="fas fa-award"></i>
                </div>
              </div>
              <div class="col-md-10">
                <p>{{ $formation->benefits }}</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  @endif

  <!-- Pricing Section -->
  <section class="py-5 bg-light">
    <div class="container">
      <div class="text-center mb-5" data-aos="fade-up">
        <h2 class="display-5 fw-bold mb-3">Tarifs et inscription</h2>
        <p class="lead">Investissez dans votre avenir professionnel</p>
      </div>
      
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <div class="bg-white p-4 p-md-5 rounded-3 shadow-sm text-center" data-aos="fade-up">
            <h3 class="h4 fw-bold mb-4">Formation en {{ $formation->name }}</h3>
            <div class="d-flex justify-content-center mb-3">
              <span class="display-4 fw-bold">{{ number_format($formation->price) }}€</span>
              <span class="align-self-end ms-2 mb-2 text-muted">TTC</span>
            </div>
            <p class="text-muted mb-4">
              @if($formation->duration)
                Formation de {{ $formation->duration }} minutes
                <br>Groupe de 4 personnes maximum
              @else
                Formation professionnelle
              @endif
            </p>
            <ul class="list-unstyled mb-4">
              <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Support de cours complet</li>
              <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Kit de démarrage inclus</li>
              <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Pratique sur modèles réels</li>
              <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Certification officielle</li>
              <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Suivi post-formation</li>
            </ul>
            <div class="d-grid">
              <a href="{{ route('contact') }}" class="btn btn-primary btn-lg">S'inscrire à la formation</a>
            </div>
            <p class="mt-3 small text-muted">Possibilité de financement par OPCO, Pôle Emploi, CPF</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  @if(isset($relatedFormations) && count($relatedFormations) > 0)
  <!-- Related Formations Section -->
  <section class="py-5">
    <div class="container">
      <div class="text-center mb-5" data-aos="fade-up">
        <h2 class="display-5 fw-bold mb-3">Formations associées</h2>
        <p class="lead">Découvrez d'autres formations qui pourraient vous intéresser</p>
      </div>
      
      <div class="row g-4">
        @foreach($relatedFormations as $relatedFormation)
        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
          <div class="card h-100 shadow-sm">
            <img src="{{ $relatedFormation->image ? asset($relatedFormation->image) : 'https://via.placeholder.com/600x400.png?text=' . urlencode($relatedFormation->name) }}" 
                 class="card-img-top" alt="{{ $relatedFormation->name }}" style="height: 200px; object-fit: cover;">
            <div class="card-body">
              <h5 class="card-title">{{ $relatedFormation->name }}</h5>
              <p class="card-text">{{ Str::limit($relatedFormation->description, 100) }}</p>
              <div class="d-flex justify-content-between align-items-center">
                <span class="fw-bold text-primary">{{ number_format($relatedFormation->price, 0, ',', ' ') }}€</span>
                <a href="{{ route('formations.detail', ['slug' => str_replace(' ', '-', strtolower($relatedFormation->name))]) }}" class="btn btn-sm btn-outline-primary">En savoir plus</a>
              </div>
            </div>
          </div>
        </div>
        @endforeach
      </div>
    </div>
  </section>
  @endif

  <!-- CTA Section -->
  <section class="py-5 bg-light">
    <div class="container text-center">
      <div data-aos="fade-up">
        <h2 class="display-5 fw-bold mb-3">Prêt(e) à vous lancer ?</h2>
        <p class="lead mb-4">Inscrivez-vous à notre prochaine session de formation et développez de nouvelles compétences recherchées</p>
        <div class="d-flex justify-content-center gap-3">
          <a href="{{ route('contact') }}" class="btn btn-primary btn-lg">Contactez-nous</a>
          <a href="{{ route('rdv') }}" class="btn btn-outline-primary btn-lg">Prendre rendez-vous</a>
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
            <li class="mb-2"><a href="{{ route('home') }}#home" class="text-white text-decoration-none">Accueil</a></li>
            <li class="mb-2"><a href="{{ route('home') }}#about" class="text-white text-decoration-none">À propos</a></li>
            <li class="mb-2"><a href="{{ route('formations') }}" class="text-white text-decoration-none">Formations</a></li>
            <li class="mb-2"><a href="{{ route('contact') }}" class="text-white text-decoration-none">Contact</a></li>
          </ul>
        </div>
        
        <div class="col-md-4 col-lg-3 mb-4 mb-md-0">
          <h5 class="mb-4">Formations</h5>
          <ul class="list-unstyled">
            <li class="mb-2"><a href="{{ route('formations.detail', ['slug' => 'extensions-de-cils']) }}" class="text-white text-decoration-none">Extensions de cils</a></li>
            <li class="mb-2"><a href="{{ route('formations.detail', ['slug' => 'microblading']) }}" class="text-white text-decoration-none">Microblading</a></li>
            <li class="mb-2"><a href="{{ route('formations.detail', ['slug' => 'onglerie']) }}" class="text-white text-decoration-none">Onglerie</a></li>
            <li class="mb-2"><a href="{{ route('formations.detail', ['slug' => 'blanchiment-dentaire']) }}" class="text-white text-decoration-none">Blanchiment dentaire</a></li>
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