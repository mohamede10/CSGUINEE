<?php
// Connexion à la base
require 'config/config.php'; // ici tu as $pdo

// ---------------------
// Pagination
// ---------------------
$limit = 8; // nombre de membres par page
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
if ($page < 1) $page = 1;

$offset = ($page - 1) * $limit;

// Compter le nombre total de membres
$total_sql = "SELECT COUNT(*) FROM equipe";
$total_stmt = $pdo->query($total_sql);
$total_membres = $total_stmt->fetchColumn();
$total_pages = ceil($total_membres / $limit);

// Récupérer les membres de la page courante
$sql = "SELECT * FROM equipe ORDER BY id DESC LIMIT :limit OFFSET :offset";
$stmt = $pdo->prepare($sql);
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$membres = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">

    <head>
        <meta charset="utf-8">
        <title>apropos</title>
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
            .team-photo {
  width: 100%;
  height: 300px; /* tu peux ajuster la hauteur (250px, 200px...) */
  object-fit: cover; /* garde le ratio et coupe l’excédent */
  object-position: center; /* centre l’image */
  border-radius: 8px 8px 0 0; /* arrondir le haut comme Bootstrap */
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
                             <a href="index.php" class="nav-item nav-link">Accueil</a>
                            <div class="nav-item dropdown">
                                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Partenaires</a>
                                <div class="dropdown-menu m-0">
                                    <a href="ecoles_partenaires.php" class="dropdown-item">Ecoles partenaires</a>
                                    <a href="eleves.php" class="dropdown-item">Nos élèves</a>
                                    <a href="formateurs.php" class="dropdown-item">Nos formateurs</a>
                                </div>
                            </div>
                            <a href="about.php" class="nav-item nav-link active">Qui sommes-nous</a>
                            <a href="service.php" class="nav-item nav-link">Services</a>
                            <div class="nav-item dropdown">
                                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Plus</a>
                                <div class="dropdown-menu m-0">
                                    <a href="blog.php" class="dropdown-item">Blog</a>
                                    <a href="team.php" class="dropdown-item">Notre Equipe</a>
                                    <a href="project.php" class="nav-item nav-link">Projets</a>
                                    <a href="contact.php" class="nav-item nav-link">Contact</a>
                                </div>
                            </div>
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

        <!-- Modal Search Start -->
        <div class="modal fade" id="searchModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-fullscreen">
                <div class="modal-content rounded-0">
                  
                    <div class="modal-body d-flex align-items-center">
                        <div class="input-group w-75 mx-auto d-flex">
                            <input type="search" class="form-control p-3" placeholder="keywords" aria-describedby="search-icon-1">
                            <span id="search-icon-1" class="input-group-text p-3"><i class="fa fa-search"></i></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Modal Search End -->

        <!-- Header Start -->
        <div class="container-fluid bg-breadcrumb">
            <div class="bg-breadcrumb-single"></div>
            <div class="container text-center py-5" style="max-width: 900px;">
                <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">A propos de CSGUINEE</h4>
                <h3 class="text-white">Votre centre de formation en elearning</h3>
                <ol class="breadcrumb justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
                    <li class="breadcrumb-item"><a href="about.php">Projets</a></li>
                    <li class="breadcrumb-item"><a href="service.php">Services</a></li>
                    <li class="breadcrumb-item text-primary"><a href="contact.php">Contact</a></li>
                </ol>    
            </div>
        </div>
        <!-- Header End -->

<!-- Team Start -->
<div class="container-fluid team py-5">
    <div class="container">
        <div class="text-center mx-auto pb-5" style="max-width: 800px;">    
            <h3 class="display-6"><span class="text-primary">CSGUINEE</span> une équipe vers le numérique</h3>
        </div>
        <div class="row g-4 justify-content-center">

            <?php if (!empty($membres)): ?>
                <?php foreach ($membres as $row): ?>
                    <div class="col-sm-6 col-md-6 col-lg-4 col-xl-3">
                        <div class="team-item rounded">
                            <div class="team-img">
                                <img src="<?php echo $row['image'] ? $row['image'] : 'img/default-avatar.png'; ?>" 
                                    class="team-photo img-fluid w-100 rounded-top" 
                                    alt="<?php echo htmlspecialchars($row['nom'].' '.$row['prenom']); ?>">
                            </div>
                            <div class="team-content bg-dark text-center rounded-bottom p-4">
                                <div class="team-content-inner rounded-bottom">
                                    <h4 class="text-white">
                                        <?php echo htmlspecialchars($row['prenom'])." ".htmlspecialchars($row['nom']); ?>
                                    </h4>
                                    <p class="text-muted mb-0"><?php echo htmlspecialchars($row['fonction']); ?></p>
                                    <small class="text-light"><?php echo htmlspecialchars($row['telephone']); ?></small><br>
                                    <small class="text-light"><?php echo htmlspecialchars($row['email']); ?></small>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-center text-danger">Aucun membre enregistré pour le moment.</p>
            <?php endif; ?>

        </div>

        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
        <nav aria-label="Page navigation">
            <ul class="pagination justify-content-center mt-4">
                <!-- Lien vers la page précédente -->
                <li class="page-item <?php if($page <= 1) echo 'disabled'; ?>">
                    <a class="page-link" href="?page=<?php echo $page-1; ?>">Précédent</a>
                </li>

                <!-- Numéros de page -->
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <li class="page-item <?php if($i == $page) echo 'active'; ?>">
                        <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                    </li>
                <?php endfor; ?>

                <!-- Lien vers la page suivante -->
                <li class="page-item <?php if($page >= $total_pages) echo 'disabled'; ?>">
                    <a class="page-link" href="?page=<?php echo $page+1; ?>">Suivant</a>
                </li>
            </ul>
        </nav>
        <?php endif; ?>
    </div>
</div>
<!-- Team End -->

<!-- Footer -->
<?php include("footer.php"); ?> 

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/main.js"></script>
</body>
</html>
