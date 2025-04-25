<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset='utf-8'>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  
  <!-- Informations de base SEO -->
  <title>Contact | S-Eyes Académie | Bourges</title>
  <meta name="description" content="Contactez S-Eyes Académie à Bourges pour toutes vos questions sur nos formations professionnelles en esthétique et beauté.">
  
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
    
    /* Contact */
    .contact-section {
      background-color: #f9f9f9;
    }
    
    .contact-form input,
    .contact-form textarea {
      border: 1px solid #ddd;
      border-radius: 5px;
      padding: 12px;
      margin-bottom: 20px;
    }
    
    .contact-info {
      background-color: var(--primary-color);
      color: white;
      border-radius: 10px;
      padding: 30px;
    }
    
    .contact-info i {
      margin-right: 10px;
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
              <a class="nav-link active" href="{{ route('contact') }}">Contact</a>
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
      <h1 class="display-4 fw-bold mb-3" data-aos="fade-up">Contactez-nous</h1>
      <p class="lead" data-aos="fade-up" data-aos-delay="100">Nous sommes à votre disposition pour répondre à toutes vos questions</p>
    </div>
  </section>

  <!-- Contact Section -->
  <section class="py-5 contact-section">
    <div class="container">
      <div class="row g-5">
        <!-- Contact Form -->
        <div class="col-lg-7" data-aos="fade-right">
          <form method="POST" action="{{ route('contact.store') }}" class="contact-form p-4 bg-white rounded-3 shadow-sm">
            @csrf   

            @if(session('success'))
            <div class="alert alert-success mb-4">
              {{ session('success') }}
            </div>
            @endif

            @if($errors->any())
            <div class="alert alert-danger mb-4">
              <ul class="mb-0">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
            @endif
                   
            <div class="row">
              <div class="col-md-6">
                <div class="mb-3">
                  <label for="name" class="form-label">Nom complet*</label>
                  <input type="text" class="form-control" id="name" name="name" placeholder="Votre nom" value="{{ old('name') }}" required>
                </div>
              </div>
              <div class="col-md-6">
                <div class="mb-3">
                  <label for="email" class="form-label">Email*</label>
                  <input type="email" class="form-control" id="email" name="email" placeholder="Votre email" value="{{ old('email') }}" required>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-md-6">
                <div class="mb-3">
                  <label for="phone" class="form-label">Téléphone</label>
                  <input type="tel" class="form-control" id="phone" name="phone" placeholder="Votre numéro de téléphone" value="{{ old('phone') }}">
                </div>
              </div>
              <div class="col-md-6">
                <div class="mb-3">
                  <label for="subject" class="form-label">Objet</label>
                  <input type="text" class="form-control" id="subject" name="subject" placeholder="Objet de votre message" value="{{ old('subject') }}">
                </div>
              </div>
            </div>
            <div class="mb-3">
              <label for="message" class="form-label">Message*</label>
              <textarea class="form-control" id="message" name="message" rows="5" placeholder="Votre message" required>{{ old('message') }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary">Envoyer</button>
          </form>
        </div>
        
        <!-- Contact Info -->
        <div class="col-lg-5" data-aos="fade-left">
          <div class="contact-info h-100">
            <h3 class="mb-4">Informations de contact</h3>
            
            <div class="d-flex align-items-start mb-4">
              <i class="fas fa-map-marker-alt mt-1 me-3"></i>
              <div>
                <h5>Adresse</h5>
                <p class="mb-0">11 Rue du Puits de Jouvence<br>18000 Bourges, France</p>
              </div>
            </div>
            
            <div class="d-flex align-items-start mb-4">
              <i class="fas fa-phone-alt mt-1 me-3"></i>
              <div>
                <h5>Téléphone</h5>
                <p class="mb-0"><a href="tel:0234648377" class="text-white">02 34 64 83 77</a></p>
              </div>
            </div>
            
            <div class="d-flex align-items-start mb-4">
              <i class="fas fa-envelope mt-1 me-3"></i>
              <div>
                <h5>Email</h5>
                <p class="mb-0"><a href="mailto:contact@seyes-academie.fr" class="text-white">contact@seyes-academie.fr</a></p>
              </div>
            </div>
            
            <div class="d-flex align-items-start mb-4">
              <i class="fas fa-clock mt-1 me-3"></i>
              <div>
                <h5>Heures d'ouverture</h5>
                <p class="mb-0">Lundi - Vendredi: 9h - 18h<br>Samedi: 9h - 13h<br>Dimanche: Fermé</p>
              </div>
            </div>
            
            <div class="mt-4">
              <h5 class="mb-3">Suivez-nous</h5>
              <div class="social-icons">
                <a href="https://facebook.com/" target="_blank"><i class="fab fa-facebook"></i></a>
                <a href="https://instagram.com/" target="_blank"><i class="fab fa-instagram"></i></a>
                <a href="https://linkedin.com/" target="_blank"><i class="fab fa-linkedin"></i></a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Map Section -->
  <section class="map-section mt-5">
    <div class="container-fluid p-0">
      <div class="row g-0">
        <div class="col-12">
          <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2712.686559252347!2d2.39038!3d47.0874201!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47fa71ca9a0c94df%3A0x1c1b61794a5c9e02!2s11%20Rue%20du%20Puits%20de%20Jouvence%2C%2018000%20Bourges%2C%20France!5e0!3m2!1sfr!2sfr!4v1683021539798!5m2!1sfr!2sfr" 
                width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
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