<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <title>À propos - CSGUINEE</title>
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
    
    <style>
        /* Style pour les cartes des formateurs */
        .team-card {
            transition: transform 0.3s, box-shadow 0.3s;
            border: none;
            border-radius: 15px;
            overflow: hidden;
        }
        .team-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        .team-img {
            height: 250px;
            object-fit: cover;
            width: 100%;
        }
        .social-links a {
            display: inline-block;
            width: 35px;
            height: 35px;
            line-height: 35px;
            text-align: center;
            border-radius: 50%;
            transition: 0.3s;
            margin: 0 3px;
        }
        .social-links a:hover {
            transform: translateY(-3px);
        }
        
        /* Slider partenaires */
        .partners-slider {
            position: relative;
            overflow: hidden;
            max-width: 100%;
            margin: 0 auto;
        }
        .partners-track {
            display: flex;
            transition: transform 0.4s ease;
        }
        .partners-track > div {
            flex: 0 0 150px;
            height: 100px;
            margin-right: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .partners-track img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 8px;
        }
        .partners-arrow {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: #007bff;
            color: white;
            border: none;
            width: 35px;
            height: 35px;
            border-radius: 50%;
            cursor: pointer;
            font-size: 20px;
            z-index: 10;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .partners-arrow.left { left: 10px; }
        .partners-arrow.right { right: 10px; }
        
        /* Animation du spinner */
        .spinner-border {
            animation: spinner-border 0.75s linear infinite;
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
        <div class="position-absolute bg-dark" style="left: 0; top: 0; width: 100%; height: 100%;"></div>
        <div class="container px-0 position-relative">
            <nav class="navbar navbar-expand-lg navbar-dark bg-white py-3 px-4">
                <div class="position-relative d-inline-block">
                    <div class="rope" style="position: absolute; top: 65px; left: 220px; transform: translateX(50%); width: 2px; height: 30px; background: linear-gradient(135deg, #00dacf, #00888d);"></div>
                    <div class="rope-knot" style="position: absolute; top: 60px; left: 109%; transform: translateX(-50%); width: 8px; height: 8px; background: #077085; border-radius: 50%;"></div>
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
                        <a href="index.php" class="nav-item nav-link">Accueil</a>
                        <div class="nav-item dropdown">
                            <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Partenaires</a>
                            <div class="dropdown-menu m-0">
                                <a href="ecoles_partenaires.php" class="dropdown-item">Nos Écoles</a>
                                <a href="eleves.php" class="dropdown-item">Nos élèves</a>
                                <a href="formateurs.php" class="dropdown-item">Nos formateurs</a>
                            </div>
                        </div>
                        <a href="about.php" class="nav-item nav-link active">À propos</a>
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

    <!-- Header Start -->
    <div class="container-fluid bg-breadcrumb">
        <div class="bg-breadcrumb-single"></div>
        <div class="container text-center py-5" style="max-width: 900px;">
            <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">À propos de CSGUINEE</h4>
            <h3 class="text-white">Votre centre de formation en robotique</h3>
            <ol class="breadcrumb justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
                <li class="breadcrumb-item"><a href="about.php">Projets</a></li>
                <li class="breadcrumb-item"><a href="service.php">Services</a></li>
                <li class="breadcrumb-item text-primary"><a href="contact.php">Contact</a></li>
            </ol>
        </div>
    </div>
    <!-- Header End -->

    <!-- About Start -->
    <div class="container-fluid about bg-light py-5">
        <div class="container py-5">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6 col-xl-5 wow fadeInLeft" data-wow-delay="0.1s">
                    <div class="about-img">
                        <div class="mb-5">
                            <h2 class="text-primary text-center">Notre Histoire</h2>
                            <p class="text-dark" style="text-align: justify;">
                                Fondée en 2019 par des passionnés de technologie et d'éducation, CSGuinée est née de la volonté de combler le fossé numérique et scientifique en Guinée. Depuis ses débuts, l'ONG s'est donnée pour mission de rendre les sciences et la robotique accessibles aux jeunes, en particulier aux filles et aux enfants défavorisés.
                                <br><br>
                                Au départ, CSGuinée a commencé modestement avec quelques ateliers organisés dans des écoles locales, où les élèves découvraient les bases de la programmation et de la robotique à travers des jeux éducatifs et des projets pratiques.
                                <br><br>
                                En 2020, l'ONG a connu une expansion significative, multipliant ses interventions dans différentes communes de Conakry et organisant ses premières compétitions locales de robotique.
                                <br><br>
                                En 2022, grâce à la confiance de ses partenaires et au soutien de la communauté, CSGuinée a été reconnue comme un acteur clé de l'inclusion numérique et scientifique pour la jeunesse guinéenne.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-xl-7 wow fadeInRight" data-wow-delay="0.3s">
                    <h5 class="display-6 mb-4">Former les jeunes Guinéens aux métiers et technologies du futur</h5>
                    <p class="text mb-4">
                        CSGuinée est une ONG innovante dédiée à l'éducation et à l'inclusion numérique. 
                        Notre mission est de préparer la jeunesse guinéenne aux défis du 21ᵉ siècle grâce à des formations pratiques en robotique, programmation, électronique et nouvelles technologies.
                    </p>
                    <div class="row g-4 text-center">
                        <div class="col-md-4">
                            <div class="bg-light rounded p-4 h-100">
                                <i class="fas fa-robot fa-3x text-primary mb-3"></i>
                                <h5 class="mb-3">2019 <br> Création</h5>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="bg-light rounded p-4 h-100">
                                <i class="fas fa-users fa-3x text-primary mb-3"></i>
                                <h5 class="mb-3">2020 - Expansion</h5>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="bg-light rounded p-4 h-100">
                                <i class="fas fa-globe-africa fa-3x text-primary mb-3"></i>
                                <h5 class="mb-3">2022 - Reconnaissance</h5>
                            </div>
                        </div>
                    </div>
                    <div class="row g-4 justify-content-between mb-5">
                        <div class="col-lg-6 col-xl-5">
                            <p class="text-dark"><i class="fas fa-check-circle text-primary me-1"></i> Ateliers pratiques et projets</p>
                            <p class="text-dark mb-0"><i class="fas fa-check-circle text-primary me-1"></i> Compétitions et challenges robotiques</p>
                        </div>
                        <div class="col-lg-6 col-xl-7">
                            <p class="text-dark"><i class="fas fa-check-circle text-primary me-1"></i> Formation des formateurs</p>
                            <p class="text-dark mb-0"><i class="fas fa-check-circle text-primary me-1"></i> Accompagnement et mentorat</p>
                        </div>
                    </div>
                    <div class="row g-4 justify-content-between mb-5">
                        <div class="col-xl-5">
                            <a href="team.php" class="btn btn-primary rounded-pill py-3 px-5">Notre Équipe</a>
                        </div>
                        <div class="col-xl-7 mb-5">
                            <div class="about-customer d-flex position-relative">
                                <img src="img/customer-img-1.jpg" class="img-fluid btn-xl-square position-absolute" style="left: 0; top: 0;" alt="Image">
                                <img src="img/customer-img-2.jpg" class="img-fluid btn-xl-square position-absolute" style="left: 45px; top: 0;" alt="Image">
                                <img src="img/customer-img-3.jpg" class="img-fluid btn-xl-square position-absolute" style="left: 90px; top: 0;" alt="Image">
                                <img src="img/customer-img-1.jpg" class="img-fluid btn-xl-square position-absolute" style="left: 135px; top: 0;" alt="Image">
                                <div class="position-absolute text-dark" style="left: 220px; top: 10px;">
                                    <p class="mb-0">+1000 enfants</p>
                                    <p class="mb-0">déjà formés</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row g-4 text-center align-items-center justify-content-center">
                        <div class="col-sm-4">
                            <div class="bg-primary rounded p-4">
                                <div class="d-flex align-items-center justify-content-center">
                                    <span class="counter-value fs-1 fw-bold text-dark" data-toggle="counter-up">120</span>
                                    <h4 class="text-dark fs-1 mb-0" style="font-weight: 600; font-size: 25px;">+</h4>
                                </div>
                                <div class="w-100 d-flex align-items-center justify-content-center">
                                    <p class="text-white mb-0">Ateliers organisés</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="bg-dark rounded p-4">
                                <div class="d-flex align-items-center justify-content-center">
                                    <span class="counter-value fs-1 fw-bold text-white" data-toggle="counter-up">5</span>
                                    <h4 class="text-white fs-1 mb-0" style="font-weight: 600; font-size: 25px;"> ans</h4>
                                </div>
                                <div class="w-100 d-flex align-items-center justify-content-center">
                                    <p class="mb-0 text-white">d'expérience</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="bg-primary rounded p-4">
                                <div class="d-flex align-items-center justify-content-center">
                                    <span class="counter-value fs-1 fw-bold text-dark" data-toggle="counter-up">20</span>
                                    <h4 class="text-dark fs-1 mb-0" style="font-weight: 600; font-size: 25px;">+</h4>
                                </div>
                                <div class="w-100 d-flex align-items-center justify-content-center">
                                    <p class="text-white mb-0">Formateurs engagés</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->

    <!-- Nos Valeurs -->
    <div class="container py-5">
        <div class="mb-5">
            <h2 class="text-primary text-center">Nos Valeurs</h2>
            <p class="text-dark" style="text-align: justify;">
                Chez CSGuinée, nos actions reposent sur des valeurs solides et partagées qui guident chacune de nos décisions, chaque atelier, chaque projet. 
                Ces valeurs sont le socle de notre engagement quotidien auprès des enfants, des familles et des communautés que nous accompagnons.
            </p>
        </div>
        <div class="row g-4 text-center">
            <div class="col-md-3">
                <div class="bg-white rounded p-4 h-100 border border-primary shadow-sm">
                    <i class="fas fa-lightbulb fa-2x text-primary mb-3"></i>
                    <h5 class="mb-3">Innovation</h5>
                    <p class="mb-0">Encourager la créativité et le goût d'entreprendre grâce aux nouvelles technologies.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="bg-white rounded p-4 h-100 border border-primary shadow-sm">
                    <i class="fas fa-hands-helping fa-2x text-primary mb-3"></i>
                    <h5 class="mb-3">Partage</h5>
                    <p class="mb-0">Diffuser le savoir et promouvoir l'entraide entre jeunes et formateurs.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="bg-white rounded p-4 h-100 border border-primary shadow-sm">
                    <i class="fas fa-balance-scale fa-2x text-primary mb-3"></i>
                    <h5 class="mb-3">Équité</h5>
                    <p class="mb-0">Garantir l'accès aux formations, quel que soit l'origine ou le genre.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="bg-white rounded p-4 h-100 border border-primary shadow-sm">
                    <i class="fas fa-heart fa-2x text-primary mb-3"></i>
                    <h5 class="mb-3">Engagement</h5>
                    <p class="mb-0">Former pour responsabiliser et préparer les citoyens de demain.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Notre Impact -->
    <div class="container py-5">
        <div class="mb-5">
            <h2 class="text-primary text-center">Notre Impact</h2>
            <p class="text-dark" style="text-align: justify;">
                En seulement quelques années, CSGuinée a profondément transformé le paysage éducatif et technologique en Guinée, marquant une différence tangible auprès de milliers d'enfants, de familles et de communautés.
            </p>
        </div>
        <div class="row g-4 text-center">
            <div class="col-md-3">
                <div class="bg-light rounded p-4 h-100 border border-primary shadow-sm">
                    <i class="fas fa-child fa-2x text-primary mb-2"></i>
                    <h3 class="text-primary mb-2">+1000</h3>
                    <p class="mb-0">Enfants formés</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="bg-light rounded p-4 h-100 border border-primary shadow-sm">
                    <i class="fas fa-school fa-2x text-primary mb-2"></i>
                    <h3 class="text-primary mb-2">+50</h3>
                    <p class="mb-0">Écoles partenaires</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="bg-light rounded p-4 h-100 border border-primary shadow-sm">
                    <i class="fas fa-trophy fa-2x text-primary mb-2"></i>
                    <h3 class="text-primary mb-2">10</h3>
                    <p class="mb-0">Compétitions robotiques</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="bg-light rounded p-4 h-100 border border-primary shadow-sm">
                    <i class="fas fa-calendar-alt fa-2x text-primary mb-2"></i>
                    <h3 class="text-primary mb-2">5</h3>
                    <p class="mb-0">Années d'engagement</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Nos Formateurs (Avant les partenaires) -->
    <?php
    require 'config/config.php';
    
    // Récupérer les formateurs depuis la base de données
    $formateurs = $pdo->query("
        SELECT * FROM formateurs 
        ORDER BY nom ASC
    ")->fetchAll(PDO::FETCH_ASSOC);
    ?>
    
    <div class="container py-5 bg-light">
        <div class="text-center mb-5">
            <h2 class="text-primary">Nos Formateurs</h2>
            <p class="mx-auto" style="max-width: 800px;">
                Des professionnels passionnés qui accompagnent nos élèves dans leur apprentissage.
            </p>
        </div>
        <div class="row g-4">
            <?php foreach($formateurs as $formateur): ?>
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="team-card card h-100 shadow-sm">
                    <?php if(!empty($formateur['photo'])): ?>
                        <img src="uploads/formateurs/<?= htmlspecialchars($formateur['photo']) ?>" class="team-img" alt="<?= htmlspecialchars($formateur['prenom'] . ' ' . $formateur['nom']) ?>">
                    <?php else: ?>
                        <div class="team-img bg-primary d-flex align-items-center justify-content-center">
                            <i class="fas fa-user-graduate fa-4x text-white"></i>
                        </div>
                    <?php endif; ?>
                    <div class="card-body text-center">
                        <h5 class="card-title mb-1"><?= htmlspecialchars($formateur['prenom'] . ' ' . $formateur['nom']) ?></h5>
                        <p class="text-muted small">Formateur</p>
                        <div class="social-links mt-2">
                            <a href="#" class="bg-primary text-white"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" class="bg-info text-white"><i class="fab fa-twitter"></i></a>
                            <a href="#" class="bg-danger text-white"><i class="fab fa-google"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
            <?php if(empty($formateurs)): ?>
            <div class="col-12 text-center">
                <p class="text-muted">Aucun formateur enregistré pour le moment.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Nos Partenaires -->
    <div class="container-fluid bg-light py-5">
        <div class="container py-5">
            <div class="text-center mb-5">
                <h2 class="text-primary">Nos Partenaires</h2>
                <p class="mx-auto" style="max-width: 800px;">
                    Nous collaborons avec des établissements, ONG et entreprises pour promouvoir l'éducation numérique en Guinée.
                </p>
            </div>
            <div class="partners-slider">
                <button class="partners-arrow left" aria-label="Slide précédent">&#8249;</button>
                <div class="partners-track">
                    <div><img src="img/P1.png" alt="Partenaire 1"></div>
                    <div><img src="img/P8.png" alt="Partenaire 2"></div>
                    <div><img src="img/P3.png" alt="Partenaire 3"></div>
                    <div><img src="img/P10.png" alt="Partenaire 4"></div>
                    <div><img src="img/P5.png" alt="Partenaire 5"></div>
                    <div><img src="img/P6.png" alt="Partenaire 6"></div>
                    <div><img src="img/P1.png" alt="Partenaire 1"></div>
                    <div><img src="img/P8.png" alt="Partenaire 2"></div>
                    <div><img src="img/P3.png" alt="Partenaire 3"></div>
                    <div><img src="img/P10.png" alt="Partenaire 4"></div>
                    <div><img src="img/P5.png" alt="Partenaire 5"></div>
                    <div><img src="img/P6.png" alt="Partenaire 6"></div>
                </div>
                <button class="partners-arrow right" aria-label="Slide suivant">&#8250;</button>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="container-fluid footer py-5 wow fadeIn" data-wow-delay="0.2s" style="background-color: #0d1b2a;">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-md-6 col-lg-6 col-xl-3">
                    <div class="footer-item d-flex flex-column text-white">
                        <h4 class="text-white mb-4">À propos de CSGuinée</h4>
                        <p>CSGuinée est une ONG qui forme les jeunes enfants à la robotique, et aux technologies numériques pour préparer la Guinée aux défis du 21ᵉ siècle.</p>
                    </div>
                </div>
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
                <div class="col-md-6 col-lg-6 col-xl-3">
                    <div class="footer-item d-flex flex-column text-white">
                        <h4 class="text-white mb-4"><a href="inscription_enfants.php">Inscrivez vos enfants</a></h4>
                        <p>Ne manquez aucune opportunité pour vos enfants. Chaque mois, découvrez nos ateliers, projets et nouvelles initiatives éducatives en Guinée.</p>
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
                    <span class="text-body"><a href="#" class="border-bottom text-primary"><i class="fas fa-copyright text-light me-2"></i>CSGUINEE</a>, Tout droit réservé.</span>
                </div>
                <div class="col-md-6 text-center text-md-end text-body">
                    CRÉÉ PAR L'ÉQUIPE DÉVELOPPEUR <a class="border-bottom text-primary" href="devsite.html">CSGUINEE</a>
                </div>
            </div>
        </div>
    </div>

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
    
    <script>
    // Slider partenaires
    (() => {
        const track = document.querySelector('.partners-track');
        if(track) {
            const slides = track.children;
            const prevBtn = document.querySelector('.partners-arrow.left');
            const nextBtn = document.querySelector('.partners-arrow.right');

            if(slides.length > 0) {
                const slideWidth = slides[0].offsetWidth + 20;
                let position = 0;

                function movePrev() {
                    position += slideWidth;
                    if (position > 0) position = 0;
                    track.style.transform = `translateX(${position}px)`;
                    updateButtons();
                }

                function moveNext() {
                    const maxScroll = -(slideWidth * (slides.length - Math.floor(track.parentElement.offsetWidth / slideWidth)));
                    position -= slideWidth;
                    if (position < maxScroll) position = maxScroll;
                    track.style.transform = `translateX(${position}px)`;
                    updateButtons();
                }

                function updateButtons() {
                    if(prevBtn) prevBtn.disabled = position === 0;
                    const maxScroll = -(slideWidth * (slides.length - Math.floor(track.parentElement.offsetWidth / slideWidth)));
                    if(nextBtn) nextBtn.disabled = position <= maxScroll;
                }

                if(prevBtn) prevBtn.addEventListener('click', movePrev);
                if(nextBtn) nextBtn.addEventListener('click', moveNext);

                updateButtons();

                // Auto slide
                let autoSlide = setInterval(() => {
                    const maxScroll = -(slideWidth * (slides.length - Math.floor(track.parentElement.offsetWidth / slideWidth)));
                    if (position <= maxScroll) {
                        position = 0;
                    } else {
                        position -= slideWidth;
                    }
                    track.style.transform = `translateX(${position}px)`;
                    updateButtons();
                }, 3000);

                window.addEventListener('resize', () => {
                    position = 0;
                    track.style.transform = `translateX(${position}px)`;
                    updateButtons();
                    clearInterval(autoSlide);
                    autoSlide = setInterval(() => {
                        const maxScroll = -(slideWidth * (slides.length - Math.floor(track.parentElement.offsetWidth / slideWidth)));
                        if (position <= maxScroll) {
                            position = 0;
                        } else {
                            position -= slideWidth;
                        }
                        track.style.transform = `translateX(${position}px)`;
                        updateButtons();
                    }, 3000);
                });
            }
        }
    })();
    </script>
</body>
</html>