<?php
// event_details.php
require_once 'config/config.php';

// Récupérer l'ID de l'événement si passé en paramètre
$event_id = isset($_GET['id']) ? intval($_GET['id']) : 1;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SACORO 2026 - Détails de l'événement | CSGUINEE</title>
    
    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600;700&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    
    <!-- Icon Font Stylesheet -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
    
    <!-- Libraries Stylesheet -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    
    <link rel="icon" type="image/png" href="img/favicon/favicon.ico">
    
    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    
    <style>
        .event-header {
            background: linear-gradient(135deg, #008878 0%, #006b5e 100%);
            padding: 60px 0;
            color: white;
        }
        
        .event-title {
            font-size: 48px;
            font-weight: 800;
            margin-bottom: 15px;
        }
        
        .event-subtitle {
            font-size: 20px;
            opacity: 0.9;
        }
        
        .info-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            transition: transform 0.3s;
        }
        
        .info-card:hover {
            transform: translateY(-5px);
        }
        
        .info-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #008878, #00a894);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }
        
        .info-icon i {
            font-size: 28px;
            color: white;
        }
        
        .schedule-item {
            border-left: 4px solid #008878;
            padding: 15px 20px;
            margin-bottom: 15px;
            background: #f8f9fa;
            border-radius: 0 10px 10px 0;
        }
        
        .schedule-time {
            font-weight: bold;
            color: #008878;
            font-size: 18px;
        }
        
        .schedule-title {
            font-size: 18px;
            font-weight: 600;
            margin: 5px 0;
        }
        
        .panel-card {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            border: 1px solid #e9ecef;
        }
        
        .partner-logo {
            background: white;
            border-radius: 12px;
            padding: 15px;
            text-align: center;
            transition: all 0.3s;
            height: 100%;
        }
        
        .partner-logo:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        
        .countdown-box {
            background: linear-gradient(135deg, #0a0f2c, #0e1a3a);
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            color: white;
        }
        
        .countdown-number {
            font-size: 36px;
            font-weight: 800;
            color: #F7931E;
        }
        
        .btn-register {
            background: #F7931E;
            color: white;
            padding: 15px 40px;
            border-radius: 50px;
            font-weight: bold;
            font-size: 18px;
            transition: all 0.3s;
        }
        
        .btn-register:hover {
            background: #e0850a;
            transform: scale(1.05);
            color: white;
        }
        
        .objectif-list {
            list-style: none;
            padding: 0;
        }
        
        .objectif-list li {
            padding: 10px 0;
            padding-left: 30px;
            position: relative;
        }
        
        .objectif-list li:before {
            content: "✓";
            color: #008878;
            font-weight: bold;
            position: absolute;
            left: 0;
        }
        
        .badge-sacoro {
            background: #F7931E;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<div class="container-fluid sticky-top px-0">
    <div class="container px-0">
        <nav class="navbar navbar-expand-lg navbar-dark bg-white py-3 px-4 shadow-sm">
            <a href="index.php" class="navbar-brand p-0">
                <h1 class="text-primary m-0">CSGUINEE</h1>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="fa fa-bars text-dark"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav ms-auto py-0">
                    <a href="index.php" class="nav-item nav-link">Accueil</a>
                    <a href="event_details.php" class="nav-item nav-link active">SACORO 2026</a>
                    <a href="generate_affiche.php" class="nav-item nav-link">Générer mon affiche</a>
                    <a href="contact.php" class="nav-item nav-link">Contact</a>
                </div>
            </div>
        </nav>
    </div>
</div>

<!-- En-tête de l'événement -->
<div class="event-header">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="badge-sacoro">4ème Édition</span>
                <h1 class="event-title mt-3 text-white">SALON DU CODAGE ET DE LA elearning</h1>
                <h2 class="event-subtitle text-white">SACORO-2026 & Forum des Compétences Numériques</h2>
                <div class="mt-4">
                    <p><i class="fas fa-calendar-alt me-2"></i> Samedi 2 Mai 2026</p>
                    <p><i class="fas fa-map-marker-alt me-2"></i> Conakry, République de Guinée</p>
                    <p><i class="fas fa-clock me-2"></i> Forum: 08h00 – 12h00 | SACORO : 13h00 – 17h00</p>
                </div>
                <a href="generate_affiche.php" class="btn-register mt-3 d-inline-block">✨ GÉNÉRER MON AFFICHE DE PARTICIPATION</a>
            </div>
            
            <div class="col-lg-4">
                <div class="countdown-box">
                    <h4 class="text-white">Événement arrive dans</h4>
                    <div class="row mt-3">
                        <div class="col-3">
                            <div class="countdown-number" id="days">00</div>
                            <small>Jours</small>
                        </div>
                        <div class="col-3">
                            <div class="countdown-number" id="hours">00</div>
                            <small>Heures</small>
                        </div>
                        <div class="col-3">
                            <div class="countdown-number" id="minutes">00</div>
                            <small>Minutes</small>
                        </div>
                        <div class="col-3">
                            <div class="countdown-number" id="seconds">00</div>
                            <small>Secondes</small>
                        </div>
                    </div>
                </div>
                <!-- Bouton de téléchargement PDF -->
                <div class="mt-4" style="background: linear-gradient(135deg, #fff5eb, #ffe0cc); border-radius: 15px; padding: 20px; text-align: center;">
                    <i class="fas fa-file-pdf fa-4x text-danger mb-3"></i>
                    <h5 class="" style="font-weight: bold; color:#006b5e;">Programme Officiel</h5>
                    <p class="small mb-2 text-dark">Termes de Référence (TDR)<br>SACORO 2026 & Forum des Compétences Numériques</p>
                    <a href="uploads/docs/TDR_SACORO_FCN.pdf" download class="btn btn-danger rounded-pill px-4 py-2" style="background: #dc3545; color: white; text-decoration: none; display: inline-block;">
                        <i class="fas fa-download me-2"></i>Télécharger le PDF
                    </a>
                    <p class="small text-muted mt-2">Format PDF - 2.5 MB</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Contenu principal -->
<div class="container py-5">
    
    <!-- Objectifs -->
    <div class="row mb-5">
        <div class="col-lg-6">
            <h3 class="mb-4">Objectif Général</h3>
            <div class="info-card">
                <p class="lead">Favoriser l'inclusion du numérique dans l'enseignement en Guinée et en Afrique, en créant un espace de réflexion stratégique et de démonstration concrète autour des compétences numériques, du codage, de la elearning et de l'innovation technologique.</p>
            </div>
        </div>
        <div class="col-lg-6">
            <h3 class="mb-4">Objectifs Spécifiques</h3>
            <div class="info-card">
                <ul class="objectif-list">
                    <li>Créer un espace de dialogue inclusif entre acteurs de l'éducation, du secteur privé et des institutions publiques</li>
                    <li>Analyser les défis et opportunités liés à l'intégration des nouvelles technologies</li>
                    <li>Identifier des pistes d'action pour renforcer l'employabilité des jeunes par le numérique</li>
                    <li>Encourager les talents des jeunes en elearning, codage et intelligence artificielle</li>
                    <li>Créer une communauté panafricaine d'apprenants et d'enseignants engagés dans le numérique</li>
                </ul>
            </div>
        </div>
    </div>
    
    <!-- Programme de la journée -->
    <h3 class="mb-4 text-center">Programme de la journée</h3>
    <div class="row mb-5">
        <div class="col-lg-6">
            <div class="info-card">
                <h4 class="text-primary mb-3"><i class="fas fa-sun me-2"></i> Matin - Forum des Compétences Numériques</h4>
                <div class="schedule-item">
                    <div class="schedule-time">08h00 – 08h30</div>
                    <div class="schedule-title">Accueil & enregistrement des participants</div>
                </div>
                <div class="schedule-item">
                    <div class="schedule-time">08h30 – 09h00</div>
                    <div class="schedule-title">Cérémonie d'ouverture officielle</div>
                </div>
                <div class="schedule-item">
                    <div class="schedule-time">09h10 – 09h55</div>
                    <div class="schedule-title">Panel Ministériel : Politiques publiques numériques et transformation des systèmes éducatifs</div>
                </div>
                <div class="schedule-item">
                    <div class="schedule-time">10h20 – 10h50</div>
                    <div class="schedule-title">Panel 2 : Former à l'ère digitale - aligner les systèmes éducatifs et besoins du marché</div>
                </div>
                <div class="schedule-item">
                    <div class="schedule-time">11h30 – 12h00</div>
                    <div class="schedule-title">Clôture du FCN & Lancement officiel du SACORO 2026</div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="info-card">
                <h4 class="text-primary mb-3"><i class="fas fa-microchip me-2"></i> Après-midi - SACORO 2026</h4>
                <div class="schedule-item">
                    <div class="schedule-time">13h00 – 13h20</div>
                    <div class="schedule-title">Ouverture officielle du SACORO</div>
                </div>
                <div class="schedule-item">
                    <div class="schedule-time">13h20 – 14h10</div>
                    <div class="schedule-title">Expositions de projets d'élèves (Technologies agricoles, IA, elearning, domotique)</div>
                </div>
                <div class="schedule-item">
                    <div class="schedule-time">14h10 – 15h00</div>
                    <div class="schedule-title">Ateliers parallèles : Codage & Conception de robots</div>
                </div>
                <div class="schedule-item">
                    <div class="schedule-time">15h00 – 15h50</div>
                    <div class="schedule-title">Hackathon - Problématiques locales guinéennes</div>
                </div>
                <div class="schedule-item">
                    <div class="schedule-time">15h50 – 16h20</div>
                    <div class="schedule-title">Compétition de elearning inter-écoles</div>
                </div>
                <div class="schedule-item">
                    <div class="schedule-time">16h45 – 17h00</div>
                    <div class="schedule-title">Cérémonie de clôture & perspectives SACORO 2027</div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Panels Thématiques -->
    <h3 class="mb-4 text-center">Panels Thématiques</h3>
    <div class="row mb-5">
        <div class="col-lg-6">
            <div class="panel-card">
                <h4 class="text-primary">Panel Ministériel</h4>
                <p class="mt-3"><strong>Thème :</strong> "Former à l'ère digitale : aligner les systèmes éducatifs et besoins du marché"</p>
                <p><strong>Questions clés :</strong></p>
                <ul>
                    <li>Quelles feuilles de route nationales pour numériser les systèmes éducatifs ?</li>
                    <li>Comment aligner les politiques publiques sur les besoins du numérique ?</li>
                    <li>Quels mécanismes de financement public-privé ?</li>
                </ul>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="panel-card">
                <h4 class="text-primary">Panel 2 : Employabilité & Innovation</h4>
                <p class="mt-3"><strong>Thème :</strong> "Former à l'ère digitale : aligner les systèmes éducatifs et besoins du marché"</p>
                <p><strong>Questions clés :</strong></p>
                <ul>
                    <li>Quel décalage entre compétences produites et attentes des employeurs ?</li>
                    <li>Comment les entreprises tech peuvent-elles co-concevoir les curricula ?</li>
                    <li>Quels modèles de formations accélérées ont fait leurs preuves ?</li>
                </ul>
            </div>
        </div>
    </div>
    
    <!-- Thématiques du SACORO -->
    <h3 class="mb-4 text-center">Thématiques du SACORO 2026</h3>
    <div class="row mb-5">
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="info-card text-center">
                <i class="fas fa-tractor fa-3x text-primary mb-3"></i>
                <h5>Technologies <br> agricoles</h5>
                <p class="small">IA appliquée à l'agriculture</p>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="info-card text-center">
                <i class="fas fa-robot fa-3x text-primary mb-3"></i>
                <h5>elearning & Domotique</h5>
                <p class="small">Automatisation et domotique</p>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="info-card text-center">
                <i class="fas fa-brain fa-3x text-primary mb-3"></i>
                <h5>IA et <br> Éducation</h5>
                <p class="small">Intelligence artificielle appliquée</p>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="info-card text-center">
                <i class="fas fa-chart-line fa-3x text-primary mb-3"></i>
                <h5>Numérique & Entrepreneuriat</h5>
                <p class="small">Innovation jeune</p>
            </div>
        </div>
    </div>
    
    <!-- Partenaires -->
    <h3 class="mb-4 text-center">Partenaires & Organisateurs</h3>
    <div class="row mb-5">
        <div class="col-md-4 mb-3">
            <div class="partner-logo">
                <h5 class="text-primary">ONG Club Scientifique de Guinée</h5>
                <p class="mb-0">Organisateur du SACORO</p>
                <small>(CSGUINEE)</small>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="partner-logo">
                <h5 class="text-primary">Africa Digital Academy</h5>
                <p class="mb-0">Co-organisateur du FCN</p>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="partner-logo">
                <h5 class="text-primary">EduTech Africa</h5>
                <p class="mb-0">Partenaire International</p>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="partner-logo">
                <h5>ANSUTEN</h5>
                <small>Partenaire Technique</small>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="partner-logo">
                <h5>MESRSI</h5>
                <small>Partenaire Institutionnel</small>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="partner-logo">
                <h5>Ministère des Télécommunications</h5>
                <small>Partenaire Institutionnel</small>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="partner-logo">
                <h5>Ministère de l'Éducation Nationale</h5>
                <small>Partenaire Institutionnel</small>
            </div>
        </div>
    </div>
    
    <!-- Public cible -->
    <div class="row">
        <div class="col-lg-6">
            <div class="info-card">
                <h4><i class="fas fa-users me-2 text-primary"></i> Public cible</h4>
                <div class="row mt-3">
                    <div class="col-6">
                        <p><i class="fas fa-child text-primary me-2"></i> Élèves Primaire & Secondaire</p>
                        <p><i class="fas fa-graduation-cap text-primary me-2"></i> Élèves Terminale</p>
                        <p><i class="fas fa-university text-primary me-2"></i> Étudiants</p>
                    </div>
                    <div class="col-6">
                        <p><i class="fas fa-users text-primary me-2"></i> Enseignants & Formateurs</p>
                        <p><i class="fas fa-briefcase text-primary me-2"></i> Professionnels</p>
                        <p><i class="fas fa-lightbulb text-primary me-2"></i> Entrepreneurs & Startuppers</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="info-card text-center">
                <h4><i class="fas fa-users me-2 text-primary"></i> Inscription Participants</h4>
                <p class="mt-3">Générez votre affiche personnalisée "J'Y SERAI"</p>
                <a href="generate_affiche.php" class="btn-register d-inline-block mt-2">GÉNÉRER MON AFFICHE DE PARTICIPATION</a>
            </div>
        </div>
    </div>
</div>

<!-- Footer -->
<div class="container-fluid footer py-5 wow fadeIn" data-wow-delay="0.2s" style="background-color: #0d1b2a;">
    <div class="container py-5">
        <div class="row g-5">
            <div class="col-md-6 col-lg-6 col-xl-4">
                <div class="footer-item d-flex flex-column text-white">
                    <h4 class="text-white mb-4">À propos de CSGuinée</h4>
                    <p>CSGuinée est une ONG qui forme les jeunes enfants à la elearning, et aux technologies numériques pour préparer la Guinée aux défis du 21ᵉ siècle.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-6 col-xl-4">
                <div class="footer-item d-flex flex-column text-white">
                    <h4 class="text-white mb-4">Liens rapides</h4>
                    <a href="index.php"><i class="fas fa-angle-right me-2"></i> Accueil</a>
                    <a href="event_details.php"><i class="fas fa-angle-right me-2"></i> SACORO 2026</a>
                    <a href="generate_affiche.php"><i class="fas fa-angle-right me-2"></i> Générer mon affiche</a>
                </div>
            </div>
            <div class="col-md-6 col-lg-6 col-xl-4">
                <div class="footer-item d-flex flex-column text-white">
                    <h4 class="text-white mb-4">Contact</h4>
                    <a href="#"><i class="fa fa-map-marker-alt me-2"></i> Conakry, Guinée</a>
                    <a href="#"><i class="fas fa-envelope me-2"></i> csguinee@gmail.com</a>
                    <a href="#"><i class="fas fa-phone me-2"></i> +224 622 635 681</a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Copyright -->
<div class="container-fluid copyright py-4" style="background-color: #0a1220;">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center">
                <span class="text-body"><a href="#" class="border-bottom text-primary"><i class="fas fa-copyright text-light me-2"></i>CSGUINEE</a>, Tout droit réservé.</span>
            </div>
        </div>
    </div>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Countdown
    function updateCountdown() {
        var eventDate = new Date(2026, 4, 2, 8, 0, 0);
        var now = new Date();
        var diff = eventDate - now;
        
        if (diff <= 0) {
            document.getElementById('days').innerHTML = '00';
            document.getElementById('hours').innerHTML = '00';
            document.getElementById('minutes').innerHTML = '00';
            document.getElementById('seconds').innerHTML = '00';
            return;
        }
        
        var days = Math.floor(diff / (1000 * 60 * 60 * 24));
        var hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        var minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
        var seconds = Math.floor((diff % (1000 * 60)) / 1000);
        
        document.getElementById('days').innerHTML = days.toString().padStart(2, '0');
        document.getElementById('hours').innerHTML = hours.toString().padStart(2, '0');
        document.getElementById('minutes').innerHTML = minutes.toString().padStart(2, '0');
        document.getElementById('seconds').innerHTML = seconds.toString().padStart(2, '0');
    }
    
    updateCountdown();
    setInterval(updateCountdown, 1000);
</script>

</body>
</html>