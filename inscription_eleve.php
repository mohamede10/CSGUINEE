<?php
require 'config/config.php';

// Charger les écoles partenaires
$ecoles = $pdo->query("SELECT id, nom_ecole FROM partenaires ORDER BY nom_ecole ASC")
             ->fetchAll(PDO::FETCH_ASSOC);


if (!empty($message)): ?>
  <div class="alert alert-<?= $type ?> alert-dismissible fade show" role="alert">
    <?= $message ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
<?php endif;


?>
<!DOCTYPE html>
<html lang="fr">
      <head>
        <meta charset="utf-8">
        <title>CSGUINEE — Inscription Élève</title>
        <meta content="width=device-width, initial-scale=1.0" name="viewport">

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
          * { box-sizing: border-box; }
          body { font-family: 'Segoe UI', sans-serif; background:#f5f7fa; margin:0; padding:0; }
          .main-container { display:flex; min-height:100vh; }
          .form-container { flex:1; display:flex; justify-content:center; align-items:center; padding:40px 20px; }
          .form-box { background:#fff; padding:30px; border-radius:12px; box-shadow:0 8px 20px rgba(0,0,0,.1); width:100%; max-width:500px; }
          .logo { max-width:120px; display:block; margin:0 auto 20px; }
          h2 { text-align:center; margin-bottom:25px; color:#333; }
          form { text-align:left; }
          label { display:block; margin-bottom:6px; font-weight:500; color:#444; }
          input, select { width:100%; padding:10px; margin-bottom:18px; border:1px solid #ccc; border-radius:8px; font-size:15px; }
          button { width:100%; padding:12px; background:rgb(2,188,221); color:#fff; font-size:16px; border:none; border-radius:8px; cursor:pointer; transition:background .3s ease; }
          button:hover { background:rgb(20,134,132); }
          .image-container { flex:1; display:flex; justify-content:center; align-items:center; background:#e0eaf6; overflow:hidden; }
          .image-container img { width:100%; height:100%; object-fit:cover; }
          @media (max-width: 768px){ .main-container{flex-direction:column;} .image-container{display:none;} .form-container{padding:20px;} .form-box{max-width:100%;} }
          .form-box{ animation: fadeInUp 1s ease both; }
          input:focus, select:focus{ border-color:rgb(2,188,221); box-shadow:0 0 5px rgba(2,188,221,.6); transition:all .3s ease; }
          button:hover{ animation:pulse .6s; }
        </style>
      </head>
  <body>

        <!-- Topbar -->
        <div class="container-fluid topbar px-0 d-none d-lg-block">
          <div class="container px-0">
            <div class="row gx-0 align-items-center" style="height:45px;">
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
                            <a href="elearning/index.php" class="nav-item nav-link">Se Former</a>
                            <a href="project.php" class="nav-item nav-link">Projets</a>
                            <a href="blog.php" class="nav-item nav-link">Blog</a>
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

          <!-- Main -->
          <div class="main-container">
            <div class="form-container">
              <div class="form-box">
                <img src="logo.jpg" alt="Logo" class="logo" />
                <h2>Inscription Élève</h2>

                <form action="traitement_eleves.php" method="POST" enctype="multipart/form-data">
            
            <label>Nom :</label>
            <input type="text" name="nom" required><br>

            <label>Prénom :</label>
            <input type="text" name="prenom" required><br>

            <label>Date de naissance :</label>
            <input type="date" name="date_naissance" required><br>

            <label>Sexe :</label>
            <select name="sexe" required>
              <option value="">-- Choisir --</option>
              <option value="M">Masculin</option>
              <option value="F">Féminin</option>
            </select><br>

            <label>Téléphone :</label>
            <input type="text" name="telephone"><br>

            <label>Email :</label>
            <input type="email" name="email"><br>

            <label>Adresse :</label>
            <input type="text" name="adresse"><br>

            <label>École Partenaire :</label>
            <select name="id_partenaire" required>
              <option value="">-- Sélectionner --</option>
              <?php foreach($ecoles as $e): ?>
                <option value="<?= (int)$e['id'] ?>"><?= htmlspecialchars($e['nom_ecole']) ?></option>
              <?php endforeach; ?>
            </select><br>

            <label>Photo :</label>
            <input type="file" name="photo" accept="image/*"><br>

            <label>Mot de passe :</label>
            <input type="password" name="mot_de_passe" required><br>

            <button type="submit">S'inscrire</button>
          </form>

              </div>
            </div>

            <div class="image-container form-box">
              <img src="img/child-making-robot.jpg" alt="Formation en elearning">
            </div>
          </div>

          <!-- Footer -->
          <div class="container-fluid footer py-5 wow fadeIn" data-wow-delay="0.2s" style="background-color:#0d1b2a;">
            <div class="container py-5">
              <div class="row g-5">
                <div class="col-md-6 col-lg-6 col-xl-3">
                  <div class="footer-item d-flex flex-column text-white">
                    <h4 class="text-white mb-4">À propos de CSGuinée</h4>
                    <p>CSGuinée est une ONG qui forme les jeunes enfants à la elearning, et aux technologies numériques pour préparer la Guinée aux défis du 21ᵉ siècle.</p>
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
                  <span class="text-body"><a href="#" class="border-bottom text-primary"><i class="fas fa-copyright text-light me-2"></i>CSGUINEE</a>, Tout droit reservé.</span>
                </div>
                <div class="col-md-6 text-center text-md-end text-body">
                  CRÉÉ PAR L'ÉQUIPE DÉVELOPPEUR <a class="border-bottom text-primary" href="devsite.html">CSGUINEE</a>
                </div>
              </div>
            </div>
          </div>

          <!-- JS (placer jQuery AVANT le script qui l’utilise) -->
          <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
          <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
          <script src="lib/wow/wow.min.js"></script>
          <script src="lib/easing/easing.min.js"></script>
          <script src="lib/waypoints/waypoints.min.js"></script>
          <script src="lib/counterup/counterup.min.js"></script>
          <script src="lib/owlcarousel/owl.carousel.min.js"></script>
          <script src="lib/lightbox/js/lightbox.min.js"></script>
          <script src="js/main.js"></script>

          <script>
              // Animations jQuery
              $(function(){
                $('input, select').on('focus', function(){
                  $(this).addClass('animate__animated animate__pulse');
                }).on('blur', function(){
                  $(this).removeClass('animate__animated animate__pulse');
                });

                $('button[type="submit"]').on('click', function(){
                  $(this).addClass('animate__animated animate__rubberBand');
                  setTimeout(() => $(this).removeClass('animate__animated animate__rubberBand'), 1000);
                });
              });
          </script>
  </body>
</html>