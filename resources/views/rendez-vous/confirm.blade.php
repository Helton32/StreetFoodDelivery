<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset='utf-8'>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  
  <!-- Informations de base SEO -->
  <title>Confirmation | {{ $service->name }} | S-Eyes Académie</title>
  <meta name="description" content="Confirmez votre rendez-vous pour {{ $service->name }} chez S-Eyes Académie à Bourges.">
  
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
    
    .booking-steps {
      display: flex;
      justify-content: space-between;
      margin-bottom: 30px;
      position: relative;
    }
    
    .booking-step {
      flex: 1;
      text-align: center;
      position: relative;
    }
    
    .step-number {
      width: 40px;
      height: 40px;
      background-color: #ccc;
      color: white;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 10px;
      font-weight: bold;
    }
    
    .booking-step.active .step-number {
      background-color: var(--primary-color);
    }
    
    .booking-step.completed .step-number {
      background-color: var(--accent-color);
    }
    
    .step-line {
      position: absolute;
      top: 20px;
      left: 0;
      right: 0;
      height: 2px;
      background-color: #ccc;
      z-index: -1;
    }
    
    .step-title {
      font-size: 0.9rem;
      font-weight: 600;
    }
    
    .service-summary {
      background-color: #f9f9f9;
      padding: 20px;
      border-radius: 6px;
      margin-bottom: 30px;
    }
    
    .summary-title {
      font-size: 1.1rem;
      font-weight: 600;
      margin-bottom: 15px;
      color: var(--primary-color);
    }
    
    .summary-item {
      display: flex;
      justify-content: space-between;
      margin-bottom: 10px;
    }
    
    .form-label {
      font-weight: 500;
    }
    
    @media (max-width: 768px) {
      .booking-steps {
        flex-direction: column;
        gap: 15px;
      }
      
      .step-line {
        display: none;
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
      <h1 class="display-4 fw-bold mb-3" data-aos="fade-up">Confirmation</h1>
      <p class="lead" data-aos="fade-up" data-aos-delay="100">Finalisez votre réservation</p>
    </div>
  </section>

  <!-- Main Content -->
  <div class="container py-5">
    
    @if(session('error'))
    <div class="alert alert-danger mb-4">
        {{ session('error') }}
    </div>
    @endif
    
    <!-- Étapes de réservation -->
    <div class="booking-steps mb-4">
      <div class="step-line"></div>
      <div class="booking-step completed">
        <div class="step-number">1</div>
        <div class="step-title">Service</div>
      </div>
      <div class="booking-step completed">
        <div class="step-number">2</div>
        <div class="step-title">Date & Heure</div>
      </div>
      <div class="booking-step active">
        <div class="step-number">3</div>
        <div class="step-title">Coordonnées</div>
      </div>
      <div class="booking-step">
        <div class="step-number">4</div>
        <div class="step-title">Confirmation</div>
      </div>
    </div>
    
    <div class="row">
      <div class="col-lg-8">
        <div class="section-container">
          <h2 class="section-title">Vos coordonnées</h2>
          
          @if ($errors->any())
            <div class="alert alert-danger mb-4">
              <ul class="mb-0">
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
          @endif
          
          <form id="booking-form" action="{{ route('rendez-vous.store') }}" method="POST">
            @csrf
            
            <input type="hidden" name="service_id" value="{{ $service->id }}">
            <input type="hidden" name="date" value="{{ $date->format('Y-m-d') }}">
            <input type="hidden" name="start_time" value="{{ $startTime }}">
            <input type="hidden" name="end_time" value="{{ $endTime }}">
            
            <div class="row mb-4">
              <div class="col-md-6 mb-3 mb-md-0">
                <label for="client_name" class="form-label">Nom complet*</label>
                <input type="text" class="form-control" id="client_name" name="client_name" value="{{ auth()->check() ? auth()->user()->name : old('client_name') }}" required>
              </div>
              <div class="col-md-6">
                <label for="client_email" class="form-label">Email*</label>
                <input type="email" class="form-control" id="client_email" name="client_email" value="{{ auth()->check() ? auth()->user()->email : old('client_email') }}" required>
              </div>
            </div>
            
            <div class="mb-4">
              <label for="client_phone" class="form-label">Téléphone</label>
              <input type="tel" class="form-control" id="client_phone" name="client_phone" value="{{ old('client_phone') }}">
              <div class="form-text">Nous vous contacterons à ce numéro en cas de besoin.</div>
            </div>
            
            <div class="mb-4">
              <label for="notes" class="form-label">Notes (facultatif)</label>
              <textarea class="form-control" id="notes" name="notes" rows="3">{{ old('notes') }}</textarea>
              <div class="form-text">Indiquez toute information que vous jugez utile pour votre rendez-vous.</div>
            </div>
            
            <div class="mt-4 d-flex justify-content-between">
              <a href="{{ url()->previous() }}" class="btn btn-outline-secondary">Retour</a>
              <button type="submit" class="btn btn-primary">Confirmer</button>
            </div>
          </form>
        </div>
      </div>
      
      <div class="col-lg-4">
        <div class="section-container">
          <h3 class="section-title">Résumé de votre rendez-vous</h3>
          
          <div class="service-summary">
            <div class="summary-item">
              <span>Service :</span>
              <span><strong>{{ $service->name }}</strong></span>
            </div>
            <div class="summary-item">
              <span>Date :</span>
              <span>{{ $date->locale('fr')->isoFormat('dddd D MMMM YYYY') }}</span>
            </div>
            <div class="summary-item">
              <span>Heure :</span>
              <span>{{ $startTime }} - {{ $endTime }}</span>
            </div>
            @if($service->duration)
            <div class="summary-item">
              <span>Durée :</span>
              <span>{{ $service->duration }}</span>
            </div>
            @endif
            <hr>
            <div class="summary-item">
              <span><strong>Prix total :</strong></span>
              <span><strong>{{ $service->formatted_price }}</strong></span>
            </div>
          </div>
          
          <div class="mt-4">
            <div class="alert alert-info">
              <h4 class="alert-heading h5">Informations utiles</h4>
              <p>Merci de vous présenter 10 minutes avant l'heure du rendez-vous.</p>
              <p class="mb-0">En cas d'annulation, merci de nous prévenir au moins 24h à l'avance.</p>
            </div>
          </div>
        </div>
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