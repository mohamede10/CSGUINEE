<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>CSGuinée</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="CSGuinée, éducation numérique en Guinée, elearning, formation enfants" name="keywords">
    <meta content="CSGuinée est une ONG guinéenne qui initie les enfants et jeunes aux sciences, à la elearning et aux technologies numériques." name="description">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600;700&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet"> 

    <!-- Icon Font Stylesheet -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/lightbox/css/lightbox.min.css" rel="stylesheet">

    <link rel="icon" type="image/png" href="img/favicon/favicon.ico">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
</head>
<body>

    <!-- Spinner -->
    <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
            <span class="sr-only">Chargement...</span>
        </div>
    </div>

    <!-- Topbar -->
    <div class="container-fluid topbar px-0 d-none d-lg-block">
        <div class="container px-0">
            <div class="row gx-0 align-items-center" style="height: 45px;">
                <div class="col-lg-8 text-center text-lg-start mb-lg-0">
                    <div class="d-flex flex-wrap">
                        <a href="#" class="text-muted me-4"><i class="fas fa-map-marker-alt text-primary me-2"></i>Kobayah, Conakry</a>
                        <a href="tel:+224622635681" class="text-muted me-4"><i class="fas fa-phone-alt text-primary me-2"></i>+224 622 635 681</a>
                        <a href="mailto:contact@csguinee.com" class="text-muted me-0"><i class="fas fa-envelope text-primary me-2"></i>contact@csguinee.com</a>
                    </div>
                </div>
                <div class="col-lg-4 text-center text-lg-end">
                    <div class="d-flex align-items-center justify-content-end">
                        <a href="#" class="btn btn-primary btn-square rounded-circle nav-fill me-3"><i class="fab fa-facebook-f text-white"></i></a>
                        <a href="#" class="btn btn-primary btn-square rounded-circle nav-fill me-3"><i class="fab fa-twitter text-white"></i></a>
                        <a href="#" class="btn btn-primary btn-square rounded-circle nav-fill me-3"><i class="fab fa-instagram text-white"></i></a>
                        <a href="#" class="btn btn-primary btn-square rounded-circle nav-fill me-0"><i class="fab fa-linkedin-in text-white"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Navbar -->
    <div class="container-fluid sticky-top px-0">
        <div class="container px-0">
            <nav class="navbar navbar-expand-lg navbar-dark bg-white py-3 px-4">
                <a href="index.php" class="navbar-brand p-0">
                    <h1 class="text-primary m-0"><i class="fas fa-robot me-3"></i>CSGUINEE</h1>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                    <span class="fa fa-bars"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarCollapse">
                    <div class="navbar-nav ms-auto py-0">
                        <div class="nav-item dropdown">
                            <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Partenaires</a>
                            <div class="dropdown-menu m-0">
                                <a href="ecoles_partenaires.php" class="dropdown-item">Écoles partenaires</a>
                                <a href="eleves.php" class="dropdown-item">Nos élèves</a>
                                <a href="formateurs.php" class="dropdown-item">Nos formateurs</a>
                            </div>
                        </div>
                        <a href="about.php" class="nav-item nav-link">Qui sommes-nous</a>
                        <a href="service.php" class="nav-item nav-link">Services</a>
                        <div class="nav-item dropdown">
                            <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Plus</a>
                            <div class="dropdown-menu m-0">
                                <a href="blog.php" class="dropdown-item">Blog</a>
                                <a href="team.php" class="dropdown-item">Notre équipe</a>
                                <a href="project.php" class="dropdown-item">Projets</a>
                                <a href="contact.php" class="dropdown-item">Contact</a>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center flex-nowrap pt-xl-0">
                        <a href="login.php" class="btn btn-primary rounded-pill text-white py-2 px-4 ms-2 flex-wrap flex-sm-shrink-0">
                            <i class="fa fa-user me-2"></i> Connexion
                        </a>
                    </div>
                </div>
            </nav>
        </div>
    </div>

    <!-- Header -->
    <div class="container-fluid bg-breadcrumb">
        <div class="bg-breadcrumb-single"></div>
        <div class="container text-center py-5" style="max-width: 900px;">
            <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">Témoignages</h4>
            <ol class="breadcrumb justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
                <li class="breadcrumb-item"><a href="index.php">Accueil</a></li>
                <li class="breadcrumb-item active text-primary">Témoignages</li>
            </ol>    
        </div>
    </div>

    <!-- Témoignages -->
    <div class="container-fluid testimonial bg-light py-5">
        <div class="container py-5">
            <div class="row g-4 align-items-center">
                <div class="col-xl-4 wow fadeInLeft" data-wow-delay="0.1s">
                    <div class="h-100 rounded">
                        <h4 class="text-primary">Avis et Retours</h4>
                        <h1 class="display-5 mb-4">Ils parlent de nous</h1>
                        <p class="mb-4">Découvrez ce que disent nos élèves, formateurs et partenaires sur l’impact de CSGuinée dans l’éducation et la transformation numérique en Guinée.</p>
                        <a class="btn btn-primary rounded-pill text-white py-3 px-5" href="#">Voir tous les avis <i class="fas fa-arrow-right ms-2"></i></a>
                    </div>
                </div>
                <div class="col-xl-8">
                    <div class="testimonial-carousel owl-carousel wow fadeInUp" data-wow-delay="0.1s">
                        <!-- Témoignage 1 -->
                        <div class="testimonial-item bg-white rounded p-4">
                            <div class="d-flex">
                                <div><i class="fas fa-quote-left fa-3x text-dark me-3"></i></div>
                                <p class="mt-4">Grâce à CSGuinée, mes enfants ont découvert la elearning et l’informatique dès leur jeune âge. Ils sont plus motivés et curieux que jamais !</p>
                            </div>
                            <div class="d-flex justify-content-end">
                                <div class="my-auto text-end">
                                    <h5>Mme Diallo</h5>
                                    <p class="mb-0">Parent d’élève</p>
                                </div>
                                <div class="bg-white rounded-circle ms-3">
                                    <img src="img/testimonial-1.jpg" class="rounded-circle p-2" style="width: 80px; height: 80px;" alt="">
                                </div>
                            </div>
                        </div>
                        <!-- Témoignage 2 -->
                        <div class="testimonial-item bg-white rounded p-4">
                            <div class="d-flex">
                                <div><i class="fas fa-quote-left fa-3x text-dark me-3"></i></div>
                                <p class="mt-4">La formation que j’ai reçue m’a permis de renforcer mes compétences en programmation et d’enseigner à mes élèves avec de nouvelles méthodes modernes.</p>
                            </div>
                            <div class="d-flex justify-content-end">
                                <div class="my-auto text-end">
                                    <h5>M. Camara</h5>
                                    <p class="mb-0">Formateur</p>
                                </div>
                                <div class="bg-white rounded-circle ms-3">
                                    <img src="img/testimonial-2.jpg" class="rounded-circle p-2" style="width: 80px; height: 80px;" alt="">
                                </div>
                            </div>
                        </div>
                        <!-- Témoignage 3 -->
                        <div class="testimonial-item bg-white rounded p-4">
                            <div class="d-flex">
                                <div><i class="fas fa-quote-left fa-3x text-dark me-3"></i></div>
                                <p class="mt-4">En collaborant avec CSGuinée, notre école a pu offrir aux élèves des ateliers de elearning inédits. Une grande valeur ajoutée pour notre communauté éducative.</p>
                            </div>
                            <div class="d-flex justify-content-end">
                                <div class="my-auto text-end">
                                    <h5>École Lumière</h5>
                                    <p class="mb-0">Partenaire</p>
                                </div>
                                <div class="bg-white rounded-circle ms-3">
                                    <img src="img/testimonial-3.jpg" class="rounded-circle p-2" style="width: 80px; height: 80px;" alt="">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="container-fluid footer py-5 wow fadeIn" data-wow-delay="0.2s" style="background-color: #0d1b2a;">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-md-6 col-lg-6 col-xl-3">
                    <div class="footer-item text-white">
                        <h4 class="text-white mb-4">À propos</h4>
                        <p>CSGuinée est une ONG qui initie les jeunes aux sciences, à la elearning et au numérique pour préparer la Guinée aux défis de demain.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6 col-xl-3">
                    <div class="footer-item text-white">
                        <h4 class="text-white mb-4">Navigation</h4>
                        <a href="index.php"><i class="fas fa-angle-right me-2"></i> Accueil</a>
                        <a href="about.php"><i class="fas fa-angle-right me-2"></i> À propos</a>
                        <a href="formations.html"><i class="fas fa-angle-right me-2"></i> Formations</a>
                        <a href="projets.html"><i class="fas fa-angle-right me-2"></i> Projets</a>
                        <a href="contact.php"><i class="fas fa-angle-right me-2"></i> Contact</a>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6 col-xl-3">
                    <div class="footer-item text-white">
                        <h4 class="text-white mb-4">Contact</h4>
                        <p><i class="fa fa-map-marker-alt me-2"></i>Kobayah, Conakry – Guinée</p>
                        <p><i class="fas fa-envelope me-2"></i> contact@csguinee.com</p>
                        <p><i class="fas fa-phone me-2"></i> +224 622 635 681</p>
                        <div class="d-flex align-items-center mt-3">
                            <a class="btn btn-light btn-md-square me-2" href="#"><i class="fab fa-facebook-f"></i></a>
                            <a class="btn btn-light btn-md-square me-2" href="#"><i class="fab fa-youtube"></i></a>
                            <a class="btn btn-light btn-md-square me-2" href="#"><i class="fab fa-instagram"></i></a>
                            <a class="btn btn-light btn-md-square me-0" href="#"><i class="fab fa-whatsapp"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6 col-xl-3">
                    <div class="footer-item text-white">
                        <h4 class="text-white mb-4"><a href="inscription_enfants.php" class="text-white">Inscrivez vos enfants</a></h4>
                        <p>Chaque mois, découvrez nos ateliers de elearning, nos projets éducatifs et nos nouvelles initiatives pour les enfants en Guinée.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Copyright -->
    <div class="container-fluid copyright py-4">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-md-6 text-center text-md-start mb-md-0">
                    <span class="text-body"><a href="#" class="border-bottom text-primary"><i class="fas fa-copyright text-light me-2"></i>CSGUINEE</a>, Tous droits réservés.</span>
                </div>
                <div class="col-md-6 text-center text-md-end text-body">
                    Créé par l’équipe <a class="border-bottom text-primary" href="devsite.html">CSGUINEE</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Back to Top -->
    <a href="#" class="btn btn-primary btn-lg-square back-to-top"><i class="fa fa-arrow-up"></i></a>

    <!-- JS -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/counterup/counterup.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="lib/lightbox/js/lightbox.min.js"></script>
    <script src="js/main.js"></script>
</body>
</html>
