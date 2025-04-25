<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset='utf-8'>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  
  <!-- Informations de base SEO -->
  <title>S-Eyes Académie | Centre de Formation Beauté | Bourges</title>
  <meta name="description" content="S-Eyes Académie à Bourges - Centre de formation professionnel en esthétique et beauté. Extensions de cils, microblading, onglerie et formations certifiées Qualiopi.">
  <meta name="keywords" content="formation beauté, esthétique Bourges, extensions cils, microblading, S-Eyes Académie, Qualiopi">
  
  <!-- Open Graph pour les réseaux sociaux -->
  <meta property="og:title" content="S-Eyes Académie | Centre de Formation Beauté | Bourges">
  <meta property="og:description" content="Centre de formation professionnel en esthétique et beauté. Extensions de cils, microblading, onglerie et formations certifiées Qualiopi.">
  <meta property="og:image" content="https://static.wixstatic.com/media/a14b70_4dd71ae8e3b34f86b7bcac9a2388cada~mv2.png">
  <meta property="og:url" content="https://www.seyes-academie.fr">
  <meta property="og:type" content="website">
  
  <!-- Favicon -->
  <link rel="icon" sizes="192x192" href="https://static.parastorage.com/client/pfavico.ico" type="image/x-icon"/>
  <link rel="shortcut icon" href="https://static.parastorage.com/client/pfavico.ico" type="image/x-icon"/>
  <link rel="apple-touch-icon" href="https://static.parastorage.com/client/pfavico.ico" type="image/x-icon"/>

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
    
    /* Hero Section */
    .hero {
      background-image: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url('https://static.wixstatic.com/media/a14b70_6d364b68a4b04f20b103fb6cfc448cfe~mv2.jpg');
      background-size: cover;
      background-position: center;
      color: white;
      padding: 150px 0;
      position: relative;
    }
    
    /* Programmes */
    .programme-card {
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
      transition: transform 0.3s ease;
      height: 100%;
    }
    
    .programme-card:hover {
      transform: translateY(-5px);
    }
    
    .programme-img {
      height: 200px;
      object-fit: cover;
    }
    
    /* Témoignages */
    .testimonial-card {
      background-color: #fff;
      border-radius: 10px;
      padding: 20px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.05);
      margin-bottom: 20px;
    }
    
    .testimonial-img {
      width: 80px;
      height: 80px;
      border-radius: 50%;
      object-fit: cover;
      margin-right: 20px;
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
    
    /* Certifications */
    .certification-img {
      height: 80px;
      object-fit: contain;
      margin: 0 20px;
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
      .hero {
        padding: 100px 0;
      }
      
      .navbar-brand img {
        max-height: 60px;
      }
      
      .certification-img {
        height: 60px;
        margin: 0 10px 10px;
      }
    }
  </style>

  <meta name="format-detection" content="telephone=no">
  <meta name="skype_toolbar" content="skype_toolbar_parser_compatible">
  <!-- Google Site Verification -->
  <meta name="google-site-verification" content="8PZ8ak59TMM_Y_GHxFkkyeGSaLwaIZQwmBFAAUxk_ZQ">
</head>

<body data-bs-spy="scroll" data-bs-target="#navbarNav">
  <!-- Header / Navigation -->
  <header>
    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
      <div class="container">
        <a class="navbar-brand" href="https://www.seyes-academie.fr">
          <img src="https://static.wixstatic.com/media/a14b70_4dd71ae8e3b34f86b7bcac9a2388cada~mv2.png" alt="Logo S-Eyes Académie">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item">
              <a class="nav-link active" href="#home">Accueil</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#about">À Propos</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#programmes">Formations</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{ route('shop.index') }}">Boutique</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{ route('contact') }}">Contact</a>
            </li>
            <li class="nav-item">
              <a class="btn btn-primary ms-2" href="{{ route('rdv') }}">Rendez-vous en ligne</a>
            </li>
            <li class="nav-item">
              <a class="nav-link position-relative" href="{{ route('cart') }}">
                <i class="fas fa-shopping-cart"></i>
                @php
                  $cartCount = count(session('cart', []));
                @endphp
                @if($cartCount > 0)
                  <span class="cart-counter" style="position: absolute; top: -8px; right: -8px; background-color: #c6a47e; color: white; border-radius: 50%; width: 20px; height: 20px; font-size: 12px; display: flex; align-items: center; justify-content: center;">{{ $cartCount }}</span>
                @endif
              </a>
            </li>
          </ul>
        </div>
      </div>
    </nav>
  </header>

  <!-- Hero Section -->
  <section id="home" class="hero">
    <div class="container text-center">
      <div data-aos="fade-up">
        <h1 class="display-4 fw-bold mb-4">Bienvenue chez S-EYES ACADÉMIE</h1>
        <p class="lead mb-5">CENTRE DE FORMATION ET INSTITUT DE BEAUTÉ</p>
        <div class="d-flex justify-content-center gap-3">
          <a href="#programmes" class="btn btn-primary btn-lg">Découvrir nos formations</a>
          <a href="{{ route('rdv') }}" class="btn btn-outline-light btn-lg">Prendre rendez-vous</a>
        </div>
      </div>
    </div>
  </section>

  <!-- À Propos Section -->
  <section id="about" class="py-5">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6 mb-4 mb-lg-0">
          <div data-aos="fade-right">
            <img src="https://static.wixstatic.com/media/a14b70_6d364b68a4b04f20b103fb6cfc448cfe~mv2.jpg" alt="S-Eyes Académie" class="img-fluid rounded-3 shadow">
          </div>
        </div>
        <div class="col-lg-6">
          <div data-aos="fade-left">
            <h2 class="display-5 fw-bold mb-4">Découvrez votre centre de formation</h2>
            <p class="lead mb-4">S EYES ACADÉMIE est un organisme de formation professionnel spécialisé dans les métiers de l'esthétique et de la beauté.</p>
            <p class="mb-4">Situé à Bourges, notre centre propose des formations qualifiantes et certifiantes, reconnues par l'État et certifiées Qualiopi.</p>
            <p class="mb-4">Nos formations sont dispensées par des professionnels expérimentés, passionnés par leur métier et soucieux de transmettre leur savoir-faire.</p>
            <div class="d-flex align-items-center mb-4">
              <div class="me-4">
                <i class="fas fa-medal fa-2x text-primary"></i>
              </div>
              <div>
                <h5>Formations certifiées Qualiopi</h5>
                <p class="mb-0">Gage de qualité pour vos financements OPCO</p>
              </div>
            </div>
            <div class="d-flex align-items-center">
              <div class="me-4">
                <i class="fas fa-user-graduate fa-2x text-primary"></i>
              </div>
              <div>
                <h5>Formatrices expérimentées</h5>
                <p class="mb-0">Des professionnelles en activité pour un apprentissage concret</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Map Section -->
  <section class="map-section">
    <div class="container-fluid p-0">
      <div class="row g-0">
        <div class="col-12">
          <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2712.686559252347!2d2.39038!3d47.0874201!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47fa71ca9a0c94df%3A0x1c1b61794a5c9e02!2s11%20Rue%20du%20Puits%20de%20Jouvence%2C%2018000%20Bourges%2C%20France!5e0!3m2!1sfr!2sfr!4v1683021539798!5m2!1sfr!2sfr" 
                width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
      </div>
    </div>
  </section>

  <!-- Documents Section -->
  <section class="py-5 bg-light">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-8 text-center">
          <h2 class="h3 mb-4">Documents et informations pratiques</h2>
          <div class="row justify-content-center">
            <div class="col-md-4 mb-3">
              <a href="https://www.seyes-academie.fr/_files/ugd/a14b70_995104fdc7b444f383786c838878cb3d.pdf" target="_blank" class="d-block p-3 bg-white rounded shadow-sm text-decoration-none text-dark">
                <i class="fas fa-file-pdf text-danger mb-2 d-block fs-3"></i>
                <span>Livret d'accueil</span>
              </a>
            </div>
            <div class="col-md-4 mb-3">
              <a href="https://www.seyes-academie.fr/_files/ugd/a14b70_8fad273a692447829c8004c76a14acf3.pdf" target="_blank" class="d-block p-3 bg-white rounded shadow-sm text-decoration-none text-dark">
                <i class="fas fa-file-contract text-primary mb-2 d-block fs-3"></i>
                <span>CGV Formations</span>
              </a>
            </div>
            <div class="col-md-4 mb-3">
              <a href="https://www.seyes-academie.fr/_files/ugd/a14b70_5195cddcfb9447709ebe92f1a885844e.pdf" target="_blank" class="d-block p-3 bg-white rounded shadow-sm text-decoration-none text-dark">
                <i class="fas fa-file-invoice text-success mb-2 d-block fs-3"></i>
                <span>CGV Prestations</span>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 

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
    
    // Form submission handling
    const contactForm = document.querySelector('.contact-form');
    const formSuccess = document.getElementById('form-success');
    
    if (contactForm) {
      contactForm.addEventListener('submit', (e) => {
        e.preventDefault();
        
        // Here you would normally send the form data to your server
        // For demo purposes, we'll just show the success message
        formSuccess.classList.remove('d-none');
        contactForm.reset();
        
        // Hide success message after 5 seconds
        setTimeout(() => {
          formSuccess.classList.add('d-none');
        }, 5000);
      });
    }
  </script>
</body>
</html>

  <!-- Programmes Section -->
<section id="programmes" class="py-5 bg-light">
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-up">
      <h2 class="display-5 fw-bold mb-3">Nos programmes de formation</h2>
      <p class="lead">Découvrez nos formations professionnelles en beauté et esthétique</p>
    </div>

    <div class="row g-4">
      @foreach($formations as $key => $formation)
        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="{{ 100 * ($key + 1) }}">
          <div class="programme-card">
            <img src="{{ $formation->image_url }}" class="card-img-top programme-img" alt="{{ $formation->title }}">
            <div class="card-body p-4">
              <h3 class="card-title h5 fw-bold">{{ $formation->title }}</h3>
              <p class="card-text">{{ $formation->description }}</p>
              <a href="{{ route('formations.detail', ['slug' => $formation->slug]) }}" class="btn btn-outline-primary mt-3">En savoir plus</a>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>

  <!-- Certification Section -->
  <section class="py-5">
    <div class="container">
      <div class="row justify-content-center align-items-center">
        <div class="col-lg-6 mb-4 mb-lg-0">
          <div data-aos="fade-right">
            <h2 class="display-6 fw-bold mb-4">Formation certifiée Qualiopi</h2>
            <p class="lead mb-4">Notre centre de formation est certifié Qualiopi, gage de qualité pour vos formations professionnelles.</p>
            <p class="mb-4">Cette certification vous permet d'accéder aux financements publics et mutualisés (OPCO, CPF, Pôle Emploi...).</p>
            <a href="https://www.seyes-academie.fr/_files/ugd/a14b70_540c04a2530645b992d417252950ec7c.pdf" target="_blank" class="btn btn-primary">Voir notre certification</a>
          </div>
        </div>
        <div class="col-lg-5 offset-lg-1 text-center">
          <div data-aos="fade-left">
            <div class="row justify-content-center">
              <div class="col-6 col-sm-4 mb-4">
                <img src="https://static.wixstatic.com/media/a14b70_62af7a1625934e6d95bcec19ae1ee84e~mv2.png" alt="FAFCEA" class="img-fluid certification-img">
              </div>
              <div class="col-6 col-sm-4 mb-4">
                <img src="https://static.wixstatic.com/media/a14b70_40ed6ca1e24049be949d220947adb21f~mv2.png" alt="Certification Qualiopi" class="img-fluid certification-img">
              </div>
              <div class="col-6 col-sm-4 mb-4">
                <img src="https://static.wixstatic.com/media/a14b70_6708a681c560413f97f5ec3503c743ae~mv2.png" alt="CPF" class="img-fluid certification-img">
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Section intentionnellement retirée - Témoignages -->

  <!-- CTA pour rediriger vers la page contact -->
  <section class="py-5 bg-light">
    <div class="container text-center">
      <div data-aos="fade-up">
        <h2 class="display-5 fw-bold mb-3">Des questions ?</h2>
        <p class="lead mb-4">Nous sommes à votre écoute pour vous accompagner dans votre projet de formation</p>
        <a href="{{ route('contact') }}" class="btn btn-primary btn-lg">Contactez-nous</a>
      </div>
    </div>
  </section>
            Footer -->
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
            <li class="mb-2"><a href="#home" class="text-white text-decoration-none">Accueil</a></li>
            <li class="mb-2"><a href="#about" class="text-white text-decoration-none">À propos</a></li>
            <li class="mb-2"><a href="#programmes" class="text-white text-decoration-none">Formations</a></li>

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
            <li class="mb-2"><a href="https://www.seyes-academie.fr/general-7" class="text-white text-decoration-none">Pack regard</a></li>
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