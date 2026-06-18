<?php
session_start();
require_once '../config/config.php';

// Récupérer tous les cours actifs avec leurs statistiques
$cours = $pdo->query("
    SELECT c.*, 
    COUNT(DISTINCT i.id_eleve) as nb_inscrits
    FROM cours c
    LEFT JOIN inscriptions_cours i ON c.id = i.id_cours AND i.statut_paiement = 'paye'
    WHERE c.statut = 'actif'
    GROUP BY c.id
    ORDER BY c.prix ASC, c.date_creation DESC
")->fetchAll();

// Séparer les cours gratuits et payants
$cours_gratuits = array_filter($cours, fn($c) => $c['prix'] == 0);
$cours_payants = array_filter($cours, fn($c) => $c['prix'] > 0);

// Récupérer les statistiques supplémentaires
$total_certificats = $pdo->query("SELECT COUNT(*) FROM certificats")->fetchColumn();
$total_formateurs = $pdo->query("SELECT COUNT(*) FROM formateurs")->fetchColumn();
$total_eleves_inscrits = $pdo->query("SELECT COUNT(DISTINCT id_eleve) FROM inscriptions_cours WHERE statut_paiement='paye'")->fetchColumn();

// Fonction pour obtenir une image de cours
function getCourseImage($cours) {
    // Si une image est définie dans la BD et existe
    if (!empty($cours['image']) && file_exists('../uploads/cours/' . $cours['image'])) {
        return '../uploads/cours/' . $cours['image'];
    }
    
    // Sinon, utiliser une image par thème basée sur le titre
    $titre = strtolower($cours['titre']);
    
    if (strpos($titre, 'robotique') !== false || strpos($titre, 'robot') !== false) {
        return 'https://img.icons8.com/color/240/robot.png';
    } elseif (strpos($titre, 'arduino') !== false) {
        return 'https://img.icons8.com/color/240/arduino.png';
    } elseif (strpos($titre, 'python') !== false) {
        return 'https://img.icons8.com/color/240/python.png';
    } elseif (strpos($titre, 'scratch') !== false) {
        return 'https://img.icons8.com/color/240/scratch.png';
    } elseif (strpos($titre, 'raspberry') !== false) {
        return 'https://img.icons8.com/color/240/raspberry-pi.png';
    } elseif (strpos($titre, 'intelligence') !== false || strpos($titre, 'ia') !== false) {
        return 'https://img.icons8.com/color/240/artificial-intelligence.png';
    } elseif (strpos($titre, 'web') !== false || strpos($titre, 'html') !== false) {
        return 'https://img.icons8.com/color/240/html-5.png';
    } elseif (strpos($titre, 'unity') !== false || strpos($titre, 'jeu') !== false) {
        return 'https://img.icons8.com/color/240/unity.png';
    }
    
    // Image par défaut
    return 'https://placehold.co/400x200/00dacf/white?text=' . urlencode($cours['titre']);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>E-Learning CSGUINEE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="icon" type="image/png" href="../img/favicon/favicon.ico">
    <style>
        :root { --primary: #00dacf; --secondary: #00888d; --dark: #0d1b2a; --free: #28a745; }
        body { background: #f8f9fa; }
        .navbar-custom { background: var(--dark); }
        .hero-section { background: linear-gradient(135deg, var(--dark) 0%, #1a2a3a 100%); color: white; padding: 60px 0; margin-bottom: 40px; }
        .course-card { background: white; border-radius: 15px; overflow: hidden; transition: transform 0.3s; box-shadow: 0 2px 10px rgba(0,0,0,0.05); height: 100%; }
        .course-card:hover { transform: translateY(-5px); box-shadow: 0 10px 30px rgba(0,0,0,0.15); }
        .course-image { height: 180px; object-fit: cover; width: 100%; background: linear-gradient(135deg, #667eea, #764ba2); display: flex; align-items: center; justify-content: center; }
        .course-image i { font-size: 60px; color: white; opacity: 0.8; }
        .course-price { font-size: 24px; font-weight: bold; color: var(--primary); }
        .course-price-free { color: var(--free); }
        .btn-free { background: linear-gradient(135deg, #28a745, #20c997); border: none; color: white; padding: 10px; border-radius: 25px; width: 100%; }
        .btn-paid { background: linear-gradient(135deg, var(--primary), var(--secondary)); border: none; color: white; padding: 10px; border-radius: 25px; width: 100%; }
        .btn-free:hover, .btn-paid:hover { transform: translateY(-2px); }
        .free-badge { background: var(--free); color: white; padding: 5px 12px; border-radius: 20px; font-size: 12px; }
        .section-title { margin-bottom: 30px; padding-bottom: 15px; border-bottom: 3px solid var(--primary); display: inline-block; }
        
        /* Pour 4 cours par ligne sur desktop */
        @media (min-width: 1200px) { .col-xl-3 { flex: 0 0 auto; width: 25%; } }
        @media (min-width: 768px) and (max-width: 1199px) { .col-md-4 { flex: 0 0 auto; width: 33.33333333%; } }
        @media (max-width: 767px) { .col-sm-6 { flex: 0 0 auto; width: 50%; } }
        
        /* Pour que les 6 statistiques tiennent sur une ligne */
        .stat-col {
            flex: 0 0 auto;
            width: 16.66666667%;
        }
        @media (max-width: 992px) { .stat-col { width: 33.33333333%; } }
        @media (max-width: 576px) { .stat-col { width: 50%; } }
        
        .stat-card {
            transition: transform 0.3s;
            height: 100%;
        }
        .stat-card:hover { transform: translateY(-5px); }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-custom navbar-dark sticky-top">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <i class="fas fa-graduation-cap me-2"></i>
            <strong>E-Learning CSGUINEE</strong>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                        <a class="nav-link" href="../index.php">
                            <i class="fas fa-home"></i> Accueil
                        </a>
                    </li>
                     <li class="nav-item">
                        <a class="nav-link active" href="index.php">
                            <i class="fas fa-graduation-cap"></i> E-learning
                        </a>
                    </li>
                <?php if(isset($_SESSION['eleve_id'])): ?>
                    <li class="nav-item">
                        <a class="nav-link " href="mes_cours.php">
                            <i class="fas fa-book-open"></i> Mes cours
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" role="button">
                            <i class="fas fa-user-circle"></i> 
                            <?= htmlspecialchars($eleve['prenom'] ?? 'Mon compte') ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item" href="mon_profil.php">
                                    <i class="fas fa-id-card me-2"></i> Mon profil
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="mes_certificats.php">
                                    <i class="fas fa-certificate me-2"></i> Mes certificats
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item text-danger" href="../logout.php">
                                    <i class="fas fa-sign-out-alt me-2"></i> Déconnexion
                                </a>
                            </li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="btn btn-outline-primary ms-2" href="../login.php">
                            <i class="fas fa-sign-in-alt"></i> Connexion
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<div class="hero-section">
    <div class="container text-center">
        <h1 class="display-4 fw-bold">Apprenez la Robotique et la Programmation</h1>
        <p class="lead">Des formations de qualité pour préparer vos enfants aux métiers du futur</p>
        <a href="#cours" class="btn btn-primary btn-lg mt-3"><i class="fas fa-play-circle me-2"></i>Voir les cours</a>
    </div>
</div>

<div class="container mb-5">
    <!-- Statistiques - 6 cartes sur une ligne -->
    <div class="row text-center mb-5 g-3">
        <div class="stat-col">
            <div class="card border-0 shadow-sm p-3 stat-card">
                <i class="fas fa-book-open fa-3x" style="color:var(--primary)"></i>
                <h3 class="mt-2"><?= count($cours) ?></h3>
                <p class="text-muted">Cours disponibles</p>
            </div>
        </div>
        <div class="stat-col">
            <div class="card border-0 shadow-sm p-3 stat-card">
                <i class="fas fa-gift fa-3x" style="color:#28a745"></i>
                <h3 class="mt-2"><?= count($cours_gratuits) ?></h3>
                <p class="text-muted">Cours gratuits</p>
            </div>
        </div>
        <div class="stat-col">
            <div class="card border-0 shadow-sm p-3 stat-card">
                <i class="fas fa-user-graduate fa-3x" style="color:#f39c12"></i>
                <h3 class="mt-2"><?= count($cours_payants) ?></h3>
                <p class="text-muted">Formations pro</p>
            </div>
        </div>
        <div class="stat-col">
            <div class="card border-0 shadow-sm p-3 stat-card">
                <i class="fas fa-users fa-3x" style="color:var(--primary)"></i>
                <h3 class="mt-2"><?= number_format($total_eleves_inscrits) ?></h3>
                <p class="text-muted">Élèves inscrits</p>
            </div>
        </div>
        <div class="stat-col">
            <div class="card border-0 shadow-sm p-3 stat-card">
                <i class="fas fa-chalkboard-user fa-3x" style="color:#17a2b8"></i>
                <h3 class="mt-2"><?= number_format($total_formateurs) ?></h3>
                <p class="text-muted">Formateurs</p>
            </div>
        </div>
         <div class="stat-col">
            <div class="card border-0 shadow-sm p-3 stat-card">
                <i class="fas fa-certificate fa-3x" style="color:#ffc107"></i>
                <h3 class="mt-2"><?= number_format($total_certificats) ?></h3>
                <p class="text-muted">Certificats délivrés</p>
            </div>
        </div>
    </div>

    <!-- Cours Gratuits -->
    <?php if(!empty($cours_gratuits)): ?>
    <div class="mb-5">
        <div class="section-title"><h2><i class="fas fa-gift me-2" style="color:#28a745"></i>Cours Gratuits</h2></div>
        <div class="row">
            <?php foreach($cours_gratuits as $c): 
                $est_inscrit = false;
                if(isset($_SESSION['eleve_id'])){
                    $stmt = $pdo->prepare("SELECT COUNT(*) FROM inscriptions_cours WHERE id_eleve = ? AND id_cours = ? AND statut_paiement='paye'");
                    $stmt->execute([$_SESSION['eleve_id'], $c['id']]);
                    $est_inscrit = $stmt->fetchColumn() > 0;
                }
                $imageSrc = getCourseImage($c);
            ?>
            <div class="col-xl-3 col-md-4 col-sm-6 mb-4">
                <div class="course-card">
                    <?php if(strpos($imageSrc, '.jpg') !== false || strpos($imageSrc, '.png') !== false): ?>
                        <img src="<?= $imageSrc ?>" class="course-image" alt="<?= htmlspecialchars($c['titre']) ?>">
                    <?php else: ?>
                        <div class="course-image"><i class="fas fa-robot"></i></div>
                    <?php endif; ?>
                    <div class="p-3">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="badge bg-<?= $c['niveau']=='debutant'?'success':($c['niveau']=='intermediaire'?'warning':'danger') ?>"><?= ucfirst($c['niveau']) ?></span>
                            <span class="free-badge"><i class="fas fa-gift"></i> GRATUIT</span>
                        </div>
                        <h5><?= htmlspecialchars($c['titre']) ?></h5>
                        <p class="text-muted small"><?= substr($c['description'], 0, 80) ?>...</p>
                        <div class="mb-2"><small><i class="fas fa-user-graduate"></i> <?= $c['nb_inscrits'] ?> élèves • <i class="fas fa-clock"></i> <?= $c['duree'] ?>h</small></div>
                        <?php if($est_inscrit): ?>
                            <a href="cours.php?id=<?= $c['id'] ?>" class="btn btn-success w-100"><i class="fas fa-play me-2"></i>Continuer</a>
                        <?php else: ?>
                            <a href="inscription_cours.php?cours_id=<?= $c['id'] ?>" class="btn-free"><i class="fas fa-download me-2"></i>S'inscrire gratuitement</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Cours Payants -->
    <?php if(!empty($cours_payants)): ?>
    <div id="cours" class="mb-5">
        <div class="section-title"><h2><i class="fas fa-credit-card me-2" style="color:var(--primary)"></i>Formations Payantes</h2></div>
        <div class="row">
            <?php foreach($cours_payants as $c): 
                $est_inscrit = false;
                if(isset($_SESSION['eleve_id'])){
                    $stmt = $pdo->prepare("SELECT COUNT(*) FROM inscriptions_cours WHERE id_eleve = ? AND id_cours = ? AND statut_paiement='paye'");
                    $stmt->execute([$_SESSION['eleve_id'], $c['id']]);
                    $est_inscrit = $stmt->fetchColumn() > 0;
                }
                $imageSrc = getCourseImage($c);
            ?>
            <div class="col-xl-3 col-md-4 col-sm-6 mb-4">
                <div class="course-card">
                    <?php if(strpos($imageSrc, '.jpg') !== false || strpos($imageSrc, '.png') !== false): ?>
                        <img src="<?= $imageSrc ?>" class="course-image" alt="<?= htmlspecialchars($c['titre']) ?>">
                    <?php else: ?>
                        <div class="course-image"><i class="fas fa-chalkboard-user"></i></div>
                    <?php endif; ?>
                    <div class="p-3">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="badge bg-<?= $c['niveau']=='debutant'?'success':($c['niveau']=='intermediaire'?'warning':'danger') ?>"><?= ucfirst($c['niveau']) ?></span>
                            <span class="badge bg-warning"><i class="fas fa-certificate"></i> Certificat</span>
                        </div>
                        <h5><?= htmlspecialchars($c['titre']) ?></h5>
                        <p class="text-muted small"><?= substr($c['description'], 0, 80) ?>...</p>
                        <div class="mb-2"><small><i class="fas fa-user-graduate"></i> <?= $c['nb_inscrits'] ?> élèves • <i class="fas fa-clock"></i> <?= $c['duree'] ?>h</small></div>
                        <div class="mb-3"><span class="course-price"><?= number_format($c['prix'], 0, ',', ' ') ?> GNF</span></div>
                        <?php if($est_inscrit): ?>
                            <a href="cours.php?id=<?= $c['id'] ?>" class="btn btn-success w-100"><i class="fas fa-play me-2"></i>Continuer</a>
                        <?php else: ?>
                            <a href="inscription_cours.php?cours_id=<?= $c['id'] ?>" class="btn-paid"><i class="fas fa-shopping-cart me-2"></i>S'inscrire - <?= number_format($c['prix'], 0, ',', ' ') ?> GNF</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>