<!DOCTYPE html>
<html lang="fr">

    <head>
        <meta charset="utf-8">
        <title>services</title>
        <meta content="width=device-width, initial-scale=1.0" name="viewport">
        <meta content="" name="keywords">
        <meta content="" name="description">

        <!-- Google Web Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600;700&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet"> 

        <!-- Icon Font Stylesheet -->
        <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css"/>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

        <!-- Libraries Stylesheet -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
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

        <!-- Spinner Start -->
        <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div>
        <!-- Spinner End -->


         <!-- Topbar Start -->
        <div class="container-fluid topbar px-0 d-none d-lg-block">
            <div class="container px-0">
                <div class="row gx-0 align-items-center" style="height: 45px;">
                    <div class="col-lg-8 text-center text-lg-start mb-lg-0">
                        <div class="d-flex flex-wrap">
                            <a href="#" class="text-muted me-4"><i class="fas fa-map-marker-alt text-primary me-2"></i>Contact</a>
                            <a href="#" class="text-muted me-4"><i class="fas fa-phone-alt text-primary me-2"></i>+224 622 635 681</a>
                            <a href="#" class="text-muted me-0"><i class="fas fa-envelope text-primary me-2"></i>csguinee@gmail.com</a>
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
        <!-- Topbar End -->


        <!-- Navbar & Hero Start -->
        <!-- Navbar & Hero Start -->
        <div class="container-fluid sticky-top px-0">
            <div class="position-absolute bg-dark" style="left: 0; top: 0; width: 100%; height: 100%;">
            </div>
            <div class="container px-0 position-relative">
                <nav class="navbar navbar-expand-lg navbar-dark bg-white py-3 px-4">
                    <div class="position-relative d-inline-block">
                        <!-- Corde qui vient du haut -->
                        <div class="rope" style="position: absolute; top: 65px; left: 220px; transform: translateX(50%); width: 2px; height: 30px; background: linear-gradient(135deg, #00dacf, #00888d);"></div>
                        <div class="rope-knot" style="position: absolute; top: 60px; left: 109%; transform: translateX(-50%); width: 8px; height: 8px; background: #077085; border-radius: 50%;"></div>
                        
                        <!-- Bouton suspendu -->
                        <a href="event_details.php" class="btn-event-suspended" style="position: absolute; top: 135px; left: 0; transform: translateY(-100%); white-space: nowrap; background: linear-gradient(135deg, #00dacf, #00888d); color: white; padding: 8px 20px; border-radius: 30px; text-decoration: none; font-weight: bold; font-size: 14px; box-shadow: 0 5px 15px rgba(0,0,0,0.2); transition: all 0.3s ease; z-index: 100;">Cliquer ici pour voir l'événement du 02 Mai SACORO-2026
                            <span style="position: absolute; top: -8px; left: 50%; transform: translateX(-50%); width: 2px; height: 15px; background: #228da0;"></span>
                        </a>
                        
                        <a href="index.php" class="navbar-brand p-0">
                            <h1 class="text-primary m-0"><i class="fas fa-machine me-3"></i>CSGUINEE</h1>
                        </a>
                    </div>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                        <span class="fa fa-bars"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarCollapse">
                        <div class="navbar-nav ms-auto py-0">
                            <a href="index.php" class="nav-item nav-link">Acceuil</a>
                            <div class="nav-item dropdown">
                                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Partenaires</a>
                                <div class="dropdown-menu m-0">
                                    <a href="ecoles_partenaires.php" class="dropdown-item">Nos Ecoles</a>
                                    <a href="eleves.php" class="dropdown-item">Nos élèves</a>
                                    <a href="formateurs.php" class="dropdown-item">Nos formateurs</a>
                                </div>
                            </div>
                            <a href="about.php" class="nav-item nav-link ">Apropos</a>
                            <a href="service.php" class="nav-item nav-link active">Services</a>
                            <a href="project.php" class="nav-item nav-link">Projets</a>
                            <a href="blog.php" class="nav-item nav-link">Blog</a>
                            <a href="elearning/index.php" class="nav-item nav-link">Se Former</a>
                            <a href="contact.php" class="nav-item nav-link">Contact</a>                            
                        </div>
                        <div class="d-flex align-items-center flex-nowrap pt-xl-0">
                        <a href="login.php" class="btn btn-primary rounded-pill text-white py-2 px-4 ms-2 flex-wrap flex-sm-shrink-0">
                            <i class="fa fa-user me-2"></i> Login
                            </a>
                        </div>
                    </div>
                </nav>
            </div>
        </div>
        <!-- Navbar & Hero End -->

        <!-- Header Start -->
        <div class="container-fluid bg-breadcrumb">
            <div class="bg-breadcrumb-single"></div>
            <div class="container text-center py-5" style="max-width: 900px;">
                <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">Nos Services</h4>
                <ol class="breadcrumb justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
                    <li class="breadcrumb-item"><a href="index.php">acceuil</a></li>
                    <li class="breadcrumb-item"><a href="#"></a></li>
                    <li class="breadcrumb-item active text-primary">Service</li>
                </ol>    
            </div>
        </div>
        <!-- Header End -->

       <!-- Services Start -->
<div class="container-fluid service py-5">
    <div class="container py-5">
        <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 800px;">
            <h4 class="text-primary">Nos Services</h4>
            <h1 class="display-4">Nous préparons la Guinée aux défis du numérique</h1>
            <p class="mt-3">Découvrez notre gamme complète de services innovants pour accompagner les enfants, jeunes et professionnels dans le monde des technologies modernes.</p>
        </div>
        <div class="row g-4 justify-content-center text-center">

            <!-- Service 1 -->
            <div class="col-md-6 col-lg-4 col-xl-3 wow fadeInUp" data-wow-delay="0.1s">
                <div class="service-item bg-light rounded h-100">
                    <div class="service-img">
                        <img src="https://img.icons8.com/external-flatart-icons-outline-flatarticons/400/external-robot-robotics-flatart-icons-outline-flatarticons.png" class="img-fluid w-50 mt-4" alt="elearning">
                    </div>
                    <div class="service-content text-center p-4">
                        <a href="#" class="h4 mb-4 d-block">Formation en elearning</a>
                        <p>Ateliers pratiques pour initier les enfants et jeunes à la elearning et la programmation Arduino.</p>
                    </div>
                </div>
            </div>

            <!-- Service 2 -->
            <div class="col-md-6 col-lg-4 col-xl-3 wow fadeInUp" data-wow-delay="0.2s">
                <div class="service-item bg-light rounded h-100">
                    <div class="service-img">
                        <img src="https://img.icons8.com/fluency/400/internet-of-things.png" class="img-fluid w-50 mt-4" alt="IoT">
                    </div>
                    <div class="service-content text-center p-4">
                        <a href="#" class="h4 mb-4 d-block">IoT & Objets Connectés</a>
                        <p>Conception de systèmes connectés pour l'agriculture, la santé et l’éducation.</p>
                    </div>
                </div>
            </div>

            <!-- Service 3 -->
            <div class="col-md-6 col-lg-4 col-xl-3 wow fadeInUp" data-wow-delay="0.3s">
                <div class="service-item bg-light rounded h-100">
                    <div class="service-img">
                        <img src="https://img.icons8.com/color/400/3d-printer.png" class="img-fluid w-50 mt-4" alt="Impression 3D">
                    </div>
                    <div class="service-content text-center p-4">
                        <a href="#" class="h4 mb-4 d-block">Impression 3D & FabLab</a>
                        <p>Création de prototypes, incubateurs et objets éducatifs grâce à la fabrication additive.</p>
                    </div>
                </div>
            </div>

            <!-- Service 4 -->
            <div class="col-md-6 col-lg-4 col-xl-3 wow fadeInUp" data-wow-delay="0.4s">
                <div class="service-item bg-light rounded h-100">
                    <div class="service-img">
                        <img src="https://img.icons8.com/external-flaticons-lineal-color-flat-icons/400/external-coding-graphic-design-flaticons-lineal-color-flat-icons.png" class="img-fluid w-50 mt-4" alt="Programmation">
                    </div>
                    <div class="service-content text-center p-4">
                        <a href="#" class="h4 mb-4 d-block">Formation en Programmation</a>
                        <p>Cours adaptés en C, Python, JavaScript et développement web pour les jeunes et étudiants.</p>
                    </div>
                </div>
            </div>

            <!-- Service 5 -->
            <div class="col-md-6 col-lg-4 col-xl-3 wow fadeInUp" data-wow-delay="0.5s">
                <div class="service-item bg-light rounded h-100">
                    <div class="service-img">
                        <img src="https://img.icons8.com/external-flaticons-flat-flat-icons/400/external-cyber-security-cyber-security-flaticons-flat-flat-icons.png" class="img-fluid w-50 mt-4" alt="Cybersécurité">
                    </div>
                    <div class="service-content text-center p-4">
                        <a href="#" class="h4 mb-4 d-block">Cybersécurité</a>
                        <p>Sensibilisation et formation à la sécurité numérique pour protéger données et systèmes.</p>
                    </div>
                </div>
            </div>

            <!-- Service 6 -->
            <div class="col-md-6 col-lg-4 col-xl-3 wow fadeInUp" data-wow-delay="0.6s">
                <div class="service-item bg-light rounded h-100">
                    <div class="service-img">
                        <img src="https://img.icons8.com/external-flaticons-flat-flat-icons/400/external-ai-artificial-intelligence-flaticons-flat-flat-icons.png" class="img-fluid w-50 mt-4" alt="Intelligence artificielle">
                    </div>
                    <div class="service-content text-center p-4">
                        <a href="#" class="h4 mb-4 d-block">Intelligence Artificielle</a>
                        <p>Initiation au Machine Learning et à l’IA appliquée à la santé, l’éducation et l’économie locale.</p>
                    </div>
                </div>
            </div>

            <!-- Service 7 -->
            <div class="col-md-6 col-lg-4 col-xl-3 wow fadeInUp" data-wow-delay="0.7s">
                <div class="service-item bg-light rounded h-100">
                    <div class="service-img">
                        <img src="https://img.icons8.com/color/400/virtual-reality.png" class="img-fluid w-50 mt-4" alt="Réalité virtuelle">
                    </div>
                    <div class="service-content text-center p-4">
                        <a href="#" class="h4 mb-4 d-block">Réalité Virtuelle & AR</a>
                        <p>Expériences immersives pour l’éducation et la formation professionnelle.</p>
                    </div>
                </div>
            </div>

            <!-- Service 8 -->
            <div class="col-md-6 col-lg-4 col-xl-3 wow fadeInUp" data-wow-delay="0.8s">
                <div class="service-item bg-light rounded h-100">
                    <div class="service-img">
                        <img src="https://img.icons8.com/external-flaticons-flat-flat-icons/400/external-elearning-online-education-flaticons-flat-flat-icons.png" class="img-fluid w-50 mt-4" alt="E-learning">
                    </div>
                    <div class="service-content text-center p-4">
                        <a href="#" class="h4 mb-4 d-block">E-learning & Formations</a>
                        <p>Plateforme numérique pour suivre des cours interactifs et collaborer en ligne.</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
<!-- Services End -->

         <!-- Footer Start -->
<div class="container-fluid footer py-5 wow fadeIn" data-wow-delay="0.2s" style="background-color: #0d1b2a;">
    <div class="container py-5">
        <div class="row g-5">

            <!-- Bloc 1 : À propos -->
            <div class="col-md-6 col-lg-6 col-xl-3">
                <div class="footer-item d-flex flex-column text-white">
                    <h4 class="text-white mb-4">À propos de CSGuinée</h4>
                    <p>
                        CSGuinée est une ONG qui forme les jeunes enfants à la elearning, et aux technologies numériques pour préparer la Guinée aux défis du 21ᵉ siècle.
                    </p>
                </div>
            </div>

            <!-- Bloc 2 : Liens rapides -->
            <div class="col-md-6 col-lg-6 col-xl-3">
                <div class="footer-item d-flex flex-column text-white">
                    <h4 class="text-white mb-4">Navigation</h4>
                    <a href="index.php"><i class="fas fa-angle-right me-2"></i> Accueil</a>
                    <a href="about.php"><i class="fas fa-angle-right me-2"></i> À propos</a>
                    <a href="formations.html"><i class="fas fa-angle-right me-2"></i> Formations</a>
                    <a href="projets.html"><i class="fas fa-angle-right me-2"></i> Projets</a>
                    <a href="contact.php"><i class="fas fa-angle-right me-2"></i> Contact</a>
                </div>
            </div>

            <!-- Bloc 3 : Contact -->
            <div class="col-md-6 col-lg-6 col-xl-3">
                <div class="footer-item d-flex flex-column text-white">
                    <h4 class="text-white mb-4">Contact</h4>
                    <a href="#"><i class="fa fa-map-marker-alt me-2"></i> Kobayah, Conakry – Guinée</a>
                    <a href="#"><i class="fas fa-envelope me-2"></i> contact@csguinee.com</a>
                    <a href="#"><i class="fas fa-phone me-2"></i> +224 622 635 681</a>
                    <div class="d-flex align-items-center mt-3">
                        <a class="btn btn-light btn-md-square me-2" href="#"><i class="fab fa-facebook-f"></i></a>
                        <a class="btn btn-light btn-md-square me-2" href="#"><i class="fab fa-youtube"></i></a>
                        <a class="btn btn-light btn-md-square me-2" href="#"><i class="fab fa-instagram"></i></a>
                        <a class="btn btn-light btn-md-square me-0" href="#"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
            </div>

            <!-- Bloc 4 : Newsletter -->
            <div class="col-md-6 col-lg-6 col-xl-3">
                <div class="footer-item d-flex flex-column text-white">
                    <h4 class="text-white mb-4"> <a href="inscription_enfants.php">Inscrivez vos enfants</a></h4>
                    <p>Ne manquez aucune opportunité pour vos enfants.
                        Chaque mois, découvrez nos ateliers, projets et nouvelles initiatives éducatives en Guinée.
                    </p>

                    
                </div>
            </div>

        </div>
    </div>
</div>
<!-- Footer End -->

        
        <!-- Copyright Start -->
        <div class="container-fluid copyright py-4">
            <div class="container">
                <div class="row g-4 align-items-center">
                    <div class="col-md-6 text-center text-md-start mb-md-0">
                        <span class="text-body"><a href="#" class="border-bottom text-primary"><i class="fas fa-copyright text-light me-2"></i>CSGUINEE</a>, Tout droit reservé.</span>
                    </div>
                    <div class="col-md-6 text-center text-md-end text-body">
                        <!--/*** This template is free as long as you keep the below author’s credit link/attribution link/backlink. ***/-->
                        <!--/*** If you'd like to use the template without the below author’s credit link/attribution link/backlink, ***/-->
                        <!--/*** you can purchase the Credit Removal License from "https://htmlcodex.com/credit-removal". ***/-->
                        CREER PAR L'EQUIPE DEVELOPEUR  <a class="border-bottom text-primary" href="devsite.html">CSGUINEE</a>
                    </div>
                </div>
            </div>
        </div>
        <!-- Copyright End -->


        <!-- Back to Top -->
        <a href="#" class="btn btn-primary btn-lg-square back-to-top"><i class="fa fa-arrow-up"></i></a>   

        
    <!-- JavaScript Libraries -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/counterup/counterup.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="lib/lightbox/js/lightbox.min.js"></script>
    

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
    </body>

</html>