<!DOCTYPE html>
<html lang="fr">

    <head>
        <meta charset="utf-8">
        <title>csguinee</title>
        <meta content="width=device-width, initial-scale=1.0" name="viewport">
        <meta content="" name="keywords">
        <meta content="" name="description">

        <!-- Google Web Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600;700&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet"> 

        <link rel="icon" type="image/png" href="img/favicon/favicon.ico">

        <!-- Icon Font Stylesheet -->
        <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css"/>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

        <!-- Libraries Stylesheet -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
        <link href="lib/animate/animate.min.css" rel="stylesheet">
        <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
        <link href="lib/lightbox/css/lightbox.min.css" rel="stylesheet">


        <!-- Customized Bootstrap Stylesheet -->
        <link href="css/bootstrap.min.css" rel="stylesheet">

        <!-- Template Stylesheet -->
        <link href="css/style.css" rel="stylesheet">

        <style>
            /* Style pour le bouton suspendu */
            .btn-event-suspended {
                animation: swing 2s ease-in-out infinite;
                transform-origin: top center;
            }

            .btn-event-suspended:hover {
                animation: none;
                transform: scale(1.05) translateY(-100%);
                background: linear-gradient(135deg, #e0850a, #c07000);
            }

            @keyframes swing {
                0% { transform: rotate(-3deg) translateY(-100%); }
                50% { transform: rotate(3deg) translateY(-100%); }
                100% { transform: rotate(-3deg) translateY(-100%); }
            }

            /* Corde avec effet */
            .rope {
                box-shadow: 0 0 2px rgba(218,165,32,0.5);
            }
        </style>
  
    </head>

    <body>

        <!-- Spinner Start 
        <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div>-->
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
       <!-- Carousel Start -->
        <div class="header-carousel owl-carousel">
            <!-- Slide 1 -->
            <div class="header-carousel-item">
                <div class="header-carousel-item-img-1">
                    <img src="img/csgui000.jpg" class="img-fluid w-100" alt="Image">
                </div>
                <div class="carousel-caption">
                    <div class="carousel-caption-inner text-start p-3">
                        <h1 class="display-4 text-capitalize text-white mb-4 fadeInUp animate__animated text-center" 
                            data-animation="fadeInUp" data-delay="1.3s" style="animation-delay: 1.3s;">
                            Présentation de CSGUINÉE
                        </h1>
                        <p class="mb-5 fs-5 fadeInUp animate__animated text-center" 
                        data-animation="fadeInUp" data-delay="1.5s" style="animation-delay: 1.5s;">
                        Le Club Scientifique de Guinée (CSGUI) est une ONG créée le 15 septembre 2019. 
                        Son objectif principal est de soutenir les élèves et professeurs des établissements publics et privés 
                        en leur transmettant des compétences techniques et technologiques via un programme intégré : 
                        <strong>ABC DU NUMÉRIQUE</strong>.
                        </p>
                        <a class="btn btn-primary rounded-pill py-3 px-5 mb-4 me-4 fadeInUp animate__animated" 
                        data-animation="fadeInUp" data-delay="1.5s" style="animation-delay: 1.7s;" href="#">
                        Savoir plus
                        </a>
                        <a class="btn btn-dark rounded-pill py-3 px-5 mb-4 fadeInUp animate__animated" 
                        data-animation="fadeInUp" data-delay="1.5s" style="animation-delay: 1.7s;" href="#">
                        Contactez-nous
                        </a>
                    </div>
                </div>
            </div>

            <!-- Slide 2 -->
            <div class="header-carousel-item mx-auto">
                <div class="header-carousel-item-img-2">
                    <img src="img/csgui001.jpg" class="img-fluid w-100" alt="Image">
                </div>
                <div class="carousel-caption">
                    <div class="carousel-caption-inner text-center p-3">
                        <h1 class="display-4 text-capitalize text-white mb-4">
                            Une Reconnaissance Africaine
                        </h1>
                        <p class="mb-5 fs-5">
                            Classé parmi le <strong>Top 50 des innovateurs dans l’éducation (Union Africaine 2018)</strong>, 
                            CSGUINÉE ambitionne de transformer l’apprentissage scolaire grâce à des contenus modernes et adaptés 
                            aux exigences du monde actuel. 
                        </p>
                        <a class="btn btn-primary rounded-pill py-3 px-5 mb-4 me-4" href="#">Nos projets réalisés</a>
                        <a class="btn btn-dark rounded-pill py-3 px-5 mb-4" href="#">Élèves formés</a>
                    </div>
                </div>
            </div>

            <!-- Slide 3 -->
            <div class="header-carousel-item">
                <div class="header-carousel-item-img-3">
                    <img src="img/csgui002.jpg" class="img-fluid w-100" alt="Image">
                </div>
                <div class="carousel-caption">
                    <div class="carousel-caption-inner text-end p-3">
                        <h1 class="display-4 text-capitalize text-white mb-4">
                            Projet ACOR : Codage & elearning
                        </h1>
                        <p class="mb-5 fs-5">
                            Depuis 2021, CSGUINÉE a lancé le <strong>projet ACOR</strong> (Atelier de Codage et elearning) 
                            pour les élèves du primaire et du secondaire. 
                            Plus de <strong>1 000 élèves</strong> ont déjà été formés en codage et elearning, 
                            avec des présentations de projets concrets lors du <strong>Salon annuel de Codage et elearning</strong>, 
                            organisé depuis 3 ans.
                        </p>
                        <a class="btn btn-primary rounded-pill py-3 px-5 mb-4 me-4" href="#">Postuler</a>
                        <a class="btn btn-dark rounded-pill py-3 px-5 mb-4" href="#">En savoir plus</a>
                    </div>
                </div>
            </div>
        </div>
        <!-- Carousel End -->

        <!-- About Start -->
        <div class="container-fluid about bg-light py-5">
            <div class="container py-5">
                <div class="row g-5 align-items-center">
                    <div class="col-lg-6 col-xl-5 wow fadeInLeft" data-wow-delay="0.1s">
                        <div class="about-img">
                            <img src="img/csgui004.jpg" class="img-fluid w-100 rounded-top bg-white" alt="Image">
                            <!-- <img src="img/about-2.jpg" class="img-fluid w-100 rounded-bottom" alt="Image"> -->
                        </div>
                    </div>
                    <div class="col-lg-6 col-xl-7 wow fadeInRight" data-wow-delay="0.3s">
                        <h4 class="text-primary">CSGUINEE</h4>
                        <h3 class="display-6 mb-4">Le Club des meilleurs en elearning</h3>
                       <p class="text ps-4 mb-4" style="text-align: justify;">
                            CSGuinée est une ONG engagée dans l’éducation technologique des enfants en Guinée. À travers des formations en elearning, Arduino, impression 3D et programmation, nous préparons les jeunes à devenir les créateurs du futur.
                        </p>
                        <h3 class="mb-4 text-primary fw-bold">Nos Axes de Formation Technologique</h3>
                        <div class="row g-4 justify-content-between mb-5">
                            <div class="col-lg-6 col-xl-5">
                                <p class="text-dark"><i class="fas fa-check-circle text-primary me-1"></i> Initiation à la elearning</p>
                                <p class="text-dark"><i class="fas fa-check-circle text-primary me-1"></i> Programmation Visuelle </p>
                                <p class="text-dark mb-0"><i class="fas fa-check-circle text-primary me-1"></i>Réalisation de Projets </p>
                            </div>
                            <div class="col-lg-6 col-xl-7">
                                <p class="text-dark"><i class="fas fa-check-circle text-primary me-1"></i>Électronique de base & capteurs </p>
                                <p class="text-dark"><i class="fas fa-check-circle text-primary me-1"></i> Apprentissage de la logique algorithmique</p>
                                <p class="text-dark mb-0"><i class="fas fa-check-circle text-primary me-1"></i> Création de prototypes innovants</p>
                            </div>
                        </div>
                        <div class="row g-4 justify-content-between mb-5">
                            
                            <div class="col-xl-7 mb-5">
                                <div class="about-customer d-flex position-relative">
                                    <img src="img/csgui005.jpg" class="img-fluid btn-xl-square position-absolute" style="left: 0; top: 0;"  alt="Image">
                                    <img src="img/csgui005.jpg" class="img-fluid btn-xl-square position-absolute" style="left: 45px; top: 0;" alt="Image">
                                    <img src="img/csgui005.jpg" class="img-fluid btn-xl-square position-absolute" style="left: 90px; top: 0;" alt="Image">
                                    <img src="img/csgui005.jpg" class="img-fluid btn-xl-square position-absolute" style="left: 135px; top: 0;" alt="Image">
                                    <div class="position-absolute text-dark" style="left: 220px; top: 10px;">
                                        <p class="mb-0">5m+ élèves</p>
                                        <p class="mb-0">formés au club</p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-xl-5"><a href="blog.php" class="btn btn-primary rounded-pill py-3 px-5">Savoir plus</a></div>
                        </div>
                        <div class="row g-4 text-center align-items-center justify-content-center">
                            <div class="col-sm-4">
                                <div class="bg-primary rounded p-4">
                                    <div class="d-flex align-items-center justify-content-center">
                                        <span class="counter-value fs-1 fw-bold text-dark" data-toggle="counter-up">489</span>
                                        <h4 class="text-dark fs-1 mb-0" style="font-weight: 600; font-size: 25px;">+</h4>
                                    </div>
                                    <div class="w-100 d-flex align-items-center justify-content-center">
                                        <p class="text-white mb-0">Projets Completes</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="bg-dark rounded p-4">
                                    <div class="d-flex align-items-center justify-content-center">
                                        <span class="counter-value fs-1 fw-bold text-white" data-toggle="counter-up">8</span>
                                        <h4 class="text-white fs-1 mb-0" style="font-weight: 600; font-size: 25px;">+</h4>
                                    </div>
                                    <div class="w-100 d-flex align-items-center justify-content-center">
                                        <p class="mb-0">d'années d'experience</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="bg-primary rounded p-4">
                                    <div class="d-flex align-items-center justify-content-center">
                                        <span class="counter-value fs-1 fw-bold text-dark" data-toggle="counter-up">30</span>
                                        <h4 class="text-dark fs-1 mb-0" style="font-weight: 600; font-size: 25px;">+</h4>
                                    </div>
                                    <div class="w-100 d-flex align-items-center justify-content-center">
                                        <p class="text-white mb-0">Membres</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- About End -->

        <!-- Blog Start -->
<div class="container-fluid blog pb-5">
    <div class="container pb-5">
        <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 800px;">
            <h1 class="display-4">Quelques ateliers de formations & compétitions</h1>
            <p class="text-muted">
                Découvrez nos ateliers pratiques et nos compétitions en codage, elearning et innovation, 
                organisés pour former et inspirer les jeunes talents guinéens.
            </p>
        </div>
        <div class="row g-4 justify-content-center">

            <!-- Atelier 1 -->
            <div class="col-md-6 col-lg-6 col-xl-4 wow fadeInUp" data-wow-delay="0.1s">
                <div class="blog-item bg-light rounded p-4" style="background-image: url(img/bg.png);">
                    <div class="mb-4">
                        <h4 class="text-primary mb-2">Atelier elearning</h4>
                        <div class="d-flex justify-content-between">
                            <p class="mb-0"><span class="text-dark fw-bold">Date :</span> Avril 2024</p>
                            <p class="mb-0"><span class="text-dark fw-bold">Lieu :</span> Conakry</p>
                        </div>
                    </div>
                    <div class="project-img">
                        <img src="https://images.unsplash.com/photo-1605810230434-7631ac76ec81" 
                             class="img-fluid w-100 rounded" alt="Atelier elearning">
                        <div class="blog-plus-icon">
                            <a href="https://images.unsplash.com/photo-1605810230434-7631ac76ec81" 
                               data-lightbox="blog-1" 
                               class="btn btn-primary btn-md-square rounded-pill">
                               <i class="fas fa-plus fa-1x"></i>
                            </a>
                        </div>
                    </div>
                    <div class="my-4">
                        <a href="#" class="h4">Découverte de la elearning pour les élèves du secondaire</a>
                    </div>
                    <a class="btn btn-primary rounded-pill py-2 px-4" href="#">En savoir plus</a>
                </div>
            </div>

            <!-- Atelier 2 -->
            <div class="col-md-6 col-lg-6 col-xl-4 wow fadeInUp" data-wow-delay="0.3s">
                <div class="blog-item bg-light rounded p-4" style="background-image: url(img/bg.png);">
                    <div class="mb-4">
                        <h4 class="text-primary mb-2">Hackathon Jeunes</h4>
                        <div class="d-flex justify-content-between">
                            <p class="mb-0"><span class="text-dark fw-bold">Date :</span> Juin 2024</p>
                            <p class="mb-0"><span class="text-dark fw-bold">Lieu :</span> Conakry</p>
                        </div>
                    </div>
                    <div class="project-img">
                        <img src="https://images.unsplash.com/photo-1519389950473-47ba0277781c" 
                             class="img-fluid w-100 rounded" alt="Hackathon jeunes">
                        <div class="blog-plus-icon">
                            <a href="https://images.unsplash.com/photo-1519389950473-47ba0277781c" 
                               data-lightbox="blog-2" 
                               class="btn btn-primary btn-md-square rounded-pill">
                               <i class="fas fa-plus fa-1x"></i>
                            </a>
                        </div>
                    </div>
                    <div class="my-4">
                        <a href="#" class="h4">Compétition d’innovation pour les jeunes développeurs</a>
                    </div>
                    <a class="btn btn-primary rounded-pill py-2 px-4" href="#">Découvrir</a>
                </div>
            </div>

            <!-- Atelier 3 -->
            <div class="col-md-6 col-lg-6 col-xl-4 wow fadeInUp" data-wow-delay="0.5s">
                <div class="blog-item bg-light rounded p-4" style="background-image: url(img/bg.png);">
                    <div class="mb-4">
                        <h4 class="text-primary mb-2">Salon Codage & elearning</h4>
                        <div class="d-flex justify-content-between">
                            <p class="mb-0"><span class="text-dark fw-bold">Date :</span> Août 2024</p>
                            <p class="mb-0"><span class="text-dark fw-bold">Lieu :</span> Conakry</p>
                        </div>
                    </div>
                    <div class="project-img">
                        <img src="https://images.unsplash.com/photo-1605810230434-7631ac76ec81" 
                             class="img-fluid w-100 rounded" alt="Salon de elearning">
                        <div class="blog-plus-icon">
                            <a href="https://images.unsplash.com/photo-1605810230434-7631ac76ec81" 
                               data-lightbox="blog-3" 
                               class="btn btn-primary btn-md-square rounded-pill">
                               <i class="fas fa-plus fa-1x"></i>
                            </a>
                        </div>
                    </div>
                    <div class="my-4">
                        <a href="#" class="h4">Présentation des projets des élèves en codage & elearning</a>
                    </div>
                    <a class="btn btn-primary rounded-pill py-2 px-4" href="#">Voir plus</a>
                </div>
            </div>

        </div>
    </div>
</div>
<!-- Blog End -->

        <!-- FAQ Start -->
<div class="container-fluid faq py-2">
    <div class="container py-5">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6 wow fadeInLeft" data-wow-delay="0.1s">
                <div class="pb-5">
                    <h4 class="text-primary">FAQs</h4>
                    <h1 class="display-5">Questions fréquentes sur nos formations</h1>
                </div>
                <div class="accordion bg-light rounded p-4" id="accordionExample">

                    <!-- Question 1 -->
                    <div class="accordion-item border-0 mb-4">
                        <h2 class="accordion-header" id="headingOne">
                            <button class="accordion-button text-dark fs-5 fw-bold rounded-top" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                À partir de quel âge peut-on participer à vos ateliers ?
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                            <div class="accordion-body my-2">
                                <p>Nos formations sont ouvertes aux enfants dès l’âge de 8 ans. Nous adaptons les modules selon les tranches d'âge et le niveau scolaire.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Question 2 -->
                    <div class="accordion-item border-0 mb-4">
                        <h2 class="accordion-header" id="headingTwo">
                            <button class="accordion-button collapsed text-dark fs-5 fw-bold rounded-top" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                Quels types de technologies enseignez-vous ?
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                            <div class="accordion-body my-2">
                                <p>Nous formons les enfants à la elearning avec Arduino, à la programmation visuelle avec Scratch, à l’électronique de base, aux capteurs, et à l’Internet des objets (IoT).</p>
                            </div>
                        </div>
                    </div>

                    <!-- Question 3 -->
                    <div class="accordion-item border-0 mb-4">
                        <h2 class="accordion-header" id="headingThree">
                            <button class="accordion-button collapsed text-dark fs-5 fw-bold rounded-top" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                Faut-il avoir un ordinateur ou du matériel ?
                            </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                            <div class="accordion-body my-2">
                                <p>Non, nous fournissons tout le matériel pédagogique (Arduino, câbles, capteurs, ordinateurs) pendant la formation. Si un élève veut poursuivre à la maison, nous proposons aussi des kits abordables.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Question 4 -->
                    <div class="accordion-item border-0 mb-0">
                        <h2 class="accordion-header" id="headingFour">
                            <button class="accordion-button collapsed text-dark fs-5 fw-bold rounded-top" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                                Où se déroulent vos formations ?
                            </button>
                        </h2>
                        <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#accordionExample">
                            <div class="accordion-body my-2">
                                <p>Nos ateliers se tiennent principalement à Conakry, dans notre centre de formation à Kipé. Nous organisons aussi des sessions dans les écoles partenaires et lors d’événements régionaux.</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Image à droite -->
            <div class="col-lg-6 wow fadeInRight" data-wow-delay="0.3s">
                <div class="faq-img RotateMoveRight rounded">
                    <img src="img/csgui007.jpg" class="img-fluid rounded w-100" alt="Image atelier elearning enfants">
                    <a class="faq-btn btn btn-primary rounded-pill text-white py-3 px-5 mt-3" href="#">Voir plus de réponses <i class="fas fa-arrow-right ms-2"></i></a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- FAQ End -->

        <!-- Testimonial Start -->
        <div class="container-fluid testimonial bg-light py-5">
            <div class="container py-5">
                <div class="row g-4 align-items-center">
                    <div class="col-xl-4 wow fadeInLeft" data-wow-delay="0.1s">
                        <div class="h-100 rounded">
                            <h4 class="text-primary">Nos partenaires</h4>
                            <p class="mb-4"> </p>
                            <a class="btn btn-primary rounded-pill text-white py-3 px-5" href="ecoles_partenaires.php">Voir tous les partenaires <i class="fas fa-arrow-right ms-2"></i></a>
                        </div>
                    </div>
                    <div class="col-xl-8">
                        <div class="testimonial-carousel owl-carousel wow fadeInUp" data-wow-delay="0.1s">
                            <div class="testimonial-item bg-white rounded p-4 wow fadeInUp" data-wow-delay="0.3s">
                                <div class="d-flex">
                                    <div><i class="fas fa-quote-left fa-3x text-dark me-3"></i></div>
                                    <p class="mt-4">1
                                    </p>
                                </div>
                                <div class="d-flex justify-content-end">
                                    <div class="my-auto text-end">
                                        <h5>Nom1</h5>
                                        <p class="mb-0">Collège</p>
                                    </div>
                                    <div class="bg-white rounded-circle ms-3">
                                        <img src="img/testimonial-1.jpg" class="rounded-circle p-2" style="width: 80px; height: 80px; border: 1px solid; border-color: var(--bs-primary);" alt="">
                                    </div>
                                </div>
                            </div>
                            <div class="testimonial-item bg-white rounded p-4 wow fadeInUp" data-wow-delay="0.5s">
                                <div class="d-flex">
                                    <div><i class="fas fa-quote-left fa-3x text-dark me-3"></i></div>
                                    <p class="mt-4">2
                                    </p>
                                </div>
                                <div class="d-flex justify-content-end">
                                    <div class="my-auto text-end">
                                        <h5>Nam2</h5>
                                        <p class="mb-0">Ecole</p>
                                    </div>
                                    <div class="bg-white rounded-circle ms-3">
                                        <img src="img/testimonial-2.jpg" class="rounded-circle p-2" style="width: 80px; height: 80px; border: 1px solid; border-color: var(--bs-primary);" alt="">
                                    </div>
                                </div>
                            </div>
                            <div class="testimonial-item bg-white rounded p-4 wow fadeInUp" data-wow-delay="0.7s">
                                <div class="d-flex">
                                    <div><i class="fas fa-quote-left fa-3x text-dark me-3"></i></div>
                                    <p class="mt-4">3
                                    </p>
                                </div>
                                <div class="d-flex justify-content-end">
                                    <div class="my-auto text-end">
                                        <h5>Nam3</h5>
                                        <p class="mb-0">Ecole</p>
                                    </div>
                                    <div class="bg-white rounded-circle ms-3">
                                        <img src="img/testimonial-3.jpg" class="rounded-circle p-2" style="width: 80px; height: 80px; border: 1px solid; border-color: var(--bs-primary);" alt="">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Testimonial End -->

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

    <!-- Popup News pour SACORO 2026 -->
<style>
    /* Popup overlay */
    .popup-news-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.85);
        backdrop-filter: blur(8px);
        z-index: 99999;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        visibility: hidden;
        transition: all 0.4s ease;
    }
    
    .popup-news-overlay.active {
        opacity: 1;
        visibility: visible;
    }
    
    /* Popup container */
    .popup-news-container {
        position: relative;
        width: 90%;
        max-width: 480px;
        background: linear-gradient(135deg, #0a0f2c 0%, #0e1a3a 100%);
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 30px 60px rgba(0,0,0,0.5);
        transform: scale(0.8);
        transition: transform 0.4s cubic-bezier(0.34, 1.2, 0.64, 1);
    }
    
    .popup-news-overlay.active .popup-news-container {
        transform: scale(1);
    }
    
    /* Header popup */
    .popup-header {
        background: linear-gradient(135deg, #008878 0%, #006b5e 100%);
        padding: 20px;
        text-align: center;
        position: relative;
    }
    
    .popup-header .close-btn {
        position: absolute;
        top: 12px;
        right: 18px;
        color: white;
        font-size: 32px;
        cursor: pointer;
        transition: 0.3s;
        line-height: 1;
    }
    
    .popup-header .close-btn:hover {
        opacity: 0.7;
        transform: rotate(90deg);
    }
    
    .popup-header h2 {
        color: white;
        font-size: 26px;
        margin: 0;
        font-weight: bold;
    }
    
    .popup-header p {
        color: rgba(255,255,255,0.85);
        margin: 8px 0 0;
        font-size: 14px;
    }
    
    /* Corps popup */
    .popup-body {
        padding: 25px 20px;
        text-align: center;
    }
    
    .event-date {
        background: rgba(0,136,120,0.2);
        border-radius: 50px;
        padding: 8px 16px;
        display: inline-block;
        margin-bottom: 20px;
    }
    
    .event-date span {
        color: #008878;
        font-weight: bold;
        font-size: 16px;
    }
    
    .event-title {
        font-size: 34px;
        font-weight: 800;
        color: white;
        margin: 10px 0;
    }
    
    .event-location {
        color: rgba(255,255,255,0.7);
        margin-bottom: 20px;
        font-size: 14px;
    }
    
    .event-description {
        color: rgba(255,255,255,0.6);
        font-size: 13px;
        line-height: 1.6;
        margin-bottom: 25px;
    }
    
    .btn-popup {
        display: inline-block;
        background: #F7931E;
        color: white;
        padding: 12px 28px;
        border-radius: 50px;
        text-decoration: none;
        font-weight: bold;
        transition: 0.3s;
        margin: 5px;
        border: none;
        cursor: pointer;
    }
    
    .btn-popup:hover {
        background: #e0850a;
        transform: scale(1.05);
        color: white;
    }
    
    .btn-popup-outline {
        background: transparent;
        border: 2px solid #008878;
        color: #008878;
    }
    
    .btn-popup-outline:hover {
        background: #008878;
        color: white;
        transform: scale(1.05);
    }
    
    .countdown {
        display: flex;
        justify-content: center;
        gap: 12px;
        margin: 20px 0;
    }
    
    .countdown-item {
        text-align: center;
        background: rgba(255,255,255,0.1);
        border-radius: 12px;
        padding: 10px 8px;
        min-width: 65px;
    }
    
    .countdown-number {
        font-size: 26px;
        font-weight: bold;
        color: #F7931E;
    }
    
    .countdown-label {
        font-size: 10px;
        color: rgba(255,255,255,0.6);
        text-transform: uppercase;
        letter-spacing: 1px;
    }
</style>

<div id="popupNews" class="popup-news-overlay">
    <div class="popup-news-container">
        <div class="popup-header">
            <span class="close-btn" onclick="closePopup()">&times;</span>
            <h2>ÉVÉNEMENT SPÉCIAL</h2>
            <p>Ne manquez pas cette opportunité unique !</p>
        </div>
        <div class="popup-body">
            <div class="event-date">
                <span>SAMEDI 2 MAI 2026</span>
            </div>
            
            <h3 class="event-title">SACORO 2026</h3>
            <p class="event-location">CONAKRY - CITÉ DE SCIENCE ET DE L'INNOVATION</p>
            
            <div class="countdown" id="countdown">
                <div class="countdown-item">
                    <div class="countdown-number" id="days">00</div>
                    <div class="countdown-label">JOURS</div>
                </div>
                <div class="countdown-item">
                    <div class="countdown-number" id="hours">00</div>
                    <div class="countdown-label">HEURES</div>
                </div>
                <div class="countdown-item">
                    <div class="countdown-number" id="minutes">00</div>
                    <div class="countdown-label">MINUTES</div>
                </div>
                <div class="countdown-item">
                    <div class="countdown-number" id="seconds">00</div>
                    <div class="countdown-label">SECONDES</div>
                </div>
            </div>
            
            <p class="event-description">
                Salon du Codage et de la elearning<br>
                Forum des Compétences Numériques<br>
                Hackathon, Compétition elearning & Expositions
            </p>
            
            <div>
                <a href="generate_affiche.php" class="btn-popup">✨ GÉNÉRER MON AFFICHE DE PARTICIPATION</a>
                <a href="event_details.php" class="btn-popup btn-popup-outline">Voir l'événement SACORO-2026</a>
            </div>
        </div>
    </div>
</div>
<script>
    // Fonction pour fermer le popup
    function closePopup() {
        var popup = document.getElementById('popupNews');
        if (popup) {
            popup.classList.remove('active');
        }
    }
    
    // Afficher le popup après 1 seconde (à chaque chargement)
    setTimeout(function() {
        var popup = document.getElementById('popupNews');
        if (popup) {
            popup.classList.add('active');
        }
    }, 1000);
    
    // Fermer en cliquant sur l'overlay
    var popupOverlay = document.getElementById('popupNews');
    if (popupOverlay) {
        popupOverlay.addEventListener('click', function(e) {
            if (e.target === this) {
                closePopup();
            }
        });
    }
    
    // Countdown pour le 2 Mai 2026
    function updateCountdown() {
        var eventDate = new Date(2026, 4, 2, 8, 0, 0);
        var now = new Date();
        var diff = eventDate - now;
        
        var daysElem = document.getElementById('days');
        var hoursElem = document.getElementById('hours');
        var minutesElem = document.getElementById('minutes');
        var secondsElem = document.getElementById('seconds');
        
        if (daysElem && hoursElem && minutesElem && secondsElem) {
            if (diff <= 0) {
                daysElem.innerHTML = '00';
                hoursElem.innerHTML = '00';
                minutesElem.innerHTML = '00';
                secondsElem.innerHTML = '00';
                return;
            }
            
            var days = Math.floor(diff / (1000 * 60 * 60 * 24));
            var hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            var minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
            var seconds = Math.floor((diff % (1000 * 60)) / 1000);
            
            daysElem.innerHTML = days.toString().padStart(2, '0');
            hoursElem.innerHTML = hours.toString().padStart(2, '0');
            minutesElem.innerHTML = minutes.toString().padStart(2, '0');
            secondsElem.innerHTML = seconds.toString().padStart(2, '0');
        }
    }
    
    updateCountdown();
    setInterval(updateCountdown, 1000);
</script>
    </body>

</html>
