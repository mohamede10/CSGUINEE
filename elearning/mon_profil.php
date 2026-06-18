<?php
session_start();
if (!isset($_SESSION['eleve_id'])) {
    header('Location: ../login.php');
    exit();
}

require_once '../config/config.php';
$id_eleve = $_SESSION['eleve_id'];

// Récupérer les infos de l'élève
$stmt = $pdo->prepare("SELECT * FROM eleves WHERE id = ?");
$stmt->execute([$id_eleve]);
$eleve = $stmt->fetch();

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $telephone = trim($_POST['telephone']);
    $email = trim($_POST['email']);
    $adresse = trim($_POST['adresse']);
    
    // Gestion de la photo
    $photo = $eleve['photo'];
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['photo']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        if (in_array($ext, $allowed)) {
            $photo = time() . '_' . $filename;
            move_uploaded_file($_FILES['photo']['tmp_name'], '../uploads/eleves/' . $photo);
        }
    }
    
    // Mise à jour
    $stmt = $pdo->prepare("UPDATE eleves SET nom = ?, prenom = ?, telephone = ?, email = ?, adresse = ?, photo = ? WHERE id = ?");
    $stmt->execute([$nom, $prenom, $telephone, $email, $adresse, $photo, $id_eleve]);
    
    // Changement de mot de passe
    if (!empty($_POST['nouveau_mdp'])) {
        $nouveau_mdp = password_hash($_POST['nouveau_mdp'], PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE eleves SET mot_de_passe = ? WHERE id = ?");
        $stmt->execute([$nouveau_mdp, $id_eleve]);
        $success = "Profil mis à jour avec succès !";
    }
    
    header('Location: mon_profil.php?success=1');
    exit();
}

// Statistiques de l'élève
$stats = $pdo->prepare("
    SELECT 
        COUNT(DISTINCT i.id_cours) as total_cours,
        SUM(p.termine) as total_lecons_terminees,
        (SELECT COUNT(*) FROM lecons l WHERE l.id_cours IN (SELECT id_cours FROM inscriptions_cours WHERE id_eleve = ? AND statut_paiement = 'paye')) as total_lecons,
        (SELECT COUNT(*) FROM certificats WHERE id_eleve = ?) as total_certificats
    FROM inscriptions_cours i
    LEFT JOIN progres_eleves p ON p.id_eleve = i.id_eleve AND p.id_lecon IN (SELECT id FROM lecons WHERE id_cours = i.id_cours)
    WHERE i.id_eleve = ? AND i.statut_paiement = 'paye'
");
$stats->execute([$id_eleve, $id_eleve, $id_eleve]);
$stats = $stats->fetch();

$progres_global = $stats['total_lecons'] > 0 ? round(($stats['total_lecons_terminees'] / $stats['total_lecons']) * 100) : 0;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon profil - CSGUINEE E-Learning</title>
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
        
        .profile-header {
            background: linear-gradient(135deg, var(--dark) 0%, #1a2a3a 100%);
            color: white;
            padding: 40px 0;
            margin-bottom: 30px;
        }
        
        .profile-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--primary);
        }
        
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            height: 100%;
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: var(--primary);
        }
        
        .progress-bar-custom {
            background: linear-gradient(90deg, var(--primary), var(--secondary));
        }
        
        .btn-primary-custom {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border: none;
            color: white;
        }
        
        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,136,141,0.3);
        }
    </style>
</head>
<body>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-custom navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-graduation-cap me-2"></i>
                <strong>CSGUINEE E-Learning</strong>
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
                        <li class="nav-item dropdown ">
                            <a class="nav-link dropdown-toggle active " href="#" data-bs-toggle="dropdown" role="button">
                                <i class="fas fa-user-circle"></i> 
                                <?= htmlspecialchars($eleve['prenom'] ?? 'Mon compte') ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item active" href="mon_profil.php">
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

    <!-- Profile Header -->
    <div class="profile-header">
        <div class="container text-center">
            <img src="../uploads/eleves/<?= $eleve['photo'] ?: 'default-avatar.png' ?>" class="profile-avatar mb-3" alt="Avatar">
            <h3><?= htmlspecialchars($eleve['prenom'] . ' ' . $eleve['nom']) ?></h3>
            <p class="mb-0"><i class="fas fa-envelope me-2"></i><?= htmlspecialchars($eleve['email']) ?></p>
            <p><i class="fas fa-phone me-2"></i><?= htmlspecialchars($eleve['telephone']) ?></p>
        </div>
    </div>

    <div class="container mb-5">
        <!-- Statistiques -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="stat-card">
                    <i class="fas fa-book-open fa-2x mb-2" style="color: var(--primary);"></i>
                    <div class="stat-number"><?= $stats['total_cours'] ?></div>
                    <div>Cours suivis</div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="stat-card">
                    <i class="fas fa-check-circle fa-2x mb-2" style="color: var(--primary);"></i>
                    <div class="stat-number"><?= $stats['total_lecons_terminees'] ?></div>
                    <div>Leçons complétées</div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="stat-card">
                    <i class="fas fa-chart-line fa-2x mb-2" style="color: var(--primary);"></i>
                    <div class="stat-number"><?= $progres_global ?>%</div>
                    <div>Progression globale</div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="stat-card">
                    <i class="fas fa-certificate fa-2x mb-2" style="color: var(--primary);"></i>
                    <div class="stat-number"><?= $stats['total_certificats'] ?></div>
                    <div>Certificats obtenus</div>
                </div>
            </div>
        </div>
    
        <!-- Formulaire modification profil -->
        <div class="row">
            <div class="col-md-8 mx-auto">
                <div class="card">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="fas fa-edit me-2" style="color: var(--primary);"></i>Modifier mon profil</h5>
                    </div>
                    <div class="card-body">
                        <?php if(isset($_GET['success'])): ?>
                            <div class="alert alert-success">Profil mis à jour avec succès !</div>
                        <?php endif; ?>
                        
                        <form method="POST" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nom</label>
                                    <input type="text" name="nom" class="form-control" value="<?= htmlspecialchars($eleve['nom']) ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Prénom</label>
                                    <input type="text" name="prenom" class="form-control" value="<?= htmlspecialchars($eleve['prenom']) ?>" required>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Téléphone</label>
                                    <input type="tel" name="telephone" class="form-control" value="<?= htmlspecialchars($eleve['telephone']) ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($eleve['email']) ?>">
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Adresse</label>
                                <input type="text" name="adresse" class="form-control" value="<?= htmlspecialchars($eleve['adresse']) ?>">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Photo de profil</label>
                                <input type="file" name="photo" class="form-control" accept="image/*">
                                <small class="text-muted">Laissez vide pour conserver l'image actuelle</small>
                            </div>
                            
                            <hr>
                            <h6 class="mb-3">Changer le mot de passe</h6>
                            
                            <div class="mb-3">
                                <label class="form-label">Nouveau mot de passe</label>
                                <input type="password" name="nouveau_mdp" class="form-control" placeholder="Laissez vide pour ne pas changer">
                            </div>
                            
                            <button type="submit" class="btn btn-primary-custom w-100">
                                <i class="fas fa-save me-2"></i>Enregistrer les modifications
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>