<!DOCTYPE html>
<html lang="fr">

    <head>
        <meta charset="utf-8">
        <title>contact</title>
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
                            <a href="about.php" class="nav-item nav-link">Apropos</a>
                            <a href="service.php" class="nav-item nav-link">Services</a>
                            <a href="project.php" class="nav-item nav-link">Projets</a>
                            <a href="blog.php" class="nav-item nav-link">Blog</a>
                            <a href="elearning/index.php" class="nav-item nav-link">Se Former</a>
                            <a href="contact.php" class="nav-item nav-link active">Contact</a>                            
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
                <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">Contactez-nous</h4>
                <ol class="breadcrumb justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
                    <li class="breadcrumb-item"><a href="index.php">acceuil</a></li>
                    <li class="breadcrumb-item"><a href="login.php">connexion</a></li>
                    <li class="breadcrumb-item active text-primary">Contact</li>
                </ol>    
            </div>
        </div>
        <!-- Header End -->

        <!-- Contact Start -->
        <div class="container-fluid contact bg-light py-5">
            <div class="container py-5">
                <div class="row g-5">
                    <div class="col-lg-6 wow fadeInLeft" data-wow-delay="0.1s">
                        <div class="contact-item">
                            <div class="pb-5">
                                <h4 class="display-6 mb-4">Optenez le monde de la elearning</h4>
                                <p class="mb-0">Retrouvez nous ici <a class="text-primary fw-bold" href="https://csguinee.com">csguine</a>.</p>
                            </div>
                            <div class="d-flex align-items-center mb-4">
                                <div class="bg-primary btn-lg-square rounded-circle p-4"><i class="fa fa-home text-white"></i></div>
                                <div class="ms-4">
                                    <h4>Addresse</h4>
                                    <p class="mb-0">Conakry, Kobayah</p>
                                </div>
                            </div>
                            <div class="d-flex align-items-center mb-4">
                                <div class="bg-primary btn-lg-square rounded-circle p-2"><i class="fa fa-phone-alt text-white"></i></div>
                                <div class="ms-4">
                                    <h4>Mobile</h4>
                                    <p class="mb-0">+224 622 635 681</p>
                                </div>
                            </div>
                            <div class="d-flex align-items-center mb-4">
                                <div class="bg-primary btn-lg-square rounded-circle p-2"><i class="fa fa-envelope-open text-white"></i></div>
                                <div class="ms-4">
                                    <h4>Email</h4>
                                    <p class="mb-0">admin@csguinee.com</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 wow fadeInRight" data-wow-delay="0.3s">
                        <form>
                            <div class="row g-3">
                                <div class="col-lg-12 col-xl-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="name" placeholder="Your Name">
                                        <label for="name">Votre nom</label>
                                    </div>
                                </div>
                                <div class="col-lg-12 col-xl-6">
                                    <div class="form-floating">
                                        <input type="email" class="form-control" id="email" placeholder="Your Email">
                                        <label for="email">Votre mail</label>
                                    </div>
                                </div>
                                <div class="col-lg-12 col-xl-6">
                                    <div class="form-floating">
                                        <input type="phone" class="form-control" id="phone" placeholder="Phone">
                                        <label for="phone">Votre téléphone</label>
                                    </div>
                                </div>
                                <div class="col-lg-12 col-xl-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="project" placeholder="Project">
                                        <label for="project"> Votre projet</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="subject" placeholder="Subject">
                                        <label for="subject">Objectif</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-floating">
                                        <textarea class="form-control" placeholder="Leave a message here" id="message" style="height: 160px"></textarea>
                                        <label for="message">Message</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <button class="btn btn-primary w-100 py-3">Envoyer</button>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="col-12 wow fadeInUp" data-wow-delay="0.1s">
                        <div class="rounded h-100">
                            <iframe class="rounded-top w-100" 
                            style="height: 500px; margin-bottom: -6px;" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d31465.8310655473!2d-13.62316673740307!3d9.661474544750863!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xf1d2a455b719a8b%3A0xe999fba4801c7d0e!2sKobaya%2C%20Conakry%2C%20Guin%C3%A9e!5e0!3m2!1sfr!2s!4v1754662531908!5m2!1sfr!2s" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                            <div class="d-flex align-items-center justify-content-center bg-primary rounded-bottom p-4">
                                <div class="d-flex">
                                    <a class="btn btn-dark btn-lg-square rounded-circle me-2" href=""><i class="fab fa-facebook-f"></i></a>
                                    <a class="btn btn-dark btn-lg-square rounded-circle mx-2" href=""><i class="fab fa-twitter"></i></a>
                                    <a class="btn btn-dark btn-lg-square rounded-circle mx-2" href=""><i class="fab fa-instagram"></i></a>
                                    <a class="btn btn-dark btn-lg-square rounded-circle mx-2" href=""><i class="fab fa-linkedin-in"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Contact End -->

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
                        CREER PAR L'EQUIPE DEVELOPEUR  <a class="border-bottom text-primary" href="team.php">CSGUINEE</a>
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