<?php
require 'config/config.php';

$alert = "";

// Si formulaire soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre   = trim($_POST['titre']);
    $auteur  = trim($_POST['auteur']);
    $date_evenement = $_POST['date_evenement'];
    $contenu = trim($_POST['contenu']);

    // Upload image
    $image = "";
    if (!empty($_FILES['image']['name'])) {
        $uploadDir = "uploads/blogs/";
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        $fileName = time() . "_" . basename($_FILES['image']['name']);
        $targetPath = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
            $image = $fileName;
        }
    }

    // Insertion
    $stmt = $pdo->prepare("INSERT INTO blogs (titre, auteur, date_evenement, image, contenu) 
                           VALUES (?, ?, ?, ?, ?)");
    if($stmt->execute([$titre, $auteur, $date_evenement, $image, $contenu])){
        // Redirection après succès (PRG)
        header("Location: ".$_SERVER['PHP_SELF']."?success=1");
        exit;
    } else {
        header("Location: ".$_SERVER['PHP_SELF']."?error=1");
        exit;
    }
}

// Vérifie si success ou error
if (isset($_GET['success'])) {
    $alert = "
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            title: 'Succès ',
            text: 'Article ajouté avec succès !',
            icon: 'success',
            confirmButtonText: 'Voir les articles',
            confirmButtonColor: '#3085d6'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'blog.php';
            }
        });
    });
    </script>";
}
elseif (isset($_GET['error'])) {
    $alert = "
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            title: 'Erreur ⚠️',
            text: 'Une erreur est survenue lors de l’enregistrement.',
            icon: 'error',
            confirmButtonText: 'Réessayer',
            confirmButtonColor: '#d33'
        });
    });
    </script>";
}
?>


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


  
    </head>

    <body>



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
            <div class="container px-0">
                <nav class="navbar navbar-expand-lg navbar-dark bg-white py-3 px-4">
                    <a href="index.php" class="navbar-brand p-0">
                        <h1 class="text-primary m-0"><i class="fas fa-machine me-3"></i>CSGUINEE</h1>
                        <!-- <img src="img/logo.png" alt="Logo"> -->
                    </a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                        <span class="fa fa-bars"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarCollapse">
                        <div class="navbar-nav ms-auto py-0">
                            <div class="nav-item dropdown">
                                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Partenaires</a>
                                <div class="dropdown-menu m-0">
                                    <a href="lst_parte.php" class="dropdown-item">Ecoles partenaires</a>
                                    <a href="team.php" class="dropdown-item">Nos Steam</a>
                                    <a href="inscription_parte.php" class="dropdown-item active">Etre partenaire</a>
                                </div>
                            </div>
                      
                            <a href="about.php" class="nav-item nav-link">Qui sommes-nous</a>
                            <a href="service.php" class="nav-item nav-link">Services</a>
                            <a href="project.php" class="nav-item nav-link">Projets</a>
                            <div class="nav-item dropdown">
                                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Plus</a>
                                <div class="dropdown-menu m-0">
                                    <a href="blog.php" class="dropdown-item">Compte elèves</a>
                                    <a href="team.php" class="dropdown-item">Notre équipe</a>
                                    <a href="testimonial.php" class="dropdown-item">Temoingnge</a>
                                </div>
                            </div>
                            <a href="contact.php" class="nav-item nav-link">Contact</a>
                        </div>
                        <div class="d-flex align-items-center flex-nowrap pt-xl-0">
                            
                            <a href="#" class="btn btn-primary rounded-pill text-white py-2 px-4 ms-2 flex-wrap flex-sm-shrink-0">Actualité</a>
                        </div>
                    </div>
                </nav>
            </div>
        </div>
        <!-- Navbar & Hero End -->

      
  <style>
    * {
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f5f7fa;
      margin: 0;
      padding: 0;
    }

    .main-container {
      display: flex;
      min-height: 100vh;
    }

    .form-container {
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 40px 20px;
    }

    .form-box {
      background: #ffffff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
      width: 100%;
      max-width: 500px;
    }

    .logo {
      max-width: 120px;
      display: block;
      margin: 0 auto 20px auto;
    }

    h2 {
      text-align: center;
      margin-bottom: 25px;
      color: #333;
    }

    form {
      text-align: left;
    }

    label {
      display: block;
      margin-bottom: 6px;
      font-weight: 500;
      color: #444;
    }

    input {
      width: 100%;
      padding: 10px;
      margin-bottom: 18px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 15px;
    }

    button {
      width: 100%;
      padding: 12px;
      background:rgb(2, 188, 221);
      color: white;
      font-size: 16px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    button:hover {
      background:rgb(20, 134, 132);
    }

    .image-container {
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: center;
      background: #e0eaf6;
      overflow: hidden;
    }

    .image-container img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    /* Responsive */
    @media (max-width: 768px) {
      .main-container {
        flex-direction: column;
      }

      .image-container {
        display: none;
        
      }

      .form-container {
        padding: 20px;
      }

      .form-box {
        max-width: 100%;
      }
    }
  </style>
  <style>
  /* Animation du formulaire */
  .form-box {
    animation: fadeInUp 1s ease both;
  }

  /* Animation focus sur les champs */
  input:focus {
    border-color: rgb(2, 188, 221);
    box-shadow: 0 0 5px rgba(2, 188, 221, 0.6);
    transition: all 0.3s ease;
  }

  /* Animation bouton hover */
  button:hover {
    animation: pulse 0.6s;
  }
</style>

</head>
<body>
  <div class="main-container">
    <!-- Formulaire -->
    <div class="form-container">
      <div class="form-box">
        <img src="logo.jpg" alt="Logo" class="logo" />
       <h2>Ajouter un article <br> <span class="text-info text-center">Semaine du numérique</span></h2> 
        <form method="post" enctype="multipart/form-data">
            <label>Titre :</label><br>
            <input type="text" name="titre" required><br><br>

            <label>Auteur :</label><br>
            <input type="text" name="auteur" value="CSGUINEE"><br><br>

            <label>Date de publication :</label><br>
            <input type="date" name="date_evenement" required><br><br>

            <label>Image :</label><br>
            <input type="file" name="image" accept="image/*" required><br><br>

            <label>Contenu :</label><br>
            <textarea name="contenu" rows="5" cols="40" required></textarea><br><br>
                                                        
            <button type="submit">Enregistrer</button>
        </form>
      </div>
    </div>

    <!-- Image -->
    <div class="image-container form-box">
      <img src="img/child-making-robot.jpg" alt="Formation en elearning">
    </div>
  </div>

  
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

        <script>
  $(document).ready(function(){
    // Animation au focus
    $('input').on('focus', function(){
      $(this).addClass('animate__animated animate__pulse');
    }).on('blur', function(){
      $(this).removeClass('animate__animated animate__pulse');
    });

    // Animation du bouton au clic
    $('button[type="submit"]').on('click', function(){
      $(this).addClass('animate__animated animate__rubberBand');
      setTimeout(() => {
        $(this).removeClass('animate__animated animate__rubberBand');
      }, 1000);
    });
  });
</script>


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

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <?php if (!empty($alert)) echo $alert; ?>
    </body>

</html>