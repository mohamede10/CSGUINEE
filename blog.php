            <?php
require 'config/config.php';

$blogs = $pdo->query("SELECT * FROM blogs ORDER BY date_evenement DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">

    <head>
        <meta charset="utf-8">
        <title>blogs csguinee   </title>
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

        <link rel="icon" type="image/png" href="img/favicon/favicon.ico">

        <!-- Customized Bootstrap Stylesheet -->
        <link href="css/bootstrap.min.css" rel="stylesheet">

        <!-- Template Stylesheet -->
        <link href="css/style.css" rel="stylesheet">
         <style>
            .project-img img {
                width: 100%;
                height: 250px; /* tu peux ajuster : 200px, 300px etc */
                object-fit: cover;
                border-radius: 8px;
            }
        </style>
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
                            <a href="#" class="text-muted me-4"><i class="fas fa-map-marker-alt text-primary me-2"></i>Find A Location</a>
                            <a href="#" class="text-muted me-4"><i class="fas fa-phone-alt text-primary me-2"></i>+01234567890</a>
                            <a href="#" class="text-muted me-0"><i class="fas fa-envelope text-primary me-2"></i>Example@gmail.com</a>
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
                            <a href="about.php" class="nav-item nav-link ">Apropos</a>
                            <a href="service.php" class="nav-item nav-link">Services</a>
                            <a href="project.php" class="nav-item nav-link">Projets</a>
                            <a href="about.php" class="nav-item nav-link active">Blog</a>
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
                <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">Blogs</h4>
                <ol class="breadcrumb justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
                    <li class="breadcrumb-item"><a href="index.php">Accueil</a></li>
                    <li class="breadcrumb-item"><a href="about.php">A propos</a></li>
                    <li class="breadcrumb-item active text-primary">Blog</li>
                </ol>    
            </div>
        </div>
        <!-- Header End -->

      <!-- Blog Start -->
<div class="container-fluid blog py-5">
    <div class="container">
        <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 800px;">
        
            <h1 class="display-4">Ateliers, Compétitions & Projets d'Innovation</h1>
            <p class="mt-3">Découvrez quelques moments forts du CSGUINÉE à travers nos programmes, projets et événements éducatifs.</p>
        </div>
        <div class="row g-4 justify-content-center">



<div class="row g-4 justify-content-center">
<?php foreach ($blogs as $blog): ?>
    <div class="col-md-6 col-lg-6 col-xl-4">
        <div class="blog-item bg-light rounded p-4">
           
            <div class="project-img">
                <img src="uploads/blogs/<?= htmlspecialchars($blog['image']) ?>" 
                     class="img-fluid w-100 rounded" alt="<?= htmlspecialchars($blog['titre']) ?>">
            </div>
             <div class="mb-4">
                <h4 class="text-primary mb-2"><?= htmlspecialchars($blog['titre']) ?></h4>
                <div class="d-flex justify-content-between">
                    <p class="mb-0"><?= date("d M Y", strtotime($blog['date_evenement'])) ?></p>
                    <p class="mb-0">Par <?= htmlspecialchars($blog['auteur']) ?></p>
                </div>
            </div>
            <!-- Bouton qui ouvre la modale -->
            <a class="btn btn-primary rounded-pill py-2 px-4" 
               data-bs-toggle="modal" 
               data-bs-target="#modalBlog<?= $blog['id'] ?>">
               Lire plus
            </a>
        </div>
    </div>

    <!-- Modale -->
    <div class="modal fade" id="modalBlog<?= $blog['id'] ?>" tabindex="-1" aria-labelledby="modalLabel<?= $blog['id'] ?>" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title text-primary" id="modalLabel<?= $blog['id'] ?>">
              <?= htmlspecialchars($blog['titre']) ?>
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
          </div>
          <div class="modal-body">
            <p><?= nl2br($blog['contenu']) ?></p>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
          </div>
        </div>
      </div>
    </div>
<?php endforeach; ?>
</div>



        </div>
    </div>
</div>
<!-- Blog End -->
<?php include 'footer.php' ?>