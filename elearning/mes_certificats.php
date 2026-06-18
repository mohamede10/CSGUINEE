<?php
session_start();
if (!isset($_SESSION['eleve_id'])) {
    header('Location: ../login.php');
    exit();
}

require_once '../config/config.php';
$id_eleve = $_SESSION['eleve_id'];

// Récupérer les certificats
$certificats = $pdo->prepare("
    SELECT c.*, cr.titre as cours_titre, cr.description as cours_description, cr.duree, cr.niveau,
    (SELECT COUNT(*) FROM lecons WHERE id_cours = cr.id) as total_lecons,
    (SELECT AVG(p.note_quiz) FROM progres_eleves p WHERE p.id_eleve = ? AND p.id_lecon IN (SELECT id FROM lecons WHERE id_cours = cr.id)) as note_moyenne
    FROM certificats c
    JOIN cours cr ON c.id_cours = cr.id
    WHERE c.id_eleve = ?
    ORDER BY c.date_obtention DESC
");
$certificats->execute([$id_eleve, $id_eleve]);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes certificats - CSGUINEE E-Learning</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="icon" type="image/png" href="../img/favicon/favicon.ico">
    <style>
        :root {
            --primary: #00dacf;
            --secondary: #00888d;
            --dark: #0d1b2a;
        }
        
        body {
            background: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .navbar-custom {
            background: var(--dark);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .certificate-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            transition: transform 0.3s, box-shadow 0.3s;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            cursor: pointer;
        }
        
        .certificate-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }
        
        .certificate-header {
            background: linear-gradient(135deg, #f9a84b, #f7931e);
            padding: 30px;
            text-align: center;
            color: white;
        }
        
        .certificate-icon {
            font-size: 4rem;
            margin-bottom: 15px;
        }
        
        .btn-download {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border: none;
            color: white;
            transition: 0.3s;
        }
        
        .btn-download:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,136,141,0.3);
        }
        
        .verify-badge {
            background: #28a745;
            color: white;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            display: inline-block;
        }
    </style>
</head>
<body>

<!-- Navigation -->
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
                        <a class="nav-link" href="index.php">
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
                        <a class="nav-link dropdown-toggle active" href="#" data-bs-toggle="dropdown" role="button">
                            <i class="fas fa-user-circle"></i> 
                            <?= htmlspecialchars($eleve['prenom'] ?? 'Mon compte') ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end ">
                            <li>
                                <a class="dropdown-item " href="mon_profil.php">
                                    <i class="fas fa-id-card me-2"></i> Mon profil
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item active" href="mes_certificats.php">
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


<div class="container py-4">
    <div class="text-center mb-5">
        <h2 class="mb-2"><i class="fas fa-certificate me-2" style="color: var(--primary);"></i>Mes certificats</h2>
        <p class="text-muted">Tous les certificats obtenus après avoir terminé vos formations</p>
    </div>
    
    <?php if($certificats->rowCount() == 0): ?>
        <div class="alert alert-info text-center">
            <i class="fas fa-certificate fa-3x mb-3"></i>
            <h5>Vous n'avez pas encore de certificat</h5>
            <p>Terminez un cours à 100% pour obtenir votre certificat de réussite.</p>
            <a href="index.php" class="btn btn-primary">Commencer un cours</a>
        </div>
    <?php else: ?>
        <div class="row">
            <?php while($cert = $certificats->fetch()): ?>
            <div class="col-md-6 mb-4">
                <div class="certificate-card" onclick="window.open('../ajax/generer_certificat.php?cours_id=<?= $cert['id_cours'] ?>', '_blank')">
                    <div class="certificate-header">
                        <div class="certificate-icon">
                            <i class="fas fa-certificate"></i>
                        </div>
                        <h4><?= htmlspecialchars($cert['cours_titre']) ?></h4>
                        <p class="mb-0">Délivré le <?= date('d/m/Y', strtotime($cert['date_obtention'])) ?></p>
                    </div>
                    <div class="p-4">
                        <div class="row mb-3">
                            <div class="col-6">
                                <small class="text-muted">Note moyenne</small>
                                <div class="fw-bold"><?= round($cert['note_moyenne'] ?? 15, 1) ?>/20</div>
                            </div>
                            <div class="col-6">
                                <small class="text-muted">Code certificat</small>
                                <div class="fw-bold small"><?= $cert['code_certificat'] ?></div>
                            </div>
                        </div>
                        <div class="text-center">
                            <span class="verify-badge">
                                <i class="fas fa-check-circle me-1"></i>Certificat vérifiable
                            </span>
                        </div>
                        <div class="mt-3">
                            <button class="btn btn-download w-100" onclick="event.stopPropagation(); window.open('../ajax/generer_certificat.php?cours_id=<?= $cert['id_cours'] ?>', '_blank')">
                                <i class="fas fa-download me-2"></i>Télécharger le certificat (PDF)
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>