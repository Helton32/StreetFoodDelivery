<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset='utf-8'>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  
  <!-- Informations de base SEO -->
  <title>Réservation confirmée | S-Eyes Académie</title>
  <meta name="description" content="Votre rendez-vous a été confirmé chez S-Eyes Académie à Bourges.">
  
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
      padding: 30px;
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
    
    .success-icon {
      font-size: 5rem;
      color: #28a745;
      margin-bottom: 20px;
    }
    
    .booking-info {
      background-color: #f9f9f9;
      padding: 20px;
      border-radius: 6px;
      margin: 30px 0;
    }
    
    .booking-detail {
      display: flex;
      justify-content: space-between;
      padding: 10px 0;
      border-bottom: 1px solid #eee;
    }
    
    .booking-detail:last-child {
      border-bottom: none;
    }
    
    .booking-value {
      font-weight: 600;
      text-align: right;
    }

    @media (max-width: 768px) {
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
      <h1 class="display-4 fw-bold mb-3" data-aos="fade-up">Réservation confirmée</h1>
      <p class="lead" data-aos="fade-up" data-aos-delay="100">Votre rendez-vous a été enregistré avec succès</p>
    </div>
  </section>

  <!-- Main Content -->
  <div class="container py-5">
    <div class="section-container text-center">
      <div class="success-icon">
        <i class="fas fa-check-circle"></i>
      </div>
      
      <h2 class="h3 mb-4">Merci pour votre réservation !</h2>
      <p class="lead mb-4">Votre rendez-vous a été confirmé. Nous avons envoyé un email de confirmation à {{ $rendezVous->client_email }}.</p>
      
      <div class="booking-info">
        <h3 class="h5 mb-3">Détails de votre rendez-vous</h3>
        
        <div class="booking-detail">
          <div class="booking-label">Référence :</div>
          <div class="booking-value">#{{ $rendezVous->id }}</div>
        </div>
        
        <div class="booking-detail">
          <div class="booking-label">Service :</div>
          <div class="booking-value">{{ $rendezVous->service->name }}</div>
        </div>
        
        <div class="booking-detail">
          <div class="booking-label">Date :</div>
          <div class="booking-value">{{ \Carbon\Carbon::parse($rendezVous->date)->locale('fr')->isoFormat('dddd D MMMM YYYY') }}</div>
        </div>
        
        <div class="booking-detail">
          <div class="booking-label">Heure :</div>
          <div class="booking-value">{{ $rendezVous->start_time }} - {{ $rendezVous->end_time }}</div>
        </div>
        
        <div class="booking-detail">
          <div class="booking-label">Nom :</div>
          <div class="booking-value">{{ $rendezVous->client_name }}</div>
        </div>
        
        <div class="booking-detail">
          <div class="booking-label">Prix :</div>
          <div class="booking-value">{{ $rendezVous->service->formatted_price }}</div>
        </div>
      </div>
      
      <div class="alert alert-info">
        <h4 class="alert-heading h5">Rappel important</h4>
        <p>Merci de vous présenter 10 minutes avant l'heure de votre rendez-vous.</p>
        <p class="mb-0">En cas d'empêchement, veuillez nous contacter au <a href="tel:0234648377" class="alert-link">02 34 64 83 77</a> au moins 24h à l'avance.</p>
      </div>
      
      <div class="mt-4">
        <a href="{{ route('home') }}" class="btn btn-primary me-2">Retour à l'accueil</a>
        <a href="{{ route('rdv') }}" class="btn btn-outline-primary">Réserver un autre service</a>
      </div>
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
            <li class="mb-2"><a href="#" class="text-white text-decoration-none">Extensions de cils</a></li>
            <li class="mb-2"><a href="#" class="text-white text-decoration-none">Microblading</a></li>
            <li class="mb-2"><a href="#" class="text-white text-decoration-none">Onglerie</a></li>
            <li class="mb-2"><a href="#" class="text-white text-decoration-none">Blanchiment dentaire</a></li>
          </ul>
        </div>
        
        <div class="col-md-4 col-lg-3">
          <h5 class="mb-4">Contact</h5>
          <address class="mb-0">
            <p class="mb-2"><i class="fas fa-map-marker-alt me-2"></i> 11 Rue du Puits de Jouvence, 18000 Bourges</p>
            <p class="mb-2"><i class="fas fa-phone-alt me-2"></i> <a href="tel:0234648377" class="text-white">02 34 64 83 77</a></p>
            <p class="mb-2"><i class="fas fa-envelope me-2"></i> <a href="mailto:contact@seyes-academie.fr" class="text-white">contact@seyes-academie.fr</a></p>
          </address>
        </div>
      </div>
      
      <hr class="my-4 bg-light opacity-25">
      
      <div class="row align-items-center">
        <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
          <p class="mb-0">&copy; 2024 S-Eyes Académie. Tous droits réservés.</p>
        </div>
        <div class="col-md-6 text-center text-md-end">
          <ul class="list-inline mb-0">
            <li class="list-inline-item"><a href="#" class="text-white">Mentions légales</a></li>
            <li class="list-inline-item ms-3"><a href="#" class="text-white">CGV</a></li>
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