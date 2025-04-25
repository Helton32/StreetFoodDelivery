<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset='utf-8'>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  
  <!-- Informations de base SEO -->
  <title>Réservation | {{ $service->name }} | S-Eyes Académie</title>
  <meta name="description" content="Réservez votre rendez-vous en ligne pour {{ $service->name }} chez S-Eyes Académie à Bourges.">
  
  <!-- Polices Google -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Raleway:wght@300;400;600&display=swap" rel="stylesheet">
  
  <!-- Font Awesome pour icônes -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <!-- Flatpickr CSS pour le calendrier -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
  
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
    
    .date-picker-container {
      margin-bottom: 30px;
    }
    
    .date-picker {
      padding: 12px 15px;
      border-radius: 6px;
      border: 1px solid #ddd;
      width: 100%;
      font-size: 1rem;
      cursor: pointer;
    }
    
    .time-slots-container {
      margin-top: 30px;
    }
    
    .time-slots {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
      gap: 10px;
      margin-top: 20px;
    }
    
    .time-slot {
      padding: 10px;
      text-align: center;
      background-color: #f8f9fa;
      border-radius: 6px;
      cursor: pointer;
      border: 1px solid #ddd;
      transition: all 0.3s;
    }
    
    .time-slot:hover {
      border-color: var(--primary-color);
      background-color: #f0f0f0;
    }
    
    .time-slot.selected {
      background-color: var(--primary-color);
      color: white;
      border-color: var(--primary-color);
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
      
      .time-slots {
        grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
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
      <h1 class="display-4 fw-bold mb-3" data-aos="fade-up">Réservation</h1>
      <p class="lead" data-aos="fade-up" data-aos-delay="100">Choisissez la date et l'heure de votre rendez-vous</p>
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
      <div class="booking-step active">
        <div class="step-number">2</div>
        <div class="step-title">Date & Heure</div>
      </div>
      <div class="booking-step">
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
          <h2 class="section-title">Date et heure de votre rendez-vous</h2>
          
          <!-- Résumé du service -->
          <div class="service-summary mb-4">
            <h3 class="summary-title">Détails du service</h3>
            <div class="summary-item">
              <span>Service :</span>
              <span><strong>{{ $service->name }}</strong></span>
            </div>
            @if($service->duration)
            <div class="summary-item">
              <span>Durée :</span>
              <span>{{ $service->duration }}</span>
            </div>
            @endif
            <div class="summary-item">
              <span>Prix :</span>
              <span>{{ $service->formatted_price }}</span>
            </div>
          </div>
          
          <!-- Sélection de la date -->
          <div class="date-picker-container">
            <label for="date-picker" class="form-label">Sélectionnez une date</label>
            <input type="text" id="date-picker" class="date-picker form-control" placeholder="Cliquez pour choisir une date">
          </div>
          
          <!-- Sélection de l'heure -->
          <div class="time-slots-container" id="time-slots-container" style="display: none;">
            <h3 class="mb-3">Créneaux horaires disponibles</h3>
            <div class="spinner-border text-primary mb-3" role="status" id="loading-spinner">
              <span class="visually-hidden">Chargement...</span>
            </div>
            <div class="time-slots" id="time-slots">
              <!-- Les créneaux seront ajoutés dynamiquement par JS -->
            </div>
            <div class="text-danger mt-3" id="no-slots-message" style="display: none;">
              Aucun créneau disponible pour cette date. Veuillez sélectionner une autre date.
            </div>
          </div>
          
          <!-- Bouton de validation -->
          <div class="mt-4 d-flex justify-content-between">
            <a href="{{ route('rdv') }}" class="btn btn-outline-secondary">Retour</a>
            <button type="button" id="continue-btn" class="btn btn-primary" disabled>Continuer</button>
          </div>
        </div>
      </div>
      
      <div class="col-lg-4">
        <div class="section-container">
          <h3 class="section-title">Votre rendez-vous</h3>
          
          <div id="booking-summary">
            <div class="mb-3">
              <strong>Service :</strong> {{ $service->name }}
            </div>
            <div class="mb-3">
              <strong>Date :</strong> <span id="selected-date-display">Non sélectionnée</span>
            </div>
            <div class="mb-3">
              <strong>Heure :</strong> <span id="selected-time-display">Non sélectionnée</span>
            </div>
            <hr>
            <div class="mb-3 h5">
              <strong>Prix total :</strong> {{ $service->formatted_price }}
            </div>
          </div>
          
          <div class="mt-4">
            <div class="alert alert-info">
              <h4 class="alert-heading h5">Information</h4>
              <p class="mb-0">Merci de vous présenter 10 minutes avant l'heure du rendez-vous.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
    
    <!-- Formulaire caché pour la soumission -->
    <form id="booking-form" action="{{ route('rendez-vous.confirm') }}" method="GET" style="display: none;">
      @csrf
      <input type="hidden" name="service_id" value="{{ $service->id }}">
      <input type="hidden" name="date" id="selected-date">
      <input type="hidden" name="start_time" id="selected-time">
    </form>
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
  
  <!-- Flatpickr JS pour le calendrier -->
  <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
  <script src="https://npmcdn.com/flatpickr/dist/l10n/fr.js"></script>
  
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
    
    // Initialisation du sélecteur de date
    const datePickerInput = document.getElementById('date-picker');
    const datesToEnable = @json($dates); // Récupérer les dates du contrôleur
    
    // Configuration du FlatPickr
    const fp = flatpickr(datePickerInput, {
      locale: 'fr',
      dateFormat: 'Y-m-d',
      minDate: 'today',
      maxDate: new Date().fp_incr(30), // Max 30 jours dans le futur
      disable: [
        function(date) {
          // Désactiver les dimanches (jour 0)
          return date.getDay() === 0;
        }
      ],
      onChange: function(selectedDates, dateStr) {
        // Mettre à jour l'affichage de la date sélectionnée
        const formattedDate = new Date(dateStr).toLocaleDateString('fr-FR', {
          weekday: 'long',
          year: 'numeric',
          month: 'long',
          day: 'numeric'
        });
        document.getElementById('selected-date-display').textContent = formattedDate;
        document.getElementById('selected-date').value = dateStr;
        
        // Afficher les créneaux horaires pour cette date
        loadTimeSlots(dateStr);
      }
    });
    
    // Sélectionner aujourd'hui par défaut pour afficher immédiatement les créneaux
    const today = new Date().toISOString().split('T')[0];
    fp.setDate(today);
    
    // Chargement des créneaux horaires disponibles
    function loadTimeSlots(date) {
      const timeSlotsContainer = document.getElementById('time-slots-container');
      const timeSlotsDiv = document.getElementById('time-slots');
      const loadingSpinner = document.getElementById('loading-spinner');
      const noSlotsMessage = document.getElementById('no-slots-message');
      
      // Afficher le conteneur et le spinner
      timeSlotsContainer.style.display = 'block';
      loadingSpinner.style.display = 'block';
      timeSlotsDiv.innerHTML = '';
      noSlotsMessage.style.display = 'none';
      
      // Appel AJAX pour récupérer les créneaux disponibles
      fetch(`{{ route('rendez-vous.get-time-slots') }}?date=${date}&service_id={{ $service->id }}`, {
        method: 'GET',
        headers: {
          'Accept': 'application/json',
          'X-Requested-With': 'XMLHttpRequest'
        }
      })
        .then(response => {
          if (!response.ok) {
            throw new Error('Erreur réseau');
          }
          return response.json();
        })
        .then(data => {
          loadingSpinner.style.display = 'none';
          
          if (data.length === 0) {
            noSlotsMessage.style.display = 'block';
          } else {
            // Ajouter les créneaux horaires disponibles
            data.forEach(slot => {
              const timeSlot = document.createElement('div');
              timeSlot.className = 'time-slot';
              timeSlot.textContent = slot.formatted;
              timeSlot.dataset.startTime = slot.start_time;
              timeSlot.dataset.endTime = slot.end_time;
              
              timeSlot.addEventListener('click', function() {
                // Supprimer la sélection des autres créneaux
                document.querySelectorAll('.time-slot').forEach(s => {
                  s.classList.remove('selected');
                });
                
                // Sélectionner ce créneau
                this.classList.add('selected');
                
                // Mettre à jour l'affichage et le formulaire
                document.getElementById('selected-time-display').textContent = slot.formatted;
                document.getElementById('selected-time').value = slot.start_time;
                document.getElementById('continue-btn').disabled = false;
              });
              
              timeSlotsDiv.appendChild(timeSlot);
            });
          }
        })
        .catch(error => {
          console.error('Erreur lors du chargement des créneaux :', error);
          loadingSpinner.style.display = 'none';
          noSlotsMessage.style.display = 'block';
          noSlotsMessage.textContent = 'Erreur lors du chargement des créneaux. Veuillez réessayer.';
        });
    }
    
    // Gestion du bouton Continuer
    document.getElementById('continue-btn').addEventListener('click', function() {
      document.getElementById('booking-form').submit();
    });
  </script>
</body>
</html>